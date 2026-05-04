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

class WarrantyCertificateController extends Controller
{
    public function show($invoice_no)
    {
        // Check if user has permission to view invoices
        if (!auth()->user()->hasPermission('view_invoices')) {
            return redirect()->back()->with('error', 'You do not have permission to view warranty certificates.');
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
        $warrantyPeriod = '12 months'; // Default warranty period
        if ($totalData && $totalData->quotation_no) {
            $quotation = Quotation::where('quotation_no', $totalData->quotation_no)->first();
            
            // Fetch warranty from total_quotations table - explicitly select warranty column
            // Trim quotation_no to handle any whitespace issues
            $quotationNo = trim($totalData->quotation_no);
            $totalQuotation = DB::table('total_quotations')
                ->select('warranty')
                ->where('quotation_no', $quotationNo)
                ->first();
            
            // Check if warranty exists and is not null/empty
            if ($totalQuotation && isset($totalQuotation->warranty) && trim($totalQuotation->warranty) !== '') {
                $warrantyPeriod = trim($totalQuotation->warranty);
            }
        }

        // Format date
        $formattedDate = null;
        if ($invoiceData->invoice_date) {
            $formattedDate = \Carbon\Carbon::parse($invoiceData->invoice_date)->format('d-m-Y');
        }

        
        $companyName = $totalData->company_name;

        // Keep the Eloquent model for server-side usage, but pass an array to the view
        $companyModel = CompanyGst::where('company_name', $companyName)->first();
        $company_id = $companyModel->id ?? null;
        $gst_value = $companyModel->gst_number ?? '';
        $gst_code = substr($gst_value, 0, 2);

        // The view expects $companyData as an array (uses $companyData['company_name'] etc.)
        $companyData = $companyModel ? $companyModel->toArray() : [];

        // $department_name = '';
        $projectRecord = AddProject::where('client', $companyName)
            // ->where('project_name', $firstItem->project_name)
            ->where('project_no', $totalData->project_no)
            ->first();

        if ($projectRecord) {
            $department_name = $projectRecord->officer_name;
            $project_name = $projectRecord->project_name;
        }

        // Global data (replace with your settings table or config)
        $global_data = CompanyGst::with('companyMain')->where('id', 1)->first();

        // Generate warranty number (invoice_no/warranty)
        $warranty_no = $invoice_no . '/warranty';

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

        return view('invoice.warranty_certificate', compact(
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
            'warranty_no',
            'warrantyPeriod',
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
}

