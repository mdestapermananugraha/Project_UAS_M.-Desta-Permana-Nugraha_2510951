<?php

namespace App\Http\Controllers;

use App\Models\AlatOlahraga;

class HomeController extends Controller
{
    public function beranda()
    {
        return view('beranda');
    }

    public function katalog()
    {
        $alat = AlatOlahraga::latest()->get();

        return view('katalog', compact('alat'));
    }
}