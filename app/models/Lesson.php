<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';
    
    public $timestamps = false;

    protected $fillable = [
        'id', 'section_id', 'title', 'content_type', 'content_url', 
        'text_content', 'duration_minutes', 'order_index', 'is_free_preview'
    ];
    
    protected $casts = [
        'is_free_preview' => 'boolean',
        'duration_minutes' => 'integer',
        'order_index' => 'integer',
    ];

    public function section()
    {
        return $this->belongsTo(Section::class);
    }
}
