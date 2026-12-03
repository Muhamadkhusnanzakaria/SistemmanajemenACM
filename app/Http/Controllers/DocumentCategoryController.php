<?php

namespace App\Http\Controllers;

use App\Models\DocumentCategory;
use Illuminate\Http\Request;

class DocumentCategoryController extends Controller
{
    public function index()
    {
        $categories = DocumentCategory::withCount('documents')->orderBy('name')->paginate(15);

        return view('document-categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        DocumentCategory::create($data);

        return back()->with('success', 'Kategori dokumen berhasil ditambahkan.');
    }

    public function update(Request $request, DocumentCategory $documentCategory)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $documentCategory->update($data);

        return back()->with('success', 'Kategori dokumen berhasil diperbarui.');
    }

    public function destroy(DocumentCategory $documentCategory)
    {
        $documentCategory->delete();

        return back()->with('success', 'Kategori dokumen berhasil dihapus.');
    }
}
