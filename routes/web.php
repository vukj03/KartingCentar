<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\PublicController;
use App\Models\Product;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;


Route::get('/', function () {
    $products = Product::with('category')->get();
    return view('welcome', compact('products'));
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/kontakt', function () {
    return view('kontakt');
})->name('kontakt');
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get("/svi-proizvodi", [ProductController::class, "list"]) -> name("product-list");

    Route::get('/rezervacija', [ReservationController::class, 'create'])->name('rezervacija.forma');
    Route::post('/rezervacija', [ReservationController::class, 'store'])->name('rezervacija.snimi');

    Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('product.update');

    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');


    Route::get('/rezervacije-list', [ReservationController::class, 'index'])->name('rezervacije.list');
    Route::delete('/rezervacije/{id}', [ReservationController::class, 'destroy'])->name('rezervacije.destroy');

    Route::get('/rezervacije/{id}/edit', [ReservationController::class, 'edit'])->name('rezervacije.edit');
    Route::put('/rezervacije/{id}', [ReservationController::class, 'update'])->name('rezervacije.update');

    Route::get('/users', [UserController::class, 'index'])->name('users');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('user-edit');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');




    


    
});



require __DIR__.'/auth.php';
