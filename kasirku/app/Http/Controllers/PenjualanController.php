<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PenjualanController extends Controller
{
    public function index()
    {
        $penjualans = Penjualan::latest()->get();

        return view('penjualan.index', compact('penjualans'));
    }

    public function create()
    {
        $produks = Produk::where('stok', '>', 0)->orderBy('nama')->get();

        return view('penjualan.create', compact('produks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'items'             => 'required|array|min:1',
            'items.*.produk_id' => 'required|exists:produks,id',
            'items.*.qty'       => 'required|integer|min:1',
            'bayar'             => 'required|integer|min:0',
        ], [
            'items.required' => 'Tambahkan minimal 1 produk.',
        ]);

        // Gabungkan produk yang dipilih dobel
        $qtyPerProduk = [];
        foreach ($request->items as $item) {
            $id = $item['produk_id'];
            $qtyPerProduk[$id] = ($qtyPerProduk[$id] ?? 0) + (int) $item['qty'];
        }

        $penjualan = DB::transaction(function () use ($qtyPerProduk, $request) {
            $total = 0;
            $rows = [];

            foreach ($qtyPerProduk as $produkId => $qty) {
                $produk = Produk::lockForUpdate()->findOrFail($produkId);

                if ($produk->stok < $qty) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$produk->nama} tidak cukup (sisa {$produk->stok}).",
                    ]);
                }

                $subtotal = $produk->harga * $qty;
                $total += $subtotal;

                $rows[] = [
                    'produk_id' => $produk->id,
                    'nama'      => $produk->nama,
                    'harga'     => $produk->harga,
                    'qty'       => $qty,
                    'subtotal'  => $subtotal,
                ];

                $produk->decrement('stok', $qty);
            }

            if ($request->bayar < $total) {
                throw ValidationException::withMessages([
                    'bayar' => 'Uang bayar kurang dari total (Rp ' . number_format($total, 0, ',', '.') . ').',
                ]);
            }

            $penjualan = Penjualan::create([
                'no_nota' => 'INV-' . now()->format('YmdHis') . rand(10, 99),
                'total'   => $total,
                'bayar'   => $request->bayar,
                'kembali' => $request->bayar - $total,
            ]);

            $penjualan->items()->createMany($rows);

            return $penjualan;
        });

        return redirect()->route('penjualan.show', $penjualan)
            ->with('success', 'Transaksi berhasil disimpan');
    }

    public function show(Penjualan $penjualan)
    {
        $penjualan->load('items');

        return view('penjualan.show', compact('penjualan'));
    }
}