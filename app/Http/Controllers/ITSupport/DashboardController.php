<?php

namespace App\Http\Controllers\ITSupport;

use App\Http\Controllers\Controller;
use App\Models\Ticket;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();
        $statusAktif = ['Ditangani IT', 'Dibalas IT', 'Dibalas Mentor'];

        $stats = [
            'masuk' => Ticket::where('status', 'Baru')->count(),
            'ditangani' => Ticket::where('it_support_id', $userId)->whereIn('status', $statusAktif)->count(),
            'menunggu' => Ticket::where('status', 'Baru')->whereNull('it_support_id')->count(),
            'selesai' => Ticket::where('it_support_id', $userId)->whereIn('status', ['Selesai', 'Ditutup'])->count(),
        ];

        // ⭐ GABUNGKAN TIKET: Baru (belum diambil) + Ditangani oleh saya
        $tickets = Ticket::with(['mentor', 'category'])
            ->where(function ($q) use ($userId) {
                $q->where(function ($q2) {
                    // Tiket baru yang belum diambil siapa pun
                    $q2->where('status', 'Baru')->whereNull('it_support_id');
                })->orWhere(function ($q2) use ($userId) {
                    // Tiket yang sedang ditangani oleh saya
                    $q2->where('it_support_id', $userId)
                       ->whereIn('status', ['Ditangani IT', 'Dibalas IT', 'Dibalas Mentor']);
                });
            })
            ->orderByRaw("FIELD(priority, 'Tinggi', 'Sedang', 'Rendah')")
            ->orderBy('created_at', 'asc')
            ->limit(10)
            ->get();

        return view('it-support.dashboard', compact('stats', 'tickets'));
    }
}