@extends('layout')

@section('content')
<form method="POST" class="bg-white rounded-xl shadow-sm border p-5 space-y-3 max-w-md"
      action="{{ $produk->exists ? route('produk.update', $produk) : route('produk.store') }}">
  @csrf
  @if($produk->exists) @method('PUT') @endif

  <h2 class="font-semibold">{{ $produk->exists ? 'Edit' : 'Tambah' }} Produk</h2>

  @foreach(['nama' => 'Nama', 'harga' => 'Harga', 'stok' => 'Stok'] as $f => $l)
    <label class="block text-xs">{{ $l }}
      <input name="{{ $f }}" value="{{ old($f, $produk->$f) }}" class="w-full border rounded-lg px-3 py-2 text-sm mt-1">
    </label>
  @endforeach

  <div class="flex justify-end gap-2 pt-2">
    <a href="{{ route('produk.index') }}" class="px-3 py-1.5 rounded-lg text-sm bg-slate-200">Batal</a>
    <button class="px-3 py-1.5 rounded-lg text-sm font-medium bg-emerald-600 text-white">Simpan</button>
  </div>
</form>
@endsection
