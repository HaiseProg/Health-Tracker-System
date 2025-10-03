<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $notifications = $user->notifications()->orderBy('created_at', 'desc')->get();
        
        return view('notifications', compact('notifications'));
    }
    
    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => 'required|in:hydration,exercise,goal_reminder',
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'reminder_time' => 'nullable|date_format:H:i',
        ]);
        
        $user = Auth::user();
        $data['user_id'] = $user->id;
        
        Notification::create($data);
        
        return redirect()->route('notifications')->with('success', 'Notification created successfully!');
    }
    
    public function update(Request $request, Notification $notification)
    {
        $data = $request->validate([
            'is_active' => 'boolean',
            'reminder_time' => 'nullable|date_format:H:i',
        ]);
        
        $notification->update($data);
        
        return redirect()->route('notifications')->with('success', 'Notification updated successfully!');
    }
    
    public function destroy(Notification $notification)
    {
        $notification->delete();
        return redirect()->route('notifications')->with('success', 'Notification deleted successfully!');
    }
}
