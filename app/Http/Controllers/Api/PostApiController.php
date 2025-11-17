<?php

namespace App\Http\Controllers\Api;

use App\Models\Post;
use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
use App\Http\Resources\PostResource;
use App\Services\PostService;

class PostApiController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth:sanctum', 'role:admin']);
    }
    
    // Show all posts
    public function index()
    {
        return self::success(
            PostResource::collection(Post::with('image')->latest()->get())
        );
    }


    // Create a new post
    public function store(PostRequest $request)
    {
        $post = Post::create([
            'title'   => $request->title,
            'content' => $request->content,
            'category_id' => $request->category_id,
            'user_id' => auth()->id(),
            'status' => 'published',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('posts', 'public');
            $post->image()->create(['path' => $path]);
        }

        return self::success(new PostResource($post), 'Post created', 201);
    }


    // Edit post
    public function update(PostRequest $request, Post $post)
    {
        $post->update($request->only('title', 'content', 'category_id'));

        if ($request->hasFile('image')) {
            if ($post->image) {
                Storage::disk('public')->delete($post->image->path);
                $post->image->delete();
            }

            $path = $request->file('image')->store('posts', 'public');
            $post->image()->create(['path' => $path]);
        }

        return self::success(new PostResource($post), 'Post updated');
    }


    // Delete post
    public function destroy(Post $post)
    {
        if ($post->image) {
            Storage::disk('public')->delete($post->image->path);
        }
        $post->delete();

        return self::success(null, 'Post deleted');
    }
}
