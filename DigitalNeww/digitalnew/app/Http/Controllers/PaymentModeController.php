<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PaymentMode;

class PaymentModeController extends Controller
{
    public function index()
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        $paymentModes = PaymentMode::latest()->get();
        return view('dd_menu.add_payment_mode', compact('paymentModes'));
    }

    public function store(Request $request)
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        $request->validate([
            'payment_mode' => 'required|string',
            'description' => 'required|string',
        ]);

        PaymentMode::create($request->all());
        return redirect()->back()->with('success', 'Payment mode added successfully!');
    }

    public function update(Request $request, $id)
    {
        $paymentMode = PaymentMode::findOrFail($id);
        $paymentMode->update($request->only(['payment_mode', 'description']));
        return response()->json(['success' => true]);
    }

    public function destroy($id)
    {
        PaymentMode::destroy($id);
        return redirect()->back()->with('success', 'Payment mode deleted successfully!');
    }
}

