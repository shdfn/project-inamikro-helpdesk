<?php

namespace App\Http\Controllers\KepalaIT;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // ═══ Filter Periode (default: bulan ini) ═══
        $month = (int) $request->input('month', now()->month);
        $year  = (int) $request->input('year', now()->year);

        // ═══ Statistik Utama (berdasarkan filter periode) ═══
        $ticketsPeriod = Ticket::with(['mentor', 'itSupport', 'category'])
            ->whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->get();

        $total = $ticketsPeriod->count();

        $open = $ticketsPeriod->whereIn('status', [
            'Baru', 'Ditangani IT', 'Dibalas IT', 'Dibalas Mentor'
        ])->count();

        $closed = $ticketsPeriod->whereIn('status', [
            'Selesai', 'Ditutup'
        ])->count();

        $highPriority = $ticketsPeriod->where('priority', 'Tinggi')->count();

        // ═══ First Response Time (rata-rata & median menit) ═══
        $respondedTickets = $ticketsPeriod->whereNotNull('first_response_at');
        $responseMinutes  = $respondedTickets->map(function ($t) {
            return max(0, $t->created_at->diffInMinutes($t->first_response_at));
        })->sort()->values();

        $avgResponseRaw = $responseMinutes->count() > 0 ? $responseMinutes->avg() : 0;
        $avgResponse    = $this->formatDuration($avgResponseRaw);

        $medianResponseRaw = 0;
        $cnt = $responseMinutes->count();
        if ($cnt > 0) {
            $mid = intdiv($cnt, 2);
            $medianResponseRaw = ($cnt % 2 === 0)
                ? round(($responseMinutes[$mid - 1] + $responseMinutes[$mid]) / 2, 1)
                : round($responseMinutes[$mid], 1);
        }

        // ═══ SLA % (First Response ≤ 30 menit) ═══
        $totalRespon = $respondedTickets->count();
        $slaOk       = $responseMinutes->filter(fn ($m) => $m <= 30)->count();
        $slaPercent  = $totalRespon > 0
            ? round(($slaOk / $totalRespon) * 100, 1)
            : 0;

        // ═══ Resolution Time (rata-rata menit) ═══
        $avgResolutionRaw = Ticket::whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->whereNotNull('resolved_at')
            ->selectRaw('AVG(TIMESTAMPDIFF(MINUTE, created_at, resolved_at)) as avg_minutes')
            ->value('avg_minutes') ?? 0;

        $avgResolution = $this->formatDuration($avgResolutionRaw);

        // ═══ Performa per IT Support (bulan & tahun terpilih) ═══
        $itSupports = User::where('role', 'it_support')
            ->get()
            ->map(function ($it) use ($month, $year) {
                $totalTiket = Ticket::where('it_support_id', $it->id)
                    ->whereMonth('created_at', $month)
                    ->whereYear('created_at', $year)
                    ->whereNotNull('first_response_at')
                    ->count();

                $tiketSelesai = Ticket::where('it_support_id', $it->id)
                    ->whereMonth('created_at', $month)
                    ->whereYear('created_at', $year)
                    ->whereIn('status', ['Selesai', 'Ditutup'])
                    ->count();

                $tiketMenggantung = Ticket::where('it_support_id', $it->id)
                    ->whereMonth('created_at', $month)
                    ->whereYear('created_at', $year)
                    ->whereIn('status', ['Baru', 'Ditangani IT', 'Dibalas IT', 'Dibalas Mentor'])
                    ->count();

                $slaOkIt = Ticket::where('it_support_id', $it->id)
                    ->whereMonth('created_at', $month)
                    ->whereYear('created_at', $year)
                    ->whereNotNull('first_response_at')
                    ->whereRaw('TIMESTAMPDIFF(MINUTE, created_at, first_response_at) <= 30')
                    ->count();

                $avg = Ticket::where('it_support_id', $it->id)
                    ->whereMonth('created_at', $month)
                    ->whereYear('created_at', $year)
                    ->whereNotNull('first_response_at')
                    ->selectRaw('AVG(TIMESTAMPDIFF(MINUTE, created_at, first_response_at)) as m')
                    ->value('m') ?? 0;

                $it->initial           = strtoupper(substr($it->name, 0, 2));
                $it->total_tiket       = $totalTiket;
                $it->tiket_selesai     = $tiketSelesai;
                $it->tiket_menggantung = $tiketMenggantung;
                $it->sla_ok            = $slaOkIt;
                $it->sla_percentage    = $totalTiket > 0 ? round(($slaOkIt / $totalTiket) * 100, 1) : 0;
                $it->avg_response      = $this->formatDuration($avg);
                $it->status            = $it->sla_percentage >= 90
                    ? 'Excellent'
                    : ($it->sla_percentage >= 75 ? 'Baik' : 'Perlu Perbaikan');
                $it->status_class      = $it->sla_percentage >= 90
                    ? 'success'
                    : ($it->sla_percentage >= 75 ? 'warning' : 'danger');

                return $it;
            });

        // ═══ Kategori Populer (bulan & tahun terpilih) ═══
        $kategoriPopuler = DB::table('tickets')
            ->join('categories', 'tickets.category_id', '=', 'categories.id')
            ->whereMonth('tickets.created_at', $month)
            ->whereYear('tickets.created_at', $year)
            ->select('categories.name', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('categories.name')
            ->orderByDesc('jumlah')
            ->limit(5)
            ->get();

        // ═══ Tiket Lambat (> 120 menit belum selesai) ═══
        $lateTickets = Ticket::with(['mentor', 'itSupport', 'category'])
            ->whereIn('status', ['Baru', 'Ditangani IT', 'Dibalas IT', 'Dibalas Mentor'])
            ->whereRaw('TIMESTAMPDIFF(MINUTE, created_at, NOW()) > 120')
            ->orderByRaw("FIELD(priority, 'Tinggi', 'Sedang', 'Rendah')")
            ->orderBy('created_at', 'asc')
            ->limit(5)
            ->get();

        // ═══ Distribusi Status (sesuai periode filter) ═══
        $statusDistribusi = [
            'Baru'           => $ticketsPeriod->where('status', 'Baru')->count(),
            'Ditangani IT'   => $ticketsPeriod->where('status', 'Ditangani IT')->count(),
            'Dibalas IT'     => $ticketsPeriod->where('status', 'Dibalas IT')->count(),
            'Dibalas Mentor' => $ticketsPeriod->where('status', 'Dibalas Mentor')->count(),
            'Selesai'        => $ticketsPeriod->where('status', 'Selesai')->count(),
            'Ditutup'        => $ticketsPeriod->where('status', 'Ditutup')->count(),
        ];

        // ═══ DATA BI & DRILL-DOWN 1 TAHUN (JSON untuk Chart.js) ═══
        $yearTickets = Ticket::with(['category', 'itSupport', 'mentor'])
            ->whereYear('created_at', $year)
            ->get();

        $ticketsJson = $yearTickets->map(function ($t) {
            $respMin = $t->first_response_at
                ? max(0, $t->created_at->diffInMinutes($t->first_response_at))
                : null;

            return [
                'id'         => $t->id,
                'number'     => $t->ticket_number,
                'title'      => $t->title,
                'category'   => $t->category->name ?? 'Lainnya',
                'sub_cat'    => $this->detectSubCategory($t->title, $t->description, $t->category->name ?? ''),
                'priority'   => $t->priority,
                'status'     => $t->status,
                'tech'       => $t->itSupport->name ?? 'Belum Ditugaskan',
                'mentor'     => $t->mentor->name ?? '-',
                'resp_min'   => $respMin,
                'sla_met'    => $respMin !== null ? $respMin <= 30 : null,
                'month'      => (int) $t->created_at->month,
                'day'        => (int) $t->created_at->day,
                'date'       => $t->created_at->format('Y-m-d'),
                'date_label' => $t->created_at->translatedFormat('d M Y'),
                'url'        => route('kepala.tickets.show', $t->id),
            ];
        })->values();

        // Tren 12 Bulan pada tahun terpilih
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

        return view('kepala-it.dashboard', compact(
            'total', 'open', 'closed', 'highPriority',
            'avgResponse', 'medianResponseRaw', 'avgResolution',
            'slaPercent', 'slaOk', 'totalRespon',
            'itSupports', 'kategoriPopuler', 'lateTickets',
            'statusDistribusi', 'month', 'year',
            'ticketsJson', 'monthlyTrend'
        ));
    }

    /**
     * Pengelompokan sub-kategori spesifik dari judul & deskripsi tiket.
     */
    private function detectSubCategory(string $title, string $desc, string $category): string
    {
        $text = strtolower($title . ' ' . $desc);

        if (str_contains($text, 'struk') || str_contains($text, 'stuk') || str_contains($text, 'cetak')) {
            return 'Gagal Cetak Struk';
        }
        if (str_contains($text, 'login') || str_contains($text, 'email') || str_contains($text, 'username')) {
            return 'Autentikasi Akun';
        }
        if (str_contains($text, 'buka') || str_contains($text, 'stuck') || str_contains($text, 'boot')) {
            return 'Gagal Booting';
        }
        if (str_contains($text, 'loading') || str_contains($text, 'lambat')) {
            return 'Kecepatan Sistem';
        }
        if (str_contains($text, 'ilang') || str_contains($text, 'hilang') || str_contains($text, 'data')) {
            return 'Sinkronisasi Data';
        }
        if (str_contains($text, 'kasir') || str_contains($text, 'server')) {
            return 'Server / Kasir Error';
        }

        return match ($category) {
            'Login/Akses'  => 'Akses Modul',
            'Performa'     => 'Kecepatan Sistem',
            'Data'         => 'Integritas Data',
            'File/Dokumen' => 'Error Dokumen',
            default        => 'Umum',
        };
    }

    /**
     * Format durasi (menit) ke "X jam Y menit" atau "X hari Y jam".
     */
    private function formatDuration($minutes): string
    {
        if ($minutes < 60) {
            return round($minutes, 1) . ' mnt';
        } elseif ($minutes < 1440) {
            $hours = floor($minutes / 60);
            $mins  = round($minutes % 60);
            return $hours . ' jam ' . $mins . ' mnt';
        } else {
            $days  = floor($minutes / 1440);
            $hours = floor(($minutes % 1440) / 60);
            return $days . ' hari ' . $hours . ' jam';
        }
    }
}