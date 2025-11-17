<?php

namespace App\Repositories;

use App\Models\Comment;

interface CommentRepositoryInterface
{
    public function create(array $data);
    public function delete($id, $userId);
}

class CommentRepository implements CommentRepositoryInterface
{
    public function create(array $data)
    {
        return Comment::create([
            'user_id' => auth()->id(),
            'post_id' => $data['post_id'],
            'comment' => $data['comment'],
        ]);
    }

    public function delete($id, $userId)
    {
        return Comment::where('id', $id)
                      ->where('user_id', $userId)->delete();
    }

}
