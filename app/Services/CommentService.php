<?php

namespace App\Services;

use App\Models\Comment;
use App\Repositories\CommentRepository;

class CommentService
{
    protected $commentRepo;

    public function __construct(CommentRepository $commentRepo)
    {
        $this->commentRepo = $commentRepo;
    }


    public function createComment(array $data)
    {
        $comment = Comment::create([
        'post_id' => $data['post_id'],
        'user_id' => auth()->id(),
        'comment' => $data['comment'],
    ]);

       
        if (isset($data['image'])) {
            $path = $data['image']->store('comments', 'public');

            $comment->image()->create([
                'path' => $path,
            ]);
        }

        return $comment;
    }


    public function deleteComment($id)
    {
        return $this->commentRepo->delete($id, auth()->id());
    }

}
