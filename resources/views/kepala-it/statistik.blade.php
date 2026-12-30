@extends('template')

@section('judul', 'Statistik & Analitik')

@section('konten')
@php
    $monthName    = \Carbon\Carbon::create()->month((int) $month)->translatedFormat('F');
    $currentYear  = (int) $year;
    $currentMonth = (int) $month;
@endphp

{{-- ═══════════════════════════════════════════ --}}
{{-- HEADER --}}
{{-- ═══════════════════════════════════════════ --}}
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h4 class="fw-bold mb-0">Statistik & Analitik</h4>
        <p class="text-muted mb-0">Analisis data tiket untuk mendukung pengambilan keputusan strategis</p>
    </div>
    <a href="{{ route('kepala.tickets.export') }}" class="btn btn-outline-danger">
        <i class="bi bi-download"></i> Export CSV
    </a>
</div>

{{-- ═══════════════════════════════════════════ --}}
{{-- STATISTIK GLOBAL — 5 KOLOM 1 BARIS --}}
{{-- ═══════════════════════════════════════════ --}}
<div class="row g-3 mb-4">

    {{-- 1. Total Tiket --}}
    <div class="col-6 col-md-4 col-lg">
        <div class="card card-custom p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <small class="text-muted fw-bold" style="font-size: 0.7rem;">TOTAL TIKET</small>
                <i class="bi bi-ticket-detailed text-secondary"></i>
            </div>
            <h2 class="fw-bold my-2">{{ $totalTiket }}</h2>
            <small class="text-muted" style="font-size: 0.75rem;">Semua tiket</small>
        </div>
    </div>

    {{-- 2. Selesai --}}
    <div class="col-6 col-md-4 col-lg">
        <div class="card card-custom p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <small class="text-muted fw-bold" style="font-size: 0.7rem;">SELESAI</small>
                <i class="bi bi-check-circle text-success"></i>
            </div>
            <h2 class="fw-bold my-2 text-success">{{ $totalSelesai }}</h2>
            <small class="text-muted" style="font-size: 0.75rem;">Selesai & ditutup</small>
        </div>
    </div>

    {{-- 3. Ditutup --}}
    <div class="col-6 col-md-4 col-lg">
        <div class="card card-custom p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <small class="text-muted fw-bold" style="font-size: 0.7rem;">DITUTUP</small>
                <i class="bi bi-check2-all text-primary"></i>
            </div>
            <h2 class="fw-bold my-2 text-primary">{{ $totalDitutup }}</h2>
            <small class="text-muted" style="font-size: 0.75rem;">Dikonfirmasi Mentor</small>
        </div>
    </div>

    {{-- 4. Sedang Ditangani --}}
    <div class="col-6 col-md-4 col-lg">
        <div class="card card-custom p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <small class="text-muted fw-bold" style="font-size: 0.7rem;">DITANGANI</small>
                <i class="bi bi-hourglass-split text-warning"></i>
            </div>
            <h2 class="fw-bold my-2 text-warning">{{ $sedangDitangani }}</h2>
            <small class="text-muted" style="font-size: 0.75rem;">Tiket aktif</small>
        </div>
    </div>

    {{-- 5. Avg Resolution --}}
    <div class="col-6 col-md-4 col-lg">
        <div class="card card-custom p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <small class="text-muted fw-bold" style="font-size: 0.7rem;">AVG PENYELESAIAN</small>
                <i class="bi bi-clock-history text-danger"></i>
            </div>
            <h2 class="fw-bold my-2" style="font-size: 1.3rem;">
                {{ $avgResolution }}
            </h2>
            <small class="text-muted" style="font-size: 0.75rem;">Rata-rata selesai</small>
        </div>
    </div>

</div>

{{-- ═══════════════════════════════════════════ --}}
{{-- CHART: TREN TIKET MASUK & SELESAI + FILTER + POP-UP DETAIL --}}
{{-- ═══════════════════════════════════════════ --}}
<div class="row g-3 mb-4">
    <div class="col-md-12">
        <div class="card card-custom p-4">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <div>
                    <h5 class="fw-bold mb-1">
                        <i class="bi bi-graph-up text-danger"></i> Tren Tiket Masuk & Selesai
                    </h5>
                    <small id="statTrendSubtitle" class="text-muted">
                        Periode: 12 Bulan Terakhir ({{ $currentYear }})
                    </small>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <select id="statTrendRange" class="form-select form-select-sm" style="width: auto; cursor: pointer;" onchange="renderStatTrendChart(this.value)">
                        <option value="month">Per Bulan ({{ substr($monthName, 0, 3) }})</option>
                        <option value="mtd">MTD (Month-to-Date)</option>
                        <option value="3m">3 Bulan Terakhir</option>
                        <option value="6m">6 Bulan Terakhir</option>
                        <option value="12m" selected>12 Bulan Terakhir</option>
                        <option value="ytd">YTD (Year-to-Date)</option>
                    </select>
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="openStatDetailModal()">
                        <i class="bi bi-info-circle"></i> Detail
                    </button>
                </div>
            </div>

            <div style="position: relative; height: 280px; width: 100%;">
                <canvas id="chartTren" style="cursor: pointer;"></canvas>
            </div>
            <div id="statTrendDetailBox" class="mt-3 p-2 px-3 rounded border small text-muted">
                Klik titik grafik untuk melihat rincian periode.
            </div>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════ --}}
{{-- CHART: KATEGORI TERATAS (DOUGHNUT + TABEL) --}}
{{-- ═══════════════════════════════════════════ --}}
<div class="row g-3">
    <div class="col-md-12">
        <div class="card card-custom p-4">
            <h5 class="fw-bold mb-1">
                <i class="bi bi-pie-chart text-danger"></i> Kategori Kendala Teratas
            </h5>
            <small class="text-muted d-block mb-3">Top 5 kategori dengan tiket terbanyak</small>

            @if($kategoriTop->count() > 0)
                <div class="row align-items-center g-3">

                    {{-- Chart Doughnut (KIRI) --}}
                    <div class="col-md-4">
                        <div style="position: relative; height: 240px; width: 100%;">
                            <canvas id="chartKategoriTop"></canvas>
                        </div>
                    </div>

                    {{-- Tabel (KANAN) --}}
                    <div class="col-md-8">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Kategori</th>
                                        <th class="text-end">Jumlah</th>
                                        <th class="text-end">Persentase</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($kategoriTop as $k)
                                        @php
                                            $persen = $totalTiket > 0
                                                ? round(($k->total / $totalTiket) * 100, 2)
                                                : 0;
                                        @endphp
                                        <tr>
                                            <td>
                                                <i class="bi bi-dot text-danger"></i>
                                                {{ $k->name }}
                                            </td>
                                            <td class="text-end">
                                                <strong>{{ $k->total }}</strong> tiket
                                            </td>
                                            <td class="text-end">
                                                <span class="badge badge-soft-danger rounded-pill px-3">
                                                    {{ $persen }}%
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-pie-chart fs-1 d-block mb-2"></i>
                    <p class="mb-0">Belum ada data kategori.</p>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════ --}}
{{-- MODAL POP-UP DETAIL & ANALISIS AI --}}
{{-- ═══════════════════════════════════════════ --}}
<div class="modal fade" id="modalStatDetail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="bi bi-stars text-danger"></i> Detail & Analisis Tren Tiket</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="statDetailBody"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-inamikro btn-sm" data-bs-dismiss="modal">Mengerti</button>
            </div>
        </div>
    </div>
</div>

{{-- Data Bridge (agar JS 100% aman dari SyntaxError Blade) --}}
<div id="stat-data" class="d-none"
     data-tickets='@json($ticketsJson)'
     data-trend='@json($monthlyTrend)'
     data-kategori='@json($kategoriTop->values())'
     data-year="{{ $currentYear }}"
     data-month="{{ $currentMonth }}"
     data-month-name="{{ $monthName }}">
</div>

{{-- ═══════════════════════════════════════════ --}}
{{-- SCRIPT CHART.JS --}}
{{-- ═══════════════════════════════════════════ --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    const statDataEl = document.getElementById('stat-data');
    function parseJsonSafe(val, fallback) {
        try { return JSON.parse(val); } catch (e) { return fallback; }
    }

    const yearTickets   = parseJsonSafe(statDataEl?.dataset.tickets, []);
    const monthlyTrend  = parseJsonSafe(statDataEl?.dataset.trend, []);
    const kategoriTop   = parseJsonSafe(statDataEl?.dataset.kategori, []);
    const currentYear   = Number(statDataEl?.dataset.year) || new Date().getFullYear();
    const currentMonth  = Number(statDataEl?.dataset.month) || (new Date().getMonth() + 1);
    const monthNameStr  = statDataEl?.dataset.monthName || 'Desember';

    let chartTrenInstance = null;

    function getThemeColors() {
        const s = getComputedStyle(document.documentElement);
        return {
            grid: s.getPropertyValue('--bs-border-color').trim() || 'rgba(0,0,0,0.08)',
            text: s.getPropertyValue('--bs-secondary-color').trim() || '#6c757d'
        };
    }

    function renderStatTrendChart(range = '12m') {
        const ctxTren = document.getElementById('chartTren');
        if (!ctxTren) return;
        const c = getThemeColors();

        let src = [];
        let subtitle = '';

        if (range === 'month' || range === 'mtd') {
            const daysInMonth = new Date(currentYear, currentMonth, 0).getDate();
            const maxDay = range === 'mtd' ? Math.min(daysInMonth, new Date().getDate()) : daysInMonth;
            for (let d = 1; d <= maxDay; d++) {
                const dayTickets = yearTickets.filter(t => t.month === currentMonth && t.day === d);
                const resolved   = dayTickets.filter(t => ['Selesai', 'Ditutup'].includes(t.status)).length;
                const met        = dayTickets.filter(t => t.sla_met === true).length;
                const totalResp  = dayTickets.filter(t => t.sla_met !== null).length;
                src.push({
                    label: String(d),
                    full: `${d} ${monthNameStr} ${currentYear}`,
                    incoming: dayTickets.length,
                    resolved: resolved,
                    sla: totalResp > 0 ? Math.round((met / totalResp) * 100) : 0
                });
            }
            subtitle = range === 'mtd'
                ? `Periode: MTD (1–${maxDay} ${monthNameStr} ${currentYear})`
                : `Periode: Per Bulan (${monthNameStr} ${currentYear})`;
        } else if (range === 'ytd') {
            src = monthlyTrend.slice(0, currentMonth);
            subtitle = `Periode: YTD (Jan–${monthNameStr} ${currentYear})`;
        } else if (range === '6m') {
            src = monthlyTrend.slice(-6);
            subtitle = `Periode: 6 Bulan Terakhir (${currentYear})`;
        } else if (range === '3m') {
            src = monthlyTrend.slice(-3);
            subtitle = `Periode: 3 Bulan Terakhir (${currentYear})`;
        } else {
            src = monthlyTrend;
            subtitle = `Periode: 12 Bulan Terakhir (${currentYear})`;
        }

        document.getElementById('statTrendSubtitle').textContent = subtitle;

        if (chartTrenInstance) chartTrenInstance.destroy();
        chartTrenInstance = new Chart(ctxTren, {
            type: 'line',
            data: {
                labels: src.map(d => d.label),
                datasets: [
                    {
                        label: 'Tiket Masuk',
                        data: src.map(d => d.incoming),
                        borderColor: '#d81b21',
                        backgroundColor: 'rgba(216, 27, 33, 0.12)',
                        tension: 0.35,
                        fill: true,
                        pointBackgroundColor: '#d81b21',
                        pointRadius: 4,
                        pointHoverRadius: 6
                    },
                    {
                        label: 'Tiket Selesai',
                        data: src.map(d => d.resolved),
                        borderColor: '#198754',
                        backgroundColor: 'rgba(25, 135, 84, 0.10)',
                        tension: 0.35,
                        fill: true,
                        pointBackgroundColor: '#198754',
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                onClick: (_, el) => {
                    if (!el.length) return;
                    const d = src[el[0].index];
                    document.getElementById('statTrendDetailBox').innerHTML =
                        `<strong>${d.full}:</strong> Masuk <strong>${d.incoming}</strong> tiket • Selesai <strong class="text-success">${d.resolved}</strong> • SLA <strong>${d.sla}%</strong>`;
                },
                plugins: {
                    legend: {
                        position: 'top',
                        labels: { usePointStyle: true, padding: 15, font: { size: 12 }, color: c.text }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 10,
                        callbacks: {
                            label: (context) => context.dataset.label + ': ' + context.parsed.y + ' tiket'
                        }
                    }
                },
                scales: {
                    x: { grid: { color: c.grid }, ticks: { color: c.text } },
                    y: { beginAtZero: true, grid: { color: c.grid }, ticks: { color: c.text, stepSize: 1 } }
                }
            }
        });
    }

    function openStatDetailModal() {
        const body = document.getElementById('statDetailBody');
        const totalIn  = yearTickets.length;
        const totalOut = yearTickets.filter(t => ['Selesai', 'Ditutup'].includes(t.status)).length;
        const peak     = monthlyTrend.length
            ? [...monthlyTrend].sort((a, b) => b.incoming - a.incoming)[0]
            : null;

        body.innerHTML = `
            <p><strong>Analisis Tren Tiket (${currentYear}):</strong> Sepanjang tahun ${currentYear} tercatat <strong>${totalIn}</strong> tiket masuk dan <strong>${totalOut}</strong> tiket selesai/ditutup.</p>
            <p><strong>Bulan Puncak:</strong> ${peak ? `Lonjakan tertinggi terjadi pada <strong>${peak.full}</strong> sebanyak <strong>${peak.incoming} tiket</strong>.` : 'Belum ada data bulanan.'}</p>
            <p><strong>Rekomendasi:</strong> Gunakan filter <em>Per Bulan / MTD / 3B / 6B / 12B / YTD</em> untuk memantau pola lonjakan dan prioritaskan perbaikan pada kategori kendala teratas.</p>
        `;
        new bootstrap.Modal(document.getElementById('modalStatDetail')).show();
    }

    document.addEventListener('DOMContentLoaded', function () {
        // ═══ Chart 1: Tren Tiket Masuk & Selesai (default 12 Bulan) ═══
        renderStatTrendChart('12m');

        // ═══ Chart 2: Kategori Teratas (Doughnut) ═══
        const ctxKategori = document.getElementById('chartKategoriTop');
        if (ctxKategori && kategoriTop.length > 0) {
            new Chart(ctxKategori, {
                type: 'doughnut',
                data: {
                    labels: kategoriTop.map(k => k.name),
                    datasets: [{
                        data: kategoriTop.map(k => Number(k.total)),
                        backgroundColor: ['#d81b21', '#ffc107', '#0d6efd', '#0dcaf0', '#198754'],
                        borderWidth: 2,
                        borderColor: '#fff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '65%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { usePointStyle: true, padding: 8, boxWidth: 8, boxHeight: 8, font: { size: 11 } }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            padding: 10,
                            callbacks: {
                                label: function (context) {
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = total > 0 ? ((context.parsed / total) * 100).toFixed(2) : 0;
                                    return context.label + ': ' + context.parsed + ' tiket (' + percentage + '%)';
                                }
                            }
                        }
                    }
                }
            });
        }
    });
</script>

@endsection