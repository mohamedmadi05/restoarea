
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RestaurantController;
use App\Http\Controllers\PlatController;

// Home page
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Restaurant routes
Route::get('/restaurants', [RestaurantController::class, 'index'])
    ->name('restaurants.index');

Route::get('/restaurants/create', [RestaurantController::class, 'create'])
    ->name('restaurants.create');

Route::post('/restaurants', [RestaurantController::class, 'store'])
    ->name('restaurants.store');

// Reuse the same restaurant creation page to add dishes
Route::get('/restaurants/{id}/add-dishes', [RestaurantController::class, 'create'])
    ->whereNumber('id')
    ->name('restaurants.addDishes');

Route::post('/restaurants/{id}/add-dishes', [RestaurantController::class, 'addDishes'])
    ->whereNumber('id')
    ->name('restaurants.saveDishes');

Route::get('/restaurants/{id}/edit', [RestaurantController::class, 'edit'])
    ->whereNumber('id')
    ->name('restaurants.edit');

Route::put('/restaurants/{id}', [RestaurantController::class, 'update'])
    ->whereNumber('id')
    ->name('restaurants.update');

Route::delete('/restaurants/{id}', [RestaurantController::class, 'destroy'])
    ->whereNumber('id')
    ->name('restaurants.destroy');

Route::get('/restaurants/{id}', [RestaurantController::class, 'show'])
    ->whereNumber('id')
    ->name('restaurants.show');

// Dish edit, update and delete
Route::get('/plats/{id}/edit', [PlatController::class, 'edit'])
    ->whereNumber('id')
    ->name('plats.edit');

Route::put('/plats/{id}', [PlatController::class, 'update'])
    ->whereNumber('id')
    ->name('plats.update');

Route::delete('/plats/{id}', [PlatController::class, 'destroy'])
    ->whereNumber('id')
    ->name('plats.destroy');
