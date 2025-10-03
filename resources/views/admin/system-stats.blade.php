@extends('layouts.app')

@section('content')
<div class="row">
  <div class="col-12">
    <h2>System Statistics</h2>
    <p class="text-muted">Comprehensive system analytics and data insights</p>
  </div>
</div>

<div class="row mb-4">
  <div class="col-md-3">
    <div class="card bg-primary text-white">
      <div class="card-body text-center">
        <h5>Total Users</h5>
        <h3>{{ $userStats['total'] }}</h3>
        <small>Registered users</small>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card bg-danger text-white">
      <div class="card-body text-center">
        <h5>Administrators</h5>
        <h3>{{ $userStats['admins'] }}</h3>
        <small>Admin users</small>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card bg-success text-white">
      <div class="card-body text-center">
        <h5>Regular Users</h5>
        <h3>{{ $userStats['regular_users'] }}</h3>
        <small>Standard users</small>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card bg-info text-white">
      <div class="card-body text-center">
        <h5>New This Month</h5>
        <h3>{{ $userStats['new_this_month'] }}</h3>
        <small>Recent registrations</small>
      </div>
    </div>
  </div>
</div>

<div class="row mb-4">
  <div class="col-md-3">
    <div class="card bg-warning text-white">
      <div class="card-body text-center">
        <h5>Health Records</h5>
        <h3>{{ $healthStats['total_records'] }}</h3>
        <small>Total records</small>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card bg-secondary text-white">
      <div class="card-body text-center">
        <h5>Exercise Sessions</h5>
        <h3>{{ $healthStats['total_exercises'] }}</h3>
        <small>Total exercises</small>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card bg-dark text-white">
      <div class="card-body text-center">
        <h5>User Goals</h5>
        <h3>{{ $healthStats['total_goals'] }}</h3>
        <small>Goal sets</small>
      </div>
    </div>
  </div>
  <div class="col-md-3">
    <div class="card bg-light text-dark">
      <div class="card-body text-center">
        <h5>Notifications</h5>
        <h3>{{ $healthStats['total_notifications'] }}</h3>
        <small>Reminder notifications</small>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-8">
    <div class="card">
      <div class="card-header">
        <h5>Monthly Growth (Last 12 Months)</h5>
      </div>
      <div class="card-body">
        <canvas id="growthChart" width="400" height="200"></canvas>
      </div>
    </div>
  </div>
  
  <div class="col-md-4">
    <div class="card">
      <div class="card-header">
        <h5>System Health</h5>
      </div>
      <div class="card-body">
        <div class="mb-3">
          <div class="d-flex justify-content-between">
            <span>User Engagement</span>
            <span>{{ $userStats['total'] > 0 ? round(($healthStats['total_records'] / $userStats['total']) * 100, 1) : 0 }}%</span>
          </div>
          <div class="progress">
            <div class="progress-bar" style="width: {{ $userStats['total'] > 0 ? round(($healthStats['total_records'] / $userStats['total']) * 100, 1) : 0 }}%"></div>
          </div>
        </div>
        
        <div class="mb-3">
          <div class="d-flex justify-content-between">
            <span>Exercise Activity</span>
            <span>{{ $userStats['total'] > 0 ? round(($healthStats['total_exercises'] / $userStats['total']) * 100, 1) : 0 }}%</span>
          </div>
          <div class="progress">
            <div class="progress-bar bg-success" style="width: {{ $userStats['total'] > 0 ? round(($healthStats['total_exercises'] / $userStats['total']) * 100, 1) : 0 }}%"></div>
          </div>
        </div>
        
        <div class="mb-3">
          <div class="d-flex justify-content-between">
            <span>Goal Setting</span>
            <span>{{ $userStats['total'] > 0 ? round(($healthStats['total_goals'] / $userStats['total']) * 100, 1) : 0 }}%</span>
          </div>
          <div class="progress">
            <div class="progress-bar bg-info" style="width: {{ $userStats['total'] > 0 ? round(($healthStats['total_goals'] / $userStats['total']) * 100, 1) : 0 }}%"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row mt-4">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h5>Monthly Data Table</h5>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped">
            <thead>
              <tr>
                <th>Month</th>
                <th>New Users</th>
                <th>Health Records</th>
                <th>Growth Rate</th>
              </tr>
            </thead>
            <tbody>
              @foreach($monthlyGrowth as $month)
                <tr>
                  <td>{{ $month['month'] }}</td>
                  <td>{{ $month['users'] }}</td>
                  <td>{{ $month['health_records'] }}</td>
                  <td>
                    @if($loop->index > 0)
                      @php
                        $prevMonth = $monthlyGrowth[$loop->index - 1];
                        $growthRate = $prevMonth['users'] > 0 ? round((($month['users'] - $prevMonth['users']) / $prevMonth['users']) * 100, 1) : 0;
                      @endphp
                      <span class="badge bg-{{ $growthRate >= 0 ? 'success' : 'danger' }}">
                        {{ $growthRate >= 0 ? '+' : '' }}{{ $growthRate }}%
                      </span>
                    @else
                      <span class="text-muted">-</span>
                    @endif
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
// Monthly Growth Chart
const ctx = document.getElementById('growthChart').getContext('2d');
const growthChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: {!! json_encode(array_column($monthlyGrowth, 'month')) !!},
        datasets: [{
            label: 'New Users',
            data: {!! json_encode(array_column($monthlyGrowth, 'users')) !!},
            borderColor: 'rgb(75, 192, 192)',
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            tension: 0.1
        }, {
            label: 'Health Records',
            data: {!! json_encode(array_column($monthlyGrowth, 'health_records')) !!},
            borderColor: 'rgb(255, 99, 132)',
            backgroundColor: 'rgba(255, 99, 132, 0.2)',
            tension: 0.1
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>
@endpush
