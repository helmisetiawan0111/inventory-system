@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="bg-white p-6 rounded shadow max-w-2xl">
    <h2 class="text-2xl font-semibold">{{ $product->name }}</h2>
    <div class="text-gray-600">SKU: {{ $product->sku }}</div>
    <div class="mt-4">{{ $product->description }}</div>
    <div class="mt-4 font-medium">Harga: Rp {{ number_format($product->price,2) }}</div>
    <div class="mt-2">Stok: {{ $product->stock }}</div>
    <div class="mt-4">
        <a href="{{ route('products.index') }}" class="text-indigo-600">Kembali ke daftar</a>
    </div>
</div>
@endsection
