<?php
use App\Http\Controllers\InformationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/information', [InformationController::class, 'index'])->name('information.index');
