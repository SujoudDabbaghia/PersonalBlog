<?php

namespace App\Models;

use App\Models\Image;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Comment extends Model
{
    use  HasFactory;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'post_id',   
        'comment',
    ];

    /**
     **  Relationships
     */

    // Every comment belongs to a single user
     public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    

    // Every comment belongs to a single post
     public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    /**
    **  Morph Relationships
    */
    
    // Each comment has one image
    public function image(): MorphOne
    {
        return $this->morphOne(Image::class, 'imageable');
    }


}