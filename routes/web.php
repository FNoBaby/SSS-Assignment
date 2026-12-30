<?php

use App\Http\Controllers\ComponentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route('components.index');
});

Route::get('/components', [ComponentController::class, 'index'])->name('components.index');
Route::get('/components/{component}', [ComponentController::class, 'show'])->name('components.show');
