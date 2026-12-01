@extends('layout')

@section('content')
<div class="flex justify-end">
  <a href="{{ route('produk.create') }}" class="px-3 py-2 rounded-lg text-sm font-medium bg-emerald-600 text-white">+ Tambah Produk</a>
</div>

<div class="bg-white rounded-xl shadow-sm border overflow-x-auto">
  <table class="w-full text-sm">
    <thead class="bg-slate-100 text-left">
      <tr><th class="p-3">Nama</th><th class="p-3">Harga</th><th class="p-3">Stok</th><th class="p-3">Aksi</th></tr>
    </thead>
    <tbody>
    @foreach($produks as $p)
      <tr class="border-t">
        <td class="p-3">{{ $p->nama }}</td>
        <td class="p-3">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
        <td class="p-3">{{ $p->stok }}</td>
        <td class="p-3 whitespace-nowrap">
          <a href="{{ route('produk.edit', $p) }}" class="text-emerald-600 mr-3">Edit</a>
          <form action="{{ route('produk.destroy', $p) }}" method="POST" class="inline"
                onsubmit="return confirm('Hapus produk ini?')">
            @csrf @method('DELETE')
            <button class="text-red-600">Hapus</button>
          </form>
        </td>
      </tr>
    @endforeach
    </tbody>
  </table>
</div>

{{ $produks->links() }}
@endsection
