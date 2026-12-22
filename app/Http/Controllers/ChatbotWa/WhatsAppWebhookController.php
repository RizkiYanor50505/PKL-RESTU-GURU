<?php

namespace App\Http\Controllers\ChatbotWa;

use App\Http\Controllers\Controller;
use App\Models\AutoReply;
use App\Models\ChatbotSetting;
use App\Models\Contact;
use App\Models\WhatsAppMessage;
use App\Services\WhatsAppService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class WhatsAppWebhookController extends Controller
{
    public function handle(Request $request, WhatsAppService $wa): JsonResponse
    {
        if (! $this->verifyWebhookSignature($request)) {
            return response()->json(['status' => 'unauthorized'], 401);
        }

        $event = $request->input('event');
        $payload = $request->input('payload');

        // 1. Pastikan event adalah pesan masuk biasa
        if ($event !== 'message' || empty($payload)) {
            return response()->json(['status' => 'ignored']);
        }

        // 2. Cegah looping: Jangan balas pesan yang dikirim oleh bot sendiri
        if (! empty($payload['is_from_me']) && $payload['is_from_me'] === true) {
            return response()->json(['status' => 'ignored_self_message']);
        }

        // 3. Ambil nomor pengirim & teks pesan
        $rawSender = $payload['from'] ?? $payload['chat_id'] ?? '';

        // Abaikan pesan dari grup WhatsApp agar bot tidak spam di dalam grup
        if (str_contains($rawSender, '@g.us') || (! empty($payload['chat_id']) && str_contains($payload['chat_id'], '@g.us'))) {
            return response()->json(['status' => 'ignored_group_message']);
        }

        $senderPhone = explode('@', $rawSender)[0];
        $incomingText = trim($payload['body'] ?? '');
        $pushName = $payload['from_name'] ?? 'Pengguna';
        $waMsgId = $payload['id'] ?? null;

        if (empty($senderPhone) || empty($incomingText)) {
            return response()->json(['status' => 'invalid_data']);
        }

        if (! empty($waMsgId) && WhatsAppMessage::where('wa_message_id', $waMsgId)->where('direction', 'inbound')->exists()) {
            return response()->json(['status' => 'ignored_duplicate']);
        }

        // 4. Utamakan nama yang disimpan admin di Buku Kontak jika ada, baru gunakan pushname WhatsApp
        $existingContact = Contact::where('phone', $senderPhone)
            ->orWhere('phone', 'like', '%'.substr($senderPhone, -9))
            ->first();

        if ($existingContact) {
            $senderName = $existingContact->name;
        } else {
            $senderName = $pushName;
            Contact::create([
                'phone' => $senderPhone,
                'name' => $senderName,
                'category' => 'WhatsApp User',
            ]);
        }

        // 5. Simpan pesan masuk ke database (Inbound Log)
        WhatsAppMessage::create([
            'wa_message_id' => $waMsgId,
            'chat_id' => $rawSender,
            'sender_phone' => $senderPhone,
            'sender_name' => $senderName,
            'direction' => 'inbound',
            'body' => $incomingText,
            'status' => 'received',
        ]);

        // Cek Interaksi Sesi Menu Berbasis Angka (Stateful Interactive Menu)
        $sessionKey = "wa_session_{$senderPhone}";
        $isInMenuSession = Cache::has($sessionKey);

        $lowerText = strtolower($incomingText);
        $isMenuTrigger = in_array($lowerText, ['menu', 'bantuan', 'start', 'mulai'], true);
        $hasActiveRules = AutoReply::where('is_active', true)->exists();

        if ($isMenuTrigger && $hasActiveRules) {
            Cache::put($sessionKey, 'main_menu', now()->addMinutes(30));
        }

        // 7. Cari jawaban bot dari aturan AutoReply di database
        $rule = $this->findMatchingRule($incomingText, $isInMenuSession);

        if ($rule) {
            // Jika user memilih nomor menu saat dalam sesi menu, akhiri sesi tersebut agar chat selanjutnya tidak tertukar nomor
            if ($isInMenuSession && ctype_digit($incomingText)) {
                Cache::forget($sessionKey);
            }

            $replyText = $this->formatReply($rule->reply_text ?? '', $senderName);
            $sent = false;

            if ($rule->reply_type === 'image' && $rule->media_path) {
                $fullPath = storage_path('app/public/'.$rule->media_path);
                if (file_exists($fullPath)) {
                    $sent = $wa->sendImage($senderPhone, $fullPath, $replyText);
                } else {
                    $sent = $wa->sendMessage($senderPhone, $replyText ?: 'Brosur/Gambar terlampir.');
                }
            } elseif ($rule->reply_type === 'file' && $rule->media_path) {
                $fullPath = storage_path('app/public/'.$rule->media_path);
                if (file_exists($fullPath)) {
                    if (! empty($replyText)) {
                        $wa->sendMessage($senderPhone, $replyText);
                    }
                    $docFileName = $rule->media_name ?: basename($fullPath);
                    $sent = $wa->sendFile($senderPhone, $fullPath, $docFileName);
                } else {
                    $sent = $wa->sendMessage($senderPhone, $replyText ?: 'Dokumen terlampir.');
                }
            } elseif ($rule->reply_type === 'location' && ! empty($rule->extra_data['latitude'])) {
                if (! empty($replyText)) {
                    $wa->sendMessage($senderPhone, $replyText);
                }
                $sent = $wa->sendLocation($senderPhone, (float) $rule->extra_data['latitude'], (float) $rule->extra_data['longitude']);
            } else {
                // Default Text
                $sent = $wa->sendMessage($senderPhone, $replyText);
            }

            // Simpan log pesan keluar (Outbound Log)
            WhatsAppMessage::create([
                'chat_id' => $rawSender,
                'sender_phone' => $senderPhone,
                'sender_name' => 'Bot',
                'direction' => 'outbound',
                'body' => ($rule->reply_type !== 'text' ? '['.strtoupper($rule->reply_type).'] ' : '').($replyText ?: ($rule->media_name ?? 'Media Response')),
                'status' => $sent ? 'sent' : 'failed',
            ]);
        } else {
            // Check Smart Fallback
            $fallback = $this->checkFallback($senderName, $senderPhone);
            if (! empty($fallback)) {
                $sent = $wa->sendMessage($senderPhone, $fallback);
                WhatsAppMessage::create([
                    'chat_id' => $rawSender,
                    'sender_phone' => $senderPhone,
                    'sender_name' => 'Bot',
                    'direction' => 'outbound',
                    'body' => $fallback,
                    'status' => $sent ? 'sent' : 'failed',
                ]);
            }
        }

        return response()->json(['status' => 'success']);
    }

    /**
     * Cari aturan jawaban otomatis dari database dengan hirarki prioritas cerdas:
     * 1. Exact Match (Sama Persis - contoh: "menu", "1", "2", "3")
     * 2. Starts With (Diawali kata kunci)
     * 3. Contains (Mengandung kata kunci)
     */
    private function findMatchingRule(string $text, bool $inSession = false): ?AutoReply
    {
        $cleanText = strtolower(trim($text));
        $rules = AutoReply::where('is_active', true)->get();

        // Tahap 1: Prioritaskan Exact Match (Sama Persis atau nomor menu 1, 2, 3...)
        foreach ($rules->where('match_type', 'exact') as $rule) {
            if ($cleanText === strtolower(trim($rule->keyword))) {
                return $rule;
            }
        }

        // Tahap 2: Starts With (Diawali kata kunci)
        foreach ($rules->where('match_type', 'starts_with') as $rule) {
            if (str_starts_with($cleanText, strtolower(trim($rule->keyword)))) {
                return $rule;
            }
        }

        // Tahap 3: Contains (Mengandung kata kunci)
        foreach ($rules->where('match_type', 'contains') as $rule) {
            if (str_contains($cleanText, strtolower(trim($rule->keyword)))) {
                return $rule;
            }
        }

        // Tahap 4: Pilihan angka saat dalam sesi menu dinamis (misal ketik "1", "2", dst.)
        if ($inSession && ctype_digit($cleanText)) {
            $index = ((int) $cleanText) - 1;
            $ordered = AutoReply::where('is_active', true)->orderBy('id')->get()->values();
            if ($index >= 0 && $ordered->has($index)) {
                return $ordered->get($index);
            }
        }

        return null;
    }

    /**
     * Menu Dinamis Otomatis jika admin belum membuat aturan manual untuk "menu"
     */
    private function getDynamicMainMenu(string $name): string
    {
        $header = ChatbotSetting::get(
            'menu_header',
            "Halo *{nama}*! 👋\nSelamat datang di Layanan Otomatis WhatsApp.\n\nSilakan ketik *nomor* atau *kata kunci* di bawah untuk informasi:"
        );
        $footer = ChatbotSetting::get(
            'menu_footer',
            'Ketik *MENU* kapan saja untuk kembali ke daftar ini.'
        );

        $rules = AutoReply::where('is_active', true)->orderBy('id')->get();

        $text = $this->formatReply($header, $name)."\n";

        if ($rules->isNotEmpty()) {
            $num = 1;
            foreach ($rules as $r) {
                $icon = match ($r->reply_type) {
                    'image' => '🖼️',
                    'file' => '📄',
                    'location' => '📍',
                    default => '💬'
                };
                $text .= "• *[{$num}]* {$icon} ".ucfirst($r->keyword)."\n";
                $num++;
            }
        } else {
            $text .= "• Belum ada menu layanan yang tersedia saat ini.\n";
        }

        if (! empty($footer)) {
            $text .= "\n".$this->formatReply($footer, $name);
        }

        return $text;
    }

    /**
     * Smart Fallback Protection (Cegah spam balasan default berulang)
     */
    private function checkFallback(string $name, string $phone): string
    {
        $enabled = ChatbotSetting::get('fallback_enabled', '1');
        if ($enabled === '0' || $enabled === 'false') {
            return '';
        }

        $recentBotReply = WhatsAppMessage::where('sender_phone', $phone)
            ->where('direction', 'outbound')
            ->where('sender_name', 'Bot')
            ->where('created_at', '>=', now()->subSeconds(10))
            ->exists();

        if ($recentBotReply) {
            return '';
        }

        $template = ChatbotSetting::get(
            'fallback_text',
            'Halo {nama}! Pesan Anda telah kami terima. Ketik *MENU* untuk melihat daftar informasi otomatis, atau tunggu admin kami menghubungi Anda.'
        );

        return $this->formatReply($template, $name);
    }

    /**
     * Format tag dinamis seperti {name} jika ada
     */
    private function formatReply(string $reply, string $name): string
    {
        return str_replace(['{name}', '{nama}'], $name, $reply);
    }

    /**
     * Helper kirim & catat pesan outbound bot
     */
    private function sendAndLogBotReply(WhatsAppService $wa, string $phone, string $chatId, string $message): bool
    {
        $sent = $wa->sendMessage($phone, $message);

        WhatsAppMessage::create([
            'chat_id' => $chatId,
            'sender_phone' => $phone,
            'sender_name' => 'Bot',
            'direction' => 'outbound',
            'body' => $message,
            'status' => $sent ? 'sent' : 'failed',
        ]);

        return $sent;
    }

    /**
     * Proses Submission (Formulir WhatsApp Interaktif)
     */
    private function processWaForm(
        WhatsAppService $wa,
        string $phone,
        string $name,
        string $chatId,
        string $incomingText
    ): ?string {
        $sessionKey = "wa_form_session_{$phone}";
        $lowerText = strtolower(trim($incomingText));
        $session = Cache::get($sessionKey);

        if ($session && is_array($session)) {
            if (in_array($lowerText, ['batal', 'cancel', 'keluar'], true)) {
                Cache::forget($sessionKey);
                $this->sendAndLogBotReply($wa, $phone, $chatId, "Baik {$name}, pengisian formulir telah dibatalkan.");

                return 'form_cancelled';
            }

            $form = WaForm::find($session['form_id'] ?? 0);
            if (! $form || empty($form->questions)) {
                Cache::forget($sessionKey);

                return null;
            }

            $questions = array_values($form->questions);
            $step = (int) ($session['step'] ?? 0);
            $answers = $session['answers'] ?? [];

            if (isset($questions[$step])) {
                $fieldKey = $questions[$step]['key'] ?? ('pertanyaan_'.($step + 1));
                $answers[$fieldKey] = $incomingText;
            }

            $nextStep = $step + 1;

            if (isset($questions[$nextStep])) {
                Cache::put($sessionKey, [
                    'form_id' => $form->id,
                    'step' => $nextStep,
                    'answers' => $answers,
                ], now()->addMinutes(30));

                $nextQuestion = $this->formatReply($questions[$nextStep]['question'], $name, $answers);
                $total = count($questions);
                $num = $nextStep + 1;
                $this->sendAndLogBotReply($wa, $phone, $chatId, "*[{$num}/{$total}]* {$nextQuestion}\n\n_Ketik *batal* untuk membatalkan._");

                return 'form_next_step';
            }

            // Selesai seluruh pertanyaan -> simpan submission ke database
            WaFormSubmission::create([
                'wa_form_id' => $form->id,
                'sender_phone' => $phone,
                'sender_name' => $name,
                'answers' => $answers,
            ]);

            Cache::forget($sessionKey);

            $doneText = $form->completion_message
                ?: "Terima kasih {nama}! Data formulir *{$form->title}* Anda sudah berhasil kami simpan.";
            $this->sendAndLogBotReply($wa, $phone, $chatId, $this->formatReply($doneText, $name, $answers));

            return 'form_completed';
        }

        // Cek apakah pesan memicu formulir baru
        $matchedForm = WaForm::where('is_active', true)
            ->get()
            ->first(fn (WaForm $f) => strtolower(trim($f->keyword)) === $lowerText);

        if (! $matchedForm || empty($matchedForm->questions)) {
            return null;
        }

        $questions = array_values($matchedForm->questions);
        Cache::forget("wa_flow_session_{$phone}");
        Cache::put($sessionKey, [
            'form_id' => $matchedForm->id,
            'step' => 0,
            'answers' => [],
        ], now()->addMinutes(30));

        $header = "*{$matchedForm->title}*\n";
        if (! empty($matchedForm->description)) {
            $header .= $this->formatReply($matchedForm->description, $name)."\n\n";
        }
        $total = count($questions);
        $firstQ = $this->formatReply($questions[0]['question'], $name);
        $this->sendAndLogBotReply($wa, $phone, $chatId, "{$header}*[1/{$total}]* {$firstQ}\n\n_Ketik *batal* kapan saja untuk membatalkan._");

        return 'form_started';
    }

    /**
     * Proses Chatbot Flow Bercabang
     */
    private function processWaFlow(
        WhatsAppService $wa,
        string $phone,
        string $name,
        string $chatId,
        string $incomingText
    ): ?string {
        $sessionKey = "wa_flow_session_{$phone}";
        $lowerText = strtolower(trim($incomingText));
        $session = Cache::get($sessionKey);

        if ($session && is_array($session)) {
            if (in_array($lowerText, ['batal', 'cancel', 'keluar'], true)) {
                Cache::forget($sessionKey);
                $this->sendAndLogBotReply($wa, $phone, $chatId, "Sesi alur percakapan diakhiri. Ketik *menu* jika butuh bantuan lain, {$name}.");

                return 'flow_cancelled';
            }

            $flow = WaFlow::find($session['flow_id'] ?? 0);
            if (! $flow || empty($flow->nodes)) {
                Cache::forget($sessionKey);

                return null;
            }

            $nodes = collect($flow->nodes)->keyBy('id');
            $currentNode = $nodes->get($session['node_id'] ?? '');
            if (! $currentNode) {
                Cache::forget($sessionKey);

                return null;
            }

            $matchedOption = collect($currentNode['options'] ?? [])->first(function (array $opt) use ($lowerText) {
                $trigger = strtolower(trim($opt['trigger'] ?? ''));

                return $trigger !== '' && $lowerText === $trigger;
            });

            if (! $matchedOption) {
                $validTriggers = collect($currentNode['options'] ?? [])
                    ->map(fn ($o) => '*'.($o['trigger'] ?? '').'* ('.($o['label'] ?? '').')')
                    ->implode("\n• ");

                $hint = "Maaf {$name}, pilihan tidak dikenali. Silakan ketik salah satu opsi berikut:\n• {$validTriggers}\n\n_Atau ketik *batal* untuk keluar._";
                $this->sendAndLogBotReply($wa, $phone, $chatId, $hint);

                return 'flow_invalid_option';
            }

            $replyParts = [];
            if (! empty($matchedOption['reply'])) {
                $replyParts[] = $this->formatReply($matchedOption['reply'], $name);
            }

            $nextNodeId = $matchedOption['next_node_id'] ?? null;
            $nextNode = $nextNodeId ? $nodes->get($nextNodeId) : null;

            if ($nextNode) {
                Cache::put($sessionKey, [
                    'flow_id' => $flow->id,
                    'node_id' => $nextNode['id'],
                ], now()->addMinutes(30));

                $replyParts[] = $this->formatFlowNodePrompt($nextNode, $name);
                $this->sendAndLogBotReply($wa, $phone, $chatId, implode("\n\n", $replyParts));

                return 'flow_branched';
            }

            // Tidak ada node lanjutan -> alur selesai
            Cache::forget($sessionKey);
            $this->sendAndLogBotReply($wa, $phone, $chatId, implode("\n\n", $replyParts) ?: "Terima kasih {$name}, percakapan selesai.");

            return 'flow_completed';
        }

        // Cek apakah pesan memicu Chatbot Flow baru
        $matchedFlow = WaFlow::where('is_active', true)
            ->get()
            ->first(fn (WaFlow $fl) => strtolower(trim($fl->keyword)) === $lowerText);

        if (! $matchedFlow || empty($matchedFlow->nodes)) {
            return null;
        }

        $nodes = array_values($matchedFlow->nodes);
        $firstNode = $nodes[0];

        Cache::put($sessionKey, [
            'flow_id' => $matchedFlow->id,
            'node_id' => $firstNode['id'],
        ], now()->addMinutes(30));

        $parts = [];
        if (! empty($matchedFlow->welcome_message)) {
            $parts[] = $this->formatReply($matchedFlow->welcome_message, $name);
        }
        $parts[] = $this->formatFlowNodePrompt($firstNode, $name);

        $this->sendAndLogBotReply($wa, $phone, $chatId, implode("\n\n", $parts));

        return 'flow_started';
    }

    /**
     * Format pesan prompt untuk satu node flow beserta daftar pilihannya
     */
    private function formatFlowNodePrompt(array $node, string $name): string
    {
        $text = $this->formatReply($node['prompt'] ?? '', $name);
        $options = $node['options'] ?? [];

        if (! empty($options)) {
            $lines = [];
            foreach ($options as $opt) {
                $trigger = $opt['trigger'] ?? '';
                $label = $opt['label'] ?? '';
                $lines[] = "*[{$trigger}]* {$label}";
            }
            $text .= "\n\n".implode("\n", $lines)."\n\n_Ketik pilihan Anda (atau *batal* untuk keluar)._";
        }

        return $text;
    }

    /**
     * Verifikasi signature HMAC atau secret header webhook saat GOWA_WEBHOOK_SECRET dikonfigurasi.
     */
    private function verifyWebhookSignature(Request $request): bool
    {
        $secret = (string) config('services.gowa.webhook_secret', '');

        if ($secret === '') {
            return true;
        }

        $hubSignature = (string) $request->header('X-Hub-Signature-256', '');
        if ($hubSignature !== '') {
            $expected = 'sha256='.hash_hmac('sha256', $request->getContent(), $secret);

            return hash_equals($expected, $hubSignature);
        }

        $headerSecret = (string) $request->header('X-Webhook-Secret', '');
        if ($headerSecret !== '') {
            return hash_equals($secret, $headerSecret);
        }

        return false;
    }
}
