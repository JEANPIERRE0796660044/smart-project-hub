@extends('layouts.app')
@section('title', 'Dashboard â€” SPH')
@section('content')
<div class="p-3 p-md-4">
    <h2 class="mb-4">Welcome, {{ auth()->user()->name }} ðŸ‘‹</h2>
    <div class="row g-3">
        <div class="col-12 col-md-4"><div class="card p-3"><div class="text-muted small">Projects</div><div class="fs-2 fw-bold">{{ \App\Modules\ProjectManagement\Models\Project::count() }}</div></div></div>
        <div class="col-12 col-md-4"><div class="card p-3"><div class="text-muted small">Tasks</div><div class="fs-2 fw-bold">{{ \App\Modules\TaskManagement\Models\Task::count() }}</div></div></div>
        <div class="col-12 col-md-4"><div class="card p-3"><div class="text-muted small">Tasks Done</div><div class="fs-2 fw-bold">{{ \App\Modules\TaskManagement\Models\Task::where('status', 'done')->count() }}</div></div></div>
    </div>
</div>
@endsection