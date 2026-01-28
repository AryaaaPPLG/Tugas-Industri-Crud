@extends('layouts.app')

@section('title', 'Tambah Siswa')

@section('content')
    <h1>Tambah Siswa</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('students.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Nama</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}">
        </div>
        <div class="mb-3">
            <label for="nisn" class="form-label">NISN</label>
            <input type="text" class="form-control" id="nisn" name="nisn" value="{{ old('nisn') }}">
        </div>
        <div class="mb-3">
            <label for="umur" class="form-label">Umur</label>
            <input type="number" class="form-control" id="umur" name="umur" value="{{ old('umur') }}">
        </div>
        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea class="form-control" id="alamat" name="alamat" rows="3">{{ old('alamat') }}</textarea>
        </div>
       <div class="mb-3">
                <label for="jurusan_id" class="form-label">Pilih Jurusan</label>
                <select class="form-select" id="jurusan_id" name="jurusan_id" required>
                    <option value="" selected disabled>-- Pilih Jurusan --</option>
                    
                    {{-- Loop data jurusan yang dikirim dari controller --}}
                    @foreach($jurusan as $j)
                        <option value="{{ $j->id }}">
                            {{ $j->nama_jurusan }}
                        </option>
                    @endforeach
                    
                </select>
            </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
@endsection
