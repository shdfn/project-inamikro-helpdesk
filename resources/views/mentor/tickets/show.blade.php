@extends('template')

@section('judul', 'Detail Tiket')

@section('konten')

{{-- ═══════════════════════════════════════════ --}}
{{-- HEADER TIKET --}}
{{-- ═══════════════════════════════════════════ --}}
<div class="mb-3">
    <a href="{{ route('mentor.tickets.index') }}" class="text-decoration-none text-muted">
        <i class="bi bi-arrow-left"></i> Kembali ke Tiket Saya
    </a>
    <h2 class="fw-bold mt-2">#{{ $ticket->ticket_number }}</h2>
    <h5 class="text-muted">{{ $ticket->title }}</h5>
    <div class="mt-2">
        <span class="badge {{ $ticket->status_badge_class }} px-3 py-2 rounded-pill">
            <i class="bi bi-{{ $ticket->status_icon }}"></i> {{ $ticket->status_label }}
        </span>
        <span class="badge badge-soft-danger px-3 py-2 rounded-pill">{{ $ticket->priority }}</span>
    </div>
</div>

<div class="row g-4">

    {{-- ═══════════════════════════════════════════ --}}
    {{-- KOLOM KIRI --}}
    {{-- ═══════════════════════════════════════════ --}}
    <div class="col-md-7">

        {{-- INFORMASI TIKET --}}
        <div class="card card-custom p-4 mb-4">
            <h5 class="fw-bold mb-3">Informasi Tiket</h5>
            <table class="table table-borderless table-sm mb-0">
                <tbody>
                    <tr>
                        <td class="text-muted" style="width: 20%;">Pelapor</td>
                        <td style="width: 30%;" class="fw-bold">{{ $ticket->mentor->name ?? '-' }}</td>
                        <td class="text-muted" style="width: 20%;">IT Support</td>
                        <td style="width: 30%;" class="fw-bold">{{ $ticket->itSupport->name ?? 'Belum ditugaskan' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Kategori</td>
                        <td>{{ $ticket->category->name ?? '-' }}</td>
                        <td class="text-muted">Respon Pertama</td>
                        <td>{{ $ticket->first_response_at ? $ticket->first_response_at->format('d M Y, H:i') : '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Prioritas</td>
                        <td class="text-danger fw-bold">{{ $ticket->priority }}</td>
                        <td class="text-muted">Selesai</td>
                        <td>{{ $ticket->resolved_at ? $ticket->resolved_at->format('d M Y, H:i') : '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Waktu Masuk</td>
                        <td>{{ $ticket->created_at->format('d M Y, H:i') }}</td>
                        <td class="text-muted">Status</td>
                        <td>
                            <span class="badge {{ $ticket->status_badge_class }} rounded-pill px-3">
                                <i class="bi bi-{{ $ticket->status_icon }}"></i>
                                {{ $ticket->status_label }}
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- DISKUSI --}}
        <div class="card card-custom p-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-chat-left-text"></i> Diskusi</h5>

            <div class="chat-area" style="max-height: 450px; overflow-y: auto; padding-right: 8px;">

                {{-- DESKRIPSI KENDALA AWAL --}}
                <div class="d-flex mb-3">
                    <div class="me-2">
                        <div class="rounded-circle bg-danger text-white d-flex align-items-center justify-content-center"
                            style="width: 40px; height: 40px;">
                            <i class="bi bi-file-text"></i>
                        </div>
                    </div>
                    <div class="p-3 rounded-3 bg-light border-start border-4 border-danger flex-grow-1"
                        style="max-width: 85%;">
                        <small class="d-block mb-1 fw-bold text-danger">
                            <i class="bi bi-pin-angle-fill"></i> Deskripsi Kendala Awal
                        </small>
                        <small class="d-block mb-2 text-muted">
                            {{ $ticket->mentor->name ?? 'Mentor' }} — {{ $ticket->created_at->format('d M Y, H:i') }}
                        </small>
                        <div class="mt-2">
                            {{ $ticket->description }}
                        </div>

                        @if($ticket->attachment)
                            <div class="mt-2 pt-2 border-top border-danger">
                                @if(in_array(strtolower(pathinfo($ticket->attachment, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                    <a href="{{ asset('storage/' . $ticket->attachment) }}" target="_blank" title="Klik untuk memperbesar">
                                        <img src="{{ asset('storage/' . $ticket->attachment) }}"
                                            alt="Lampiran Kendala"
                                            class="img-fluid rounded mt-1"
                                            style="max-height: 200px; object-fit: contain; border: 1px solid #ddd; padding: 5px;">
                                    </a>
                                @else
                                    <a href="{{ asset('storage/' . $ticket->attachment) }}" download
                                    class="text-dark small text-decoration-none">
                                        <i class="bi bi-paperclip"></i> {{ basename($ticket->attachment) }}
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

                {{-- PEMISAH --}}
                @if($ticket->messages->count() > 0)
                    <hr class="my-3">
                    <div class="text-center mb-3">
                        <small class="text-muted">
                            <i class="bi bi-chat-dots"></i>
                            {{ $ticket->messages->count() }} pesan diskusi
                        </small>
                    </div>
                @endif

                {{-- PESAN DISKUSI --}}
                @forelse($ticket->messages as $msg)
                    @if($msg->user_id === auth()->id())
                        {{-- Pesan dari diri sendiri (Mentor) --}}
                        <div class="d-flex mb-3 justify-content-end">
                            <div class="p-3 rounded-3 chat-bubble-right" style="max-width: 80%;">
                                <small class="d-block text-end mb-1 fw-bold">
                                    (Anda) {{ $msg->user->name }}
                                </small>
                                <small class="d-block text-end mb-2 opacity-75" style="font-size: 0.7rem;">
                                    {{ $msg->created_at ? $msg->created_at->format('d M Y H:i') : '' }}
                                </small>
                                <div class="text-end">{{ $msg->message }}</div>
                                @if($msg->attachment)
                                    <div class="mt-2 pt-2 border-top">
                                        @if(Str::endsWith($msg->attachment, ['.jpg', '.jpeg', '.png', '.gif', '.webp']))
                                            <div class="text-end mt-1">
                                                <a href="{{ asset('storage/' . $msg->attachment) }}" target="_blank">
                                                    <img src="{{ asset('storage/' . $msg->attachment) }}" alt="Lampiran" class="img-fluid rounded" style="max-height: 200px; object-fit: cover;">
                                                </a>
                                            </div>
                                        @else
                                            <a href="{{ asset('storage/' . $msg->attachment) }}" download class="text-white small text-decoration-none">
                                                <i class="bi bi-paperclip"></i> {{ basename($msg->attachment) }}
                                            </a>
                                        @endif
                                    </div>
                                @endif
                            </div>
                            <div class="ms-2">
                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center"
                                     style="width: 40px; height: 40px;">
                                    <i class="bi bi-person-fill"></i>
                                </div>
                            </div>
                        </div>
                    @else
                        {{-- Pesan dari IT Support --}}
                        <div class="d-flex mb-3">
                            <div class="me-2">
                                <div class="rounded-circle bg-danger text-white d-flex align-items-center justify-content-center"
                                     style="width: 40px; height: 40px;">
                                    <i class="bi bi-person-fill"></i>
                                </div>
                            </div>
                            <div class="p-3 rounded-3 chat-bubble-left" style="max-width: 80%;">
                                <small class="d-block mb-1 fw-bold">
                                    {{ $msg->user->name ?? 'User' }} (IT Support)
                                </small>
                                <small class="d-block mb-2 opacity-75" style="font-size: 0.7rem;">
                                    {{ $msg->created_at ? $msg->created_at->format('d M Y H:i') : '' }}
                                </small>
                                {{ $msg->message }}
                                @if($msg->attachment)
                                    <div class="mt-2 pt-2 border-top">
                                        @if(Str::endsWith($msg->attachment, ['.jpg', '.jpeg', '.png', '.gif', '.webp']))
                                            <img src="{{ asset('storage/' . $msg->attachment) }}" alt="Lampiran" class="img-fluid rounded mt-1" style="max-height: 200px; cursor: pointer;" onclick="window.open(this.src)">
                                        @else
                                            <a href="{{ asset('storage/' . $msg->attachment) }}" download class="text-dark small text-decoration-none">
                                                <i class="bi bi-paperclip"></i> {{ basename($msg->attachment) }}
                                            </a>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif
                @empty
                    <div class="text-center text-muted py-3">
                        <i class="bi bi-chat-dots fs-2"></i>
                        <p class="mb-0 mt-2 small">Belum ada balasan dari IT Support.</p>
                    </div>
                @endforelse
            </div>

            {{-- FORM KIRIM PESAN --}}
            @if($ticket->status !== 'Ditutup')
                <div class="mt-3 pt-3 border-top">
                    <form action="{{ route('mentor.tickets.message', $ticket->id) }}" method="POST"
                          enctype="multipart/form-data">
                        @csrf
                        <div class="input-group">
                            <label for="fileInput" class="input-group-text bg-white border-end-0" style="cursor: pointer;">
                                <i class="bi bi-paperclip"></i>
                            </label>
                            <input type="file" id="fileInput" name="attachment" class="d-none">
                            <input type="text" name="message" class="form-control border-start-0"
                                   placeholder="Tulis pesan..." required>
                            <button class="btn btn-inamikro" type="submit">
                                <i class="bi bi-send"></i> Kirim
                            </button>
                        </div>
                        <small id="fileName" class="text-muted d-block mt-1"></small>
                    </form>
                </div>
            @else
                <div class="mt-3 pt-3 border-top">
                    <div class="alert alert-secondary mb-0 text-center">
                        <i class="bi bi-lock-fill"></i>
                        <small>Tiket sudah ditutup. Diskusi tidak dapat dilanjutkan.</small>
                    </div>
                </div>
            @endif
        </div>

    </div>

    {{-- ═══════════════════════════════════════════ --}}
    {{-- KOLOM KANAN --}}
    {{-- ═══════════════════════════════════════════ --}}
    <div class="col-md-5">

        {{-- Riwayat Penanganan --}}
        @include('tickets.handler-history')

        {{-- TIMELINE SLA --}}
        @php
            $chronologicalMessages = $ticket->messages
                ->filter(fn($msg) => $msg->user !== null)
                ->sortBy('created_at')
                ->values();

            $firstItMessage = $chronologicalMessages->first(
                fn($msg) => in_array($msg->user->role, ['it_support', 'kepala_it'])
            );

            $firstResponderName = $firstItMessage->user->name ?? ($ticket->itSupport->name ?? null);
            $firstResponderRole = $firstItMessage
                ? ($firstItMessage->user->role === 'kepala_it' ? 'Kepala IT' : 'IT Support')
                : ($ticket->itSupport ? 'IT Support' : null);

            $repliersList = $chronologicalMessages
                ->map(fn($msg) => $msg->user->name)
                ->unique()
                ->values();
        @endphp

        <div class="card card-custom p-4 mb-4">
            <h5 class="fw-bold mb-4">Timeline SLA</h5>

            <div class="timeline-container ps-3">
                {{-- 1. Tiket Masuk --}}
                <div class="timeline-item is-active position-relative pb-4">
                    <div class="timeline-dot is-active position-absolute"></div>
                    <div class="fw-bold text-danger ms-3">Tiket Masuk</div>
                    <div class="text-muted ms-3" style="font-size: 0.8rem;">
                        {{ $ticket->created_at->format('d M Y, H:i') }}
                    </div>
                    <div class="text-muted ms-3 mt-1" style="font-size: 0.76rem;">
                        Pelapor: <strong>{{ $ticket->mentor->name ?? '-' }}</strong>
                    </div>
                </div>

                {{-- 2. Respon Pertama --}}
                @php $isRespon = $ticket->first_response_at ? true : false; @endphp
                <div class="timeline-item {{ $isRespon ? 'is-active' : '' }} position-relative pb-4">
                    <div class="timeline-dot {{ $isRespon ? 'is-active' : '' }} position-absolute"></div>
                    <div class="{{ $isRespon ? 'fw-bold text-danger' : 'text-muted' }} ms-3">Respon Pertama</div>
                    <div class="text-muted ms-3" style="font-size: 0.8rem;">
                        {{ $isRespon ? $ticket->first_response_at->format('d M Y, H:i') : 'Belum ada respon' }}
                    </div>
                    @if($firstResponderName)
                        <div class="text-muted ms-3 mt-1" style="font-size: 0.76rem;">
                            Ditangani pertama oleh: <strong>{{ $firstResponderName }}</strong> ({{ $firstResponderRole }})
                        </div>
                    @endif
                    @if($repliersList->count() > 0)
                        <div class="text-muted ms-3 mt-1" style="font-size: 0.75rem;">
                            Membalas pesan: <strong>{{ $repliersList->join(', ') }}</strong>
                        </div>
                    @endif
                </div>

                {{-- 3. Penanganan Selesai --}}
                @php $isSelesai = in_array($ticket->status, ['Selesai', 'Ditutup']) ? true : false; @endphp
                <div class="timeline-item {{ $isSelesai ? 'is-active' : '' }} position-relative pb-4">
                    <div class="timeline-dot {{ $isSelesai ? 'is-active' : '' }} position-absolute"></div>
                    <div class="{{ $isSelesai ? 'fw-bold text-danger' : 'text-muted' }} ms-3">Penanganan Selesai</div>
                    <div class="text-muted ms-3" style="font-size: 0.8rem;">
                        {{ $ticket->resolved_at ? $ticket->resolved_at->format('d M Y, H:i') : 'Belum selesai' }}
                    </div>
                    @if($isSelesai && ($ticket->itSupport || $firstResponderName))
                        <div class="text-muted ms-3 mt-1" style="font-size: 0.76rem;">
                            Diselesaikan oleh: <strong>{{ $ticket->itSupport->name ?? $firstResponderName }}</strong> (IT Support)
                        </div>
                    @endif
                </div>

                {{-- 4. Ditutup --}}
                @php $isTutup = $ticket->status === 'Ditutup' ? true : false; @endphp
                <div class="timeline-item {{ $isTutup ? 'is-active' : '' }} position-relative">
                    <div class="timeline-dot {{ $isTutup ? 'is-active' : '' }} position-absolute"></div>
                    <div class="{{ $isTutup ? 'fw-bold text-danger' : 'text-muted' }} ms-3">Ditutup</div>
                    <div class="text-muted ms-3" style="font-size: 0.8rem;">
                        {{ $isTutup && $ticket->updated_at ? $ticket->updated_at->format('d M Y, H:i') : 'Belum ditutup' }}
                    </div>
                    @if($isTutup)
                        <div class="text-muted ms-3 mt-1" style="font-size: 0.76rem;">
                            Dikonfirmasi selesai oleh: <strong>{{ $ticket->mentor->name ?? 'Mentor' }}</strong> (Mentor)
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- KONFIRMASI PENYELESAIAN --}}
        @if($ticket->status === 'Selesai')
            <div class="card card-custom p-4 border-start border-4 border-success mb-4">
                <div class="text-center">
                    <i class="bi bi-patch-question text-success fs-1"></i>
                    <h5 class="fw-bold mt-2">Konfirmasi Penyelesaian</h5>
                    <p class="text-muted small mb-3">
                        IT Support sudah menandai tiket ini <strong>selesai</strong>. Apakah kendala Anda sudah teratasi?
                    </p>
                </div>

                {{-- CATATAN PENYELESAIAN DARI IT SUPPORT --}}
                @if($ticket->resolution_note)
                    <div class="p-3 rounded-3 bg-light border mb-3 text-start">
                        <small class="fw-bold text-dark d-block mb-1">
                            <i class="bi bi-journal-check text-success"></i> Catatan Penyelesaian dari IT Support:
                        </small>
                        <div class="small text-secondary">{{ $ticket->resolution_note }}</div>
                    </div>
                @endif

                {{-- INFO BATAS AUTO-CLOSE 24 JAM --}}
                @if($ticket->resolved_at)
                    <div class="alert alert-light border small text-muted mb-3 py-2">
                        <i class="bi bi-clock-history"></i>
                        Jika tidak ada konfirmasi hingga <strong>{{ $ticket->resolved_at->copy()->addHours(24)->format('d M Y, H:i') }}</strong>, tiket akan ditutup otomatis oleh sistem.
                    </div>
                @endif

                <div class="text-center">
                    <form action="{{ route('mentor.tickets.confirm', $ticket->id) }}" method="POST"
                          onsubmit="return confirm('Yakin kendala sudah teratasi? Tiket akan ditutup.')">
                        @csrf
                        <button type="submit" class="btn btn-inamikro w-100 mb-2">
                            <i class="bi bi-check-circle"></i> Ya, Kendala Sudah Teratasi
                        </button>
                    </form>

                    <button type="button" class="btn btn-outline-warning w-100"
                            data-bs-toggle="collapse" data-bs-target="#formBelumSelesai">
                        <i class="bi bi-exclamation-circle"></i> Belum, Masih Ada Kendala
                    </button>

                    <div class="collapse mt-3" id="formBelumSelesai">
                        <div class="alert alert-warning text-start small">
                            <strong>Kendala belum teratasi?</strong><br>
                            Kirim pesan ke IT Support untuk melanjutkan penanganan.
                        </div>
                        <form action="{{ route('mentor.tickets.message', $ticket->id) }}" method="POST">
                            @csrf
                            <textarea name="message" class="form-control form-control-sm mb-2"
                                      rows="3" placeholder="Jelaskan kendala yang masih terjadi..." required></textarea>
                            <button type="submit" class="btn btn-warning btn-sm w-100">
                                <i class="bi bi-send"></i> Kirim Pesan ke IT Support
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endif

        {{-- INFO STATUS --}}
        @if($ticket->status === 'Ditutup')
            <div class="card card-custom p-4 border-start border-4 border-secondary">
                <div class="text-center">
                    <i class="bi bi-check-circle-fill text-secondary fs-1"></i>
                    <h6 class="fw-bold mt-2 mb-1">Tiket Sudah Ditutup</h6>
                    <small class="text-muted">Penanganan tiket ini telah selesai dan ditutup.</small>
                </div>
                @if($ticket->resolution_note)
                    <div class="mt-3 pt-3 border-top text-start">
                        <small class="fw-bold d-block text-muted mb-1">Catatan Penyelesaian dari IT Support:</small>
                        <div class="p-2 rounded bg-light small">{{ $ticket->resolution_note }}</div>
                    </div>
                @endif
            </div>
        @elseif(in_array($ticket->status, ['Baru', 'Ditangani IT', 'Dibalas IT', 'Dibalas Mentor']))
            <div class="card card-custom p-4 border-start border-4 border-info">
                <div class="text-center">
                    <i class="bi bi-hourglass-split text-info fs-1"></i>
                    <h6 class="fw-bold mt-2 mb-1">
                        @if($ticket->status === 'Baru') Menunggu IT Support Mengambil Tiket
                        @elseif($ticket->status === 'Ditangani IT') IT Support Sedang Menangani
                        @elseif($ticket->status === 'Dibalas IT') Menunggu Balasan Anda
                        @elseif($ticket->status === 'Dibalas Mentor') Menunggu IT Support Menindaklanjuti
                        @endif
                    </h6>
                    <small class="text-muted">
                        Tombol konfirmasi akan muncul setelah IT Support menandai tiket selesai.
                    </small>
                </div>
            </div>
        @endif

    </div>

</div>

<script>
    document.getElementById('fileInput')?.addEventListener('change', function(e) {
        document.getElementById('fileName').textContent = e.target.files[0]?.name ?? '';
    });

    document.addEventListener('DOMContentLoaded', function () {
        const chatArea = document.querySelector('.chat-area');
        if (chatArea) {
            chatArea.scrollTop = 0;
        }
    });
</script>

@endsection