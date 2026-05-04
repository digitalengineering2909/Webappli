<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DirectExpense;

class DirectExpenseController extends Controller
{
    // Show form and list
    public function index(Request $request)
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        $type = $request->query('type', 'direct'); // default = direct
        $expenses = DirectExpense::where('type', $type)->orderByDesc('id')->get();

        return view('dd_menu.expense', compact('expenses', 'type'));
    }

    // Store new expense
    public function store(Request $request)
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        $request->validate([
            'type' => 'required|in:direct,indirect',
            'expense_type' => 'required|string|max:255',
            'description' => 'required|string|max:255',
        ]);

        DirectExpense::create([
            'type' => $request->type,
            'expense_type' => ucfirst($request->expense_type),
            'description' => $request->description,
        ]);

        return redirect()->back()->with('success', 'Expense saved successfully.');
    }

    // Update existing expense (AJAX)
    public function update(Request $request, $id)
    {
        $request->validate([
            'expense_type' => 'required|string|max:255',
            'description' => 'required|string|max:255',
        ]);

        $expense = DirectExpense::findOrFail($id);
        $expense->update([
            'expense_type' => ucfirst($request->expense_type),
            'description' => $request->description,
        ]);

        return response()->json(['success' => true]);
    }

    // Delete expense
    public function destroy($id)
    {
        DirectExpense::destroy($id);
        return redirect()->back()->with('success', 'Expense deleted successfully.');
    }
}
