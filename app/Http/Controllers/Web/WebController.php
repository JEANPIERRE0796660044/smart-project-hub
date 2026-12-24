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
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
    }
}