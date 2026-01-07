<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticlePublicController extends Controller
{
    public function index(Request $request)
    {
        // Banner: ambil 5 artikel terbaru untuk slider
        $banners = Article::latest()->take(5)->get();

        $query = Article::query();

        // Search
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($s) use ($q) {
                $s->where('title', 'like', "%{$q}%")
                  ->orWhere('content', 'like', "%{$q}%");
            });
        }

        // Sort Tabs
        $sort = $request->get('sort', 'all');

        if ($sort === 'latest') {
            $query->latest();
        } elseif ($sort === 'popular') {
            // Belum ada kolom views? fallback dulu
            $query->latest();
        } else {
            $query->latest();
        }

        $articles = $query->paginate(9)->withQueryString();

        return view('articles.index', compact('banners', 'articles', 'sort'));
    }

    public function show(Article $article)
    {
        return view('articles.show', compact('article'));
    }
}
