<?php

namespace App\Jobs;

use Mail;
use App\Models\Post;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class SendNewPostNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $post;

    public function __construct(Post $post)
    {
        $this->post = $post;
    }

    public function handle()
    {
        $users = User::all();
        foreach ($users as $user) {
            Mail::raw("New post published: {$this->post->title}", function ($message) use ($user) {
                $message->to($user->email)
                        ->subject('New Post Notification');
            });
        }
    }
}
