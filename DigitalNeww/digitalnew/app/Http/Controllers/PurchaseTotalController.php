<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\PaymentMode;
use App\Models\BankForm;
use App\Models\TotalInvoice;
use App\Models\Employee;
use App\Models\EmployeeFund;
use Illuminate\Support\Facades\Auth;

class PurchaseTotalController extends Controller
{
    // Show invoices
    public function index(Request $request)
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login to access purchases.');
        }

        $user = auth()->user();
        $isAdmin = $user->isAdmin();
        $userAssignments = collect();
        $userPostIds = [];

        if ($isAdmin) {
            // Admin users see all active assignments
            $userAssignments = \App\Models\Assignment::with(['post.wing', 'post.department', 'group', 'employee'])
                ->whereNull('unassigned_at')
                ->get()
                ->unique('post_id');
            $userPostIds = \App\Models\CreatePost::pluck('id')->toArray();
            $baseQuery = TotalInvoice::query();
        }
        else {
            // Regular users get their own assignments
            $userAssignments = $user->getActiveAssignments();
            $userPostIds = $userAssignments->pluck('post_id')->toArray();

            if (!empty($userPostIds)) {
                $visiblePostIds = $userPostIds;
                $activeGroupingIds = \App\Models\PostGroupingMember::whereIn('post_id', $userPostIds)
                    ->whereNull('removed_at')
                    ->whereHas('grouping', function ($query) {
                    $query->where('is_active', 1);
                })
                    ->pluck('grouping_id')
                    ->unique();

                if ($activeGroupingIds->isNotEmpty()) {
                    $groupedPosts = \App\Models\PostGroupingMember::whereIn('grouping_id', $activeGroupingIds)
                        ->whereNull('removed_at')
                        ->pluck('post_id')
                        ->toArray();
                    $visiblePostIds = array_values(array_unique(array_merge($visiblePostIds, $groupedPosts)));
                }
                $baseQuery = TotalInvoice::whereIn('post_id', $visiblePostIds);
            }
            else {
                $baseQuery = TotalInvoice::whereRaw('1 = 0');
            }
        }

        // Apply post filter if provided
        $selectedPostId = $request->get('post_id');
        if (!$selectedPostId && !$isAdmin && !empty($userPostIds) && count($userPostIds) == 1) {
            $selectedPostId = $userPostIds[0];
        }

        if ($selectedPostId) {
            $baseQuery->where('post_id', $selectedPostId);
        }

        // Get financial years
        $financialYears = TotalInvoice::query()
            ->selectRaw("DISTINCT CASE
                WHEN MONTH(invoice_date) BETWEEN 4 AND 12 THEN CONCAT(YEAR(invoice_date), '-', YEAR(invoice_date)+1)
                WHEN MONTH(invoice_date) BETWEEN 1 AND 3 THEN CONCAT(YEAR(invoice_date)-1, '-', YEAR(invoice_date))
            END as FYYear")
            ->orderBy('FYYear', 'asc')
            ->pluck('FYYear');

        // Get companies
        $companies = $baseQuery->clone()
            ->select('company_name_gst')
            ->distinct()
            ->get();

        // Calculate current financial year
        $currentFinancialYear = now()->month >= 4
            ? now()->year . '-' . (now()->year + 1)
            : (now()->year - 1) . '-' . now()->year;

        // Filter invoices
        $invoices = $baseQuery->clone()
            ->with(['wing', 'department', 'post', 'creator_data'])
            ->whereRaw("CASE
                WHEN MONTH(invoice_date) BETWEEN 4 AND 12 THEN CONCAT(YEAR(invoice_date), '-', YEAR(invoice_date)+1)
                WHEN MONTH(invoice_date) BETWEEN 1 AND 3 THEN CONCAT(YEAR(invoice_date)-1, '-', YEAR(invoice_date))
            END = ?", [$currentFinancialYear])
            ->orderBy('id', 'desc')
            ->get();

        $paymentModes = DB::table('payment_mode')->get();

        return view('purchase.purchase_total_invoice', compact('financialYears', 'companies', 'invoices', 'currentFinancialYear', 'paymentModes', 'userAssignments', 'selectedPostId'))
            ->with('employees', Employee::orderBy('name')->get());
    }

    // Filter invoices
    public function filter(Request $request)
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login to access purchases.');
        }

        $user = auth()->user();
        $isAdmin = $user->isAdmin();
        $userAssignments = collect();
        $userPostIds = [];

        if ($isAdmin) {
            $userAssignments = \App\Models\Assignment::with(['post.wing', 'post.department', 'group', 'employee'])
                ->whereNull('unassigned_at')
                ->get()
                ->unique('post_id');
            $userPostIds = \App\Models\CreatePost::pluck('id')->toArray();
            $baseQuery = TotalInvoice::query();
        }
        else {
            $userAssignments = $user->getActiveAssignments();
            $userPostIds = $userAssignments->pluck('post_id')->toArray();

            if (!empty($userPostIds)) {
                $visiblePostIds = $userPostIds;
                $activeGroupingIds = \App\Models\PostGroupingMember::whereIn('post_id', $userPostIds)
                    ->whereNull('removed_at')
                    ->whereHas('grouping', function ($query) {
                    $query->where('is_active', 1);
                })
                    ->pluck('grouping_id')
                    ->unique();

                if ($activeGroupingIds->isNotEmpty()) {
                    $groupedPosts = \App\Models\PostGroupingMember::whereIn('grouping_id', $activeGroupingIds)
                        ->whereNull('removed_at')
                        ->pluck('post_id')
                        ->toArray();
                    $visiblePostIds = array_values(array_unique(array_merge($visiblePostIds, $groupedPosts)));
                }
                $baseQuery = TotalInvoice::whereIn('post_id', $visiblePostIds);
            }
            else {
                $baseQuery = TotalInvoice::whereRaw('1 = 0');
            }
        }

        // Apply filters to the base query
        $query = $baseQuery->clone()->with(['wing', 'department', 'post', 'creator_data']);

        if ($request->company_name_gst) {
            $query->where('company_name_gst', $request->company_name_gst);
        }
        if ($request->invoice_no) {
            $query->where('invoice_no', $request->invoice_no);
        }
        if ($request->invoice_date1) {
            $query->whereDate('invoice_date', '>=', $request->invoice_date1);
        }
        if ($request->invoice_date2) {
            $query->whereDate('invoice_date', '<=', $request->invoice_date2);
        }
        if ($request->financial_year) {
            $query->where('financial_year', $request->financial_year);
        }
        if ($request->invoice_month) {
            $month = date('m', strtotime($request->invoice_month));
            $query->whereRaw("MONTH(invoice_date) = ?", [$month]);
        }

        // Apply post filter
        $selectedPostId = $request->post_id;
        if ($selectedPostId) {
            $query->where('post_id', $selectedPostId);
        }

        $invoices = $query->orderBy('id', 'desc')->get();

        // Reload filters
        $financialYears = TotalInvoice::query()
            ->selectRaw("DISTINCT CASE
                WHEN MONTH(invoice_date) BETWEEN 4 AND 12 THEN CONCAT(YEAR(invoice_date), '-', YEAR(invoice_date)+1)
                WHEN MONTH(invoice_date) BETWEEN 1 AND 3 THEN CONCAT(YEAR(invoice_date)-1, '-', YEAR(invoice_date))
            END as FYYear")
            ->orderBy('FYYear', 'asc')
            ->pluck('FYYear');

        $companies = $baseQuery->clone()
            ->select('company_name_gst')
            ->distinct()
            ->get();

        $currentFinancialYear = now()->month >= 4
            ? now()->year . '-' . (now()->year + 1)
            : (now()->year - 1) . '-' . now()->year;

        $paymentModes = DB::table('payment_mode')->get();

        return view('purchase.purchase_total_invoice', compact('financialYears', 'companies', 'invoices', 'currentFinancialYear', 'paymentModes', 'userAssignments', 'selectedPostId'))
            ->with('employees', Employee::orderBy('name')->get());
    }

    // Edit invoice
    public function edit($id)
    {
        $invoice = DB::table('total_invoice')->find($id);
        return view('purchase.purchase_total_edit', compact('invoice'));
    }

    // Get purchase details for a specific invoice
    public function getPurchaseDetails($id)
    {
        try {
            $totalInvoice = DB::table('total_invoice')->find($id);
            if (!$totalInvoice) {
                return response()->json(['error' => 'Invoice not found'], 404);
            }
            $purchaseDetails = DB::table('details_purchase_invoice')
                ->where('total_invoice_id', $id)
                ->get();
            return response()->json($purchaseDetails);
        }
        catch (\Exception $e) {
            Log::error('Error fetching purchase details', ['id' => $id, 'error' => $e->getMessage()]);
            return response()->json(['error' => 'Failed to fetch purchase details'], 500);
        }
    }

    // Store payment
    public function storePayment(Request $request)
    {
        try {
            $request->validate([
                'item_id' => 'required|exists:total_invoice,id',
                'payment_date' => 'required|date',
                'payment_mode' => 'required|string',
                'account_holder' => 'required|string',
                'amount' => 'required|numeric|min:0.01',
                'refrence_no' => 'nullable|string',
                'remarks' => 'nullable|string',
                'upload' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
                'employee_id' => 'nullable|exists:employees,id'
            ]);

            $accountNumber = BankForm::where('account_holder', $request->account_holder)->first();
            $NewAccountNumber = $accountNumber ? $accountNumber->account_no : 'Unknown';

            $photoPath = null;
            if ($request->hasFile('upload')) {
                $file = $request->file('upload');
                $photoPath = $file->store('payment_documents', 'public');
            }

            $invoice = DB::table('total_invoice')->find($request->item_id);
            if (!$invoice) {
                return response()->json(['success' => false, 'message' => 'Invoice not found'], 404);
            }

            $currentPaidAmount = $invoice->pay_amount ?? 0;
            $newPaidAmount = $currentPaidAmount + $request->amount;
            $totalAmount = $invoice->total_amount;
            $status = ($newPaidAmount >= $totalAmount) ? 1 : 0;

            $transactionId = DB::table('transactions')->insertGetId([
                'payment_date' => $request->payment_date,
                'payment_mode' => $request->payment_mode,
                'account_holder' => $request->account_holder,
                'account_no' => $NewAccountNumber,
                'amount' => $request->amount,
                'refrence_no' => $request->refrence_no,
                'remarks' => $request->remarks,
                'photo' => $photoPath,
                'item_id' => $request->item_id,
                'transaction_date' => now(),
                'status' => $status,
                'employee_id' => $request->employee_id,
                'created_by' => Auth::check() ?Auth::id() : 0
            ]);

            if ($request->employee_id) {
                EmployeeFund::create([
                    'employee_id' => $request->employee_id,
                    'amount' => $request->amount,
                    'given_date' => $request->payment_date,
                    'purpose' => "Payment for Purchase Invoice: " . ($invoice->company_name_gst ?? 'N/A') . " - " . ($invoice->invoice_no ?? 'N/A'),
                    'status' => 'spent',
                    'created_by' => Auth::id(),
                    'transaction_id' => $transactionId,
                ]);
            }

            DB::table('total_invoice')->where('id', $request->item_id)->increment('pay_amount', $request->amount);

            return response()->json(['success' => true, 'message' => 'Payment recorded successfully!', 'transaction_id' => $transactionId]);
        }
        catch (\Exception $e) {
            Log::error('Error storing payment', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Failed to record payment: ' . $e->getMessage()], 500);
        }
    }

    // Get payment details for an invoice
    public function getPaymentDetails($id)
    {
        try {
            $payments = DB::table('transactions')->where('item_id', $id)->orderBy('payment_date', 'desc')->get();
            $invoice = DB::table('total_invoice')->find($id);
            if (!$invoice) {
                return response()->json(['error' => 'Invoice not found'], 404);
            }
            return response()->json(['payments' => $payments, 'invoice' => ['total_amount' => $invoice->total_amount, 'pay_amount' => $invoice->pay_amount ?? 0]]);
        }
        catch (\Exception $e) {
            return response()->json(['error' => 'Failed to fetch payment details'], 500);
        }
    }

    // Get account holders based on payment mode
    public function getAccountHolders(Request $request)
    {
        try {
            $accounts = BankForm::select('account_no', 'account_holder', 'bank_name')->get();
            return response()->json($accounts);
        }
        catch (\Exception $e) {
            return response()->json(['error' => 'Failed to fetch account holders'], 500);
        }
    }

    // Get employee fund balance
    public function getEmployeeBalance(Request $request)
    {
        try {
            $employeeId = $request->get('employee_id');
            if (!$employeeId)
                return response()->json(['balance' => 0]);
            $totalGiven = EmployeeFund::where('employee_id', $employeeId)->where('status', 'pending')->sum('amount');
            $totalSpent = EmployeeFund::where('employee_id', $employeeId)->where('status', 'spent')->sum('amount');
            $balance = $totalGiven - $totalSpent;
            return response()->json(['balance' => $balance]);
        }
        catch (\Exception $e) {
            return response()->json(['error' => 'Failed to fetch employee balance'], 500);
        }
    }
}
