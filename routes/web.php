<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use Illuminate\View\View;
use App\Http\Controllers\KosController;

Route::get('/', function ():View {
    return view('home');
});
Route::get(uri:'/admin', action: [PageController::class, 'index'])->name(name:'admin');


Route::get('/admin/kos', [KosController::class, 'index'])->name('kos.index');
Route::post('/admin/kos', [KosController::class, 'store'])->name('kos.store');
Route::delete('/admin/kos/{id}', [KosController::class, 'destroy'])->name('kos.delete');