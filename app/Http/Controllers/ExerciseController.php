<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ExerciseRoutine;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ExerciseController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Get today's exercises
        $today = Carbon::today()->toDateString();
        $todayExercises = $user->exerciseRoutines()->where('exercise_date', $today)->get();
        
        // Get weekly exercises
        $from = Carbon::today()->subDays(6)->toDateString();
        $weeklyExercises = $user->exerciseRoutines()
            ->whereBetween('exercise_date', [$from, $today])
            ->orderBy('exercise_date', 'desc')
            ->get();
        
        // Calculate weekly totals
        $weeklyTotals = [
            'total_duration' => $weeklyExercises->sum('duration_minutes'),
            'total_calories' => $weeklyExercises->sum('calories_burned'),
            'total_sessions' => $weeklyExercises->count(),
        ];
        
        return view('exercises', compact('todayExercises', 'weeklyExercises', 'weeklyTotals'));
    }
    
    public function store(Request $request)
    {
        $data = $request->validate([
            'exercise_date' => 'required|date',
            'exercise_type' => 'required|string|max:255',
            'duration_minutes' => 'required|integer|min:1',
            'calories_burned' => 'nullable|integer|min:0',
            'notes' => 'nullable|string',
        ]);
        
        $user = Auth::user();
        $data['user_id'] = $user->id;
        
        ExerciseRoutine::create($data);
        
        return redirect()->route('exercises')->with('success', 'Exercise logged successfully!');
    }
    
    public function destroy(ExerciseRoutine $exercise)
    {
        $exercise->delete();
        return redirect()->route('exercises')->with('success', 'Exercise deleted successfully!');
    }
}
