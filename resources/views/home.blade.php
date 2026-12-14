@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- Bagian Header & Judul Katalog -->
    <div class="text-center mb-5">
        <h2 class="fw-bold">Katalog Koleksi Buku</h2>
        <p class="text-muted">Temukan dan pinjam buku referensi perkuliahan terbaikmu</p>
        
        <!-- Flash Notification -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    </div>

    <!-- TODO 10: Formulir Pencarian Terpadu dengan Filter Stok & Sorting -->
    <form action="{{ route('home') }}" method="GET" class="row g-3 mb-5 justify-content-center align-items-center">
        <!-- Input Kata Kunci (Judul / Penulis) -->
        <div class="col-md-4">
            <input type="text" name="search" class="form-control" placeholder="Cari judul, penulis..." value="{{ request('search') }}">
        </div>

        <!-- Dropdown Filter Ketersediaan Stok -->
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">Semua Status Stok</option>
                <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="habis" {{ request('status') == 'habis' ? 'selected' : '' }}>Stok Habis</option>
            </select>
        </div>

        <!-- Dropdown Pengurutan (Sorting) -->
        <div class="col-md-3">
            <select name="sort" class="form-select">
                <option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Urutkan: Terbaru</option>
                <option value="terlama" {{ request('sort') == 'terlama' ? 'selected' : '' }}>Urutkan: Terlama</option>
                <option value="judul_asc" {{ request('sort') == 'judul_asc' ? 'selected' : '' }}>Judul (A-Z)</option>
            </select>
        </div>

        <!-- Tombol Aksi Cari & Reset -->
        <div class="col-md-2 d-flex gap-2">
            <button class="btn btn-primary w-100" type="submit">Cari</button>
            @if(request('search') || request('status') || request('sort'))
                <a href="{{ route('home') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>

    <!-- TODO 10: Grid Kartu Buku dengan Sampul & Status Stok -->
    <div class="row">
        @forelse($buku as $item)
            <div class="col-md-3 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    @if($item->cover)
                        <img src="{{ asset('storage/' . $item->cover) }}" class="card-img-top" style="height: 240px; object-fit: cover;" alt="{{ $item->judul }}">
                    @else
                        <div class="text-center py-5 bg-light text-muted d-flex align-items-center justify-content-center" style="height: 240px;">
                            <span>Tidak Ada Sampul</span>
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column">
                        <h6 class="fw-bold mb-1">{{ $item->judul }}</h6>
                        <p class="text-muted small mb-2">{{ $item->penulis }}</p>
                        
                        <div class="mt-auto">
                            <span class="badge {{ $item->stok > 0 ? 'bg-success' : 'bg-danger' }}">
                                {{ $item->stok > 0 ? 'Tersedia (' . $item->stok . ')' : 'Stok Habis' }}
                            </span>
                        </div>
                    </div>

                    <div class="card-footer bg-white border-top-0 pb-3">
                        <a href="{{ route('buku.publik.show', $item->id) }}" class="btn btn-outline-primary btn-sm w-100 fw-semibold">Lihat Detail</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="text-center text-muted fs-5 py-5">Buku tidak ditemukan.</p>
            </div>
        @endforelse
    </div>

    <!-- Navigasi Paginasi dengan Query String Persistence -->
    <div class="d-flex justify-content-center mt-4">
        {{ $buku->links() }}
    </div>
</div>
@endsection