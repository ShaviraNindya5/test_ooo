<?php

namespace App\Http\Controllers;

use App\Models\JenisProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JenisProdukController extends Controller
{
    public function index()
    {
        $data = JenisProduk::all();
        return view('jenis_produk.index', compact('data'));
    }

    public function create()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }
        return view('jenis_produk.create');
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'nama_jenis' => 'required'
        ]);

        JenisProduk::create([
            'nama_jenis' => $request->nama_jenis
        ]);

        return redirect()->route('jenis-produk.index');
    }

    public function edit(JenisProduk $jenisProduk)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        return view('jenis_produk.edit', compact('jenisProduk'));
    }

    public function update(Request $request, JenisProduk $jenisProduk)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $jenisProduk->update([
            'nama_jenis' => $request->nama_jenis
        ]);

        return redirect()->route('jenis-produk.index');
    }

    public function destroy(JenisProduk $jenisProduk)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $jenisProduk->delete();
        return redirect()->route('jenis-produk.index');
    }
}