<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Instructor extends Model
{
    public $incrementing = false;
    protected $keyType = 'string';
    
    protected $fillable = [
        'id', 'name', 'bio', 'title', 'image_url', 'facebook', 'youtube', 'line_id', 'website', 'rating', 'students_count'
    ];
}
