<?php

namespace App\Modules\HumanResources\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\HumanResources\Models\Department;
use App\Modules\HumanResources\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HRController extends Controller
{
    public function departments()
    {
        return response()->json(Department::withCount('employees')->orderBy('name')->get());
    }

    public function storeDepartment(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
            'description' => 'nullable|string',
        ]);
        $data['tenant_id'] = $request->user()->tenant_id;
        return response()->json(Department::create($data), 201);
    }

    public function employees(Request $request)
    {
        $employees = Employee::with('department')
            ->when($request->department_id, fn ($q, $d) => $q->where('department_id', $d))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->search, fn ($q, $s) => $q->where('first_name', 'like', "%{$s}%")
                ->orWhere('last_name', 'like', "%{$s}%")
                ->orWhere('email', 'like', "%{$s}%"))
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        return response()->json($employees);
    }

    public function storeEmployee(Request $request)
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'position' => 'nullable|string|max:255',
            'department_id' => 'nullable|uuid|exists:departments,id',
            'employment_type' => 'in:full_time,part_time,contract,intern',
            'status' => 'in:active,on_leave,suspended,terminated',
            'hire_date' => 'nullable|date',
            'salary' => 'nullable|numeric|min:0',
            'national_id' => 'nullable|string|max:50',
            'address' => 'nullable|string',
        ]);

        $data['tenant_id'] = $request->user()->tenant_id;
        $data['employee_code'] = 'EMP-' . strtoupper(Str::random(6));
        $data['currency'] = $data['currency'] ?? 'RWF';

        $employee = Employee::create($data)->load('department');
        return response()->json($employee, 201);
    }

    public function showEmployee(Employee $employee)
    {
        return response()->json($employee->load('department'));
    }

    public function updateEmployee(Request $request, Employee $employee)
    {
        $data = $request->validate([
            'first_name' => 'sometimes|string|max:255',
            'last_name' => 'sometimes|string|max:255',
            'position' => 'nullable|string|max:255',
            'department_id' => 'nullable|uuid|exists:departments,id',
            'status' => 'in:active,on_leave,suspended,terminated',
            'salary' => 'nullable|numeric|min:0',
        ]);
        $employee->update($data);
        return response()->json($employee->fresh()->load('department'));
    }

    public function destroyEmployee(Employee $employee)
    {
        $employee->delete();
        return response()->json(null, 204);
    }

    public function summary()
    {
        return response()->json([
            'total' => Employee::count(),
            'active' => Employee::where('status', 'active')->count(),
            'on_leave' => Employee::where('status', 'on_leave')->count(),
            'departments' => Department::count(),
        ]);
    }
}