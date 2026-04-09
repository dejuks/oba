<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $query = News::published();
        
        if ($request->has('category') && $request->category) {
            $query->where('category', $request->category);
        }
        
        $news = $query->latest('published_at')->paginate(9);
        $categories = News::select('category')->distinct()->pluck('category');
        
        return view('news.index', compact('news', 'categories'));
    }

    public function show($slug)
    {
        $news = News::where('slug', $slug)->firstOrFail();
        $news->incrementViews();
        
        $relatedNews = News::published()
            ->where('category', $news->category)
            ->where('id', '!=', $news->id)
            ->take(3)
            ->get();
            
        return view('news.show', compact('news', 'relatedNews'));
    }
}