@extends('layouts.main')

@section('title', 'Tambah Produk')

@section('content')
<h3>Tambah Produk</h3>

<form method="POST" action="{{ route('produk.store') }}">
    @csrf

    <div class="mb-3">
        <label>Nama Produk</label>
        <input type="text" name="nama_produk" class="form-control">
    </div>

    <div class="mb-3">
        <label>Jenis Produk</label>
        <select name="jenis_produk_id" class="form-control">
            <option value="">-- Pilih Jenis Produk --</option>
            @foreach($jenis as $j)
            <option value="{{ $j->id }}">{{ $j->nama_jenis }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="harga" class="form-control">
    </div>

    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="deskripsi" class="form-control"></textarea>
    </div>

    <button class="btn btn-success">Simpan</button>
    <a href="{{ route('produk.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection