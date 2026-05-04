<?php

namespace App\Http\Controllers;

use App\Models\DocumentCategory;
use Illuminate\Http\Request;

class DocumentCategoryController extends Controller
{
    public function index()
    {
        $categories = DocumentCategory::latest()->get();
        return view('dd_menu.document_categories.index', compact('categories'));
    }

    public function create()
    {
        return view('dd_menu.document_categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:document_categories,name',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
        ]);

        DocumentCategory::create([
            'name' => strtoupper($request->name),
            'description' => $request->description,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('document-categories.index')->with('success', 'Document Category created successfully!');
    }

    public function edit($id)
    {
        $category = DocumentCategory::findOrFail($id);
        return view('dd_menu.document_categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $category = DocumentCategory::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:document_categories,name,' . $id,
            'description' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
        ]);

        $category->update([
            'name' => strtoupper($request->name),
            'description' => $request->description,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('document-categories.index')->with('success', 'Document Category updated successfully!');
    }

    public function destroy($id)
    {
        $category = DocumentCategory::findOrFail($id);
        $category->delete();
        return redirect()->route('document-categories.index')->with('success', 'Document Category deleted successfully!');
    }
}
