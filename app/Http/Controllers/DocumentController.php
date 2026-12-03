<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DocumentCategory;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $documents = Document::with(['category', 'owner'])
            ->when($request->search, fn ($q, $s) => $q->where('title', 'like', "%{$s}%")
                ->orWhere('document_number', 'like', "%{$s}%"))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('documents.index', compact('documents'));
    }

    public function create()
    {
        return view('documents.create', $this->formOptions());
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('documents', 'public');
        }

        Document::create($data);

        return redirect()->route('documents.index')->with('success', 'Dokumen berhasil ditambahkan.');
    }

    public function edit(Document $document)
    {
        return view('documents.edit', array_merge(['document' => $document], $this->formOptions()));
    }

    public function update(Request $request, Document $document)
    {
        $data = $this->validated($request, $document->id);

        if ($request->hasFile('file')) {
            if ($document->file_path) {
                Storage::disk('public')->delete($document->file_path);
            }
            $data['file_path'] = $request->file('file')->store('documents', 'public');
            $data['version'] = $document->version + 1; // versi naik otomatis kalau file diganti
        }

        $document->update($data);

        return redirect()->route('documents.index')->with('success', 'Dokumen berhasil diperbarui.');
    }

    public function destroy(Document $document)
    {
        if ($document->file_path) {
            Storage::disk('public')->delete($document->file_path);
        }
        $document->delete();

        return redirect()->route('documents.index')->with('success', 'Dokumen berhasil dihapus.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'category_id' => ['nullable', 'exists:document_categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'document_number' => ['required', 'string', 'max:100', 'unique:documents,document_number,' . $ignoreId],
            'description' => ['nullable', 'string'],
            'access_level' => ['required', 'in:public,internal,confidential'],
            'owner_id' => ['nullable', 'exists:employees,id'],
            'status' => ['required', 'in:draft,active,archived'],
            'file' => ['nullable', 'file', 'max:10240'],
        ]);
    }

    private function formOptions(): array
    {
        return [
            'categories' => DocumentCategory::orderBy('name')->get(),
            'employees' => Employee::orderBy('full_name')->get(),
        ];
    }
}
