<?php

namespace App\Http\Controllers;

use App\Models\SubDocumentCategory;
use App\Models\DocumentCategory;
use Illuminate\Http\Request;

class SubDocumentCategoryController extends Controller
{
    public function index()
    {
        $subCategories = SubDocumentCategory::with('category')->latest()->get();
        return view('dd_menu.sub_document_categories.index', compact('subCategories'));
    }

    public function create()
    {
        $categories = DocumentCategory::where('is_active', true)->get();
        return view('dd_menu.sub_document_categories.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'document_category_id' => 'required|exists:document_categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
        ]);

        SubDocumentCategory::create([
            'document_category_id' => $request->document_category_id,
            'name' => strtoupper($request->name),
            'description' => $request->description,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('sub-document-categories.index')->with('success', 'Sub Document Category created successfully!');
    }

    public function edit($id)
    {
        $subCategory = SubDocumentCategory::findOrFail($id);
        $categories = DocumentCategory::where('is_active', true)->get();
        return view('dd_menu.sub_document_categories.edit', compact('subCategory', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $subCategory = SubDocumentCategory::findOrFail($id);

        $request->validate([
            'document_category_id' => 'required|exists:document_categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
        ]);

        $subCategory->update([
            'document_category_id' => $request->document_category_id,
            'name' => strtoupper($request->name),
            'description' => $request->description,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('sub-document-categories.index')->with('success', 'Sub Document Category updated successfully!');
    }

    public function destroy($id)
    {
        $subCategory = SubDocumentCategory::findOrFail($id);
        $subCategory->delete();
        return redirect()->route('sub-document-categories.index')->with('success', 'Sub Document Category deleted successfully!');
    }

    public function getSubCategoriesByCategory($categoryId)
    {
        $subCategories = SubDocumentCategory::where('document_category_id', $categoryId)
            ->where('is_active', true)
            ->get();
        return response()->json($subCategories);
    }
}
