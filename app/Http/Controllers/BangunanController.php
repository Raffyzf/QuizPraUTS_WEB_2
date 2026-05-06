<?php

namespace App\Http\Controllers;

use App\Models\Bangunan;
use Illuminate\Http\Request;

class BangunanController extends Controller
{
    public function index()
    {
        $bangunans = Bangunan::paginate(10);
        return view('bangunan.index', compact('bangunans'));
    }

    public function create()
    {
        return view('bangunan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'alamat' => 'required',
            'luas_kamar' => 'required|numeric',
            'jenis_kamar' => 'required',
            'is_full' => 'required|boolean',
            'harga' => 'required|numeric',
        ]);

        Bangunan::create($validated);
        return redirect()->route('bangunan.index')->with('success', 'Bangunan berhasil dibuat.');
        
    }

    public function edit(Bangunan $bangunan)
    {
        return view('bangunan.edit', compact('bangunan'));
    }

    public function update(Request $request, Bangunan $bangunan)
    {
        $request->validate([
            'alamat' => 'required',
            'luas_kamar' => 'required|numeric',
            'jenis_kamar' => 'required',
            'is_full' => 'required|boolean',
            'harga' => 'required|numeric',
        ]);

        $bangunan->update($request->all());
        return redirect()->route('bangunan.index')->with('success', 'Bangunan berhasil di update.');
    }

    public function destroy(Bangunan $bangunan)
    {
        $bangunan->delete();
        return redirect()->route('bangunan.index')->with('success', 'Bangunan berhasil dihapus.');
    }
}
