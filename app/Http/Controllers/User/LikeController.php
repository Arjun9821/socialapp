<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Like;
use App\Models\User;
use App\Models\Post;  
use Illuminate\Http\Request; 
class LikeController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'post_id' => 'required|exists:posts,id',
        ]);

        $like = Like::where('user_id', auth()->id())
            ->where('post_id', $validated['post_id'])
            ->first();

        if ($like) {
            $like->delete();
            return response()->json(['liked' => false, 'count' => Post::find($validated['post_id'])->likesCount()]);
        }

        Like::create([
            'user_id' => auth()->id(),
            'post_id' => $validated['post_id'],
        ]);

        return response()->json(['liked' => true, 'count' => Post::find($validated['post_id'])->likesCount()]);
    }
}