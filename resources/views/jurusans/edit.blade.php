@extends('layouts.app')

@section('title', 'Edit Jurusan')

@section('content')
    <h1>Edit Jurusan</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('jurusans.update', $jurusan->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="nama_jurusan" class="form-label">Nama Jurusan</label>
            <input type="text" class="form-control" id="nama_jurusan" name="nama_jurusan" value="{{ old('nama_jurusan', $jurusan->nama_jurusan) }}">
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('jurusans.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
@endsection
