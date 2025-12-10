<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;  // ← ADD THIS LINE
use App\Models\Comment;
use Illuminate\Http\Request;

class AdminCommentController extends Controller
{
    public function index()
    {
        $comments = Comment::with(['user', 'post'])
            ->latest()
            ->paginate(20);
        
        return view('admin.Mcomment', compact('comments'));
    }

    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);
        $comment->delete();

        return back()->with('success', 'Comment deleted successfully');
    }
}