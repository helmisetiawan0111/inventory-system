@extends('layouts.app')

@section('title','Buat Produk')

@section('content')
<div class="container my-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <h2 class="h4 mb-4 text-primary">➕ Produk Baru</h2>

            <form method="POST" action="{{ route('products.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">SKU</label>
                        <input name="sku" class="form-control" required />
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nama</label>
                        <input name="name" class="form-control" required />
                    </div>
                    <div class="col-12">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" class="form-control"></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Harga</label>
                        <input name="price" type="number" step="0.01" class="form-control" required />
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Stok Awal</label>
                        <input name="stock" type="number" class="form-control" />
                    </div>
                </div>
                <div class="mt-4 text-end">
                    <button class="btn btn-primary">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection