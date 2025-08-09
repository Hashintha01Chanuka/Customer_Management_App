<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminUserController extends Controller
{
    private function checkAdmin()
    {
        if (!Auth::check() || Auth::user()->email !== 'admin@vampior.com') {
            abort(403, 'Access denied. Admin only.');
        }
    }

    public function index()
    {
        $this->checkAdmin();

        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    public function destroy(User $user)
    {
        $this->checkAdmin();

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully');
    }
}
