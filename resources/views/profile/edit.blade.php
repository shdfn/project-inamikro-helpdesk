@extends('template')

@section('judul', 'Edit Profil')

@section('konten')

{{-- ⭐ Hapus wrapper col-lg-8 dan justify-content-center agar full width ⭐ --}}
<div class="row">
    <div class="col-12">
        <div class="card card-custom p-4">
            <div class="mb-4 border-bottom pb-3">
                <h4 class="fw-bold mb-1">Edit Profil</h4>
                <p class="text-muted mb-0">Perbarui informasi data diri Anda di sini.</p>
            </div>

            {{-- Tampilkan pesan sukses/error --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Nama Lengkap --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                           value="{{ old('name', auth()->user()->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Username --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">Username</label>
                    <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" 
                           value="{{ old('username', auth()->user()->username) }}" required>
                    @error('username')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Email (Disabled / Locked) --}}
                <div class="mb-4">
                    <label class="form-label fw-bold">Email</label>
                    <input type="email" name="email" class="form-control" 
                           value="{{ auth()->user()->email }}" 
                           disabled 
                           style="background-color: #e9ecef; cursor: not-allowed; border: 1px solid #ced4da;">
                    <small class="text-muted mt-1 d-block">
                        <i class="bi bi-info-circle"></i> Email tidak dapat diubah. Hubungi IT Support jika ingin mengganti email.
                    </small>
                </div>

                <hr class="my-4">

                {{-- Ubah Password --}}
                <div class="mb-4">
                    <h6 class="fw-bold mb-1"><i class="bi bi-shield-lock"></i> Ubah Kata Sandi (Opsional)</h6>
                    <p class="text-muted small mb-3">Kosongkan jika tidak ingin mengganti kata sandi.</p>

                    <div class="row">
                        {{-- Sandi Baru --}}
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label fw-bold">Kata Sandi Baru</label>
                            <div class="input-group">
                                <input type="password" name="password" id="profileNewPass" class="form-control @error('password') is-invalid @enderror" 
                                       placeholder="Minimal 8 karakter">
                                <span class="input-group-text bg-white" style="cursor: pointer;" onclick="toggleProfilePass('profileNewPass', 'iconProfileNew')">
                                    <i class="bi bi-eye" id="iconProfileNew"></i>
                                </span>
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Konfirmasi Sandi Baru --}}
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Konfirmasi Kata Sandi Baru</label>
                            <div class="input-group">
                                <input type="password" name="password_confirmation" id="profileConfirmPass" class="form-control" 
                                       placeholder="Ulangi sandi baru">
                                <span class="input-group-text bg-white" style="cursor: pointer;" onclick="toggleProfilePass('profileConfirmPass', 'iconProfileConfirm')">
                                    <i class="bi bi-eye" id="iconProfileConfirm"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tombol Aksi --}}
                <div class="d-flex justify-content-end gap-2 border-top pt-4 mt-4">
                    <a href="{{ url()->previous() }}" class="btn btn-light border px-4">Batal</a>
                    <button type="submit" class="btn btn-inamikro px-4">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function toggleProfilePass(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }
</script>
@endpush

@endsection