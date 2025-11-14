<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class NewsApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $query = News::query();

        // Filter by category
        if ($request->has('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        // Filter by published status
        if ($request->has('published')) {
            $query->where('is_published', $request->published);
        }

        // Search by title or content
        if ($request->has('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('content', 'like', '%' . $request->search . '%');
            });
        }

        // Order by
        $orderBy = $request->get('order_by', 'created_at');
        $orderDirection = $request->get('order_direction', 'desc');
        $query->orderBy($orderBy, $orderDirection);

        // Pagination
        $perPage = $request->get('per_page', 10);
        $news = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $news->items(),
            'pagination' => [
                'current_page' => $news->currentPage(),
                'last_page' => $news->lastPage(),
                'per_page' => $news->perPage(),
                'total' => $news->total(),
                'from' => $news->firstItem(),
                'to' => $news->lastItem(),
            ]
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(News $news): JsonResponse
    {
        $news->incrementViews();
        
        return response()->json([
            'success' => true,
            'data' => $news
        ]);
    }

    /**
     * Get news by slug
     */
    public function showBySlug(string $slug): JsonResponse
    {
        $news = News::where('slug', $slug)->where('is_published', true)->first();
        
        if (!$news) {
            return response()->json([
                'success' => false,
                'message' => 'News not found'
            ], 404);
        }

        $news->incrementViews();
        
        return response()->json([
            'success' => true,
            'data' => $news
        ]);
    }

    /**
     * Get news statistics
     */
    public function stats(): JsonResponse
    {
        $stats = [
            'total_news' => News::count(),
            'published_news' => News::where('is_published', true)->count(),
            'draft_news' => News::where('is_published', false)->count(),
            'total_views' => News::sum('views'),
            'categories' => News::distinct()->count('category'),
            'category_counts' => News::selectRaw('category, count(*) as count')
                ->groupBy('category')
                ->get()
                ->pluck('count', 'category')
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get categories
     */
    public function categories(): JsonResponse
    {
        $categories = News::distinct()->pluck('category')->map(function ($category) {
            return [
                'value' => $category,
                'label' => ucfirst($category),
                'count' => News::where('category', $category)->count()
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $categories
        ]);
    }

    /**
     * Get latest news
     */
    public function latest(Request $request): JsonResponse
    {
        $limit = $request->get('limit', 5);
        $news = News::where('is_published', true)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $news
        ]);
    }
}