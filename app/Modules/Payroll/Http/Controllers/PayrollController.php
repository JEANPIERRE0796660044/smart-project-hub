<?php

namespace App\Modules\Payroll\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\HumanResources\Models\Employee;
use App\Modules\Payroll\Models\PayrollPeriod;
use App\Modules\Payroll\Models\Payslip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PayrollController extends Controller
{
    public function periods()
    {
        return response()->json(PayrollPeriod::withCount('payslips')->orderBy('start_date', 'desc')->get());
    }

    public function storePeriod(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);
        $data['tenant_id'] = $request->user()->tenant_id;
        return response()->json(PayrollPeriod::create($data), 201);
    }

    public function generatePayslips(Request $request, PayrollPeriod $period)
    {
        $employees = Employee::where('status', 'active')->get();

        $created = 0;
        DB::transaction(function () use ($period, $employees, &$created, $request) {
            foreach ($employees as $emp) {
                if (Payslip::where('payroll_period_id', $period->id)->where('employee_id', $emp->id)->exists()) {
                    continue;
                }

                $basic = (float) ($emp->salary ?? 0);
                $allowances = $basic * 0.10;
                $bonuses = 0;
                $overtime = 0;
                $gross = $basic + $allowances + $bonuses + $overtime;
                $tax = $gross * 0.15;
                $ss = $basic * 0.05;
                $other = 0;
                $totalDed = $tax + $ss + $other;
                $net = $gross - $totalDed;

                Payslip::create([
                    'tenant_id' => $request->user()->tenant_id,
                    'payroll_period_id' => $period->id,
                    'employee_id' => $emp->id,
                    'payslip_number' => 'PS-' . strtoupper(Str::random(6)),
                    'basic_salary' => $basic,
                    'allowances' => $allowances,
                    'bonuses' => $bonuses,
                    'overtime' => $overtime,
                    'gross_salary' => $gross,
                    'tax' => $tax,
                    'social_security' => $ss,
                    'other_deductions' => $other,
                    'total_deductions' => $totalDed,
                    'net_salary' => $net,
                    'currency' => $emp->currency ?? 'RWF',
                    'status' => 'draft',
                ]);
                $created++;
            }
            $period->update(['status' => 'processing']);
        });

        return response()->json(['message' => "Payslips generated: {$created}", 'count' => $created]);
    }

    public function payslips(Request $request)
    {
        $payslips = Payslip::with('employee', 'period')
            ->when($request->period_id, fn ($q, $p) => $q->where('payroll_period_id', $p))
            ->when($request->employee_id, fn ($q, $e) => $q->where('employee_id', $e))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        return response()->json($payslips);
    }

    public function approve(Payslip $payslip)
    {
        $payslip->update(['status' => 'approved']);
        return response()->json($payslip);
    }

    public function markPaid(Payslip $payslip)
    {
        $payslip->update(['status' => 'paid', 'paid_at' => now()]);
        return response()->json($payslip);
    }

    public function summary()
    {
        return response()->json([
            'periods' => PayrollPeriod::count(),
            'payslips' => Payslip::count(),
            'total_net' => Payslip::sum('net_salary'),
            'paid' => Payslip::where('status', 'paid')->count(),
        ]);
    }
}