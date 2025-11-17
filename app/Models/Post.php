<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Post extends Model
{
    use  HasFactory;
 /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'content',
        'image',
    ];

    /**
     **  Relationships
     */

    // Every post belongs to a single user
     public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }


    // Every post belongs to a single category
     public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    
    // Each post has many comments
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    /**
    **  Morph Relationships
    */
    
    // Each post has many image
    public function images(): MorphMany
    {
        return $this->morphMany(Image::class, 'imageable');
    }

}

