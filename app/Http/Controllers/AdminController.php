<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Gallery;
use App\Models\News;
use App\Models\User;
use App\Models\GalleryLike;
use App\Models\GalleryComment;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /**
     * Show admin dashboard
     */
    public function dashboard()
    {
        $user = Auth::user();
        
        // Get gallery statistics
        $totalPhotos = Gallery::count();
        $totalViews = Gallery::sum('views');
        $featuredPhotos = Gallery::where('is_featured', true)->count();
        $recentPhotos = Gallery::orderBy('created_at', 'desc')->limit(5)->get();
        
        // Get news statistics
        $totalNews = News::count();
        $publishedNews = News::where('is_published', true)->count();
        $draftNews = News::where('is_published', false)->count();
        $recentNews = News::orderBy('created_at', 'desc')->limit(5)->get();
        
        // Get user statistics
        $totalUsers = User::count();
        $adminUsers = User::where('role', 'admin')->count();
        
        $stats = [
            'totalPhotos' => $totalPhotos,
            'totalViews' => $totalViews,
            'featuredPhotos' => $featuredPhotos,
            'categories' => Gallery::distinct()->count('category'),
            'totalNews' => $totalNews,
            'publishedNews' => $publishedNews,
            'draftNews' => $draftNews,
            'totalUsers' => $totalUsers,
            'adminUsers' => $adminUsers,
        ];
        
        // Get recent activities
        $recentActivities = collect();
        
        // Add recent galleries
        foreach($recentPhotos as $photo) {
            $recentActivities->push([
                'type' => 'gallery',
                'title' => $photo->title,
                'created_at' => $photo->created_at,
                'icon' => 'fas fa-image',
                'color' => 'primary'
            ]);
        }
        
        // Add recent news
        foreach($recentNews as $news) {
            $recentActivities->push([
                'type' => 'news',
                'title' => $news->title,
                'created_at' => $news->created_at,
                'icon' => 'fas fa-newspaper',
                'color' => 'success'
            ]);
        }
        
        // Sort by created_at desc and limit to 10
        $recentActivities = $recentActivities->sortByDesc('created_at')->take(10);
        
        return view('admin.dashboard', compact('user', 'stats', 'recentPhotos', 'recentNews', 'recentActivities'));
    }

    /**
     * Analytics page: manage likes and comments
     */
    public function analytics(Request $request)
    {
        $stats = [
            'totalLikes' => GalleryLike::count(),
            'totalComments' => GalleryComment::count(),
            'approvedComments' => GalleryComment::where('is_approved', true)->count(),
            'pendingComments' => GalleryComment::where('is_approved', false)->count(),
        ];

        // Top galleries by likes and comments
        $topLikedGalleries = Gallery::withCount('likes')
            ->orderByDesc('likes_count')
            ->limit(5)
            ->get();

        $topCommentedGalleries = Gallery::withCount('comments')
            ->orderByDesc('comments_count')
            ->limit(5)
            ->get();

        // Recent activity
        $recentComments = GalleryComment::with('gallery')
            ->orderByDesc('created_at')
            ->paginate(10, ['*'], 'comments_page');

        $recentLikes = GalleryLike::with('gallery')
            ->orderByDesc('created_at')
            ->paginate(10, ['*'], 'likes_page');

        return view('admin.analytics', compact(
            'stats', 'topLikedGalleries', 'topCommentedGalleries', 'recentComments', 'recentLikes'
        ));
    }

    /** Approve a comment */
    public function approveComment(GalleryComment $comment)
    {
        $comment->is_approved = true;
        $comment->save();
        return back()->with('status', 'Komentar disetujui.');
    }

    /** Delete a comment */
    public function deleteComment(GalleryComment $comment)
    {
        $comment->delete();
        return back()->with('status', 'Komentar dihapus.');
    }

    /** Delete a like */
    public function deleteLike(GalleryLike $like)
    {
        $like->delete();
        return back()->with('status', 'Like dihapus.');
    }

    /**
     * Show system information
     */
    public function systemInfo()
    {
        $info = [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
            'database_driver' => config('database.default'),
            'storage_disk' => config('filesystems.default'),
            'app_env' => config('app.env'),
            'app_debug' => config('app.debug'),
            'timezone' => config('app.timezone'),
            'locale' => config('app.locale'),
        ];
        
        return response()->json($info);
    }
    
    /**
     * Clear application cache
     */
    public function clearCache()
    {
        try {
            \Artisan::call('cache:clear');
            \Artisan::call('config:clear');
            \Artisan::call('view:clear');
            \Artisan::call('route:clear');
            
            return response()->json([
                'success' => true,
                'message' => 'Cache berhasil dibersihkan!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membersihkan cache: ' . $e->getMessage()
            ]);
        }
    }
    
    /**
     * Get storage usage statistics
     */
    public function storageStats()
    {
        try {
            $galleryPath = storage_path('app/public/gallery');
            $newsPath = storage_path('app/public/news');
            $avatarPath = storage_path('app/public/avatars');
            
            $gallerySize = is_dir($galleryPath) ? $this->getDirectorySize($galleryPath) : 0;
            $newsSize = is_dir($newsPath) ? $this->getDirectorySize($newsPath) : 0;
            $avatarSize = is_dir($avatarPath) ? $this->getDirectorySize($avatarPath) : 0;
            
            $totalSize = $gallerySize + $newsSize + $avatarSize;
            
            return response()->json([
                'gallery_size' => $this->formatBytes($gallerySize),
                'news_size' => $this->formatBytes($newsSize),
                'avatar_size' => $this->formatBytes($avatarSize),
                'total_size' => $this->formatBytes($totalSize),
                'gallery_size_bytes' => $gallerySize,
                'news_size_bytes' => $newsSize,
                'avatar_size_bytes' => $avatarSize,
                'total_size_bytes' => $totalSize,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Gagal mendapatkan statistik storage: ' . $e->getMessage()
            ]);
        }
    }
    
    /**
     * Get directory size recursively
     */
    private function getDirectorySize($directory)
    {
        $size = 0;
        if (is_dir($directory)) {
            foreach (glob($directory . '/*') as $file) {
                if (is_file($file)) {
                    $size += filesize($file);
                } elseif (is_dir($file)) {
                    $size += $this->getDirectorySize($file);
                }
            }
        }
        return $size;
    }
    
    /**
     * Format bytes to human readable format
     */
    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }
}
