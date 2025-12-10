<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $posts = Post::whereIn('user_id', $user->following()->pluck('users.id'))
            ->orWhere('user_id', $user->id)
            ->latest()
            ->paginate(10);

        return view('user.dashboard', compact('posts'));
    }
}
