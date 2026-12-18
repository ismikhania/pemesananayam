@extends('layouts.dashboard')

@section('title', 'Pesanan Ayam')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Pesanan Ayam</h2>
            <p class="text-secondary mb-0">Daftar pesanan ayam pelanggan.</p>
        </div>
        <a href="{{ route('transaksi.create') }}" class="btn btn-primary align-self-start">
            <i class="bi bi-basket me-1"></i> Input Pesanan
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>NO</th>
                        <th>PELANGGAN</th>
                        <th>JENIS AYAM</th>
                        <th>TGL PESAN</th>
                        <th>TGL DIAMBIL/DIANTAR</th>
                        <th>BERAT (KG)</th>
                        <th>TOTAL HARGA</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transaksi as $row)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $row->pelanggan->pel_nama }}</td>
                            <td>{{ $row->layanan->lay_jenis }}</td>
                            <td>{{ $row->trans_tgl_masuk->format('d-m-Y') }}</td>
                            <td>{{ $row->trans_tgl_selesai->format('d-m-Y') }}</td>
                            <td>{{ $row->trans_berat }}</td>
                            <td>{{ 'Rp ' . number_format($row->trans_total, 0, ',', '.') }}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('transaksi.edit', $row) }}" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <form action="{{ route('transaksi.destroy', $row) }}" method="post" onsubmit="return confirm('Yakin ingin menghapus data?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-secondary py-4">Belum ada data pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
