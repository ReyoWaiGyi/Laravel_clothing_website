<?php

namespace App\Http\Controllers;

use App\Models\User;
use Hash;
use Illuminate\Http\Request;

class userController extends Controller
{
    //

    public function showUser()
    {

        $users = User::all();
        return view('Backend.user', compact('users'), ['withSidebar' => true]);
    }

    public function edit(User $user)
    {
        return view('Backend.userEdit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        // Validate input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8',
        ]);

        $data = $request->only(['name', 'email']);

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        // Update the user
        $user->update($data);


        // Redirect back to users list with success message
        return redirect()->route('showUser')->with('success', 'User updated successfully!');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('showUser')->with('success', 'User deleted successfully!');
    }
}
