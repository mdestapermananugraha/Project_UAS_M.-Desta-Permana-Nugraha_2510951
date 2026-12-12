<?php

namespace App\Http\Controllers;

use App\Models\AlatOlahraga;
use App\Models\DetailPeminjaman;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;                                      // untuk transaksi database aman
use Illuminate\Support\Str;                                             // untuk bikin kode_pinjam acak

class PinjamController extends Controller
{
    public function keranjang()                                         // 1. BUKA HALAMAN KERANJANG
    {
        $keranjang = session('keranjang', []);                          // ambil isi keranjang dari session (kosong jika belum ada)
        return view('user.keranjang', compact('keranjang'));
    }

    public function tambahKeranjang(AlatOlahraga $alat)                 // 2. TAMBAH ALAT KE KERANJANG (SESSION)
    {
        if ($alat->stok < 1) {
            return back()->with('error', 'Stok alat habis!');
        }

        $keranjang = session('keranjang', []);
        $id = $alat->id;

        if (isset($keranjang[$id])) {                                   // jika alat sudah ada di keranjang, tambah jumlahnya
            if ($keranjang[$id]['jumlah'] < $alat->stok) {              // pastikan tidak melebihi sisa stok di DB
                $keranjang[$id]['jumlah']++;
            } else {
                return back()->with('error', 'Jumlah melebihi sisa stok tersedia.');
            }
        } else {                                                        // jika belum ada, masukkan item baru ke array
            $keranjang[$id] = [
                'id'        => $alat->id,
                'nama_alat' => $alat->nama_alat,
                'stok'      => $alat->stok,
                'jumlah'    => 1,
            ];
        }

        session(['keranjang' => $keranjang]);                           // simpan kembali array ke session
        return back()->with('success', $alat->nama_alat . ' masuk ke keranjang!');
    }

    public function hapusKeranjang($id)                                 // 3. HAPUS 1 ITEM DARI KERANJANG
    {
        $keranjang = session('keranjang', []);
        unset($keranjang[$id]);                                         // hapus item berdasarkan ID alat
        session(['keranjang' => $keranjang]);

        return back()->with('success', 'Alat dihapus dari keranjang.');
    }

    public function ajukanPinjam()                                      // 4. SIMPAN PEMINJAMAN & KURANGI STOK DB
    {
        $keranjang = session('keranjang', []);

        if (empty($keranjang)) {
            return back()->with('error', 'Keranjang pinjam masih kosong.');
        }

        DB::transaction(function () use ($keranjang) {                  // jalankan semua query secara aman
            $peminjaman = Peminjaman::create([                          // A. buat 1 kepala nota peminjaman
                'user_id'     => Auth::id(),
                'kode_pinjam' => 'PJM-' . strtoupper(Str::random(6)),   // contoh: PJM-A7K2M9
                'status'      => 'dipinjam',
            ]);

            foreach ($keranjang as $item) {                             // B. simpan tiap alat ke detail & kurangi stoknya
                $alat = AlatOlahraga::findOrFail($item['id']);

                if ($alat->stok >= $item['jumlah']) {
                    DetailPeminjaman::create([
                        'peminjaman_id'    => $peminjaman->id,
                        'alat_olahraga_id' => $alat->id,
                        'jumlah'           => $item['jumlah'],
                    ]);

                    $alat->decrement('stok', $item['jumlah']);          // STOK OTOMATIS BERKURANG DI DATABASE!
                }
            }
        });

        session()->forget('keranjang');                                 // C. kosongkan keranjang setelah berhasil

        return redirect()->route('katalog')
            ->with('success', 'Peminjaman berhasil diajukan! Silakan ambil alat ke petugas.');
    }
}