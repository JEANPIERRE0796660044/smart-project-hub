<?php

namespace App\Modules\DocumentManagement\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\DocumentManagement\Models\Document;
use App\Modules\DocumentManagement\Models\DocumentFolder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function folders()
    {
        return response()->json(DocumentFolder::withCount('documents')->orderBy('name')->get());
    }

    public function storeFolder(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'color' => 'nullable|string|max:20',
        ]);
        $data['tenant_id'] = $request->user()->tenant_id;
        return response()->json(DocumentFolder::create($data), 201);
    }

    public function index(Request $request)
    {
        $documents = Document::with('folder', 'uploader')
            ->when($request->folder_id, fn ($q, $f) => $q->where('folder_id', $f))
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        return response()->json($documents);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'file' => 'required|file|max:20480',
            'folder_id' => 'nullable|uuid|exists:document_folders,id',
            'description' => 'nullable|string',
        ]);

        $tenantId = $request->user()->tenant_id;
        $file = $request->file('file');
        $path = $file->store("documents/{$tenantId}", 'public');

        $document = Document::create([
            'tenant_id' => $tenantId,
            'folder_id' => $request->folder_id,
            'name' => $request->name,
            'description' => $request->description,
            'file_path' => $path,
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'uploaded_by' => $request->user()->id,
        ]);

        return response()->json($document->load('folder', 'uploader'), 201);
    }

    public function download(Document $document)
    {
        return Storage::disk('public')->download($document->file_path, $document->name);
    }

    public function destroy(Document $document)
    {
        Storage::disk('public')->delete($document->file_path);
        $document->delete();
        return response()->json(null, 204);
    }
}