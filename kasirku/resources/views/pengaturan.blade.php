@extends('layout')

@section('content')
<h1 class="text-lg font-bold">Pengaturan Data (khusus admin)</h1>

<div class="grid grid-cols-2 gap-3">
  <div class="bg-white rounded-xl shadow-sm border p-4">
    <div class="text-xs text-slate-500">Jumlah Transaksi</div>
    <div class="text-xl font-bold">{{ $jumlahTransaksi }}</div>
  </div>
  <div class="bg-white rounded-xl shadow-sm border p-4">
    <div class="text-xs text-slate-500">Jumlah Produk</div>
    <div class="text-xl font-bold">{{ $jumlahProduk }}</div>
  </div>
</div>

<div class="grid md:grid-cols-3 gap-4">

  <form method="POST" action="{{ route('pengaturan.hapus') }}"
        onsubmit="return confirm('Hapus SEMUA transaksi? Laporan dan grafik akan kosong.')"
        class="bg-white rounded-xl shadow-sm border p-4 space-y-3">
    @csrf
    <h2 class="font-semibold">🧹 Kosongkan Transaksi</h2>
    <p class="text-sm text-slate-500">Menghapus semua transaksi,Grafik akan kosong.</p>
    <button class="w-full py-2 rounded-lg text-sm font-semibold bg-orange-500 text-white">Kosongkan</button>
  </form>

  <form method="POST" action="{{ route('pengaturan.contoh') }}"
        onsubmit="return confirm('Ganti semua transaksi dengan data contoh 7 hari terakhir?')"
        class="bg-white rounded-xl shadow-sm border p-4 space-y-3">
    @csrf
    <h2 class="font-semibold">📊 Isi Data Contoh</h2>
    <p class="text-sm text-slate-500">Mengisi transaksi dengan data contoh 7 hari terakhir.</p>
    <button class="w-full py-2 rounded-lg text-sm font-semibold bg-indigo-600 text-white">Isi Data Contoh</button>
  </form>

  <form method="POST" action="{{ route('pengaturan.reset') }}"
        onsubmit="return confirm('Reset produk ke data awal dan hapus semua transaksi?')"
        class="bg-white rounded-xl shadow-sm border p-4 space-y-3">
    @csrf
    <h2 class="font-semibold">♻️ Reset Produk</h2>
    <p class="text-sm text-slate-500">Mengembalikan data awal dan mengosongkan semua transaksi.</p>
    <button class="w-full py-2 rounded-lg text-sm font-semibold bg-red-600 text-white">Reset Produk</button>
  </form>

</div>

@endsection
