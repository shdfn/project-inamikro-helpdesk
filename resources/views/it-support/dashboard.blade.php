@extends('template')

@section('judul', 'Dashboard & Antrean')

@section('konten')
<style>
    .bi-kpi-card {
        border: 1px solid var(--bs-border-color);
        border-radius: 14px;
        transition: transform .18s ease, border-color .18s ease;
    }
    .bi-kpi-card:hover {
        transform: translateY(-2px);
        border-color: #d81b21 !important;
    }
    .bi-progress {
        height: 6px;
        border-radius: 99px;
        background-color: rgba(148, 163, 184, 0.25);
        overflow: hidden;
    }
    .bi-pill {
        border-radius: 99px;
        font-size: 0.78rem;
        font-weight: 600;
        padding: 5px 14px;
        border: 1px solid var(--bs-border-color);
        background: transparent;
        color: var(--bs-body-color);
        transition: all .15s ease;
    }
    .bi-pill.active, .bi-pill:hover {
        background-color: #d81b21;
        border-color: #d81b21;
        color: #fff;
    }
    .chart-clickable { cursor: pointer; }
</style>

{{-- ═══════════════════════════════════════════ --}}
{{-- VIEW 1: DASHBOARD UTAMA IT SUPPORT          --}}
{{-- ═══════════════════════════════════════════ --}}
<div id="view-it-home">

{{-- HEADER SAPAAN --}}
<div class="card card-custom bi-kpi-card p-4 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Selamat datang, {{ auth()->user()->name }} 👋</h3>
        <p class="text-muted mb-0">Berikut tiket yang perlu Anda tangani beserta ringkasan kendala paling sering & SLA pribadi Anda.</p>
    </div>
</div>

{{-- 4 KARTU RINGKASAN IT SUPPORT --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card card-custom bi-kpi-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <small class="text-muted fw-bold text-uppercase" style="font-size: 0.68rem;">Tiket Masuk</small>
                <i class="bi bi-inbox text-info fs-5"></i>
            </div>
            <h2 class="fw-bold mb-1">{{ $stats['masuk'] ?? 0 }}</h2>
            <small class="text-success fw-semibold" style="font-size: 0.72rem;">Antrean baru</small>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card card-custom bi-kpi-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <small class="text-muted fw-bold text-uppercase" style="font-size: 0.68rem;">Sedang Ditangani</small>
                <i class="bi bi-wrench text-danger fs-5"></i>
            </div>
            <h2 class="fw-bold mb-1">{{ $stats['ditangani'] ?? 0 }}</h2>
            <small class="text-muted fw-semibold" style="font-size: 0.72rem;">Tiket aktif Anda</small>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card card-custom bi-kpi-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <small class="text-muted fw-bold text-uppercase" style="font-size: 0.68rem;">Menunggu</small>
                <i class="bi bi-hourglass-split text-warning fs-5"></i>
            </div>
            <h2 class="fw-bold mb-1">{{ $stats['menunggu'] ?? 0 }}</h2>
            <small class="text-muted fw-semibold" style="font-size: 0.72rem;">Belum diambil</small>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card card-custom bi-kpi-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <small class="text-muted fw-bold text-uppercase" style="font-size: 0.68rem;">Selesai</small>
                <i class="bi bi-check-circle text-success fs-5"></i>
            </div>
            <h2 class="fw-bold mb-1 text-success">{{ $stats['selesai'] ?? 0 }}</h2>
            <small class="text-success fw-semibold" style="font-size: 0.72rem;">Sudah dituntaskan</small>
        </div>
    </div>
</div>

{{-- TABEL TIKET MASUK --}}
<div class="card card-custom bi-kpi-card mb-4 overflow-hidden">
    <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-ticket-perforated text-danger fs-5"></i>
            <h5 class="fw-bold mb-0">Tiket Masuk</h5>
        </div>
        <a href="{{ Route::has('it.tickets.index') ? route('it.tickets.index') : (Route::has('it.dashboard') ? route('it.dashboard') : '#') }}" class="text-decoration-none text-danger small fw-bold">
            Lihat Semua <i class="bi bi-arrow-right"></i>
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4">ID Tiket</th>
                    <th>Judul Kendala</th>
                    <th>Kategori</th>
                    <th>Prioritas</th>
                    <th>Pelapor</th>
                    <th>Status</th>
                    <th>Waktu Masuk</th>
                    <th class="pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tickets as $t)
                    <tr onclick="window.location='{{ route('it.tickets.show', $t->id) }}'" style="cursor: pointer;">
                        <td class="ps-4 fw-bold">#{{ $t->ticket_number }}</td>
                        <td class="fw-semibold">{{ $t->title }}</td>
                        <td>{{ $t->category->name ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $t->priority === 'Tinggi' ? 'badge-soft-danger' : ($t->priority === 'Rendah' ? 'badge-soft-info' : 'badge-soft-warning') }} rounded-pill px-3">
                                {{ $t->priority }}
                            </span>
                        </td>
                        <td>
                            <i class="bi bi-person-circle text-muted me-1"></i>
                            {{ $t->mentor->name ?? '-' }}
                        </td>
                        <td>
                            <span class="badge {{ $t->status_badge_class ?? 'badge-soft-danger' }} rounded-pill px-3">
                                {{ $t->status_short ?? $t->status }}
                            </span>
                        </td>
                        <td class="text-muted small">{{ $t->created_at->translatedFormat('d M Y H:i') }}</td>
                        <td class="pe-4">
                            <a href="{{ route('it.tickets.show', $t->id) }}" class="btn btn-inamikro btn-sm rounded-3 px-3" onclick="event.stopPropagation();">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-2 d-block mb-1"></i>
                            Tidak ada tiket masuk saat ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- BAGIAN 1: KENDALA PALING SERING --}}
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card card-custom bi-kpi-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-start mb-3 flex-wrap gap-2">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center text-danger border border-danger-subtle bg-danger-subtle"
                         style="width: 42px; height: 42px;">
                        <i class="bi bi-exclamation-circle fs-5"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0">Kendala Paling Sering</h5>
                        <small class="text-muted">Top 5 kategori terbanyak sepanjang {{ $year }} • Klik batang untuk rincian</small>
                    </div>
                </div>
                <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="switchItView('issues'); selectItIssueCat('Semua');">
                    Lihat Rincian <i class="bi bi-arrow-right"></i>
                </button>
            </div>
            <div style="position: relative; height: 220px; width: 100%;">
                <canvas id="itChartKategori" class="chart-clickable"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card card-custom bi-kpi-card p-4 h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <h6 class="fw-bold mb-0">Ringkasan Kategori</h6>
                    <span class="badge badge-soft-danger rounded-pill">Aktif</span>
                </div>
                <small class="text-muted d-block mb-3">Klik kategori untuk membuka rincian</small>
                @forelse($topCategories as $cat)
                    @php
                        $pct = $totalYearTickets > 0 ? round(($cat->total / $totalYearTickets) * 100) : 0;
                    @endphp
                    <div class="mb-3" style="cursor: pointer;" data-category="{{ $cat->name }}" onclick="switchItView('issues'); selectItIssueCat(this.dataset.category);">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="fw-semibold">{{ $cat->name }}</span>
                            <span class="text-muted"><strong>{{ $cat->total }}</strong> ({{ $pct }}%)</span>
                        </div>
                        <div class="bi-progress">
                            <div class="h-100 bg-danger" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted small text-center py-4 mb-0">Belum ada data kategori.</p>
                @endforelse
            </div>
            <div class="mt-3 pt-2 border-top d-flex justify-content-between align-items-center small">
                <span class="text-muted">Total tahun {{ $year }}:</span>
                <strong>{{ $totalYearTickets }} tiket</strong>
            </div>
        </div>
    </div>
</div>

{{-- BAGIAN 2: SLA SAYA (PRIBADI) --}}
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card card-custom bi-kpi-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-start mb-3 flex-wrap gap-2">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center text-success border border-success-subtle bg-success-subtle"
                         style="width: 42px; height: 42px;">
                        <i class="bi bi-person-check fs-5"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0">SLA Saya — {{ auth()->user()->name }}</h5>
                        <small class="text-muted">Kepatuhan target respon pribadi (≤ 30 menit) sepanjang {{ $year }}</small>
                    </div>
                </div>
                <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3" onclick="switchItView('sla')">
                    Lihat Rincian <i class="bi bi-arrow-right"></i>
                </button>
            </div>
            <div style="position: relative; height: 220px; width: 100%;">
                <canvas id="itChartMySla" class="chart-clickable"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card card-custom bi-kpi-card p-4 h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">Skor SLA Pribadi</h6>
                    <span class="badge {{ $mySlaPct >= 90 ? 'badge-soft-success' : 'badge-soft-danger' }} rounded-pill">Target ≥ 90%</span>
                </div>
                <div class="p-3 rounded-3 border bg-body-tertiary mb-3">
                    <div class="d-flex justify-content-between align-items-end mb-2">
                        <div>
                            <small class="text-muted d-block">{{ auth()->user()->name }}</small>
                            <h2 class="fw-bold mb-0 {{ $mySlaPct >= 90 ? 'text-success' : 'text-danger' }}">{{ $mySlaPct }}%</h2>
                        </div>
                        <span class="badge {{ $mySlaPct >= 90 ? 'badge-soft-success' : 'badge-soft-danger' }} rounded-pill">{{ $mySlaOk }}/{{ $myTotalResp }} tepat</span>
                    </div>
                    <div class="bi-progress mb-3">
                        <div class="h-100 {{ $mySlaPct >= 90 ? 'bg-success' : 'bg-danger' }}" style="width: {{ $mySlaPct }}%"></div>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <div class="p-2 rounded border bg-body text-center">
                                <small class="text-muted d-block" style="font-size: 0.7rem;">Tepat Waktu</small>
                                <strong class="text-success">{{ $mySlaOk }} tiket</strong>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 rounded border bg-body text-center">
                                <small class="text-muted d-block" style="font-size: 0.7rem;">Melebihi SLA</small>
                                <strong class="text-danger">{{ $mySlaLate }} tiket</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="pt-2 border-top d-flex justify-content-between align-items-center small">
                <span class="text-muted">Status: <strong class="{{ $mySlaPct >= 90 ? 'text-success' : 'text-danger' }}">{{ $mySlaPct >= 90 ? 'Memenuhi Target' : 'Perlu Ditingkatkan' }}</strong></span>
                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" onclick="switchItView('sla')">
                    Riwayat Tiket
                </button>
            </div>
        </div>
    </div>
</div>

</div> {{-- END #view-it-home --}}

{{-- ═══════════════════════════════════════════ --}}
{{-- VIEW 2: RINCIAN PERFORMA IT SUPPORT (SLA)   --}}
{{-- ═══════════════════════════════════════════ --}}
<div id="view-it-sla" class="d-none">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div class="d-flex align-items-center gap-3">
            <button type="button" class="btn btn-sm btn-outline-secondary rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;" onclick="switchItView('home')">
                <i class="bi bi-arrow-left"></i>
            </button>
            <div>
                <h3 class="fw-bold mb-0">Rincian Performa IT Support</h3>
                <small class="text-muted">Monitoring individu — {{ auth()->user()->name }} ({{ $year }})</small>
            </div>
        </div>
        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" onclick="switchItView('home')">
            <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
        </button>
    </div>

    {{-- 4 KARTU KPI SLA --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card card-custom bi-kpi-card p-3 h-100">
                <small class="text-muted fw-bold text-uppercase" style="font-size: 0.68rem;">Total Ditangani</small>
                <h2 class="fw-bold my-1" id="slaDetTotal">{{ $myTotalResp }}</h2>
                <div class="bi-progress mt-2"><div class="h-100 bg-danger" style="width: 100%"></div></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card card-custom bi-kpi-card p-3 h-100">
                <small class="text-muted fw-bold text-uppercase" style="font-size: 0.68rem;">Kepatuhan SLA</small>
                <h2 class="fw-bold my-1 {{ $mySlaPct >= 90 ? 'text-success' : 'text-danger' }}" id="slaDetPct">{{ $mySlaPct }}%</h2>
                <div class="bi-progress mt-2"><div class="h-100 {{ $mySlaPct >= 90 ? 'bg-success' : 'bg-danger' }}" style="width: {{ $mySlaPct }}%"></div></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card card-custom bi-kpi-card p-3 h-100">
                <small class="text-muted fw-bold text-uppercase" style="font-size: 0.68rem;">Tepat Waktu</small>
                <h2 class="fw-bold my-1" id="slaDetOk">{{ $mySlaOk }}</h2>
                <div class="bi-progress mt-2"><div class="h-100 bg-info" style="width: {{ $myTotalResp > 0 ? round(($mySlaOk / $myTotalResp) * 100) : 0 }}%"></div></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card card-custom bi-kpi-card p-3 h-100">
                <small class="text-muted fw-bold text-uppercase" style="font-size: 0.68rem;">Melebihi SLA</small>
                <h2 class="fw-bold my-1 text-danger" id="slaDetLate">{{ $mySlaLate }}</h2>
                <div class="bi-progress mt-2"><div class="h-100 bg-danger" style="width: {{ $myTotalResp > 0 ? round(($mySlaLate / $myTotalResp) * 100) : 0 }}%"></div></div>
            </div>
        </div>
    </div>

    {{-- GRAFIK BATANG SLA TAHUNAN -> HARIAN --}}
    <div class="card card-custom bi-kpi-card p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
            <div>
                <h6 class="fw-bold mb-0"><i class="bi bi-bar-chart-line text-danger me-1"></i> Performa SLA IT Support (Tahunan → Harian)</h6>
                <small id="itSlaDrillSub" class="text-muted">Performa SLA bulanan ({{ auth()->user()->name }}) • Klik batang bulan untuk rincian per hari</small>
            </div>
            <button type="button" id="btnResetItSlaDrill" class="btn btn-sm btn-outline-danger rounded-pill px-3 d-none" onclick="resetItSlaDrill()">
                ← Kembali ke 1 Tahun
            </button>
        </div>
        <div style="position: relative; height: 240px; width: 100%;">
            <canvas id="itSlaDrillChart" class="chart-clickable"></canvas>
        </div>
        <div id="itSlaDrillCap" class="mt-3 p-2 px-3 rounded-3 border bg-body-tertiary small text-muted">
            Klik salah satu bulan (<strong>Jan–Des</strong>) di grafik batang untuk masuk ke rincian <strong>per hari</strong>.
        </div>
    </div>

    {{-- GRAFIK TREN JENIS TIKET --}}
    <div class="card card-custom bi-kpi-card p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h6 class="fw-bold mb-0">Tren Jenis Tiket yang Ditangani</h6>
                <small class="text-muted">Distribusi bulanan jenis tiket yang ditangani {{ auth()->user()->name }} sepanjang {{ $year }}</small>
            </div>
        </div>
        <div style="position: relative; height: 240px; width: 100%;">
            <canvas id="itSlaTrendChart"></canvas>
        </div>
    </div>

    {{-- TABEL DAFTAR TIKET TEKNISI --}}
    <div class="card card-custom bi-kpi-card overflow-hidden">
        <div class="p-3 px-4 border-bottom">
            <h6 class="fw-bold mb-0">Daftar Tiket Teknisi ({{ auth()->user()->name }})</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Kendala</th>
                        <th>Kategori</th>
                        <th>Teknisi</th>
                        <th>Respon</th>
                        <th class="pe-4">SLA</th>
                    </tr>
                </thead>
                <tbody id="itSlaDetailTbody"></tbody>
            </table>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════ --}}
{{-- VIEW 3: RINCIAN KENDALA PALING SERING       --}}
{{-- ═══════════════════════════════════════════ --}}
<div id="view-it-issues" class="d-none">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div class="d-flex align-items-center gap-3">
            <button type="button" class="btn btn-sm btn-outline-secondary rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;" onclick="switchItView('home')">
                <i class="bi bi-arrow-left"></i>
            </button>
            <div>
                <h3 class="fw-bold mb-0">Rincian Kendala Paling Sering</h3>
                <small class="text-muted">Pengelompokan kategori utama & sub-kategori spesifik ({{ $year }})</small>
            </div>
        </div>
        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" onclick="switchItView('home')">
            <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
        </button>
    </div>

    {{-- PILL SELECTOR KATEGORI --}}
    <div class="d-flex flex-wrap gap-2 mb-3" id="itIssueCatTabs">
        <button type="button" class="bi-pill active" onclick="selectItIssueCat('Semua')">Semua</button>
        @foreach($topCategories as $cat)
            <button type="button" class="bi-pill" onclick="selectItIssueCat('{{ addslashes($cat->name) }}')">{{ $cat->name }}</button>
        @endforeach
    </div>

    {{-- 4 KARTU KPI KATEGORI --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card card-custom bi-kpi-card p-3 h-100">
                <small class="text-muted fw-bold text-uppercase" style="font-size: 0.68rem;">Total Tiket</small>
                <h2 class="fw-bold my-1" id="issDetTotal">0</h2>
                <div class="bi-progress mt-2"><div class="h-100 bg-danger" style="width: 100%"></div></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card card-custom bi-kpi-card p-3 h-100">
                <small class="text-muted fw-bold text-uppercase" style="font-size: 0.68rem;">Persentase Total</small>
                <h2 class="fw-bold my-1 text-danger" id="issDetShare">0%</h2>
                <div class="bi-progress mt-2"><div class="h-100 bg-danger" id="issDetShareBar" style="width: 0%"></div></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card card-custom bi-kpi-card p-3 h-100">
                <small class="text-muted fw-bold text-uppercase" style="font-size: 0.68rem;">Prioritas Tinggi</small>
                <h2 class="fw-bold my-1 text-danger" id="issDetHigh">0</h2>
                <div class="bi-progress mt-2"><div class="h-100 bg-danger" id="issDetHighBar" style="width: 0%"></div></div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card card-custom bi-kpi-card p-3 h-100">
                <small class="text-muted fw-bold text-uppercase" style="font-size: 0.68rem;">Tingkat Selesai</small>
                <h2 class="fw-bold my-1 text-success" id="issDetResolved">0%</h2>
                <div class="bi-progress mt-2"><div class="h-100 bg-success" id="issDetResolvedBar" style="width: 0%"></div></div>
            </div>
        </div>
    </div>

    {{-- GRAFIK BATANG KENDALA TAHUNAN -> HARIAN --}}
    <div class="card card-custom bi-kpi-card p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
            <div>
                <h6 class="fw-bold mb-0"><i class="bi bi-exclamation-circle text-danger me-1"></i> Kendala Paling Sering (Tahunan → Harian)</h6>
                <small id="itIssDrillSub" class="text-muted">Volume kendala bulanan (Semua) • Klik batang bulan untuk rincian per hari</small>
            </div>
            <button type="button" id="btnResetItIssDrill" class="btn btn-sm btn-outline-danger rounded-pill px-3 d-none" onclick="resetItIssDrill()">
                ← Kembali ke 1 Tahun
            </button>
        </div>
        <div style="position: relative; height: 240px; width: 100%;">
            <canvas id="itIssDrillChart" class="chart-clickable"></canvas>
        </div>
        <div id="itIssDrillCap" class="mt-3 p-2 px-3 rounded-3 border bg-body-tertiary small text-muted">
            Klik salah satu bulan (<strong>Jan–Des</strong>) di grafik batang untuk masuk ke rincian <strong>per hari</strong>.
        </div>
    </div>

    {{-- TREN KENDALA & SUB-KATEGORI --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="card card-custom bi-kpi-card p-4 h-100">
                <h6 class="fw-bold mb-0">Tren Kendala per Bulan</h6>
                <small class="text-muted d-block mb-3">Pergerakan setiap kategori sepanjang {{ $year }}</small>
                <div style="position: relative; height: 230px; width: 100%;">
                    <canvas id="itIssTrendChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card card-custom bi-kpi-card p-4 h-100">
                <h6 class="fw-bold mb-0">Sub-Kategori Spesifik</h6>
                <small class="text-muted d-block mb-3">Rincian akar masalah</small>
                <div style="position: relative; height: 230px; width: 100%;">
                    <canvas id="itIssSubCatChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- TABEL DAFTAR TIKET KATEGORI --}}
    <div class="card card-custom bi-kpi-card overflow-hidden">
        <div class="p-3 px-4 border-bottom">
            <h6 class="fw-bold mb-0">Daftar Tiket Kategori</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Kendala</th>
                        <th>Kategori</th>
                        <th>Teknisi</th>
                        <th>Status</th>
                        <th class="pe-4">Tanggal</th>
                    </tr>
                </thead>
                <tbody id="itIssDetailTbody"></tbody>
            </table>
        </div>
    </div>
</div>

{{-- Data Bridge (bebas SyntaxError Blade di dalam <script>) --}}
<div id="it-dash-data" class="d-none"
     data-kategori='@json($topCategories->values())'
     data-my-sla='@json($myMonthlySla)'
     data-my-tickets='@json($myTicketsJson)'
     data-year="{{ (int) $year }}"
     data-user-name="{{ auth()->user()->name }}">
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    const itDataEl    = document.getElementById('it-dash-data');
    function safeJson(val, fb) {
        try { return JSON.parse(val); } catch (e) { return fb; }
    }

    const itTopCats   = safeJson(itDataEl?.dataset.kategori, []);
    const itMySlaData = safeJson(itDataEl?.dataset.mySla, []);
    const itMyTickets = safeJson(itDataEl?.dataset.myTickets, []);
    const itYear      = Number(itDataEl?.dataset.year) || new Date().getFullYear();
    const itUserName  = itDataEl?.dataset.userName || 'IT Support';

    let itChartKat, itChartSla;
    let itSlaDrillChart, itSlaTrendChart;
    let itIssDrillChart, itIssTrendChart, itIssSubCatChart;
    let itSlaDrillMonth = null;
    let itIssDrillMonth = null;
    let itCurrentIssueCat = 'Semua';

    const monthLabelsId = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];

    function parseTicketMonthDay(dateLabel) {
        if (!dateLabel) return { m: null, d: null };
        const parts = dateLabel.trim().split(' ');
        const d = parseInt(parts[0], 10);
        const mStr = (parts[1] || '').toLowerCase();
        const map = { jan:1, feb:2, mar:3, apr:4, mei:5, may:5, jun:6, jul:7, agu:8, aug:8, sep:9, okt:10, oct:10, nov:11, des:12, dec:12 };
        const m = map[mStr.slice(0, 3)] || null;
        return { m, d: isNaN(d) ? null : d };
    }

    function switchItView(view) {
        ['home', 'sla', 'issues'].forEach(v => {
            const el = document.getElementById('view-it-' + v);
            if (el) el.classList.toggle('d-none', v !== view);
        });
        window.scrollTo({ top: 0, behavior: 'smooth' });
        if (view === 'sla') {
            renderItSlaDetailPage();
        } else if (view === 'issues') {
            selectItIssueCat(itCurrentIssueCat);
        }
    }

    function renderItSlaDetailPage() {
        const tbody = document.getElementById('itSlaDetailTbody');
        if (tbody) {
            tbody.innerHTML = itMyTickets.map(t => `
                <tr onclick="window.location='${t.url}'" style="cursor:pointer;">
                    <td class="ps-4 fw-bold text-danger">#${t.number}</td>
                    <td class="fw-semibold">${t.title}</td>
                    <td>${t.category}</td>
                    <td>${itUserName}</td>
                    <td>${formatDur(t.resp_min)}</td>
                    <td class="pe-4"><span class="badge ${t.sla_met ? 'badge-soft-success' : (t.sla_met === false ? 'badge-soft-danger' : 'badge-soft-secondary')} rounded-pill">${t.sla_met ? 'Tepat' : (t.sla_met === false ? 'Telat' : 'Belum')}</span></td>
                </tr>`).join('') || '<tr><td colspan="6" class="text-center text-muted py-4">Belum ada tiket yang Anda tangani tahun ini.</td></tr>';
        }
        renderItSlaDrillChart();
        renderItSlaTrendChart();
    }

    function renderItSlaDrillChart() {
        const canvas = document.getElementById('itSlaDrillChart');
        if (!canvas) return;
        const c = getColors();
        const isDaily = itSlaDrillMonth !== null;
        document.getElementById('btnResetItSlaDrill')?.classList.toggle('d-none', !isDaily);

        let labels, values;
        if (!isDaily) {
            labels = itMySlaData.map(m => m.label);
            values = itMySlaData.map(m => Number(m.sla || 0));
            document.getElementById('itSlaDrillSub').textContent = `Performa SLA bulanan (${itUserName}) • Klik batang bulan untuk rincian per hari`;
        } else {
            const daysInMonth = new Date(itYear, itSlaDrillMonth, 0).getDate();
            labels = Array.from({ length: daysInMonth }, (_, i) => String(i + 1));
            values = labels.map(day => {
                const sub = itMyTickets.filter(t => {
                    const md = parseTicketMonthDay(t.date_label);
                    return md.m === itSlaDrillMonth && md.d === Number(day) && t.sla_met !== null;
                });
                const ok = sub.filter(t => t.sla_met === true).length;
                return sub.length > 0 ? Math.round((ok / sub.length) * 100) : 0;
            });
            document.getElementById('itSlaDrillSub').textContent = `Rincian SLA per hari (${itUserName}) — ${monthLabelsId[itSlaDrillMonth - 1]} ${itYear}`;
        }

        if (itSlaDrillChart) itSlaDrillChart.destroy();
        itSlaDrillChart = new Chart(canvas, {
            type: 'bar',
            data: {
                labels,
                datasets: [{
                    label: 'SLA (%)',
                    data: values,
                    backgroundColor: values.map(v => v >= 90 ? '#198754' : '#d81b21'),
                    borderRadius: isDaily ? 3 : 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                onClick: (_, el) => {
                    if (!el.length) return;
                    if (!isDaily) {
                        itSlaDrillMonth = el[0].index + 1;
                        setTimeout(() => renderItSlaDrillChart(), 0);
                    } else {
                        document.getElementById('itSlaDrillCap').innerHTML =
                            `<strong>Tanggal ${labels[el[0].index]} ${monthLabelsId[itSlaDrillMonth - 1]} ${itYear}:</strong> Kepatuhan SLA sebesar <strong>${values[el[0].index]}%</strong>.`;
                    }
                },
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { color: c.grid }, ticks: { color: c.text, maxRotation: 0 } },
                    y: { beginAtZero: true, max: 100, grid: { color: c.grid }, ticks: { color: c.text, callback: v => v + '%' } }
                }
            }
        });
    }

    function resetItSlaDrill() { itSlaDrillMonth = null; renderItSlaDrillChart(); }

    function renderItSlaTrendChart() {
        const canvas = document.getElementById('itSlaTrendChart');
        if (!canvas) return;
        const c = getColors();
        const cats = [...new Set(itMyTickets.map(t => t.category))];
        const palette = ['#EF4444', '#F59E0B', '#8B5CF6', '#10B981', '#0d6efd'];
        const datasets = cats.map((cat, idx) => ({
            label: cat,
            data: monthLabelsId.map((_, mIdx) => itMyTickets.filter(t => parseTicketMonthDay(t.date_label).m === (mIdx + 1) && t.category === cat).length),
            borderColor: palette[idx % palette.length],
            backgroundColor: palette[idx % palette.length],
            borderWidth: 2.2,
            fill: false,
            tension: 0.35,
            pointRadius: 4
        }));

        if (itSlaTrendChart) itSlaTrendChart.destroy();
        itSlaTrendChart = new Chart(canvas, {
            type: 'line',
            data: { labels: monthLabelsId, datasets },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'top', labels: { color: c.text, boxWidth: 10 } } },
                scales: {
                    x: { grid: { color: c.grid }, ticks: { color: c.text } },
                    y: { beginAtZero: true, grid: { color: c.grid }, ticks: { color: c.text, stepSize: 1 } }
                }
            }
        });
    }

    function selectItIssueCat(cat) {
        itCurrentIssueCat = cat;
        document.querySelectorAll('#itIssueCatTabs .bi-pill').forEach(b => {
            b.classList.toggle('active', b.textContent.trim() === cat);
        });

        const list = cat === 'Semua' ? itMyTickets : itMyTickets.filter(t => t.category === cat);
        const totalAll = itMyTickets.length;
        const total = list.length;
        const share = totalAll > 0 ? ((total / totalAll) * 100).toFixed(1) : '0.0';
        const resolved = list.filter(t => ['Selesai', 'Ditutup'].includes(t.status)).length;
        const resPct = total > 0 ? ((resolved / total) * 100).toFixed(1) : '0.0';

        document.getElementById('issDetTotal').textContent = total;
        document.getElementById('issDetShare').textContent = share + '%';
        document.getElementById('issDetShareBar').style.width = share + '%';
        document.getElementById('issDetHigh').textContent = 0;
        document.getElementById('issDetHighBar').style.width = '0%';
        document.getElementById('issDetResolved').textContent = resPct + '%';
        document.getElementById('issDetResolvedBar').style.width = resPct + '%';

        const tbody = document.getElementById('itIssDetailTbody');
        if (tbody) {
            tbody.innerHTML = list.map(t => `
                <tr onclick="window.location='${t.url}'" style="cursor:pointer;">
                    <td class="ps-4 fw-bold text-danger">#${t.number}</td>
                    <td class="fw-semibold">${t.title}</td>
                    <td>${t.category}</td>
                    <td>${itUserName}</td>
                    <td><span class="badge badge-soft-secondary rounded-pill">${t.status}</span></td>
                    <td class="pe-4 text-muted small">${t.date_label}</td>
                </tr>`).join('') || '<tr><td colspan="6" class="text-center text-muted py-4">Tidak ada tiket untuk kategori ini.</td></tr>';
        }

        renderItIssDrillChart(cat);
        renderItIssTrendChart(cat);
        renderItIssSubCatChart(list);
    }

    function renderItIssDrillChart(cat) {
        const canvas = document.getElementById('itIssDrillChart');
        if (!canvas) return;
        const c = getColors();
        const isDaily = itIssDrillMonth !== null;
        document.getElementById('btnResetItIssDrill')?.classList.toggle('d-none', !isDaily);

        let labels, values;
        if (!isDaily) {
            labels = monthLabelsId;
            values = monthLabelsId.map((_, mIdx) => itMyTickets.filter(t => parseTicketMonthDay(t.date_label).m === (mIdx + 1) && (cat === 'Semua' || t.category === cat)).length);
            document.getElementById('itIssDrillSub').textContent = `Volume kendala bulanan (${cat}) • Klik batang bulan untuk rincian per hari`;
        } else {
            const daysInMonth = new Date(itYear, itIssDrillMonth, 0).getDate();
            labels = Array.from({ length: daysInMonth }, (_, i) => String(i + 1));
            values = labels.map(day => itMyTickets.filter(t => {
                const md = parseTicketMonthDay(t.date_label);
                return md.m === itIssDrillMonth && md.d === Number(day) && (cat === 'Semua' || t.category === cat);
            }).length);
            document.getElementById('itIssDrillSub').textContent = `Rincian kendala per hari (${cat}) — ${monthLabelsId[itIssDrillMonth - 1]} ${itYear}`;
        }

        if (itIssDrillChart) itIssDrillChart.destroy();
        itIssDrillChart = new Chart(canvas, {
            type: 'bar',
            data: {
                labels,
                datasets: [{ label: 'Jumlah Tiket', data: values, backgroundColor: '#d81b21', borderRadius: isDaily ? 3 : 6 }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                onClick: (_, el) => {
                    if (!el.length) return;
                    if (!isDaily) {
                        itIssDrillMonth = el[0].index + 1;
                        setTimeout(() => renderItIssDrillChart(cat), 0);
                    } else {
                        document.getElementById('itIssDrillCap').innerHTML =
                            `<strong>Tanggal ${labels[el[0].index]} ${monthLabelsId[itIssDrillMonth - 1]} ${itYear}:</strong> <strong>${values[el[0].index]} tiket</strong> (${cat}).`;
                    }
                },
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { color: c.grid }, ticks: { color: c.text, maxRotation: 0 } },
                    y: { beginAtZero: true, grid: { color: c.grid }, ticks: { color: c.text, stepSize: 1 } }
                }
            }
        });
    }

    function resetItIssDrill() { itIssDrillMonth = null; renderItIssDrillChart(itCurrentIssueCat); }

    function renderItIssTrendChart(cat) {
        const canvas = document.getElementById('itIssTrendChart');
        if (!canvas) return;
        const c = getColors();
        const cats = cat === 'Semua' ? [...new Set(itMyTickets.map(t => t.category))] : [cat];
        const palette = ['#EF4444', '#F59E0B', '#8B5CF6', '#10B981', '#0d6efd'];
        const datasets = cats.map((cn, idx) => ({
            label: cn,
            data: monthLabelsId.map((_, mIdx) => itMyTickets.filter(t => parseTicketMonthDay(t.date_label).m === (mIdx + 1) && t.category === cn).length),
            borderColor: palette[idx % palette.length],
            backgroundColor: palette[idx % palette.length],
            borderWidth: 2.2,
            fill: false,
            tension: 0.35,
            pointRadius: 4
        }));

        if (itIssTrendChart) itIssTrendChart.destroy();
        itIssTrendChart = new Chart(canvas, {
            type: 'line',
            data: { labels: monthLabelsId, datasets },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'top', labels: { color: c.text, boxWidth: 10 } } },
                scales: {
                    x: { grid: { color: c.grid }, ticks: { color: c.text } },
                    y: { beginAtZero: true, grid: { color: c.grid }, ticks: { color: c.text, stepSize: 1 } }
                }
            }
        });
    }

    function renderItIssSubCatChart(list) {
        const canvas = document.getElementById('itIssSubCatChart');
        if (!canvas) return;
        const c = getColors();
        const map = {};
        list.forEach(t => { map[t.category] = (map[t.category] || 0) + 1; });

        if (itIssSubCatChart) itIssSubCatChart.destroy();
        itIssSubCatChart = new Chart(canvas, {
            type: 'bar',
            data: {
                labels: Object.keys(map),
                datasets: [{ data: Object.values(map), backgroundColor: '#d81b21', borderRadius: 6 }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { beginAtZero: true, grid: { color: c.grid }, ticks: { color: c.text, stepSize: 1 } },
                    y: { grid: { display: false }, ticks: { color: c.text } }
                }
            }
        });
    }

    function formatDur(minutes) {
        if (minutes === null || minutes === undefined || isNaN(minutes)) return '-';
        const total = Math.round(Number(minutes));
        if (total < 1) return '< 1 mnt';
        const days = Math.floor(total / 1440);
        const hours = Math.floor((total % 1440) / 60);
        const mins = total % 60;
        const p = [];
        if (days > 0) p.push(`${days} hari`);
        if (hours > 0) p.push(`${hours} jam`);
        if (mins > 0) p.push(`${mins} mnt`);
        return p.join(' ');
    }

    function getColors() {
        const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
        return {
            grid: isDark ? 'rgba(255, 255, 255, 0.12)' : 'rgba(0, 0, 0, 0.08)',
            text: isDark ? '#cbd5e1' : '#6c757d'
        };
    }

    function initItDashCharts() {
        const c = getColors();

        // Chart Kendala Paling Sering
        const katCanvas = document.getElementById('itChartKategori');
        if (katCanvas) {
            itChartKat = new Chart(katCanvas, {
                type: 'bar',
                data: {
                    labels: itTopCats.map(k => k.name),
                    datasets: [{
                        label: 'Jumlah Tiket',
                        data: itTopCats.map(k => Number(k.total)),
                        backgroundColor: '#d81b21',
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    onClick: (_, el) => {
                        if (!el.length) return;
                        const catName = itTopCats[el[0].index]?.name;
                        if (!catName) return;
                        switchItView('issues');
                        selectItIssueCat(catName);
                    },
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { grid: { color: c.grid }, ticks: { color: c.text } },
                        y: { beginAtZero: true, grid: { color: c.grid }, ticks: { color: c.text, stepSize: 1 } }
                    }
                }
            });
            katCanvas.style.cursor = 'pointer';
        }

        // Chart SLA Pribadi Bulanan
        const slaCanvas = document.getElementById('itChartMySla');
        if (slaCanvas) {
            const vals = itMySlaData.map(m => Number(m.sla));
            itChartSla = new Chart(slaCanvas, {
                type: 'bar',
                data: {
                    labels: itMySlaData.map(m => m.label),
                    datasets: [{
                        label: 'SLA (%)',
                        data: vals,
                        backgroundColor: vals.map(v => v >= 90 ? '#198754' : '#d81b21'),
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    onClick: (_, el) => {
                        if (!el.length) return;
                        const m = itMySlaData[el[0].index];
                        if (!m) return;
                        itSlaDrillMonth = m.month;
                        switchItView('sla');
                    },
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { grid: { color: c.grid }, ticks: { color: c.text } },
                        y: { beginAtZero: true, max: 100, grid: { color: c.grid }, ticks: { color: c.text, callback: v => v + '%' } }
                    }
                }
            });
            slaCanvas.style.cursor = 'pointer';
        }

        // Isi tabel modal riwayat tiket pribadi awal
        renderMySlaRows(itMyTickets, 'Riwayat Tiket & SLA Saya ({{ $year }})');

        // Sinkronisasi Light/Dark Mode
        const observer = new MutationObserver(() => {
            setTimeout(() => {
                const nc = getColors();
                [itChartKat, itChartSla, itSlaDrillChart, itSlaTrendChart, itIssDrillChart, itIssTrendChart, itIssSubCatChart].forEach(ch => {
                    if (!ch) return;
                    if (ch.options.scales?.x) {
                        ch.options.scales.x.grid.color = nc.grid;
                        ch.options.scales.x.ticks.color = nc.text;
                    }
                    if (ch.options.scales?.y) {
                        ch.options.scales.y.grid.color = nc.grid;
                        ch.options.scales.y.ticks.color = nc.text;
                    }
                    if (ch.options.plugins?.legend?.labels) {
                        ch.options.plugins.legend.labels.color = nc.text;
                    }
                    ch.update();
                });
            }, 80);
        });
        observer.observe(document.documentElement, { attributes: true });
    }

    document.addEventListener('DOMContentLoaded', () => {
        if (typeof Chart !== 'undefined') return initItDashCharts();
        let r = 0;
        const t = setInterval(() => {
            r++;
            if (typeof Chart !== 'undefined') { clearInterval(t); initItDashCharts(); }
            else if (r >= 20) clearInterval(t);
        }, 150);
    });
</script>
@endsection