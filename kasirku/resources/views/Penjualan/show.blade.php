@extends('layouts.app')

@section('title', 'Nota ' . $penjualan->no_nota)

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h4>Nota {{ $penjualan->no_nota }}</h4>
        <p class="text-muted">{{ $penjualan->created_at->format('d/m/Y H:i') }}</p>

        <table class="table">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($penjualan->items as $item)
                    <tr>
                        <td>{{ $item->nama }}</td>
                        <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td>{{ $item->qty }}</td>
                        <td class="text-end">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" class="text-end">Total</th>
                    <th class="text-end">Rp {{ number_format($penjualan->total, 0, ',', '.') }}</th>
                </tr>
                <tr>
                    <td colspan="3" class="text-end">Bayar</td>
                    <td class="text-end">Rp {{ number_format($penjualan->bayar, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td colspan="3" class="text-end">Kembali</td>
                    <td class="text-end">Rp {{ number_format($penjualan->kembali, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>

        <a href="{{ route('penjualan.create') }}" class="btn btn-success">Transaksi Baru</a>
        <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Riwayat</a>
        <button onclick="window.print()" class="btn btn-outline-dark">Cetak</button>
    </div>
</div>
@endsection