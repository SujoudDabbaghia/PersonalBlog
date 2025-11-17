<?php

namespace App\Http\Controllers;

use App\Services\PostService;
use Illuminate\Http\Request;

class PostController extends Controller
{
    protected $postService;

    public function __construct(PostService $postService)
    {
        $this->postService = $postService;
        $this->middleware('auth');
    }

    public function index()
    {
        $posts = Post::with(['user', 'category', 'images'])->latest()->paginate(6);
        return view('posts.index', compact('posts'));

    }

    public function show($id)
    {
        $post = Post::with(['user', 'category', 'comments.user', 'comments.image', 'images'])->findOrFail($id);
        return view('posts.show', compact('post'));

    }



}
