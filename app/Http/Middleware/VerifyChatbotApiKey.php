<?php

namespace App\Http\Middleware;

use App\Models\ChatbotSetting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyChatbotApiKey
{
    /**
     * Handle an incoming API request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $enabled = ChatbotSetting::get('api_gateway_enabled', '1');
        if ($enabled === '0' || $enabled === 'false') {
            return response()->json([
                'success' => false,
                'message' => 'Layanan akses API Chatbot WA sedang dinonaktifkan oleh Administrator.',
            ], 403);
        }

        $apiKey = $request->header('X-API-KEY');
        if (! $apiKey && $request->hasHeader('Authorization')) {
            $header = $request->header('Authorization');
            if (str_starts_with($header, 'Bearer ')) {
                $apiKey = substr($header, 7);
            }
        }

        $validKey = ChatbotSetting::get('api_gateway_key');
        if (! $validKey) {
            $validKey = 'gowa_live_'.bin2hex(random_bytes(16));
            ChatbotSetting::set('api_gateway_key', $validKey);
        }

        if (empty($apiKey) || ! hash_equals($validKey, trim($apiKey))) {
            return response()->json([
                'success' => false,
                'message' => 'Autentikasi gagal: API Key tidak valid atau tidak disertakan pada header X-API-KEY.',
            ], 401);
        }

        return $next($request);
    }
}
