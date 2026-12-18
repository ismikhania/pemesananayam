<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index()
    {
        $layanan = Layanan::orderBy('lay_id')->get();

        return view('layanan.index', compact('layanan'));
    }

    public function create()
    {
        return view('layanan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'lay_jenis' => ['required', 'max:100'],
            'lay_harga' => ['required', 'integer', 'min:0'],
        ]);

        Layanan::create($data);

        return redirect()->route('layanan.index')
            ->with('success', 'Data jenis ayam berhasil ditambahkan.');
    }

    public function edit(Layanan $layanan)
    {
        return view('layanan.edit', compact('layanan'));
    }

    public function update(Request $request, Layanan $layanan)
    {
        $data = $request->validate([
            'lay_jenis' => ['required', 'max:100'],
            'lay_harga' => ['required', 'integer', 'min:0'],
        ]);

        $layanan->update($data);

        return redirect()->route('layanan.index')
            ->with('success', 'Data jenis ayam berhasil diperbarui.');
    }

    public function destroy(Layanan $layanan)
    {
        try {
            $layanan->delete();
        } catch (QueryException $e) {
            return redirect()->route('layanan.index')
                ->with('error', 'Jenis ayam tidak dapat dihapus karena sudah dipakai pada data pesanan.');
        }

        return redirect()->route('layanan.index')
            ->with('success', 'Data jenis ayam berhasil dihapus.');
    }
}
