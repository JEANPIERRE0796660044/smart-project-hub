@extends('layouts.app')

@section('title', 'My Attendance — SPH')

@section('content')
<div class="p-3 p-md-4">
    <h2 class="mb-4">My Attendance</h2>

    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <div class="text-muted small">Today ({{ now()->format('Y-m-d') }})</div>
                    @if($myToday && $myToday->clock_in)
                        <div class="fs-4 fw-bold text-success">
                            <i class="bi bi-check-circle"></i>
                            {{ $myToday->clock_in->format('H:i') }}
                            @if($myToday->clock_out)
                                · {{ $myToday->clock_out->format('H:i') }}
                            @endif
                        </div>
                        <div class="small text-muted">
                            @if($myToday->clock_out)
                                Urasohotse
                            @else
                                Uri ku kazi
                            @endif
                        </div>
                    @else
                        <div class="fs-4 fw-bold text-muted">Ntabwo winjiye</div>
                    @endif
                </div>
                <div>
                    @if(!$myToday || !$myToday->clock_in)
                        <form method="POST" action="{{ route('attendance.clock-in') }}">
                            @csrf
                            <button class="btn btn-success btn-lg"><i class="bi bi-box-arrow-in-right"></i> Clock In</button>
                        </form>
                    @elseif(!$myToday->clock_out)
                        <form method="POST" action="{{ route('attendance.clock-out') }}">
                            @csrf
                            <button class="btn btn-warning btn-lg"><i class="bi bi-box-arrow-right"></i> Clock Out</button>
                        </form>
                    @else
                        <span class="badge bg-success fs-6">Byarangiye kuri uyu munsi</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-white"><h5 class="mb-0">My History (30 days)</h5></div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Date</th><th>Clock In</th><th>Clock Out</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($myRecords as $r)
                    <tr>
                        <td>{{ $r->date->format('Y-m-d') }}</td>
                        <td>{{ $r->clock_in ? $r->clock_in->format('H:i') : '—' }}</td>
                        <td>{{ $r->clock_out ? $r->clock_out->format('H:i') : '—' }}</td>
                        <td>
                            @if($r->status === 'present')
                                <span class="badge bg-success">Present</span>
                            @elseif($r->status === 'absent')
                                <span class="badge bg-danger">Absent</span>
                            @elseif($r->status === 'leave')
                                <span class="badge bg-warning">Leave</span>
                            @else
                                <span class="badge bg-secondary">{{ $r->status }}</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">Nta attendance yanditswe</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection