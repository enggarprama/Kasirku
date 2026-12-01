<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\PenjualanItem;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $r)
    {
        $dari   = $r->input('dari', today()->subDays(6)->toDateString());
        $sampai = $r->input('sampai', today()->toDateString());

        $q = Penjualan::whereDate('created_at', '>=', $dari)
                      ->whereDate('created_at', '<=', $sampai);

        // Data grafik 1: omzet per hari
        $perHari = (clone $q)
            ->selectRaw('DATE(created_at) as tgl, SUM(total) as omzet')
            ->groupBy('tgl')
            ->orderBy('tgl')
            ->get();

        // Data grafik 2: 5 produk terlaris
        $terlaris = PenjualanItem::query()
            ->join('penjualans', 'penjualans.id', '=', 'penjualan_items.penjualan_id')
            ->whereDate('penjualans.created_at', '>=', $dari)
            ->whereDate('penjualans.created_at', '<=', $sampai)
            ->selectRaw('penjualan_items.nama as nama, SUM(penjualan_items.qty) as qty')
            ->groupBy('penjualan_items.nama')
            ->orderByDesc('qty')
            ->limit(5)
            ->get();

        return view('laporan.index', [
            'dari'       => $dari,
            'sampai'     => $sampai,
            'jumlah'     => (clone $q)->count(),
            'omzet'      => (clone $q)->sum('total'),
            'perHari'    => $perHari,
            'terlaris'   => $terlaris,
            'penjualans' => $q->withCount('items')->latest()->paginate(10)->withQueryString(),
        ]);
    }

    // Struk / detail nota (dipakai kasir juga setelah pembayaran)
    public function show(Penjualan $penjualan)
    {
        return view('laporan.show', ['p' => $penjualan->load('items')]);
    }
}
