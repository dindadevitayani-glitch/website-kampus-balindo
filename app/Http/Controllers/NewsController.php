<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $news = News::query()
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category', $request->category);
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('published_at')
            ->latest('created_at')
            ->paginate(9);

        return view('news', compact('news'));
    }

    public function show(string $slug)
    {
        $item = News::where('slug', $slug)->firstOrFail();

        $relatedNews = News::where('is_published', true)
            ->where('id', '!=', $item->id)
            ->orderByDesc('published_at')
            ->latest('created_at')
            ->take(3)
            ->get();

        return view('newsShow', compact('item', 'relatedNews'));
    }
}