<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AlatOlahraga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlatController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->q;

        $alat = AlatOlahraga::when($q, function ($query) use ($q) {
                $query->where('nama_alat', 'like', "%{$q}%");
            })
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return view('admin.alat.index', compact('alat', 'q'));
    }

    public function create()
    {
        return view('admin.alat.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_alat' => 'required|string|max:255',
            'kategori'  => 'required|in:Bola,Raket,Perlengkapan',
            'stok'      => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'foto'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('alat', 'public');
        }

        AlatOlahraga::create($validated);

        return redirect()->route('admin.alat.index')->with('success', 'Alat olahraga berhasil ditambahkan!');
    }

    public function show(AlatOlahraga $alat)
    {
        return view('admin.alat.show', compact('alat'));
    }

    public function edit(AlatOlahraga $alat)
    {
        return view('admin.alat.edit', compact('alat'));
    }

    public function update(Request $request, AlatOlahraga $alat)
    {
        $validated = $request->validate([
            'nama_alat' => 'required|string|max:255',
            'kategori'  => 'required|in:Bola,Raket,Perlengkapan',
            'stok'      => 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
            'foto'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($alat->foto) {
                Storage::disk('public')->delete($alat->foto);
            }
            $validated['foto'] = $request->file('foto')->store('alat', 'public');
        }

        $alat->update($validated);

        return redirect()->route('admin.alat.index')->with('success', 'Data alat berhasil diperbarui!');
    }

    public function destroy(AlatOlahraga $alat)
    {
        if ($alat->foto) {
            Storage::disk('public')->delete($alat->foto);
        }

        $alat->delete();

        return redirect()->route('admin.alat.index')->with('success', 'Alat olahraga berhasil dihapus!');
    }
}