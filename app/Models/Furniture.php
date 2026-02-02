<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Furniture extends Model
{
    use HasFactory;

    // Added 'image' and 'video' to allow saving media
    protected $fillable = ['name', 'category', 'price', 'stock', 'image', 'video'];

    /**
     * Relationship: One furniture piece can have many comments.
     * This fixes the "null given" error in your foreach loop.
     */
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}
