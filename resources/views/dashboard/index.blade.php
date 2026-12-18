@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Dashboard</h2>
        <p class="text-secondary mb-0">Sistem informasi pemesanan ayam menggunakan Framework Laravel.</p>
    </div>

    <div class="alert alert-primary d-flex align-items-center" role="alert">
        <i class="bi bi-info-circle-fill fs-4 me-3"></i>
        <div>Selamat datang, {{ auth()->user()->user_namalengkap }}, di aplikasi Pemesanan Ayam.</div>
    </div>
@endsection
