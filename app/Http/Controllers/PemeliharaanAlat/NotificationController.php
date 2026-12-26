<?php

namespace App\Http\Controllers\PemeliharaanAlat;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function read(Request $request, string $notificationId): RedirectResponse
    {
        $user = $request->user();
        $fallbackUrl = route('pemeliharaanalat.reports.index');

        if (! $user) {
            return redirect($fallbackUrl);
        }

        $notification = $user->notifications()->where('id', $notificationId)->first();

        if (! $notification) {
            return redirect($fallbackUrl);
        }

        if ($notification->read_at === null) {
            $notification->markAsRead();
        }

        $targetUrl = $notification->data['url'] ?? $fallbackUrl;

        return redirect($targetUrl);
    }

    public function readAll(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user) {
            $user->unreadNotifications->markAsRead();
        }

        return back()->with('success', 'Semua notifikasi telah ditandai dibaca.');
    }
}
