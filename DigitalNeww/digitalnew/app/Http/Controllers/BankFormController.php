<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BankForm;
use App\Models\AddBank;
use App\Models\CompanyGst;

class BankFormController extends Controller
{
    public function index()
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        $banks = AddBank::pluck('bank_name');
        $data = BankForm::latest()->get();

        return view('dd_menu.bank_form', compact('banks', 'data'));
    }

    public function store(Request $request)
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        $request->validate([
            'bank_name' => 'required|string|max:255',
        ]);

        BankForm::updateOrCreate(
            ['id' => $request->id],
            $request->only([
                'company_name',
                'bank_name',
                'account_no',
                'ifsc_code',
                'swift_code',
                'micr_code',
                'branch_name',
                'account_holder',
                'category'
            ])
        );

        return redirect()->back()->with('success', 'Bank Form saved successfully.');
    }

    public function destroy($id)
    {
        BankForm::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Bank Form deleted successfully.');
    }

    public function searchCompanies(Request $request)
    {
        $query = $request->query('query', '');
        
        if (strlen($query) < 2) {
            return response()->json([]);
        }

        $companies = CompanyGst::where('company_name', 'LIKE', "%{$query}%")
            ->orWhere('gst_number', 'LIKE', "%{$query}%")
            ->select('id', 'company_name', 'gst_number', 'state_name')
            ->limit(20)
            ->get()
            ->map(function ($company) {
                return [
                    'id' => $company->id,
                    'company_name' => $company->company_name,
                    'gst_number' => $company->gst_number,
                    'state_name' => $company->state_name,
                ];
            });

        return response()->json($companies);
    }
}

