@extends('layouts.main')

@section('title', 'Edit Jenis Produk')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-white">
            <h5 class="mb-0">Edit Jenis Produk</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('jenis-produk.update', $jenisProduk->id) }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="nama_jenis" class="form-label">Nama Jenis</label>
                    <input type="text" name="nama_jenis" id="nama_jenis" value="{{ $jenisProduk->nama_jenis }}"
                        class="form-control">
                    @error('nama_jenis')
                    <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('jenis-produk.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection