<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PurchaseDetail;
use App\Models\TotalInvoice;
use App\Models\GstInvoice;
use App\Models\DirectExpense;
use App\Models\Category;
use App\Models\Hsn;
use App\Models\Denom;
use App\Models\CompanyGst;
use App\Models\Brand;
use App\Models\AddCategory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PurchaseController extends Controller
{
    public function index()
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login to access purchases.');
        }

        $directExpenses = DirectExpense::where('type', 'direct')->get();
        $indirectExpenses = DirectExpense::where('type', 'indirect')->get();
        $categories = AddCategory::orderBy('category_name')->get();
        $hsnCodes = Hsn::all();
        $denoms = Denom::orderBy('denom_shortname', 'asc')->get();
        $companies = CompanyGst::all();
        $brands = Brand::all();
        
        // Load posts based on user role (same logic as add_project)
        $user = auth()->user();
        $userId = $user->id;
        $userName = $user->name;
        $isAdmin = $user->isAdmin();
        
        \Log::info('PurchaseController - User ID: ' . $userId);
        \Log::info('PurchaseController - User Name: ' . $userName);
        \Log::info('PurchaseController - isAdmin(): ' . ($isAdmin ? 'Yes' : 'No'));
        
        if ($isAdmin) {
            // Admin users get access to ALL active assignments (same as project page)
            $userAssignments = \App\Models\Assignment::with(['post.wing', 'post.department', 'location', 'group', 'employee'])
                ->whereNull('unassigned_at')
                ->get();
        } else {
            // Regular users get their assigned posts only
            $userAssignments = $user->getActiveAssignments();
            \Log::info('PurchaseController - Regular user - Assignments count: ' . $userAssignments->count());
        }
        
        return view('purchase.purchase', compact(
            'directExpenses', 
            'indirectExpenses', 
            'categories', 
            'hsnCodes', 
            'denoms', 
            'companies', 
            'brands', 
            'userAssignments'
        ));
    }

    public function getSubcategories(Request $request)
    {
        $category = $request->category;
        // The subcategories are stored in the `add_sub_category` table
        // with the column name `sub_category` (see AddSubCategory model).
        $subcategories = DB::table('add_sub_category')
            ->where('category_name', $category)
            ->pluck('sub_category');
            
        return response()->json([
            'success' => true,
            'subcategories' => $subcategories
        ]);
    }

    // public function getLocations(Request $request)
    // {
    //     $companyNameGst = $request->company_name_gst;
    //     $locations = DB::table('company_locations')
    //         ->where('company_name_gst', 'like', "%$companyNameGst%")
    //         ->pluck('location')
    //         ->unique();
            
    //     $options = '';
    //     foreach ($locations as $location) {
    //         $options .= "<option value=\"$location\">";
    //     }
        
    //     return $options;
    // }

    // public function getAddresses(Request $request)
    // {
    //     $location = $request->location;
    //     $companyNameGst = $request->company_name_gst;
        
    //     $addresses = DB::table('company_locations')
    //         ->where('company_name_gst', 'like', "%$companyNameGst%")
    //         ->where('location', $location)
    //         ->pluck('address');
            
    //     $options = '';
    //     foreach ($addresses as $address) {
    //         $options .= "<option value=\"$address\">";
    //     }
        
    //     return $options;
    // }

    public function store(Request $request)
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please login to create purchases.'
            ], 401);
        }

        // Validate post selection for non-admin users
        if (!auth()->user()->isAdmin()) {
            $userAssignments = auth()->user()->getActiveAssignments();
            if ($userAssignments->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have any active assignments. Contact administrator to assign you to a post.'
                ], 403);
            }
        }

        DB::beginTransaction();
        try {
            // Handle file upload: store under storage/app/public/purchase/{timestamp}/
            $filePath = null;
            if ($request->hasFile('file')) {
                // $timestampFolder = time();
                $filePath = $request->file('file')->store("purchase", 'public');
            }

            $data = json_decode($request->data);

            // Get the first item for invoice details (company, invoice number, etc.)
            $firstItem = $data[0];
            $invoiceDate = $firstItem->invoice_date;
            $invoiceMonth = date('F', strtotime($invoiceDate));
            $invoiceYear = date('Y', strtotime($invoiceDate));
            $financialYearStart = ($invoiceDate < "$invoiceYear-04-01") ? ($invoiceYear - 1) : $invoiceYear;
            $financialYearEnd = $financialYearStart + 1;
            $financialYear = $financialYearStart . '-' . $financialYearEnd;

            // Calculate totals by summing all items
            $totalIgst = 0;
            $totalCgst = 0;
            $totalSgst = 0;
            $totalAmount = 0;
            $totalActualPaid = 0;

            foreach ($data as $item) {
                $totalIgst += isset($item->currentIgst) ? $item->currentIgst : 0;
                $totalCgst += isset($item->currentCgst) ? $item->currentCgst : 0;
                $totalSgst += isset($item->currentSgst) ? $item->currentSgst : 0;
                $totalAmount += isset($item->currentAmount) ? $item->currentAmount : 0;
                $totalActualPaid += isset($item->currentActual_paid) ? $item->currentActual_paid : 0;
            }

            // Debug: Log ALL request data
            \Log::info('PurchaseController - Store Method - ALL REQUEST DATA:');
            \Log::info('Request All:', $request->all());
            \Log::info('Request Input:', $request->input());
            \Log::info('Request Keys:', array_keys($request->all()));
            
            // Get post information
            $postId = $request->post_id;
            $postName = $request->post_name;
            $wingId = $request->wing_id;
            $departmentId = $request->department_id;

            // Debug: Log post information
            \Log::info('PurchaseController - Store Method - Post Data:');
            \Log::info('Post ID: ' . $postId);
            \Log::info('Post Name: ' . $postName);
            \Log::info('Wing ID: ' . $wingId);
            \Log::info('Department ID: ' . $departmentId);

            $customerName = $firstItem->name ?? null;
            $panCard = $firstItem->pan_card ?? null;

            $totalInvoice = TotalInvoice::create([
                'company_name_gst' => $firstItem->company_name_gst,
                'invoice_no' => $firstItem->invoice_no,
                'invoice_date' => $firstItem->invoice_date,
                'name' => $customerName,
                'pan_card' => $panCard,
                'expense_type' => $firstItem->expense_type,
                'sub_expense' => $firstItem->sub_expense,
                'igst' => $totalIgst,
                'cgst' => $totalCgst,
                'sgst' => $totalSgst,
                'amount' => $totalAmount,
                'total_amount' => $totalActualPaid,
                'pdf_file_path' => $filePath,
                'financial_year' => $financialYear,
                'invoice_month' => $invoiceMonth,
                'total_gst' => $totalIgst + $totalCgst + $totalSgst,
                'created_by' => Auth::id(),
                'post_id' => $postId,
                'post_name' => $postName,
                'wing_id' => $wingId,
                'department_id' => $departmentId,
            ]);

            // Now create PurchaseDetail records with total_invoice_id
            foreach ($data as $item) {
                // Safely extract optional properties to avoid undefined property notices
                $purchaseType = isset($item->purchase_type) ? $item->purchase_type : null;
                $projectName = isset($item->project) ? $item->project : null;
                $projectExpense = isset($item->project_expense) ? $item->project_expense : null;
                $currentIgst = isset($item->currentIgst) ? $item->currentIgst : 0;
                $currentCgst = isset($item->currentCgst) ? $item->currentCgst : 0;
                $currentSgst = isset($item->currentSgst) ? $item->currentSgst : 0;
                $currentAmount = isset($item->currentAmount) ? $item->currentAmount : 0;
                $currentActualPaid = isset($item->currentActual_paid) ? $item->currentActual_paid : 0;

                PurchaseDetail::create([
                    'description' => $item->item_and_description,
                    'name' => $item->name ?? null,
                    'pan_card' => $item->pan_card ?? null,
                    'capacity' => $item->item_capacity,
                    'hsn' => $item->hsn,
                    'denom' => $item->denom,
                    'quantity' => $item->quantity,
                    'stock_balance' => ($purchaseType == 'stock') ? $item->quantity : null,
                    'cost_price' => $item->cost_price,
                    'igst' => $currentIgst,
                    'cgst' => $currentCgst,
                    'sgst' => $currentSgst,
                    'amount' => $currentAmount,
                    'total_amount' => $currentActualPaid,
                    'mrp' => $item->mrp,
                    'selling_price' => $item->selling_price,
                    'item_category' => $item->item_category,
                    'item_subcategory' => $item->item_subcategory,
                    'brand' => $item->brand,
                    'company_name_gst' => $item->company_name_gst,
                    'expiry_date' => $item->expiry_date,
                    'item_serial_no' => $item->item_serial_no,
                    'additional_remarks' => $item->additional_remarks,
                    'project_name' => $projectName,
                    'purchase_type' => $purchaseType,
                    'expense_type' => $item->expense_type,
                    'sub_expense_type' => $item->sub_expense,
                    'invoice_number' => $item->invoice_no,
                    'invoice_date' => $invoiceDate,
                    'pdf_file_path' => $filePath,
                    'financial_year' => $financialYear,
                    'invoice_month' => $invoiceMonth,
                    'location' => $item->location,
                    'address' => $item->address,
                    'project_expense' => ($projectExpense == 'additional') ? 1 : 0,
                    'total_invoice_id' => $totalInvoice->id,
                    'post_id' => $postId,
                    'post_name' => $postName,
                    'wing_id' => $wingId,
                    'department_id' => $departmentId,
                ]);
            }

            // Insert into gst_invoice
            GstInvoice::create([
                'company_name_gst' => $firstItem->company_name_gst,
                'invoice_no' => $firstItem->invoice_no,
                'invoice_date' => $firstItem->invoice_date,
                'expense_type' => $firstItem->expense_type,
                'sub_expense' => $firstItem->sub_expense,
                'igst' => $totalIgst,
                'cgst' => $totalCgst,
                'sgst' => $totalSgst,
                'amount' => $totalAmount,
                'total_amount' => $totalActualPaid,
            ]);

            DB::commit();
            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}