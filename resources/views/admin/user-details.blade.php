@extends('layouts.app')

@section('content')
<div class="row">
  <div class="col-12">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h2>User Details: {{ $user->name }}</h2>
        <p class="text-muted">{{ $user->email }}</p>
      </div>
      <div>
        <a href="{{ route('admin.users') }}" class="btn btn-secondary">← Back to Users</a>
      </div>
    </div>
  </div>
</div>

<div class="row mb-4">
  <div class="col-md-3">
    <div class="card bg-primary text-white">
      <div class="card-body text-center">
        <h5>Health Records</h5>
        <h3>{{ $totalHealthRecords }}</h3>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card bg-success text-white">
      <div class="card-body text-center">
        <h5>Exercises</h5>
        <h3>{{ $totalExercises }}</h3>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card bg-info text-white">
      <div class="card-body text-center">
        <h5>Notifications</h5>
        <h3>{{ $totalNotifications }}</h3>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card bg-warning text-white">
      <div class="card-body text-center">
        <h5>BMI</h5>
        <h3>{{ $user->bmi ?? 'N/A' }}</h3>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-6">
    <div class="card">
      <div class="card-header">
        <h5>User Information</h5>
      </div>
      <div class="card-body">
        <table class="table table-borderless">
          <tr>
            <td><strong>Name:</strong></td>
            <td>{{ $user->name }}</td>
          </tr>
          <tr>
            <td><strong>Email:</strong></td>
            <td>{{ $user->email }}</td>
          </tr>
          <tr>
            <td><strong>Role:</strong></td>
            <td>
              <span class="badge bg-{{ $user->role === 'admin' ? 'danger' : 'primary' }}">
                {{ ucfirst($user->role) }}
              </span>
            </td>
          </tr>
          <tr>
            <td><strong>Height:</strong></td>
            <td>{{ $user->height ? $user->height . ' cm' : 'Not set' }}</td>
          </tr>
          <tr>
            <td><strong>Weight:</strong></td>
            <td>{{ $user->weight ? $user->weight . ' kg' : 'Not set' }}</td>
          </tr>
          <tr>
            <td><strong>BMI Category:</strong></td>
            <td>{{ $user->bmi_category ?? 'Not calculated' }}</td>
          </tr>
          <tr>
            <td><strong>Joined:</strong></td>
            <td>{{ $user->created_at->format('M d, Y H:i') }}</td>
          </tr>
          <tr>
            <td><strong>Last Updated:</strong></td>
            <td>{{ $user->updated_at->format('M d, Y H:i') }}</td>
          </tr>
        </table>
        
        @if($user->id !== auth()->id())
          <hr>
          <form method="POST" action="{{ route('admin.users.update-role', $user) }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
              <label class="form-label">Change Role</label>
              <select name="role" class="form-select">
                <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
                <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
              </select>
            </div>
            <button type="submit" class="btn btn-primary">Update Role</button>
          </form>
        @endif
      </div>
    </div>
  </div>
  
  <div class="col-md-6">
    <div class="card">
      <div class="card-header">
        <h5>Recent Health Records</h5>
      </div>
      <div class="card-body">
        @if($recentHealthRecords->count() > 0)
          <div class="table-responsive">
            <table class="table table-sm">
              <thead>
                <tr>
                  <th>Date</th>
                  <th>Steps</th>
                  <th>Calories</th>
                  <th>Water</th>
                  <th>Sleep</th>
                </tr>
              </thead>
              <tbody>
                @foreach($recentHealthRecords as $record)
                  <tr>
                    <td>{{ $record->record_date }}</td>
                    <td>{{ $record->steps }}</td>
                    <td>{{ $record->calories }}</td>
                    <td>{{ $record->water_glasses }}</td>
                    <td>{{ $record->sleep_hours }}h</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @else
          <p class="text-muted">No health records found.</p>
        @endif
      </div>
    </div>
  </div>
</div>

<div class="row mt-4">
  <div class="col-md-6">
    <div class="card">
      <div class="card-header">
        <h5>Recent Exercises</h5>
      </div>
      <div class="card-body">
        @if($recentExercises->count() > 0)
          <div class="table-responsive">
            <table class="table table-sm">
              <thead>
                <tr>
                  <th>Date</th>
                  <th>Type</th>
                  <th>Duration</th>
                  <th>Calories</th>
                </tr>
              </thead>
              <tbody>
                @foreach($recentExercises as $exercise)
                  <tr>
                    <td>{{ $exercise->exercise_date }}</td>
                    <td>{{ $exercise->exercise_type }}</td>
                    <td>{{ $exercise->duration_minutes }} min</td>
                    <td>{{ $exercise->calories_burned }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @else
          <p class="text-muted">No exercises found.</p>
        @endif
      </div>
    </div>
  </div>
  
  <div class="col-md-6">
    <div class="card">
      <div class="card-header">
        <h5>User Goals</h5>
      </div>
      <div class="card-body">
        @if($user->goal)
          <table class="table table-borderless">
            <tr>
              <td><strong>Steps Goal:</strong></td>
              <td>{{ $user->goal->steps_goal }}</td>
            </tr>
            <tr>
              <td><strong>Calories Goal:</strong></td>
              <td>{{ $user->goal->calories_goal }}</td>
            </tr>
            <tr>
              <td><strong>Water Goal:</strong></td>
              <td>{{ $user->goal->water_goal }} glasses</td>
            </tr>
            <tr>
              <td><strong>Sleep Goal:</strong></td>
              <td>{{ $user->goal->sleep_goal }} hours</td>
            </tr>
          </table>
        @else
          <p class="text-muted">No goals set.</p>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection
