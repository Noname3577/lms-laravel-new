<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id', 'title', 'slug', 'description', 'thumbnail_url', 'price', 'original_price', 'is_published', 'trailer_url', 'features', 'what_you_will_learn', 'requirements', 'instructor_id'
    ];
    
    protected $casts = [
        'features' => 'array',
        'what_you_will_learn' => 'array',
        'requirements' => 'array',
        'is_published' => 'boolean',
        'price' => 'decimal:2',
        'original_price' => 'decimal:2',
    ];

    protected $appends = ['image', 'duration', 'students', 'is_vip'];

    public function instructor()
    {
        return $this->belongsTo(Instructor::class);
    }

    public function sections()
    {
        return $this->hasMany(Section::class)->orderBy('order_index');
    }

    public function getImageAttribute()
    {
        return $this->thumbnail_url;
    }

    public function getDurationAttribute()
    {
        // Load sections and lessons if not already loaded to avoid N+1 if possible, 
        // but for now we'll just access the relationship.
        // Ideally, eager load 'sections.lessons' in controllers/components.
        $totalMinutes = $this->sections->sum(function($section) {
            return $section->lessons->sum('duration_minutes');
        });
        
        return ceil($totalMinutes / 60);
    }

    public function getStudentsAttribute()
    {
        // Placeholder: Count enrollments
        return 0;
    }

    public function getIsVipAttribute()
    {
        // Placeholder
        return false; 
    }
}
