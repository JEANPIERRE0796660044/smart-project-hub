# SPH FRONTEND — ALL FILES (Responsive)
$root = "C:\Users\REB\sph"

$content = @"
<!DOCTYPE html>
<html lang="rw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SPH — Smart Project Hub')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f5f7fb; font-family: system-ui, -apple-system, sans-serif; }
        .sidebar { background: #1e293b; color: #fff; min-height: 100vh; width: 240px; }
        .sidebar a { color: #cbd5e1; text-decoration: none; padding: 10px 20px; display: block; border-radius: 6px; }
        .sidebar a:hover, .sidebar a.active { background: #334155; color: #fff; }
        .brand { padding: 20px; font-weight: 700; font-size: 1.2rem; color: #fff; }
        .card { border: none; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        @media (max-width: 768px) {
            .sidebar { position: fixed; top: 0; left: -240px; z-index: 1050; transition: left 0.3s; }
            .sidebar.show { left: 0; }
            .sidebar-backdrop { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1040; }
            .sidebar-backdrop.show { display: block; }
            .main-content { margin-left: 0 !important; }
        }
    </style>
</head>
<body>
<div class="d-flex">
    @auth
    <div class="sidebar-backdrop" id="backdrop" onclick="toggleSidebar()"></div>
    <aside class="sidebar d-flex flex-column" id="sidebar">
        <div class="brand d-flex align-items-center justify-content-between">
            <span><i class="bi bi-diagram-3"></i> SPH</span>
            <button class="btn btn-sm text-white d-md-none" onclick="toggleSidebar()"><i class="bi bi-x-lg"></i></button>
        </div>
        <nav class="flex-grow-1">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="{{ route('projects.index') }}" class="{{ request()->routeIs('projects.*') ? 'active' : '' }}"><i class="bi bi-folder"></i> Projects</a>
            <a href="{{ route('tasks.index') }}" class="{{ request()->routeIs('tasks.*') ? 'active' : '' }}"><i class="bi bi-check2-square"></i> Tasks</a>
        </nav>
        <div class="p-3 border-top border-secondary">
            <div class="mb-2 small">{{ auth()->user()->name }}</div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-sm btn-outline-light w-100"><i class="bi bi-box-arrow-right"></i> Logout</button>
            </form>
        </div>
    </aside>
    @endauth
    <main class="flex-grow-1 main-content">
        <div class="d-md-none bg-dark text-white p-2 d-flex justify-content-between align-items-center">
            @auth
            <button class="btn btn-sm text-white" onclick="toggleSidebar()"><i class="bi bi-list fs-5"></i></button>
            @endauth
            <span class="fw-bold"><i class="bi bi-diagram-3"></i> SPH</span>
            <span></span>
        </div>
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show m-3">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show m-3"><ul class="mb-0">@foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach</ul><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @yield('content')
    </main>
</div>
<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('show');
    document.getElementById('backdrop').classList.toggle('show');
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
"@
[System.IO.File]::WriteAllText("$root\resources\views\layouts\app.blade.php", $content, [System.Text.UTF8Encoding]::new($false))

$content = @"
@extends('layouts.app')
@section('title', 'SPH — Smart Project Hub')
@section('content')
<div class="d-flex align-items-center justify-content-center" style="min-height: 100vh;">
    <div class="text-center p-4">
        <h1 class="display-3 fw-bold text-primary"><i class="bi bi-diagram-3"></i> SPH</h1>
        <p class="lead text-muted">Smart Project Hub — Manage your projects, teams, and work in one place.</p>
        <div class="mt-4">
            <a href="{{ route('login') }}" class="btn btn-primary btn-lg me-2 mb-2"><i class="bi bi-box-arrow-in-right"></i> Sign In</a>
            <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg mb-2"><i class="bi bi-person-plus"></i> Get Started</a>
        </div>
    </div>
</div>
@endsection
"@
[System.IO.File]::WriteAllText("$root\resources\views\home.blade.php", $content, [System.Text.UTF8Encoding]::new($false))

$content = @"
@extends('layouts.app')
@section('title', 'Register — SPH')
@section('content')
<div class="d-flex align-items-center justify-content-center p-3" style="min-height: 100vh;">
    <div class="card p-4 w-100" style="max-width: 480px;">
        <h3 class="mb-3"><i class="bi bi-person-plus"></i> Create Account</h3>
        <form method="POST" action="{{ route('register.post') }}">
            @csrf
            <div class="mb-3"><label class="form-label">Full Name</label><input type="text" name="name" class="form-control" value="{{ old('name') }}" required></div>
            <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email') }}" required></div>
            <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required minlength="8"></div>
                <div class="col-md-6 mb-3"><label class="form-label">Confirm Password</label><input type="password" name="password_confirmation" class="form-control" required minlength="8"></div>
            </div>
            <div class="mb-3"><label class="form-label">Organization Name</label><input type="text" name="tenant_name" class="form-control" value="{{ old('tenant_name') }}" required></div>
            <button class="btn btn-primary w-100">Create Account</button>
            <p class="text-center mt-3 small">Already have an account? <a href="{{ route('login') }}">Sign In</a></p>
        </form>
    </div>
</div>
@endsection
"@
[System.IO.File]::WriteAllText("$root\resources\views\auth\register.blade.php", $content, [System.Text.UTF8Encoding]::new($false))

$content = @"
@extends('layouts.app')
@section('title', 'Login — SPH')
@section('content')
<div class="d-flex align-items-center justify-content-center p-3" style="min-height: 100vh;">
    <div class="card p-4 w-100" style="max-width: 420px;">
        <h3 class="mb-3"><i class="bi bi-box-arrow-in-right"></i> Sign In</h3>
        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email') }}" required></div>
            <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
            <button class="btn btn-primary w-100">Sign In</button>
            <p class="text-center mt-3 small">Don't have an account? <a href="{{ route('register') }}">Register</a></p>
        </form>
    </div>
</div>
@endsection
"@
[System.IO.File]::WriteAllText("$root\resources\views\auth\login.blade.php", $content, [System.Text.UTF8Encoding]::new($false))

$content = @"
@extends('layouts.app')
@section('title', 'Dashboard — SPH')
@section('content')
<div class="p-3 p-md-4">
    <h2 class="mb-4">Welcome, {{ auth()->user()->name }} 👋</h2>
    <div class="row g-3">
        <div class="col-12 col-md-4"><div class="card p-3"><div class="text-muted small">Projects</div><div class="fs-2 fw-bold">{{ \App\Modules\ProjectManagement\Models\Project::count() }}</div></div></div>
        <div class="col-12 col-md-4"><div class="card p-3"><div class="text-muted small">Tasks</div><div class="fs-2 fw-bold">{{ \App\Modules\TaskManagement\Models\Task::count() }}</div></div></div>
        <div class="col-12 col-md-4"><div class="card p-3"><div class="text-muted small">Tasks Done</div><div class="fs-2 fw-bold">{{ \App\Modules\TaskManagement\Models\Task::where('status', 'done')->count() }}</div></div></div>
    </div>
</div>
@endsection
"@
[System.IO.File]::WriteAllText("$root\resources\views\dashboard.blade.php", $content, [System.Text.UTF8Encoding]::new($false))

$content = @"
@extends('layouts.app')
@section('title', 'Projects — SPH')
@section('content')
<div class="p-3 p-md-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <h2 class="mb-0">Projects</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal"><i class="bi bi-plus"></i> New Project</button>
    </div>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Code</th><th>Name</th><th>Status</th><th>Budget</th></tr></thead>
                <tbody>
                    @forelse($projects as $p)
                    <tr>
                        <td><code>{{ $p->code }}</code></td>
                        <td>{{ $p->name }}</td>
                        <td><span class="badge bg-info">{{ $p->status }}</span></td>
                        <td>{{ number_format($p->budget ?? 0) }} {{ $p->currency }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">No projects yet</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="createModal">
    <div class="modal-dialog"><div class="modal-content">
        <form method="POST" action="{{ route('projects.store') }}">
            @csrf
            <div class="modal-header"><h5>New Project</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Code</label><input name="code" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Name</label><input name="name" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Budget</label><input name="budget" type="number" class="form-control"></div>
                <div class="mb-3"><label class="form-label">Currency</label><input name="currency" class="form-control" value="RWF"></div>
                <input type="hidden" name="status" value="planning">
                <input type="hidden" name="owner_id" value="{{ auth()->id() }}">
            </div>
            <div class="modal-footer"><button class="btn btn-primary">Create</button></div>
        </form>
    </div></div>
</div>
@endsection
"@
[System.IO.File]::WriteAllText("$root\resources\views\projects\index.blade.php", $content, [System.Text.UTF8Encoding]::new($false))

$content = @"
@extends('layouts.app')
@section('title', 'Tasks — SPH')
@section('content')
<div class="p-3 p-md-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <h2 class="mb-0">Tasks</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createTaskModal"><i class="bi bi-plus"></i> New Task</button>
    </div>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Code</th><th>Title</th><th>Project</th><th>Status</th><th>Priority</th><th>Due</th></tr></thead>
                <tbody>
                    @forelse($tasks as $t)
                    <tr>
                        <td><code>{{ $t->code }}</code></td>
                        <td>{{ $t->title }}</td>
                        <td>{{ $t->project->name ?? '—' }}</td>
                        <td><span class="badge bg-secondary">{{ $t->status }}</span></td>
                        <td><span class="badge bg-warning">{{ $t->priority }}</span></td>
                        <td>{{ $t->due_date ? $t->due_date->format('Y-m-d') : '—' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No tasks yet</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="modal fade" id="createTaskModal">
    <div class="modal-dialog"><div class="modal-content">
        <form method="POST" action="{{ route('tasks.store') }}">
            @csrf
            <div class="modal-header"><h5>New Task</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Title *</label><input name="title" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
                <div class="mb-3">
                    <label class="form-label">Project *</label>
                    <select name="project_id" class="form-select" required>
                        <option value="">— Select project —</option>
                        @foreach($projects as $p)
                            <option value="{{ $p->id }}">{{ $p->code }} — {{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="row">
                    <div class="col-12 col-md-6 mb-3"><label class="form-label">Status</label><select name="status" class="form-select"><option value="todo">To Do</option><option value="in_progress">In Progress</option><option value="review">Review</option><option value="blocked">Blocked</option><option value="done">Done</option></select></div>
                    <div class="col-12 col-md-6 mb-3"><label class="form-label">Priority</label><select name="priority" class="form-select"><option value="low">Low</option><option value="medium" selected>Medium</option><option value="high">High</option><option value="urgent">Urgent</option></select></div>
                </div>
                <div class="mb-3"><label class="form-label">Due Date</label><input name="due_date" type="date" class="form-control"></div>
                <div class="mb-3">
                    <label class="form-label">Assignee</label>
                    <select name="assignee_id" class="form-select">
                        <option value="">— Unassigned —</option>
                        @foreach($users as $u)
                            <option value="{{ $u->id }}">{{ $u->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="modal-footer"><button class="btn btn-primary">Create Task</button></div>
        </form>
    </div></div>
</div>
@endsection
"@
[System.IO.File]::WriteAllText("$root\resources\views\tasks\index.blade.php", $content, [System.Text.UTF8Encoding]::new($false))

Write-Host "✅ FRONTEND YOSE YAKOZWE (7 files, responsive)"