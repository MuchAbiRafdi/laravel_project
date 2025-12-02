@extends('layouts.master')

@section('title', 'About')

@section('content')
<div class="container py-5">

    <!-- Judul dan Deskripsi Utama -->
    <div class="text-center mb-5">
        <h1 class="display-5 fw-bold text-primary">Tentang Kami</h1>
        <p class="lead text-muted mt-3">
            Website ini dikembangkan sebagai bagian dari praktikum <strong>Laravel Framework</strong>.
            Kami berfokus pada pembelajaran pembuatan aplikasi web modern menggunakan pendekatan MVC dan Blade Template.
        </p>
        <img src="{{ asset('images/laravel12.png') }}" 
             alt="Laravel Banner" 
             class="img-fluid rounded shadow mt-4" 
             style="max-width: 400px;">
    </div>

    <!-- Visi & Misi -->
    <div class="row text-center my-5">
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h4 class="fw-bold text-primary">Visi Kami</h4>
                    <p class="text-muted mt-3">
                        Menjadi wadah pembelajaran teknologi web berbasis framework Laravel yang interaktif, kreatif, dan inovatif.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h4 class="fw-bold text-primary">Misi Kami</h4>
                    <ul class="text-muted text-start mt-3" style="list-style-type: square;">
                        <li>Mengajarkan konsep dasar hingga lanjutan Laravel dengan praktik langsung.</li>
                        <li>Mendorong mahasiswa untuk berani berinovasi dan berkolaborasi.</li>
                        <li>Membangun proyek nyata yang bermanfaat dan berkualitas.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Tim Pengembang -->
    <h2 class="fw-bold mb-4 text-primary">Sejarah & Perjalanan Kami</h2>
<p class="text-muted">
    Website ini bermula dari sebuah proyek kecil di kelas pemrograman web pada tahun 2025.
    Dengan semangat belajar dan kolaborasi, kami mengembangkan platform ini menjadi
    tempat belajar Laravel yang menarik dan interaktif.
</p>

<ul class="timeline list-unstyled text-start">
    <li><strong>2025:</strong> Awal pembuatan proyek praktikum Laravel.</li>
    <li><strong>2025:</strong> Menjadi platform pembelajaran online internal kampus.</li>
    <li><strong>2025:</strong> Meningkat menjadi komunitas pembelajar Laravel nasional.</li>
</ul>


    <!-- Ajakan -->
    <div class="text-center mt-5 p-4 bg-light rounded shadow-sm">
        <h4 class="fw-bold">Ingin Tahu Lebih Banyak?</h4>
        <p class="text-muted">
            Jelajahi halaman lainnya dan pelajari lebih dalam bagaimana Laravel dapat membantu membangun aplikasi web dengan cepat dan efisien.
        </p>
        <a href="{{ route('contact') }}" class="btn btn-primary btn-lg mt-2">
            <i class="bi bi-envelope"></i> Hubungi Kami
        </a>
    </div>
</div>

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
@endsection
