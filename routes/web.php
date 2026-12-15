<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\HomeController;
use App\Models\Instructor;
use App\Models\Fasilitas;
use App\Models\Program;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\FasilitasController;
use App\Models\Gallery;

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

Route::get('/instruktur', function (Request $request) {
    $subjects = Instructor::select('subject')->distinct()->pluck('subject');
    $selectedSubject = $request->query('subject');

    $instructors = Instructor::all();
    if ($selectedSubject && $selectedSubject !== 'all') {
        $instructors = $instructors->filter(function ($instructor) use ($selectedSubject) {
            return \Illuminate\Support\Str::slug($instructor->subject) === $selectedSubject;
        })->values();
    }

    return view('instruktur', compact('instructors', 'subjects', 'selectedSubject'));
})->name('instruktur.index');

Route::get('/program', function () {
    $programs = Program::where('is_active', true)
        ->orderBy('sort_order', 'asc')
        ->get()
        ->groupBy('category');

    return view('program', [
        'program1Tahun'     => $programs->get('1_tahun', collect()),
        'program2Tahun'     => $programs->get('2_tahun', collect()),
        'programSpaExec'    => $programs->get('spa_executive', collect()),
    ]);
})->name('program');

Route::view('/galeri', 'galeri')->name('galeri');

Route::view('/kontak', 'kontak')->name('kontak');

Route::post('/kontak', function (Request $request) {
    $validated = $request->validate([
        'name'    => ['required', 'string', 'max:255'],
        'phone'   => ['nullable', 'string', 'max:30'],
        'email'   => ['required', 'email', 'max:255'],
        'subject' => ['nullable', 'string', 'max:255'],
        'message' => ['required', 'string', 'max:3000'],
    ]);

    $waNumber = '6281237609833';
    $lines = [
        'Halo Admin Balindo Paradiso, saya ingin menghubungi tim kampus:',
        'Nama: ' . $validated['name'],
        'Email: ' . $validated['email'],
    ];

    if (!empty($validated['phone'])) {
        $lines[] = 'No. HP/WA: ' . $validated['phone'];
    }

    if (!empty($validated['subject'])) {
        $lines[] = 'Subjek: ' . $validated['subject'];
    }

    $lines[] = 'Pesan: ' . $validated['message'];

    $waUrl = 'https://wa.me/' . $waNumber . '?text=' . urlencode(implode("\n", $lines));

    return redirect()->away($waUrl);
})->name('kontak.send');

Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{slug}', [NewsController::class, 'show'])->name('news.show');
Route::get('/fasilitas', [FasilitasController::class, 'index'])
    ->name('fasilitas.index');

Route::get('/galeri', function () {
    $galleries = Gallery::where('is_active', true)
        ->orderBy('sort_order', 'asc')
        ->latest()
        ->get();

    $categories = Gallery::categoryOptions();

    return view('galeri', compact('galleries', 'categories'));
})->name('galeri');