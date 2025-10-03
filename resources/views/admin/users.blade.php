@extends('layouts.app')

@section('content')
<div class="row">
  <div class="col-12">
    <h2>User Management</h2>
    <p class="text-muted">Manage system users and their roles</p>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5>All Users</h5>
        <span class="badge bg-primary">{{ $users->total() }} total users</span>
      </div>
      <div class="card-body">
        @if($users->count() > 0)
          <div class="table-responsive">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Role</th>
                  <th>Health Records</th>
                  <th>Exercises</th>
                  <th>Joined</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                @foreach($users as $user)
                  <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                      <span class="badge bg-{{ $user->role === 'admin' ? 'danger' : 'primary' }}">
                        {{ ucfirst($user->role) }}
                      </span>
                    </td>
                    <td>{{ $user->health_records_count ?? 0 }}</td>
                    <td>{{ $user->exercise_routines_count ?? 0 }}</td>
                    <td>{{ $user->created_at->format('M d, Y') }}</td>
                    <td>
                      <div class="btn-group" role="group">
                        <a href="{{ route('admin.users.details', $user) }}" class="btn btn-sm btn-outline-info">View</a>
                        
                        @if($user->id !== auth()->id())
                          <form method="POST" action="{{ route('admin.users.update-role', $user) }}" class="d-inline">
                            @csrf
                            @method('PUT')
                            <select name="role" class="form-select form-select-sm" onchange="this.form.submit()">
                              <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
                              <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                          </form>
                          
                          <form method="POST" action="{{ route('admin.users.delete', $user) }}" class="d-inline" 
                                onsubmit="return confirm('Are you sure you want to delete this user? This action cannot be undone.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                          </form>
                        @else
                          <span class="text-muted small">Current User</span>
                        @endif
                      </div>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
          
          <!-- Pagination -->
          <div class="d-flex justify-content-center">
            {{ $users->links() }}
          </div>
        @else
          <p class="text-muted">No users found.</p>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection
