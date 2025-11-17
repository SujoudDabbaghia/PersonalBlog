<?php

namespace App\Repositories;

use App\Models\Post;

interface PostRepositoryInterface
{
    public function all();
    public function show($id);
}

class PostRepository implements PostRepositoryInterface
{
    public function all()
    {
        return Post::paginate(5);
    }
    
    public function show($id)
    {
        return Post::findOrFail($id); 
    }
}
