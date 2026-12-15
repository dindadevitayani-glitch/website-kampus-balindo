<?php

namespace App\Http\Controllers;

use App\Models\News;        // 1. Import model News
use App\Models\Partner;     // 2. Import model Partner
use App\Models\Program;     // 3. Import model Program
use App\Models\Testimonial; // 4. Import model Testimonial
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil semua data partner
        $partners = Partner::all(); 
        
        // Ambil data testimoni dari database
        $testimonials = Testimonial::all();

        // Ambil 3 berita/artikel terbaru yang sudah dipublikasikan
        $latestNews = News::where('is_published', true)
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();

        // Ambil data program aktif & kelompokkan berdasarkan kategori
        $programsByCategory = Program::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get()
            ->groupBy('category');

        // Kirim semua variabel ke view home
        return view('home', compact('partners', 'testimonials', 'latestNews', 'programsByCategory'));
    }
}