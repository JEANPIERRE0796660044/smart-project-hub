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

    <div class="card mt-4">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <div class="text-muted small">My Attendance (Today)</div>
                    @php
                        $myAtt = \App\Modules\Attendance\Models\AttendanceRecord::where('user_id', auth()->id())->whereDate('date', now()->toDateString())->first();
                    @endphp
                    @if($myAtt && $myAtt->clock_in)
                        <div class="fs-4 fw-bold text-success">
                            <i class="bi bi-check-circle"></i> {{ $myAtt->clock_in->format('H:i') }}
                            @if($myAtt->clock_out) · {{ $myAtt->clock_out->format('H:i') }} @endif
                        </div>
                    @else
                        <div class="fs-4 fw-bold text-muted">Ntabwo winjiye</div>
                    @endif
                </div>
                <a href="{{ route('attendance.my') }}" class="btn btn-outline-primary">Reba Attendance Yose</a>
            </div>
        </div>
    </div>
</div>
@endsection