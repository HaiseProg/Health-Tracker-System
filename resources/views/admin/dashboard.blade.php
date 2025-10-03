@extends('layouts.app')

@section('content')
<div class="row">
  <div class="col-12">
    <h2>Admin Dashboard</h2>
    <p class="text-muted">System overview and management</p>
  </div>
</div>

<div class="row mb-4">
  <div class="col-md-3">
    <div class="card bg-primary text-white">
      <div class="card-body">
        <h5 class="card-title">Total Users</h5>
        <h3>{{ $totalUsers }}</h3>
        <small>Registered users</small>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card bg-success text-white">
      <div class="card-body">
        <h5 class="card-title">Admins</h5>
        <h3>{{ $totalAdmins }}</h3>
        <small>System administrators</small>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card bg-info text-white">
      <div class="card-body">
        <h5 class="card-title">Health Records</h5>
        <h3>{{ $totalHealthRecords }}</h3>
        <small>Total records</small>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card bg-warning text-white">
      <div class="card-body">
        <h5 class="card-title">Exercises</h5>
        <h3>{{ $totalExercises }}</h3>
        <small>Exercise sessions</small>
      </div>
    </div>
  </div>
</div>

<div class="row mb-4">
  <div class="col-md-6">
    <div class="card">
      <div class="card-header">
        <h5>Weekly Activity</h5>
      </div>
      <div class="card-body">
        <p><strong>New Users:</strong> {{ $weeklyUsers }}</p>
        <p><strong>Health Records:</strong> {{ $weeklyHealthRecords }}</p>
        <p><strong>Exercise Sessions:</strong> {{ $weeklyExercises }}</p>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card">
      <div class="card-header">
        <h5>Quick Actions</h5>
      </div>
      <div class="card-body">
        <div class="d-grid gap-2">
          <a href="{{ route('admin.users') }}" class="btn btn-primary">Manage Users</a>
          <a href="{{ route('admin.stats') }}" class="btn btn-info">System Statistics</a>
          <a href="{{ route('admin.export') }}" class="btn btn-success" onclick="event.preventDefault(); document.getElementById('export-form').submit();">Export Data</a>
        </div>
        <form id="export-form" action="{{ route('admin.export') }}" method="POST" style="display: none;">
          @csrf
        </form>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-6">
    <div class="card">
      <div class="card-header">
        <h5>Recent Users</h5>
      </div>
      <div class="card-body">
        @if($recentUsers->count() > 0)
          <div class="table-responsive">
            <table class="table table-sm">
              <thead>
                <tr>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Role</th>
                  <th>Joined</th>
                </tr>
              </thead>
              <tbody>
                @foreach($recentUsers as $user)
                  <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                      <span class="badge bg-{{ $user->role === 'admin' ? 'danger' : 'primary' }}">
                        {{ ucfirst($user->role) }}
                      </span>
                    </td>
                    <td>{{ $user->created_at->format('M d, Y') }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @else
          <p class="text-muted">No users found.</p>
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
                  <th>User</th>
                  <th>Date</th>
                  <th>Steps</th>
                  <th>Calories</th>
                </tr>
              </thead>
              <tbody>
                @foreach($recentHealthRecords as $record)
                  <tr>
                    <td>{{ $record->user->name }}</td>
                    <td>{{ $record->record_date }}</td>
                    <td>{{ $record->steps }}</td>
                    <td>{{ $record->calories }}</td>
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
@endsection
