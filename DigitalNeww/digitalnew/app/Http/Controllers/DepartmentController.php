<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;

class DepartmentController extends Controller
{
    public function index()
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        $departments = Department::latest()->get();
        return view('dd_menu.department', compact('departments'));
    }

    public function store(Request $request)
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        $request->validate([
            'department_name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
        ]);

        Department::create($request->only('department_name', 'description'));

        return redirect()->back()->with('success', 'Department added successfully.');
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:department,id',
            'department_name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
        ]);

        $department = Department::find($request->id);
        $department->update($request->only('department_name', 'description'));

        return redirect()->route('department.index')->with('success', 'Department updated successfully.');
    }

    public function destroy($id)
    {
        Department::destroy($id);
        return redirect()->back()->with('success', 'Department deleted successfully.');
    }
}
