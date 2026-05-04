<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\SubGst;
use App\Models\CompanyGst;
use App\Models\Department;

class SubGstController extends Controller
{
    public function index()
    {
        // Check if user has permission to access GST Menu
        if (!auth()->user()->hasPermission('view_gst')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        $subGsts = SubGst::latest()->get();
        $departments = Department::orderBy('department_name')->get();
        return view('company.sub_gst', compact('subGsts', 'departments'));
    }

    public function store(Request $request)
    {
        // Check if user has permission to access GST Menu
        if (!auth()->user()->hasPermission('view_gst')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        $request->validate([
            'company_name' => 'required',
            'department' => 'required',
            'officer_name' => 'required',
            'mobile_no' => 'required',
            'remarks' => 'required',
        ]);

        // Get the selected GST number from request
        $selectedGstNumber = $request->input('selected_gst_number');
        
        // If GST number is provided, use it directly (user selected specific company+GST)
        // Otherwise, find company by name only and get its GST number
        if (!empty($selectedGstNumber)) {
            // User selected a specific company with GST number, use it directly
            $gstNumber = $selectedGstNumber;
            
            // Verify the company exists with this GST number (optional validation)
            $gst = CompanyGst::where('company_name', $request->company_name)
                ->where('gst_number', $selectedGstNumber)
                ->first();
        } else {
            // Fall back to finding by company name only
            $gst = CompanyGst::where('company_name', $request->company_name)->first();
            $gstNumber = $gst?->gst_number;
        }

        SubGst::create([
            'company_name' => $request->company_name,
            'department' => $request->department,
            'officer_name' => $request->officer_name,
            'mobile_no' => $request->mobile_no,
            'remarks' => $request->remarks,
            'gst_number' => $gstNumber, // Use the selected GST number
            'created_by' => auth()->id(), // Get current logged-in user ID
        ]);

        return redirect()->back()->with('success', 'Sub GST saved successfully!');
    }

    public function toggleStatus(Request $request)
    {
        $item = SubGst::find($request->id);
        if ($item) {
            $item->status = $request->status;
            $item->save();
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 404);
    }

    public function delete($id)
    {
        SubGst::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Deleted successfully!');
    }

    public function fetchCompanies()
    {
        return response()->json(
            CompanyGst::select('company_name', 'gst_number')
                ->get()
                ->map(function ($company) {
                    return [
                        'company_name' => $company->company_name,
                        'gst_number' => $company->gst_number
                    ];
                })
        );
    }
}
