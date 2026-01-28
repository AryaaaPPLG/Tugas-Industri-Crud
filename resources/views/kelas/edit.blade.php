@extends('layouts.app')

@section('title', 'Edit Kelas')

@section('content')
    <div class="container">
        <h1 class="my-4">Edit Kelas</h1>

        <form action="{{ route('kelas.update', $kela->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nama_kelas" class="form-label">Nama Kelas</label>
                <input type="text" class="form-control" id="nama_kelas" name="nama_kelas" value="{{ $kela->nama_kelas }}" required>
            </div>
            <div class="mb-3">
                <label for="jumlah_siswa" class="form-label">Jumlah Siswa</label>
                <input type="number" class="form-control" id="jumlah_siswa" name="jumlah_siswa" value="{{ $kela->jumlah_siswa }}" required>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('kelas.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection