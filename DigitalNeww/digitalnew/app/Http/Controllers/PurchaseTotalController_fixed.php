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

    public function index()

    {

        // Check if user is authenticated

        if (!auth()->check()) {

            return redirect()->route('login')->with('error', 'Please login to access purchases.');

        }



        // Apply purchase visibility logic with post grouping

        if (auth()->user()->isAdmin()) {

            // Admin users get access to ALL purchases

            $baseQuery = TotalInvoice::query();

        } else {

            // Regular users can see purchases for:

            // 1. ALL their currently assigned posts

            // 2. Posts that are in the same ACTIVE grouping as their posts (is_active = 1)

            

            // Get user's active post IDs

            $activeAssignments = auth()->user()->getActiveAssignments();

            $userPostIds = $activeAssignments->pluck('post_id')->toArray();

            

            if (!empty($userPostIds)) {

                // Start with user's own post IDs (exact same logic as AddProjectController)

                $visiblePostIds = $userPostIds;

                

                // Check if any of user's posts are in an ACTIVE grouping (is_active = 1)

                $activeGroupingIds = \App\Models\PostGroupingMember::whereIn('post_id', $userPostIds)

                    ->whereNull('removed_at') // Only posts not removed from grouping

                    ->whereHas('grouping', function($query) {

                        $query->where('is_active', 1); // Only ACTIVE groupings

                    })

                    ->pluck('grouping_id')

                    ->unique();

                

                if ($activeGroupingIds->isNotEmpty()) {

                    // Get ALL posts from these ACTIVE groupings

                    $groupedPosts = \App\Models\PostGroupingMember::whereIn('grouping_id', $activeGroupingIds)

                        ->whereNull('removed_at')

                        ->pluck('post_id')

                        ->toArray();

                    

                    // Merge with user's own posts (exact same as AddProjectController)

                    $visiblePostIds = array_values(array_unique(array_merge($visiblePostIds, $groupedPosts)));

                }

                

                // Filter invoices by visible post IDs

                $baseQuery = TotalInvoice::whereIn('post_id', $visiblePostIds);

            } else {

                // No assignments = no invoices visible

                $baseQuery = TotalInvoice::whereRaw('1 = 0'); // Empty result

            }

        }



        // Get financial years based on user permissions

        if (auth()->user()->isAdmin()) {

            // Admin users get access to ALL financial years

            $financialYears = TotalInvoice::query()

                ->selectRaw("DISTINCT CASE

                    WHEN MONTH(invoice_date) BETWEEN 4 AND 12 THEN CONCAT(YEAR(invoice_date), '-', YEAR(invoice_date)+1)

                    WHEN MONTH(invoice_date) BETWEEN 1 AND 3 THEN CONCAT(YEAR(invoice_date)-1, '-', YEAR(invoice_date))

                END as FYYear")

                ->orderBy('FYYear', 'asc')

                ->pluck('FYYear');

        } else {

            // Regular users get financial years only from visible invoices

            $activeAssignments = auth()->user()->getActiveAssignments();

            $userPostIds = $activeAssignments->pluck('post_id')->toArray();

            

            if (!empty($userPostIds)) {

                $visiblePostIds = $userPostIds;

                $activeGroupingIds = \App\Models\PostGroupingMember::whereIn('post_id', $userPostIds)

                    ->whereNull('removed_at')

                    ->whereHas('grouping', function($query) {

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

                

                if (!empty($visiblePostIds)) {

                    $financialYears = TotalInvoice::whereIn('post_id', $visiblePostIds)

                        ->selectRaw("DISTINCT CASE

                            WHEN MONTH(invoice_date) BETWEEN 4 AND 12 THEN CONCAT(YEAR(invoice_date), '-', YEAR(invoice_date)+1)

                            WHEN MONTH(invoice_date) BETWEEN 1 AND 3 THEN CONCAT(YEAR(invoice_date)-1, '-', YEAR(invoice_date))

                        END as FYYear")

                        ->orderBy('FYYear', 'asc')

                        ->pluck('FYYear');

                } else {

                    $financialYears = collect();

                }

            } else {

                $financialYears = collect();

            }

        }



        // Get companies from visible invoices (filtered by permissions)

        $companies = $baseQuery->clone()

            ->select('company_name_gst')

            ->distinct()

            ->get();



        // Calculate current financial year

        $currentDate = now();

        $currentMonth = $currentDate->month;

        $currentYear = $currentDate->year;

        

        if ($currentMonth >= 4) {

            $currentFinancialYear = $currentYear . '-' . ($currentYear + 1);

        } else {

            $currentFinancialYear = ($currentYear - 1) . '-' . $currentYear;

        }



        // Filter invoices by current financial year by default with relationships

        $invoices = $baseQuery->clone()

            ->with(['wing', 'department', 'post', 'creator_data'])

            ->whereRaw("CASE

                WHEN MONTH(invoice_date) BETWEEN 4 AND 12 THEN CONCAT(YEAR(invoice_date), '-', YEAR(invoice_date)+1)

                WHEN MONTH(invoice_date) BETWEEN 1 AND 3 THEN CONCAT(YEAR(invoice_date)-1, '-', YEAR(invoice_date))

            END = ?", [$currentFinancialYear])

            ->orderBy('id', 'desc')

            ->get();

        



        // Get payment modes for the payment modal

        $paymentModes = PaymentMode::all();



        return view('purchase.purchase_total_invoice', compact('financialYears','companies','invoices','currentFinancialYear','paymentModes'));

    }



    // Filter invoices

    public function filter(Request $request)

    {

        // Check if user is authenticated

        if (!auth()->check()) {

            return redirect()->route('login')->with('error', 'Please login to access purchases.');

        }



        // Apply purchase visibility logic with post grouping

        if (auth()->user()->isAdmin()) {

            // Admin users get access to ALL purchases

            $baseQuery = TotalInvoice::query();

        } else {

            // Regular users can see purchases for:

            // 1. ALL their currently assigned posts

            // 2. Posts that are in the same ACTIVE grouping as their posts (is_active = 1)

            

            // Get user's active post IDs

            $activeAssignments = auth()->user()->getActiveAssignments();

            $userPostIds = $activeAssignments->pluck('post_id')->toArray();

            

            if (!empty($userPostIds)) {

                // Start with user's own post IDs (exact same logic as AddProjectController)

                $visiblePostIds = $userPostIds;

                

                // Check if any of user's posts are in an ACTIVE grouping (is_active = 1)

                $activeGroupingIds = \App\Models\PostGroupingMember::whereIn('post_id', $userPostIds)

                    ->whereNull('removed_at') // Only posts not removed from grouping

                    ->whereHas('grouping', function($query) {

                        $query->where('is_active', 1); // Only ACTIVE groupings

                    })

                    ->pluck('grouping_id')

                    ->unique();

                

                if ($activeGroupingIds->isNotEmpty()) {

                    // Get ALL posts from these ACTIVE groupings

                    $groupedPosts = \App\Models\PostGroupingMember::whereIn('grouping_id', $activeGroupingIds)

                        ->whereNull('removed_at')

                        ->pluck('post_id')

                        ->toArray();

                    

                    // Merge with user's own posts (exact same as AddProjectController)

                    $visiblePostIds = array_values(array_unique(array_merge($visiblePostIds, $groupedPosts)));

                }

                

                // Filter invoices by visible post IDs

                $baseQuery = TotalInvoice::whereIn('post_id', $visiblePostIds);

            } else {

                // No assignments = no invoices visible

                $baseQuery = TotalInvoice::whereRaw('1 = 0'); // Empty result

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



        $invoices = $query->orderBy('id', 'desc')->get();



        // Reload filters - Get financial years based on user permissions

        if (auth()->user()->isAdmin()) {

            // Admin users get access to ALL financial years

            $financialYears = TotalInvoice::query()

                ->selectRaw("DISTINCT CASE

                    WHEN MONTH(invoice_date) BETWEEN 4 AND 12 THEN CONCAT(YEAR(invoice_date), '-', YEAR(invoice_date)+1)

                    WHEN MONTH(invoice_date) BETWEEN 1 AND 3 THEN CONCAT(YEAR(invoice_date)-1, '-', YEAR(invoice_date))

                END as FYYear")

                ->orderBy('FYYear', 'asc')

                ->pluck('FYYear');

        } else {

            // Regular users get financial years only from visible invoices

            $activeAssignments = auth()->user()->getActiveAssignments();

            $userPostIds = $activeAssignments->pluck('post_id')->toArray();

            

            if (!empty($userPostIds)) {

                $visiblePostIds = $userPostIds;

                $activeGroupingIds = \App\Models\PostGroupingMember::whereIn('post_id', $userPostIds)

                    ->whereNull('removed_at')

                    ->whereHas('grouping', function($query) {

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

                

                if (!empty($visiblePostIds)) {

                    $financialYears = TotalInvoice::whereIn('post_id', $visiblePostIds)

                        ->selectRaw("DISTINCT CASE

                            WHEN MONTH(invoice_date) BETWEEN 4 AND 12 THEN CONCAT(YEAR(invoice_date), '-', YEAR(invoice_date)+1)

                            WHEN MONTH(invoice_date) BETWEEN 1 AND 3 THEN CONCAT(YEAR(invoice_date)-1, '-', YEAR(invoice_date))

                        END as FYYear")

                        ->orderBy('FYYear', 'asc')

                        ->pluck('FYYear');

                } else {

                    $financialYears = collect();

                }

            } else {

                $financialYears = collect();

            }

        }



        $companies = $baseQuery->clone()

            ->select('company_name_gst')

            ->distinct()

            ->get();



        // Calculate current financial year

        $currentDate = now();

        $currentMonth = $currentDate->month;

        $currentYear = $currentDate->year;

        

        if ($currentMonth >= 4) {

            $currentFinancialYear = $currentYear . '-' . ($currentYear + 1);

        } else {

            $currentFinancialYear = ($currentYear - 1) . '-' . $currentYear;

        }



        // Get payment modes for the payment modal

        $paymentModes = PaymentMode::all();



        return view('purchase.purchase_total_invoice', compact('financialYears','companies','invoices','currentFinancialYear','paymentModes'));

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

            // First, let's check if the total_invoice exists

            $totalInvoice = DB::table('total_invoice')->find($id);

            

            if (!$totalInvoice) {

                return response()->json(['error' => 'Invoice not found'], 404);

            }



            // Get purchase details for this invoice

            $purchaseDetails = DB::table('details_purchase_invoice')

                ->where('total_invoice_id', $id)

                ->get();



            // Log for debugging

            Log::info('Purchase details query', [

                'total_invoice_id' => $id,

                'count' => $purchaseDetails->count(),

                'data' => $purchaseDetails->toArray()

            ]);



            return response()->json($purchaseDetails);

            

        } catch (\Exception $e) {

            Log::error('Error fetching purchase details', [

                'id' => $id,

                'error' => $e->getMessage(),

                'trace' => $e->getTraceAsString()

            ]);

            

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



            // Get account holder name

            $accountNumber = BankForm::where('account_holder', $request->account_holder)->first();

            $NewAccountNumber = $accountNumber ? $accountNumber->account_no : 'Unknown';



            // Handle file upload

            $photoPath = null;

            if ($request->hasFile('upload')) {

                $file = $request->file('upload');

                $photoPath = $file->store('payment_documents', 'public');

            }



            // Get current invoice details to calculate status

            $invoice = DB::table('total_invoice')->find($request->item_id);

            if (!$invoice) {

                return response()->json([

                    'success' => false,

                    'message' => 'Invoice not found'

                ], 404);

            }



            // Calculate new total paid amount

            $currentPaidAmount = $invoice->pay_amount ?? 0;

            $newPaidAmount = $currentPaidAmount + $request->amount;

            $totalAmount = $invoice->total_amount;



            // Determine status: 1 if fully paid, 0 if partially paid

            $status = ($newPaidAmount >= $totalAmount) ? 1 : 0;



            // Create transaction using direct DB query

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

                'created_by' => Auth::check() ? Auth::id() : 0

            ]);



            // If employee_id is provided, create a 'spent' record in employee_funds

            if ($request->employee_id) {

                EmployeeFund::create([

                    'employee_id' => $request->employee_id,

                    'amount' => $request->amount,

                    'given_date' => $request->payment_date,

                    'purpose' => "Payment for Purchase Invoice ID: " . $request->item_id,

                    'status' => 'spent',

                    'created_by' => Auth::id(),

                ]);

            }



            // Update total_invoice pay_amount

            DB::table('total_invoice')

                ->where('id', $request->item_id)

                ->increment('pay_amount', $request->amount);



            return response()->json([

                'success' => true,

                'message' => 'Payment recorded successfully!',

                'transaction_id' => $transactionId

            ]);



        } catch (\Exception $e) {

            Log::error('Error storing payment', [

                'error' => $e->getMessage(),

                'request' => $request->all()

            ]);



            return response()->json([

                'success' => false,

                'message' => 'Failed to record payment. Please try again.'

            ], 500);

        }

    }



    // Get payment details for an invoice

    public function getPaymentDetails($id)

    {

        try {

            $payments = DB::table('transactions')

                ->where('item_id', $id)

                ->orderBy('payment_date', 'desc')

                ->get();



            // Get invoice details for status calculation

            $invoice = DB::table('total_invoice')->find($id);

            

            if (!$invoice) {

                return response()->json(['error' => 'Invoice not found'], 404);

            }



            return response()->json([

                'payments' => $payments,

                'invoice' => [

                    'total_amount' => $invoice->total_amount,

                    'pay_amount' => $invoice->pay_amount ?? 0

                ]

            ]);



        } catch (\Exception $e) {

            Log::error('Error fetching payment details', [

                'id' => $id,

                'error' => $e->getMessage()

            ]);



            return response()->json(['error' => 'Failed to fetch payment details'], 500);

        }

    }



    // Get account holders based on payment mode

    public function getAccountHolders(Request $request)

    {

        try {

            $paymentMode = $request->get('payment_mode');

            

            // For now, return all bank accounts

            // You can modify this logic based on your business requirements

            $accounts = BankForm::select('account_no', 'account_holder', 'bank_name')

                ->get();



            return response()->json($accounts);



        } catch (\Exception $e) {

            Log::error('Error fetching account holders', [

                'error' => $e->getMessage()

            ]);



            return response()->json(['error' => 'Failed to fetch account holders'], 500);

        }

    }



    // Get employee fund balance

    public function getEmployeeBalance(Request $request)

    {

        try {

            $employeeId = $request->get('employee_id');

            if (!$employeeId) {

                return response()->json(['balance' => 0]);

            }



            $totalGiven = EmployeeFund::where('employee_id', $employeeId)

                ->where('status', 'pending')

                ->sum('amount');



            $totalSpent = EmployeeFund::where('employee_id', $employeeId)

                ->where('status', 'spent')

                ->sum('amount');



            // also count returned if necessary, but according to previous logic, 

            // balance is pending - spent. Returned is usually handled separately.

            

            $balance = $totalGiven - $totalSpent;



            return response()->json(['balance' => $balance]);



        } catch (\Exception $e) {

            Log::error('Error fetching employee balance', [

                'error' => $e->getMessage()

            ]);



            return response()->json(['error' => 'Failed to fetch employee balance'], 500);

        }

    }

}

