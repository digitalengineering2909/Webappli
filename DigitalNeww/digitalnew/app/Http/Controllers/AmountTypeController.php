<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AmountType;
use Illuminate\Support\Facades\Auth;

class AmountTypeController extends Controller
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
        
        $amountTypes = AmountType::orderBy('created_at', 'desc')->get();
        return view('dd_menu.amount_type', compact('amountTypes'));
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
            'amount_type' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        AmountType::create([
            'amount_type' => $request->amount_type,
            'description' => $request->description,
            'created_by' => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'Amount type created successfully!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'amount_type' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $amountType = AmountType::findOrFail($id);
        $amountType->update([
            'amount_type' => $request->amount_type,
            'description' => $request->description,
        ]);

        return redirect()->back()->with('success', 'Amount type updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $amountType = AmountType::findOrFail($id);
        $amountType->delete();

        return redirect()->back()->with('success', 'Amount type deleted successfully!');
    }
}
