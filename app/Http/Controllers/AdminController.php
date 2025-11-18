<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::count();
        $totalAdmin = User::where('role', 'admin')->count();
        $totalGuru = User::where('role', 'guru')->count();
        $totalMurid = User::where('role', 'murid')->count();
        
        return view('admin.dashboard', compact(
            'totalUsers', 'totalAdmin', 'totalGuru', 'totalMurid'
        ));
    }

    public function users()
    {
        $users = User::whereIn('role', ['guru', 'murid'])->paginate(10);
        return view('admin.users', compact('users'));
    }

    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:guru,murid'
        ]);

        $user->update(['role' => $request->role]);

        return redirect()->back()->with('success', 'Role berhasil diupdate!');
    }

    public function deleteUser(User $user)
    {
        if ($user->role === 'admin') {
            return redirect()->back()->with('error', 'Tidak dapat menghapus admin!');
        }

        $user->delete();
        return redirect()->back()->with('success', 'User berhasil dihapus!');
    }
}