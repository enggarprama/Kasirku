@extends('layout')

@section('content')
<div class="bg-white rounded-xl shadow-sm border p-5 max-w-xs mx-auto font-mono text-sm">
  <div class="text-center font-bold">KASIRKU</div>
  <div class="text-center text-xs mb-2">{{ $p->no_nota }} · {{ $p->created_at->format('d/m/Y H:i') }}</div>
  <hr class="border-dashed my-2">

  @foreach($p->items as $i)
    <div class="flex justify-between">
      <span>{{ $i->nama }} x{{ $i->qty }}</span>
      <span>{{ number_format($i->subtotal, 0, ',', '.') }}</span>
    </div>
  @endforeach

  <hr class="border-dashed my-2">
  <div class="flex justify-between font-bold"><span>TOTAL</span><span>{{ number_format($p->total, 0, ',', '.') }}</span></div>
  <div class="flex justify-between"><span>BAYAR</span><span>{{ number_format($p->bayar, 0, ',', '.') }}</span></div>
  <div class="flex justify-between"><span>KEMBALI</span><span>{{ number_format($p->kembali, 0, ',', '.') }}</span></div>
  <div class="text-center text-xs mt-3">Terima kasih!</div>
</div>

<div class="flex justify-center gap-2 print:hidden">
  <button onclick="window.print()" class="px-4 py-2 rounded-lg text-sm bg-slate-200">🖨️ Cetak</button>
  <a href="{{ route('kasir') }}" class="px-4 py-2 rounded-lg text-sm bg-emerald-600 text-white">Transaksi Baru</a>
</div>
@endsection
