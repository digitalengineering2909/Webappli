<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TotalQuotation;
use App\Models\Quotation;
use App\Models\CompanyGst;
use App\Models\AddProject;
use App\Models\CompanyMain;
use Illuminate\Http\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PrintQuotesController extends Controller
{
    public function print($quotation_no)
    {
        // Fetch quotation details
        $quotation = TotalQuotation::where('quotation_no', $quotation_no)->firstOrFail();

        // Fetch quotation items
        $items = Quotation::where('quotation_no', $quotation_no)->get();

        

        $company_name = $quotation->company_name;

        $gst_code = $quotation->gst_number;  
        $state_code = substr($gst_code, 0, 2);

        



        // Extract project
        $project = $quotation->project_name_no;
        $hyphen_pos = strpos($project, '-');
        if ($hyphen_pos !== false) {
            $project_name = trim(substr($project, 0, $hyphen_pos));
            $project_no = trim(substr($project, $hyphen_pos + 1));
        } else {
            $project_name = $project;
            $project_no = '';
        }

        // Fetch department from AddProject first to get GST number
        $department_name = '';
        $projectRecord = AddProject::where('client', $company_name)
            ->where('project_name', $project_name)
            ->where('project_no', $project_no)
            ->first();

        if ($projectRecord) {
            $hyphen_pos = strpos($projectRecord->department_name, '-');
            $department_name = $hyphen_pos !== false
                ? trim(substr($projectRecord->department_name, $hyphen_pos + 1))
                : $projectRecord->department_name;
        }

        // Fetch company GST details using both company_name and GST number
        // First try to get GST from project record, if not available use quotation GST
        $gst_number = $projectRecord ? $projectRecord->gst : $quotation->gst_number;
        
        // Use both company_name and gst_number to get correct company details
        if ($gst_number) {
            $company = CompanyGst::where('company_name', $company_name)
                ->where('gst_number', $gst_number)
                ->first();
        } else {
            // Fallback to company_name only if GST not available
            $company = CompanyGst::where('company_name', $company_name)->first();
        }

         // Global data fetch (company_gst where id = 1)
    // $global_data = CompanyGst::where('id', 1)->first();

    $global_data = CompanyGst::with('companyMain')->where('id', 1)->first();

    // Calculate BQ Date to display
    $bqDateToShow = null;
    if ($quotation->display_bq_date) {
        $bqDateToShow = $quotation->display_bq_date->format('d-m-Y');
    } elseif ($company && $company->company_gst_type == 'GST' && $quotation->quotation_date) {
        $bqDateToShow = \Carbon\Carbon::parse($quotation->quotation_date)->format('d-m-Y');
    }

    // dd($global_data->toArray());



    return view('quotations.print_quotes', compact(
        'quotation',
        'items',
        'company',
        'company_name',
        // 'after_hyphen',
        'project_name',
        'project_no',
        'state_code',
        'department_name',
        'global_data',   // <-- yaha send kar diya
        'bqDateToShow'
    ));

        
    }

    public function authorizeQuote(Request $request)
    {
        try {
            $quotationNo   = $request->input('quotation');
            $quotationType = $request->input('quotation_type');

            // 1. Fetch quotation details
            $quotationRows = DB::table('quotations')
                ->where('quotation_no', $quotationNo)
                ->get();

            if ($quotationRows->isEmpty()) {
                return response()->json(['success' => false, 'message' => 'Quotation not found'], 404);
            }

            $projectMonth   = date('F');
            $date           = date('Y-m-d');
            $projectExpense = 'additional';
            $success        = true;

            // 2. Extract project name from the first row
            $firstRow     = $quotationRows->first();
            $projectName  = $firstRow->project_number;

            // dd($projectName);

            

            // 3. Fetch project details from add_project
            $project = DB::table('add_project')->where('project_no', $projectName)->first();

            if ($project) {
                $projectName1 = $project->client . '-' . $project->project_name . '-' . $project->department_name . '-' . $project->start_date;
            } else {
                return response()->json(['success' => false, 'message' => 'Project not found for given quotation'], 404);
            }

            $totalAmount = 0;
            $companyName = '';

            // 4. Loop through quotation rows
            foreach ($quotationRows as $row) {

                // Insert into details_purchase_invoice
                $lastInsertId = DB::table('details_purchase_invoice')->insertGetId([
                    'description'       => $row->description,
                    'capacity'          => $row->capacity,
                    'hsn'               => $row->hsn,
                    'denom'             => $row->denom,
                    'quantity'          => $row->quantity,
                    'igst'              => $row->igst,
                    'cgst'              => $row->cgst,
                    'sgst'              => $row->sgst,
                    'amount'            => $row->amount,
                    'total_amount'      => $row->total_amount,
                    'selling_price'     => $row->selling_price,
                    'item_category'     => $row->item_category,
                    'item_subcategory'  => $row->item_subcategory,
                    'brand'             => $row->brand,
                    'company_name_gst'  => $row->company_name,
                    'expiry_date'       => $row->expiry_date,
                    'additional_remarks'=> $row->additional_remarks,
                    'expense_type'      => $row->expense_type,
                    'sub_expense_type'  => $row->sub_expense_type,
                    'project_name'      => $row->project_number,
                    'quotation_no'      => $row->quotation_no,
                    'invoice_date'      => $row->invoice_date,
                    'financial_year'    => $row->financial_year,
                    'invoice_month'     => $row->invoice_month,
                    'inquiry_no'        => $row->inquiry_no,
                    'inquiry_date'      => $row->inquiry_date,
                    'validity'          => $row->validity,
                    'delivery_day'      => $row->delivery_day,
                    'sell_quantity'     => $row->quantity
                    
                ]);

                // Insert into detail_item_consumption
                DB::table('detail_item_consumption')->insert([
                    'company_name'       => $row->company_name,
                    'project_name'       => $projectName1,
                    'project_expense'    => $projectExpense,
                    'rate'               => $row->selling_price,
                    'quantity'           => $row->quantity,
                    'cgst'               => $row->cgst,
                    'sgst'               => $row->sgst,
                    'igst'               => $row->igst,
                    'amount'             => $row->amount,
                    'total'              => $row->total_amount,
                    'date'               => $date,
                    'hsn_code'           => $row->hsn,
                    'project_month'      => $row->invoice_month,
                    'financial_year'     => $row->financial_year,
                    // 'project_name1'      => $row->project_name1,
                    'purchase_invoice_id'=> $lastInsertId,
                    'description'        => $row->description,
                    'denom'              => $row->denom,
                    'project_no'         => $row->project_number,
                    'quotation_no'       => $row->quotation_no,
                    'created_by'         => Auth::id(),
                ]);

                $totalAmount += $row->total_amount;
                $companyName  = $row->company_name;
            }

            // 5. Update total_item_consumption
            DB::table('total_item_consumption')
                ->where('project_no', $projectName)
                ->update([
                    'total_amount' => DB::raw("total_amount + $totalAmount")
                ]);

            // 6. Update total_quotation
            DB::table('total_quotations')
                ->where('quotation_no', $quotationNo)
                ->update([
                    'authorized'     => 1,
                    'quotation_type' => $quotationType,
                    'stage'          => 'Quotatin Created'
                ]);

            return response()->json(['success' => true, 'message' => 'Inserted successfully!']);
        } catch (\Exception $e) {
            Log::error('AuthorizeQuote error: ' . $e->getMessage());
            Log::error($e->getTraceAsString());
            return response()->json([
                'success' => false,
                'message' => 'Server error: ' . $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    }

    public function saveBqDate(Request $request)
    {
        try {
            $quotationNo = $request->input('quotation_no');
            $displayBqDate = $request->input('display_bq_date');

            if (!$quotationNo) {
                return response()->json(['success' => false, 'message' => 'Quotation number is required'], 400);
            }

            $quotation = TotalQuotation::where('quotation_no', $quotationNo)->first();

            if (!$quotation) {
                return response()->json(['success' => false, 'message' => 'Quotation not found'], 404);
            }

            $quotation->display_bq_date = $displayBqDate ? $displayBqDate : null;
            $quotation->save();

            return response()->json([
                'success' => true, 
                'message' => 'BQ Date saved successfully',
                'display_bq_date' => $quotation->display_bq_date ? $quotation->display_bq_date->format('d-m-Y') : null
            ]);
        } catch (\Exception $e) {
            Log::error('SaveBqDate error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Server error: ' . $e->getMessage()
            ], 500);
        }
    }

}
