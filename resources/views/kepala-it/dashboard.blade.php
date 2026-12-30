@extends('template')

@section('judul', 'Dashboard Kepala IT')

@section('konten')
@php
    $monthName = \Carbon\Carbon::create()->month((int) ($month ?? now()->month))->translatedFormat('F');
    $total = $total ?? $totalTiket ?? 0;
    $closed = $closed ?? $totalSelesai ?? 0;
    $open = $open ?? $sedangDitangani ?? 0;
    $highPriority = $highPriority ?? 0;
    $slaPercent = $slaPercent ?? 0;
    $slaOk = $slaOk ?? 0;
    $totalRespon = $totalRespon ?? 0;
    $closeRate = $total > 0 ? round(($closed / $total) * 100, 1) : 0;
    $highRate  = $total > 0 ? round(($highPriority / $total) * 100, 1) : 0;
@endphp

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
        height: 5px;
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
{{-- VIEW 1: DASHBOARD UTAMA (OVERVIEW)          --}}
{{-- ═══════════════════════════════════════════ --}}
<div id="view-dashboard">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
        <div>
            <h3 class="fw-bold mb-0">Dashboard Kepala IT</h3>
            <small class="text-muted">Selamat datang, {{ auth()->user()->name }} • Periode {{ $monthName }} {{ $year }}</small>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap">
            <form method="GET" class="d-flex align-items-center gap-2">
                <div class="input-group input-group-sm shadow-sm" style="width: auto;">
                    <select name="month" class="form-select" style="width: 125px; cursor: pointer;">
                        @for($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}" {{ $month == $i ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month((int) $i)->translatedFormat('F') }}
                            </option>
                        @endfor
                    </select>
                    <select name="year" class="form-select" style="width: 85px; cursor: pointer;">
                        @for($y = now()->year; $y >= now()->year - 3; $y--)
                            <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <button type="submit" class="btn btn-inamikro btn-sm px-3 shadow-sm">Terapkan</button>
            </form>

            <button type="button" class="btn btn-sm btn-outline-danger shadow-sm" onclick="openAiInsight('general')">
                <i class="bi bi-stars"></i> Saran AI
            </button>

            <a href="{{ route('kepala.tickets.export') }}" class="btn btn-dark btn-sm shadow-sm">
                <i class="bi bi-download"></i> Unduh
            </a>
        </div>
    </div>

    {{-- 5 KARTU KPI RINGKAS --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl">
            <div class="card card-custom bi-kpi-card p-3 h-100">
                <small class="text-muted fw-bold text-uppercase" style="font-size: 0.68rem;">Total Tiket</small>
                <h2 class="fw-bold my-1">{{ $total }}</h2>
                <div class="bi-progress mb-1"><div class="h-100 bg-danger" style="width: 100%"></div></div>
                <small class="text-muted" style="font-size: 0.72rem;">{{ $monthName }} {{ $year }}</small>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl">
            <div class="card card-custom bi-kpi-card p-3 h-100">
                <small class="text-muted fw-bold text-uppercase" style="font-size: 0.68rem;">Tiket Selesai</small>
                <h2 class="fw-bold my-1 text-success">{{ $closed }}</h2>
                <div class="bi-progress mb-1"><div class="h-100 bg-success" style="width: {{ $closeRate }}%"></div></div>
                <small class="text-muted" style="font-size: 0.72rem;">{{ $closeRate }}% tuntas</small>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl">
            <div class="card card-custom bi-kpi-card p-3 h-100">
                <small class="text-muted fw-bold text-uppercase" style="font-size: 0.68rem;">Tiket Terbuka</small>
                <h2 class="fw-bold my-1 text-warning">{{ $open }}</h2>
                <div class="bi-progress mb-1"><div class="h-100 bg-warning" style="width: {{ $total > 0 ? round(($open/$total)*100) : 0 }}%"></div></div>
                <small class="text-muted" style="font-size: 0.72rem;">Butuh respon</small>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl">
            <div class="card card-custom bi-kpi-card p-3 h-100">
                <small class="text-muted fw-bold text-uppercase" style="font-size: 0.68rem;">Kepatuhan SLA</small>
                <h2 class="fw-bold my-1 text-danger">{{ $slaPercent }}%</h2>
                <div class="bi-progress mb-1"><div class="h-100 bg-danger" style="width: {{ $slaPercent }}%"></div></div>
                <small class="text-muted" style="font-size: 0.72rem;">{{ $slaOk }}/{{ $totalRespon }} tepat</small>
            </div>
        </div>
        <div class="col-6 col-md-4 col-xl">
            <div class="card card-custom bi-kpi-card p-3 h-100">
                <small class="text-muted fw-bold text-uppercase" style="font-size: 0.68rem;">Prioritas Tinggi</small>
                <h2 class="fw-bold my-1 text-danger">{{ $highPriority }}</h2>
                <div class="bi-progress mb-1"><div class="h-100 bg-danger" style="width: {{ $highRate }}%"></div></div>
                <small class="text-muted" style="font-size: 0.72rem;">{{ $highRate }}% volume</small>
            </div>
        </div>
    </div>

    {{-- DIAGRAM BATANG UTAMA --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <div class="card card-custom bi-kpi-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <h5 class="fw-bold mb-0"><i class="bi bi-bar-chart-line text-danger me-1"></i> Performa SLA IT Support</h5>
                        <small class="text-muted">Klik batang untuk drill-down teknisi (target ≤ 30 mnt)</small>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="switchView('it')">
                        Lihat Rincian <i class="bi bi-arrow-right"></i>
                    </button>
                </div>
                <div style="position: relative; height: 220px; width: 100%;">
                    <canvas id="chartPerformaIT" class="chart-clickable"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card card-custom bi-kpi-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <h5 class="fw-bold mb-0"><i class="bi bi-exclamation-circle text-danger me-1"></i> Kendala Paling Sering</h5>
                        <small class="text-muted">Klik batang untuk drill-down sub-kategori & tren tiket</small>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="switchView('issues')">
                        Lihat Rincian <i class="bi bi-arrow-right"></i>
                    </button>
                </div>
                <div style="position: relative; height: 220px; width: 100%;">
                    <canvas id="chartKategori" class="chart-clickable"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- DISTRIBUSI STATUS & TIKET LAMBAT --}}
    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card card-custom bi-kpi-card p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold mb-0">Distribusi Status Tiket</h6>
                        <small class="text-muted">{{ $monthName }}</small>
                    </div>
                    <div style="position: relative; height: 175px; width: 100%;" class="mb-3">
                        <canvas id="chartStatus"></canvas>
                    </div>
                    <div class="row g-1">
                        @php
                            $statusColors = [
                                'Baru' => 'danger', 'Ditangani IT' => 'warning',
                                'Dibalas IT' => 'primary', 'Dibalas Mentor' => 'info',
                                'Selesai' => 'success', 'Ditutup' => 'secondary',
                            ];
                        @endphp
                        @foreach($statusDistribusi as $label => $val)
                            <div class="col-6">
                                <div class="border rounded px-2 py-1 d-flex justify-content-between align-items-center small">
                                    <span><i class="bi bi-circle-fill text-{{ $statusColors[$label] ?? 'secondary' }}" style="font-size: .55rem;"></i> {{ $label }}</span>
                                    <strong>{{ $val }}</strong>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card card-custom bi-kpi-card p-4 h-100">
                <div class="d-flex justify-content-between mb-3">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-exclamation-triangle text-danger"></i>
                        Tiket Membutuhkan Perhatian (Tiket Lambat)
                    </h5>
                    <a href="{{ route('kepala.tickets.index') }}" class="text-decoration-none text-danger small fw-bold">
                        Semua Tiket <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th>ID Tiket</th>
                                <th>Kendala</th>
                                <th>Kategori</th>
                                <th>PIC</th>
                                <th>Durasi</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($lateTickets as $t)
                                <tr onclick="window.location='{{ route('kepala.tickets.show', $t->id) }}'" style="cursor: pointer;">
                                    <td class="fw-bold">#{{ $t->ticket_number }}</td>
                                    <td class="fw-bold">{{ $t->title }}</td>
                                    <td>{{ $t->category->name ?? '-' }}</td>
                                    <td>{{ $t->itSupport->name ?? '-' }}</td>
                                    <td><span class="badge badge-soft-danger rounded-pill px-3">{{ $t->created_at->diffForHumans(null, true) }}</span></td>
                                    <td><span class="badge {{ $t->status_badge_class }} rounded-pill px-3">{{ $t->status_short }}</span></td>
                                    <td><a href="{{ route('kepala.tickets.show', $t->id) }}" class="btn btn-sm btn-outline-danger" onclick="event.stopPropagation();"><i class="bi bi-eye"></i> Detail</a></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        <i class="bi bi-check-circle text-success fs-1"></i>
                                        <p class="mt-2 mb-0">Tidak ada tiket lambat. 🎉</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════ --}}
{{-- VIEW 2: RINCIAN PERFORMA IT SUPPORT         --}}
{{-- ═══════════════════════════════════════════ --}}
<div id="view-it" class="d-none">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-0">Rincian Performa IT Support</h3>
            <small class="text-muted">Drill-down SLA tahunan → per hari & perbandingan tim</small>
        </div>
        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" onclick="switchView('dashboard')">
            <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
        </button>
    </div>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div class="d-flex flex-wrap gap-2" id="itTechTabs">
            <button type="button" class="bi-pill active" onclick="selectItTech('Semua')">Semua</button>
            @foreach($itSupports as $it)
                <button type="button" class="bi-pill" onclick="selectItTech('{{ addslashes($it->name) }}')">{{ $it->name }}</button>
            @endforeach
        </div>
        <button type="button" id="btnCompareTim" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="toggleCompare()">
            <i class="bi bi-bar-chart-steps"></i> Bandingkan Tim IT
        </button>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-6 col-md-3"><div class="card card-custom bi-kpi-card p-3"><small class="text-muted fw-bold">TOTAL TIKET</small><h2 id="itKpiTotal" class="fw-bold my-1">0</h2></div></div>
        <div class="col-6 col-md-3"><div class="card card-custom bi-kpi-card p-3"><small class="text-muted fw-bold">KEPATUHAN SLA</small><h2 id="itKpiSla" class="fw-bold my-1 text-success">0%</h2></div></div>
        <div class="col-6 col-md-3"><div class="card card-custom bi-kpi-card p-3"><small class="text-muted fw-bold">TEPAT WAKTU</small><h2 id="itKpiMet" class="fw-bold my-1">0</h2></div></div>
        <div class="col-6 col-md-3"><div class="card card-custom bi-kpi-card p-3"><small class="text-muted fw-bold">MELEBIHI SLA</small><h2 id="itKpiLate" class="fw-bold my-1 text-danger">0</h2></div></div>
    </div>

    <div class="card card-custom bi-kpi-card p-4 mb-3">
        <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
            <div>
                <h6 class="fw-bold mb-0">Performa SLA (Tahunan → Per Hari)</h6>
                <small id="itDrillSub" class="text-muted">Klik batang bulan (Jan–Des) untuk melihat rincian per hari</small>
            </div>
            <button type="button" id="btnResetItDrill" class="btn btn-sm btn-outline-danger d-none" onclick="resetItDrill()">← Kembali ke 1 Tahun</button>
        </div>
        <div style="position: relative; height: 240px; width: 100%;">
            <canvas id="chartItDrill" class="chart-clickable"></canvas>
        </div>
        <div id="itDrillCap" class="mt-2 p-2 px-3 rounded border small text-muted">
            Klik salah satu bulan untuk masuk ke rincian per hari.
        </div>
    </div>

    <div class="card card-custom bi-kpi-card p-4 mb-3">
        <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
            <div>
                <h6 class="fw-bold mb-0">Tren Jenis Tiket & Perbandingan Tim</h6>
                <small id="itTrendSub" class="text-muted">Distribusi bulanan jenis tiket yang ditangani sepanjang {{ $year }}</small>
            </div>
            <button type="button" class="btn btn-sm btn-outline-danger" onclick="openAiInsight('general')">
                <i class="bi bi-stars"></i> Saran AI
            </button>
        </div>
        <div style="position: relative; height: 240px; width: 100%;">
            <canvas id="chartItTrend" class="chart-clickable"></canvas>
        </div>
    </div>

    <div class="card card-custom bi-kpi-card p-4">
        <h6 class="fw-bold mb-2">Daftar Tiket Teknisi ({{ $year }})</h6>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-light">
                    <tr><th>ID</th><th>Kendala</th><th>Kategori / Sub</th><th>Teknisi</th><th>Respon</th><th>SLA</th></tr>
                </thead>
                <tbody id="itTicketTbody"></tbody>
            </table>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════ --}}
{{-- VIEW 3: RINCIAN KENDALA PALING SERING       --}}
{{-- ═══════════════════════════════════════════ --}}
<div id="view-issues" class="d-none">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h3 class="fw-bold mb-0">Rincian Kendala Paling Sering</h3>
            <small class="text-muted">Drill-down kategori → sub-kategori & tren tiket ({{ $year }})</small>
        </div>
        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" onclick="switchView('dashboard')">
            <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
        </button>
    </div>

    <div class="d-flex flex-wrap gap-2 mb-3" id="issueCatTabs">
        <button type="button" class="bi-pill active" onclick="selectIssueCat('Semua')">Semua</button>
        @foreach($kategoriPopuler as $kat)
            <button type="button" class="bi-pill" onclick="selectIssueCat('{{ addslashes($kat->name) }}')">{{ $kat->name }}</button>
        @endforeach
    </div>

    <div class="card card-custom bi-kpi-card p-4 mb-3">
        <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
            <div>
                <h6 class="fw-bold mb-0">Volume Kendala (Tahunan → Per Hari)</h6>
                <small id="issueDrillSub" class="text-muted">Klik batang bulan (Jan–Des) untuk melihat rincian per hari</small>
            </div>
            <button type="button" id="btnResetIssueDrill" class="btn btn-sm btn-outline-danger d-none" onclick="resetIssueDrill()">← Kembali ke 1 Tahun</button>
        </div>
        <div style="position: relative; height: 240px; width: 100%;">
            <canvas id="chartIssueDrill" class="chart-clickable"></canvas>
        </div>
        <div id="issueDrillCap" class="mt-2 p-2 px-3 rounded border small text-muted">
            Klik salah satu bulan untuk masuk ke rincian per hari.
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-lg-8">
            <div class="card card-custom bi-kpi-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                    <div>
                        <h6 class="fw-bold mb-0"><i class="bi bi-graph-up text-danger me-1"></i> Tren Tiket Masuk & Selesai</h6>
                        <small id="trendSubtitle" class="text-muted">Periode: 12 Bulan Terakhir ({{ $year }})</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <select id="trendRange" class="form-select form-select-sm" style="width: auto; cursor: pointer;" onchange="renderTrendChart(this.value)">
                            <option value="month">Per Bulan ({{ substr($monthName, 0, 3) }})</option>
                            <option value="mtd">MTD (Month-to-Date)</option>
                            <option value="3m">3 Bulan Terakhir</option>
                            <option value="6m">6 Bulan Terakhir</option>
                            <option value="12m" selected>12 Bulan Terakhir</option>
                            <option value="ytd">YTD (Year-to-Date)</option>
                        </select>
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="openAiInsight('trend')">Detail</button>
                    </div>
                </div>
                <div style="position: relative; height: 230px; width: 100%;">
                    <canvas id="chartTrendDash" class="chart-clickable"></canvas>
                </div>
                <div id="trendDetailBox" class="mt-2 p-2 px-3 rounded border small text-muted">
                    Klik titik grafik untuk melihat rincian periode.
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card card-custom bi-kpi-card p-4 h-100">
                <h6 class="fw-bold mb-1">Sub-Kategori Spesifik</h6>
                <small class="text-muted d-block mb-3">Akar masalah paling sering muncul</small>
                <div style="position: relative; height: 230px; width: 100%;">
                    <canvas id="chartSubCat"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-custom bi-kpi-card p-4">
        <h6 class="fw-bold mb-2">Daftar Tiket Kategori ({{ $year }})</h6>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-light">
                    <tr><th>ID</th><th>Kendala</th><th>Sub-Kategori</th><th>Teknisi</th><th>Prioritas</th><th>Tanggal</th></tr>
                </thead>
                <tbody id="issueTicketTbody"></tbody>
            </table>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════ --}}
{{-- MODAL SARAN AI & DETAIL TREN                --}}
{{-- ═══════════════════════════════════════════ --}}
<div class="modal fade" id="modalAiInsight" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="bi bi-stars text-danger"></i> Saran & Analisis Detail</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="aiInsightContent"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-inamikro btn-sm" data-bs-dismiss="modal">Mengerti</button>
            </div>
        </div>
    </div>
</div>

{{-- Data Bridge (agar tag <script> 100% JavaScript murni & bebas SyntaxError) --}}
<div id="dash-data" class="d-none"
     data-tickets='@json($ticketsJson ?? [])'
     data-trend='@json($monthlyTrend ?? [])'
     data-it-supports='@json(isset($itSupports) ? $itSupports->values() : [])'
     data-kategori='@json(isset($kategoriPopuler) ? $kategoriPopuler->values() : [])'
     data-status='@json($statusDistribusi ?? [])'
     data-year="{{ (int) $year }}"
     data-month="{{ (int) $month }}"
     data-month-name="{{ $monthName }}"
     data-total="{{ (int) $total }}"
     data-close-rate="{{ $closeRate }}"
     data-sla-percent="{{ $slaPercent }}"
     data-sla-ok="{{ (int) $slaOk }}"
     data-total-respon="{{ (int) $totalRespon }}"
     data-high-priority="{{ (int) $highPriority }}">
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    const dashDataEl = document.getElementById('dash-data');
    function parseDashJson(val, fallback) {
        try { return JSON.parse(val); } catch (e) { return fallback; }
    }

    const yearTickets         = parseDashJson(dashDataEl?.dataset.tickets, []);
    const monthlyTrend        = parseDashJson(dashDataEl?.dataset.trend, []);
    const currentYear         = Number(dashDataEl?.dataset.year) || new Date().getFullYear();
    const currentMonth        = Number(dashDataEl?.dataset.month) || (new Date().getMonth() + 1);
    const monthNameStr        = dashDataEl?.dataset.monthName || '';

    const itSupportsData      = parseDashJson(dashDataEl?.dataset.itSupports, []);
    const kategoriPopulerData = parseDashJson(dashDataEl?.dataset.kategori, []);
    const statusDistData      = parseDashJson(dashDataEl?.dataset.status, {});

    const dTotal      = Number(dashDataEl?.dataset.total) || 0;
    const dCloseRate  = dashDataEl?.dataset.closeRate || '0';
    const dSlaPercent = dashDataEl?.dataset.slaPercent || '0';
    const dSlaOk      = Number(dashDataEl?.dataset.slaOk) || 0;
    const dTotalResp  = Number(dashDataEl?.dataset.totalRespon) || 0;
    const dHighPrio   = Number(dashDataEl?.dataset.highPriority) || 0;

    const aiGeneralHtml = `<p><strong>Ringkasan Periode (${monthNameStr} ${currentYear}):</strong> Total <strong>${dTotal}</strong> tiket dengan penyelesaian <strong>${dCloseRate}%</strong> dan kepatuhan SLA <strong>${dSlaPercent}%</strong> (${dSlaOk}/${dTotalResp} tepat waktu).</p><p><strong>Rekomendasi:</strong> Prioritaskan tiket <em>Prioritas Tinggi</em> (${dHighPrio} tiket) dan pantau teknisi yang SLA-nya di bawah 90%.</p>`;

    let currentItTech    = 'Semua';
    let currentIssueCat  = 'Semua';
    let isCompareMode    = false;
    let itDrillMonth     = null;
    let issueDrillMonth  = null;

    let chartPerformaIT, chartKategori, chartStatus, chartTrendDash;
    let chartItDrill, chartItTrend, chartIssueDrill, chartSubCat;

    // Format durasi menit menjadi Hari / Jam / Menit yang rapi
    function formatDuration(minutes) {
        if (minutes === null || minutes === undefined || isNaN(minutes)) return '-';
        const total = Math.round(Number(minutes));
        if (total < 1) return '< 1 mnt';
        const days = Math.floor(total / 1440);
        const hours = Math.floor((total % 1440) / 60);
        const mins = total % 60;
        const parts = [];
        if (days > 0) parts.push(`${days} hari`);
        if (hours > 0) parts.push(`${hours} jam`);
        if (mins > 0) parts.push(`${mins} mnt`);
        return parts.join(' ');
    }

    function getThemeColors() {
        const s = getComputedStyle(document.documentElement);
        return {
            grid: s.getPropertyValue('--bs-border-color').trim() || 'rgba(0,0,0,0.08)',
            text: s.getPropertyValue('--bs-secondary-color').trim() || '#6c757d',
            bg:   s.getPropertyValue('--bs-body-bg').trim() || '#fff'
        };
    }

    function switchView(view) {
        ['dashboard', 'it', 'issues'].forEach(v => {
            const el = document.getElementById('view-' + v);
            if (el) el.classList.toggle('d-none', v !== view);
        });
        if (view === 'it') selectItTech(currentItTech);
        if (view === 'issues') {
            selectIssueCat(currentIssueCat);
            renderTrendChart(document.getElementById('trendRange')?.value || '12m');
        }
    }

    function openAiInsight(type) {
        const el = document.getElementById('aiInsightContent');
        const totalYearIn  = yearTickets.length;
        const totalYearOut = yearTickets.filter(t => ['Selesai', 'Ditutup'].includes(t.status)).length;
        const peakMonth    = monthlyTrend.length ? [...monthlyTrend].sort((a, b) => b.incoming - a.incoming)[0] : null;

        const map = {
            general: aiGeneralHtml,
            trend: `<p><strong>Analisis Tren Tiket (${currentYear}):</strong> Sepanjang tahun ${currentYear} tercatat <strong>${totalYearIn}</strong> tiket masuk dan <strong>${totalYearOut}</strong> tiket selesai/ditutup.</p>
                    <p><strong>Bulan Puncak:</strong> Lonjakan tiket tertinggi terjadi pada <strong>${peakMonth ? peakMonth.full : '-'}</strong> sebanyak <strong>${peakMonth ? peakMonth.incoming : 0} tiket</strong>.</p>
                    <p><strong>Saran Operasional:</strong> Gunakan filter <em>Per Bulan / MTD / 3B / 6B / 12B / YTD</em> untuk memantau pola lonjakan dan siapkan panduan mandiri bagi pengguna pada kategori terbanyak.</p>`
        };
        el.innerHTML = map[type] || map.general;
        new bootstrap.Modal(document.getElementById('modalAiInsight')).show();
    }

    function renderTrendChart(range = '12m') {
        const canvas = document.getElementById('chartTrendDash');
        if (!canvas) return;
        const c = getThemeColors();
        let src = [];
        let subtitle = '';

        if (range === 'month' || range === 'mtd') {
            const daysInMonth = new Date(currentYear, currentMonth, 0).getDate();
            const maxDay = range === 'mtd' ? Math.min(daysInMonth, new Date().getDate()) : daysInMonth;
            for (let d = 1; d <= maxDay; d++) {
                const dayTickets = yearTickets.filter(t => t.month === currentMonth && t.day === d);
                const resolved = dayTickets.filter(t => ['Selesai', 'Ditutup'].includes(t.status)).length;
                const met = dayTickets.filter(t => t.sla_met === true).length;
                const totalResp = dayTickets.filter(t => t.sla_met !== null).length;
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

        document.getElementById('trendSubtitle').textContent = subtitle;

        if (chartTrendDash) chartTrendDash.destroy();
        chartTrendDash = new Chart(canvas, {
            type: 'line',
            data: {
                labels: src.map(d => d.label),
                datasets: [
                    { label: 'Tiket Masuk', data: src.map(d => d.incoming), borderColor: '#d81b21', backgroundColor: 'rgba(216,27,33,0.12)', fill: true, tension: 0.35, pointRadius: 4 },
                    { label: 'Tiket Selesai', data: src.map(d => d.resolved), borderColor: '#198754', backgroundColor: 'rgba(25,135,84,0.10)', fill: true, tension: 0.35, pointRadius: 4 }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                onClick: (_, el) => {
                    if (!el.length) return;
                    const d = src[el[0].index];
                    document.getElementById('trendDetailBox').innerHTML =
                        `<strong>${d.full}:</strong> Masuk <strong>${d.incoming}</strong> tiket • Selesai <strong class="text-success">${d.resolved}</strong> • SLA <strong>${d.sla}%</strong>`;
                },
                scales: {
                    x: { grid: { color: c.grid }, ticks: { color: c.text } },
                    y: { beginAtZero: true, grid: { color: c.grid }, ticks: { color: c.text, stepSize: 1 } }
                },
                plugins: { legend: { position: 'top', labels: { color: c.text } } }
            }
        });
    }

    function toggleCompare() {
        isCompareMode = !isCompareMode;
        const btn = document.getElementById('btnCompareTim');
        btn.classList.toggle('btn-danger', isCompareMode);
        btn.classList.toggle('btn-outline-danger', !isCompareMode);
        itDrillMonth = null;
        selectItTech(currentItTech);
    }

    function selectItTech(tech) {
        currentItTech = tech;
        document.querySelectorAll('#itTechTabs .bi-pill').forEach(b => {
            b.classList.toggle('active', b.textContent.trim() === tech && !isCompareMode);
        });
        const list = tech === 'Semua' ? yearTickets : yearTickets.filter(t => t.tech === tech);
        const total = list.length;
        const met = list.filter(t => t.sla_met === true).length;
        const late = list.filter(t => t.sla_met === false).length;
        const pct = (met + late) > 0 ? ((met / (met + late)) * 100).toFixed(1) : '0.0';

        document.getElementById('itKpiTotal').textContent = total;
        document.getElementById('itKpiSla').textContent = pct + '%';
        document.getElementById('itKpiMet').textContent = met;
        document.getElementById('itKpiLate').textContent = late;

        document.getElementById('itTicketTbody').innerHTML = list.map(t => `
            <tr onclick="window.location='${t.url}'" style="cursor:pointer;">
                <td class="fw-bold text-danger">#${t.number}</td>
                <td class="fw-bold">${t.title}</td>
                <td>${t.category} <small class="text-muted">(${t.sub_cat})</small></td>
                <td>${t.tech}</td>
                <td>${formatDuration(t.resp_min)}</td>
                <td><span class="badge ${t.sla_met ? 'badge-soft-success' : 'badge-soft-danger'} rounded-pill">${t.sla_met ? 'Tepat' : (t.sla_met === false ? 'Telat' : 'Belum')}</span></td>
            </tr>`).join('') || '<tr><td colspan="6" class="text-center text-muted py-3">Belum ada tiket.</td></tr>';

        renderItDrillChart(tech);
        renderItTrendChart(tech);
    }

    function renderItDrillChart(tech) {
        const c = getThemeColors();
        const isDaily = itDrillMonth !== null;
        document.getElementById('btnResetItDrill').classList.toggle('d-none', !isDaily);

        let labels, values;
        if (!isDaily) {
            labels = monthlyTrend.map(m => m.label);
            values = monthlyTrend.map(m => {
                const sub = yearTickets.filter(t => t.month === m.month && (tech === 'Semua' || t.tech === tech) && t.sla_met !== null);
                const ok  = sub.filter(t => t.sla_met === true).length;
                return sub.length > 0 ? Math.round((ok / sub.length) * 100) : 0;
            });
            document.getElementById('itDrillSub').textContent = `Performa SLA bulanan (${tech}) • Klik batang bulan untuk rincian per hari`;
        } else {
            const daysInMonth = new Date(currentYear, itDrillMonth, 0).getDate();
            const mName = monthlyTrend[itDrillMonth - 1]?.full || '';
            labels = Array.from({ length: daysInMonth }, (_, i) => String(i + 1));
            values = labels.map(day => {
                const sub = yearTickets.filter(t => t.month === itDrillMonth && t.day === Number(day) && (tech === 'Semua' || t.tech === tech) && t.sla_met !== null);
                const ok  = sub.filter(t => t.sla_met === true).length;
                return sub.length > 0 ? Math.round((ok / sub.length) * 100) : 0;
            });
            document.getElementById('itDrillSub').textContent = `Rincian SLA per hari (${tech}) — ${mName}`;
        }

        if (chartItDrill) chartItDrill.destroy();
        chartItDrill = new Chart(document.getElementById('chartItDrill'), {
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
                        itDrillMonth = el[0].index + 1;
                        setTimeout(() => renderItDrillChart(tech), 0);
                    } else {
                        document.getElementById('itDrillCap').innerHTML =
                            `<strong>Tanggal ${labels[el[0].index]}:</strong> Kepatuhan SLA <strong>${tech}</strong> sebesar <strong>${values[el[0].index]}%</strong>.`;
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

    function resetItDrill() { itDrillMonth = null; renderItDrillChart(currentItTech); }

    function renderItTrendChart(tech) {
        const canvas = document.getElementById('chartItTrend');
        if (!canvas) return;
        const c = getThemeColors();
        const subEl = document.getElementById('itTrendSub');
        const labels = monthlyTrend.map(m => m.label);
        let datasets = [];

        if (isCompareMode) {
            if (subEl) subEl.textContent = `Perbandingan langsung volume tiket bulanan antar teknisi (${currentYear})`;
            const techNames = [...new Set(yearTickets.map(t => t.tech))].filter(n => n !== 'Belum Ditugaskan');
            const palette = ['#10B981', '#F59E0B', '#EF4444', '#0d6efd'];
            datasets = techNames.map((name, idx) => ({
                label: name,
                data: monthlyTrend.map(m => yearTickets.filter(t => t.month === m.month && t.tech === name).length),
                borderColor: palette[idx % palette.length],
                backgroundColor: palette[idx % palette.length],
                borderWidth: 2.5,
                fill: false,
                tension: 0.35,
                pointRadius: 4,
                pointHoverRadius: 6
            }));
        } else {
            if (subEl) subEl.textContent = `Distribusi bulanan jenis tiket yang ditangani ${tech === 'Semua' ? 'semua teknisi' : tech} (${currentYear})`;
            const list = tech === 'Semua' ? yearTickets : yearTickets.filter(t => t.tech === tech);
            const catNames = [...new Set(yearTickets.map(t => t.category))];
            const catPalette = ['#EF4444', '#F59E0B', '#8B5CF6', '#10B981', '#0d6efd'];
            datasets = catNames.map((cat, idx) => ({
                label: cat,
                data: monthlyTrend.map(m => list.filter(t => t.month === m.month && t.category === cat).length),
                borderColor: catPalette[idx % catPalette.length],
                backgroundColor: catPalette[idx % catPalette.length],
                borderWidth: 2.2,
                fill: false,
                tension: 0.35,
                pointRadius: 4,
                pointHoverRadius: 6
            }));
        }

        if (chartItTrend) chartItTrend.destroy();
        chartItTrend = new Chart(canvas, {
            type: 'line',
            data: { labels, datasets },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'top', labels: { color: c.text, boxWidth: 10, font: { size: 11, weight: '600' } } } },
                scales: {
                    x: { grid: { color: c.grid }, ticks: { color: c.text } },
                    y: { beginAtZero: true, grid: { color: c.grid }, ticks: { color: c.text, stepSize: 1 } }
                }
            }
        });
    }

    function selectIssueCat(cat) {
        currentIssueCat = cat;
        document.querySelectorAll('#issueCatTabs .bi-pill').forEach(b => b.classList.toggle('active', b.textContent.trim() === cat));
        const list = cat === 'Semua' ? yearTickets : yearTickets.filter(t => t.category === cat);

        document.getElementById('issueTicketTbody').innerHTML = list.map(t => `
            <tr onclick="window.location='${t.url}'" style="cursor:pointer;">
                <td class="fw-bold text-danger">#${t.number}</td>
                <td class="fw-bold">${t.title}</td>
                <td>${t.sub_cat}</td>
                <td>${t.tech}</td>
                <td><span class="badge ${t.priority === 'Tinggi' ? 'badge-soft-danger' : 'badge-soft-warning'} rounded-pill">${t.priority}</span></td>
                <td>${t.date_label}</td>
            </tr>`).join('') || '<tr><td colspan="6" class="text-center text-muted py-3">Belum ada tiket.</td></tr>';

        renderIssueDrillChart(cat);

        const c = getThemeColors();
        const subMap = {};
        list.forEach(t => { subMap[t.sub_cat] = (subMap[t.sub_cat] || 0) + 1; });
        if (chartSubCat) chartSubCat.destroy();
        chartSubCat = new Chart(document.getElementById('chartSubCat'), {
            type: 'bar',
            data: {
                labels: Object.keys(subMap),
                datasets: [{ data: Object.values(subMap), backgroundColor: '#d81b21', borderRadius: 6 }]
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

    function renderIssueDrillChart(cat) {
        const c = getThemeColors();
        const isDaily = issueDrillMonth !== null;
        document.getElementById('btnResetIssueDrill').classList.toggle('d-none', !isDaily);

        let labels, values;
        if (!isDaily) {
            labels = monthlyTrend.map(m => m.label);
            values = monthlyTrend.map(m => yearTickets.filter(t => t.month === m.month && (cat === 'Semua' || t.category === cat)).length);
            document.getElementById('issueDrillSub').textContent = `Volume kendala bulanan (${cat}) • Klik batang bulan untuk rincian per hari`;
        } else {
            const daysInMonth = new Date(currentYear, issueDrillMonth, 0).getDate();
            const mName = monthlyTrend[issueDrillMonth - 1]?.full || '';
            labels = Array.from({ length: daysInMonth }, (_, i) => String(i + 1));
            values = labels.map(day => yearTickets.filter(t => t.month === issueDrillMonth && t.day === Number(day) && (cat === 'Semua' || t.category === cat)).length);
            document.getElementById('issueDrillSub').textContent = `Rincian kendala per hari (${cat}) — ${mName}`;
        }

        if (chartIssueDrill) chartIssueDrill.destroy();
        chartIssueDrill = new Chart(document.getElementById('chartIssueDrill'), {
            type: 'bar',
            data: {
                labels,
                datasets: [{ label: 'Tiket', data: values, backgroundColor: '#d81b21', borderRadius: isDaily ? 3 : 6 }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                onClick: (_, el) => {
                    if (!el.length) return;
                    if (!isDaily) {
                        issueDrillMonth = el[0].index + 1;
                        setTimeout(() => renderIssueDrillChart(cat), 0);
                    } else {
                        document.getElementById('issueDrillCap').innerHTML =
                            `<strong>Tanggal ${labels[el[0].index]}:</strong> <strong>${values[el[0].index]} tiket</strong> (${cat}).`;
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

    function resetIssueDrill() { issueDrillMonth = null; renderIssueDrillChart(currentIssueCat); }

    function initDashboardCharts() {
        const colors = getThemeColors();

        // Chart 1: Performa SLA IT Support
        const itCanvas = document.getElementById('chartPerformaIT');
        if (itCanvas) {
            const itLabels = itSupportsData.map(it => it.name);
            chartPerformaIT = new Chart(itCanvas, {
                type: 'bar',
                data: {
                    labels: itLabels,
                    datasets: [{
                        label: 'SLA (%)',
                        data: itSupportsData.map(it => Number(it.sla_percentage || 0)),
                        backgroundColor: itSupportsData.map(it => Number(it.sla_percentage || 0) >= 90 ? '#198754' : '#d81b21'),
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    onClick: (_, el) => {
                        if (!el.length) return;
                        switchView('it');
                        selectItTech(itLabels[el[0].index]);
                    },
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { grid: { color: colors.grid }, ticks: { color: colors.text } },
                        y: { beginAtZero: true, max: 100, grid: { color: colors.grid }, ticks: { color: colors.text, callback: v => v + '%' } }
                    }
                }
            });
        }

        // Chart 2: Kendala Paling Sering
        const catCanvas = document.getElementById('chartKategori');
        if (catCanvas) {
            const catLabels = kategoriPopulerData.map(kat => kat.name);
            chartKategori = new Chart(catCanvas, {
                type: 'bar',
                data: {
                    labels: catLabels,
                    datasets: [{
                        label: 'Jumlah Tiket',
                        data: kategoriPopulerData.map(kat => Number(kat.jumlah || 0)),
                        backgroundColor: '#d81b21',
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    onClick: (_, el) => {
                        if (!el.length) return;
                        switchView('issues');
                        selectIssueCat(catLabels[el[0].index]);
                    },
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { grid: { color: colors.grid }, ticks: { color: colors.text } },
                        y: { beginAtZero: true, grid: { color: colors.grid }, ticks: { color: colors.text, stepSize: 1 } }
                    }
                }
            });
        }

        // Chart 3: Distribusi Status
        const statusCanvas = document.getElementById('chartStatus');
        if (statusCanvas) {
            chartStatus = new Chart(statusCanvas, {
                type: 'doughnut',
                data: {
                    labels: Object.keys(statusDistData),
                    datasets: [{
                        data: Object.values(statusDistData),
                        backgroundColor: ['#dc3545', '#ffc107', '#0d6efd', '#0dcaf0', '#198754', '#6c757d'],
                        borderWidth: 2,
                        borderColor: colors.bg
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false, cutout: '65%', plugins: { legend: { display: false } } }
            });
        }

        // Sinkronisasi Light/Dark Mode dari template.blade.php
        const observer = new MutationObserver(() => {
            setTimeout(() => {
                const nc = getThemeColors();
                [chartPerformaIT, chartKategori, chartTrendDash, chartItDrill, chartItTrend, chartIssueDrill, chartSubCat].forEach(ch => {
                    if (!ch) return;
                    if (ch.options.scales?.x) { ch.options.scales.x.grid.color = nc.grid; ch.options.scales.x.ticks.color = nc.text; }
                    if (ch.options.scales?.y) { ch.options.scales.y.grid.color = nc.grid; ch.options.scales.y.ticks.color = nc.text; }
                    ch.update();
                });
                if (chartStatus) { chartStatus.data.datasets[0].borderColor = nc.bg; chartStatus.update(); }
            }, 80);
        });
        observer.observe(document.documentElement, { attributes: true });
    }

    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Chart !== 'undefined') {
            initDashboardCharts();
            return;
        }
        // Tunggu sebentar jika CDN Chart.js masih dalam proses loading
        let retries = 0;
        const timer = setInterval(() => {
            retries++;
            if (typeof Chart !== 'undefined') {
                clearInterval(timer);
                initDashboardCharts();
            } else if (retries >= 20) {
                clearInterval(timer);
                console.warn('Chart.js gagal dimuat. Pastikan koneksi CDN tersedia.');
            }
        }, 150);
    });
</script>
@endsection