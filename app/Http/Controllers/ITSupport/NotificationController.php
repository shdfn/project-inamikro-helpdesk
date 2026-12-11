<?php

namespace App\Http\Controllers\ITSupport;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $userId = auth()->id();
        $filter = $request->input('filter', 'semua');

        // 1. Ambil semua notifikasi (untuk menghitung dan memfilter)
        $allNotifications = Notification::where('user_id', $userId)
            ->with(['ticket', 'sender'])
            ->orderBy('created_at', 'desc')
            ->get();

        // 2. Ambil data yang belum dibaca
        $unreadIds = $allNotifications->where('is_read', false)->pluck('id')->toArray();
        $unreadCount = count($unreadIds);

        // 3. Kategorisasi Notifikasi
        $replyNotifications = $allNotifications->filter(fn ($item) => $this->isReplyNotification($item))->values();
        $ticketNotifications = $allNotifications->filter(fn ($item) => $this->isTicketNotification($item))->values();
        $resetPasswordNotifications = $allNotifications->filter(fn ($item) => $this->isResetPasswordNotification($item))->values();

        // 4. Hitung masing-masing kategori
        $totalCount = $allNotifications->count();
        $ticketCount = $ticketNotifications->count();
        $replyCount = $replyNotifications->count();
        $resetPasswordCount = $resetPasswordNotifications->count();

        // 5. Filter data berdasarkan tab yang dipilih
        $notifications = match ($filter) {
            'belum_dibaca' => $allNotifications->whereIn('id', $unreadIds)->values(),
            'tiket' => $ticketNotifications,
            'balasan' => $replyNotifications,
            'reset_password' => $resetPasswordNotifications,
            default => $allNotifications,
        };

        // 6. Tandai sudah dibaca SETELAH data difilter (agar badge "Baru" tetap muncul)
        if ($unreadCount > 0) {
            Notification::where('user_id', $userId)
                ->where('is_read', false)
                ->update(['is_read' => true]);
        }

        return view('it-support.notifications.index', compact(
            'notifications',
            'filter',
            'unreadCount',
            'unreadIds',
            'totalCount',
            'ticketCount',
            'replyCount',
            'resetPasswordCount'
        ));
    }

    private function isReplyNotification(object $item): bool
    {
        $text = strtolower(($item->type ?? '') . ' ' . ($item->title ?? ''));
        return str_contains($text, 'balasan') 
            || str_contains($text, 'reply') 
            || str_contains($text, 'komentar')
            || str_contains($text, 'pesan baru')
            || str_contains($text, 'pesan dari');
    }

    private function isTicketNotification(object $item): bool
    {
        // Jika ini notifikasi balasan atau reset password, jangan masukkan ke kategori tiket
        if ($this->isReplyNotification($item) || $this->isResetPasswordNotification($item)) {
            return false;
        }

        $text = strtolower(($item->type ?? '') . ' ' . ($item->title ?? ''));
        return !is_null($item->ticket_id)
            || str_contains($text, 'tiket')
            || str_contains($text, 'ticket')
            || str_contains($text, 'selesai')
            || str_contains($text, 'ditutup')
            || str_contains($text, 'konfirmasi')
            || str_contains($text, 'diambil alih')
            || str_contains($text, 'ditangani');
    }

    private function isResetPasswordNotification(object $item): bool
    {
        $text = strtolower(($item->type ?? '') . ' ' . ($item->title ?? ''));
        return str_contains($text, 'reset password') 
            || str_contains($text, 'password');
    }
}