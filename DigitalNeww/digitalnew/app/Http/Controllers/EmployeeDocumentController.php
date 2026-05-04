<?php

namespace App\Http\Controllers;

use App\Models\EmployeeDocument;
use App\Models\DocumentCategory;
use App\Models\SubDocumentCategory;
use App\Models\SubSubDocumentCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeDocumentController extends Controller
{
    /**
     * Display the upload documents form
     */
    public function create()
    {
        $employee = auth()->user()->employee;
        $categories = DocumentCategory::where('is_active', true)->get();
        return view('employee.documents.upload', compact('employee', 'categories'));
    }

    /**
     * Store the uploaded document
     */
    public function store(Request $request)
    {
        $request->validate([
            'document_category_id' => 'required|exists:document_categories,id',
            'sub_document_category_id' => 'required|exists:sub_document_categories,id',
            'sub_sub_document_category_id' => 'required|exists:sub_sub_document_categories,id',
            'document_name' => 'required|string|max:255',
            'file' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,csv,jpg,jpeg,png,gif,webp,txt|max:102400', // Max 100MB
            'remarks' => 'nullable|string|max:1000',
        ]);

        try {
            // Handle file upload
            $file = $request->file('file');
            $originalName = $file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension();
            $fileSize = $file->getSize();
            
            // Generate unique filename
            $fileName = time() . '_' . uniqid() . '.' . $extension;
            
            // Store file in public storage
            $filePath = $file->storeAs('employee_documents', $fileName, 'public');

            // Get employee ID
            $employee = auth()->user()->employee;

            // Create document record
            EmployeeDocument::create([
                'employee_id' => $employee->id,
                'document_category_id' => $request->document_category_id,
                'sub_document_category_id' => $request->sub_document_category_id,
                'sub_sub_document_category_id' => $request->sub_sub_document_category_id,
                'document_name' => $request->document_name,
                'file_path' => $filePath,
                'file_type' => $extension,
                'file_size' => $fileSize,
                'remarks' => $request->remarks,
                'uploaded_by' => auth()->id(),
            ]);

            return redirect()->route('employee.documents.upload')
                ->with('success', 'Document uploaded successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to upload document. Please try again.')
                ->withInput();
        }
    }

    /**
     * Display list of uploaded documents for the employee
     */
    public function index(Request $request)
    {
        $employee = auth()->user()->employee;
        
        // Get all categories for filter dropdown
        $categories = DocumentCategory::where('is_active', true)->get();
        
        // Build query
        $query = EmployeeDocument::query();
        
        // Check if user is HR or Admin (can see all documents)
        if (auth()->user()->isHR() || auth()->user()->isAdmin()) {
            $query->with(['employee', 'uploader', 'documentCategory', 'subDocumentCategory', 'subSubDocumentCategory']);
        } else {
            // Regular employees can only see their own documents
            $query->where('employee_id', $employee->id)
                ->with(['uploader', 'documentCategory', 'subDocumentCategory', 'subSubDocumentCategory']);
        }
        
        // Apply filters
        if ($request->filled('document_name')) {
            $query->where('document_name', 'like', '%' . $request->document_name . '%');
        }
        
        if ($request->filled('document_category_id')) {
            $query->where('document_category_id', $request->document_category_id);
        }
        
        if ($request->filled('sub_document_category_id')) {
            $query->where('sub_document_category_id', $request->sub_document_category_id);
        }
        
        if ($request->filled('sub_sub_document_category_id')) {
            $query->where('sub_sub_document_category_id', $request->sub_sub_document_category_id);
        }
        
        $documents = $query->latest()->paginate(20);
        
        // Keep filter values for the view
        $filters = $request->only(['document_name', 'document_category_id', 'sub_document_category_id', 'sub_sub_document_category_id']);

        return view('employee.documents.index', compact('documents', 'categories', 'filters'));
    }

    /**
     * Download a document
     */
    public function download($id)
    {
        $document = EmployeeDocument::findOrFail($id);
        
        // Authorization check: Only owner, HR, or Admin can download
        if (!auth()->user()->isHR() && !auth()->user()->isAdmin() && $document->employee_id !== auth()->user()->employee->id) {
            abort(403, 'Unauthorized access');
        }

        if (!Storage::disk('public')->exists($document->file_path)) {
            return redirect()->back()->with('error', 'File not found');
        }

        return Storage::disk('public')->download($document->file_path, $document->document_name . '.' . $document->file_type);
    }

    /**
     * View/Preview a document in browser
     */
    public function view($id)
    {
        $document = EmployeeDocument::findOrFail($id);
        
        // Authorization check: Only owner, HR, or Admin can view
        if (!auth()->user()->isHR() && !auth()->user()->isAdmin() && $document->employee_id !== auth()->user()->employee->id) {
            abort(403, 'Unauthorized access');
        }

        if (!Storage::disk('public')->exists($document->file_path)) {
            return redirect()->back()->with('error', 'File not found');
        }

        $file = Storage::disk('public')->get($document->file_path);
        $mimeType = Storage::disk('public')->mimeType($document->file_path);

        return response($file, 200)->header('Content-Type', $mimeType);
    }

    /**
     * Delete a document
     */
    public function destroy($id)
    {
        $document = EmployeeDocument::findOrFail($id);
        
        // Authorization check: Only HR, Admin, or owner can delete
        if (!auth()->user()->isHR() && !auth()->user()->isAdmin() && $document->employee_id !== auth()->user()->employee->id) {
            abort(403, 'Unauthorized access');
        }

        // Delete file from storage
        if (Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }

        $document->delete();

        return redirect()->back()->with('success', 'Document deleted successfully!');
    }

    /**
     * Get sub categories by category ID (AJAX)
     */
    public function getSubCategories($categoryId)
    {
        $subCategories = SubDocumentCategory::where('document_category_id', $categoryId)
            ->where('is_active', true)
            ->get();
        return response()->json($subCategories);
    }

    /**
     * Get sub-sub categories by sub category ID (AJAX)
     */
    public function getSubSubCategories($subCategoryId)
    {
        $subSubCategories = SubSubDocumentCategory::where('sub_document_category_id', $subCategoryId)
            ->where('is_active', true)
            ->get();
        return response()->json($subSubCategories);
    }
}
