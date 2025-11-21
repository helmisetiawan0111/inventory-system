<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title','Inventaris')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style> body { font-family: Inter, system-ui, -apple-system, 'Segoe UI', Roboto; } </style>
    @stack('styles')
</head>
<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<body class="bg-gray-100 min-h-screen">
    <nav class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
            <div class="flex items-center gap-6">
                <a href="/" class="text-xl font-semibold text-indigo-600">Inventaris</a>
                <a href="{{ route('products.index') }}" class="text-gray-600 hover:text-indigo-600">Produk</a>
                <a href="{{ route('stock_movements.index') }}" class="text-gray-600 hover:text-indigo-600">Stok</a>
                <a href="{{ route('reports.index') }}" class="text-gray-600 hover:text-indigo-600">Laporan</a>
            </div>
            <div class="flex items-center gap-4">
                @auth
                    <span class="text-sm text-gray-700">Hi, {{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
                    <form method="POST" action="{{ route('logout') }}">@csrf <button class="text-sm text-white bg-red-500 px-3 py-1 rounded">Keluar</button></form>
                @else
                    <a href="{{ route('login') }}" class="text-sm text-indigo-600">Login</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto p-6">
        @if(session('success'))
            <div class="mb-4 p-3 rounded bg-green-50 border border-green-200 text-green-800">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
