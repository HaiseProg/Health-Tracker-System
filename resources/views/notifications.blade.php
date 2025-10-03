@extends('layouts.app')

@section('content')
<div class="row">
  <div class="col-md-8">
    <div class="card mb-3">
      <div class="card-body">
        <h5>Reminders & Notifications</h5>
        
        <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addNotificationModal">
          Add Reminder
        </button>
        
        @if($notifications->count() > 0)
          <div class="table-responsive">
            <table class="table">
              <thead>
                <tr>
                  <th>Type</th>
                  <th>Title</th>
                  <th>Message</th>
                  <th>Reminder Time</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                @foreach($notifications as $notification)
                  <tr>
                    <td>
                      <span class="badge bg-{{ $notification->type === 'hydration' ? 'info' : ($notification->type === 'exercise' ? 'warning' : 'success') }}">
                        {{ ucfirst($notification->type) }}
                      </span>
                    </td>
                    <td>{{ $notification->title }}</td>
                    <td>{{ Str::limit($notification->message, 50) }}</td>
                    <td>{{ $notification->reminder_time ? $notification->reminder_time : 'N/A' }}</td>
                    <td>
                      <span class="badge bg-{{ $notification->is_active ? 'success' : 'secondary' }}">
                        {{ $notification->is_active ? 'Active' : 'Inactive' }}
                      </span>
                    </td>
                    <td>
                      <form method="POST" action="{{ route('notifications.update', $notification) }}" class="d-inline">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="is_active" value="{{ $notification->is_active ? 0 : 1 }}">
                        <button class="btn btn-sm btn-outline-{{ $notification->is_active ? 'warning' : 'success' }}">
                          {{ $notification->is_active ? 'Deactivate' : 'Activate' }}
                        </button>
                      </form>
                      <form method="POST" action="{{ route('notifications.destroy', $notification) }}" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this notification?')">Delete</button>
                      </form>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @else
          <p class="text-muted">No notifications set up yet.</p>
        @endif
      </div>
    </div>
  </div>
  
  <div class="col-md-4">
    <div class="card">
      <div class="card-body">
        <h6>Quick Setup</h6>
        <p>Set up common reminders:</p>
        
        <div class="d-grid gap-2">
          <button class="btn btn-outline-info btn-sm" onclick="setupHydrationReminder()">
            Hydration Reminder
          </button>
          <button class="btn btn-outline-warning btn-sm" onclick="setupExerciseReminder()">
            Exercise Reminder
          </button>
          <button class="btn btn-outline-success btn-sm" onclick="setupGoalReminder()">
            Goal Check Reminder
          </button>
        </div>
        
        <hr>
        <h6>Tips</h6>
        <ul class="small">
          <li>Set hydration reminders every 2-3 hours</li>
          <li>Schedule exercise reminders for your preferred workout time</li>
          <li>Use goal reminders to track your progress weekly</li>
        </ul>
      </div>
    </div>
  </div>
</div>

<!-- Add Notification Modal -->
<div class="modal fade" id="addNotificationModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" action="{{ route('notifications.store') }}" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Add Reminder</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label>Type</label>
          <select name="type" class="form-control" required>
            <option value="">Select type</option>
            <option value="hydration">Hydration</option>
            <option value="exercise">Exercise</option>
            <option value="goal_reminder">Goal Reminder</option>
          </select>
        </div>
        <div class="mb-3">
          <label>Title</label>
          <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Message</label>
          <textarea name="message" class="form-control" rows="3" required></textarea>
        </div>
        <div class="mb-3">
          <label>Reminder Time (optional)</label>
          <input type="time" name="reminder_time" class="form-control">
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary">Save Reminder</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </form>
  </div>
</div>

<script>
function setupHydrationReminder() {
  document.querySelector('select[name="type"]').value = 'hydration';
  document.querySelector('input[name="title"]').value = 'Stay Hydrated!';
  document.querySelector('textarea[name="message"]').value = 'Remember to drink water! Aim for 8 glasses per day.';
  document.querySelector('input[name="reminder_time"]').value = '10:00';
  document.getElementById('addNotificationModal').style.display = 'block';
}

function setupExerciseReminder() {
  document.querySelector('select[name="type"]').value = 'exercise';
  document.querySelector('input[name="title"]').value = 'Time to Exercise!';
  document.querySelector('textarea[name="message"]').value = 'Get moving! Even 30 minutes of exercise can make a difference.';
  document.querySelector('input[name="reminder_time"]').value = '18:00';
  document.getElementById('addNotificationModal').style.display = 'block';
}

function setupGoalReminder() {
  document.querySelector('select[name="type"]').value = 'goal_reminder';
  document.querySelector('input[name="title"]').value = 'Check Your Progress';
  document.querySelector('textarea[name="message"]').value = 'Review your weekly goals and track your progress!';
  document.querySelector('input[name="reminder_time"]').value = '20:00';
  document.getElementById('addNotificationModal').style.display = 'block';
}
</script>
@endsection
