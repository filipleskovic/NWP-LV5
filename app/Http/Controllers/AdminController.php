<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index() {
        $users = User::all();
        return view('admin.index', compact('users'));
    }

    public function updateRole(User $user, Request $request) {
        $request->validate([
            'role' => 'required|in:Admin,Professor,Student'
        ]);

        $user->update(['role' => $request->role]);

        return back()->with('success', 'Role updated.');
    }
}
