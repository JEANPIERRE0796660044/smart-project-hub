@extends('layouts.app')
@section('title', 'Tasks â€” SPH')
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
                    @forelse( as )
                    <tr>
                        <td><code>{{ ->code }}</code></td>
                        <td>{{ ->title }}</td>
                        <td>{{ ->project->name ?? 'â€”' }}</td>
                        <td><span class="badge bg-secondary">{{ ->status }}</span></td>
                        <td><span class="badge bg-warning">{{ ->priority }}</span></td>
                        <td>{{ ->due_date ? ->due_date->format('Y-m-d') : 'â€”' }}</td>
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
                        <option value="">â€” Select project â€”</option>
                        @foreach( as )
                            <option value="{{ ->id }}">{{ ->code }} â€” {{ ->name }}</option>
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
                        <option value="">â€” Unassigned â€”</option>
                        @foreach( as )
                            <option value="{{ ->id }}">{{ ->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="modal-footer"><button class="btn btn-primary">Create Task</button></div>
        </form>
    </div></div>
</div>
@endsection