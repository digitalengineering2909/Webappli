<?php

namespace App\Http\Controllers;

use App\Models\EmployeeFund;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmployeeFundController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = EmployeeFund::with(['employee', 'creator']);

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->where('given_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('given_date', '<=', $request->date_to);
        }

        $funds = $query->orderBy('given_date', 'desc')->paginate(20);
        $employees = Employee::orderBy('name')->get();

        return view('hr.employee-funds.index', compact('funds', 'employees'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'amount' => 'required|numeric|min:0',
            'given_date' => 'required|date',
            'purpose' => 'nullable|string',
            'reference_no' => 'nullable|string|max:100',
        ]);

        EmployeeFund::create([
            'employee_id' => $request->employee_id,
            'amount' => $request->amount,
            'given_date' => $request->given_date,
            'purpose' => $request->purpose,
            'reference_no' => $request->reference_no,
            'status' => 'pending',
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('hr.employee-funds.index')->with('success', 'Fund entry recorded successfully.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, EmployeeFund $employeeFund)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'given_date' => 'required|date',
            'purpose' => 'nullable|string',
            'status' => 'required|in:pending,spent,returned',
            'reference_no' => 'nullable|string|max:100',
        ]);

        $employeeFund->update($request->all());

        return redirect()->route('hr.employee-funds.index')->with('success', 'Fund entry updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EmployeeFund $employeeFund)
    {
        // Check if this is a spent fund linked to a transaction
        if ($employeeFund->status === 'spent' && $employeeFund->transaction_id) {
            $transaction = \Illuminate\Support\Facades\DB::table('transactions')
                ->where('id', $employeeFund->transaction_id)
                ->first();

            if ($transaction) {
                // Update total_invoice pay_amount (Reverse the payment)
                \Illuminate\Support\Facades\DB::table('total_invoice')
                    ->where('id', $transaction->item_id)
                    ->decrement('pay_amount', $transaction->amount);
                
                // Delete the transaction
                \Illuminate\Support\Facades\DB::table('transactions')
                    ->where('id', $employeeFund->transaction_id)
                    ->delete();
            }
        }

        $employeeFund->delete();

        return redirect()->route('hr.employee-funds.index')->with('success', 'Fund entry deleted successfully.');
    }
}
