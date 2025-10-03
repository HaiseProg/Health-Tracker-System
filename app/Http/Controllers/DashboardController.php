<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HealthRecord;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // today's date
        $today = Carbon::today()->toDateString();

        // get today's record or null
        $todayRecord = $user->healthRecords()->where('record_date', $today)->first();

        // basic stats for dashboard (today's numbers or zeros)
        $stats = [
            'steps' => $todayRecord ? $todayRecord->steps : 0,
            'calories' => $todayRecord ? $todayRecord->calories : 0,
            'water_glasses' => $todayRecord ? $todayRecord->water_glasses : 0,
            'sleep_hours' => $todayRecord ? $todayRecord->sleep_hours : 0.0,
        ];

        // weekly summary (last 7 days)
        $from = Carbon::today()->subDays(6)->toDateString();
        $weekly = $user->healthRecords()
            ->whereBetween('record_date', [$from, $today])
            ->orderBy('record_date')
            ->get(['record_date','steps','calories','water_glasses','sleep_hours']);

        // Get today's exercises
        $todayExercises = $user->exerciseRoutines()->where('exercise_date', $today)->get();
        
        // Get active notifications
        $activeNotifications = $user->notifications()->where('is_active', true)->get();

        return view('dashboard', compact('user', 'stats', 'weekly', 'todayRecord', 'todayExercises', 'activeNotifications'));
    }

    public function storeRecord(Request $request)
    {
        $data = $request->validate([
            'record_date' => 'required|date',
            'steps' => 'nullable|integer|min:0',
            'calories' => 'nullable|integer|min:0',
            'water_glasses' => 'nullable|integer|min:0',
            'sleep_hours' => 'nullable|numeric|min:0',
        ]);

        $user = Auth::user();

        $record = $user->healthRecords()->updateOrCreate(
            ['record_date' => $data['record_date']],
            [
                'steps' => $data['steps'] ?? 0,
                'calories' => $data['calories'] ?? 0,
                'water_glasses' => $data['water_glasses'] ?? 0,
                'sleep_hours' => $data['sleep_hours'] ?? 0.0,
            ]
        );

        return redirect()->route('dashboard')->with('success', 'Record saved.');
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'height' => 'nullable|numeric|min:50|max:300',
            'weight' => 'nullable|numeric|min:20|max:500',
        ]);

        $user = Auth::user();
        $user->update($data);

        return redirect()->route('dashboard')->with('success', 'Profile updated successfully!');
    }
}
