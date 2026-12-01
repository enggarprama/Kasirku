@extends('layout')

@section('content')
<form class="flex flex-wrap items-end gap-2 text-sm">
  <label>Dari <input type="date" name="dari" value="{{ $dari }}" class="border rounded-lg px-3 py-2 block"></label>
  <label>Sampai <input type="date" name="sampai" value="{{ $sampai }}" class="border rounded-lg px-3 py-2 block"></label>
  <button class="px-3 py-2 rounded-lg bg-emerald-600 text-white">Tampilkan</button>
</form>

<div class="grid grid-cols-2 gap-3">
  <div class="bg-white rounded-xl shadow-sm border p-4">
    <div class="text-xs text-slate-500">Jumlah Transaksi</div>
    <div class="text-xl font-bold">{{ $jumlah }}</div>
  </div>
  <div class="bg-white rounded-xl shadow-sm border p-4">
    <div class="text-xs text-slate-500">Omzet</div>
    <div class="text-xl font-bold">Rp {{ number_format($omzet, 0, ',', '.') }}</div>
  </div>
</div>

{{-- Grafik --}}
<div class="grid lg:grid-cols-2 gap-4">
  <div class="bg-white rounded-xl shadow-sm border p-4">
    <h2 class="font-semibold mb-2">Omzet per Hari</h2>
    <canvas id="cOmzet" height="150"></canvas>
  </div>
  <div class="bg-white rounded-xl shadow-sm border p-4">
    <h2 class="font-semibold mb-2">5 Produk Terlaris (jumlah terjual)</h2>
    <canvas id="cTop" height="150"></canvas>
  </div>
</div>

{{-- Tabel transaksi --}}
<div class="bg-white rounded-xl shadow-sm border overflow-x-auto">
  <table class="w-full text-sm">
    <thead class="bg-slate-100 text-left">
      <tr><th class="p-3">No Nota</th><th class="p-3">Waktu</th><th class="p-3">Item</th><th class="p-3">Total</th><th class="p-3"></th></tr>
    </thead>
    <tbody>
    @forelse($penjualans as $x)
      <tr class="border-t">
        <td class="p-3">{{ $x->no_nota }}</td>
        <td class="p-3">{{ $x->created_at->format('d/m/Y H:i') }}</td>
        <td class="p-3">{{ $x->items_count }} item</td>
        <td class="p-3 font-semibold">Rp {{ number_format($x->total, 0, ',', '.') }}</td>
        <td class="p-3"><a href="{{ route('nota.show', $x) }}" class="text-emerald-600">Detail</a></td>
      </tr>
    @empty
      <tr><td colspan="5" class="p-6 text-center text-slate-500">Tidak ada transaksi.</td></tr>
    @endforelse
    </tbody>
  </table>
</div>

{{ $penjualans->links() }}

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
  new Chart(document.getElementById('cOmzet'), {
    type: 'bar',
    data: {
      labels: @json($perHari->pluck('tgl')->values()),
      datasets: [{ label: 'Omzet (Rp)', data: @json($perHari->pluck('omzet')->values()), backgroundColor: '#10b981', borderRadius: 6 }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
  });

  new Chart(document.getElementById('cTop'), {
    type: 'bar',
    data: {
      labels: @json($terlaris->pluck('nama')->values()),
      datasets: [{ label: 'Terjual', data: @json($terlaris->pluck('qty')->values()), backgroundColor: '#6366f1', borderRadius: 6 }]
    },
    options: { indexAxis: 'y', plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true } } }
  });
</script>
@endsection
