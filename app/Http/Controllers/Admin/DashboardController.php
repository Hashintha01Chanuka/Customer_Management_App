<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Ticket;
use App\Models\Project;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Check if user is admin
        if (!Auth::check() || Auth::user()->email !== 'admin@vampior.com') {
            abort(403, 'Access denied. Admin only.');
        }

        $totalUsers = User::where('role', 'customer')->count();
        $openTickets = Ticket::where('status', 'Open')->count();
        $ongoingProjects = Project::where('status', 'Ongoing')->count();

        return view('admin.dashboard', compact('totalUsers', 'openTickets', 'ongoingProjects'));
    }
}
