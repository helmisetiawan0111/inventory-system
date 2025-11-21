@extends('layouts.app')

@section('title','Edit Produk')

@section('content')
<div class="max-w-2xl bg-white p-6 rounded shadow">
    <h2 class="text-xl font-semibold mb-4">Edit Produk</h2>
    <form method="POST" action="{{ route('products.update', $product) }}">
        @csrf @method('PUT')
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm">SKU</label>
                <input name="sku" value="{{ $product->sku }}" class="w-full border p-2 rounded" required />
            </div>
            <div>
                <label class="block text-sm">Nama</label>
                <input name="name" value="{{ $product->name }}" class="w-full border p-2 rounded" required />
            </div>
            <div class="col-span-2">
                <label class="block text-sm">Deskripsi</label>
                <textarea name="description" class="w-full border p-2 rounded">{{ $product->description }}</textarea>
            </div>
            <div>
                <label class="block text-sm">Harga</label>
                <input name="price" type="number" step="0.01" value="{{ $product->price }}" class="w-full border p-2 rounded" required />
            </div>
            <div class="flex items-end">
                <div>
                    <label class="block text-sm">Stok</label>
                    <div class="text-sm text-gray-700">{{ $product->stock }}</div>
                </div>
            </div>
        </div>
        <div class="mt-4 text-right">
            <button class="bg-indigo-600 text-white px-4 py-2 rounded">Perbarui Produk</button>
        </div>
    </form>
</div>
@endsection
