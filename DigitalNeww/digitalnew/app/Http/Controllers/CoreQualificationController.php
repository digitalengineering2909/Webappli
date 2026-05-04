<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CoreQualification;

class CoreQualificationController extends Controller
{
    public function index()
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        $qualifications = CoreQualification::latest()->get();
        return view('dd_menu.core_qualification', compact('qualifications'));
    }

    public function store(Request $request)
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        $request->validate([
            'qualification_name' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
        ]);

        CoreQualification::create([
            'qualification_name' => strtoupper($request->qualification_name),
            'description' => $request->description,
            'is_active' => true,
        ]);

        return redirect()->route('core_qualification.index')->with('success', 'Core Qualification added successfully!');
    }

    public function update(Request $request, $id)
    {
        $qualification = CoreQualification::findOrFail($id);

        $request->validate([
            'qualification_name' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
        ]);

        $qualification->qualification_name = strtoupper($request->qualification_name);
        $qualification->description = $request->description;
        $qualification->save();

        return response()->json(true);
    }

    public function destroy($id)
    {
        $qualification = CoreQualification::findOrFail($id);
        $qualification->delete();
        return redirect()->route('core_qualification.index')->with('success', 'Core Qualification deleted successfully!');
    }

    public function toggleStatus($id)
    {
        $qualification = CoreQualification::findOrFail($id);
        $qualification->update([
            'is_active' => !$qualification->is_active
        ]);

        $status = $qualification->is_active ? 'activated' : 'deactivated';
        return redirect()->route('core_qualification.index')
            ->with('success', "Core Qualification {$status} successfully.");
    }
}
