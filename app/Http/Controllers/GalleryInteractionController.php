<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gallery;
use App\Models\GalleryLike;
use App\Models\GalleryComment;
use Illuminate\Support\Facades\Auth;

class GalleryInteractionController extends Controller
{
    /**
     * Toggle like for a gallery
     */
    public function toggleLike(Request $request, Gallery $gallery)
    {
        $ipAddress = $request->ip();
        
        $existingLike = GalleryLike::where('gallery_id', $gallery->id)
            ->where('ip_address', $ipAddress)
            ->first();

        if ($existingLike) {
            // Unlike
            $existingLike->delete();
            $liked = false;
        } else {
            // Like
            GalleryLike::create([
                'gallery_id' => $gallery->id,
                'user_name' => $request->input('user_name', 'Anonymous'),
                'user_email' => $request->input('user_email'),
                'ip_address' => $ipAddress
            ]);
            $liked = true;
        }

        $likesCount = $gallery->likes()->count();

        return response()->json([
            'success' => true,
            'liked' => $liked,
            'likes_count' => $likesCount
        ]);
    }

    /**
     * Add comment to gallery
     */
    public function addComment(Request $request, Gallery $gallery)
    {
        if (Auth::check()) {
            $request->validate([
                'comment' => 'required|string|max:1000'
            ]);
            $userName = Auth::user()->name ?? 'User';
            $userEmail = Auth::user()->email ?? null;
        } else {
            $request->validate([
                'user_name' => 'required|string|max:255',
                'user_email' => 'nullable|email|max:255',
                'comment' => 'required|string|max:1000'
            ]);
            $userName = $request->user_name;
            $userEmail = $request->user_email;
        }

        $comment = GalleryComment::create([
            'gallery_id' => $gallery->id,
            'user_name' => $userName,
            'user_email' => $userEmail,
            'comment' => $request->comment,
            'ip_address' => $request->ip(),
            'is_approved' => true // Auto approve for now
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Komentar berhasil ditambahkan!',
            'comment' => [
                'id' => $comment->id,
                'user_name' => $comment->user_name,
                'comment' => $comment->comment,
                'created_at' => $comment->created_at->diffForHumans()
            ]
        ]);
    }

    /**
     * Get comments for gallery
     */
    public function getComments(Gallery $gallery)
    {
        $comments = $gallery->comments()
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($comment) {
                return [
                    'id' => $comment->id,
                    'user_name' => $comment->user_name,
                    'comment' => $comment->comment,
                    'created_at' => $comment->created_at->diffForHumans()
                ];
            });

        return response()->json([
            'success' => true,
            'comments' => $comments
        ]);
    }
}