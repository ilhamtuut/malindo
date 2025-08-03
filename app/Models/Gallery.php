<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'title', 
        'type', 
        'image_path'
    ];

    public function category()
    {
        return $this->belongsTo(GalleryCategory::class);
    }
}
