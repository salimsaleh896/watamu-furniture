<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    // Added parent_id to allow the relationship to work
    protected $fillable = ['furniture_id', 'parent_id', 'customer_name', 'comment', 'admin_reply'];

    public function furniture()
    {
        return $this->belongsTo(Furniture::class);
    }

    /**
     * Fixes the "Call to undefined relationship [replies]" error.
     */
    public function replies()
    {
        return $this->hasMany(Comment::class, 'parent_id');
    }
}
