<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    // Menyesuaikan nama tabel jika tidak menggunakan bentuk plural standar
    protected $table = 'buku';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'judul',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'stok',
        'cover', // <- Penambahan kolom cover untuk menyimpan lokasi file gambar (TODO 2)
    ];

    /**
     * Relasi One-to-Many ke tabel Peminjaman
     */
    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'buku_id');
    }
}