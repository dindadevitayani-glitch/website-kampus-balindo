<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Models\Instructor;
use App\Models\Fasilitas;


// File storage
Route::get('/storage/{any}', function ($any) {
    $path = storage_path('app/public/' . $any);

    if (!file_exists($path)) {
        abort(404, 'File not found: ' . $path);
    }

    return response()->file($path);
})->where('any', '.*');

Route::get('/', [HomeController::class, 'index'])->name('home');



Route::get('/aboutus', function () {
    $instructors = Instructor::all();
    $subjects = Instructor::select('subject')->distinct()->pluck('subject');
    $fasilitas = Fasilitas::all();

    return view('aboutus', compact('instructors', 'subjects', 'fasilitas'));
})->name('about');


Route::view('/program', 'program')->name('program');

Route::view('/galeri', 'galeri')->name('galeri');

Route::view('/kontak', 'kontak')->name('kontak');