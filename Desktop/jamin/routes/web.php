<?php

use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AllergeenController;
use App\Http\Controllers\MagazijnController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\LeverancierController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\ProductAllergeenController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Magazijn routes for BE-opdracht-1
Route::get('/magazijn', [MagazijnController::class, 'index'])->name('magazijn.index');
Route::get('/magazijn/{id}/levering-info', [MagazijnController::class, 'leveringInfo'])->name('magazijn.levering-info');
Route::get('/magazijn/{id}/allergeen-info', [MagazijnController::class, 'allergeenInfo'])->name('magazijn.allergeen-info');

// Product CRUD
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');
Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

// Leverancier CRUD
Route::get('/leveranciers', [LeverancierController::class, 'index'])->name('leveranciers.index');
Route::get('/leveranciers/create', [LeverancierController::class, 'create'])->name('leveranciers.create');
Route::post('/leveranciers', [LeverancierController::class, 'store'])->name('leveranciers.store');
Route::get('/leveranciers/{id}/edit', [LeverancierController::class, 'edit'])->name('leveranciers.edit');
Route::put('/leveranciers/{id}', [LeverancierController::class, 'update'])->name('leveranciers.update');
Route::delete('/leveranciers/{id}', [LeverancierController::class, 'destroy'])->name('leveranciers.destroy');

// Deliveries for a product
Route::get('/products/{productId}/deliveries/create', [DeliveryController::class, 'create'])->name('deliveries.create');
Route::post('/products/{productId}/deliveries', [DeliveryController::class, 'store'])->name('deliveries.store');
Route::get('/products/{productId}/deliveries/{id}/edit', [DeliveryController::class, 'edit'])->name('deliveries.edit');
Route::put('/products/{productId}/deliveries/{id}', [DeliveryController::class, 'update'])->name('deliveries.update');
Route::delete('/products/{productId}/deliveries/{id}', [DeliveryController::class, 'destroy'])->name('deliveries.destroy');

// Manage allergens for a product
Route::get('/products/{productId}/allergenen/edit', [ProductAllergeenController::class, 'edit'])->name('products.allergenen.edit');
Route::post('/products/{productId}/allergenen', [ProductAllergeenController::class, 'update'])->name('products.allergenen.update');

// De route naar het weergeven van alle allergenen
Route::get('/allergeen', [AllergeenController::class, 'index'])->name('allergeen.index');

// De route naar het formulier voor het toevoegen van de nieuwe allergeen
Route::get('/allergeen/create', [AllergeenController::class, 'create'])->name('allergeen.create');

// De route naar de store method waar het post array naartoe gestuurd wordt
Route::post('/allergeen', [AllergeenController::class, 'store'])->name('allergeen.store');

// De route naar het formulier voor het bewerken van een allergeen
Route::get('/allergeen/{id}/edit', [AllergeenController::class, 'edit'])->name('allergeen.edit');

// De route naar de update method waar het put/patch array naartoe gestuurd wordt
Route::put('/allergeen/{id}', [AllergeenController::class, 'update'])->name('allergeen.update');

Route::delete('/allergeen/{id}', [AllergeenController::class, 'destroy'])->name('allergeen.destroy');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');
});

require __DIR__.'/auth.php';
