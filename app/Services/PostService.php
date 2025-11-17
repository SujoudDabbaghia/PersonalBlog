<?php

namespace App\Services;

use App\Models\Post;

class PostService
{
    public function getAllPosts()
    {
        return Post::latest()->paginate(10);
    }

    public function getPostById($id)
    {
        return Post::with(['user', 'images'])->find($id);
    }

    public function createPost(array $data)
    {
        $data['user_id'] = auth()->id();
        return Post::create($data);
    }

    public function updatePost($id, array $data)
    {
        $post = Post::find($id);

        if (!$post || $post->user_id !== auth()->id()) {
            return null;
        }

        $post->update($data);
        return $post;
    }

    public function deletePost($id)
    {
        $post = Post::find($id);

        if (!$post || $post->user_id !== auth()->id()) {
            return false;
        }

        return $post->delete();
    }
}
