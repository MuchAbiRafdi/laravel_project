@extends('layouts.master')

@section('title', 'Home')

@section('content')
<div class="container py-5 text-center">
    <h1 class="display-5 fw-bold text-primary mb-4">Selamat Datang di Website Laravel Praktikum</h1>
    <p class="lead text-muted mb-5">
        Website ini dibuat menggunakan <strong>Laravel + Blade Template</strong> sebagai bagian dari praktikum pengembangan web.
        Jelajahi fitur CRUD Mahasiswa, lihat halaman About dan Contact, serta nikmati tampilan yang menarik!
    </p>

    <!-- Tombol Navigasi -->
    <div class="d-flex justify-content-center mb-5">
        <a href="{{ route('about') }}" class="btn btn-primary btn-lg mx-2 shadow-sm">
            <i class="bi bi-info-circle"></i> Tentang Kami
        </a>
        <a href="{{ route('contact') }}" class="btn btn-outline-dark btn-lg mx-2 shadow-sm">
            <i class="bi bi-envelope"></i> Hubungi Kami
        </a>
        <a href="{{ route('mahasiswa.index') }}" class="btn btn-success btn-lg mx-2 shadow-sm">
            <i class="bi bi-people"></i> Data Mahasiswa
        </a>
    </div>

    <!-- Hero Image -->
    <img src="https://laravel.com/img/logomark.min.svg" 
         alt="Laravel Logo" 
         class="img-fluid mt-3 mb-5"
         style="max-width: 150px; opacity: 0.9;">

    <!-- Bagian Fitur -->
    <div class="row text-start">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <i class="bi bi-lightning-charge text-warning" style="font-size: 3rem;"></i>
                    <h5 class="card-title mt-3">Cepat & Efisien</h5>
                    <p class="card-text text-muted">
                        Laravel membantu pengembangan lebih cepat dengan struktur MVC dan berbagai fitur otomatisasi bawaan.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <i class="bi bi-database text-success" style="font-size: 3rem;"></i>
                    <h5 class="card-title mt-3">CRUD Mahasiswa</h5>
                    <p class="card-text text-muted">
                        Aplikasi ini mendukung fitur tambah, ubah, hapus, dan tampilkan data mahasiswa dengan database MySQL.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center">
                    <i class="bi bi-code-slash text-primary" style="font-size: 3rem;"></i>
                    <h5 class="card-title mt-3">Kustomisasi Mudah</h5>
                    <p class="card-text text-muted">
                        Semua tampilan menggunakan Blade Template, memudahkan kamu dalam membuat layout modern dan responsif.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bagian Ajakan -->
    <div class="mt-5 p-4 bg-light rounded shadow-sm">
        <h4 class="fw-bold">Mulai Eksplorasi Laravel!</h4>
        <p class="text-muted">
            Klik tombol di bawah ini untuk melihat daftar mahasiswa atau menambah data baru.
        </p>
        <a href="{{ route('mahasiswa.create') }}" class="btn btn-danger btn-lg">
            <i class="bi bi-plus-circle"></i> Tambah Mahasiswa
        </a>
    </div>
</div>

<!-- Tambahkan Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
@endsection
