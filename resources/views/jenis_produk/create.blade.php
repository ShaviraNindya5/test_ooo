@extends('layouts.main')

@section('title', 'Tambah Jenis Produk')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Tambah Jenis Produk</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('jenis-produk.store') }}">
                @csrf
                <div class="mb-3">
                    <label for="nama_jenis" class="form-label">Nama Jenis</label>
                    <input type="text" name="nama_jenis" id="nama_jenis" class="form-control"
                        placeholder="Masukkan nama jenis produk">
                    @error('nama_jenis')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn btn-success">Simpan</button>
                <a href="{{ route('jenis-produk.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection