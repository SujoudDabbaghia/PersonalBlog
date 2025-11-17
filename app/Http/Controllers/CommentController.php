<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\CommentService;
use App\Http\Requests\CommentRequest;

class CommentController extends Controller
{
    protected $commentService;

    public function __construct(CommentService $commentService)
    {
        $this->commentService = $commentService;
        $this->middleware('auth');
    }

    public function store(CommentRequest $request)
    {
        $this->commentService->createComment($request->all());
        return redirect()->back();
    }

      public function destroy($id)
    {
        $this->commentService->deleteComment($id);

        return redirect()->back()->with('success', 'Comment deleted');
    }

   

}
