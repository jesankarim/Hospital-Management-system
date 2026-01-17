<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/',[AdminController::class,'index'])->name('index');
Route::get('/allDoctors',[AdminController::class,'allDoctors'])->name('allDoctors');


Route::get('/dashboard', [AdminController::class,'dashboard']
)->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth','admin')->group(function () {

Route::get('/add-doctor',[AdminController::class,'addDoctor'])->name('add_doctor');

Route::post('/PostAddDoctor',[AdminController::class,'PostAddDoctor'])->name('PostAddDoctor');

});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
