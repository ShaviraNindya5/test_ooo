<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\JenisProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::with('jenisProduk')->get();
        return view('produk.index', compact('produk'));
    }

    public function create()
    {
        abort_if(Auth::user()->role !== 'admin', 403);
        $jenis = JenisProduk::all();
        return view('produk.create', compact('jenis'));
    }

    public function store(Request $request)
    {
        abort_if(Auth::user()->role !== 'admin', 403);

        $request->validate([
            'nama_produk' => 'required',
            'deskripsi' => 'required',
            'harga' => 'required|numeric',
            'jenis_produk_id' => 'required'
        ]);

        Produk::create([
            'nama_produk' => $request->nama_produk,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'jenis_produk_id' => $request->jenis_produk_id
        ]);

        return redirect()->route('produk.index');
    }

    public function edit(Produk $produk)
    {
        $jenis = JenisProduk::all();
        return view('produk.edit', compact('produk', 'jenis'));
    }

    public function update(Request $request, Produk $produk)
    {
        if (Auth::user()->role === 'staff') {
            // STAFF HANYA BOLEH UPDATE HARGA
            $request->validate([
                'harga' => 'required|numeric'
            ]);

            $produk->update([
                'harga' => $request->harga
            ]);
        } else {
            // ADMIN UPDATE SEMUA
            $request->validate([
                'nama_produk' => 'required',
                'deskripsi' => 'required',
                'harga' => 'required|numeric',
                'jenis_produk_id' => 'required'
            ]);

            $produk->update([
                'nama_produk' => $request->nama_produk,
                'deskripsi' => $request->deskripsi,
                'harga' => $request->harga,
                'jenis_produk_id' => $request->jenis_produk_id
            ]);
        }

        return redirect()->route('produk.index');
    }

    public function destroy(Produk $produk)
    {
        abort_if(Auth::user()->role !== 'admin', 403);
        $produk->delete();
        return redirect()->route('produk.index');
    }
}