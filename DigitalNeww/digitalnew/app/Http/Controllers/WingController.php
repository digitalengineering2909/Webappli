<?php

namespace App\Http\Controllers;

use App\Models\Wing;
use Illuminate\Http\Request;

class WingController extends Controller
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
        
        $wings = Wing::orderBy('created_at', 'desc')->get();
        return view('wings.index', compact('wings'));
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
        
        return view('wings.create');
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
            'name' => 'required|string|max:255|unique:wings,name',
            'description' => 'nullable|string|max:1000',
        ]);

        Wing::create([
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => true,
        ]);

        return redirect()->route('wings.index')->with('success', 'Wing created successfully.');
    }

    /**
     *  isplay the specified resource.
     */
    public function show(Wing $wing)
    {
        return view('wings.show', compact('wing'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Wing $wing)
    {
        return view('wings.edit', compact('wing'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Wing $wing)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:wings,name,' . $wing->id,
            'description' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
        ]);

        $wing->update([
            'name' => $request->name,
            'description' => $request->description,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('wings.index')->with('success', 'Wing updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Wing $wing)
    {
        // Check if wing has users assigned (when relationship is implemented)
        if ($wing->users()->count() > 0) {
            return redirect()->route('wings.index')
                ->with('error', 'Cannot delete wing. It has users assigned to it.');
        }

        $wing->delete();
        return redirect()->route('wings.index')->with('success', 'Wing deleted successfully.');
    }

    /**
     * Toggle wing status
     */
    public function toggleStatus(Wing $wing)
    {
        $wing->update([
            'is_active' => !$wing->is_active
        ]);

        $status = $wing->is_active ? 'activated' : 'deactivated';
        return redirect()->route('wings.index')
            ->with('success', "Wing {$status} successfully.");
    }
}
