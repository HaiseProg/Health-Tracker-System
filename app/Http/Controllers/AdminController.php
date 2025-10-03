<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\HealthRecord;
use App\Models\ExerciseRoutine;
use App\Models\Goal;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function dashboard()
    {
        // System statistics
        $totalUsers = User::count();
        $totalAdmins = User::where('role', 'admin')->count();
        $totalHealthRecords = HealthRecord::count();
        $totalExercises = ExerciseRoutine::count();
        $totalGoals = Goal::count();
        $totalNotifications = Notification::count();

        // Recent activity
        $recentUsers = User::latest()->take(5)->get();
        $recentHealthRecords = HealthRecord::with('user')->latest()->take(5)->get();

        // Weekly statistics
        $weekStart = Carbon::now()->startOfWeek();
        $weekEnd = Carbon::now()->endOfWeek();
        
        $weeklyUsers = User::whereBetween('created_at', [$weekStart, $weekEnd])->count();
        $weeklyHealthRecords = HealthRecord::whereBetween('created_at', [$weekStart, $weekEnd])->count();
        $weeklyExercises = ExerciseRoutine::whereBetween('created_at', [$weekStart, $weekEnd])->count();

        return view('admin.dashboard', compact(
            'totalUsers', 'totalAdmins', 'totalHealthRecords', 'totalExercises', 
            'totalGoals', 'totalNotifications', 'recentUsers', 'recentHealthRecords',
            'weeklyUsers', 'weeklyHealthRecords', 'weeklyExercises'
        ));
    }

    public function users()
    {
        $users = User::with(['healthRecords', 'exerciseRoutines', 'goal'])
            ->paginate(15);
        
        return view('admin.users', compact('users'));
    }

    public function userDetails(User $user)
    {
        $user->load(['healthRecords', 'exerciseRoutines', 'goal', 'notifications']);
        
        // Get user statistics
        $totalHealthRecords = $user->healthRecords()->count();
        $totalExercises = $user->exerciseRoutines()->count();
        $totalNotifications = $user->notifications()->count();
        
        // Recent activity
        $recentHealthRecords = $user->healthRecords()->latest()->take(5)->get();
        $recentExercises = $user->exerciseRoutines()->latest()->take(5)->get();
        
        return view('admin.user-details', compact(
            'user', 'totalHealthRecords', 'totalExercises', 'totalNotifications',
            'recentHealthRecords', 'recentExercises'
        ));
    }

    public function updateUserRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:user,admin'
        ]);

        $user->update(['role' => $request->role]);

        return redirect()->back()->with('success', 'User role updated successfully.');
    }

    public function deleteUser(User $user)
    {
        // Prevent admin from deleting themselves
        if ($user->id === Auth::id()) {
            return redirect()->back()->with('error', 'You cannot delete your own account.');
        }

        $user->delete();
        return redirect()->route('admin.users')->with('success', 'User deleted successfully.');
    }

    public function systemStats()
    {
        // User statistics
        $userStats = [
            'total' => User::count(),
            'admins' => User::where('role', 'admin')->count(),
            'regular_users' => User::where('role', 'user')->count(),
            'new_this_month' => User::whereMonth('created_at', Carbon::now()->month)->count(),
        ];

        // Health data statistics
        $healthStats = [
            'total_records' => HealthRecord::count(),
            'total_exercises' => ExerciseRoutine::count(),
            'total_goals' => Goal::count(),
            'total_notifications' => Notification::count(),
        ];

        // Monthly growth
        $monthlyGrowth = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthlyGrowth[] = [
                'month' => $date->format('M Y'),
                'users' => User::whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)->count(),
                'health_records' => HealthRecord::whereYear('created_at', $date->year)
                    ->whereMonth('created_at', $date->month)->count(),
            ];
        }

        return view('admin.system-stats', compact('userStats', 'healthStats', 'monthlyGrowth'));
    }

    public function exportData()
    {
        // This would typically generate and download CSV/Excel files
        // For now, we'll just return a success message
        return redirect()->back()->with('success', 'Data export feature coming soon.');
    }
}