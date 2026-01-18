<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
  

    // List all users (except admin)
    public function index()
    {
        $users = User::where('role', 'user')
            ->orderBy('created_at', 'ASC')
            ->paginate(15);
            
        return view('users.index', compact('users'));
    }

    // Show user details
    public function show(User $user)
    {
        if ($user->role === 'admin') {
            abort(404);
        }
        
        // Get user orders
        $orders = $user->orders()
            ->latest()
            ->paginate(10);
            
        return view('users.show', compact('user', 'orders'));
    }

    // Update user (admin only)
    public function update(Request $request, User $user)
    {
        if ($user->role === 'admin') {
            abort(403, 'Cannot update admin user.');
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'status' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user->update($request->only(['name', 'email', 'phone', 'address', 'status']));

        return redirect()->route('users.show', $user)
            ->with('success', 'User updated successfully!');
    }

    // Delete user (admin only)
    public function destroy(User $user)
    {
        if ($user->role === 'admin') {
            abort(403, 'Cannot delete admin user.');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'User deleted successfully!');
    }
}