<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\InputGst;
use App\Models\TotalSellInvoice;
use App\Traits\AuthenticatedUser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class InputGstController extends Controller
{
    use AuthenticatedUser;
    
    /**
     * Display input GST entries (similar to invoice index)
     */
    public function index(Request $request)
    {
        $redirect = $this->checkAuthAndPermission('input_gst');
        if ($redirect) return $redirect;
        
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

        // Financial year filter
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

        $invoices = $query->orderBy('invoice_date', 'desc')->get();

        // Calculate totals
        $totalAmount = $invoices->sum('amount');
        $totalGst = $invoices->sum('gst_amount');
        $grandTotal = $invoices->sum('total_amount');
        
        // Calculate total paid amount from invoice_payment_details table
        $totalInvoicePaid = DB::table('invoice_payment_details')
            ->whereIn('item_id', $invoices->pluck('id'))
            ->sum('amount');
        
        // Calculate total paid amount from input_gst table (sum of igst + cgst + sgst + amount)
        $totalInputGstPaid = DB::table('input_gst')
            ->whereIn('item_id', $invoices->pluck('id'))
            ->selectRaw('SUM(igst + cgst + sgst + amount) as total')
            ->value('total') ?? 0;
        
        $totalPaid = $totalInvoicePaid + $totalInputGstPaid;
        $totalDue = $grandTotal - $totalPaid;

        // Add input GST paid amounts to each invoice (sum of igst + cgst + sgst + amount)
        $invoices = $invoices->map(function($invoice) {
            $inputGstPaid = DB::table('input_gst')
                ->where('item_id', $invoice->id)
                ->selectRaw('SUM(igst + cgst + sgst + amount) as total')
                ->value('total') ?? 0;
            
            $invoice->input_gst_paid = $inputGstPaid;
            return $invoice;
        });

        return view('gst.input_gst', compact('invoices', 'totalAmount', 'totalGst', 'grandTotal', 'totalPaid', 'totalDue', 'totalInvoicePaid', 'totalInputGstPaid', 'financialYears', 'currentFinancialYear', 'selectedFinancialYear'));
    }

    /**
     * Store input GST payment (similar to storePayment but for input_gst table)
     */
    public function storePayment(Request $request)
    {
        $redirect = $this->checkAuthAndPermissionForApi('input_gst');
        if ($redirect) return $redirect;
        
        $request->validate([
            'payment_date' => 'required|date',
            'igst' => 'required|numeric|min:0',
            'cgst' => 'required|numeric|min:0',
            'sgst' => 'required|numeric|min:0',
            'amount' => 'required|numeric|min:0.01',
            'remarks' => 'nullable|string',
            'item_id' => 'required|exists:total_sell_invoice,id',
            'upload' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        try {
            $fileName = null;
            if ($request->hasFile('upload')) {
                $file = $request->file('upload');
                $fileName = date('YmdHis') . '.' . $file->getClientOriginalExtension();
                $file->storeAs('public/uploads/input_gst', $fileName);
            }

            // Calculate total amount (igst + cgst + sgst + amount)
            $totalAmount = $request->igst + $request->cgst + $request->sgst + $request->amount;

            // Create input GST record
            $inputGst = InputGst::create([
                'payment_date' => $request->payment_date,
                'igst' => $request->igst,
                'cgst' => $request->cgst,
                'sgst' => $request->sgst,
                'amount' => $request->amount,
                'total_amount' => $totalAmount,
                'remarks' => $request->remarks,
                'photo' => $fileName,
                'item_id' => $request->item_id,
                'status' => 1,
                'created_by' => Auth::id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Input GST payment recorded successfully!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to record input GST payment: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Get input GST payment details for an invoice
     */
    public function getPaymentDetails($invoiceId)
    {
        try {
            $invoice = TotalSellInvoice::findOrFail($invoiceId);
            $inputGstPayments = InputGst::where('item_id', $invoiceId)
                ->orderBy('payment_date', 'desc')
                ->get();

            return response()->json([
                'payments' => $inputGstPayments,
                'invoice' => $invoice
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to fetch input GST payment details: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get invoice payment details for an invoice
     */
    public function getInvoicePaymentDetails($invoiceId)
    {
        try {
            $invoice = TotalSellInvoice::findOrFail($invoiceId);
            $invoicePayments = DB::table('invoice_payment_details')
                ->leftJoin('amount_types', 'invoice_payment_details.amount_type', '=', 'amount_types.id')
                ->where('invoice_payment_details.item_id', $invoiceId)
                ->select('invoice_payment_details.*', 'amount_types.amount_type')
                ->orderBy('invoice_payment_details.payment_date', 'desc')
                ->get();

            return response()->json([
                'payments' => $invoicePayments,
                'invoice' => $invoice
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to fetch invoice payment details: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Download input GST file
     */
    public function downloadPaymentFile($filename)
    {
        try {
            $filePath = storage_path('app/public/uploads/input_gst/' . $filename);
            
            if (!file_exists($filePath)) {
                abort(404, 'File not found');
            }

            return response()->download($filePath);
        } catch (\Exception $e) {
            abort(404, 'File not found');
        }
    }
}
