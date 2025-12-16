@extends('layouts.main')

@section('title', 'Edit Produk')

@section('content')
<h3>Edit Produk</h3>

<form method="POST" action="{{ route('produk.update', $produk->id) }}">
    @csrf
    @method('PUT')

    @if(auth()->user()->role === 'admin')
    <div class="mb-3">
        <label>Nama Produk</label>
        <input type="text" name="nama_produk" value="{{ $produk->nama_produk }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Jenis Produk</label>
        <select name="jenis_produk_id" class="form-control">
            @foreach($jenis as $j)
            <option value="{{ $j->id }}" {{ $produk->jenis_produk_id == $j->id ? 'selected' : '' }}>
                {{ $j->nama_jenis }}
            </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="deskripsi" class="form-control">{{ $produk->deskripsi }}</textarea>
    </div>
    @endif

    <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="harga" value="{{ $produk->harga }}" class="form-control">
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="{{ route('produk.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection