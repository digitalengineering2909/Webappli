<?php

namespace App\Http\Controllers;

use App\Models\SubSubDocumentCategory;
use App\Models\SubDocumentCategory;
use App\Models\DocumentCategory;
use Illuminate\Http\Request;

class SubSubDocumentCategoryController extends Controller
{
    public function index()
    {
        $subSubCategories = SubSubDocumentCategory::with(['category', 'subCategory'])->latest()->get();
        return view('dd_menu.sub_sub_document_categories.index', compact('subSubCategories'));
    }

    public function create()
    {
        $categories = DocumentCategory::where('is_active', true)->get();
        $subCategories = collect();
        return view('dd_menu.sub_sub_document_categories.create', compact('categories', 'subCategories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'document_category_id' => 'required|exists:document_categories,id',
            'sub_document_category_id' => 'required|exists:sub_document_categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
        ]);

        SubSubDocumentCategory::create([
            'document_category_id' => $request->document_category_id,
            'sub_document_category_id' => $request->sub_document_category_id,
            'name' => strtoupper($request->name),
            'description' => $request->description,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('sub-sub-document-categories.index')->with('success', 'Sub-Sub Document Category created successfully!');
    }

    public function edit($id)
    {
        $subSubCategory = SubSubDocumentCategory::findOrFail($id);
        $categories = DocumentCategory::where('is_active', true)->get();
        $subCategories = SubDocumentCategory::where('document_category_id', $subSubCategory->document_category_id)
            ->where('is_active', true)
            ->get();
        return view('dd_menu.sub_sub_document_categories.edit', compact('subSubCategory', 'categories', 'subCategories'));
    }

    public function update(Request $request, $id)
    {
        $subSubCategory = SubSubDocumentCategory::findOrFail($id);

        $request->validate([
            'document_category_id' => 'required|exists:document_categories,id',
            'sub_document_category_id' => 'required|exists:sub_document_categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
        ]);

        $subSubCategory->update([
            'document_category_id' => $request->document_category_id,
            'sub_document_category_id' => $request->sub_document_category_id,
            'name' => strtoupper($request->name),
            'description' => $request->description,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('sub-sub-document-categories.index')->with('success', 'Sub-Sub Document Category updated successfully!');
    }

    public function destroy($id)
    {
        $subSubCategory = SubSubDocumentCategory::findOrFail($id);
        $subSubCategory->delete();
        return redirect()->route('sub-sub-document-categories.index')->with('success', 'Sub-Sub Document Category deleted successfully!');
    }

    public function getSubSubCategoriesBySubCategory($subCategoryId)
    {
        $subSubCategories = SubSubDocumentCategory::where('sub_document_category_id', $subCategoryId)
            ->where('is_active', true)
            ->get();
        return response()->json($subSubCategories);
    }
}
