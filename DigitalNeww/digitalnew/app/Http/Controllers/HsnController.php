<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hsn;
use App\Models\Gst;

class HsnController extends Controller
{
    public function index()
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        $hsnData = Hsn::latest()->get();
        $gstOptions = Gst::pluck('gst_percentage');
        return view('dd_menu.hsn', compact('hsnData', 'gstOptions'));
    }

    public function store(Request $request)
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        $request->validate([
            'hsn_code' => 'required|max:8',
            'gst_percentage' => 'required|integer',
            'description' => 'required|string|max:255',
        ]);

        Hsn::create($request->only('hsn_code', 'gst_percentage', 'description'));

        return redirect()->back()->with('success', 'HSN Code added successfully!');
    }

    public function update(Request $request, $id)
    {
        $hsn = Hsn::findOrFail($id);
        $hsn->update($request->only('hsn_code', 'gst_percentage', 'description'));

        return response()->json(['success' => true]);
    }

    public function destroy($id)
    {
        Hsn::destroy($id);
        return redirect()->back()->with('success', 'HSN deleted successfully!');
    }
}
