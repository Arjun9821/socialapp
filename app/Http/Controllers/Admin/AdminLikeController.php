<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\like;
class AdminLikeController extends Controller
{
    public function index()
    {
        $likes = \App\Models\Like::with(['user', 'post'])
            ->latest()
            ->paginate(20);
        
        return view('admin.Mlike', compact('likes'));
    }
}