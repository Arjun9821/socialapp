<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;  // ← Controller FIRST
use App\Models\User; 
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::withCount(['posts', 'followers', 'following'])
            ->latest()
            ->paginate(20);
        
        return view('admin.Muser', compact('users'));
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return back()->with('success', 'User deleted successfully');
    }
}