<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::get('/',function(){
    return view('frontend.home');
})->name('home');
Route::get('/about',function(){
    return view('frontend.about');
})->name('about');
Route::get('/product',function(){
    return view('frontend.product');
})->name('product');
Route::get('/blogs',function(){
    return view('frontend.blogs');
})->name('blogs');
Route::get('/courses',function(){
    return view('frontend.courses');
})->name('courses');
Route::get('/contact',function(){
    return view('frontend.contact');
})->name('contact');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
