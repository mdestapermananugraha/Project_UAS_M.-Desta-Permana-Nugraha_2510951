<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with(['user', 'detail.alat'])
            ->latest()
            ->get();

        return view('admin.peminjaman.index', compact('peminjaman'));
    }

    public function kembalikan(Peminjaman $peminjaman)
    {
        if ($peminjaman->status === 'dipinjam') {
            foreach ($peminjaman->detail as $item) {
                $item->alat->increment('stok', $item->jumlah);
            }

            $peminjaman->update(['status' => 'dikembalikan']);
        }

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Alat untuk kode ' . $peminjaman->kode_pinjam . ' berhasil dikembalikan & stok bertambah!');
    }
}