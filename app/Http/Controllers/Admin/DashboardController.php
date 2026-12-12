<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AlatOlahraga;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAlat = AlatOlahraga::count();
        $alatTersedia = AlatOlahraga::where('stok', '>', 0)->count();
        $sedangDipinjam = Peminjaman::where('status', 'dipinjam')->count();

        return view('admin.dashboard', compact('totalAlat', 'alatTersedia', 'sedangDipinjam'));
    }
}