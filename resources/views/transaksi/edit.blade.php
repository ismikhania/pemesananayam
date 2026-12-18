@extends('layouts.dashboard')

@section('title', 'Edit Pesanan')

@section('content')
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Edit Pesanan</h2>
        <p class="text-secondary mb-0">Perbarui data pesanan ayam.</p>
    </div>

    <div class="row">
        <div class="col-12 col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('transaksi.update', $transaksi) }}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="trans_id_pelanggan" class="form-label">Pelanggan</label>
                            <select class="form-select @error('trans_id_pelanggan') is-invalid @enderror" id="trans_id_pelanggan" name="trans_id_pelanggan">
                                <option value="">-- Pilih pelanggan --</option>
                                @foreach ($pelanggan as $p)
                                    <option value="{{ $p->pel_id }}" @selected(old('trans_id_pelanggan', $transaksi->trans_id_pelanggan) == $p->pel_id)>{{ $p->pel_nama }}</option>
                                @endforeach
                            </select>
                            @error('trans_id_pelanggan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="trans_id_layanan" class="form-label">Jenis Ayam</label>
                            <select class="form-select @error('trans_id_layanan') is-invalid @enderror" id="trans_id_layanan" name="trans_id_layanan">
                                <option value="" data-harga="0">-- Pilih jenis ayam --</option>
                                @foreach ($layanan as $l)
                                    <option value="{{ $l->lay_id }}" data-harga="{{ $l->lay_harga }}" @selected(old('trans_id_layanan', $transaksi->trans_id_layanan) == $l->lay_id)>{{ $l->lay_jenis }} (Rp {{ number_format($l->lay_harga, 0, ',', '.') }}/kg)</option>
                                @endforeach
                            </select>
                            @error('trans_id_layanan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="trans_tgl_masuk" class="form-label">Tanggal Pesan</label>
                            <input type="date" class="form-control @error('trans_tgl_masuk') is-invalid @enderror" id="trans_tgl_masuk" name="trans_tgl_masuk" value="{{ old('trans_tgl_masuk', $transaksi->trans_tgl_masuk->format('Y-m-d')) }}">
                            @error('trans_tgl_masuk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="trans_tgl_selesai" class="form-label">Tanggal Diambil / Diantar</label>
                            <input type="date" class="form-control @error('trans_tgl_selesai') is-invalid @enderror" id="trans_tgl_selesai" name="trans_tgl_selesai" value="{{ old('trans_tgl_selesai', $transaksi->trans_tgl_selesai->format('Y-m-d')) }}">
                            @error('trans_tgl_selesai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="trans_berat" class="form-label">Berat Pesanan (Kg)</label>
                            <input type="number" class="form-control @error('trans_berat') is-invalid @enderror" id="trans_berat" name="trans_berat" value="{{ old('trans_berat', $transaksi->trans_berat) }}" min="1">
                            @error('trans_berat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="trans_total" class="form-label">Total Harga (otomatis)</label>
                            <input type="text" class="form-control fw-bold text-primary" id="trans_total" value="Rp 0" readonly>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-floppy me-1"></i> Update
                            </button>
                            <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-1"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
