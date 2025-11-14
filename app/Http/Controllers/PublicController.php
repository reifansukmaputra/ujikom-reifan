<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gallery;
use App\Models\News;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class PublicController extends Controller
{
    /**
     * Show home page
     */
    public function home()
    {
        $stats = [
            'totalPhotos' => Gallery::count(),
            'totalViews' => Gallery::sum('views'),
            'categories' => Gallery::distinct()->count('category'),
        ];
        
        $recentPhotos = Gallery::orderBy('created_at', 'desc')->limit(6)->get();
        $recentNews = News::where('is_published', true)->orderBy('created_at', 'desc')->limit(3)->get();
        
        return view('public.home', compact('stats', 'recentPhotos', 'recentNews'));
    }

    /**
     * Show gallery page
     */
    public function gallery(Request $request)
    {
        $perPage = (int) ($request->get('per_page', 12));
        $search = $request->get('search');
        $category = $request->get('category');
        $sort = $request->get('sort', 'latest');

        $query = Gallery::query();

        // Apply search filter
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Apply category filter
        if ($category) {
            $query->where('category', $category);
        }

        // Apply sorting
        switch ($sort) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'most_viewed':
                $query->orderBy('views', 'desc');
                break;
            case 'title':
                $query->orderBy('title', 'asc');
                break;
            default: // latest
                $query->orderBy('created_at', 'desc');
                break;
        }

        $galleries = $query->paginate($perPage);
        $categories = Gallery::distinct()->pluck('category');
        $totalViews = Gallery::sum('views');
        $featuredPhotos = Gallery::where('is_featured', true)->orderBy('created_at', 'desc')->get();

        return view('public.gallery', compact('galleries', 'categories', 'totalViews', 'featuredPhotos'));
    }

    /**
     * Show single gallery item
     */
    public function showGallery(Gallery $gallery)
    {
        $gallery->incrementViews();
        $relatedGalleries = Gallery::where('category', $gallery->category)
            ->where('id', '!=', $gallery->id)
            ->orderBy('created_at', 'desc')
            ->limit(4)
            ->get();
        
        $liked = $gallery->isLikedByIp(request()->ip());
        return view('public.gallery-show', compact('gallery', 'relatedGalleries', 'liked'));
    }

    /**
     * Show news page
     */
    public function news(Request $request)
    {
        $perPage = (int) ($request->get('per_page', 10));
        $search = $request->get('search');
        $category = $request->get('category');

        $query = News::where('is_published', true);

        // Apply search filter
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        // Apply category filter
        if ($category) {
            $query->where('category', $category);
        }

        $news = $query->orderBy('created_at', 'desc')->paginate($perPage);
        $categories = News::where('is_published', true)->distinct()->pluck('category');

        return view('public.news', compact('news', 'categories'));
    }

    /**
     * Show single news item
     */
    public function showNews(News $news)
    {
        if (!$news->is_published) {
            abort(404);
        }
        
        $news->incrementViews();
        $relatedNews = News::where('is_published', true)
            ->where('category', $news->category)
            ->where('id', '!=', $news->id)
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();

        return view('public.news-show', compact('news', 'relatedNews'));
    }

    /**
     * Show about page
     */
    public function about()
    {
        return view('public.about');
    }

    /**
     * Show contact page
     */
    public function contact()
    {
        return view('public.contact');
    }
}