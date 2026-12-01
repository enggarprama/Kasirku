<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KasirController extends Controller
{
    public function index()
    {
        return view('kasir', [
            'produks' => Produk::where('stok', '>', 0)->orderBy('nama')->get(),
        ]);
    }

    public function checkout(Request $r)
    {
        $data = $r->validate([
            'items'       => 'required|array|min:1',
            'items.*.id'  => 'required|exists:produks,id',
            'items.*.qty' => 'required|integer|min:1',
            'bayar'       => 'required|integer|min:0',
        ]);

        try {
            // Transaction: kalau satu langkah gagal, semua dibatalkan (stok tidak jadi berkurang)
            $nota = DB::transaction(function () use ($data) {
                $total = 0;
                $rows = [];

                foreach ($data['items'] as $it) {
                    // lockForUpdate: kunci baris supaya tidak bentrok kalau ada 2 kasir bersamaan
                    $p = Produk::lockForUpdate()->findOrFail($it['id']);

                    if ($it['qty'] > $p->stok) {
                        throw new \RuntimeException("Stok {$p->nama} tidak cukup (sisa {$p->stok}).");
                    }

                    $p->decrement('stok', $it['qty']);
                    $sub = $p->harga * $it['qty'];
                    $total += $sub;

                    $rows[] = [
                        'produk_id' => $p->id,
                        'nama'      => $p->nama,
                        'harga'     => $p->harga,
                        'qty'       => $it['qty'],
                        'subtotal'  => $sub,
                    ];
                }

                if ($data['bayar'] < $total) {
                    throw new \RuntimeException('Uang yang dibayarkan kurang.');
                }

                $urut = Penjualan::whereDate('created_at', today())->count() + 1;

                $nota = Penjualan::create([
                    'no_nota' => 'INV-' . now()->format('ymd') . '-' . str_pad($urut, 4, '0', STR_PAD_LEFT),
                    'total'   => $total,
                    'bayar'   => $data['bayar'],
                    'kembali' => $data['bayar'] - $total,
                ]);

                $nota->items()->createMany($rows);

                return $nota;
            });
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['redirect' => route('nota.show', $nota)]);
    }
}
