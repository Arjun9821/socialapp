<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;  // ← ADD THIS for image deletion

class AdminPostController extends Controller
{
    public function index()
    {
        $posts = Post::with('user')->withCount(['likes', 'comments'])
            ->latest()
            ->paginate(20);
        
        return view('admin.Mpost', compact('posts'));
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        
        // Delete the image if it exists
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }
        
        $post->delete();

        return back()->with('success', 'Post deleted successfully');
    }
}