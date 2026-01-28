@extends('layouts.app')

@section('title', 'Detail Jurusan')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h1>Detail Jurusan: {{ $jurusan->nama_jurusan }}</h1>
        </div>
        <div class="card-body">
            <p><strong>ID:</strong> {{ $jurusan->id }}</p>
            <p><strong>Nama Jurusan:</strong> {{ $jurusan->nama_jurusan }}</p>
            <a href="{{ route('jurusans.index') }}" class="btn btn-primary">Kembali ke Daftar Jurusan</a>
        </div>
    </div>
</div>
@endsection
