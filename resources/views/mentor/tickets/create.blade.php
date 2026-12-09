@extends('template')

@section('judul', 'Lapor Kendala Baru')

@section('konten')

<div class="form-wrapper">
    {{-- ⭐ BULATAN BACKGROUND DIPANGGIL DI SINI ⭐ --}}
    <div class="decor-circle circle-1"></div>
    <div class="decor-circle circle-2"></div>
    <div class="decor-circle circle-3"></div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                
                {{-- Card Form --}}
                <div class="form-card">
                    
                    {{-- Banner Merah Menempel Sempurna di Atas --}}
                    <div class="form-header-banner">
                        <h4 class="fw-bold mb-1"><i class="bi bi-ticket-detailed me-2"></i> Laporkan Kendala Aplikasi</h4>
                        <p class="mb-0 text-white-50" style="font-size: 0.9rem;">Sampaikan kendala aplikasi yang Anda alami agar dapat ditangani segera oleh IT Support.</p>
                    </div>

                    <div class="p-4">
                        {{-- Error Validasi --}}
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

                        <form action="{{ route('mentor.tickets.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            {{-- Judul Kendala --}}
                            <div class="mb-3">
                                <label class="form-label fw-bold">Judul Kendala <span class="text-danger">*</span></label>
                                <input type="text" name="title" class="form-control" value="{{ old('title') }}" 
                                       placeholder="Contoh: Aplikasi kasir POS gagal cetak struk bluetooth" required>
                            </div>

                            <div class="row mb-3">
                                {{-- Kategori --}}
                                <div class="col-md-6 mb-3 mb-md-0">
                                    <label class="form-label fw-bold">Kategori Kendala <span class="text-danger">*</span></label>
                                    <select name="category_id" class="form-select" required>
                                        <option value="">-- Pilih kategori yang paling sesuai --</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                                {{ $cat->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Prioritas --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-bold d-block">Prioritas <span class="text-danger">*</span></label>
                                    <div class="d-flex gap-4 mt-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="priority" id="prioritasRendah" value="Rendah" {{ old('priority') == 'Rendah' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="prioritasRendah">Rendah</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="priority" id="prioritasSedang" value="Sedang" {{ old('priority', 'Sedang') == 'Sedang' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="prioritasSedang">Sedang</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="priority" id="prioritasTinggi" value="Tinggi" {{ old('priority') == 'Tinggi' ? 'checked' : '' }}>
                                            <label class="form-check-label text-danger fw-bold" for="prioritasTinggi">Tinggi</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Nama Merchant --}}
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama Merchant/Mitra Binaan <span class="text-danger">*</span></label>
                                <input type="text" name="merchant_name" class="form-control" value="{{ old('merchant_name') }}" 
                                       placeholder="Pilih nama mitra merchant di Cluster Jawa-03..." required>
                            </div>

                            {{-- Deskripsi --}}
                            <div class="mb-4">
                                <label class="form-label fw-bold">Deskripsi Kendala <span class="text-danger">*</span></label>
                                <textarea name="description" class="form-control" rows="5" 
                                          placeholder="Jelaskan kendala yang terjadi secara detail, termasuk langkah-langkah sebelum error muncul..." required>{{ old('description') }}</textarea>
                            </div>

                            {{-- Lampiran --}}
                            <div class="mb-4">
                                <label class="form-label fw-bold">Lampiran (Opsional)</label>
                                {{-- Kotak tetap menggunakan upload-box (border merah putus-putus) --}}
                                <div class="upload-box rounded p-4 text-center">
                                    <i class="bi bi-cloud-arrow-up text-danger fs-1 mb-2"></i>
                                    <p class="mb-1 text-dark fw-bold">Klik untuk memilih file</p>
                                    <small class="text-muted d-block mb-3">Format: JPG, PNG, PDF, LOG, TXT (Maks. 10MB)</small>
                                    
                                    {{-- Input file dikembalikan ke gaya standar tanpa border merah --}}
                                    <input type="file" name="attachment" class="form-control mx-auto" style="max-width: 100%;">
                                </div>
                            </div>

                            {{-- Tombol Aksi --}}
                            <div class="d-flex justify-content-end gap-2 border-top pt-4">
                                <a href="{{ route('mentor.tickets.index') }}" class="btn btn-light border px-4">Batal</a>
                                <button type="submit" class="btn btn-inamikro px-4">
                                    <i class="bi bi-send me-1"></i> Kirim Tiket
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

@endsection