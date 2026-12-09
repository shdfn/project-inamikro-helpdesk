@extends('template')

@section('judul', 'Notifikasi')

@section('konten')

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card card-custom border-0 shadow-sm">
            
            {{-- ═══════════════════════════════════════════ --}}
            {{-- HEADER MERAH NOTIFIKASI --}}
            {{-- ═══════════════════════════════════════════ --}}
            <div class="card-header text-white p-4 border-0 rounded-top" style="background-color: var(--inamikro-red) !important;">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h4 class="fw-bold mb-1">
                            <i class="bi bi-bell-fill me-2"></i> Notifikasi
                        </h4>
                        <p class="mb-0 small opacity-75">Kelola informasi dan aktivitas tiket Anda.</p>
                    </div>
                    <div class="text-end">
                        @if(isset($unreadCount) && $unreadCount > 0)
                            <span class="badge bg-white text-danger rounded-pill px-3 py-2 mb-2 fw-bold">{{ $unreadCount }} Belum Dibaca</span>
                            <br>
                            <a href="{{ route('mentor.notifications.index') }}" class="text-white text-decoration-none small fw-bold text-opacity-75 hover-opacity-100">Tandai semua dibaca</a>
                        @endif
                    </div>
                </div>
            </div>

            {{-- ═══════════════════════════════════════════ --}}
            {{-- BODY PUTIH (LIST NOTIFIKASI) --}}
            {{-- ═══════════════════════════════════════════ --}}
            <div class="card-body p-4">
                
                {{-- ═══ Tab Filter (Fungsional) ═══ --}}
                <ul class="nav nav-pills mb-4 gap-2">
                    <li class="nav-item">
                        <a class="nav-link rounded-pill px-3 py-1 small {{ $filter === 'semua' ? 'active bg-danger text-white fw-bold' : 'bg-light text-dark' }}"
                           href="{{ route('mentor.notifications.index', ['filter' => 'semua']) }}">
                            Semua ({{ $notifications->count() }})
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link rounded-pill px-3 py-1 small {{ $filter === 'belum_dibaca' ? 'active bg-danger text-white fw-bold' : 'bg-light text-dark' }}"
                           href="{{ route('mentor.notifications.index', ['filter' => 'belum_dibaca']) }}">
                            Belum Dibaca ({{ $unreadCount }})
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link rounded-pill px-3 py-1 small {{ $filter === 'tiket' ? 'active bg-danger text-white fw-bold' : 'bg-light text-dark' }}"
                           href="{{ route('mentor.notifications.index', ['filter' => 'tiket']) }}">
                            Tiket
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link rounded-pill px-3 py-1 small {{ $filter === 'balasan' ? 'active bg-danger text-white fw-bold' : 'bg-light text-dark' }}"
                           href="{{ route('mentor.notifications.index', ['filter' => 'balasan']) }}">
                            Balasan
                        </a>
                    </li>
                </ul>

                {{-- ═══ List Notifikasi (Dikelompokkan per Tanggal) ═══ --}}
                @php
                    $grouped = $notifications->groupBy(function($item) {
                        if ($item->created_at->isToday()) return 'Hari ini';
                        if ($item->created_at->isYesterday()) return 'Kemarin';
                        return $item->created_at->translatedFormat('d F Y');
                    });
                @endphp

                @forelse($grouped as $dateLabel => $items)
                    <div class="d-flex justify-content-between align-items-center mb-3 mt-4">
                        <h6 class="fw-bold text-dark mb-0">{{ $dateLabel }}</h6>
                        <small class="text-muted">{{ $items->count() }} notifikasi</small>
                    </div>

                    <div class="list-group list-group-flush mb-2">
                        @foreach($items as $notif)
                            @php
                                // Ikon & Warna berdasarkan tipe
                                $icon = 'bi-chat-dots';
                                $iconColor = 'text-primary';
                                $iconBg = 'bg-primary-subtle';
                                
                                if (str_contains($notif->title, 'Balasan')) {
                                    $icon = 'bi-chat-left-text';
                                    $iconColor = 'text-primary';
                                    $iconBg = 'bg-primary-subtle';
                                } elseif (str_contains($notif->title, 'Selesai') || str_contains($notif->title, 'Ditutup')) {
                                    $icon = 'bi-check-circle';
                                    $iconColor = 'text-success';
                                    $iconBg = 'bg-success-subtle';
                                } elseif (str_contains($notif->title, 'Menunggu Konfirmasi')) {
                                    $icon = 'bi-hourglass-split';
                                    $iconColor = 'text-warning';
                                    $iconBg = 'bg-warning-subtle';
                                }
                            @endphp

                            <div class="list-group-item py-3 px-0 border-bottom bg-transparent d-flex align-items-start">
                                {{-- Ikon --}}
                                <div class="me-3 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 {{ $iconBg }}"
                                     style="width: 45px; height: 45px;">
                                    <i class="bi {{ $icon }} {{ $iconColor }}" style="font-size: 1.2rem;"></i>
                                </div>

                                {{-- Konten --}}
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <div class="fw-bold text-dark">{{ $notif->title }}</div>
                                        @if(!$notif->is_read)
                                            <span class="badge bg-danger rounded-pill" style="font-size: 0.6rem;">Baru</span>
                                        @endif
                                    </div>
                                    <div class="text-muted small">{{ $notif->body }}</div>
                                    
                                    <div class="d-flex justify-content-between align-items-center mt-2">
                                        <small class="text-muted" style="font-size: 0.75rem;">
                                            {{ $dateLabel === 'Hari ini' ? $notif->created_at->diffForHumans() : $notif->created_at->format('H.i') }}
                                        </small>
                                        
                                        {{-- Tombol Aksi --}}
                                        @if($notif->ticket_id)
                                            <a href="{{ route('mentor.tickets.show', $notif->ticket_id) }}" class="text-danger text-decoration-none small fw-bold">
                                                {{ str_contains($notif->title, 'Balasan') ? 'Lihat balasan' : 'Lihat tiket' }} <i class="bi bi-arrow-right"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @empty
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-bell-slash fs-1 mb-2 d-block text-secondary"></i>
                        <p class="mb-0">Belum ada notifikasi untuk filter ini.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@endsection