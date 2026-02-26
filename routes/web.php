<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use Illuminate\View\View;

Route::get('/', function ():View {
    return view('home');
});
Route::get(uri:'/admin', action: [PageController::class, 'index'])->name(name:'admin');