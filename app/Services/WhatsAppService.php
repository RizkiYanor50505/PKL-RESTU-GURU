<?php

namespace App\Services;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    protected string $baseUrl;

    protected string $username;

    protected string $password;

    public function __construct()
    {
        $this->baseUrl = (string) config('services.gowa.url', 'http://localhost:3000');
        $this->username = (string) config('services.gowa.user', '');
        $this->password = (string) config('services.gowa.pass', '');
    }

    /**
     * Helper HTTP client dengan Basic Auth dan X-Device-Id dinamis
     */
    protected function client(int $timeout = 10, ?string $deviceId = null)
    {
        $activeDevice = $deviceId;

        if (empty($activeDevice) && function_exists('session')) {
            try {
                $activeDevice = session('active_device_id');
            } catch (\Throwable $th) {
                $activeDevice = null;
            }
        }

        // Jika tidak ada di session (misal webhook / CLI background),
        // otomatis ambil perangkat yang terhubung tanpa rekursi client()
        if (empty($activeDevice)) {
            $activeDevice = $this->resolveConnectedDeviceId();
        }

        return Http::withBasicAuth($this->username, $this->password)
            ->withHeaders([
                'X-Device-Id' => $activeDevice ?: 'default',
                'User-Agent' => 'GOWA-Client',
            ])
            ->timeout($timeout);
    }

    /**
     * Ambil device ID yang sedang aktif dan terhubung (dengan direct request tanpa header device)
     */
    protected function resolveConnectedDeviceId(): string
    {
        static $resolvedId = null;

        if ($resolvedId !== null) {
            return $resolvedId;
        }

        try {
            $response = Http::withBasicAuth($this->username, $this->password)
                ->timeout(3)
                ->get("{$this->baseUrl}/devices");

            if ($response->successful()) {
                $raw = $response->json('results') ?? [];
                if (is_array($raw) && array_key_exists('data', $raw) && is_array($raw['data'])) {
                    $raw = $raw['data'];
                }
                if (is_array($raw)) {
                    $raw = array_values(array_filter($raw, 'is_array'));
                    foreach ($raw as $d) {
                        $state = $d['state'] ?? '';
                        if (in_array($state, ['logged_in', 'connected'], true) && ! empty($d['id'])) {
                            $resolvedId = $d['id'];

                            return $resolvedId;
                        }
                    }
                    if (! empty($raw[0]['id'])) {
                        $resolvedId = $raw[0]['id'];

                        return $resolvedId;
                    }
                }
            }
        } catch (\Throwable $th) {
        }

        $resolvedId = 'default';

        return $resolvedId;
    }

    /**
     * Ambil daftar seluruh perangkat yang terdaftar di GOWA
     */
    public function listDevices(): array
    {
        try {
            $response = $this->client(5)->get("{$this->baseUrl}/devices");
            if ($response->successful()) {
                $raw = $response->json('results') ?? [];
                if (is_array($raw) && array_key_exists('data', $raw) && is_array($raw['data'])) {
                    $raw = $raw['data'];
                }
                if (! is_array($raw)) {
                    return [];
                }
                $raw = array_values(array_filter($raw, 'is_array'));

                return array_map(function ($d) {
                    $state = $d['state'] ?? 'disconnected';
                    $isLoggedIn = in_array($state, ['logged_in', 'connected'], true) && (! empty($d['jid']) || ! empty($d['phone_number']) || $state === 'logged_in');
                    $phone = $d['phone_number'] ?? '';
                    if (! $phone && ! empty($d['jid'])) {
                        $phone = explode('@', explode(':', $d['jid'])[0])[0];
                    }

                    return [
                        'id' => $d['id'] ?? 'default',
                        'phone_number' => $phone,
                        'display_name' => $d['display_name'] ?? '',
                        'state' => $state,
                        'jid' => $d['jid'] ?? '',
                        'is_connected' => $isLoggedIn,
                        'created_at' => $d['created_at'] ?? null,
                    ];
                }, $raw);
            }

            return [];
        } catch (\Throwable $th) {
            return [];
        }
    }

    /**
     * Tambah perangkat baru ke GOWA
     */
    public function addDevice(string $deviceId): array
    {
        $cleanId = preg_replace('/[^a-zA-Z0-9_-]/', '', $deviceId) ?: 'default';
        try {
            $payload = [
                'device_id' => $cleanId,
                'webhook_url' => url('/api/webhook/whatsapp'),
            ];
            $webhookSecret = (string) config('services.gowa.webhook_secret', '');
            if ($webhookSecret !== '') {
                $payload['webhook_secret'] = $webhookSecret;
            }
            $response = $this->client(5, $cleanId)->post("{$this->baseUrl}/devices", $payload);
            if ($response->successful()) {
                return [
                    'success' => true,
                    'device' => $response->json('results'),
                    'message' => "Perangkat '{$cleanId}' berhasil ditambahkan.",
                ];
            }

            return [
                'success' => false,
                'message' => $response->json('message') ?? 'Gagal menambahkan perangkat.',
            ];
        } catch (\Throwable $th) {
            return [
                'success' => false,
                'message' => $th->getMessage(),
            ];
        }
    }

    /**
     * Hapus perangkat dari GOWA
     */
    public function removeDevice(string $deviceId): array
    {
        try {
            $response = $this->client(5, $deviceId)->delete("{$this->baseUrl}/devices/{$deviceId}");
            if ($response->successful()) {
                return ['success' => true, 'message' => "Perangkat '{$deviceId}' berhasil dihapus."];
            }

            return ['success' => false, 'message' => $response->json('message') ?? 'Gagal menghapus perangkat.'];
        } catch (\Throwable $th) {
            return ['success' => false, 'message' => $th->getMessage()];
        }
    }

    /**
     * Pastikan minimal ada 1 device terdaftar di GOWA
     */
    public function ensureDevice(string $deviceId = 'default'): void
    {
        $devices = $this->listDevices();
        foreach ($devices as $d) {
            if ($d['id'] === $deviceId) {
                return;
            }
        }
        $this->addDevice($deviceId);
    }

    /**
     * Ambil URL QR Code untuk login WhatsApp
     */
    public function getLoginQr(string $deviceId = 'default'): array
    {
        try {
            $this->ensureDevice($deviceId);

            // Cek apakah device sebenarnya sudah login / punya sesi tersimpan
            $statusRes = $this->client(4, $deviceId)->get("{$this->baseUrl}/devices/{$deviceId}/status");
            if ($statusRes->successful()) {
                $st = $statusRes->json('results') ?? [];
                if (! empty($st['is_logged_in'])) {
                    return [
                        'success' => true,
                        'already_connected' => true,
                        'device_id' => $deviceId,
                        'message' => 'Perangkat sudah terhubung ke WhatsApp.',
                    ];
                }
            }

            $response = $this->requestDeviceEndpoint('get', $deviceId, 'login', 'login', ['device_id' => $deviceId], 10);

            // Jika gagal karena sesi lama masih nyangkut (ErrQRStoreContainsID /ALREADY_LOGGED_IN),
            // bersihkan sesi lama otomatis lalu coba minta QR sekali lagi
            if (! $response->successful()) {
                $errCode = $response->json('code') ?? '';
                $errMsg = $response->json('message') ?? '';
                if (str_contains(strtolower($errMsg), 'session') || str_contains(strtolower($errMsg), 'already') || $errCode === 'ALREADY_LOGGED_IN') {
                    $this->logoutDevice($deviceId);
                    usleep(400000); // tunggu 0.4 detik
                    $response = $this->requestDeviceEndpoint('get', $deviceId, 'login', 'login', ['device_id' => $deviceId], 10);
                }
            }

            if ($response->successful()) {
                $results = $response->json('results') ?? [];
                $qrLink = $results['qr_link'] ?? null;
                if ($qrLink && str_starts_with($this->baseUrl, 'https://') && str_starts_with($qrLink, 'http://')) {
                    $qrLink = 'https://'.substr($qrLink, 7);
                }
                $qrDataUri = null;

                // Ambil gambar QR dan ubah ke base64 Data URI agar tidak pernah 404/hilang saat GOWA menghapus file temp setelah 30 detik
                if ($qrLink) {
                    try {
                        $imgRes = Http::timeout(5)->get($qrLink);
                        if ($imgRes->successful()) {
                            $qrDataUri = 'data:image/png;base64,'.base64_encode($imgRes->body());
                        }
                    } catch (\Throwable $e) {
                        // fallback ke qrLink biasa
                    }
                }

                return [
                    'success' => true,
                    'qr_link' => $qrDataUri ?: $qrLink,
                    'qr_duration' => 25, // Segarkan QR setiap 25 detik mengikuti rotasi token WhatsApp (~20-30 detik)
                    'device_id' => $results['device_id'] ?? $deviceId,
                ];
            }

            return [
                'success' => false,
                'message' => $response->json('message') ?? 'Gagal mengambil QR code',
            ];
        } catch (\Throwable $th) {
            return [
                'success' => false,
                'message' => $th->getMessage(),
            ];
        }
    }

    /**
     * Ambil Pairing Code (8 digit) dengan nomor HP
     */
    public function getLoginPairCode(string $phone, string $deviceId = 'default'): array
    {
        $cleanPhone = $this->formatPhone($phone);
        try {
            $this->ensureDevice($deviceId);
            $response = $this->requestDeviceEndpoint('get', $deviceId, 'login/code', 'login-with-code', [
                'phone' => $cleanPhone,
                'device_id' => $deviceId,
            ], 10);
            if ($response->successful()) {
                $results = $response->json('results') ?? [];

                return [
                    'success' => true,
                    'pair_code' => $results['pair_code'] ?? null,
                    'device_id' => $results['device_id'] ?? $deviceId,
                ];
            }

            return [
                'success' => false,
                'message' => $response->json('message') ?? 'Gagal mengambil pairing code',
            ];
        } catch (\Throwable $th) {
            return [
                'success' => false,
                'message' => $th->getMessage(),
            ];
        }
    }

    /**
     * Putuskan koneksi / Logout perangkat
     */
    public function logoutDevice(string $deviceId = 'default'): array
    {
        try {
            $response = $this->requestDeviceEndpoint('post', $deviceId, 'logout', 'logout', ['device_id' => $deviceId], 5);
            if ($response->successful()) {
                return ['success' => true, 'message' => 'Berhasil memutuskan koneksi WhatsApp'];
            }

            return ['success' => false, 'message' => $response->json('message') ?? 'Gagal logout'];
        } catch (\Throwable $th) {
            return ['success' => false, 'message' => $th->getMessage()];
        }
    }

    /**
     * Reconnect perangkat
     */
    public function reconnectDevice(string $deviceId = 'default'): array
    {
        try {
            $response = $this->requestDeviceEndpoint('post', $deviceId, 'reconnect', 'reconnect', ['device_id' => $deviceId], 5);
            if ($response->successful()) {
                return ['success' => true, 'message' => 'Berhasil meminta penyambungan ulang'];
            }

            return ['success' => false, 'message' => $response->json('message') ?? 'Gagal reconnect'];
        } catch (\Throwable $th) {
            return ['success' => false, 'message' => $th->getMessage()];
        }
    }

    /**
     * Panggil endpoint device GOWA terbaru (/devices/{id}/...) dengan fallback ke legacy (/app/...).
     *
     * @param  array<string, mixed>  $params
     */
    private function requestDeviceEndpoint(
        string $method,
        string $deviceId,
        string $devicePath,
        string $legacyPath,
        array $params = [],
        int $timeout = 10,
    ): Response {
        $client = $this->client($timeout, $deviceId);
        $deviceUrl = "{$this->baseUrl}/devices/{$deviceId}/{$devicePath}";
        $response = $method === 'post'
            ? $client->post($deviceUrl, $params)
            : $client->get($deviceUrl, $params);

        if ($response->status() === 404) {
            $legacyUrl = "{$this->baseUrl}/app/{$legacyPath}";

            return $this->client($timeout, $deviceId)->get($legacyUrl, $params);
        }

        return $response;
    }

    /**
     * Format nomor HP agar standar (628xxx)
     */
    public function formatPhone(string $phone): string
    {
        $clean = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($clean, '08')) {
            $clean = '62'.substr($clean, 1);
        }

        return $clean;
    }

    /**
     * Cek status gateway dan perangkat yang terhubung secara akurat
     */
    public function getStatus(): array
    {
        try {
            $response = $this->client(5)->get("{$this->baseUrl}/devices");

            if ($response->successful()) {
                $devices = $this->listDevices();
                $selectedId = session('active_device_id', 'default');

                $connectedDevices = array_values(array_filter($devices, fn ($d) => $d['is_connected']));
                $activeObj = null;

                // Cari device yang dipilih jika sudah konek
                foreach ($connectedDevices as $cd) {
                    if ($cd['id'] === $selectedId) {
                        $activeObj = $cd;
                        break;
                    }
                }
                // Jika belum ada, ambil device pertama yang sudah konek
                if (! $activeObj && count($connectedDevices) > 0) {
                    $activeObj = $connectedDevices[0];
                }

                $isConnected = $activeObj !== null;
                $deviceLabel = 'Belum Tertaut';
                if ($isConnected) {
                    $phoneLabel = $activeObj['phone_number'] ? '+'.$activeObj['phone_number'] : $activeObj['id'];
                    $nameLabel = $activeObj['display_name'] ? " ({$activeObj['display_name']})" : '';
                    $deviceLabel = $phoneLabel.$nameLabel;
                }

                return [
                    'online' => true,
                    'connected' => $isConnected,
                    'device' => $deviceLabel,
                    'active_id' => $activeObj['id'] ?? ($devices[0]['id'] ?? 'default'),
                    'active_phone' => $activeObj['phone_number'] ?? null,
                    'active_name' => $activeObj['display_name'] ?? null,
                    'active_jid' => $activeObj['jid'] ?? null,
                    'count' => count($devices),
                    'connected_count' => count($connectedDevices),
                    'devices' => $devices,
                    'message' => $isConnected ? 'WhatsApp Terhubung & Aktif' : 'Gateway Aktif - Silakan Scan QR WhatsApp',
                ];
            }

            return [
                'online' => false,
                'connected' => false,
                'device' => 'Gateway Offline',
                'active_id' => 'default',
                'active_phone' => null,
                'active_name' => null,
                'active_jid' => null,
                'count' => 0,
                'connected_count' => 0,
                'devices' => [],
                'message' => 'Respon gateway tidak valid',
            ];
        } catch (\Throwable $th) {
            return [
                'online' => false,
                'connected' => false,
                'device' => 'Gateway Offline',
                'active_id' => 'default',
                'active_phone' => null,
                'active_name' => null,
                'active_jid' => null,
                'count' => 0,
                'connected_count' => 0,
                'devices' => [],
                'message' => 'GOWA belum berjalan di '.$this->baseUrl,
            ];
        }
    }

    /**
     * Kirim pesan teks WhatsApp
     */
    public function sendMessage(string $phone, string $message): bool
    {
        $cleanPhone = $this->formatPhone($phone);

        try {
            $response = $this->client()->post("{$this->baseUrl}/send/message", [
                'phone' => $cleanPhone,
                'message' => $message,
            ]);

            return $response->successful();
        } catch (\Throwable $th) {
            Log::error('GOWA Send Message Failed: '.$th->getMessage());

            return false;
        }
    }

    /**
     * Kirim gambar (Foto / Brosur / Pamflet)
     */
    public function sendImage(string $phone, $imageFile, string $caption = '', bool $viewOnce = false): bool
    {
        $cleanPhone = $this->formatPhone($phone);

        try {
            $request = $this->client(30)->asMultipart();

            if (is_string($imageFile)) {
                // If it's a local file path
                $request->attach('image', file_get_contents($imageFile), basename($imageFile));
            } else {
                // UploadedFile instance
                $request->attach('image', file_get_contents($imageFile->getRealPath()), $imageFile->getClientOriginalName());
            }

            $response = $request->post("{$this->baseUrl}/send/image", [
                ['name' => 'phone', 'contents' => $cleanPhone],
                ['name' => 'caption', 'contents' => $caption],
                ['name' => 'view_once', 'contents' => $viewOnce ? 'true' : 'false'],
                ['name' => 'compress', 'contents' => 'true'],
            ]);

            return $response->successful();
        } catch (\Throwable $th) {
            Log::error('GOWA Send Image Failed: '.$th->getMessage());

            return false;
        }
    }

    /**
     * Kirim file dokumen (PDF, Docx, Zip, Excel)
     */
    public function sendFile(string $phone, $file, ?string $customFilename = null): bool
    {
        $cleanPhone = $this->formatPhone($phone);

        try {
            $request = $this->client(30)->asMultipart();

            if (is_string($file)) {
                $filename = $customFilename ?: basename($file);
                $request->attach('file', file_get_contents($file), $filename);
            } else {
                $filename = $customFilename ?: $file->getClientOriginalName();
                $request->attach('file', file_get_contents($file->getRealPath()), $filename);
            }

            $response = $request->post("{$this->baseUrl}/send/file", [
                ['name' => 'phone', 'contents' => $cleanPhone],
            ]);

            return $response->successful();
        } catch (\Throwable $th) {
            Log::error('GOWA Send File Failed: '.$th->getMessage());

            return false;
        }
    }

    /**
     * Kirim Polling interaktif ke WhatsApp
     */
    public function sendPoll(string $phone, string $question, array $options, int $maxAnswer = 1): bool
    {
        $cleanPhone = $this->formatPhone($phone);

        try {
            $response = $this->client()->post("{$this->baseUrl}/send/poll", [
                'phone' => $cleanPhone,
                'question' => $question,
                'options' => $options,
                'max_answer' => $maxAnswer,
            ]);

            return $response->successful();
        } catch (\Throwable $th) {
            Log::error('GOWA Send Poll Failed: '.$th->getMessage());

            return false;
        }
    }

    /**
     * Kirim kontak (vCard)
     */
    public function sendContact(string $phone, string $contactName, string $contactPhone): bool
    {
        $cleanPhone = $this->formatPhone($phone);

        try {
            $response = $this->client()->post("{$this->baseUrl}/send/contact", [
                'phone' => $cleanPhone,
                'contact_name' => $contactName,
                'contact_phone' => $this->formatPhone($contactPhone),
            ]);

            return $response->successful();
        } catch (\Throwable $th) {
            Log::error('GOWA Send Contact Failed: '.$th->getMessage());

            return false;
        }
    }

    /**
     * Kirim koordinat lokasi
     */
    public function sendLocation(string $phone, float $latitude, float $longitude): bool
    {
        $cleanPhone = $this->formatPhone($phone);

        try {
            $response = $this->client()->post("{$this->baseUrl}/send/location", [
                'phone' => $cleanPhone,
                'latitude' => (string) $latitude,
                'longitude' => (string) $longitude,
            ]);

            return $response->successful();
        } catch (\Throwable $th) {
            Log::error('GOWA Send Location Failed: '.$th->getMessage());

            return false;
        }
    }

    /**
     * Cek apakah nomor terdaftar di WhatsApp dan ambil avatar/status
     */
    public function checkUser(string $phone): ?array
    {
        $cleanPhone = $this->formatPhone($phone);

        try {
            $response = $this->client()->get("{$this->baseUrl}/user/check", [
                'phone' => $cleanPhone,
            ]);

            if ($response->successful()) {
                $results = $response->json('results');

                return [
                    'is_on_whatsapp' => $results['is_on_whatsapp'] ?? true,
                    'phone' => $cleanPhone,
                    'jid' => $results['jid'] ?? ($cleanPhone.'@s.whatsapp.net'),
                ];
            }

            return null;
        } catch (\Throwable $th) {
            Log::error('GOWA Check User Failed: '.$th->getMessage());

            return null;
        }
    }

    /**
     * Ambil avatar / foto profil WhatsApp pengguna
     */
    public function getUserAvatar(string $phone): ?string
    {
        $cleanPhone = $this->formatPhone($phone);

        try {
            $response = $this->client()->get("{$this->baseUrl}/user/avatar", [
                'phone' => $cleanPhone,
            ]);

            if ($response->successful()) {
                return $response->json('results.url');
            }

            return null;
        } catch (\Throwable $th) {
            return null;
        }
    }

    /**
     * Ambil daftar grup WhatsApp yang diikuti bot
     */
    public function getGroups(): array
    {
        try {
            $response = $this->client()->get("{$this->baseUrl}/user/my/groups");

            if ($response->successful()) {
                return $response->json('results.data') ?? ($response->json('results') ?? []);
            }

            return [];
        } catch (\Throwable $th) {
            Log::error('GOWA Get Groups Failed: '.$th->getMessage());

            return [];
        }
    }

    /**
     * Kirim video WhatsApp (MP4)
     */
    public function sendVideo(string $phone, $videoFile, string $caption = '', bool $viewOnce = false, bool $gifPlayback = false): bool
    {
        $cleanPhone = $this->formatPhone($phone);

        try {
            $request = $this->client(30)->asMultipart();

            if (is_string($videoFile)) {
                $request->attach('video', file_get_contents($videoFile), basename($videoFile));
            } else {
                $request->attach('video', file_get_contents($videoFile->getRealPath()), $videoFile->getClientOriginalName());
            }

            $response = $request->post("{$this->baseUrl}/send/video", [
                ['name' => 'phone', 'contents' => $cleanPhone],
                ['name' => 'caption', 'contents' => $caption],
                ['name' => 'view_once', 'contents' => $viewOnce ? 'true' : 'false'],
                ['name' => 'gif_playback', 'contents' => $gifPlayback ? 'true' : 'false'],
            ]);

            return $response->successful();
        } catch (\Throwable $th) {
            Log::error('GOWA Send Video Failed: '.$th->getMessage());

            return false;
        }
    }

    /**
     * Kirim pesan suara / audio (Voice Note / PTT)
     */
    public function sendAudio(string $phone, $audioFile, bool $ptt = false): bool
    {
        $cleanPhone = $this->formatPhone($phone);

        try {
            $request = $this->client(20)->asMultipart();

            if (is_string($audioFile)) {
                $request->attach('audio', file_get_contents($audioFile), basename($audioFile));
            } else {
                $request->attach('audio', file_get_contents($audioFile->getRealPath()), $audioFile->getClientOriginalName());
            }

            $response = $request->post("{$this->baseUrl}/send/audio", [
                ['name' => 'phone', 'contents' => $cleanPhone],
                ['name' => 'ptt', 'contents' => $ptt ? 'true' : 'false'],
            ]);

            return $response->successful();
        } catch (\Throwable $th) {
            Log::error('GOWA Send Audio Failed: '.$th->getMessage());

            return false;
        }
    }

    /**
     * Kirim stiker WhatsApp (WEBP)
     */
    public function sendSticker(string $phone, $stickerFile): bool
    {
        $cleanPhone = $this->formatPhone($phone);

        try {
            $request = $this->client(15)->asMultipart();

            if (is_string($stickerFile)) {
                $request->attach('sticker', file_get_contents($stickerFile), basename($stickerFile));
            } else {
                $request->attach('sticker', file_get_contents($stickerFile->getRealPath()), $stickerFile->getClientOriginalName());
            }

            $response = $request->post("{$this->baseUrl}/send/sticker", [
                ['name' => 'phone', 'contents' => $cleanPhone],
            ]);

            return $response->successful();
        } catch (\Throwable $th) {
            Log::error('GOWA Send Sticker Failed: '.$th->getMessage());

            return false;
        }
    }

    /**
     * Kirim link dengan preview
     */
    public function sendLink(string $phone, string $link, string $caption = ''): bool
    {
        $cleanPhone = $this->formatPhone($phone);

        try {
            $response = $this->client()->post("{$this->baseUrl}/send/link", [
                'phone' => $cleanPhone,
                'link' => $link,
                'caption' => $caption,
            ]);

            return $response->successful();
        } catch (\Throwable $th) {
            Log::error('GOWA Send Link Failed: '.$th->getMessage());

            return false;
        }
    }

    /**
     * Kirim chat presence (sedang mengetik / merekam audio)
     */
    public function sendChatPresence(string $phone, string $action = 'composing'): bool
    {
        $cleanPhone = $this->formatPhone($phone);

        try {
            $response = $this->client()->post("{$this->baseUrl}/send/chat-presence", [
                'phone' => $cleanPhone,
                'action' => $action, // 'composing', 'recording', 'paused'
            ]);

            return $response->successful();
        } catch (\Throwable $th) {
            Log::error('GOWA Chat Presence Failed: '.$th->getMessage());

            return false;
        }
    }

    /**
     * Kirim status online / offline
     */
    public function sendPresence(string $type = 'available'): bool
    {
        try {
            $response = $this->client()->post("{$this->baseUrl}/send/presence", [
                'type' => $type, // 'available', 'unavailable'
            ]);

            return $response->successful();
        } catch (\Throwable $th) {
            Log::error('GOWA Presence Failed: '.$th->getMessage());

            return false;
        }
    }

    /**
     * Reaksi pesan dengan Emoji
     */
    public function reactMessage(string $phone, string $messageId, string $emoji): bool
    {
        $cleanPhone = $this->formatPhone($phone);

        try {
            $response = $this->client()->post("{$this->baseUrl}/message/{$messageId}/reaction", [
                'phone' => $cleanPhone,
                'emoji' => $emoji,
            ]);

            return $response->successful();
        } catch (\Throwable $th) {
            Log::error('GOWA React Message Failed: '.$th->getMessage());

            return false;
        }
    }

    /**
     * Tarik / Hapus pesan untuk semua orang (Revoke)
     */
    public function revokeMessage(string $phone, string $messageId): bool
    {
        $cleanPhone = $this->formatPhone($phone);

        try {
            $response = $this->client()->post("{$this->baseUrl}/message/{$messageId}/revoke", [
                'phone' => $cleanPhone,
            ]);

            return $response->successful();
        } catch (\Throwable $th) {
            Log::error('GOWA Revoke Message Failed: '.$th->getMessage());

            return false;
        }
    }

    /**
     * Tandai pesan sebagai sudah dibaca (Centang Biru)
     */
    public function markAsRead(string $phone, string $messageId): bool
    {
        $cleanPhone = $this->formatPhone($phone);

        try {
            $response = $this->client()->post("{$this->baseUrl}/message/{$messageId}/read", [
                'phone' => $cleanPhone,
            ]);

            return $response->successful();
        } catch (\Throwable $th) {
            Log::error('GOWA Mark As Read Failed: '.$th->getMessage());

            return false;
        }
    }
}
