@extends('layouts.master')

@section('content')
<h2>Edit Mahasiswa</h2>

<form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" value="{{ $mahasiswa->nama }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>NIM</label>
        <input type="text" name="nim" value="{{ $mahasiswa->nim }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Fakultas</label>
        <input type="text" name="fakultas" value="{{ $mahasiswa->fakultas }}" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary">Perbarui</button>
    <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
