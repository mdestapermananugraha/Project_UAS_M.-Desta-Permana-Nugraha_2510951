<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlatOlahraga extends Model
{
    protected $table = 'alat_olahraga';

    protected $fillable = [
        'nama_alat',
        'kategori',
        'stok',
        'deskripsi',
        'foto',
    ];

    public function detailPeminjaman()
    {
        return $this->hasMany(DetailPeminjaman::class, 'alat_olahraga_id');
    }
}