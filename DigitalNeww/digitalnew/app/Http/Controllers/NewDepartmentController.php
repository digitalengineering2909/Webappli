<?php

namespace App\Http\Controllers;

use App\Models\NewDepartment;
use Illuminate\Http\Request;

class NewDepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        $departments = NewDepartment::orderBy('created_at', 'desc')->get();
        return view('new-departments.index', compact('departments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        return view('new-departments.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        $request->validate([
            'name' => 'required|string|max:255|unique:new_departments,name',
            'description' => 'nullable|string|max:1000',
        ]);

        NewDepartment::create([
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => true,
        ]);

        return redirect()->route('new-departments.index')->with('success', 'New Department created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(NewDepartment $newDepartment)
    {
        $newDepartment->load('userHierarchies.user');
        return view('new-departments.show', compact('newDepartment'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(NewDepartment $newDepartment)
    {
        return view('new-departments.edit', compact('newDepartment'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, NewDepartment $newDepartment)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:new_departments,name,' . $newDepartment->id,
            'description' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
        ]);

        $newDepartment->update([
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('new-departments.index')->with('success', 'New Department updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(NewDepartment $newDepartment)
    {
        // Check if department has users assigned
        if ($newDepartment->userHierarchies()->count() > 0) {
            return redirect()->route('new-departments.index')
                ->with('error', 'Cannot delete department. It has users assigned to it.');
        }

        $newDepartment->delete();
        return redirect()->route('new-departments.index')->with('success', 'New Department deleted successfully.');
    }

    /**
     * Toggle department status
     */
    public function toggleStatus(NewDepartment $newDepartment)
    {
        $newDepartment->update([
            'is_active' => !$newDepartment->is_active
        ]);

        $status = $newDepartment->is_active ? 'activated' : 'deactivated';
        return redirect()->route('new-departments.index')
            ->with('success', "Department {$status} successfully.");
    }
}
