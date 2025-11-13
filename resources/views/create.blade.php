@extends('layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Tambah Data Mahasiswa</h2>
    <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">← Kembali</a>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('mahasiswa.store') }}" method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm">
    @csrf
    <div class="mb-3">
        <label for="nama" class="form-label">Nama</label>
        <input type="text" id="nama" name="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
    </div>

    <div class="mb-3">
        <label for="nim" class="form-label">NIM</label>
        <input type="text" id="nim" name="nim" class="form-control" placeholder="Masukkan NIM" required>
    </div>

    <div class="mb-3">
        <label for="semester" class="form-label">Semester</label>
        <input type="number" id="semester" name="semester" class="form-control" placeholder="Masukkan semester" required>
    </div>

    <div class="mb-3">
        <label for="foto" class="form-label">Foto</label>
        <input type="file" id="foto" name="foto" class="form-control">
    </div>

    <button type="submit" class="btn btn-success">Simpan</button>
</form>
@endsection
