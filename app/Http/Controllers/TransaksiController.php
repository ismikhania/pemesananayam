<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksi = Transaksi::with(['pelanggan', 'layanan'])->orderBy('trans_id')->get();

        return view('transaksi.index', compact('transaksi'));
    }

    public function create()
    {
        $pelanggan = Pelanggan::orderBy('pel_nama')->get();
        $layanan = Layanan::orderBy('lay_id')->get();

        return view('transaksi.create', compact('pelanggan', 'layanan'));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data['trans_total'] = $this->hitungTotal($data['trans_id_layanan'], $data['trans_berat']);

        Transaksi::create($data);

        return redirect()->route('transaksi.index')
            ->with('success', 'Data pesanan berhasil ditambahkan.');
    }

    public function edit(Transaksi $transaksi)
    {
        $pelanggan = Pelanggan::orderBy('pel_nama')->get();
        $layanan = Layanan::orderBy('lay_id')->get();

        return view('transaksi.edit', compact('transaksi', 'pelanggan', 'layanan'));
    }

    public function update(Request $request, Transaksi $transaksi)
    {
        $data = $this->validasi($request);
        $data['trans_total'] = $this->hitungTotal($data['trans_id_layanan'], $data['trans_berat']);

        $transaksi->update($data);

        return redirect()->route('transaksi.index')
            ->with('success', 'Data pesanan berhasil diperbarui.');
    }

    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();

        return redirect()->route('transaksi.index')
            ->with('success', 'Data pesanan berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'trans_id_pelanggan' => ['required', 'exists:tb_pelanggan,pel_id'],
            'trans_id_layanan' => ['required', 'exists:tb_layanan,lay_id'],
            'trans_tgl_masuk' => ['required', 'date'],
            'trans_tgl_selesai' => ['required', 'date', 'after_or_equal:trans_tgl_masuk'],
            'trans_berat' => ['required', 'integer', 'min:1'],
        ]);
    }

    private function hitungTotal($lay_id, $berat): int
    {
        $layanan = Layanan::findOrFail($lay_id);

        return (int) $layanan->lay_harga * (int) $berat;
    }
}
