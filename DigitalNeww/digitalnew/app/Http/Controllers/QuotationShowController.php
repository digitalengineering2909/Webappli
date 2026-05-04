<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TotalQuotation;
use App\Models\Quotation;
use App\Models\CompanyGst;
use App\Models\CompanyMain;
use App\Models\AddProject;
use App\Models\DirectExpense;
use App\Models\Hsn;
use App\Models\Denom;
use App\Models\AddCategory;
use App\Models\QuotationWorkItem;
use App\Models\WorkItemAssignment;
use App\Models\WorkItemEmployeeAssignment;
use App\Models\User;


class QuotationShowController extends Controller
{
    public function show(Request $request)
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login to access quotations.');
        }

        // Check if user has permission to view quotations
        if (!auth()->user()->hasPermission('view_quotations')) {
            return redirect()->back()->with('error', 'You do not have permission to view quotations.');
        }
        
        // Apply project visibility logic similar to AddProjectController
        if (auth()->user()->isAdmin()) {
            // Admin users get access to ALL quotations
            $query = TotalQuotation::query();
        } else {
            // Regular users can see quotations for:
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
                
                // Get quotations for projects that belong to visible posts
                // Use raw query to handle collation mismatch
                if (!empty($visiblePostIds)) {
                    $postIdsString = implode(',', $visiblePostIds);
                    
                    // Only get quotations that have a project_no and match visible posts
                    $query = TotalQuotation::whereNotNull('project_no')
                        ->where('project_no', '!=', '')
                        ->whereRaw("
                            EXISTS (
                                SELECT 1 FROM add_project 
                                WHERE total_quotations.project_no COLLATE utf8mb4_unicode_ci = add_project.project_no COLLATE utf8mb4_unicode_ci
                                AND add_project.post_id IN (" . $postIdsString . ")
                            )
                        ");
                } else {
                    // No visible posts = no quotations visible
                    $query = TotalQuotation::whereRaw('1 = 0'); // Empty result
                }
            } else {
                // No assignments = no quotations visible
                $query = TotalQuotation::whereRaw('1 = 0'); // Empty result
            }
        }

        // Apply financial year filter
        if ($request->filled('financial_year')) {
            $query->whereRaw("
                CASE
                    WHEN MONTH(quotation_date) BETWEEN 4 AND 12 THEN CONCAT(YEAR(quotation_date), '-', YEAR(quotation_date) + 1)
                    WHEN MONTH(quotation_date) BETWEEN 1 AND 3 THEN CONCAT(YEAR(quotation_date) - 1, '-', YEAR(quotation_date))
                END = ?
            ", [$request->financial_year]);
        }

        // Apply invoice month filter
        // if ($request->filled('invoice_month')) {
        //     $query->whereRaw("MONTH(quotation_date) = ?", [$request->invoice_month]);
        // }


        // Company filter
        if ($request->filled('company')) {
            $query->where('company_name', $request->company);
        }

        // Subject (project_name_no) filter
        if ($request->filled('subject')) {
            $query->where('project_name_no', 'like', '%' . $request->subject . '%');
        }

        // Created By filter (by user ID)
        if ($request->filled('created_by')) {
            $query->where('created_by', $request->created_by);
        }

        // Wing / Department / Post filters (via add_project table)
        if ($request->filled('wing') || $request->filled('department') || $request->filled('post')) {
            $query->whereExists(function ($subQuery) use ($request) {
                $subQuery->select(\DB::raw(1))
                    ->from('add_project')
                    ->whereRaw("total_quotations.project_no COLLATE utf8mb4_unicode_ci = add_project.project_no COLLATE utf8mb4_unicode_ci");

                if ($request->filled('wing')) {
                    $subQuery->where('wing_id', $request->wing);
                }
                if ($request->filled('department')) {
                    $subQuery->where('department_id', $request->department);
                }
                if ($request->filled('post')) {
                    $subQuery->where('post_id', $request->post);
                }
            });
        }

        // Get distinct financial years (with project visibility)
        if (auth()->user()->isAdmin()) {
            $financialYears = TotalQuotation::selectRaw("
                DISTINCT CASE
                    WHEN MONTH(quotation_date) BETWEEN 4 AND 12 THEN CONCAT(YEAR(quotation_date), '-', YEAR(quotation_date) + 1)
                    WHEN MONTH(quotation_date) BETWEEN 1 AND 3 THEN CONCAT(YEAR(quotation_date) - 1, '-', YEAR(quotation_date))
                END as FYYear
            ")
            ->orderBy('FYYear', 'asc')
            ->pluck('FYYear');
        } else {
            // For regular users, get financial years only from visible quotations
            $activeAssignments = auth()->user()->getActiveAssignments();
            $userPostIds = $activeAssignments->pluck('post_id')->toArray();
            
            if (!empty($userPostIds)) {
                // Start with user's own post IDs (exact same logic as AddProjectController)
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
                    // Merge with user's own posts (exact same as AddProjectController)
                    $visiblePostIds = array_values(array_unique(array_merge($visiblePostIds, $groupedPosts)));
                }
                
                if (!empty($visiblePostIds)) {
                    $postIdsString = implode(',', $visiblePostIds);
                    $financialYears = TotalQuotation::whereNotNull('project_no')
                        ->where('project_no', '!=', '')
                        ->whereRaw("
                            EXISTS (
                                SELECT 1 FROM add_project 
                                WHERE total_quotations.project_no COLLATE utf8mb4_unicode_ci = add_project.project_no COLLATE utf8mb4_unicode_ci
                                AND add_project.post_id IN (" . $postIdsString . ")
                            )
                        ")
                    ->selectRaw("
                        DISTINCT CASE
                            WHEN MONTH(quotation_date) BETWEEN 4 AND 12 THEN CONCAT(YEAR(quotation_date), '-', YEAR(quotation_date) + 1)
                            WHEN MONTH(quotation_date) BETWEEN 1 AND 3 THEN CONCAT(YEAR(quotation_date) - 1, '-', YEAR(quotation_date))
                        END as FYYear
                    ")
                    ->orderBy('FYYear', 'asc')
                    ->pluck('FYYear');
                } else {
                    $financialYears = collect();
                }
            } else {
                $financialYears = collect();
            }
        }

        // Order by id desc to show newest records first
        $quotations = $query->with(['creator'])
            ->orderBy('id', 'desc')
            ->paginate(25);

        // Load project data separately to avoid collation issues
        $projectNos = $quotations->pluck('project_no')->filter()->unique();
        $projects = collect();
        
        if ($projectNos->isNotEmpty()) {
            $projects = AddProject::with(['assignedWing', 'assignedDepartment', 'post'])
                ->whereIn('project_no', $projectNos)
                ->get()
                ->keyBy('project_no');
        }

        // Attach project data to quotations
        $quotations->getCollection()->transform(function ($quotation) use ($projects) {
            $quotation->project_data = $projects->get($quotation->project_no);
            return $quotation;
        });

        $defaultFinancialYear = now()->month >= 4 
            ? now()->year . '-' . (now()->year + 1)
            : (now()->year - 1) . '-' . now()->year;

        $selectedFY = $request->get('financial_year', $defaultFinancialYear);

        // Dropdown data for filters
        $filterCompanies = TotalQuotation::select('company_name')
            ->distinct()
            ->whereNotNull('company_name')
            ->where('company_name', '!=', '')
            ->orderBy('company_name')
            ->pluck('company_name');

        $filterWings = \DB::table('wings')
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        $filterDepartments = \DB::table('department')
            ->select('id', 'department_name as name')
            ->orderBy('department_name')
            ->get();

        $filterPosts = \DB::table('user_post')
            ->select('id', 'user as name')
            ->orderBy('user')
            ->get();

        $filterUsers = \DB::table('users')
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        return view('quotations.quotation_show', compact(
            'quotations',
            'financialYears',
            'defaultFinancialYear',
            'filterCompanies',
            'filterWings',
            'filterDepartments',
            'filterPosts',
            'filterUsers'
        ));
    }

    public function print($quotation_no)
    {
        $quotation = TotalQuotation::where('quotation_no', $quotation_no)->firstOrFail();
        return view('quotations.print', compact('quotation'));
    }

    public function printWithPercentage(Request $request, $quotation_no)
    {
        // Fetch quotation and related items
        $quotation = TotalQuotation::where('quotation_no', $quotation_no)->firstOrFail();
        $items = Quotation::where('quotation_no', $quotation_no)->get();

        // Modal inputs
        $percentage = $request->input('percentage');
        $selectedCompany = $request->input('option');
        $format = $request->input('format');
        $inquiry_no = $request->input('inquiry_no');
        $inquiry_date = $request->input('inquiry_date');

        // Prepare same data as PrintQuotesController::print
        $company_name = $quotation->company_name;
        $gst_code = $quotation->gst_number;
        $state_code = substr($gst_code, 0, 2);

        $project_no = $quotation->project_no;
        // $hyphen_pos = strpos($project, '-');
        // if ($hyphen_pos !== false) {
        //     $project_name = trim(substr($project, 0, $hyphen_pos));
        //     $project_no = trim(substr($project, $hyphen_pos + 1));
        // } else {
        //     $project_name = $project;
        //     $project_no = '';
        // }
        $project_value = AddProject::where('project_no', $project_no)->first();
        $project_name = $project_value->project_name;

        $company = CompanyGst::where('company_name', $selectedCompany)->first();
        
        if ($company) {
            $company_id = $company->id;
        } else {
            // Handle case when no company is found
            $company_id = null;
        }

        $client = CompanyGst::where('company_name', $quotation->company_name)
                    ->where('gst_number', $quotation->gst_number)
                    ->first();

        // dd($client->toArray());

        $department_name = '';
        $projectRecord = AddProject::where('client', $company_name)
            ->where('project_name', $project_name)
            ->where('project_no', $project_no)
            ->first();

        if ($projectRecord) {
            $hyphen_pos2 = strpos($projectRecord->department_name, '-');
            $department_name = $hyphen_pos2 !== false
                ? trim(substr($projectRecord->department_name, $hyphen_pos2 + 1))
                : $projectRecord->department_name;
        }

        // $global_data = CompanyGst::with('companyMain')->where('id', 1)->first();
        $global_data = companyMain::where('company_gst_id', $company_id)->first();
        
        // Calculate BQ Date to display (same logic as print_quotes)
        $bqDateToShow = null;
        if ($quotation->display_bq_date) {
            $bqDateToShow = $quotation->display_bq_date->format('d-m-Y');
        } elseif ($company && $company->company_gst_type == 'GST' && $quotation->quotation_date) {
            $bqDateToShow = \Carbon\Carbon::parse($quotation->quotation_date)->format('d-m-Y');
        }
        
        // dd($global_data->toArray());

        return view('quotations.print_quotes1', compact(
            'quotation',
            'items',
            'client',
            'company',
            'company_name',
            'project_name',
            'project_no',
            'state_code',
            'department_name',
            'global_data',
            'percentage',
            'selectedCompany',
            'format',
            'inquiry_no',
            'inquiry_date',
            'bqDateToShow'
        ));
    }

    // public function edit($quotation_no)
    // {
    //     $quotation = TotalQuotation::where('quotation_no', $quotation_no)->firstOrFail();
    //     return view('quotations.edit', compact('quotation'));
    // }

    public function edit($quotation_no)
    {
        // Check if user has permission to edit quotations
        if (!auth()->user()->hasPermission('edit_quotations')) {
            return redirect()->back()->with('error', 'You do not have permission to edit quotations.');
        }
        
        // Get quotation header data
        $quotation = Quotation::where('quotation_no', $quotation_no)->first();
        
        // Get all line items for this quotation
        $items = Quotation::where('quotation_no', $quotation_no)->get();
        
        // Get total quotation summary
        $totalquotation = TotalQuotation::where('quotation_no', $quotation_no)->first();
        
        // Get dropdown data
        $directExpenses = DirectExpense::where('type', 'direct')->get();
        $indirectExpenses = DirectExpense::where('type', 'indirect')->get();
        $hsnCodes = Hsn::all();
        $denoms = Denom::all();
        $categories = AddCategory::all();
        
        if (!$quotation) {
            abort(404, 'Quotation not found');
        }
        
        return view('quotations.edit', compact(
            'quotation',
            'items',
            'totalquotation',
            'directExpenses',
            'indirectExpenses',
            'hsnCodes',
            'denoms',
            'categories',
            'quotation_no'
        ));
    }
    
    public function update(Request $request, $quotation_no)
    {
        // Check if user has permission to edit quotations
        if (!auth()->user()->hasPermission('edit_quotations')) {
            return redirect()->back()->with('error', 'You do not have permission to edit quotations.');
        }
        
        // Validate the request
        $validated = $request->validate([
            'company_name_gst' => 'required',
            'invoice_date' => 'required|date',
            'project_no' => 'required',
            // Add other validation rules as needed
        ]);
        
        // Update the quotation header
        Quotation::where('quotation_no', $quotation_no)
                 ->update($validated);
        
        return redirect()->route('quotations.edit', $quotation_no)
                         ->with('success', 'Quotation updated successfully');
    }
    
    public function updateItem(Request $request, $id)
    {
        // Check if user has permission to edit quotations
        if (!auth()->user()->hasPermission('edit_quotations')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to edit quotations.'
            ], 403);
        }
        
        // Validate the request
        $validated = $request->validate([
            'description' => 'required',
            'quantity' => 'required|numeric',
            'selling_price' => 'required|numeric',
            // Add other validation rules as needed
        ]);
        
        // Update the item
        $item = Quotation::findOrFail($id);
        
        // Update all form fields
        $item->description = $validated['description'];
        $item->quantity = $validated['quantity'];
        $item->selling_price = $validated['selling_price'];
        $item->capacity = $request->input('capacity');
        $item->hsn = $request->input('hsn');
        $item->denom = $request->input('denom');
        $item->item_category = $request->input('item_category');
        $item->item_subcategory = $request->input('item_subcategory');
        $item->brand = $request->input('brand');
        $item->additional_remarks = $request->input('additional_remarks');

        // Recalculate amount and taxes based on quotation's GST
        $item->amount = floatval($item->quantity) * floatval($item->selling_price);
        // Determine GST percent from HSN field from request (format: code-percentage)
        // IMPORTANT: Use HSN from request, not existing item, so GST recalculates when HSN changes
        $gstPercent = 0;
        $hsnValue = $request->input('hsn');
        if ($hsnValue) {
            $parts = preg_split('/[-\s]+/', $hsnValue);
            if (isset($parts[1])) $gstPercent = floatval($parts[1]);
        }

        // Fetch quotation header gst number
        $total = TotalQuotation::where('quotation_no', $item->quotation_no)->first();
        $gstNumber = $total->gst_number ?? '';
        $stateCode = substr(trim($gstNumber), 0, 2);

        if ($stateCode === '37') {
            $item->cgst = round(($gstPercent / 100 * $item->amount) / 2, 2);
            $item->sgst = round(($gstPercent / 100 * $item->amount) / 2, 2);
            $item->igst = 0;
            $item->total_amount = round($item->amount + $item->cgst + $item->sgst, 2);
        } else {
            $item->igst = round(($gstPercent / 100 * $item->amount), 2);
            $item->cgst = 0;
            $item->sgst = 0;
            $item->total_amount = round($item->amount + $item->igst, 2);
        }

        // Attach total_quotation_id if header exists
        if (!empty($total)) {
            $item->total_quotation_id = $total->id;
        }

        $item->save();

        // Recalculate totals
        $this->recalculateTotals($item->quotation_no);

        return response()->json(['success' => true, 'message' => 'Item updated successfully']);
    }

    public function addItem(Request $request)
    {
        // Validate the request
        $validated = $request->validate([
            'quotation_no' => 'required',
            'description' => 'required',
            'quantity' => 'required|numeric',
            'selling_price' => 'required|numeric',
            // other optional fields can be validated as needed
        ]);

        // Create new item
        $item = new Quotation();
        $item->quotation_no = $request->input('quotation_no');
        $item->description = $request->input('description');
        $item->capacity = $request->input('capacity');
        $item->hsn = $request->input('hsn');
        $item->denom = $request->input('denom');
        $item->quantity = $request->input('quantity');
        $item->selling_price = $request->input('selling_price');
        $item->amount = floatval($item->quantity) * floatval($item->selling_price);

        // Determine GST percent from provided HSN (expected format: code-percentage)
        $gstPercent = 0;
        if ($item->hsn) {
            $parts = preg_split('/[-\s]+/', $item->hsn);
            if (isset($parts[1])) $gstPercent = floatval($parts[1]);
        }

        // Get GST number from TotalQuotation header (more reliable than client input)
        $total = TotalQuotation::where('quotation_no', $item->quotation_no)->first();
        $gstNumber = $total->gst_number ?? '';
        $stateCode = substr(trim($gstNumber), 0, 2);

        if ($stateCode === '37') {
            $item->cgst = round(($gstPercent / 100 * $item->amount) / 2, 2);
            $item->sgst = round(($gstPercent / 100 * $item->amount) / 2, 2);
            $item->igst = 0;
            $item->total_amount = round($item->amount + $item->cgst + $item->sgst, 2);
        } else {
            $item->igst = round(($gstPercent / 100 * $item->amount), 2);
            $item->cgst = 0;
            $item->sgst = 0;
            $item->total_amount = round($item->amount + $item->igst, 2);
        }
        // Attach total_quotation_id if header exists
        if (!empty($total)) {
            $item->total_quotation_id = $total->id;
        }

        $item->item_category = $request->input('item_category');
        $item->item_subcategory = $request->input('item_subcategory');
        $item->brand = $request->input('brand');
        $item->additional_remarks = $request->input('additional_remarks');
        $item->expense_type = $request->input('expense_type') ?? ($total->expense_type ?? null);
        $item->sub_expense_type = $request->input('sub_expense_type') ?? ($total->sub_expense_type ?? null);

        // Populate header-related fields from TotalQuotation when available
        if ($total) {
            $item->company_name = $total->company_name ?? $request->input('company_name_gst');
            $item->gst_number = $total->gst_number ?? $request->input('gst_number');
            $item->project_name = $total->project_name_no ?? $request->input('project_no');
            $item->project_number = $total->project_no ?? $request->input('project_no');
            $item->invoice_date = $total->quotation_date ?? $request->input('invoice_date');
            $item->validity = $total->validity ?? $request->input('validity');
            $item->delivery_day = $total->delivery_days ?? $request->input('delivery_days');
            $item->inquiry_no = $total->inquiry_no ?? $request->input('inquiry_no');
            $item->inquiry_date = $total->inquiry_date ?? $request->input('inquiry_date');
            $item->gst_type = $total->gst_type ?? $request->input('gst_type');
        } else {
            // fallback to request values
            $item->company_name = $request->input('company_name_gst');
            $item->gst_number = $request->input('gst_number');
            $item->project_number = $request->input('project_no');
            $item->invoice_date = $request->input('invoice_date');
            $item->validity = $request->input('validity');
            $item->delivery_day = $request->input('delivery_days');
            $item->inquiry_no = $request->input('inquiry_no');
            $item->inquiry_date = $request->input('inquiry_date');
            $item->gst_type = $request->input('gst_type');
        }
        $item->save();

        // Recalculate totals
        $this->recalculateTotals($item->quotation_no);

        return response()->json(['success' => true, 'message' => 'Item added successfully', 'item' => $item]);
    }
    
    public function deleteItem($id)
    {
        $item = Quotation::findOrFail($id);
        $quotation_no = $item->quotation_no;
        $item->delete();
        
        // Recalculate totals
        $this->recalculateTotals($quotation_no);
        
        return response()->json(['success' => true, 'message' => 'Item deleted successfully']);
    }
    
    private function recalculateTotals($quotation_no)
    {
        // Get all items for this quotation
        $items = Quotation::where('quotation_no', $quotation_no)->get();
        
        // Calculate totals
        $totalAmount = $items->sum('amount');
        $totalIgst = $items->sum('igst');
        $totalCgst = $items->sum('cgst');
        $totalSgst = $items->sum('sgst');
        $totalActual = $items->sum('total_amount');
        
        // Compute round off and final total (round to nearest integer)
        $roundedTotal = round($totalActual);
        $roundoff = round($roundedTotal - $totalActual, 2);

        // Update or create total quotation record
        TotalQuotation::updateOrCreate(
            ['quotation_no' => $quotation_no],
            [
                'amount' => $totalAmount,
                'igst' => $totalIgst,
                'cgst' => $totalCgst,
                'sgst' => $totalSgst,
                // 'roundoff_amount' => $roundoff,
                'total_amount' => $roundedTotal
            ]
        );
    }
    
   
    
    

    public function destroy($quotation_no)
    {
        // Check if user has permission to delete quotations
        if (!auth()->user()->hasPermission('delete_quotations')) {
            return redirect()->back()->with('error', 'You do not have permission to delete quotations.');
        }
        
        $quotation = TotalQuotation::where('quotation_no', $quotation_no)->firstOrFail();
        $quotation->delete();

        return redirect()->route('quotations.show')
            ->with('success', 'Quotation deleted successfully');
    }

    public function searchOptions(Request $request)
    {
        $type = $request->query_type;
        $search = $request->search;

        $results = [];

        switch ($type) {
            case 'company_name_gst':
                $results = TotalQuotation::where('company_name_gst', 'like', "%$search%")
                    ->distinct()
                    ->pluck('company_name_gst');
                break;

            case 'description':
                $results = TotalQuotation::where('description', 'like', "%$search%")
                    ->distinct()
                    ->pluck('description');
                break;

            case 'item_subcategory':
                $results = TotalQuotation::where('item_subcategory', 'like', "%$search%")
                    ->distinct()
                    ->pluck('item_subcategory');
                break;
        }

        return response()->json($results);
    }

    /**
     * Update work timeline (start/end dates and descriptions)
     */
    public function updateWorkTimeline(Request $request)
    {
        $validated = $request->validate([
            'quotation_no' => 'required|exists:total_quotations,quotation_no',
            'work_start_date' => 'nullable|date',
            'work_start_description' => 'nullable|string',
            'work_end_date' => 'nullable|date',
            'work_end_description' => 'nullable|string',
        ]);

        $quotation = TotalQuotation::where('quotation_no', $validated['quotation_no'])->firstOrFail();

        $updateData = [];
        if ($request->has('work_start_date')) $updateData['work_start_date'] = $validated['work_start_date'];
        if ($request->has('work_start_description')) $updateData['work_start_description'] = $validated['work_start_description'];
        if ($request->has('work_end_date')) $updateData['work_end_date'] = $validated['work_end_date'];
        if ($request->has('work_end_description')) $updateData['work_end_description'] = $validated['work_end_description'];

        $quotation->update($updateData);

        return response()->json([
            'success' => true,
            'message' => 'Work timeline updated successfully'
        ]);
    }

    /**
     * Show all line items for a quotation
     */
    public function showLineItems($quotation_no)
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login to access quotations.');
        }

        // Check if user has permission to view quotations
        if (!auth()->user()->hasPermission('view_quotations')) {
            return redirect()->back()->with('error', 'You do not have permission to view quotations.');
        }

        // Get quotation header
        $quotation = TotalQuotation::where('quotation_no', $quotation_no)->firstOrFail();
        
        // Get all line items
        $items = Quotation::where('quotation_no', $quotation_no)->get();
        
        // Get work items for each line item
        $items->load(['workItems']);

        return view('quotations.line-items', compact('quotation', 'items'));
    }

    /**
     * Store a new work item
     */
    public function storeWorkItem(Request $request)
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please login to access this feature.'
            ], 401);
        }

        // Validate the request
        $validated = $request->validate([
            'quotation_item_id' => 'required|exists:quotations,id',
            'quotation_no' => 'required|string',
            'work_type' => 'required|in:materials,services',
            'item_description' => 'required|string',
            'model_no' => 'nullable|string',
            'qty' => 'required|numeric|min:0.01',
            'denom' => 'nullable|exists:denom,id',
            'remarks' => 'nullable|string',
        ]);

        // Create work item
        $workItem = QuotationWorkItem::create([
            'quotation_item_id' => $validated['quotation_item_id'],
            'quotation_no' => $validated['quotation_no'],
            'work_type' => $validated['work_type'],
            'item_description' => $validated['item_description'],
            'model_no' => $validated['model_no'] ?? null,
            'qty' => $validated['qty'],
            'denom_id' => $validated['denom'] ?? null,
            'remarks' => $validated['remarks'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Work item added successfully',
            'work_item' => $workItem
        ]);
    }

    /**
     * Get all work items for a quotation line item
     */
    public function getWorkItems($quotation_item_id)
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please login to access this feature.'
            ], 401);
        }

        // Get work items with denom
        $workItems = QuotationWorkItem::where('quotation_item_id', $quotation_item_id)
            ->leftJoin('denom', 'quotation_work_items.denom_id', '=', 'denom.id')
            ->select(
                'quotation_work_items.*',
                'denom.denom_name'
            )
            ->orderBy('quotation_work_items.created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'work_items' => $workItems
        ]);
    }

    /**
     * Delete a work item (Only Admin and HR)
     */
    public function deleteWorkItem($work_item_id)
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please login to access this feature.'
            ], 401);
        }

        // Check if user is Admin or HR
        $user = auth()->user();
        if (!$user->isAdmin() && !$user->hasRole('HR')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to delete work items. Only Admin and HR can delete.'
            ], 403);
        }

        // Find and delete work item
        $workItem = QuotationWorkItem::find($work_item_id);
        
        if (!$workItem) {
            return response()->json([
                'success' => false,
                'message' => 'Work item not found.'
            ], 404);
        }

        $workItem->delete();

        return response()->json([
            'success' => true,
            'message' => 'Work item deleted successfully'
        ]);
    }

    /**
     * Get all employees for assignment
     */
    public function getEmployees()
    {
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please login to access this feature.'
            ], 401);
        }

        $employees = User::whereNotNull('name')
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return response()->json([
            'success' => true,
            'employees' => $employees
        ]);
    }

    /**
     * Get all denoms for work items
     */
    public function getDenoms()
    {
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please login to access this feature.'
            ], 401);
        }

        $denoms = Denom::orderBy('denom_name')->get();

        return response()->json([
            'success' => true,
            'denoms' => $denoms
        ]);
    }

    /**
     * Store work item assignment
     */
    public function storeAssignment(Request $request)
    {
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please login to access this feature.'
            ], 401);
        }

        $validated = $request->validate([
            'work_item_id' => 'required|exists:quotation_work_items,id',
            'quotation_item_id' => 'required|exists:quotations,id',
            'assign_date' => 'required|date',
            'employee_ids' => 'required|array|min:1',
            'employee_ids.*' => 'exists:users,id',
            'description' => 'required|string',
        ]);

        // Get employee names
        $employeeIds = $validated['employee_ids'];
        $employees = User::whereIn('id', $employeeIds)->pluck('name');
        $employeesNames = $employees->join(', ');

        // Create assignment
        $assignment = WorkItemAssignment::create([
            'work_item_id' => $validated['work_item_id'],
            'quotation_item_id' => $validated['quotation_item_id'],
            'assign_date' => $validated['assign_date'],
            'employee_ids' => json_encode($employeeIds),
            'employees_names' => $employeesNames,
            'description' => $validated['description'],
        ]);

        // Create individual employee assignments
        foreach ($employeeIds as $employeeId) {
            WorkItemEmployeeAssignment::create([
                'work_item_id' => $validated['work_item_id'],
                'quotation_item_id' => $validated['quotation_item_id'],
                'employee_id' => $employeeId,
                'assign_date' => $validated['assign_date'],
                'description' => $validated['description'],
                'status' => 'pending',
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Assignment saved successfully',
            'assignment' => $assignment
        ]);
    }

    /**
     * Get assignments for a work item
     */
    public function getAssignments($workItemId)
    {
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please login to access this feature.'
            ], 401);
        }

        $assignments = WorkItemAssignment::where('work_item_id', $workItemId)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'assignments' => $assignments
        ]);
    }
}
