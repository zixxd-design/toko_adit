@extends('layouts.app')

@section('title', 'Edit Produk - Aplikasi Toko')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border bg-white">
            <div class="card-body p-4">
                <h1 class="h4 mb-4 fw-semibold">Edit Produk</h1>

                <form action="{{ route('products.update', $product->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="kode_produk" class="form-label">Kode Produk</label>
                        <input type="text" class="form-control" id="kode_produk" name="kode_produk" value="{{ $product->kode_produk }}">
                    </div>

                    <div class="mb-3">
                        <label for="nama_produk" class="form-label">Nama Produk</label>
                        <input type="text" class="form-control" id="nama_produk" name="nama_produk" value="{{ $product->nama_produk }}">
                    </div>

                    <div class="mb-3">
                        <label for="kategori" class="form-label">Kategori</label>
                        <select class="form-select" id="kategori" name="kategori">
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Makanan" @selected($product->kategori === 'Makanan')>Makanan</option>
                            <option value="Minuman" @selected($product->kategori === 'Minuman')>Minuman</option>
                            <option value="Alat Tulis" @selected($product->kategori === 'Alat Tulis')>Alat Tulis</option>
                            <option value="Elektronik" @selected($product->kategori === 'Elektronik')>Elektronik</option>
                            <option value="Lainnya" @selected($product->kategori === 'Lainnya')>Lainnya</option>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="harga" class="form-label">Harga (Rp)</label>
                            <input type="number" class="form-control" id="harga" name="harga" value="{{ $product->harga }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="stok" class="form-label">Stok</label>
                            <input type="number" class="form-control" id="stok" name="stok" value="{{ $product->stok }}">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4">{{ $product->deskripsi }}</textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-brand">Update</button>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection
