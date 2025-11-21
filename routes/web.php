<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockMovementController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return redirect()->route('products.index');
});

// Basic auth routes (if you install Breeze, adapt/remove these)
Route::get('login', function () { return view('auth.login'); })->name('login');
Route::post('login', function (\Illuminate\Http\Request $request) {
    $credentials = $request->validate(['email' => 'required|email', 'password' => 'required']);
    if (Auth::attempt($credentials, $request->filled('remember'))) {
        $request->session()->regenerate();
        return redirect()->intended('/');
    }
    return back()->withErrors(['email' => 'Credential tidak valid']);
});
Route::post('logout', function (\Illuminate\Http\Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout');

Route::middleware(['auth'])->group(function () {
    // Admin-only product management (placed first to avoid conflict with show)
    Route::middleware('checkrole:admin')->group(function () {
        Route::get('products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('products', [ProductController::class, 'store'])->name('products.store');
        Route::get('products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    });

    // Public product listing for authenticated users
    Route::get('products', [ProductController::class, 'index'])->name('products.index');
    Route::get('products/{product}', [ProductController::class, 'show'])->name('products.show');
    // Stock movements: allow gudang and admin to create; viewing allowed for authenticated users
    Route::get('stock-movements', [StockMovementController::class, 'index'])->name('stock_movements.index');
    Route::get('stock-movements/create', [StockMovementController::class, 'create'])->middleware('checkrole:gudang,admin')->name('stock_movements.create');
    Route::post('stock-movements', [StockMovementController::class, 'store'])->middleware('checkrole:gudang,admin')->name('stock_movements.store');
    Route::get('reports', [StockMovementController::class, 'report'])->name('reports.index');
});
