<?php

namespace App\Http\Controllers\ChatbotWa;

use App\Http\Controllers\Controller;
use App\Models\AutoReply;
use App\Models\ChatbotSetting;
use App\Models\Contact;
use App\Models\MessageTemplate;
use App\Models\WhatsAppMessage;
use App\Services\WhatsAppService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, WhatsAppService $wa): View
    {
        $gatewayStatus = $wa->getStatus();

        $stats = [
            'total_inbound' => WhatsAppMessage::where('direction', 'inbound')->count(),
            'total_outbound' => WhatsAppMessage::where('direction', 'outbound')->count(),
            'total_failed' => WhatsAppMessage::where('status', 'failed')->count(),
            'total_rules' => AutoReply::where('is_active', true)->count(),
            'total_contacts' => Contact::count(),
        ];

        // Active tab
        $activeTab = $request->query('tab', 'overview');

        // Contacts list with latest message & unread status
        $contacts = Contact::latest()->get()->map(function ($contact) {
            $lastMsg = WhatsAppMessage::where('sender_phone', $contact->phone)
                ->orWhere('chat_id', 'like', "%{$contact->phone}%")
                ->latest()
                ->first();

            $contact->latest_message = $lastMsg ? $lastMsg->body : null;
            $contact->latest_time = $lastMsg ? $lastMsg->created_at->format('H:i') : null;
            $contact->is_inbound = $lastMsg ? ($lastMsg->direction === 'inbound') : false;

            return $contact;
        });

        // Selected chat contact for live chat
        $selectedPhone = $request->query('chat');
        $chatMessages = collect();
        $selectedContact = null;

        if ($selectedPhone) {
            $selectedContact = Contact::where('phone', $selectedPhone)->first();
            $chatMessages = WhatsAppMessage::where('sender_phone', $selectedPhone)
                ->orderBy('created_at', 'asc')
                ->get();
        } elseif ($contacts->isNotEmpty()) {
            $firstContact = $contacts->first();
            $selectedPhone = $firstContact->phone;
            $selectedContact = $firstContact;
            $chatMessages = WhatsAppMessage::where('sender_phone', $selectedPhone)
                ->orderBy('created_at', 'asc')
                ->get();
        }

        // Format chat messages for reactive Alpine rendering
        $chatMessagesFormatted = $chatMessages->map(function ($m) {
            return [
                'id' => $m->id,
                'direction' => $m->direction,
                'body' => $m->body,
                'status' => $m->status,
                'time' => $m->created_at->format('H:i'),
            ];
        })->values()->toArray();

        // Auto reply rules
        $autoReplies = AutoReply::latest()->get();

        // Fallback setting values
        $fallbackEnabled = ChatbotSetting::get('fallback_enabled', '1') === '1';
        $fallbackText = ChatbotSetting::get(
            'fallback_text',
            'Halo {nama}! Pesan Anda telah kami terima. Ketik *MENU* untuk melihat daftar informasi otomatis, atau tunggu admin kami menghubungi Anda.'
        );

        // Menu template settings
        $menuHeader = ChatbotSetting::get(
            'menu_header',
            "Halo *{nama}*! 👋\nSelamat datang di Layanan Otomatis WhatsApp.\n\nSilakan ketik *nomor* atau *kata kunci* di bawah untuk informasi:"
        );
        $menuFooter = ChatbotSetting::get(
            'menu_footer',
            'Ketik *MENU* kapan saja untuk kembali ke daftar ini.'
        );

        // Recent message logs (append query string for pagination persistence & sorting order)
        $logOrder = $request->query('order', 'desc');
        if (!in_array($logOrder, ['asc', 'desc'])) {
            $logOrder = 'desc';
        }

        $messageLogsQuery = WhatsAppMessage::query();
        if ($logOrder === 'asc') {
            $messageLogsQuery->oldest();
        } else {
            $messageLogsQuery->latest();
        }

        $messageLogs = $messageLogsQuery->paginate(15)->appends([
            'tab' => 'logs',
            'order' => $logOrder,
        ]);

        // Fetch groups if on groups or messaging tab
        $groups = [];
        if (in_array($activeTab, ['groups', 'messaging', 'overview', 'media', 'poll'])) {
            $groups = $wa->getGroups();
        }

        // Available contact categories
        $categories = Contact::select('category')->distinct()->pluck('category');

        // Saved message templates for Broadcast & Quick Send
        $messageTemplates = MessageTemplate::latest()->get();

        // 7-day message trend chart data
        $dailyChart = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $dayStart = $date->copy()->startOfDay();
            $dayEnd = $date->copy()->endOfDay();

            $inboundCount = WhatsAppMessage::where('direction', 'inbound')
                ->whereBetween('created_at', [$dayStart, $dayEnd])
                ->count();
            $outboundCount = WhatsAppMessage::where('direction', 'outbound')
                ->whereBetween('created_at', [$dayStart, $dayEnd])
                ->count();

            $dailyChart[] = [
                'date' => $date->format('d M'),
                'inbound' => $inboundCount,
                'outbound' => $outboundCount,
                'total' => $inboundCount + $outboundCount,
            ];
        }

        // API Gateway Settings
        $apiKey = ChatbotSetting::get('api_gateway_key');
        if (!$apiKey) {
            $apiKey = 'gowa_live_' . bin2hex(random_bytes(16));
            ChatbotSetting::set('api_gateway_key', $apiKey);
        }
        $apiEnabled = ChatbotSetting::get('api_gateway_enabled', '1') === '1';

        // Check user result from session if exists
        $userCheckResult = session('user_check_result');

        return view('chatbotwa.dashboard', compact(
            'gatewayStatus',
            'stats',
            'activeTab',
            'contacts',
            'categories',
            'selectedPhone',
            'selectedContact',
            'chatMessages',
            'chatMessagesFormatted',
            'autoReplies',
            'fallbackEnabled',
            'fallbackText',
            'menuHeader',
            'menuFooter',
            'apiKey',
            'apiEnabled',
            'messageLogs',
            'groups',
            'userCheckResult',
            'messageTemplates',
            'dailyChart'
        ));
    }

    public function sendManual(Request $request, WhatsAppService $wa): RedirectResponse
    {
        $request->validate([
            'phone' => 'required|string',
            'message' => 'required|string',
        ]);

        $phone = $wa->formatPhone($request->phone);
        $message = trim($request->message);

        $sent = $wa->sendMessage($phone, $message);

        WhatsAppMessage::create([
            'chat_id' => $phone . '@s.whatsapp.net',
            'sender_phone' => $phone,
            'sender_name' => 'Admin',
            'direction' => 'outbound',
            'body' => $message,
            'status' => $sent ? 'sent' : 'failed',
        ]);

        if ($sent) {
            if ($request->input('source') === 'overview') {
                return redirect()->route('chatbotwa.dashboard', ['tab' => 'overview'])->with('success', 'Pesan teks berhasil dikirim via WhatsApp.');
            }

            return redirect()->route('chatbotwa.dashboard', ['tab' => 'chat', 'chat' => $phone])->with('success', 'Pesan teks berhasil dikirim via WhatsApp.');
        }

        if ($request->input('source') === 'overview') {
            return redirect()->route('chatbotwa.dashboard', ['tab' => 'overview'])->with('error', 'Pesan belum terkirim. Cek apakah WhatsApp sudah terhubung: klik "Tautkan Nomor WA" di kanan atas, lalu scan QR.');
        }

        return redirect()->route('chatbotwa.dashboard', ['tab' => 'chat', 'chat' => $phone])->with('error', 'Pesan belum terkirim. Cek apakah WhatsApp sudah terhubung: klik "Tautkan Nomor WA" di kanan atas, lalu scan QR.');
    }

    public function sendMedia(Request $request, WhatsAppService $wa): RedirectResponse
    {
        $request->validate([
            'phone' => 'required|string',
            'media_type' => 'required|in:image,file,video,audio,sticker,link,contact,location',
        ]);

        $phone = $wa->formatPhone($request->phone);
        $mediaType = $request->media_type;
        $sent = false;
        $description = '';

        if ($mediaType === 'image') {
            $request->validate([
                'image' => 'required|file|mimes:jpeg,png,jpg,webp,gif|max:20000',
                'caption' => 'nullable|string',
            ]);
            $caption = $request->input('caption', '');
            $sent = $wa->sendImage($phone, $request->file('image'), $caption, $request->has('view_once'));
            $description = '[Gambar] ' . $caption;
        } elseif ($mediaType === 'video') {
            $request->validate([
                'video' => 'required|file|mimes:mp4,mov,avi,webm|max:50000',
                'caption' => 'nullable|string',
            ]);
            $caption = $request->input('caption', '');
            $sent = $wa->sendVideo($phone, $request->file('video'), $caption, $request->has('view_once'), $request->has('gif_playback'));
            $description = '[Video] ' . $caption;
        } elseif ($mediaType === 'audio') {
            $request->validate([
                'audio' => 'required|file|mimes:mp3,ogg,wav,m4a,aac,audio/ogg,audio/mpeg|max:20000',
            ]);
            $isPtt = $request->has('ptt');
            $sent = $wa->sendAudio($phone, $request->file('audio'), $isPtt);
            $description = $isPtt ? '[Voice Note / VN]' : '[Audio / Lagu]';
        } elseif ($mediaType === 'sticker') {
            $request->validate([
                'sticker' => 'required|file|mimes:webp,png,jpg,jpeg|max:5000',
            ]);
            $sent = $wa->sendSticker($phone, $request->file('sticker'));
            $description = '[Stiker WhatsApp]';
        } elseif ($mediaType === 'link') {
            $request->validate([
                'link' => 'required|url',
                'caption' => 'nullable|string',
            ]);
            $link = $request->input('link');
            $caption = $request->input('caption', '');
            $sent = $wa->sendLink($phone, $link, $caption);
            $description = '[Link] ' . $link . ($caption ? " ({$caption})" : '');
        } elseif ($mediaType === 'file') {
            $request->validate([
                'file' => 'required|file|max:50000',
            ]);
            $uploadedFile = $request->file('file');
            $sent = $wa->sendFile($phone, $uploadedFile);
            $description = '[Dokumen] ' . $uploadedFile->getClientOriginalName();
        } elseif ($mediaType === 'contact') {
            $request->validate([
                'contact_name' => 'required|string',
                'contact_phone' => 'required|string',
            ]);
            $sent = $wa->sendContact($phone, $request->contact_name, $request->contact_phone);
            $description = '[Kontak] ' . $request->contact_name . ' (' . $request->contact_phone . ')';
        } elseif ($mediaType === 'location') {
            $request->validate([
                'latitude' => 'required|numeric',
                'longitude' => 'required|numeric',
            ]);
            $sent = $wa->sendLocation($phone, (float) $request->latitude, (float) $request->longitude);
            $description = '[Lokasi] Lat: ' . $request->latitude . ', Long: ' . $request->longitude;
        }

        if ($sent) {
            WhatsAppMessage::create([
                'chat_id' => $phone . '@s.whatsapp.net',
                'sender_phone' => $phone,
                'sender_name' => 'Admin',
                'direction' => 'outbound',
                'body' => $description,
                'status' => 'sent',
            ]);

            return back()->with('success', 'Media berhasil dikirim ke WhatsApp tujuan.');
        }

        return back()->with('error', 'File belum terkirim. Pastikan WhatsApp sudah terhubung dan format file didukung (gambar atau PDF).');
    }

    public function actOnMessage(Request $request, WhatsAppService $wa): RedirectResponse
    {
        $request->validate([
            'phone' => 'required|string',
            'message_id' => 'required|string',
            'action' => 'required|in:react,revoke,read',
            'emoji' => 'nullable|string',
        ]);

        $phone = $wa->formatPhone($request->phone);
        $messageId = trim($request->message_id);
        $action = $request->action;
        $success = false;
        $msg = '';

        if ($action === 'react') {
            $emoji = $request->input('emoji', '👍');
            $success = $wa->reactMessage($phone, $messageId, $emoji);
            $msg = "Reaksi {$emoji} berhasil dikirim ke pesan #{$messageId}.";
        } elseif ($action === 'revoke') {
            $success = $wa->revokeMessage($phone, $messageId);
            $msg = "Pesan #{$messageId} berhasil ditarik untuk semua orang (Revoke).";
        } elseif ($action === 'read') {
            $success = $wa->markAsRead($phone, $messageId);
            $msg = "Pesan #{$messageId} berhasil ditandai telah dibaca (Centang Biru).";
        }

        if ($success) {
            return back()->with('success', $msg);
        }

        return back()->with('error', "Gagal melakukan aksi {$action} pada pesan #{$messageId}. Pastikan ID pesan valid.");
    }

    public function updatePresence(Request $request, WhatsAppService $wa): RedirectResponse
    {
        $request->validate([
            'presence_type' => 'required|in:presence,chat_presence',
            'status' => 'required|string',
            'phone' => 'nullable|string',
        ]);

        if ($request->presence_type === 'chat_presence') {
            if (!$request->filled('phone')) {
                return back()->with('error', 'Nomor WhatsApp penerima diperlukan untuk chat presence.');
            }
            $phone = $wa->formatPhone($request->phone);
            $success = $wa->sendChatPresence($phone, $request->status);
            $labels = [
                'composing' => 'Sedang Mengetik (Typing...)',
                'recording' => 'Sedang Merekam Suara (Recording...)',
                'paused' => 'Berhenti Mengetik (Paused)',
            ];
            $label = $labels[$request->status] ?? $request->status;

            return $success
                ? back()->with('success', "Chat Presence berhasil dikirim ke {$phone}: {$label}")
                : back()->with('error', 'Gagal mengirim chat presence ke nomor tujuan.');
        } else {
            $success = $wa->sendPresence($request->status);
            $labels = [
                'available' => 'Online (Available)',
                'unavailable' => 'Offline (Unavailable)',
            ];
            $label = $labels[$request->status] ?? $request->status;

            return $success
                ? back()->with('success', "Status bot berhasil diubah menjadi: {$label}")
                : back()->with('error', 'Gagal memperbarui status presence bot.');
        }
    }

    public function sendPoll(Request $request, WhatsAppService $wa): RedirectResponse
    {
        $request->validate([
            'phone' => 'required|string',
            'question' => 'required|string',
            'options' => 'required|string',
            'max_answer' => 'nullable|integer|min:1',
        ]);

        $phone = $wa->formatPhone($request->phone);
        $optionsRaw = preg_split('/[\r\n,]+/', $request->options);
        $options = array_filter(array_map('trim', $optionsRaw));

        if (count($options) < 2) {
            return back()->with('error', 'Polling WhatsApp membutuhkan minimal 2 opsi pilihan.');
        }

        $sent = $wa->sendPoll($phone, trim($request->question), array_values($options), (int) ($request->max_answer ?: 1));

        if ($sent) {
            WhatsAppMessage::create([
                'chat_id' => $phone . '@s.whatsapp.net',
                'sender_phone' => $phone,
                'sender_name' => 'Admin (Poll)',
                'direction' => 'outbound',
                'body' => '[Polling] ' . $request->question . ' (Pilihan: ' . implode(', ', $options) . ')',
                'status' => 'sent',
            ]);

            return back()->with('success', 'Polling WhatsApp berhasil dikirim ke penerima.');
        }

        return back()->with('error', 'Gagal mengirim polling. Pastikan gateway aktif.');
    }

    public function checkUser(Request $request, WhatsAppService $wa): RedirectResponse
    {
        $request->validate([
            'phone' => 'required|string',
        ]);

        $phone = $wa->formatPhone($request->phone);
        $result = $wa->checkUser($phone);
        $avatar = $wa->getUserAvatar($phone);

        if ($result) {
            $result['avatar'] = $avatar;

            return redirect()->route('chatbotwa.dashboard', ['tab' => 'checker'])
                ->with('user_check_result', $result)
                ->with('success', "Nomor {$phone} terdaftar aktif di WhatsApp.");
        }

        return redirect()->route('chatbotwa.dashboard', ['tab' => 'checker'])
            ->with('error', "Nomor {$phone} tidak ditemukan atau belum terdaftar di WhatsApp.");
    }

    public function sendBroadcast(Request $request, WhatsAppService $wa): RedirectResponse
    {
        $request->validate([
            'target_type' => 'required|in:manual,all_contacts,category',
            'message' => 'required|string',
            'category' => 'nullable|string',
        ]);

        $message = trim($request->message);
        $phoneList = [];

        if ($request->target_type === 'all_contacts') {
            $phoneList = Contact::pluck('phone')->toArray();
        } elseif ($request->target_type === 'category' && $request->filled('category')) {
            $phoneList = Contact::where('category', $request->category)->pluck('phone')->toArray();
        } else {
            $rawInput = $request->input('phones', '');
            $rawLines = preg_split('/[\r\n,]+/', $rawInput);
            foreach ($rawLines as $item) {
                $cleaned = $wa->formatPhone($item);
                if (!empty($cleaned)) {
                    $phoneList[] = $cleaned;
                }
            }
        }

        if (empty($phoneList)) {
            return redirect()->route('chatbotwa.dashboard', ['tab' => 'broadcast'])->with('error', 'Daftar nomor penerima tidak boleh kosong.');
        }

        $sentCount = 0;
        foreach ($phoneList as $phone) {
            $formattedPhone = $wa->formatPhone($phone);

            // Personalisasi pesan: cari kontak baik dengan format 62xxx atau raw input
            $contact = Contact::where('phone', $formattedPhone)
                ->orWhere('phone', $phone)
                ->orWhere('phone', 'like', '%' . substr($formattedPhone, -9))
                ->first();

            $recipientName = $contact ? $contact->name : 'Pelanggan';

            $personalizedMessage = str_ireplace(
                ['{nama}', '{name}'],
                $recipientName,
                $message
            );

            $sent = $wa->sendMessage($formattedPhone, $personalizedMessage);
            WhatsAppMessage::create([
                'chat_id' => $formattedPhone . '@s.whatsapp.net',
                'sender_phone' => $formattedPhone,
                'sender_name' => 'Admin (Broadcast)',
                'direction' => 'outbound',
                'body' => $personalizedMessage,
                'status' => $sent ? 'sent' : 'failed',
            ]);

            if ($sent) {
                $sentCount++;
            }

            // Simulasi jeda anti-ban aman (dilewati saat testing)
            if (!app()->environment('testing')) {
                usleep(rand(1000000, 2000000)); // 1 - 2 detik jeda acak
            }
        }

        return redirect()->route('chatbotwa.dashboard', ['tab' => 'broadcast'])->with('success', "Broadcast terkirim: {$sentCount} dari " . count($phoneList) . ' pesan berhasil diproses dengan proteksi anti-ban delay.');
    }

    /**
     * Endpoint API JSON untuk real-time polling live chat
     */
    public function apiChatMessages(Request $request, WhatsAppService $wa): JsonResponse
    {
        $phone = $wa->formatPhone($request->query('phone', ''));
        if (empty($phone)) {
            return response()->json(['messages' => []]);
        }

        $messages = WhatsAppMessage::where('sender_phone', $phone)
            ->orWhere('chat_id', 'like', "%{$phone}%")
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($m) {
                return [
                    'id' => $m->id,
                    'direction' => $m->direction,
                    'body' => $m->body,
                    'status' => $m->status,
                    'time' => $m->created_at->format('H:i'),
                ];
            });

        return response()->json(['messages' => $messages]);
    }

    public function storeAutoReply(Request $request): RedirectResponse
    {
        $replyType = $request->input('reply_type', 'text');

        $rules = [
            'keyword' => 'required|string|max:100',
            'match_type' => 'required|in:exact,contains,starts_with',
            'reply_type' => 'required|in:text,image,file,location',
            'reply_text' => $replyType === 'text' ? 'required|string' : 'nullable|string',
        ];

        if ($replyType === 'image') {
            $rules['image_file'] = 'required|file|mimes:jpeg,png,jpg,webp,gif|max:15000';
        } elseif ($replyType === 'file') {
            $rules['doc_file'] = 'required|file|mimes:pdf,doc,docx,xls,xlsx,zip,txt|max:25000';
        } elseif ($replyType === 'location') {
            $rules['latitude'] = 'required|numeric';
            $rules['longitude'] = 'required|numeric';
        }

        $request->validate($rules);

        $mediaPath = null;
        $mediaName = null;
        $extraData = null;

        if ($replyType === 'image' && $request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $mediaPath = $file->store('auto-replies/images', 'public');
            $mediaName = $file->getClientOriginalName();
        } elseif ($replyType === 'file' && $request->hasFile('doc_file')) {
            $file = $request->file('doc_file');
            $mediaPath = $file->store('auto-replies/files', 'public');
            $mediaName = $file->getClientOriginalName();
        } elseif ($replyType === 'location') {
            $extraData = [
                'latitude' => (float) $request->latitude,
                'longitude' => (float) $request->longitude,
            ];
        }

        AutoReply::create([
            'keyword' => strtolower(trim($request->keyword)),
            'match_type' => $request->match_type,
            'reply_type' => $replyType,
            'reply_text' => trim($request->reply_text ?? ''),
            'media_path' => $mediaPath,
            'media_name' => $mediaName,
            'extra_data' => $extraData,
            'is_active' => true,
        ]);

        return redirect()->route('chatbotwa.dashboard', ['tab' => 'rules'])->with('success', 'Aturan balasan otomatis baru berhasil ditambahkan.');
    }

    public function updateAutoReply(Request $request, AutoReply $autoReply): RedirectResponse
    {
        $replyType = $request->input('reply_type', $autoReply->reply_type ?? 'text');

        $rules = [
            'keyword' => 'required|string|max:100',
            'match_type' => 'required|in:exact,contains,starts_with',
            'reply_type' => 'required|in:text,image,file,location',
            'reply_text' => $replyType === 'text' ? 'required|string' : 'nullable|string',
        ];

        if ($replyType === 'image' && $request->hasFile('image_file')) {
            $rules['image_file'] = 'file|mimes:jpeg,png,jpg,webp,gif|max:15000';
        } elseif ($replyType === 'file' && $request->hasFile('doc_file')) {
            $rules['doc_file'] = 'file|mimes:pdf,doc,docx,xls,xlsx,zip,txt|max:25000';
        } elseif ($replyType === 'location') {
            $rules['latitude'] = 'required|numeric';
            $rules['longitude'] = 'required|numeric';
        }

        $request->validate($rules);

        $mediaPath = $autoReply->media_path;
        $mediaName = $autoReply->media_name;
        $extraData = $autoReply->extra_data;

        if ($replyType === 'image' && $request->hasFile('image_file')) {
            if ($mediaPath && Storage::disk('public')->exists($mediaPath)) {
                Storage::disk('public')->delete($mediaPath);
            }
            $file = $request->file('image_file');
            $mediaPath = $file->store('auto-replies/images', 'public');
            $mediaName = $file->getClientOriginalName();
        } elseif ($replyType === 'file' && $request->hasFile('doc_file')) {
            if ($mediaPath && Storage::disk('public')->exists($mediaPath)) {
                Storage::disk('public')->delete($mediaPath);
            }
            $file = $request->file('doc_file');
            $mediaPath = $file->store('auto-replies/files', 'public');
            $mediaName = $file->getClientOriginalName();
        } elseif ($replyType === 'location') {
            $extraData = [
                'latitude' => (float) $request->latitude,
                'longitude' => (float) $request->longitude,
            ];
        }

        $autoReply->update([
            'keyword' => strtolower(trim($request->keyword)),
            'match_type' => $request->match_type,
            'reply_type' => $replyType,
            'reply_text' => trim($request->reply_text ?? ''),
            'media_path' => $mediaPath,
            'media_name' => $mediaName,
            'extra_data' => $extraData,
        ]);

        return redirect()->route('chatbotwa.dashboard', ['tab' => 'rules'])->with('success', 'Aturan balasan otomatis berhasil diperbarui.');
    }

    public function toggleAutoReply(AutoReply $autoReply): RedirectResponse
    {
        $autoReply->update(['is_active' => !$autoReply->is_active]);

        return redirect()->route('chatbotwa.dashboard', ['tab' => 'rules'])->with('success', 'Status aturan berhasil diubah.');
    }

    public function destroyAutoReply(AutoReply $autoReply): RedirectResponse
    {
        if ($autoReply->media_path && Storage::disk('public')->exists($autoReply->media_path)) {
            Storage::disk('public')->delete($autoReply->media_path);
        }

        $autoReply->delete();

        return redirect()->route('chatbotwa.dashboard', ['tab' => 'rules'])->with('success', 'Aturan balasan otomatis berhasil dihapus.');
    }

    public function updateFallbackSettings(Request $request): RedirectResponse
    {
        $enabled = $request->has('fallback_enabled') ? '1' : '0';
        $text = trim($request->input('fallback_text', ''));

        ChatbotSetting::set('fallback_enabled', $enabled);
        if (!empty($text)) {
            ChatbotSetting::set('fallback_text', $text);
        }

        return redirect()->route('chatbotwa.dashboard', ['tab' => 'rules'])->with('success', 'Pengaturan pesan balasan default (fallback) berhasil diperbarui.');
    }

    public function updateMenuSettings(Request $request): RedirectResponse
    {
        $header = trim($request->input('menu_header', ''));
        $footer = trim($request->input('menu_footer', ''));

        if (!empty($header)) {
            ChatbotSetting::set('menu_header', $header);
        }
        ChatbotSetting::set('menu_footer', $footer);

        return redirect()->route('chatbotwa.dashboard', ['tab' => 'rules'])->with('success', 'Template menu interaktif WhatsApp berhasil diperbarui.');
    }

    public function regenerateApiKey(): RedirectResponse
    {
        $newKey = 'gowa_live_' . bin2hex(random_bytes(16));
        ChatbotSetting::set('api_gateway_key', $newKey);

        return redirect()->route('chatbotwa.dashboard', ['tab' => 'api'])->with('success', 'API Key pengembang baru berhasil dibuat.');
    }

    public function toggleApiGateway(): RedirectResponse
    {
        $current = ChatbotSetting::get('api_gateway_enabled', '1');
        $newVal = ($current === '1' || $current === 'true') ? '0' : '1';
        ChatbotSetting::set('api_gateway_enabled', $newVal);

        $msg = $newVal === '1' ? 'Akses API Gateway berhasil diaktifkan.' : 'Akses API Gateway berhasil dinonaktifkan.';

        return redirect()->route('chatbotwa.dashboard', ['tab' => 'api'])->with('success', $msg);
    }

    public function storeContact(Request $request, WhatsAppService $wa): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'category' => 'nullable|string|max:50',
        ]);

        $cleanPhone = $wa->formatPhone($request->phone);

        Contact::updateOrCreate(
            ['phone' => $cleanPhone],
            [
                'name' => trim($request->name),
                'category' => trim($request->category ?? 'Umum'),
            ]
        );

        return redirect()->route('chatbotwa.dashboard', ['tab' => 'contacts'])->with('success', 'Kontak berhasil disimpan.');
    }

    public function updateContact(Request $request, Contact $contact, WhatsAppService $wa): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'category' => 'nullable|string|max:50',
        ]);

        $cleanPhone = $wa->formatPhone($request->phone);

        $contact->update([
            'name' => trim($request->name),
            'phone' => $cleanPhone,
            'category' => trim($request->category ?? 'Umum'),
        ]);

        return redirect()->route('chatbotwa.dashboard', ['tab' => 'contacts'])->with('success', 'Kontak berhasil diperbarui.');
    }

    public function destroyContact(Contact $contact): RedirectResponse
    {
        $contact->delete();

        return redirect()->route('chatbotwa.dashboard', ['tab' => 'contacts'])->with('success', 'Kontak berhasil dihapus.');
    }

    public function storeTemplate(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => 'required|string|max:100',
            'content' => 'required|string',
            'category' => 'nullable|string|max:50',
        ]);

        MessageTemplate::create([
            'title' => trim($request->title),
            'content' => trim($request->content),
            'category' => trim($request->category ?: 'Umum'),
        ]);

        return redirect()->route('chatbotwa.dashboard', ['tab' => 'broadcast'])->with('success', 'Template pesan berhasil disimpan.');
    }

    public function destroyTemplate(MessageTemplate $template): RedirectResponse
    {
        $template->delete();

        return redirect()->route('chatbotwa.dashboard', ['tab' => 'broadcast'])->with('success', 'Template pesan berhasil dihapus.');
    }

    public function retryMessage(WhatsAppMessage $whatsAppMessage, WhatsAppService $wa): RedirectResponse
    {
        $sent = $wa->sendMessage($whatsAppMessage->sender_phone, $whatsAppMessage->body);
        $whatsAppMessage->update([
            'status' => $sent ? 'sent' : 'failed',
        ]);

        if ($sent) {
            return redirect()->route('chatbotwa.dashboard', ['tab' => 'logs'])->with('success', "Pesan ke {$whatsAppMessage->sender_phone} berhasil dikirim ulang.");
        }

        return redirect()->route('chatbotwa.dashboard', ['tab' => 'logs'])->with('error', 'Gagal mengirim ulang pesan. Pastikan WhatsApp sudah terhubung.');
    }

    public function retryAllFailed(WhatsAppService $wa): RedirectResponse
    {
        $failedMessages = WhatsAppMessage::where('direction', 'outbound')
            ->where('status', 'failed')
            ->get();

        if ($failedMessages->isEmpty()) {
            return redirect()->route('chatbotwa.dashboard', ['tab' => 'logs'])->with('success', 'Tidak ada pesan gagal yang perlu dikirim ulang.');
        }

        $successCount = 0;
        foreach ($failedMessages as $msg) {
            $sent = $wa->sendMessage($msg->sender_phone, $msg->body);
            if ($sent) {
                $msg->update(['status' => 'sent']);
                $successCount++;
            }
        }

        return redirect()->route('chatbotwa.dashboard', ['tab' => 'logs'])
            ->with('success', "Kirim ulang selesai: {$successCount} dari {$failedMessages->count()} pesan berhasil terkirim.");
    }

    public function pruneLogs(Request $request): RedirectResponse
    {
        $days = (int) $request->input('days', 90);
        $direction = $request->input('direction', 'older'); // 'older' (> X hari) atau 'newer' (< X hari)

        $cutoff = now()->subDays(max($days, 1));

        if ($direction === 'newer') {
            // Hapus pesan terdekat / terbaru (dalam X hari terakhir)
            $deletedCount = WhatsAppMessage::where('created_at', '>=', $cutoff)->delete();
            $msg = "Pembersihan selesai: {$deletedCount} riwayat pesan terdekat ({$days} hari terakhir) telah dihapus.";
        } else {
            // Hapus pesan paling lama (lebih lama dari X hari)
            $deletedCount = WhatsAppMessage::where('created_at', '<', $cutoff)->delete();
            $msg = "Pembersihan selesai: {$deletedCount} riwayat pesan yang lebih lama dari {$days} hari telah dihapus.";
        }

        return redirect()->route('chatbotwa.dashboard', ['tab' => 'logs'])
            ->with('success', $msg);
    }

    public function testApiSendMessage(Request $request, WhatsAppService $wa): JsonResponse
    {
        $validated = $request->validate([
            'phone' => 'required|string',
            'message' => 'required|string',
        ]);

        $phone = $wa->formatPhone($validated['phone']);
        $message = trim($validated['message']);
        $senderName = 'Penguji API Dashboard';

        $sent = $wa->sendMessage($phone, $message);

        $msgRecord = WhatsAppMessage::create([
            'chat_id' => $phone . '@s.whatsapp.net',
            'sender_phone' => $phone,
            'sender_name' => $senderName,
            'direction' => 'outbound',
            'body' => $message,
            'status' => $sent ? 'sent' : 'failed',
        ]);

        return response()->json([
            'success' => $sent,
            'status' => $sent ? 'sent' : 'failed',
            'message' => $sent ? 'Pesan WhatsApp berhasil dikirim.' : 'Pesan belum terkirim. WhatsApp belum terhubung, silakan scan QR di dashboard.',
            'data' => [
                'id' => $msgRecord->id,
                'phone' => $phone,
                'sender' => $senderName,
                'timestamp' => $msgRecord->created_at->toIso8601String(),
            ],
        ], $sent ? 200 : 502);
    }

    public function exportLogs()
    {
        $fileName = 'laporan-pesan-whatsapp-' . date('Y-m-d') . '.csv';
        $messages = WhatsAppMessage::latest()->get();

        $headers = [
            'Content-type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=$fileName",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $columns = ['ID', 'Waktu', 'Nomor Pengirim', 'Nama Pengirim', 'Arah', 'Isi Pesan', 'Status'];

        $callback = function () use ($messages, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($messages as $msg) {
                fputcsv($file, [
                    $msg->id,
                    $msg->created_at->format('Y-m-d H:i:s'),
                    $msg->sender_phone,
                    $msg->sender_name ?? '-',
                    $msg->direction === 'inbound' ? 'Masuk' : 'Keluar',
                    $msg->body,
                    $msg->status,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * API: Cek status terkini gateway/device
     */
    public function apiDeviceStatus(WhatsAppService $wa)
    {
        return response()->json($wa->getStatus());
    }

    /**
     * API: Ambil URL QR Code untuk Login
     */
    public function apiDeviceLoginQr(Request $request, WhatsAppService $wa)
    {
        $deviceId = $request->query('device_id', session('active_device_id', 'default'));

        return response()->json($wa->getLoginQr($deviceId));
    }

    /**
     * API: Ambil Pairing Code dengan Nomor HP
     */
    public function apiDevicePairCode(Request $request, WhatsAppService $wa)
    {
        $request->validate(['phone' => 'required|string']);
        $deviceId = $request->input('device_id', session('active_device_id', 'default'));

        return response()->json($wa->getLoginPairCode($request->phone, $deviceId));
    }

    /**
     * API: Tambah Perangkat Baru
     */
    public function apiDeviceAdd(Request $request, WhatsAppService $wa)
    {
        $request->validate(['device_id' => 'required|string|max:50']);
        $res = $wa->addDevice($request->device_id);

        return response()->json(array_merge($res, ['status' => $wa->getStatus()]));
    }

    /**
     * API: Pilih Perangkat Aktif
     */
    public function apiDeviceSelect(Request $request, WhatsAppService $wa)
    {
        $request->validate(['device_id' => 'required|string']);
        session(['active_device_id' => $request->device_id]);

        return response()->json([
            'success' => true,
            'message' => "Perangkat aktif diubah ke '{$request->device_id}'.",
            'status' => $wa->getStatus(),
        ]);
    }

    /**
     * API: Hapus Perangkat
     */
    public function apiDeviceRemove(Request $request, WhatsAppService $wa)
    {
        $request->validate(['device_id' => 'required|string']);
        $res = $wa->removeDevice($request->device_id);

        return response()->json(array_merge($res, ['status' => $wa->getStatus()]));
    }

    /**
     * API: Reconnect Perangkat
     */
    public function apiDeviceReconnect(Request $request, WhatsAppService $wa)
    {
        $deviceId = $request->input('device_id', session('active_device_id', 'default'));
        $res = $wa->reconnectDevice($deviceId);

        return response()->json(array_merge($res, ['status' => $wa->getStatus()]));
    }

    /**
     * API / Action: Logout WhatsApp
     */
    public function deviceLogout(Request $request, WhatsAppService $wa)
    {
        $deviceId = $request->input('device_id', session('active_device_id', 'default'));
        $res = $wa->logoutDevice($deviceId);
        if ($request->expectsJson()) {
            return response()->json(array_merge($res, ['status' => $wa->getStatus()]));
        }
        if ($res['success']) {
            return back()->with('success', "Berhasil memutuskan koneksi WhatsApp ({$deviceId}).");
        }

        return back()->with('error', $res['message'] ?? 'Gagal logout perangkat.');
    }

    /**
     * Simpan Formulir WhatsApp Baru (Submission)
     */
    public function storeForm(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'keyword' => 'required|string|max:50|unique:wa_forms,keyword',
            'title' => 'required|string|max:120',
            'description' => 'nullable|string|max:500',
            'completion_message' => 'nullable|string|max:1000',
            'questions' => 'required|array|min:1',
            'questions.*.key' => 'required|string|max:50',
            'questions.*.label' => 'required|string|max:100',
            'questions.*.question' => 'required|string|max:500',
        ]);

        WaForm::create([
            'keyword' => strtolower(trim($validated['keyword'])),
            'title' => trim($validated['title']),
            'description' => trim($validated['description'] ?? ''),
            'questions' => array_values($validated['questions']),
            'completion_message' => trim($validated['completion_message'] ?? ''),
            'is_active' => true,
        ]);

        return redirect()->route('chatbotwa.dashboard', ['tab' => 'rules'])
            ->with('success', 'Formulir WhatsApp berhasil dibuat!');
    }

    public function toggleForm(WaForm $waForm): RedirectResponse
    {
        $waForm->update(['is_active' => !$waForm->is_active]);

        return redirect()->route('chatbotwa.dashboard', ['tab' => 'rules'])
            ->with('success', 'Status formulir berhasil diubah.');
    }

    public function destroyForm(WaForm $waForm): RedirectResponse
    {
        $waForm->delete();

        return redirect()->route('chatbotwa.dashboard', ['tab' => 'rules'])
            ->with('success', 'Formulir WhatsApp berhasil dihapus.');
    }

    public function exportFormSubmissions()
    {
        $submissions = WaFormSubmission::with('form')->latest()->get();
        $filename = 'laporan-submission-wa-' . date('Y-m-d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($submissions): void {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF");
            fputcsv($file, ['Waktu', 'Formulir', 'Nomor WA', 'Nama Pengirim', 'Jawaban (JSON)']);

            foreach ($submissions as $sub) {
                fputcsv($file, [
                    $sub->created_at->format('Y-m-d H:i:s'),
                    $sub->form->title ?? '-',
                    $sub->sender_phone,
                    $sub->sender_name ?? '-',
                    json_encode($sub->answers, JSON_UNESCAPED_UNICODE),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Simpan Chatbot Flow Bercabang Baru
     */
    public function storeFlow(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'keyword' => 'required|string|max:50|unique:wa_flows,keyword',
            'title' => 'required|string|max:120',
            'welcome_message' => 'nullable|string|max:1000',
            'nodes_json' => 'required|string',
        ]);

        $nodes = json_decode($validated['nodes_json'], true);
        if (!is_array($nodes) || empty($nodes)) {
            return back()->with('error', 'Struktur langkah flow tidak valid atau kosong.');
        }

        WaFlow::create([
            'keyword' => strtolower(trim($validated['keyword'])),
            'title' => trim($validated['title']),
            'welcome_message' => trim($validated['welcome_message'] ?? ''),
            'nodes' => array_values($nodes),
            'is_active' => true,
        ]);

        return redirect()->route('chatbotwa.dashboard', ['tab' => 'rules'])
            ->with('success', 'Alur Chatbot (Flow) berhasil disimpan!');
    }

    public function toggleFlow(WaFlow $waFlow): RedirectResponse
    {
        $waFlow->update(['is_active' => !$waFlow->is_active]);

        return redirect()->route('chatbotwa.dashboard', ['tab' => 'rules'])
            ->with('success', 'Status alur chatbot berhasil diubah.');
    }

    public function destroyFlow(WaFlow $waFlow): RedirectResponse
    {
        $waFlow->delete();

        return redirect()->route('chatbotwa.dashboard', ['tab' => 'rules'])
            ->with('success', 'Alur Chatbot (Flow) berhasil dihapus.');
    }
}
