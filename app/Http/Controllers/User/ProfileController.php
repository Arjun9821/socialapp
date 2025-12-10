<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show($id)
    {
        $user = User::with(['posts', 'followers', 'following'])->findOrFail($id);
        $posts = $user->posts()->latest()->paginate(10);
        
        return view('user.profile', compact('user', 'posts'));
    }

    public function edit()
    {
        $user = auth()->user();
        return view('user.edit-profile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'bio' => 'nullable|string|max:500',
            'profile_picture' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('profile_picture')) {
            if ($user->profile_picture) {
                Storage::disk('public')->delete($user->profile_picture);
            }
            $validated['profile_picture'] = $request->file('profile_picture')
                ->store('profiles', 'public');
        }

        $user->update($validated);

        return redirect()->route('profile.show', $user->id)
            ->with('success', 'Profile updated successfully');
    }
}
