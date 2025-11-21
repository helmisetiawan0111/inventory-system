@extends('layouts.app')

@section('title','Selamat Datang')

@section('content')
<div class="container my-5">
    <div class="text-center">
        <h1 class="display-4 text-primary mb-4">Sistem Inventaris Laravel 12</h1>
        <p class="lead mb-4">Sistem manajemen inventaris modern yang dibangun dengan Laravel 12 untuk mengelola produk, stok, dan laporan dengan mudah.</p>

        <div class="row justify-content-center">
            <div class="col-md-6">
                <img src="https://via.placeholder.com/500x300/007bff/ffffff?text=Sistem+Inventaris" alt="Sistem Inventaris" class="img-fluid rounded shadow mb-4">
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title">📦 Produk</h5>
                        <p class="card-text">Kelola data produk dengan mudah, termasuk SKU, nama, harga, dan deskripsi.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title">📊 Stok</h5>
                        <p class="card-text">Pantau pergerakan stok masuk dan keluar secara real-time.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title">📈 Laporan</h5>
                        <p class="card-text">Generate laporan lengkap untuk analisis bisnis Anda.</p>
                    </div>
                </div>
            </div>
        </div>

        @auth
            <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg">Masuk ke Dashboard</a>
        @else
            <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Masuk</a>
        @endauth
    </div>
</div>
@endsection
