@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<h3 class="mb-3">Edit Produk</h3>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('produk.update', $produk) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" value="{{ old('nama', $produk->nama) }}"
                       class="form-control @error('nama') is-invalid @enderror">
                @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Harga</label>
                <input type="number" name="harga" value="{{ old('harga', $produk->harga) }}"
                       class="form-control @error('harga') is-invalid @enderror">
                @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" value="{{ old('stok', $produk->stok) }}"
                       class="form-control @error('stok') is-invalid @enderror">
                @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('produk.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection