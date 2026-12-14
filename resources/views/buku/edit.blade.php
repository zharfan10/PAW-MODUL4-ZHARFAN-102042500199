@extends('layouts.app') <!-- Sesuaikan dengan layout utama admin kamu jika ada -->

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark fw-bold">Edit Buku</div>
                <div class="card-body">
                    
                    <!-- TODO 8: Tambahkan enctype="multipart/form-data" dan method PUT -->
                    <form action="{{ route('buku.update', $buku->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Input Judul Buku -->
                        <div class="mb-3">
                            <label for="judul" class="form-label fw-semibold">Judul Buku</label>
                            <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul" name="judul" value="{{ old('judul', $buku->judul) }}" required>
                            @error('judul')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Input Penulis -->
                        <div class="mb-3">
                            <label for="penulis" class="form-label fw-semibold">Penulis</label>
                            <input type="text" class="form-control @error('penulis') is-invalid @enderror" id="penulis" name="penulis" value="{{ old('penulis', $buku->penulis) }}" required>
                            @error('penulis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Input Penerbit -->
                        <div class="mb-3">
                            <label for="penerbit" class="form-label fw-semibold">Penerbit</label>
                            <input type="text" class="form-control @error('penerbit') is-invalid @enderror" id="penerbit" name="penerbit" value="{{ old('penerbit', $buku->penerbit) }}" required>
                            @error('penerbit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Input Tahun Terbit -->
                        <div class="mb-3">
                            <label for="tahun_terbit" class="form-label fw-semibold">Tahun Terbit</label>
                            <input type="number" class="form-control @error('tahun_terbit') is-invalid @enderror" id="tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}" required>
                            @error('tahun_terbit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Input Stok -->
                        <div class="mb-3">
                            <label for="stok" class="form-label fw-semibold">Jumlah Stok</label>
                            <input type="number" class="form-control @error('stok') is-invalid @enderror" id="stok" name="stok" value="{{ old('stok', $buku->stok) }}" min="0" required>
                            @error('stok')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- TODO 8: Menampilkan Sampul Saat Ini & Input Ganti Sampul -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Sampul Saat Ini</label>
                            <div class="mb-2">
                                @if($buku->cover)
                                    <img src="{{ asset('storage/' . $buku->cover) }}" alt="{{ $buku->judul }}" class="img-thumbnail" style="max-height: 150px;">
                                @else
                                    <p class="text-muted small">Tidak ada sampul yang diunggah.</p>
                                @endif
                            </div>

                            <label for="cover" class="form-label fw-semibold">Ganti Sampul (Opsional)</label>
                            <input type="file" class="form-control @error('cover') is-invalid @enderror" id="cover" name="cover" accept="image/*" onchange="previewImage(event)">
                            <small class="text-muted">Biarkan kosong jika tidak ingin mengubah sampul. Format: JPG, JPEG, PNG. Maks: 2 MB.</small>
                            @error('cover')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <!-- Wadah Pratinjau Gambar Baru -->
                            <div class="mt-2">
                                <img id="imagePreview" src="#" alt="Pratinjau Sampul Baru" class="img-thumbnail d-none" style="max-height: 150px;">
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('buku.index') }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary">Perbarui Buku</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- Skrip JavaScript untuk Pratinjau Gambar -->
<script>
function previewImage(event) {
    var input = event.target;
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var preview = document.getElementById('imagePreview');
            preview.src = e.target.result;
            preview.classList.remove('d-none');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection