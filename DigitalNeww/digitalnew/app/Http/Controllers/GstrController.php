<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class GstrController extends Controller
{
    /**
     * Display the GSTR preparation page
     */
    public function prepareGstr(Request $request)
    {
        // Check if user has permission to prepare GSTR
        if (!auth()->user()->hasPermission('prepare_gstr')) {
            return redirect()->back()->with('error', 'You do not have permission to prepare GSTR.');
        }
        
        // Get current financial year
        $currentYear = date('Y');
        $currentMonth = date('n');
        $currentFinancialYear = ($currentMonth >= 4) ? $currentYear . '-' . ($currentYear + 1) : ($currentYear - 1) . '-' . $currentYear;
        
        // Get financial years from database based on invoice_date
        $financialYearsFromDB = DB::table('total_sell_invoice')
            ->select(DB::raw('
                CASE 
                    WHEN MONTH(invoice_date) >= 4 THEN CONCAT(YEAR(invoice_date), "-", YEAR(invoice_date) + 1)
                    ELSE CONCAT(YEAR(invoice_date) - 1, "-", YEAR(invoice_date))
                END as financial_year
            '))
            ->distinct()
            ->orderBy('financial_year', 'desc')
            ->pluck('financial_year')
            ->toArray();
        
        // If no data exists, use current financial year
        $financialYears = !empty($financialYearsFromDB) ? $financialYearsFromDB : [$currentFinancialYear];

        // Use query builder (don't call ->get() until after applying filters)
        $query = DB::table('total_sell_invoice');

        // GST Type filter
        $selectedGstType = $request->get('gst_type');
        if ($selectedGstType) {
            $query->where('gst_type', $selectedGstType);
        }

        // Financial year filter - default to current financial year
        $selectedFinancialYear = $request->get('financial_year', $currentFinancialYear);
        if ($selectedFinancialYear) {
            $startYear = (int)substr($selectedFinancialYear, 0, 4);
            $endYear = $startYear + 1;
            $query->whereBetween('invoice_date', [
                $startYear . '-04-01',
                $endYear . '-03-31'
            ]);
        }

        // Date filter (if provided, override financial year filter)
        if ($request->filled('from_date')) {
            $query->whereDate('invoice_date', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('invoice_date', '<=', $request->to_date);
        }

        // Restrict by user (admins see all, others only their own)
        $user = Auth::user();
        // Let all users see all invoices for now
        // if (!in_array($user->id, [1, 2])) {
        //     $query->where('created_by', $user->id);
        // }

        // Fetch records
        $invoices = $query->orderBy('created_date', 'desc')->get();

        // Get completed quarters for the selected financial year
        $completedQuarters = $this->getCompletedQuarters($selectedFinancialYear);
        
        // Get available quarters (not completed yet)
        $availableQuarters = $this->getAvailableQuarters($selectedFinancialYear, $completedQuarters);

        // Get disabled months (when their quarter is filed)
        $disabledMonths = $this->getDisabledMonths($selectedFinancialYear);

        // Debug logging
        Log::info('Quarter Debug Info:', [
            'financial_year' => $selectedFinancialYear,
            'completed_quarters' => $completedQuarters,
            'available_quarters' => $availableQuarters,
            'disabled_months' => $disabledMonths
        ]);

        return view('gst.prepare_gstr', compact('invoices', 'financialYears', 'currentFinancialYear', 'selectedFinancialYear', 'selectedGstType', 'completedQuarters', 'availableQuarters', 'disabledMonths'));
    }

    /**
     * Create GSTR draft with selected invoices
     */
    public function createDraft(Request $request)
    {
        // Check if user has permission to prepare GSTR
        if (!auth()->user()->hasPermission('prepare_gstr')) {
            return redirect()->back()->with('error', 'You do not have permission to create GSTR draft.');
        }
        
        $request->validate([
            'gst_type' => 'nullable|string',
            'financial_year' => 'required|string',
            'quarter' => 'required|string',
            'selectedRows' => 'required|string'
        ]);

        $financialYear = $request->input('financial_year');
        $quarter = $request->input('quarter');
        $selectedRows = json_decode($request->input('selectedRows'), true);

        if (!is_array($selectedRows) || empty($selectedRows)) {
            return redirect()->back()->with('error', 'No invoices selected for GSTR draft');
        }

        // Validate quarter selection
        $completedQuarters = $this->getCompletedQuarters($financialYear);
        
        // Check if quarter is already completed
        if (in_array($quarter, $completedQuarters)) {
            return redirect()->back()->with('error', 'This quarter has already been filed. Please select another quarter.');
        }

        // Get GST types from selected invoices
        $gstTypes = $this->getGstTypesFromSelectedInvoices($selectedRows);

        // Store the draft data in session for the draft page
        session([
            'gstr_draft' => [
                'gst_types' => $gstTypes,
                'financial_year' => $financialYear,
                'quarter' => $quarter,
                'selected_invoices' => $selectedRows
            ]
        ]);

        // Debug: Log the session data
        Log::info('GSTR Draft created:', [
            'gst_types' => $gstTypes,
            'financial_year' => $financialYear,
            'quarter' => $quarter,
            'selected_invoices' => $selectedRows
        ]);

        return redirect()->route('gstr.draft.show');
    }

    /**
     * Display the GSTR draft page
     */
    public function showDraft()
    {
        // Check if user has permission to prepare GSTR
        if (!auth()->user()->hasPermission('prepare_gstr')) {
            return redirect()->back()->with('error', 'You do not have permission to view GSTR draft.');
        }
        
        $draftData = session('gstr_draft');
        
        if (!$draftData) {
            return redirect()->route('gstr.prepare')->with('error', 'No draft data found');
        }

        // Get invoice details for selected invoices
        $invoiceDetails = DB::table('details_sell_invoice')
            ->whereIn('invoice_no', $draftData['selected_invoices'])
            ->orderBy('invoice_no')
            ->orderBy('hsn_gst')
            ->orderBy('id')
            ->get();

        // Group by invoice number first, then by HSN code
        $groupedDetails = $invoiceDetails->groupBy(function ($item) {
            return $item->invoice_no . '_' . $item->hsn_gst;
        });

        // Create a more structured grouping for display
        $structuredData = [];
        foreach ($invoiceDetails->groupBy('invoice_no') as $invoiceNo => $items) {
            $structuredData[$invoiceNo] = $items->groupBy('hsn_gst');
        }

        // Group invoice details by GST type for better organization
        $invoiceDetailsByGstType = $invoiceDetails->groupBy('gst_type');

        return view('gst.draft_gst', compact('draftData', 'invoiceDetails', 'groupedDetails', 'structuredData', 'invoiceDetailsByGstType'));
    }

    /**
     * Prepare GSTR - Update the database with GSTR details
     */
    public function prepareGstrFinal(Request $request)
    {
        // Check if user has permission to prepare GSTR
        if (!auth()->user()->hasPermission('prepare_gstr')) {
            return redirect()->back()->with('error', 'You do not have permission to prepare GSTR.');
        }
        
        $draftData = session('gstr_draft');
        
        if (!$draftData) {
            return redirect()->route('gstr.prepare')->with('error', 'No draft data found');
        }

        $financialYear = $draftData['financial_year'];
        $quarter = $draftData['quarter'];
        $selectedInvoices = $draftData['selected_invoices'];

        DB::beginTransaction();

        try {
            // Update details_sell_invoice table
            DB::table('details_sell_invoice')
                ->whereIn('invoice_no', $selectedInvoices)
                ->update([
                    'gstr_financial_year' => $financialYear,
                    'gstr_quarter' => $quarter,
                    'updated_at' => now()
                ]);

            // Update total_sell_invoice table
            DB::table('total_sell_invoice')
                ->whereIn('invoice_no', $selectedInvoices)
                ->update([
                    'gstr_financial_year' => $financialYear,
                    'gstr_quarter' => $quarter,
                    'updated_at' => now()
                ]);

            DB::commit();

            // Clear the draft session data
            session()->forget('gstr_draft');

            return redirect()->route('gstr.prepare')->with('success', 'GSTR prepared successfully for ' . count($selectedInvoices) . ' invoices');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to prepare GSTR: ' . $e->getMessage());
        }
    }

    /**
     * Get completed quarters for a financial year
     */
    private function getCompletedQuarters($financialYear)
    {
        // Get quarters that have GSTR data (both quarterly and monthly filings)
        $completedQuarters = DB::table('total_sell_invoice')
            ->where('gstr_financial_year', $financialYear)
            ->whereNotNull('gstr_quarter')
            ->where('gstr_quarter', '!=', '')
            ->where('gstr_quarter', '!=', null)
            ->distinct()
            ->pluck('gstr_quarter')
            ->toArray();

        // Also check if all months of a quarter are completed
        $quarterMonths = [
            'quarter1' => ['April', 'May', 'June'],
            'quarter2' => ['July', 'August', 'September'],
            'quarter3' => ['October', 'November', 'December'],
            'quarter4' => ['January', 'February', 'March']
        ];

        foreach ($quarterMonths as $quarter => $months) {
            $completedMonths = $this->getCompletedMonths($financialYear, $months);
            // If all 3 months of a quarter are completed, add the quarter to completed list
            if (count($completedMonths) === 3) {
                if (!in_array($quarter, $completedQuarters)) {
                    $completedQuarters[] = $quarter;
                }
            }
        }

        // Debug logging
        Log::info('Completed Quarters Query Result:', [
            'financial_year' => $financialYear,
            'completed_quarters' => $completedQuarters,
            'query_count' => DB::table('total_sell_invoice')
                ->where('gstr_financial_year', $financialYear)
                ->whereNotNull('gstr_quarter')
                ->where('gstr_quarter', '!=', '')
                ->count()
        ]);

        return $completedQuarters;
    }

    /**
     * Get completed months for a financial year
     */
    private function getCompletedMonths($financialYear, $months = null)
    {
        $query = DB::table('total_sell_invoice')
            ->where('gstr_financial_year', $financialYear)
            ->whereNotNull('gstr_quarter')
            ->where('gstr_quarter', '!=', '')
            ->where('gstr_quarter', '!=', null);

        // If specific months are provided, filter by them
        if ($months) {
            $query->whereIn('gstr_quarter', $months);
        }

        $completedMonths = $query->distinct()
            ->pluck('gstr_quarter')
            ->toArray();

        return $completedMonths;
    }

    /**
     * Get months that should be disabled (when their quarter is filed)
     */
    private function getDisabledMonths($financialYear)
    {
        $disabledMonths = [];
        $quarterMonths = [
            'quarter1' => ['April', 'May', 'June'],
            'quarter2' => ['July', 'August', 'September'],
            'quarter3' => ['October', 'November', 'December'],
            'quarter4' => ['January', 'February', 'March']
        ];

        // Check if any quarter is filed as a whole (quarterly filing)
        $completedQuarters = DB::table('total_sell_invoice')
            ->where('gstr_financial_year', $financialYear)
            ->whereIn('gstr_quarter', ['quarter1', 'quarter2', 'quarter3', 'quarter4'])
            ->distinct()
            ->pluck('gstr_quarter')
            ->toArray();

        // If a quarter is filed, disable all its months
        foreach ($completedQuarters as $quarter) {
            if (isset($quarterMonths[$quarter])) {
                $disabledMonths = array_merge($disabledMonths, $quarterMonths[$quarter]);
            }
        }

        // Also add individual months that are filed
        $completedMonths = DB::table('total_sell_invoice')
            ->where('gstr_financial_year', $financialYear)
            ->whereIn('gstr_quarter', ['April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December', 'January', 'February', 'March'])
            ->distinct()
            ->pluck('gstr_quarter')
            ->toArray();

        $disabledMonths = array_merge($disabledMonths, $completedMonths);

        return array_unique($disabledMonths);
    }

    /**
     * Get GST types from selected invoices
     */
    private function getGstTypesFromSelectedInvoices($selectedInvoices)
    {
        // Get GST types from details_sell_invoice table for selected invoices
        $gstTypes = DB::table('details_sell_invoice')
            ->whereIn('invoice_no', $selectedInvoices)
            ->whereNotNull('gst_type')
            ->where('gst_type', '!=', '')
            ->distinct()
            ->pluck('gst_type')
            ->toArray();

        // If no GST types found, try to get from total_sell_invoice table
        if (empty($gstTypes)) {
            $gstTypes = DB::table('total_sell_invoice')
                ->whereIn('invoice_no', $selectedInvoices)
                ->whereNotNull('gst_type')
                ->where('gst_type', '!=', '')
                ->distinct()
                ->pluck('gst_type')
                ->toArray();
        }

        // If still no GST types found, default to GST
        if (empty($gstTypes)) {
            $gstTypes = ['GST'];
        }

        return $gstTypes;
    }

    /**
     * Check if a quarter is fully completed (all invoices filed)
     */
    private function isQuarterFullyCompleted($financialYear, $quarter)
    {
        $startYear = (int)substr($financialYear, 0, 4);
        
        // Define quarter months
        $quarterMonths = [
            'quarter1' => ['April', 'May', 'June'],
            'quarter2' => ['July', 'August', 'September'],
            'quarter3' => ['October', 'November', 'December'],
            'quarter4' => ['January', 'February', 'March']
        ];

        if (!isset($quarterMonths[$quarter])) {
            return false;
        }

        $months = $quarterMonths[$quarter];
        $startMonth = $months[0];
        $endMonth = end($months);

        // Get start and end dates for the quarter
        $startDate = $this->getQuarterStartDate($startYear, $startMonth);
        $endDate = $this->getQuarterEndDate($startYear, $endMonth);

        // Count total invoices in this quarter
        $totalInvoices = DB::table('total_sell_invoice')
            ->whereBetween('invoice_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->count();

        // Count invoices already filed for this quarter
        $filedInvoices = DB::table('total_sell_invoice')
            ->whereBetween('invoice_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->where('gstr_financial_year', $financialYear)
            ->where('gstr_quarter', $quarter)
            ->count();

        return $totalInvoices > 0 && $totalInvoices === $filedInvoices;
    }

    /**
     * Get quarter start date
     */
    private function getQuarterStartDate($startYear, $month)
    {
        $monthMap = [
            'April' => 4, 'May' => 5, 'June' => 6,
            'July' => 7, 'August' => 8, 'September' => 9,
            'October' => 10, 'November' => 11, 'December' => 12,
            'January' => 1, 'February' => 2, 'March' => 3
        ];

        $monthNumber = $monthMap[$month];
        $year = ($monthNumber >= 4) ? $startYear : $startYear + 1;
        
        return now()->setYear($year)->setMonth($monthNumber)->startOfMonth();
    }

    /**
     * Get available quarters (not completed yet)
     */
    private function getAvailableQuarters($financialYear, $completedQuarters)
    {
        // Define all quarters
        $allQuarters = ['quarter1', 'quarter2', 'quarter3', 'quarter4'];
        
        // Return quarters that are not completed
        $availableQuarters = array_diff($allQuarters, $completedQuarters);
        
        return array_values($availableQuarters);
    }

    /**
     * Get previous quarter
     */
    private function getPreviousQuarter($currentQuarter)
    {
        $quarterMap = [
            'quarter2' => 'quarter1',
            'quarter3' => 'quarter2',
            'quarter4' => 'quarter3',
            'quarter1' => 'quarter4' // Previous year's quarter4
        ];

        return $quarterMap[$currentQuarter] ?? null;
    }

    /**
     * Get quarter end date
     */
    private function getQuarterEndDate($startYear, $month)
    {
        $monthMap = [
            'April' => 4, 'May' => 5, 'June' => 6,
            'July' => 7, 'August' => 8, 'September' => 9,
            'October' => 10, 'November' => 11, 'December' => 12,
            'January' => 1, 'February' => 2, 'March' => 3
        ];

        $monthNumber = $monthMap[$month];
        $year = ($monthNumber >= 4) ? $startYear : $startYear + 1;
        
        // Get last day of the month
        return now()->setYear($year)->setMonth($monthNumber)->endOfMonth();
    }

    /**
     * Validate quarter selection
     */
    public function validateQuarter(Request $request)
    {
        // Check if user has permission to prepare GSTR
        if (!auth()->user()->hasPermission('prepare_gstr')) {
            return response()->json([
                'valid' => false,
                'message' => 'You do not have permission to validate quarter.'
            ], 403);
        }
        
        $financialYear = $request->input('financial_year');
        $quarter = $request->input('quarter');

        $completedQuarters = $this->getCompletedQuarters($financialYear);
        
        // Check if quarter is already completed
        if (in_array($quarter, $completedQuarters)) {
            return response()->json([
                'valid' => false,
                'message' => 'This quarter has already been filed. Please select another quarter.'
            ]);
        }

        return response()->json(['valid' => true]);
    }

    /**
     * Display all prepared GSTR data
     */
    public function allPreparedGstr(Request $request)
    {
        // Check if user has permission to view GSTR
        if (!auth()->user()->hasPermission('view_gstr')) {
            return redirect()->back()->with('error', 'You do not have permission to view prepared GSTR.');
        }
        
        // Get current financial year
        $currentYear = date('Y');
        $currentMonth = date('n');
        $currentFinancialYear = ($currentMonth >= 4) ? $currentYear . '-' . ($currentYear + 1) : ($currentYear - 1) . '-' . $currentYear;
        
        // Get financial years from database based on GSTR data
        $financialYearsFromDB = DB::table('total_sell_invoice')
            ->whereNotNull('gstr_financial_year')
            ->where('gstr_financial_year', '!=', '') 
            ->distinct()
            ->orderBy('gstr_financial_year', 'desc')
            ->pluck('gstr_financial_year')
            ->toArray();
        
        // If no data exists, use current financial year
        $financialYears = !empty($financialYearsFromDB) ? $financialYearsFromDB : [$currentFinancialYear];

        // Use query builder for filtering
        $query = DB::table('details_sell_invoice')
            ->whereNotNull('gstr_financial_year')
            ->where('gstr_financial_year', '!=', '');

        // Financial year filter - default to current financial year
        $selectedFinancialYear = $request->get('financial_year', $currentFinancialYear);
        if ($selectedFinancialYear) {
            $query->where('gstr_financial_year', $selectedFinancialYear);
        }

        // GST Type filter
        $selectedGstType = $request->get('gst_type');
        if ($selectedGstType) {
            $query->where('gst_type', $selectedGstType);
        }

        // Quarter/Month filter
        $selectedQuarter = $request->get('quarter');
        if ($selectedQuarter) {
            // If it's a quarter selection, include both quarterly and monthly data
            if (in_array($selectedQuarter, ['quarter1', 'quarter2', 'quarter3', 'quarter4'])) {
                $quarterMonths = [
                    'quarter1' => ['quarter1', 'April', 'May', 'June'],
                    'quarter2' => ['quarter2', 'July', 'August', 'September'],
                    'quarter3' => ['quarter3', 'October', 'November', 'December'],
                    'quarter4' => ['quarter4', 'January', 'February', 'March']
                ];
                
                if (isset($quarterMonths[$selectedQuarter])) {
                    $query->whereIn('gstr_quarter', $quarterMonths[$selectedQuarter]);
                }
            } else {
                // If it's a specific month, show only that month
                $query->where('gstr_quarter', $selectedQuarter);
            }
        }

        // HSN Code filter
        $selectedHsnCode = $request->get('hsn_code');
        if ($selectedHsnCode) {
            $query->where('hsn_gst', $selectedHsnCode);
        }

        // Restrict by user (admins see all, others only their own)
        $user = Auth::user();
        if (!in_array($user->id, [1, 2])) {
            $query->where('created_by', $user->id);
        }

        // Fetch records
        $invoiceDetails = $query->orderBy('invoice_no')
            ->orderBy('hsn_gst')
            ->orderBy('id')
            ->get();

        // Group invoice details by GST type for better organization
        $invoiceDetailsByGstType = $invoiceDetails->groupBy('gst_type');

        // Create structured data for display
        $structuredData = [];
        foreach ($invoiceDetails->groupBy('invoice_no') as $invoiceNo => $items) {
            $structuredData[$invoiceNo] = $items->groupBy('hsn_gst');
        }

        // Get available GST types for filter
        $availableGstTypes = DB::table('details_sell_invoice')
            ->whereNotNull('gstr_financial_year')
            ->where('gstr_financial_year', '!=', '')
            ->whereNotNull('gst_type')
            ->where('gst_type', '!=', '')
            ->distinct()
            ->pluck('gst_type')
            ->toArray();

        // Get available quarters/months for filter
        $availableQuarters = DB::table('details_sell_invoice')
            ->whereNotNull('gstr_financial_year')
            ->where('gstr_financial_year', '!=', '')
            ->whereNotNull('gstr_quarter')
            ->where('gstr_quarter', '!=', '')
            ->distinct()
            ->pluck('gstr_quarter')
            ->toArray();

        // Get available HSN codes for filter
        $availableHsnCodes = DB::table('details_sell_invoice')
            ->whereNotNull('gstr_financial_year')
            ->where('gstr_financial_year', '!=', '')
            ->whereNotNull('hsn_gst')
            ->where('hsn_gst', '!=', '')
            ->distinct()
            ->orderBy('hsn_gst')
            ->pluck('hsn_gst')
            ->toArray();

        return view('gst.all_prepared_gstr', compact(
            'invoiceDetails', 
            'structuredData', 
            'invoiceDetailsByGstType',
            'financialYears', 
            'currentFinancialYear', 
            'selectedFinancialYear', 
            'selectedGstType', 
            'selectedQuarter',
            'selectedHsnCode',
            'availableGstTypes',
            'availableQuarters',
            'availableHsnCodes'
        ));
    }

    /**
     * Export prepared GSTR data to Excel
     */
    public function exportPreparedGstr(Request $request)
    {
        // Check if user has permission to view GSTR
        if (!auth()->user()->hasPermission('view_gstr')) {
            return redirect()->back()->with('error', 'You do not have permission to export GSTR data.');
        }
        
        // Get current financial year
        $currentYear = date('Y');
        $currentMonth = date('n');
        $currentFinancialYear = ($currentMonth >= 4) ? $currentYear . '-' . ($currentYear + 1) : ($currentYear - 1) . '-' . $currentYear;

        // Use query builder for filtering
        $query = DB::table('details_sell_invoice')
            ->whereNotNull('gstr_financial_year')
            ->where('gstr_financial_year', '!=', '');

        // Financial year filter - default to current financial year
        $selectedFinancialYear = $request->get('financial_year', $currentFinancialYear);
        if ($selectedFinancialYear) {
            $query->where('gstr_financial_year', $selectedFinancialYear);
        }

        // GST Type filter
        $selectedGstType = $request->get('gst_type');
        if ($selectedGstType) {
            $query->where('gst_type', $selectedGstType);
        }

        // Quarter/Month filter
        $selectedQuarter = $request->get('quarter');
        if ($selectedQuarter) {
            // If it's a quarter selection, include both quarterly and monthly data
            if (in_array($selectedQuarter, ['quarter1', 'quarter2', 'quarter3', 'quarter4'])) {
                $quarterMonths = [
                    'quarter1' => ['quarter1', 'April', 'May', 'June'],
                    'quarter2' => ['quarter2', 'July', 'August', 'September'],
                    'quarter3' => ['quarter3', 'October', 'November', 'December'],
                    'quarter4' => ['quarter4', 'January', 'February', 'March']
                ];
                
                if (isset($quarterMonths[$selectedQuarter])) {
                    $query->whereIn('gstr_quarter', $quarterMonths[$selectedQuarter]);
                }
            } else {
                // If it's a specific month, show only that month
                $query->where('gstr_quarter', $selectedQuarter);
            }
        }

        // HSN Code filter
        $selectedHsnCode = $request->get('hsn_code');
        if ($selectedHsnCode) {
            $query->where('hsn_gst', $selectedHsnCode);
        }

        // Restrict by user (admins see all, others only their own)
        $user = Auth::user();
        if (!in_array($user->id, [1, 2])) {
            $query->where('created_by', $user->id);
        }

        // Fetch records
        $invoiceDetails = $query->orderBy('invoice_no')
            ->orderBy('hsn_gst')
            ->orderBy('id')
            ->get();

        // Create CSV content with proper escaping
        $csvContent = "Client Name,GST Number,Invoice No,Invoice Date,HSN Code,Item Description,Quantity,Unit Price,Amount,IGST,CGST,SGST,Total,GST Type\n";
        
        foreach ($invoiceDetails as $item) {
            $itemAmount = $item->unit_price * $item->quantity;
            
            // Properly escape CSV values
            $csvRow = [
                $this->escapeCsvValue($item->client_name),
                $this->escapeCsvValue($item->gst_number ?? 'N/A'),
                $this->escapeCsvValue($item->invoice_no),
                $this->escapeCsvValue($item->invoice_date),
                $this->escapeCsvValue($item->hsn_gst),
                $this->escapeCsvValue($item->item_description),
                $this->escapeCsvValue($item->quantity),
                $this->escapeCsvValue(number_format($item->unit_price, 2)),
                $this->escapeCsvValue(number_format($itemAmount, 2)),
                $this->escapeCsvValue(number_format($item->igst, 2)),
                $this->escapeCsvValue(number_format($item->cgst, 2)),
                $this->escapeCsvValue(number_format($item->sgst, 2)),
                $this->escapeCsvValue(number_format($item->total, 2)),
                $this->escapeCsvValue($item->gst_type ?? 'N/A')
            ];
            
            $csvContent .= implode(',', $csvRow) . "\n";
        }

        // Set headers for file download with Excel compatibility
        $filename = 'prepared_gstr_' . $selectedFinancialYear . '_' . date('Y-m-d_H-i-s') . '.csv';
        
        return response($csvContent)
            ->header('Content-Type', 'text/csv; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Cache-Control', 'no-cache, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    /**
     * Escape CSV value to handle commas, quotes, and newlines
     */
    private function escapeCsvValue($value)
    {
        // Convert to string and handle null values
        $value = (string) $value;
        
        // If value contains comma, quote, or newline, wrap in quotes and escape quotes
        if (strpos($value, ',') !== false || strpos($value, '"') !== false || strpos($value, "\n") !== false || strpos($value, "\r") !== false) {
            $value = '"' . str_replace('"', '""', $value) . '"';
        }
        
        return $value;
    }
}
