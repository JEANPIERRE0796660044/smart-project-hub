@extends('layouts.app')

@section('title', 'Tasks — SPH')

@section('content')
<div class="p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Tasks</h2>
    </div>
    <div class="card">
        <table class="table table-hover mb-0">
            <thead><tr><th>Code</th><th>Title</th><th>Status</th><th>Priority</th></tr></thead>
            <tbody>
                @forelse($tasks as $t)
                <tr>
                    <td><code>{{ $t->code }}</code></td>
                    <td>{{ $t->title }}</td>
                    <td><span class="badge bg-secondary">{{ $t->status }}</span></td>
                    <td><span class="badge bg-warning">{{ $t->priority }}</span></td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-muted py-4">No tasks yet</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection