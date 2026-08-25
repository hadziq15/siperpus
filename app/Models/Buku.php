<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['kategori_id', 'judul', 'penulis', 'penerbit', 'tahun_terbit', 'isbn', 'sinopsis', 'cover', 'stok', 'stok_tersedia'])]
/**
 * Model untuk menyimpan data buku di perpustakaan.
 */
class Buku extends Model
{
    use HasUuids;

    /**
     * Mengubah nilai tahun dan jumlah stok menjadi integer saat diambil dari database.
     */
    protected function casts(): array
    {
        return [
            'tahun_terbit' => 'integer',
            'stok' => 'integer',
            'stok_tersedia' => 'integer',
        ];
    }

    /**
     * Satu buku berada dalam satu kategori.
     */
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'kategori_id');
    }

    /**
     * Satu buku dapat memiliki banyak riwayat peminjaman.
     */
    public function peminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'buku_id');
    }
}
