<?php

namespace App\Http\Controllers\ITSupport;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();
        $year   = (int) now()->year;
        $statusAktif = ['Ditangani IT', 'Dibalas IT', 'Dibalas Mentor'];

        $stats = [
            'masuk'     => Ticket::where('status', 'Baru')->count(),
            'ditangani' => Ticket::where('it_support_id', $userId)->whereIn('status', $statusAktif)->count(),
            'menunggu'  => Ticket::where('status', 'Baru')->whereNull('it_support_id')->count(),
            'selesai'   => Ticket::where('it_support_id', $userId)->whereIn('status', ['Selesai', 'Ditutup'])->count(),
        ];

        // ═══ GABUNGKAN TIKET: Baru (belum diambil) + Ditangani oleh saya ═══
        $tickets = Ticket::with(['mentor', 'category'])
            ->where(function ($q) use ($userId) {
                $q->where(function ($q2) {
                    $q2->where('status', 'Baru')->whereNull('it_support_id');
                })->orWhere(function ($q2) use ($userId) {
                    $q2->where('it_support_id', $userId)
                       ->whereIn('status', ['Ditangani IT', 'Dibalas IT', 'Dibalas Mentor']);
                });
            })
            ->orderByRaw("FIELD(priority, 'Tinggi', 'Sedang', 'Rendah')")
            ->orderBy('created_at', 'asc')
            ->limit(10)
            ->get();

        // ═══ DATA SLA PRIBADI (HANYA TIKET MILIK TEKNISI YANG LOGIN) ═══
        $myTicketsYear = Ticket::with(['category', 'mentor'])
            ->where('it_support_id', $userId)
            ->whereYear('created_at', $year)
            ->get();

        $myResponded = $myTicketsYear->whereNotNull('first_response_at');
        $myTotalResp = $myResponded->count();
        $mySlaOk     = $myResponded->filter(fn ($t) => $t->created_at->diffInMinutes($t->first_response_at) <= 30)->count();
        $mySlaLate   = $myTotalResp - $mySlaOk;
        $mySlaPct    = $myTotalResp > 0 ? round(($mySlaOk / $myTotalResp) * 100, 1) : 0;

        $myMonthlySla = [];
        for ($m = 1; $m <= 12; $m++) {
            $mResp = $myResponded->filter(fn ($t) => (int) $t->created_at->month === $m);
            $mOk   = $mResp->filter(fn ($t) => $t->created_at->diffInMinutes($t->first_response_at) <= 30)->count();
            $myMonthlySla[] = [
                'month' => $m,
                'label' => Carbon::create()->month($m)->translatedFormat('M'),
                'full'  => Carbon::create()->month($m)->translatedFormat('F') . ' ' . $year,
                'sla'   => $mResp->count() > 0 ? round(($mOk / $mResp->count()) * 100, 1) : 0,
                'total' => $mResp->count(),
            ];
        }

        // ═══ KENDALA PALING SERING (Top 5 Kategori) ═══
        $topCategories = DB::table('tickets')
            ->join('categories', 'tickets.category_id', '=', 'categories.id')
            ->whereYear('tickets.created_at', $year)
            ->select('categories.name', DB::raw('COUNT(*) as total'))
            ->groupBy('categories.name')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $totalYearTickets = $topCategories->sum('total');

        // JSON untuk tabel riwayat SLA pribadi
        $myTicketsJson = $myTicketsYear->map(function ($t) {
            $respMin = $t->first_response_at
                ? max(0, $t->created_at->diffInMinutes($t->first_response_at))
                : null;

            return [
                'number'     => $t->ticket_number,
                'title'      => $t->title,
                'category'   => $t->category->name ?? '-',
                'resp_min'   => $respMin,
                'sla_met'    => $respMin !== null ? $respMin <= 30 : null,
                'status'     => $t->status,
                'date_label' => $t->created_at->translatedFormat('d M Y'),
                'url'        => route('it.tickets.show', $t->id),
            ];
        })->values();

        return view('it-support.dashboard', compact(
            'stats', 'tickets', 'year',
            'myTotalResp', 'mySlaOk', 'mySlaLate', 'mySlaPct',
            'myMonthlySla', 'topCategories', 'totalYearTickets',
            'myTicketsJson'
        ));
    }
}