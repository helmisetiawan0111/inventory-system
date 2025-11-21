@extends('layouts.app')

@section('title','Laporan')

@section('content')
<div class="container my-5">
    <div class="card shadow">
        <div class="card-body">
            <h2 class="h4 mb-4 text-primary">📦 Laporan Pergerakan Stok</h2>

            <form method="GET" class="row g-3 mb-4">
                <div class="col-md-3">
                    <label class="form-label">Produk</label>
                    <select name="product_id" class="form-select">
                        <option value="">Semua</option>
                        @foreach($products as $p)
                            <option value="{{ $p->id }}" @if(request('product_id')==$p->id) selected @endif>{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Dari</label>
                    <input type="date" name="from" value="{{ request('from') }}" class="form-control" />
                </div>
                <div class="col-md-3">
                    <label class="form-label">Sampai</label>
                    <input type="date" name="to" value="{{ request('to') }}" class="form-control" />
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button class="btn btn-primary w-100">Filter</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Produk</th>
                            <th>Jenis</th>
                            <th class="text-end">Qty</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($movements as $m)
                        <tr>
                            <td>{{ $m->created_at->format('Y-m-d') }}</td>
                            <td>{{ $m->product->name ?? '-' }}</td>
                            <td><span class="badge bg-info text-dark">{{ strtoupper($m->type) }}</span></td>
                            <td class="text-end">{{ $m->quantity }}</td>
                            <td>{{ $m->note }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Tidak ada pergerakan stok ditemukan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $movements->links() }}
            </div>
        </div>
    </div>
</div>
@endsection