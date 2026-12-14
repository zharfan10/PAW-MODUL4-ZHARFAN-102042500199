<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman depan katalog buku lengkap dengan pencarian dan paginasi (TODO 3)
     */
    public function index(Request $request)
{
    $search = $request->input('search');
    $status = $request->input('status');
    $sort = $request->input('sort', 'terbaru');

    $query = Buku::when($search, function ($q, $search) {
        return $q->where('judul', 'like', "%{$search}%")
                 ->orWhere('penulis', 'like', "%{$search}%");
    });

    // Filter berdasarkan status stok
    if ($status === 'tersedia') {
        $query->where('stok', '>', 0);
    } elseif ($status === 'habis') {
        $query->where('stok', '=', 0);
    }

    // Opsi Pengurutan (Sorting)
    if ($sort === 'terlama') {
        $query->oldest();
    } elseif ($sort === 'judul_asc') {
        $query->orderBy('judul', 'asc');
    } else {
        $query->latest(); // Default terbaru
    }

    // Paginasi 5 data per halaman dengan mempertahankan parameter URL
    $buku = $query->paginate(5)->withQueryString();

    return view('home', compact('buku', 'search'));
}
    /**
     * Menampilkan rincian detail buku untuk publik/mahasiswa (TODO 3)
     */
    public function show(Buku $buku)
    {
        return view('home_show', compact('buku'));
    }
}