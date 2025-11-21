@extends('layouts.app')

@section('title','Tambah Pergerakan Stok')

@section('content')
<div class="max-w-xl bg-white p-6 rounded shadow">
    <h2 class="text-xl font-semibold mb-4">Tambah Stok Masuk / Keluar</h2>
    <form method="POST" action="{{ route('stock_movements.store') }}">
        @csrf
        <div class="mb-3">
            <label class="block text-sm">Produk</label>
            <select name="product_id" class="w-full border p-2 rounded">
                @foreach($products as $p)
                    <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->sku }})</option>
                @endforeach
            </select>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm">Jenis</label>
                <select name="type" class="w-full border p-2 rounded">
                    <option value="in">Masuk</option>
                    <option value="out">Keluar</option>
                </select>
            </div>
            <div>
                <label class="block text-sm">Kuantitas</label>
                <input type="number" name="quantity" class="w-full border p-2 rounded" required />
            </div>
        </div>
        <div class="mb-3 mt-3">
            <label class="block text-sm">Catatan</label>
            <input name="note" class="w-full border p-2 rounded" />
        </div>
        <div class="text-right">
            <button class="bg-indigo-600 text-white px-4 py-2 rounded">Simpan</button>
        </div>
    </form>
</div>
@endsection
