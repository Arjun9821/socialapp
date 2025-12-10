<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;

use App\Models\User;
use App\Models\Follow;
use Illuminate\Http\Request;
class FollowController extends Controller
{
    public function store(Request $request)
    {
        $userToFollow = User::findOrFail($request->user_id);
        
        if (auth()->id() === $userToFollow->id) {
            return back()->with('error', 'You cannot follow yourself');
        }

        auth()->user()->follow($userToFollow->id);

        return back()->with('success', 'User followed successfully');
    }

    public function destroy(Request $request)
    {
        auth()->user()->unfollow($request->user_id);
        return back()->with('success', 'User unfollowed successfully');
    }
}
