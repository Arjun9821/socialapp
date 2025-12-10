<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Post;
use App\Models\Comment;
use App\Models\Like; 
use Illuminate\Http\Request;

// app/Http/Controllers/Admin/AdminDashboardController.php
class AdminDashboardController extends Controller
{
   public function index()
{
    $dashboard= [
        'total_users' => User::count(),
        'total_posts' => Post::count(),
        'total_comments' => Comment::count(),
        'total_likes' => Like::count(), // ← Make sure this is here
    ];

    $recentUsers = User::latest()->take(5)->get();
    $recentPosts = Post::with('user')->withCount(['likes', 'comments'])->latest()->take(5)->get();

    return view('admin.dashboard', compact('dashboard', 'recentUsers', 'recentPosts'));
}
}