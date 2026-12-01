@extends('layout')

@section('content')
{{--tambah pb-20 lg:pb-0 supaya konten tidak tertutup bar bawah di HP --}}
<div x-data="pos()" class="grid lg:grid-cols-3 gap-4 pb-20 lg:pb-0">

  {{-- Kiri: daftar produk --}}
  <div class="lg:col-span-2 space-y-3">
    <input x-model="q" placeholder="Cari produk…" class="w-full border rounded-lg px-3 py-2 text-sm">
    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
      <template x-for="p in filtered" :key="p.id">
        <button @click="add(p)" class="bg-white rounded-xl shadow-sm border p-4 text-left hover:border-emerald-500">
          <div class="font-semibold" x-text="p.nama"></div>
          <div class="text-emerald-600 font-bold" x-text="rp(p.harga)"></div>
          <div class="text-xs text-slate-500" x-text="'Stok ' + p.stok"></div>
        </button>
      </template>
    </div>
  </div>

  {{-- Kanan: keranjang (id="keranjang" dan scroll-mt-4) --}}
  <div id="keranjang" class="bg-white rounded-xl shadow-sm border p-4 space-y-3 h-fit scroll-mt-4">
    <h2 class="font-semibold">Keranjang</h2>
    <p x-show="!cart.length" class="text-sm text-slate-500">Belum ada item.</p>

    <template x-for="i in cart" :key="i.id">
      <div class="flex items-center justify-between text-sm gap-2">
        <div class="flex-1">
          <div x-text="i.nama"></div>
          <div class="text-xs text-slate-500" x-text="rp(i.harga)"></div>
        </div>
        <button @click="qty(i, -1)" class="w-6 h-6 rounded bg-slate-200">-</button>
        <b x-text="i.qty"></b>
        <button @click="qty(i, 1)" class="w-6 h-6 rounded bg-slate-200">+</button>
        <b class="w-20 text-right" x-text="rp(i.harga * i.qty)"></b>
      </div>
    </template>

    <div class="border-t pt-3 flex justify-between text-lg font-bold">
      <span>Total</span><span x-text="rp(total)"></span>
    </div>

    <input x-model.number="bayar" type="number" placeholder="Uang diterima"
           class="w-full border rounded-lg px-3 py-2 text-sm">

    <div class="flex justify-between text-sm">
      <span>Kembalian</span>
      <b :class="bayar - total < 0 ? 'text-red-600' : 'text-emerald-600'"
         x-text="bayar ? rp(bayar - total) : '-'"></b>
    </div>

    <p x-show="error" x-text="error" class="text-sm text-red-600"></p>

    <button @click="checkout" :disabled="!cart.length || !bayar || bayar < total"
            class="w-full py-2.5 rounded-lg font-semibold bg-emerald-600 text-white disabled:opacity-40">
      Bayar
    </button>
  </div>

  {{-- BARU: bar keranjang yang menempel di bawah layar, hanya muncul di HP --}}
  <div x-show="cart.length" class="lg:hidden fixed bottom-0 inset-x-0 p-3 z-10">
    <a href="#keranjang" class="flex justify-between bg-emerald-600 text-white rounded-xl p-3 font-semibold shadow-lg">
      <span x-text="'🛒 ' + cart.reduce((s, i) => s + i.qty, 0) + ' item'"></span>
      <span x-text="rp(total) + ' · Lihat Keranjang'"></span>
    </a>
  </div>

</div>

<script>
function pos() {
  return {
    produks: @json($produks),
    cart: [], q: '', bayar: '', error: '',

    get filtered() {
      return this.produks.filter(p => p.nama.toLowerCase().includes(this.q.toLowerCase()));
    },
    get total() {
      return this.cart.reduce((s, i) => s + i.harga * i.qty, 0);
    },
    rp(n) {
      return 'Rp ' + Number(n).toLocaleString('id-ID');
    },
    add(p) {
      const i = this.cart.find(x => x.id === p.id);
      if (i) { if (i.qty < p.stok) i.qty++; }
      else this.cart.push({ id: p.id, nama: p.nama, harga: p.harga, stok: p.stok, qty: 1 });
    },
    qty(i, d) {
      i.qty = Math.min(i.stok, i.qty + d);
      if (i.qty < 1) this.cart = this.cart.filter(x => x !== i);
    },
    async checkout() {
      this.error = '';
      const res = await fetch('{{ route('kasir.checkout') }}', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
        },
        body: JSON.stringify({
          items: this.cart.map(i => ({ id: i.id, qty: i.qty })),
          bayar: this.bayar
        })
      });
      const data = await res.json();
      if (res.ok) location.href = data.redirect;
      else this.error = data.message || 'Terjadi kesalahan.';
    }
  }
}
</script>
@endsection