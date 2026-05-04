<?php
namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Project;
use App\Models\TotalQuotation;
use App\Models\Quotation;
use App\Models\AddCategory;
use App\Models\AddSubCategory;
use App\Models\Brand;
use App\Models\Hsn;
use App\Models\Denom;
use App\Models\DirectExpense;
use App\Models\AddProject;
use App\Models\CompanyGst;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class QuotationController extends Controller
{
    /**
     * Display a listing of the quotations
     */
    public function index()
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login to access quotations.');
        }

        // Check if user has permission to view quotations
        if (!auth()->user()->hasPermission('view_quotations')) {
            return redirect()->back()->with('error', 'You do not have permission to view quotations.');
        }
        
        $quotations = TotalQuotation::orderBy('created_at', 'desc')->paginate(10);
        $directExpenses = DirectExpense::where('type', 'direct')->pluck('expense_type');
        $indirectExpenses = DirectExpense::where('type', 'indirect')->pluck('expense_type');
        $denom = Denom::orderBy('denom_shortname')->get();
        $categories = AddCategory::all();
        $hsns = Hsn::all();
        return view('quotations.index', compact('quotations', 'directExpenses', 'indirectExpenses', 'denom', 'categories', 'hsns'));
    }

    /**
     * Show the form for creating a new quotation
     */
    // public function create()
    // {
    //     $directExpenses = DirectExpense::where('type', 'direct')->pluck('expense_type');
    //     $indirectExpenses = DirectExpense::where('type', 'indirect')->pluck('expense_type');
    //     $denom = Denom::orderBy('denom_shortname')->get();
    //     $categories = addCategory::all();
    //     $hsns = Hsn::all();
        
    //     return view('quotations.create', compact(
    //         'directExpenses',
    //         'indirectExpenses',
    //         'denom',
    //         'categories',
    //         'hsns'
    //     ));
    // }

    /**
     * Store a newly created quotation in storage
     */
    public function store(Request $request)
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please login to create quotations.'
            ], 401);
        }

        // Check if user has permission to create quotations
        if (!auth()->user()->hasPermission('create_quotations')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to create quotations.'
            ], 403);
        }
        
        DB::beginTransaction();
        
        try {
            // Validate the request
            $validated = $request->validate([
                'project_no' => 'required',
                'invoice_date' => 'required|date',
                'validity' => 'required',
                'delivery_days' => 'required',
                'warranty' => 'required',
                'gst_type' => 'required',
                'items' => 'required|array',
                'items.*.description' => 'required',
                'items.*.capacity' => 'required',
                'items.*.hsn' => 'required',
                'items.*.denom' => 'required',
                'items.*.quantity' => 'required|numeric',
                'items.*.selling_price' => 'required|numeric',
                'items.*.item_category' => 'required',
                'items.*.item_subcategory' => 'required',
                'items.*.expense_type' => 'required',
                'items.*.sub_expense_type' => 'required',
            ]);
            
            // Use separate fields sent from frontend (no parsing by hyphen)
            $projectName = trim((string) $request->input('project_name', ''));
            $projectNo = trim((string) $request->input('project_no', ''));
            if ($projectName === '' || $projectNo === '') {
                // Backward compatibility: try to parse display if separate fields not provided
                $projectDisplay = (string) $request->input('project_no_display', '');
                if (strrpos($projectDisplay, ' - ') !== false) {
                    $lastSep = strrpos($projectDisplay, ' - ');
                    $projectName = trim(substr($projectDisplay, 0, $lastSep));
                    $projectNo = trim(substr($projectDisplay, $lastSep + 3));
                }
            }
            
            // Find the project
            $projectQuery = AddProject::where('project_name', $projectName)
                ->where('project_no', $projectNo);
            $project = $projectQuery->first();
            if (!$project) {
                // Fallback: try matching only by project_no
                $project = AddProject::where('project_no', $projectNo)->firstOrFail();
            }
                
            // Generate quotation number
            $quotationNo = $this->generateQuotationNumber($request)->getData()->quotation_no;
            
            // Calculate totals (derive CGST/SGST vs IGST from GST number prefix if provided)
            $requestGstNumber = (string) $request->input('gst_number', '');
            $useCgstSgst = (substr($requestGstNumber, 0, 2) === '37');
            $totalAmount = 0;
            $totalIgst = 0;
            $totalCgst = 0;
            $totalSgst = 0;
            $totalBeforeTax = 0;
            
            foreach ($request->items as $item) {
                $hsnParts = explode('-', $item['hsn']);
                $hsnCode = trim($hsnParts[0]);
                $gstPercentage = trim($hsnParts[1]);
                
                $quantity = $item['quantity'];
                $sellingPrice = $item['selling_price'];
                $amount = $quantity * $sellingPrice;
                
                if ($useCgstSgst) {
                    $cgst = ($amount * $gstPercentage / 100) / 2;
                    $sgst = ($amount * $gstPercentage / 100) / 2;
                    $igst = 0;
                } else {
                    $igst = $amount * $gstPercentage / 100;
                    $cgst = 0;
                    $sgst = 0;
                }
                
                $totalAmountItem = $amount + $igst + $cgst + $sgst;
                
                $totalBeforeTax += $amount;
                $totalIgst += $igst;
                $totalCgst += $cgst;
                $totalSgst += $sgst;
                $totalAmount += $totalAmountItem;
            }
            
            // Create the total quotation
            $invoiceDate = Carbon::parse($request->invoice_date);
            $financialYear = $this->getFinancialYear($invoiceDate);
            
            $totalQuotation = TotalQuotation::create([
                'company_name' => $project->client,
                'gst_number' => $project->gst,
                'quotation_no' => $quotationNo,
                'quotation_date' => $invoiceDate,
                'project_name_no' => $project->project_name . ' - ' . $project->project_no,
                'amount' => $totalBeforeTax,
                'total_amount' => $totalAmount,
                'igst' => $totalIgst,
                'cgst' => $totalCgst,
                'sgst' => $totalSgst,
                'financial_year' => $financialYear,
                'month' => $invoiceDate->format('F'),
                'validity' => $request->validity,
                'delivery_days' => $request->delivery_days,
                'warranty' => $request->warranty,
                'created_by' => Auth::id(),
                'inquiry_no' => $request->inquiry_no,
                'inquiry_date' => $request->inquiry_date,
                'gst_type' => $request->gst_type,
                'project_no' => $project->project_no,
                'authorized' => false,
                'work_order_status' => 'pending',
                'pbg_status' => 'pending',
                'stage' => 'draft',
                'quotation_type' => 'new'
            ]);
            
            // Create quotation items
            foreach ($request->items as $item) {
                $hsnParts = explode('-', $item['hsn']);
                $hsnCode = trim($hsnParts[0]);
                $gstPercentage = trim($hsnParts[1]);
                
                $quantity = $item['quantity'];
                $sellingPrice = $item['selling_price'];
                $amount = $quantity * $sellingPrice;
                
                $igst = 0;
                $cgst = 0;
                $sgst = 0;
                
                if ($useCgstSgst) {
                    $cgst = ($amount * $gstPercentage / 100) / 2;
                    $sgst = ($amount * $gstPercentage / 100) / 2;
                } else {
                    $igst = $amount * $gstPercentage / 100;
                }
                
                $totalAmountItem = $amount + $igst + $cgst + $sgst;
                
                Quotation::create([
                    'total_quotation_id' => $totalQuotation->id,
                    'description' => $item['description'],
                    'capacity' => $item['capacity'],
                    'hsn' => $item['hsn'],
                    'denom' => $item['denom'],
                    'quantity' => $quantity,
                    'selling_price' => $sellingPrice,
                    'igst' => $igst,
                    'cgst' => $cgst,
                    'sgst' => $sgst,
                    'amount' => $amount,
                    'total_amount' => $totalAmountItem,
                    'item_category' => $item['item_category'],
                    'item_subcategory' => $item['item_subcategory'],
                    'brand' => $item['brand'] ?? null,
                    'company_name' => $project->client,
                    'gst_number' => $project->gst,
                    'additional_remarks' => $item['additional_remarks'] ?? null,
                    'expense_type' => $item['expense_type'],
                    'sub_expense_type' => $item['sub_expense_type'],
                    'project_name' => $project->project_name,
                    'project_number' => $project->project_no,
                    'quotation_no' => $quotationNo,
                    'invoice_date' => $request->invoice_date,
                    'financial_year' => $financialYear,
                    'invoice_month' => $invoiceDate->format('F'),
                    'validity' => $request->validity,
                    'delivery_day' => $request->delivery_days,
                    'inquiry_no' => $request->inquiry_no,
                    'inquiry_date' => $request->inquiry_date,
                    'gst_type' => $request->gst_type,
                    'stock_balance' => null,
                    'cost_price' => null,
                    'mrp' => null,
                    'expiry_date' => null,
                    'item_serial_no' => null,
                    'purchase_type' => null,
                    'project_expense' => null,
                    'pdf_file_path' => null
                ]);
            }
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'quotation_no' => $quotationNo,
                'project_no' => $project->project_no,
                'company_name' => $project->client
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error creating quotation: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate quotation number based on financial year
     */
    public function generateQuotationNumber(Request $request)
    {
        $invoiceDate = Carbon::parse($request->invoice_date);
        $financialYear = $this->getFinancialYear($invoiceDate);
        $yearParts = explode('-', $financialYear);
        $yearCode = substr($yearParts[0], -2) . substr($yearParts[1], -2);
        
        $lastQuotation = TotalQuotation::where('financial_year', $financialYear)
            ->orderBy('id', 'desc')
            ->first();
        
        if ($lastQuotation) {
            $parts = explode('-', $lastQuotation->quotation_no);
            $lastNumber = (int) end($parts);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }
        
        $quotationNo = 'Q' . $yearCode . '-' . $nextNumber;
        
        return response()->json(['quotation_no' => $quotationNo]);
    }

    /**
     * Get projects for autocomplete with proper visibility filtering
     */
    public function getProjects(Request $request)
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return response()->json(['error' => 'Please login to access projects.'], 401);
        }

        $search = $request->input('search');

        // Check if user is admin (group_id 1 or 2)
        if (auth()->user()->isAdmin()) {
            // Admin users get access to ALL projects
            $projects = AddProject::where('project_name', 'like', "%$search%")
                ->orWhere('project_no', 'like', "%$search%")
                ->limit(10)
                ->get();
        } else {
            // Regular users can see projects for:
            // 1. ALL their currently assigned posts
            // 2. Posts that are in the same ACTIVE grouping as their posts (is_active = 1)
            
            // Get user's active post IDs
            $activeAssignments = auth()->user()->getActiveAssignments();
            $userPostIds = $activeAssignments->pluck('post_id')->toArray();
            
            if (!empty($userPostIds)) {
                // Start with user's own post IDs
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
                    
                    // Merge with user's own posts
                    $visiblePostIds = array_unique(array_merge($visiblePostIds, $groupedPosts));
                }
                
                // Get projects for all visible posts
                $projects = AddProject::whereIn('post_id', $visiblePostIds)
                    ->where(function($query) use ($search) {
                        $query->where('project_name', 'like', "%$search%")
                              ->orWhere('project_no', 'like', "%$search%");
                    })
                    ->limit(10)
                    ->get();
            } else {
                // No assignments = no projects visible
                $projects = collect();
            }
        }

        return response()->json($projects->map(function ($project) {
            return [
                'display' => $project->project_name . ' - ' . $project->project_no,
                'project_name' => $project->project_name,
                'project_no' => $project->project_no,
                'company_name' => $project->client,  // <-- using client as company name
                'gst_number' => $project->gst        
            ];
        }));
    }


// QuotationController.php
public function getCompanyGstType(Request $request)
{
    $companyName = $request->query('company_name');
    
    if (!$companyName) {
        return response()->json(['error' => 'Company name is required'], 400);
    }
    
    $company = CompanyGst::where('company_name', $companyName)->first();

    if ($company) {
        return response()->json([
            'gst_type' => $company->company_gst_type
        ]);
    }

    return response()->json(['message' => 'Company not found'], 404);
}

    /**
     * Get company details for selected project
     */
    public function getCompany(Request $request)
    {
        $project = AddProject::where('project_name', $request->project_name)
            ->where('project_no', $request->project_no)
            ->firstOrFail();
        
        return response()->json([
            'company' => [
                'company_name' => $project->client,
                'gst_number' => $project->gst,
            ]
        ]);
    }

    /**
     * Get subcategories for selected category
     */
    public function getSubcategories(Request $request)
    {
        $categoryValue = $request->input('category');

        if (!$categoryValue) {
            return response()->json(['message' => 'Category is required'], 422);
        }

        $tableName = (new AddSubCategory())->getTable();

        // Detect correct column name at runtime to avoid SQL errors
        if (Schema::hasColumn($tableName, 'category')) {
            $column = 'category';
        } elseif (Schema::hasColumn($tableName, 'category_name')) {
            $column = 'category_name';
        } else {
            return response()->json(['message' => 'Category column missing in subcategory table'], 500);
        }

        $subcategories = AddSubCategory::where($column, $categoryValue)
            ->orderBy('sub_category')
            ->get(['sub_category']);

        $response = $subcategories->map(static function ($row) {
            return ['subcategory_name' => $row->sub_category];
        });

        return response()->json($response);
    }

    /**
     * Get brands for autocomplete
     */
    public function getBrands(Request $request)
    {
        $search = $request->input('search');
        $brands = Brand::where('brand_name', 'like', "%$search%")->limit(10)->get();
        return response()->json($brands);
    }

    /**
     * Get templates for autocomplete
     */
    public function getTemplates(Request $request)
    {
        $search = $request->input('search');
        
        $templates = TotalQuotation::where(function($q) use ($search) {
                $q->where('quotation_no', 'like', "%$search%")
                  ->orWhere('project_name_no', 'like', "%$search%")
                  ->orWhere('company_name', 'like', "%$search%");
            })
            ->limit(10)
            ->get();
        
        return response()->json($templates);
        }

    /**
     * Get template data for selected template
     */
    public function getTemplateData(Request $request)
    {
        $totalQuotation = TotalQuotation::where('quotation_no', $request->quotation_no)
            ->with('items')
            ->firstOrFail();

        return response()->json([
            'items' => $totalQuotation->items
        ]);
    }

    /**
     * Helper method to get financial year from date
     */
    private function getFinancialYear($date)
    {
        $year = $date->format('Y');
        $month = $date->format('m');
        
        if ($month < 4) {
            return ($year - 1) . '-' . $year;
        } else {
            return $year . '-' . ($year + 1);
        }
    }
        }