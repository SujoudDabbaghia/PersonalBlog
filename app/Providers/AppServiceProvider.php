<?php

namespace App\Providers;

use App\Models\Post;
use App\Observers\PostObserver;
use App\Repositories\PostRepository;
use App\Repositories\CommentRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
       $this->app->bind(
        PostRepository::class
    );

     $this->app->bind(
        CommentRepository::class
    );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Post::observe(PostObserver::class);
    }
}
