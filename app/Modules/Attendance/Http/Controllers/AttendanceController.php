<?php

namespace App\Modules\Attendance\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Attendance\Models\AttendanceRecord;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $records = AttendanceRecord::with('user')
            ->when($request->date, fn ($q, $d) => $q->whereDate('date', $d))
            ->when($request->user_id, fn ($q, $u) => $q->where('user_id', $u))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        return response()->json($records);
    }

    public function clockIn(Request $request)
    {
        $user = $request->user();
        $today = now()->toDateString();

        $record = AttendanceRecord::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();

        if ($record && $record->clock_in) {
            return response()->json(['message' => 'Already clocked in today.'], 422);
        }

        if ($record) {
            $record->update(['clock_in' => now(), 'status' => 'present']);
        } else {
            $record = AttendanceRecord::create([
                'tenant_id' => $user->tenant_id,
                'user_id' => $user->id,
                'date' => $today,
                'clock_in' => now(),
                'status' => 'present',
                'created_by' => $user->id,
            ]);
        }

        return response()->json($record->load('user'), 201);
    }

    public function clockOut(Request $request)
    {
        $user = $request->user();
        $today = now()->toDateString();

        $record = AttendanceRecord::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();

        if (!$record || !$record->clock_in) {
            return response()->json(['message' => 'Not clocked in today.'], 422);
        }

        $record->update(['clock_out' => now()]);

        return response()->json($record->load('user'));
    }

    public function summary(Request $request)
    {
        $date = $request->date ?? now()->toDateString();

        $total = AttendanceRecord::whereDate('date', $date)->count();
        $present = AttendanceRecord::whereDate('date', $date)->where('status', 'present')->count();
        $absent = AttendanceRecord::whereDate('date', $date)->where('status', 'absent')->count();
        $onLeave = AttendanceRecord::whereDate('date', $date)->where('status', 'leave')->count();

        return response()->json([
            'date' => $date,
            'total' => $total,
            'present' => $present,
            'absent' => $absent,
            'on_leave' => $onLeave,
        ]);
    }
}