<?php

use App\Http\Controllers\FormController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ResultController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function (){
    Route::get('/form',[FormController::class,'index'])->name('form.index');
    Route::post('/form',[FormController::class,'store']);

    Route::get('/result',[ResultController::class,'index']);
    Route::get('/result/search',[ResultController::class,'search']);
    Route::get('/result/{id}/edit',[ResultController::class,'edit']);
    Route::put('/result/{id}', [ResultController::class,'update']);
    Route::delete('/result/{id}',[ResultController::class,'destroy']);
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


require __DIR__.'/auth.php';
