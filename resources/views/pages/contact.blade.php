@extends('layouts.master')

@section('title', 'Contact')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold mb-3">Hubungi Kami</h1>
        <p class="lead">Kami senang mendengar dari Anda! Silakan hubungi kami melalui kontak atau kirim pesan langsung melalui formulir di bawah ini.</p>
    </div>

    <!-- Informasi Kontak -->
    <div class="row justify-content-center text-center mb-5">
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <i class="bi bi-envelope-fill text-primary fs-1 mb-3"></i>
                    <h5 class="card-title fw-bold">Email</h5>
                    <p class="card-text text-muted">Afdillahzaki@gmail.com</p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <i class="bi bi-telephone-fill text-success fs-1 mb-3"></i>
                    <h5 class="card-title fw-bold">Telepon</h5>
                    <p class="card-text text-muted">+62 821 3730 0203</p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <i class="bi bi-geo-alt-fill text-danger fs-1 mb-3"></i>
                    <h5 class="card-title fw-bold">Alamat</h5>
                    <p class="card-text text-muted">Jl. Pudak Payung Situk No 26, Semarang, Indonesia</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Formulir Kontak -->
    <div class="card shadow border-0 p-4">
        <h4 class="mb-4 text-center">Kirim Pesan Langsung</h4>
        <form>
            <div class="mb-3">
                <label for="nama" class="form-label">Nama Lengkap</label>
                <input type="text" id="nama" class="form-control" placeholder="Masukkan nama Anda">
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Alamat Email</label>
                <input type="email" id="email" class="form-control" placeholder="Masukkan email Anda">
            </div>

            <div class="mb-3">
                <label for="pesan" class="form-label">Pesan</label>
                <textarea id="pesan" rows="4" class="form-control" placeholder="Tulis pesan Anda di sini..."></textarea>
            </div>

            <div class="text-center mt-4">
                <button type="submit" class="btn btn-primary px-5">Kirim Pesan</button>
            </div>
        </form>
    </div>

    <!-- Gambar Ilustrasi -->
    <div class="text-center mt-5">
         <img src="{{ asset('images/foto.jpg') }}"
             alt="Contact Us"
             class="img-fluid rounded shadow"
             style="max-width: 200px;">
    </div>
</div>
@endsection
