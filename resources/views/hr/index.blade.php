@extends('layouts.app')

@section('title', 'HR — SPH')

@section('content')
<div class="p-3 p-md-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <h2 class="mb-0">Human Resources</h2>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#newDeptModal"><i class="bi bi-building"></i> New Department</button>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newEmpModal"><i class="bi bi-person-plus"></i> New Employee</button>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-md-3"><div class="card p-3"><div class="text-muted small">Total Employees</div><div class="fs-2 fw-bold">{{ $total }}</div></div></div>
        <div class="col-12 col-md-3"><div class="card p-3"><div class="text-muted small">Active</div><div class="fs-2 fw-bold text-success">{{ $active }}</div></div></div>
        <div class="col-12 col-md-3"><div class="card p-3"><div class="text-muted small">On Leave</div><div class="fs-2 fw-bold text-warning">{{ $onLeave }}</div></div></div>
        <div class="col-12 col-md-3"><div class="card p-3"><div class="text-muted small">Departments</div><div class="fs-2 fw-bold">{{ $departments->count() }}</div></div></div>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-white"><h5 class="mb-0">Employees</h5></div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Code</th><th>Name</th><th>Position</th><th>Department</th><th>Status</th><th>Salary</th></tr></thead>
                <tbody>
                    @forelse($employees as $e)
                    <tr>
                        <td><code>{{ $e->employee_code }}</code></td>
                        <td>{{ $e->first_name }} {{ $e->last_name }}</td>
                        <td>{{ $e->position ?? '—' }}</td>
                        <td>{{ $e->department->name ?? '—' }}</td>
                        <td>
                            @if($e->status === 'active')
                                <span class="badge bg-success">Active</span>
                            @elseif($e->status === 'on_leave')
                                <span class="badge bg-warning">On Leave</span>
                            @elseif($e->status === 'suspended')
                                <span class="badge bg-danger">Suspended</span>
                            @else
                                <span class="badge bg-secondary">{{ $e->status }}</span>
                            @endif
                        </td>
                        <td>{{ $e->salary ? number_format($e->salary) . ' ' . $e->currency : '—' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No employees yet</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-white"><h5 class="mb-0">Departments</h5></div>
        <div class="card-body">
            <div class="d-flex flex-wrap gap-2">
                @forelse($departments as $d)
                <span class="badge bg-primary">{{ $d->name }} ({{ $d->employees_count }})</span>
                @empty
                <span class="text-muted">No departments yet</span>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- New Department Modal --}}
<div class="modal fade" id="newDeptModal">
    <div class="modal-dialog"><div class="modal-content">
        <form method="POST" action="{{ route('hr.departments.store') }}">
            @csrf
            <div class="modal-header"><h5>New Department</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Name *</label><input name="name" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Code</label><input name="code" class="form-control"></div>
                <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
            </div>
            <div class="modal-footer"><button class="btn btn-primary">Create</button></div>
        </form>
    </div></div>
</div>

{{-- New Employee Modal --}}
<div class="modal fade" id="newEmpModal">
    <div class="modal-dialog"><div class="modal-content">
        <form method="POST" action="{{ route('hr.employees.store') }}">
            @csrf
            <div class="modal-header"><h5>New Employee</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label">First Name *</label><input name="first_name" class="form-control" required></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Last Name *</label><input name="last_name" class="form-control" required></div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label">Email</label><input name="email" type="email" class="form-control"></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Phone</label><input name="phone" class="form-control"></div>
                </div>
                <div class="mb-3"><label class="form-label">Position</label><input name="position" class="form-control"></div>
                <div class="mb-3">
                    <label class="form-label">Department</label>
                    <select name="department_id" class="form-select">
                        <option value="">— Select —</option>
                        @foreach($departments as $d)
                            <option value="{{ $d->id }}">{{ $d->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Employment Type</label>
                        <select name="employment_type" class="form-select">
                            <option value="full_time">Full Time</option>
                            <option value="part_time">Part Time</option>
                            <option value="contract">Contract</option>
                            <option value="intern">Intern</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="active">Active</option>
                            <option value="on_leave">On Leave</option>
                            <option value="suspended">Suspended</option>
                            <option value="terminated">Terminated</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label">Hire Date</label><input name="hire_date" type="date" class="form-control"></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Salary</label><input name="salary" type="number" step="0.01" class="form-control"></div>
                </div>
            </div>
            <div class="modal-footer"><button class="btn btn-primary">Create Employee</button></div>
        </form>
    </div></div>
</div>
@endsection