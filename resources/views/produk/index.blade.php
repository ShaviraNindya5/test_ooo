@extends('layouts.main')

@section('title', 'Data Produk')

@section('content')
<h3>Data Produk</h3>

@if(auth()->user()->role === 'admin')
<a href="{{ route('produk.create') }}" class="btn btn-primary mb-3">
    Tambah Produk
</a>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Produk</th>
            <th>Jenis Produk</th>
            <th>Harga</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($produk as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->nama_produk }}</td>
            <td>{{ $item->jenisProduk->nama_jenis }}</td>
            <td>Rp {{ number_format($item->harga) }}</td>
            <td>{{ $item->deskripsi }}</td>
            <td>
                <a href="{{ route('produk.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>

                @if(auth()->user()->role === 'admin')
                <form action="{{ route('produk.destroy', $item->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">
                        Hapus
                    </button>
                </form>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection