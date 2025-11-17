<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CommentApiController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth:sanctum', 'role:admin']);
    }

    // Show all comments
    public function index()
    {
        return self::success(
            CommentResource::collection(Comment::with('image')->latest()->get())
        );
    }

    // Show pending comments
    public function pending()
    {
        return self::success(
            CommentResource::collection(Comment::where('status', 'pending')->get())
        );
    }

    // Approve the comment
    public function approve($id)
    {
        $comment = Comment::find($id);

        if (!$comment)
            return self::error('Comment not found', 404);

        $comment->update(['status' => 'approved']);

        return self::success(new CommentResource($comment), 'Comment approved');
    }

    // Create a new comment
    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required|string',
            'user_id' => 'required|exists:users,id',
            'status' => 'nullable|in:pending,approved',
        ]);

        $comment = Comment::create([
            'content' => $request->content,
            'user_id' => $request->user_id,
            'status' => $request->status ?? 'pending',
        ]);

        return self::success(new CommentResource($comment), 'Comment created');
    }

   // Edit comment
    public function update(Request $request, $id)
    {
        $comment = Comment::find($id);

        if (!$comment)
            return self::error('Comment not found', 404);

        $request->validate([
            'content' => 'sometimes|required|string',
            'status' => 'sometimes|in:pending,approved',
        ]);

        $comment->update($request->only(['content', 'status']));

        return self::success(new CommentResource($comment), 'Comment updated');
    }

    // Delete comment
    public function destroy($id)
    {
        $comment = Comment::find($id);

        if (!$comment)
            return self::error('Comment not found', 404);

        if ($comment->image) {
            Storage::disk('public')->delete($comment->image->path);
        }

        $comment->delete();

        return self::success(null, 'Comment deleted');
    }
}
