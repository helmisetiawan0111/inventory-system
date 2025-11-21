@extends('layouts.app')

@section('title','Produk')

@section('content')
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4 text-primary fw-bold">📦 Produk</h1>

        {{-- Tombol hanya muncul kalau role = admin --}}
        @if(Auth::check() && Auth::user()->role === 'admin')
            <a href="{{ route('products.create') }}" class="btn btn-primary">+ Produk Baru</a>
        @endif
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>SKU</th>
                            <th>Nama</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $p)
                        <tr>
                            <td>{{ $p->sku }}</td>
                            <td>{{ $p->name }}</td>
                            <td>Rp {{ number_format($p->price, 2) }}</td>
                            <td>{{ $p->stock }}</td>
                            <td class="text-center">
                                {{-- Aksi edit/delete hanya untuk admin --}}
                                @if(Auth::check() && Auth::user()->role === 'admin')
                                    <a href="{{ route('products.edit', $p) }}" class="btn btn-sm btn-outline-primary me-1">Edit</a>
                                    <form method="POST" action="{{ route('products.destroy', $p) }}" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                @else
                                    <span class="text-muted">Hanya Lihat</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Tidak ada produk ditemukan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-3">
        {{ $products->links() }}
    </div>
</div>
@endsection