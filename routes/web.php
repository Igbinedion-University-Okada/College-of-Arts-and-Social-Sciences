<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/departments/{faculty}/{dept}', [PageController::class, 'department'])->name('department');
Route::get('/{page}', [PageController::class, 'page'])
    ->whereIn('page', ['about-us', 'admission', 'academics', 'research', 'library', 'contact', 'photo-credits'])
    ->name('page');
