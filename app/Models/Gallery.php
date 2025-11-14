<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image_path',
        'category',
        'views',
        'is_featured',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'views' => 'integer',
    ];

    /**
     * Get the image URL
     */
    public function getImageUrlAttribute()
    {
        return asset('storage/' . $this->image_path);
    }

    /**
     * Increment views count
     */
    public function incrementViews()
    {
        $this->increment('views');
    }

    /**
     * Get likes for this gallery
     */
    public function likes()
    {
        return $this->hasMany(GalleryLike::class);
    }

    /**
     * Get comments for this gallery
     */
    public function comments()
    {
        return $this->hasMany(GalleryComment::class)->where('is_approved', true);
    }

    /**
     * Get all comments (including unapproved) for admin
     */
    public function allComments()
    {
        return $this->hasMany(GalleryComment::class);
    }

    /**
     * Get likes count
     */
    public function getLikesCountAttribute()
    {
        return $this->likes()->count();
    }

    /**
     * Get comments count
     */
    public function getCommentsCountAttribute()
    {
        return $this->comments()->count();
    }

    /**
     * Check if IP has liked this gallery
     */
    public function isLikedByIp($ipAddress)
    {
        return $this->likes()->where('ip_address', $ipAddress)->exists();
    }
}
