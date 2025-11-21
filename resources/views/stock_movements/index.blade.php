@extends('layouts.app')

@section('title','Pergerakan Stok')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Pergerakan Stok</h1>
    <a href="{{ route('stock_movements.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded">Tambah Stok</a>
</div>

<div class="bg-white rounded shadow overflow-hidden">
    <table class="min-w-full divide-y">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-2">Tanggal</th>
                <th class="px-4 py-2">Produk</th>
                <th class="px-4 py-2">Jenis</th>
                <th class="px-4 py-2">Qty</th>
                <th class="px-4 py-2">Pengguna</th>
                <th class="px-4 py-2">Catatan</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @foreach($movements as $m)
            <tr>
                <td class="px-4 py-2">{{ $m->created_at->format('Y-m-d H:i') }}</td>
                <td class="px-4 py-2">{{ $m->product->name ?? '-' }}</td>
                <td class="px-4 py-2">{{ strtoupper($m->type) }}</td>
                <td class="px-4 py-2">{{ $m->quantity }}</td>
                <td class="px-4 py-2">{{ $m->user_id }}</td>
                <td class="px-4 py-2">{{ $m->note }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{ $movements->links() }}

@endsection
