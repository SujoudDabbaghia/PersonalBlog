<?php

namespace App\Observers;

use App\Models\Post;
use Carbon\Carbon;

class PostObserver
{
    // When creating a new article
    public function creating(Post $post)
    {
        $post->published_at = Carbon::now(); 
    }

    // When updating the article
    public function updating(Post $post)
    {
        $post->updated_at = Carbon::now();
    }

    public function created(Post $post)
{
    // Send the task to the queue
    SendNewPostNotification::dispatch($post);
}
}
