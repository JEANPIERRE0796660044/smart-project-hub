@extends('layouts.app')

@section('title', 'Attendance — SPH')

@section('content')
<div class="p-3 p-md-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <h2 class="mb-0">Attendance</h2>
        <div class="d-flex gap-2">
            @if(!$myToday || !$myToday->clock_in)
                <form method="POST" action="{{ route('attendance.clock-in') }}">
                    @csrf
                    <button class="btn btn-success"><i class="bi bi-box-arrow-in-right"></i> Clock In</button>
                </form>
            @elseif(!$myToday->clock_out)
                <form method="POST" action="{{ route('attendance.clock-out') }}">
                    @csrf
                    <button class="btn btn-warning"><i class="bi bi-box-arrow-right"></i> Clock Out</button>
                </form>
            @else
                <span class="badge bg-success fs-6"><i class="bi bi-check-circle"></i> Clocked in: {{ $myToday->clock_in->format('H:i') }} · out: {{ $myToday->clock_out->format('H:i') }}</span>
            @endif
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4"><div class="card p-3"><div class="text-muted small">Present Today</div><div class="fs-2 fw-bold text-success">{{ $present }}</div></div></div>
        <div class="col-12 col-md-4"><div class="card p-3"><div class="text-muted small">Absent Today</div><div class="fs-2 fw-bold text-danger">{{ $absent }}</div></div></div>
        <div class="col-12 col-md-4"><div class="card p-3"><div class="text-muted small">On Leave Today</div><div class="fs-2 fw-bold text-warning">{{ $onLeave }}</div></div></div>
    </div>

    <div class="card">
        <div class="card-header bg-white"><h5 class="mb-0">Recent Attendance</h5></div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Date</th><th>User</th><th>Clock In</th><th>Clock Out</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($records as $r)
                    <tr>
                        <td>{{ $r->date->format('Y-m-d') }}</td>
                        <td>{{ $r->user->name ?? '—' }}</td>
                        <td>{{ $r->clock_in ? $r->clock_in->format('H:i') : '—' }}</td>
                        <td>{{ $r->clock_out ? $r->clock_out->format('H:i') : '—' }}</td>
                        <td>
                            @if($r->status === 'present')
                                <span class="badge bg-success">Present</span>
                            @elseif($r->status === 'absent')
                                <span class="badge bg-danger">Absent</span>
                            @elseif($r->status === 'leave')
                                <span class="badge bg-warning">Leave</span>
                            @elseif($r->status === 'late')
                                <span class="badge bg-info">Late</span>
                            @else
                                <span class="badge bg-secondary">{{ $r->status }}</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">No attendance records yet</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection