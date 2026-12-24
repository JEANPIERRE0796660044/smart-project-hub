@extends('layouts.app')

@section('title', 'Documents — SPH')

@section('content')
<div class="p-3 p-md-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <h2 class="mb-0">Documents</h2>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#newFolderModal"><i class="bi bi-folder-plus"></i> New Folder</button>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadDocModal"><i class="bi bi-upload"></i> Upload Document</button>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-white"><h5 class="mb-0">Folders</h5></div>
        <div class="card-body">
            <div class="d-flex flex-wrap gap-2">
                @forelse($folders as $f)
                <span class="badge bg-primary"><i class="bi bi-folder"></i> {{ $f->name }} ({{ $f->documents_count }})</span>
                @empty
                <span class="text-muted">No folders yet</span>
                @endforelse
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-white"><h5 class="mb-0">Documents</h5></div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Name</th><th>Folder</th><th>Size</th><th>Uploaded By</th><th>Date</th><th></th></tr></thead>
                <tbody>
                    @forelse($documents as $d)
                    <tr>
                        <td><i class="bi bi-file-earmark"></i> {{ $d->name }}</td>
                        <td>{{ $d->folder->name ?? '—' }}</td>
                        <td>{{ $d->file_size_formatted }}</td>
                        <td>{{ $d->uploader->name ?? '—' }}</td>
                        <td>{{ $d->created_at->format('Y-m-d H:i') }}</td>
                        <td class="text-end">
                            <a href="{{ route('documents.download', $d) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-download"></i></a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No documents yet</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- New Folder Modal --}}
<div class="modal fade" id="newFolderModal">
    <div class="modal-dialog"><div class="modal-content">
        <form method="POST" action="{{ route('documents.folders.store') }}">
            @csrf
            <div class="modal-header"><h5>New Folder</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Name *</label><input name="name" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
            </div>
            <div class="modal-footer"><button class="btn btn-primary">Create</button></div>
        </form>
    </div></div>
</div>

{{-- Upload Document Modal --}}
<div class="modal fade" id="uploadDocModal">
    <div class="modal-dialog"><div class="modal-content">
        <form method="POST" action="{{ route('documents.upload') }}" enctype="multipart/form-data">
            @csrf
            <div class="modal-header"><h5>Upload Document</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Name *</label><input name="name" class="form-control" required></div>
                <div class="mb-3">
                    <label class="form-label">Folder</label>
                    <select name="folder_id" class="form-select">
                        <option value="">— None —</option>
                        @foreach($folders as $f)
                            <option value="{{ $f->id }}">{{ $f->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3"><label class="form-label">File *</label><input name="file" type="file" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
            </div>
            <div class="modal-footer"><button class="btn btn-primary">Upload</button></div>
        </form>
    </div></div>
</div>
@endsection