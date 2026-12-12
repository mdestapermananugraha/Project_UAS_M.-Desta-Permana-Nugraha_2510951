<?php

namespace App\Http\Controllers;

use App\Models\AlatOlahraga;
use App\Models\DetailPeminjaman;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PinjamController extends Controller
{
    public function keranjang()
    {
        $keranjang = session('keranjang', []);
        return view('user.keranjang', compact('keranjang'));
    }

    public function tambahKeranjang(AlatOlahraga $alat)
    {
        if ($alat->stok < 1) {
            return back()->with('error', 'Stok alat habis!');
        }

        $keranjang = session('keranjang', []);
        $id = $alat->id;

        if (isset($keranjang[$id])) {
            if ($keranjang[$id]['jumlah'] < $alat->stok) {
                $keranjang[$id]['jumlah']++;
            } else {
                return back()->with('error', 'Jumlah melebihi sisa stok tersedia.');
            }
        } else {
            $keranjang[$id] = [
                'id'        => $alat->id,
                'nama_alat' => $alat->nama_alat,
                'stok'      => $alat->stok,
                'jumlah'    => 1,
            ];
        }

        session(['keranjang' => $keranjang]);
        return back()->with('success', $alat->nama_alat . ' masuk ke keranjang!');
    }

    public function hapusKeranjang($id)
    {
        $keranjang = session('keranjang', []);
        unset($keranjang[$id]);
        session(['keranjang' => $keranjang]);

        return back()->with('success', 'Alat dihapus dari keranjang.');
    }

    public function ajukanPinjam()
    {
        $keranjang = session('keranjang', []);

        if (empty($keranjang)) {
            return back()->with('error', 'Keranjang pinjam masih kosong.');
        }

        DB::transaction(function () use ($keranjang) {
            $peminjaman = Peminjaman::create([
                'user_id'     => Auth::id(),
                'kode_pinjam' => 'PJM-' . strtoupper(Str::random(6)),
                'status'      => 'dipinjam',
            ]);

            foreach ($keranjang as $item) {
                $alat = AlatOlahraga::findOrFail($item['id']);

                if ($alat->stok >= $item['jumlah']) {
                    DetailPeminjaman::create([
                        'peminjaman_id'    => $peminjaman->id,
                        'alat_olahraga_id' => $alat->id,
                        'jumlah'           => $item['jumlah'],
                    ]);

                    $alat->decrement('stok', $item['jumlah']);
                }
            }
        });

        session()->forget('keranjang');

        return redirect()->route('katalog')
            ->with('success', 'Peminjaman berhasil diajukan! Silakan ambil alat ke petugas.');
    }
} 