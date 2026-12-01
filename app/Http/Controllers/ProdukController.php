<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    private function rules(): array
    {
        return [
            'nama'  => 'required|max:100',
            'harga' => 'required|integer|min:0',
            'stok'  => 'required|integer|min:0',
        ];
    }

    public function index()
    {
        return view('produk.index', ['produks' => Produk::orderBy('nama')->paginate(10)]);
    }

    public function create()
    {
        return view('produk.form', ['produk' => new Produk(['stok' => 0])]);
    }

    public function store(Request $r)
    {
        Produk::create($r->validate($this->rules()));
        return redirect()->route('produk.index')->with('ok', 'Produk ditambahkan.');
    }

    public function edit(Produk $produk)
    {
        return view('produk.form', compact('produk'));
    }

    public function update(Request $r, Produk $produk)
    {
        $produk->update($r->validate($this->rules()));
        return redirect()->route('produk.index')->with('ok', 'Produk diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        try {
            $produk->delete();
        } catch (\Throwable $e) {
            return back()->withErrors('Produk sudah pernah terjual, tidak bisa dihapus.');
        }
        return redirect()->route('produk.index')->with('ok', 'Produk dihapus.');
    }
}
