<?php

namespace App\Http\Controllers;

use App\Models\JenisProduk;
use Illuminate\Http\Request;

class JenisProdukController extends Controller
{
    public function index()
    {
        $data = JenisProduk::all();
        return view('jenis_produk.index', compact('data'));
    }

    public function create()
    {
        // ADMIN SAJA
        if (auth()->user()->role != 'admin') {
            abort(403);
        }

        return view('jenis_produk.create');
    }

    public function store(Request $request)
    {
        if (auth()->user()->role != 'admin') {
            abort(403);
        }

        // ✅ VALIDASI (INI YANG ANDA TANYAKAN)
        $request->validate([
            'nama_jenis' => 'required'
        ]);

        JenisProduk::create($request->all());
        return redirect('/jenis-produk');
    }

    public function edit(JenisProduk $jenisProduk)
    {
        if (auth()->user()->role != 'admin') {
            abort(403);
        }

        return view('jenis_produk.edit', compact('jenisProduk'));
    }

    public function update(Request $request, JenisProduk $jenisProduk)
    {
        if (auth()->user()->role != 'admin') {
            abort(403);
        }

        $request->validate([
            'nama_jenis' => 'required'
        ]);

        $jenisProduk->update($request->all());
        return redirect('/jenis-produk');
    }

    public function destroy(JenisProduk $jenisProduk)
    {
        if (auth()->user()->role != 'admin') {
            abort(403);
        }

        $jenisProduk->delete();
        return redirect('/jenis-produk');
    }
}