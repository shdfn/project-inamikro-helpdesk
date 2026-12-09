<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $userId = auth()->id();
        $filter = $request->input('filter', 'semua');

        $unreadIds = Notification::where('user_id', $userId)
            ->where('is_read', false)
            ->pluck('id')
            ->toArray();

        $unreadCount = count($unreadIds);

        $allNotifications = Notification::where('user_id', $userId)
            ->with(['ticket', 'sender'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Pisahkan khusus Balasan vs Tiket
        $replyNotifications = $allNotifications->filter(fn ($item) => $this->isReplyNotification($item))->values();
        $ticketNotifications = $allNotifications->filter(fn ($item) => $this->isTicketNotification($item))->values();

        $totalCount = $allNotifications->count();
        $ticketCount = $ticketNotifications->count();
        $replyCount = $replyNotifications->count();

        $notifications = match ($filter) {
            'belum_dibaca' => $allNotifications->whereIn('id', $unreadIds)->values(),
            'tiket' => $ticketNotifications,
            'balasan' => $replyNotifications,
            default => $allNotifications,
        };

        if ($unreadCount > 0) {
            Notification::where('user_id', $userId)
                ->where('is_read', false)
                ->update(['is_read' => true]);
        }

        return view('mentor.notifications.index', compact(
            'notifications',
            'filter',
            'unreadCount',
            'unreadIds',
            'totalCount',
            'ticketCount',
            'replyCount'
        ));
    }

    private function isReplyNotification(object $item): bool
    {
        $text = strtolower(($item->type ?? '') . ' ' . ($item->title ?? ''));
        return str_contains($text, 'balasan') || str_contains($text, 'reply') || str_contains($text, 'komentar');
    }

    private function isTicketNotification(object $item): bool
    {
        if ($this->isReplyNotification($item)) {
            return false;
        }

        $text = strtolower(($item->type ?? '') . ' ' . ($item->title ?? ''));
        return !is_null($item->ticket_id)
            || str_contains($text, 'tiket')
            || str_contains($text, 'ticket')
            || str_contains($text, 'selesai')
            || str_contains($text, 'ditutup')
            || str_contains($text, 'konfirmasi');
    }
}