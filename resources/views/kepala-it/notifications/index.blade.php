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
                        <p class="mb-0 small opacity-75">Pemberitahuan terbaru untuk Anda</p>
                    </div>
                    <div class="text-end">
                        @if(($unreadCount ?? 0) > 0)
                            <span class="badge bg-white text-danger rounded-pill px-3 py-2 mb-1 fw-bold">{{ $unreadCount }} Belum Dibaca</span>
                        @endif
                        <div class="small opacity-75">{{ $totalCount ?? $notifications->count() }} notifikasi</div>
                    </div>
                </div>
            </div>

            {{-- ═══════════════════════════════════════════ --}}
            {{-- BODY PUTIH (LIST NOTIFIKASI) --}}
            {{-- ═══════════════════════════════════════════ --}}
            <div class="card-body p-4">

                {{-- Tab Filter --}}
                <ul class="nav nav-pills mb-4 gap-2">
                    <li class="nav-item">
                        <a class="nav-link rounded-pill px-3 py-1 small {{ ($filter ?? 'semua') === 'semua' ? 'active bg-danger text-white fw-bold' : 'bg-light text-dark' }}"
                           href="{{ route('kepala.notifications.index', ['filter' => 'semua']) }}">
                            Semua ({{ $totalCount ?? $notifications->count() }})
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link rounded-pill px-3 py-1 small {{ ($filter ?? 'semua') === 'belum_dibaca' ? 'active bg-danger text-white fw-bold' : 'bg-light text-dark' }}"
                           href="{{ route('kepala.notifications.index', ['filter' => 'belum_dibaca']) }}">
                            Belum Dibaca ({{ $unreadCount ?? 0 }})
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link rounded-pill px-3 py-1 small {{ ($filter ?? 'semua') === 'tiket' ? 'active bg-danger text-white fw-bold' : 'bg-light text-dark' }}"
                           href="{{ route('kepala.notifications.index', ['filter' => 'tiket']) }}">
                            Tiket ({{ $ticketCount ?? 0 }})
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link rounded-pill px-3 py-1 small {{ ($filter ?? 'semua') === 'balasan' ? 'active bg-danger text-white fw-bold' : 'bg-light text-dark' }}"
                           href="{{ route('kepala.notifications.index', ['filter' => 'balasan']) }}">
                            Balasan ({{ $replyCount ?? 0 }})
                        </a>
                    </li>
                </ul>

                @php
                    $grouped = $notifications->groupBy(function ($item) {
                        if ($item->created_at->isToday()) return 'Hari ini';
                        if ($item->created_at->isYesterday()) return 'Kemarin';
                        return $item->created_at->translatedFormat('d F Y');
                    });
                @endphp

                @forelse($grouped as $dateLabel => $items)
                    <div class="d-flex justify-content-between align-items-center mb-2 mt-3">
                        <h6 class="fw-bold text-dark mb-0">{{ $dateLabel }}</h6>
                        <small class="text-muted">{{ $items->count() }} notifikasi</small>
                    </div>

                    @foreach($items as $notif)
                        @php
                            $combinedText = strtolower(($notif->type ?? '') . ' ' . ($notif->title ?? ''));
                            $isReply = str_contains($combinedText, 'balasan')
                                || str_contains($combinedText, 'reply')
                                || str_contains($combinedText, 'komentar');

                            $isNew = !$notif->is_read || in_array($notif->id, $unreadIds ?? []);
                            $targetUrl = $notif->ticket_id
                                ? route('kepala.tickets.show', $notif->ticket_id) . ($isReply ? '#balasan' : '')
                                : route('kepala.users.index');
                        @endphp

                        <a href="{{ $targetUrl }}"
                           class="d-flex align-items-start p-3 border-bottom text-decoration-none text-dark {{ $isNew ? 'bg-light' : '' }}">
                            <div class="me-3 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                 style="width: 45px; height: 45px; background-color: #f8d7da;">
                                <i class="bi {{ $isReply ? 'bi-chat-left-text' : 'bi-bell' }}" style="color: #d81b21;"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <span class="fw-bold">{{ $notif->title }}</span>
                                    <span class="badge {{ $isReply ? 'bg-primary-subtle text-primary' : 'bg-danger-subtle text-danger' }} rounded-pill" style="font-size: 0.7rem;">
                                        {{ $isReply ? 'Balasan' : 'Tiket' }}
                                    </span>
                                    @if($isNew)
                                        <span class="badge bg-danger" style="font-size: 0.65rem;">Baru</span>
                                    @endif
                                </div>
                                <div class="text-muted small">{{ $notif->body }}</div>
                                @if($notif->sender)
                                    <div class="text-muted small mt-1">
                                        <i class="bi bi-person"></i> Dari: {{ $notif->sender->name }}
                                    </div>
                                @endif
                            </div>
                            <small class="text-muted flex-shrink-0 ms-2">
                                {{ $dateLabel === 'Hari ini' ? $notif->created_at->diffForHumans() : $notif->created_at->format('H.i') }}
                            </small>
                        </a>
                    @endforeach
                @empty
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-bell-slash fs-1"></i>
                        <p class="mt-2 mb-0">Belum ada notifikasi untuk filter ini.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@endsection