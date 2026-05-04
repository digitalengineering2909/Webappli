<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gst;

class GstController extends Controller
{
    public function index()
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        $gstData = Gst::latest()->get();
        return view('dd_menu.gst', compact('gstData'));
    }

    public function store(Request $request)
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        $request->validate([
            'gst_percentage' => 'required|numeric|max:100',
            'description' => 'required|string|max:255',
        ]);

        Gst::create($request->only('gst_percentage', 'description'));

        return redirect()->back()->with('success', 'GST Added Successfully');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'gst_percentage' => 'required|numeric|max:100',
            'description' => 'required|string|max:255',
        ]);

        $gst = Gst::findOrFail($id);
        $gst->update($request->only('gst_percentage', 'description'));

        return response()->json(['success' => true]);
    }

    public function destroy($id)
    {
        Gst::destroy($id);
        return redirect()->back()->with('success', 'GST Deleted Successfully');
    }
}

