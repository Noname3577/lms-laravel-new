<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id', 'author_id', 'category_id', 'title', 'slug', 'excerpt', 'content', 'featured_image', 'is_published', 'comments_enabled', 'view_count', 'published_at'
    ];
    
    protected $casts = [
        'is_published' => 'boolean',
        'comments_enabled' => 'boolean',
        'published_at' => 'datetime',
    ];

    protected $appends = ['image', 'date', 'author_name', 'category_name', 'is_vip', 'views'];

    public function author()
    {
        return $this->belongsTo(Profile::class, 'author_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getImageAttribute()
    {
        return $this->featured_image;
    }

    public function getDateAttribute()
    {
        // Thai date format would be better but simple English is ok for now
        return $this->published_at ? $this->published_at->format('d M Y') : '-';
    }

    public function getAuthorNameAttribute()
    {
        return $this->author ? ($this->author->first_name ?? $this->author->username) : 'Unknown';
    }

    public function getCategoryNameAttribute()
    {
        return $this->category ? $this->category->name : null;
    }
    
    public function getIsVipAttribute()
    {
        return false;
    }

    public function getViewsAttribute()
    {
        return $this->view_count;
    }
}
