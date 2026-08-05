<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'activitiesCount' => Activity::count(),
            'reservationsCount' => Reservation::count(),
            'usersCount' => User::where('role', 'user')->count(),
            'pendingReservations' => Reservation::where('status', 'pending')->count(),
            'recentReservations' => Reservation::with(['user', 'activity', 'schedule'])
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}
