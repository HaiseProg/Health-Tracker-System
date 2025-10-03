@extends('layouts.app')

@section('content')
<div class="row">
  <div class="col-md-8">
    <div class="card mb-3">
      <div class="card-body">
        <h5>Exercise Log</h5>
        
        <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addExerciseModal">
          Add Exercise
        </button>
        
        @if($todayExercises->count() > 0)
          <h6>Today's Exercises</h6>
          <div class="table-responsive">
            <table class="table table-sm">
              <thead>
                <tr>
                  <th>Type</th>
                  <th>Duration</th>
                  <th>Calories</th>
                  <th>Notes</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @foreach($todayExercises as $exercise)
                  <tr>
                    <td>{{ $exercise->exercise_type }}</td>
                    <td>{{ $exercise->duration_minutes }} min</td>
                    <td>{{ $exercise->calories_burned }}</td>
                    <td>{{ $exercise->notes }}</td>
                    <td>
                      <form method="POST" action="{{ route('exercises.destroy', $exercise) }}" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this exercise?')">Delete</button>
                      </form>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @else
          <p class="text-muted">No exercises logged today.</p>
        @endif
        
        @if($weeklyExercises->count() > 0)
          <h6 class="mt-4">Weekly Exercise History</h6>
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
                @foreach($weeklyExercises as $exercise)
                  <tr>
                    <td>{{ $exercise->exercise_date->format('M d') }}</td>
                    <td>{{ $exercise->exercise_type }}</td>
                    <td>{{ $exercise->duration_minutes }} min</td>
                    <td>{{ $exercise->calories_burned }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </div>
    </div>
  </div>
  
  <div class="col-md-4">
    <div class="card">
      <div class="card-body">
        <h6>Weekly Summary</h6>
        <p><strong>Total Sessions:</strong> {{ $weeklyTotals['total_sessions'] }}</p>
        <p><strong>Total Duration:</strong> {{ $weeklyTotals['total_duration'] }} minutes</p>
        <p><strong>Total Calories Burned:</strong> {{ $weeklyTotals['total_calories'] }}</p>
        
        @if($weeklyTotals['total_duration'] > 0)
          <p><strong>Average per Session:</strong> {{ round($weeklyTotals['total_duration'] / $weeklyTotals['total_sessions']) }} min</p>
        @endif
      </div>
    </div>
  </div>
</div>

<!-- Add Exercise Modal -->
<div class="modal fade" id="addExerciseModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" action="{{ route('exercises.store') }}" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Add Exercise</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label>Date</label>
          <input type="date" name="exercise_date" class="form-control" value="{{ \Carbon\Carbon::today()->toDateString() }}" required>
        </div>
        <div class="mb-3">
          <label>Exercise Type</label>
          <select name="exercise_type" class="form-control" required>
            <option value="">Select exercise type</option>
            <option value="Running">Running</option>
            <option value="Walking">Walking</option>
            <option value="Weight Training">Weight Training</option>
            <option value="Yoga">Yoga</option>
            <option value="Swimming">Swimming</option>
            <option value="Cycling">Cycling</option>
            <option value="Cardio">Cardio</option>
            <option value="Other">Other</option>
          </select>
        </div>
        <div class="mb-3">
          <label>Duration (minutes)</label>
          <input type="number" name="duration_minutes" class="form-control" min="1" required>
        </div>
        <div class="mb-3">
          <label>Calories Burned</label>
          <input type="number" name="calories_burned" class="form-control" min="0">
        </div>
        <div class="mb-3">
          <label>Notes</label>
          <textarea name="notes" class="form-control" rows="3"></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary">Save Exercise</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </form>
  </div>
</div>
@endsection
