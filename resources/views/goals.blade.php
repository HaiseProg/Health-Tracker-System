@extends('layouts.app')

@section('content')
<div class="row">
  <div class="col-md-6">
    <div class="card mb-3">
      <div class="card-body">
        <h5>Set Goals</h5>
        <form method="POST" action="{{ route('goals.update') }}">
          @csrf
          <div class="mb-3">
            <label>Steps per day</label>
            <input type="number" name="steps_goal" value="{{ old('steps_goal', $goal->steps_goal ?? 10000) }}" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Calories per day</label>
            <input type="number" name="calories_goal" value="{{ old('calories_goal', $goal->calories_goal ?? 2000) }}" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Water (glasses) per day</label>
            <input type="number" name="water_goal" value="{{ old('water_goal', $goal->water_goal ?? 8) }}" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Sleep (hours) per day</label>
            <input type="number" step="0.25" name="sleep_goal" value="{{ old('sleep_goal', $goal->sleep_goal ?? 8) }}" class="form-control" required>
          </div>
          <button class="btn btn-primary">Save Goals</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <div class="card mb-3">
      <div class="card-body">
        <h5>Weekly Report (Averages)</h5>
        <p><strong>Average Steps:</strong> {{ $average['avg_steps'] }}</p>
        <p><strong>Average Calories:</strong> {{ $average['avg_calories'] }}</p>
        <p><strong>Average Water (glasses):</strong> {{ $average['avg_water'] }}</p>
        <p><strong>Average Sleep (hrs):</strong> {{ $average['avg_sleep'] }}</p>

        <a href="#" class="btn btn-outline-secondary btn-sm">Download PDF (optional)</a>
      </div>
    </div>
  </div>
</div>
@endsection
