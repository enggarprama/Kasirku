@extends('layouts.app')

@section('title', 'Riwayat Penjualan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Riwayat Penjualan</h3>
    <a href="{{ route('penjualan.create') }}" class="btn btn-success">+ Transaksi Baru</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No Nota</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($penjualans as $j)
                    <tr>
                        <td>{{ $j->no_nota }}</td>
                        <td>{{ $j->created_at->format('d/m/Y H:i') }}</td>
                        <td>Rp {{ number_format($j->total, 0, ',', '.') }}</td>
                        <td class="text-end">
                            <a href="{{ route('penjualan.show', $j) }}" class="btn btn-sm btn-info">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">Belum ada transaksi</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection