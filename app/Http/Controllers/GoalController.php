<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Goal;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class GoalController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $goal = $user->goal;
        if (!$goal) {
            $goal = Goal::create(['user_id' => $user->id]);
        }

        // Generate a simple weekly/monthly report
        $today = Carbon::today();
        $startWeek = $today->copy()->subDays(6)->toDateString();
        $weekly = $user->healthRecords()
            ->whereBetween('record_date', [$startWeek, $today->toDateString()])
            ->get();

        $average = [
            'avg_steps' => round($weekly->avg('steps') ?? 0),
            'avg_calories' => round($weekly->avg('calories') ?? 0),
            'avg_water' => round($weekly->avg('water_glasses') ?? 0),
            'avg_sleep' => round($weekly->avg('sleep_hours') ?? 0, 2),
        ];

        return view('goals', compact('goal', 'average'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'steps_goal' => 'required|integer|min:0',
            'calories_goal' => 'required|integer|min:0',
            'water_goal' => 'required|integer|min:0',
            'sleep_goal' => 'required|numeric|min:0',
        ]);

        $user = Auth::user();
        $goal = $user->goal;
        if (!$goal) {
            $goal = new Goal(['user_id' => $user->id]);
        }

        $goal->fill($data);
        $goal->save();

        return redirect()->route('goals')->with('success', 'Goals updated.');
    }
}
