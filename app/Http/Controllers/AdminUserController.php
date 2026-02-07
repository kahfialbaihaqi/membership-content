<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'user')->get();
        return view('user.index', compact('users'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'membership_type' => 'required|in:A,B,C',
        ]);

        $user->update([
            'membership_type' => $request->membership_type
        ]);

        return redirect()->back()->with('success', 'Membership updated');
    }
}
