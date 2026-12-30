<?php

namespace App\Http\Controllers\KepalaIT;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StatistikController extends Controller
{
    public function index(Request $request)
    {
        $month = (int) $request->input('month', now()->month);
        $year  = (int) $request->input('year', now()->year);

        // ═══ Statistik Global (bulan ini) ═══
        $totalTiket = Ticket::whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->count();

        $totalSelesai = Ticket::whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->whereIn('status', ['Selesai', 'Ditutup'])
            ->count();

        $totalDitutup = Ticket::whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->where('status', 'Ditutup')
            ->count();

        $sedangDitangani = Ticket::whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->whereIn('status', ['Baru', 'Ditangani IT', 'Dibalas IT', 'Dibalas Mentor'])
            ->count();

        // ═══ Avg Penyelesaian (format hari/jam/menit) ═══
        $avgResolutionRaw = Ticket::whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->whereNotNull('resolved_at')
            ->selectRaw('AVG(TIMESTAMPDIFF(MINUTE, created_at, resolved_at)) as avg_minutes')
            ->value('avg_minutes') ?? 0;

        $avgResolution = $this->formatDuration($avgResolutionRaw);

        // ═══ DATA TREN 1 TAHUN (JSON untuk filter Per Bulan / MTD / 3B / 6B / 12B / YTD) ═══
        $yearTickets = Ticket::with(['category'])
            ->whereYear('created_at', $year)
            ->get();

        $ticketsJson = $yearTickets->map(function ($t) {
            $respMin = $t->first_response_at
                ? max(0, $t->created_at->diffInMinutes($t->first_response_at))
                : null;

            return [
                'id'      => $t->id,
                'status'  => $t->status,
                'sla_met' => $respMin !== null ? $respMin <= 30 : null,
                'month'   => (int) $t->created_at->month,
                'day'     => (int) $t->created_at->day,
            ];
        })->values();

        $monthlyTrend = [];
        for ($m = 1; $m <= 12; $m++) {
            $mTickets = $yearTickets->filter(fn ($t) => (int) $t->created_at->month === $m);
            $mResp    = $mTickets->whereNotNull('first_response_at');
            $mSlaOk   = $mResp->filter(fn ($t) => $t->created_at->diffInMinutes($t->first_response_at) <= 30)->count();

            $monthlyTrend[] = [
                'month'    => $m,
                'label'    => Carbon::create()->month($m)->translatedFormat('M'),
                'full'     => Carbon::create()->month($m)->translatedFormat('F') . ' ' . $year,
                'incoming' => $mTickets->count(),
                'resolved' => $mTickets->whereIn('status', ['Selesai', 'Ditutup'])->count(),
                'sla'      => $mResp->count() > 0 ? round(($mSlaOk / $mResp->count()) * 100, 1) : 0,
            ];
        }

        // ═══ Kategori Top ═══
        $kategoriTop = DB::table('tickets')
            ->join('categories', 'tickets.category_id', '=', 'categories.id')
            ->whereMonth('tickets.created_at', $month)
            ->whereYear('tickets.created_at', $year)
            ->select('categories.name', DB::raw('COUNT(*) as total'))
            ->groupBy('categories.name')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        return view('kepala-it.statistik', compact(
            'totalTiket', 'totalSelesai', 'totalDitutup', 'sedangDitangani',
            'avgResolution', 'kategoriTop', 'month', 'year',
            'ticketsJson', 'monthlyTrend'
        ));
    }

    private function formatDuration($minutes)
    {
        if ($minutes < 60) {
            return round($minutes, 2) . ' menit';
        } elseif ($minutes < 1440) {
            $hours = floor($minutes / 60);
            $mins  = round($minutes % 60);
            return $hours . ' jam ' . $mins . ' menit';
        } else {
            $days  = floor($minutes / 1440);
            $hours = floor(($minutes % 1440) / 60);
            return $days . ' hari ' . $hours . ' jam';
        }
    }
}