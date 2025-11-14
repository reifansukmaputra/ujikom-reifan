<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class GalleryApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Gallery::query();

        // Filter by category
        if ($request->has('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        // Filter by featured
        if ($request->has('featured') && $request->featured) {
            $query->where('is_featured', true);
        }

        // Search by title
        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Order by
        $orderBy = $request->get('order_by', 'created_at');
        $orderDirection = $request->get('order_direction', 'desc');
        $query->orderBy($orderBy, $orderDirection);

        // Pagination
        $perPage = $request->get('per_page', 12);
        $galleries = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $galleries->items(),
            'pagination' => [
                'current_page' => $galleries->currentPage(),
                'last_page' => $galleries->lastPage(),
                'per_page' => $galleries->perPage(),
                'total' => $galleries->total(),
                'from' => $galleries->firstItem(),
                'to' => $galleries->lastItem(),
            ]
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Gallery $gallery): JsonResponse
    {
        $gallery->incrementViews();
        
        return response()->json([
            'success' => true,
            'data' => $gallery
        ]);
    }

    /**
     * Get gallery statistics
     */
    public function stats(): JsonResponse
    {
        $stats = [
            'total_photos' => Gallery::count(),
            'total_views' => Gallery::sum('views'),
            'featured_photos' => Gallery::where('is_featured', true)->count(),
            'categories' => Gallery::distinct()->count('category'),
            'category_counts' => Gallery::selectRaw('category, count(*) as count')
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
        $categories = Gallery::distinct()->pluck('category')->map(function ($category) {
            return [
                'value' => $category,
                'label' => ucfirst($category),
                'count' => Gallery::where('category', $category)->count()
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $categories
        ]);
    }
}