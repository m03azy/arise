<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserManagementController extends Controller
{
    /**
     * Display list of all users
     */
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->paginate(20);
        
        $userStats = [
            'total' => User::count(),
            'admins' => User::where('role', 'admin')->count(),
            'topLeaders' => User::where('role', 'top-leader')->count(),
            'leaders' => User::where('role', 'leader')->count(),
            'treasurers' => User::where('role', 'treasurer')->count(),
            'members' => User::where('role', 'user')->count(),
        ];
        
        return view('admin.users.index', compact('users', 'userStats'));
    }
    
    /**
     * Update user role
     */
    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:user,leader,treasurer,top-leader,admin'
        ]);
        
        // Prevent self-demotion
        if ($user->id === auth()->id() && $request->role !== 'top-leader' && $request->role !== 'admin') {
            return redirect()->back()->with('error', 'You cannot change your own role.');
        }
        
        $oldRole = $user->role;
        $user->role = $request->role;
        $user->save();
        
        return redirect()->back()->with('success', "User role updated from {$oldRole} to {$request->role}.");
    }
    
    /**
     * Delete user
     */
    public function destroy(User $user)
    {
        // Prevent self-deletion
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'You cannot delete your own account.');
        }
        
        $user->delete();
        
        return redirect()->back()->with('success', 'User deleted successfully.');
    }
}
