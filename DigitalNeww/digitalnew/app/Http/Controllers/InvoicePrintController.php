<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DetailsSellInvoice;
use App\Models\TotalSellInvoice;
use App\Models\Quotation;
use App\Models\CompanyGst;
use App\Models\CompanyMain;
use App\Models\AddProject;
use Illuminate\Support\Facades\DB;

class InvoicePrintController extends Controller
{
    public function show($invoice_no)
    {
        // Check if user has permission to view invoices
        if (!auth()->user()->hasPermission('view_invoices')) {
            return redirect()->back()->with('error', 'You do not have permission to view invoices.');
        }
        
        // Get invoice details
        $items = DB::table('details_sell_invoice')
        ->where('invoice_no', $invoice_no)
        ->get();

        // Convert DB stdClass rows to arrays so the Blade view can use array-access
        $items = collect($items)->map(function ($row) {
            return (array) $row;
        })->toArray();

        // Compute totals: pre-GST amount, GST amount (sum of igst/cgst/sgst) and grand total
        $amount = 0.0;
        $gstAmount = 0.0;
        $hsnGstDetails = [];

        foreach ($items as $row) {
            // pre-gst amount: prefer an explicit 'amount' column if present, otherwise unit_price * quantity
            $rowAmount = 0.0;
            if (isset($row['amount'])) {
                $rowAmount = (float) $row['amount'];
            } else {
                $unitPrice = isset($row['unit_price']) ? (float) $row['unit_price'] : (float) ($row['rate'] ?? 0);
                $quantity = isset($row['quantity']) ? (float) $row['quantity'] : 0.0;
                $rowAmount = $unitPrice * $quantity;
            }

            $rowIgst = isset($row['igst']) ? (float) $row['igst'] : 0.0;
            $rowCgst = isset($row['cgst']) ? (float) $row['cgst'] : 0.0;
            $rowSgst = isset($row['sgst']) ? (float) $row['sgst'] : 0.0;

            $amount += $rowAmount;
            $gstAmount += ($rowIgst + $rowCgst + $rowSgst);

            $hsnGstDetails[] = [
                'hsn'  => $row['hsn_gst'] ?? ($row['hsn'] ?? null),
                'igst' => $rowIgst,
                'cgst' => $rowCgst,
                'sgst' => $rowSgst,
            ];
        }

        $totalGst = $gstAmount;
        $totalAmount = $amount + $gstAmount;

        // Amount in words
        $amountInWords = $this->convertNumberToWord($totalAmount);

        // Get single invoice data
        $invoiceData = DB::table('details_sell_invoice')
        ->where('invoice_no', $invoice_no)
        ->first();

        if (!$invoiceData) {
            abort(404, 'Invoice not found');
        }

        // Get totals
        $totalData = DB::table('total_sell_invoice')
        ->where('invoice_no', $invoice_no)
        ->first();

        // Quotation details
        $quotation = null;
        if ($totalData && $totalData->quotation_no) {
            $quotation = Quotation::where('quotation_no', $totalData->quotation_no)->first();
        }

        // Format date
        $formattedDate = null;
        if ($invoiceData->invoice_date) {
            $formattedDate = \Carbon\Carbon::parse($invoiceData->invoice_date)->format('d-m-Y');
        }

        
        $companyName = $totalData->company_name;

        // $department_name = '';
        $projectRecord = AddProject::where('client', $companyName)
            // ->where('project_name', $firstItem->project_name)
            ->where('project_no', $totalData->project_no)
            ->first();

        // Fetch company GST details using both company_name and GST number
        // First try to get GST from project record, if not available use invoice GST or totalData GST
        $gst_number = null;
        if ($projectRecord && $projectRecord->gst) {
            $gst_number = $projectRecord->gst;
        } elseif (isset($totalData->gst_number) && $totalData->gst_number) {
            $gst_number = $totalData->gst_number;
        } elseif ($quotation && $quotation->gst_number) {
            $gst_number = $quotation->gst_number;
        }
        
        // Use both company_name and gst_number to get correct company details
        if ($gst_number) {
            $companyModel = CompanyGst::where('company_name', $companyName)
                ->where('gst_number', $gst_number)
                ->first();
        } else {
            // Fallback to company_name only if GST not available
            $companyModel = CompanyGst::where('company_name', $companyName)->first();
        }
        
        $company_id = $companyModel->id ?? null;
        $gst_value = $companyModel->gst_number ?? ($gst_number ?? '');
        $gst_code = substr($gst_value, 0, 2);

        // The view expects $companyData as an array (uses $companyData['company_name'] etc.)
        $companyData = $companyModel ? $companyModel->toArray() : [];

        if ($projectRecord) {
            $department_name = $projectRecord->officer_name;
            $project_name = $projectRecord->project_name;
        }

        // Global data (replace with your settings table or config)
        $global_data = CompanyGst::with('companyMain')->where('id', 1)->first();

        // Calculate display invoice date
        $displayInvoiceDate = null;
        if (isset($totalData->display_invoice_date) && !empty($totalData->display_invoice_date)) {
            $displayInvoiceDate = \Carbon\Carbon::parse($totalData->display_invoice_date)->format('d-m-Y');
        } elseif ($companyModel && $companyModel->company_gst_type == 'GST' && isset($totalData->invoice_date) && $totalData->invoice_date) {
            $displayInvoiceDate = \Carbon\Carbon::parse($totalData->invoice_date)->format('d-m-Y');
        }

        // For date input field
        $displayInvoiceDateInput = null;
        if (isset($totalData->display_invoice_date) && !empty($totalData->display_invoice_date)) {
            $displayInvoiceDateInput = \Carbon\Carbon::parse($totalData->display_invoice_date)->format('Y-m-d');
        }

        return view('invoice.print', compact(
            'items',
            'invoiceData',
            'totalData',
            'quotation',
            'formattedDate',
            'global_data',
            'companyData',
            'companyModel',
            'gst_value',
            'gst_code',
            'department_name',
            'project_name',
            'amount',
            'gstAmount',
            'totalAmount',
            'hsnGstDetails',
            'totalGst',
            'amountInWords',
            'invoice_no',
            'displayInvoiceDate',
            'displayInvoiceDateInput'
        ));
    }

    /**
     * Convert a number to words (Rupees ... Only)
     * Copied from InvoiceController helper.
     */
    private function convertNumberToWord($number)
    {
        $no = round($number);
        $hundred = null;
        $digits_1 = strlen($no);
        $i = 0;
        $str = array();
        $words = array(
            '0' => '', '1' => 'One', '2' => 'Two', '3' => 'Three', '4' => 'Four', '5' => 'Five',
            '6' => 'Six', '7' => 'Seven', '8' => 'Eight', '9' => 'Nine', '10' => 'Ten',
            '11' => 'Eleven', '12' => 'Twelve', '13' => 'Thirteen', '14' => 'Fourteen',
            '15' => 'Fifteen', '16' => 'Sixteen', '17' => 'Seventeen', '18' => 'Eighteen',
            '19' => 'Nineteen', '20' => 'Twenty', '30' => 'Thirty', '40' => 'Forty',
            '50' => 'Fifty', '60' => 'Sixty', '70' => 'Seventy', '80' => 'Eighty', '90' => 'Ninety'
        );
        $digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore', 'Arab', 'Kharab', 'Nil', 'Padma');

        while ($i < $digits_1) {
            $divider = ($i == 2) ? 10 : 100;
            $number = floor($no % $divider);
            $no = floor($no / $divider);
            $i += ($divider == 10) ? 1 : 2;
            if ($number) {
                $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
                $hundred = ($counter == 1 && !empty($str[0])) ? ' and ' : null;
                $digit_label = isset($digits[$counter]) ? $digits[$counter] : '';
                $str[] = ($number < 21) ? $words[$number] . " " . $digit_label . $plural . " " . $hundred :
                    $words[floor($number / 10) * 10] . " " . $words[$number % 10] . " " . $digit_label . $plural . " " . $hundred;
            } else $str[] = null;
        }
        
        $str = array_reverse($str);
        $result = implode('', $str);
        
        return "Rupees " . $result . "Only";
    }

    public function saveInvoiceDate(Request $request)
    {
        try {
            $invoiceNo = $request->input('invoice_no');
            $displayInvoiceDate = $request->input('display_invoice_date');

            if (!$invoiceNo) {
                return response()->json(['success' => false, 'message' => 'Invoice number is required'], 400);
            }

            $invoice = TotalSellInvoice::where('invoice_no', $invoiceNo)->first();

            if (!$invoice) {
                return response()->json(['success' => false, 'message' => 'Invoice not found'], 404);
            }

            $invoice->display_invoice_date = $displayInvoiceDate ? $displayInvoiceDate : null;
            $invoice->save();

            return response()->json([
                'success' => true, 
                'message' => 'Invoice Date saved successfully',
                'display_invoice_date' => $invoice->display_invoice_date ? $invoice->display_invoice_date->format('d-m-Y') : null
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('SaveInvoiceDate error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Server error: ' . $e->getMessage()
            ], 500);
        }
    }
}
