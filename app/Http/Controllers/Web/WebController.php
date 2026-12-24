<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\User;
use App\Modules\ProjectManagement\Models\Project;
use App\Modules\TaskManagement\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class WebController extends Controller
{
    public function home() { return Auth::check() ? redirect()->route('dashboard') : view('home'); }
    public function registerForm() { return view('auth.register'); }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'tenant_name' => 'required|string|max:255',
        ]);

        $tenant = Tenant::create([
            'name' => $data['tenant_name'],
            'slug' => Str::slug($data['tenant_name']) . '-' . time(),
            'country' => 'RW', 'default_language' => 'rw',
            'default_currency' => 'RWF', 'status' => 'active',
        ]);

        $user = User::create([
            'tenant_id' => $tenant->id, 'name' => $data['name'],
            'email' => $data['email'], 'password' => Hash::make($data['password']),
            'preferred_language' => 'rw',
        ]);

        Auth::login($user);
        return redirect()->route('dashboard');
    }

    public function loginForm() { return view('auth.login'); }

    public function login(Request $request)
    {
        $credentials = $request->validate(['email' => 'required|email', 'password' => 'required']);
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }
        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }

    public function dashboard() { return view('dashboard'); }

    public function projects()
    {
        $projects = Project::orderBy('created_at', 'desc')->get();
        return view('projects.index', compact('projects'));
    }

    public function storeProject(Request $request)
    {
        $request->validate(['code' => 'required|string|max:50', 'name' => 'required|string|max:255', 'owner_id' => 'required|integer']);
        Project::create([
            'tenant_id' => auth()->user()->tenant_id,
            'code' => $request->code, 'name' => $request->name,
            'status' => $request->status ?? 'planning',
            'budget' => $request->budget, 'currency' => $request->currency ?? 'RWF',
            'owner_id' => $request->owner_id,
        ]);
        return redirect()->route('projects.index');
    }

    public function tasks()
    {
        $tasks = Task::with('project')->orderBy('created_at', 'desc')->get();
        $projects = Project::orderBy('name')->get();
        $users = User::where('tenant_id', auth()->user()->tenant_id)->orderBy('name')->get();
        return view('tasks.index', compact('tasks', 'projects', 'users'));
    }
    public function storeTask(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'project_id' => 'required|exists:projects,id',
            'status' => 'in:todo,in_progress,review,blocked,done',
            'priority' => 'in:low,medium,high,urgent',
            'due_date' => 'nullable|date',
            'assignee_id' => 'nullable|integer|exists:users,id',
        ]);

        $project = Project::find($request->project_id);
        $code = 'TSK-' . strtoupper(bin2hex(random_bytes(3)));

        Task::create([
            'tenant_id' => auth()->user()->tenant_id,
            'project_id' => $project->id,
            'code' => $code,
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status ?? 'todo',
            'priority' => $request->priority ?? 'medium',
            'due_date' => $request->due_date,
            'assignee_id' => $request->assignee_id,
            'created_by' => auth()->id(), ]); $tx->save();

        return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
    }
    public function finance()
    {
        $categories = \App\Modules\Finance\Models\FinanceCategory::orderBy('name')->get();
        $transactions = \App\Modules\Finance\Models\FinanceTransaction::with('category', 'project')
            ->orderBy('transaction_date', 'desc')
            ->get();

        $income = \App\Modules\Finance\Models\FinanceTransaction::where('type', 'income')->sum('amount');
        $expense = \App\Modules\Finance\Models\FinanceTransaction::where('type', 'expense')->sum('amount');

        return view('finance.index', compact('categories', 'transactions', 'income', 'expense'));
    }

    public function storeFinanceCategory(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:income,expense',
            'color' => 'nullable|string|max:20',
        ]);

        \App\Modules\Finance\Models\FinanceCategory::create(['tenant_id' => auth()->user()->tenant_id, 'name' => $request->name, 'type' => $request->type, 'color' => $request->color]);

        return redirect()->route('finance.index')->with('success', 'Category created successfully.');
    }

    public function storeFinanceTransaction(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'category_id' => 'required|uuid|exists:finance_categories,id',
            'type' => 'required|in:income,expense',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:500',
            'transaction_date' => 'required|date',
        ]);

        $tx = new \App\Modules\Finance\Models\FinanceTransaction(); $tx->tenant_id = auth()->user()->tenant_id; $tx->fill([
            'tenant_id' => auth()->user()->tenant_id,
            'category_id' => $request->category_id,
            'type' => $request->type,
            'code' => 'TXN-' . strtoupper(\Illuminate\Support\Str::random(6)),
            'amount' => $request->amount,
            'currency' => $request->currency ?? 'RWF',
            'description' => $request->description,
            'transaction_date' => $request->transaction_date,
            'created_by' => auth()->id(), ]); $tx->save();

        return redirect()->route('finance.index')->with('success', 'Transaction created successfully.');
    }
    public function attendance()
    {
        $records = \App\Modules\Attendance\Models\AttendanceRecord::with('user')
            ->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit(100)
            ->get();

        $today = now()->toDateString();
        $present = \App\Modules\Attendance\Models\AttendanceRecord::whereDate('date', $today)->where('status', 'present')->count();
        $absent = \App\Modules\Attendance\Models\AttendanceRecord::whereDate('date', $today)->where('status', 'absent')->count();
        $onLeave = \App\Modules\Attendance\Models\AttendanceRecord::whereDate('date', $today)->where('status', 'leave')->count();

        $myToday = \App\Modules\Attendance\Models\AttendanceRecord::where('user_id', auth()->id())
            ->whereDate('date', $today)
            ->first();

        return view('attendance.index', compact('records', 'present', 'absent', 'onLeave', 'myToday'));
    }

    public function clockIn()
    {
        $user = auth()->user();
        $today = now()->toDateString();

        $record = \App\Modules\Attendance\Models\AttendanceRecord::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();

        if (!$record) {
            \App\Modules\Attendance\Models\AttendanceRecord::create([
                'tenant_id' => $user->tenant_id,
                'user_id' => $user->id,
                'date' => $today,
                'clock_in' => now(),
                'status' => 'present',
                'created_by' => $user->id,
            ]);
        }

        return redirect()->route('attendance.index')->with('success', 'Clocked in successfully.');
    }

    public function clockOut()
    {
        $user = auth()->user();
        $today = now()->toDateString();

        $record = \App\Modules\Attendance\Models\AttendanceRecord::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->first();

        if ($record) {
            $record->update(['clock_out' => now()]);
        }

        return redirect()->route('attendance.index')->with('success', 'Clocked out successfully.');
    }
    public function myAttendance()
    {
        $today = now()->toDateString();
        $myToday = \App\Modules\Attendance\Models\AttendanceRecord::where('user_id', auth()->id())
            ->whereDate('date', $today)
            ->first();

        $myRecords = \App\Modules\Attendance\Models\AttendanceRecord::where('user_id', auth()->id())
            ->orderBy('date', 'desc')
            ->limit(30)
            ->get();

        return view('attendance.my', compact('myToday', 'myRecords'));
    }
    public function hr()
    {
        $departments = \App\Modules\HumanResources\Models\Department::withCount('employees')->orderBy('name')->get();
        $employees = \App\Modules\HumanResources\Models\Employee::with('department')->orderBy('created_at', 'desc')->get();

        $total = $employees->count();
        $active = $employees->where('status', 'active')->count();
        $onLeave = $employees->where('status', 'on_leave')->count();

        return view('hr.index', compact('departments', 'employees', 'total', 'active', 'onLeave'));
    }

    public function storeDepartment(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
        ]);

        \App\Modules\HumanResources\Models\Department::create([
            'tenant_id' => auth()->user()->tenant_id,
            'name' => $request->name,
            'code' => $request->code,
            'description' => $request->description,
        ]);

        return redirect()->route('hr.index')->with('success', 'Department created successfully.');
    }

    public function storeEmployee(\Illuminate\Http\Request $request)
    {
        $request->validate([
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
        ]);

        \App\Modules\HumanResources\Models\Employee::create([
            'tenant_id' => auth()->user()->tenant_id,
            'department_id' => $request->department_id,
            'employee_code' => 'EMP-' . strtoupper(\Illuminate\Support\Str::random(6)),
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'position' => $request->position,
            'employment_type' => $request->employment_type ?? 'full_time',
            'status' => $request->status ?? 'active',
            'hire_date' => $request->hire_date,
            'salary' => $request->salary,
            'currency' => 'RWF',
        ]);

        return redirect()->route('hr.index')->with('success', 'Employee created successfully.');
    }
    public function documents()
    {
        $folders = \App\Modules\DocumentManagement\Models\DocumentFolder::withCount('documents')->orderBy('name')->get();
        $documents = \App\Modules\DocumentManagement\Models\Document::with('folder', 'uploader')->orderBy('created_at', 'desc')->get();

        return view('documents.index', compact('folders', 'documents'));
    }

    public function storeDocumentFolder(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        \App\Modules\DocumentManagement\Models\DocumentFolder::create([
            'tenant_id' => auth()->user()->tenant_id,
            'name' => $request->name,
            'description' => $request->description,
            'color' => $request->color,
        ]);

        return redirect()->route('documents.index')->with('success', 'Folder created successfully.');
    }

    public function uploadDocument(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'file' => 'required|file|max:20480',
            'folder_id' => 'nullable|uuid|exists:document_folders,id',
        ]);

        $tenantId = auth()->user()->tenant_id;
        $file = $request->file('file');
        $path = $file->store("documents/{$tenantId}", 'public');

        \App\Modules\DocumentManagement\Models\Document::create([
            'tenant_id' => $tenantId,
            'folder_id' => $request->folder_id,
            'name' => $request->name,
            'description' => $request->description,
            'file_path' => $path,
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'uploaded_by' => auth()->id(),
        ]);

        return redirect()->route('documents.index')->with('success', 'Document uploaded successfully.');
    }

    public function downloadDocument(\App\Modules\DocumentManagement\Models\Document $document)
    {
        return \Illuminate\Support\Facades\Storage::disk('public')->download($document->file_path, $document->name);
    }
    public function payroll()
    {
        $periods = \App\Modules\Payroll\Models\PayrollPeriod::withCount('payslips')->orderBy('start_date', 'desc')->get();
        $payslips = \App\Modules\Payroll\Models\Payslip::with('employee', 'period')->orderBy('created_at', 'desc')->limit(100)->get();

        $totalNet = $payslips->sum('net_salary');
        $paid = $payslips->where('status', 'paid')->count();

        return view('payroll.index', compact('periods', 'payslips', 'totalNet', 'paid'));
    }

    public function storePayrollPeriod(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        \App\Modules\Payroll\Models\PayrollPeriod::create([
            'tenant_id' => auth()->user()->tenant_id,
            'name' => $request->name,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => 'draft',
        ]);

        return redirect()->route('payroll.index')->with('success', 'Payroll period created.');
    }

    public function generatePayroll(\App\Modules\Payroll\Models\PayrollPeriod $period)
    {
        $employees = \App\Modules\HumanResources\Models\Employee::where('status', 'active')->get();
        $created = 0;

        foreach ($employees as $emp) {
            if (\App\Modules\Payroll\Models\Payslip::where('payroll_period_id', $period->id)->where('employee_id', $emp->id)->exists()) continue;

            $basic = (float) ($emp->salary ?? 0);
            $allowances = $basic * 0.10;
            $gross = $basic + $allowances;
            $tax = $gross * 0.15;
            $ss = $basic * 0.05;
            $net = $gross - $tax - $ss;

            \App\Modules\Payroll\Models\Payslip::create([
                'tenant_id' => auth()->user()->tenant_id,
                'payroll_period_id' => $period->id,
                'employee_id' => $emp->id,
                'payslip_number' => 'PS-' . strtoupper(\Illuminate\Support\Str::random(6)),
                'basic_salary' => $basic,
                'allowances' => $allowances,
                'gross_salary' => $gross,
                'tax' => $tax,
                'social_security' => $ss,
                'total_deductions' => $tax + $ss,
                'net_salary' => $net,
                'currency' => $emp->currency ?? 'RWF',
                'status' => 'draft',
            ]);
            $created++;
        }

        $period->update(['status' => 'processing']);

        return redirect()->route('payroll.index')->with('success', "Payslips generated: {$created}");
    }

    public function markPayslipPaid(\App\Modules\Payroll\Models\Payslip $payslip)
    {
        $payslip->update(['status' => 'paid', 'paid_at' => now()]);
        return redirect()->route('payroll.index')->with('success', 'Payslip marked as paid.');
    }
}