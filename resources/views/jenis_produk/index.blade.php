@extends('layouts.main')

@section('title', 'Jenis Produk')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Data Jenis Produk</h5>
            @if(auth()->user()->role === 'admin')
            <a href="{{ route('jenis-produk.create') }}" class="btn btn-light btn-sm">
                Tambah Jenis Produk
            </a>
            @endif
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Jenis</th>
                        @if(auth()->user()->role === 'admin')
                        <th>Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nama_jenis }}</td>
                        @if(auth()->user()->role === 'admin')
                        <td>
                            <a href="{{ route('jenis-produk.edit', $item->id) }}"
                                class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('jenis-produk.destroy', $item->id) }}" method="POST"
                                style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection