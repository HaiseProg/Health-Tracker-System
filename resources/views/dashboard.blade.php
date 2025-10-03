@extends('layouts.app')

@section('content')
<div class="row">
  <div class="col-md-4">
    <div class="card mb-3">
      <div class="card-body">
        <h5>Hello, {{ $user->name }}</h5>
        
        @if($user->bmi)
          <div class="alert alert-info mb-2">
            <strong>BMI:</strong> {{ $user->bmi }} ({{ $user->bmi_category }})
          </div>
        @else
          <div class="alert alert-warning mb-2">
            <small>Add your height and weight to calculate BMI</small>
          </div>
        @endif
        
        <p class="mb-1"><strong>Steps Today</strong>: {{ $stats['steps'] }}</p>
        <p class="mb-1"><strong>Calories</strong>: {{ $stats['calories'] }}</p>
        <p class="mb-1"><strong>Water (glasses)</strong>: {{ $stats['water_glasses'] }}</p>
        <p class="mb-1"><strong>Sleep (hrs)</strong>: {{ $stats['sleep_hours'] }}</p>
        
        @if($todayExercises->count() > 0)
          <p class="mb-1"><strong>Exercises Today</strong>: {{ $todayExercises->count() }} sessions</p>
        @endif
        
        <hr>
        <div class="d-grid gap-2">
          <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addRecordModal">Add / Edit Record</button>
          <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#profileModal">Update Profile</button>
          <a href="{{ route('goals') }}" class="btn btn-sm btn-outline-success">Goals & Reports</a>
          <a href="{{ route('exercises') }}" class="btn btn-sm btn-outline-warning">Exercise Log</a>
          <a href="{{ route('notifications') }}" class="btn btn-sm btn-outline-info">Notifications</a>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <h6>Weekly Summary</h6>
        <ul class="list-group list-group-flush">
          @forelse($weekly as $day)
            <li class="list-group-item">
              <strong>{{ \Carbon\Carbon::parse($day->record_date)->format('M d') }}</strong>
              — Steps: {{ $day->steps }}, Sleep: {{ $day->sleep_hours }}h
            </li>
          @empty
            <li class="list-group-item">No records yet for the week.</li>
          @endforelse
        </ul>
      </div>
    </div>
  </div>

  <div class="col-md-8">
    <div class="card mb-3">
      <div class="card-body">
        <h5>Weekly Charts</h5>
        <canvas id="stepsChart" height="120"></canvas>
      </div>
    </div>
  </div>
</div>

<!-- Add Record Modal -->
<div class="modal fade" id="addRecordModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" action="{{ route('record.store') }}" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Add / Update Record</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label>Date</label>
          <input type="date" name="record_date" class="form-control" value="{{ old('record_date', \Carbon\Carbon::today()->toDateString()) }}" required>
        </div>
        <div class="mb-3">
          <label>Steps</label>
          <input type="number" name="steps" class="form-control" value="{{ old('steps', $todayRecord->steps ?? 0) }}">
        </div>
        <div class="mb-3">
          <label>Calories</label>
          <input type="number" name="calories" class="form-control" value="{{ old('calories', $todayRecord->calories ?? 0) }}">
        </div>
        <div class="mb-3">
          <label>Water (glasses)</label>
          <input type="number" name="water_glasses" class="form-control" value="{{ old('water_glasses', $todayRecord->water_glasses ?? 0) }}">
        </div>
        <div class="mb-3">
          <label>Sleep hours</label>
          <input type="number" step="0.25" name="sleep_hours" class="form-control" value="{{ old('sleep_hours', $todayRecord->sleep_hours ?? 0) }}">
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary">Save</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </form>
  </div>
</div>

<!-- Profile Update Modal -->
<div class="modal fade" id="profileModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" action="{{ route('profile.update') }}" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Update Profile</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label>Height (cm)</label>
          <input type="number" name="height" class="form-control" value="{{ old('height', $user->height) }}" step="0.1" min="50" max="300">
        </div>
        <div class="mb-3">
          <label>Weight (kg)</label>
          <input type="number" name="weight" class="form-control" value="{{ old('weight', $user->weight) }}" step="0.1" min="20" max="500">
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary">Save</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </form>
  </div>
</div>

<!-- Active Notifications -->
@if($activeNotifications->count() > 0)
<div class="row mt-3">
  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <h6>Active Reminders</h6>
        @foreach($activeNotifications as $notification)
          <div class="alert alert-{{ $notification->type === 'hydration' ? 'info' : ($notification->type === 'exercise' ? 'warning' : 'success') }} mb-2">
            <strong>{{ $notification->title }}</strong><br>
            <small>{{ $notification->message }}</small>
            @if($notification->reminder_time)
              <br><small class="text-muted">Reminder: {{ $notification->reminder_time }}</small>
            @endif
          </div>
        @endforeach
      </div>
    </div>
  </div>
</div>
@endif

@endsection

@push('scripts')
<script>
  const weekly = @json($weekly->map(fn($d)=>[
      'date' => $d->record_date,
      'steps' => $d->steps
  ]));

  const labels = weekly.map(w => new Date(w.date).toLocaleDateString());
  const stepsData = weekly.map(w => w.steps);

  const ctx = document.getElementById('stepsChart').getContext('2d');
  new Chart(ctx, {
      type: 'line',
      data: {
          labels,
          datasets: [{
              label: 'Steps',
              data: stepsData,
              tension: 0.3,
              fill: false,
          }]
      },
      options: {
          responsive: true,
      }
  });
</script>
@endpush