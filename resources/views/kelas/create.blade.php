@extends('layouts.app')

@section('title', 'Tambah Kelas')

@section('content')
    <div class="container">
        <h1 class="my-4">Tambah Kelas</h1>

        <form action="{{ route('kelas.store') }}" method="POST">
            @csrf
            
            {{-- TAMBAHAN: Pilihan Jurusan --}}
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
            {{-- END TAMBAHAN --}}

            <div class="mb-3">
                <label for="nama_kelas" class="form-label">Nama Kelas</label>
                <input type="text" class="form-control" id="nama_kelas" name="nama_kelas" required>
            </div>
            <div class="mb-3">
                <label for="jumlah_siswa" class="form-label">Jumlah Siswa</label>
                <input type="number" class="form-control" id="jumlah_siswa" name="jumlah_siswa" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('kelas.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection