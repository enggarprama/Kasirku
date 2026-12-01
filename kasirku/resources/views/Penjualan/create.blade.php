@extends('layouts.app')

@section('title', 'Kasir')

@section('content')
<h3 class="mb-3">Transaksi Baru</h3>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('penjualan.store') }}" method="POST">
    @csrf

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <table class="table align-middle" id="tabel-item">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th style="width:120px">Qty</th>
                        <th class="text-end" style="width:160px">Subtotal</th>
                        <th style="width:60px"></th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
            <button type="button" class="btn btn-outline-primary btn-sm" id="tambah-baris">+ Tambah Produk</button>
        </div>
    </div>

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between fs-5">
                <span>Total</span>
                <strong id="total">Rp 0</strong>
            </div>
            <div class="mb-3 mt-3">
                <label class="form-label">Uang Bayar</label>
                <input type="number" name="bayar" id="bayar" min="0" value="{{ old('bayar') }}"
                       class="form-control @error('bayar') is-invalid @enderror">
            </div>
            <div class="d-flex justify-content-between fs-5">
                <span>Kembali</span>
                <strong id="kembali">Rp 0</strong>
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-success">Simpan Transaksi</button>
    <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Batal</a>
</form>

<script>
    const produks = {!! json_encode($produks->values()) !!};
    const tbody = document.querySelector('#tabel-item tbody');
    let idx = 0;

    const rupiah = n => 'Rp ' + Number(n).toLocaleString('id-ID');

    function tambahBaris() {
        const opsi = produks.map(p =>
            `<option value="${p.id}">${p.nama} - ${rupiah(p.harga)} (stok ${p.stok})</option>`
        ).join('');

        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>
                <select name="items[${idx}][produk_id]" class="form-select produk">
                    <option value="">-- pilih produk --</option>${opsi}
                </select>
            </td>
            <td><input type="number" name="items[${idx}][qty]" class="form-control qty" min="1" value="1"></td>
            <td class="text-end subtotal">Rp 0</td>
            <td><button type="button" class="btn btn-sm btn-danger hapus">&times;</button></td>
        `;
        tbody.appendChild(tr);
        idx++;
    }

    function hitung() {
        let total = 0;
        tbody.querySelectorAll('tr').forEach(tr => {
            const p = produks.find(x => x.id == tr.querySelector('.produk').value);
            const qty = parseInt(tr.querySelector('.qty').value) || 0;
            const sub = p ? p.harga * qty : 0;
            tr.querySelector('.subtotal').textContent = rupiah(sub);
            total += sub;
        });
        const bayar = parseInt(document.getElementById('bayar').value) || 0;
        document.getElementById('total').textContent = rupiah(total);
        document.getElementById('kembali').textContent = rupiah(Math.max(bayar - total, 0));
    }

    document.getElementById('tambah-baris').addEventListener('click', tambahBaris);
    document.getElementById('bayar').addEventListener('input', hitung);
    tbody.addEventListener('input', hitung);
    tbody.addEventListener('click', e => {
        if (e.target.classList.contains('hapus')) {
            e.target.closest('tr').remove();
            hitung();
        }
    });

    tambahBaris();
</script>
@endsection