<?php

namespace App\Http\Controllers;

use App\Models\ProjectExpense;
use App\Models\PurchaseDetail;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class ProjectExpensesController extends Controller
{
    public function store(Request $request): RedirectResponse
{
    $validated = $request->validate([
        'purchase_invoice_id' => 'required|exists:details_purchase_invoice,id',
        'company_name' => 'required|string|max:255',
        'project_name' => 'required|string|max:255', // ✅ both required
        'project_no' => 'required|string|max:255',   // ✅
        'gst' => 'required|string|max:255',   // ✅
        'project_expense' => 'required|in:unknown,include,additional,general',
        'rate' => 'required|numeric|min:0',
        'quantity' => 'required|numeric|min:0',
        'cgst' => 'nullable|numeric|min:0',
        'sgst' => 'nullable|numeric|min:0',
        'igst' => 'nullable|numeric|min:0',
        'amount' => 'required|numeric|min:0',
        'total_amount' => 'required|numeric|min:0',
        'delivery_challan' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp,gif|max:10240',
        'date' => 'required|date',
        'hsn_code' => 'required|string|max:50'
    ]);

    // Handle file upload (default if missing)
    if ($request->hasFile('delivery_challan')) {
        $path = $request->file('delivery_challan')->store('deliveryChallan', 'public');
        $validated['delivery_challan'] = $path;
    } else {
        $validated['delivery_challan'] = 'default_image.jpg';
    }
    

    // Perform DB operations (insert consumption, update purchase sell qty, update totals)
    // Use a transaction because there is no `project_expenses` table in this schema
    $rawProjectName = $validated['project_name'];
    $parts = array_map('trim', explode('-', $rawProjectName));

    $project_name1 = $parts[2] ?? null;
    $department_name1 = $parts[3] ?? null;
    $officer_name1 = $parts[4] ?? null;

    // if (count($parts) >= 2) {
    //     $last = array_pop($parts);
    //     $secondLast = array_pop($parts);
    //     $project_no = $secondLast . '-' . $last;
    // } else {
    //     $project_no = null;
    // }

    // $new_project_name = implode('-', $parts);

    $date = $validated['date'];
    $project_month = date('F', strtotime($date));
    $invoice_year = date('Y', strtotime($date));
    $financial_year_start = ($date < "$invoice_year-04-01") ? ($invoice_year - 1) : $invoice_year;
    $financial_year_end = $financial_year_start + 1;
    $financial_year = $financial_year_start . '-' . $financial_year_end;

    DB::transaction(function () use ($validated, $request, $project_month, $financial_year, $project_name1, $department_name1, $officer_name1) {
        // Update purchase invoice sell quantity
        DB::table('details_purchase_invoice')
            ->where('id', $validated['purchase_invoice_id'])
            ->increment('sell_quantity', $validated['quantity']);

        // Insert into detail_item_consumption
        DB::table('detail_item_consumption')->insert([
            'company_name' => $validated['company_name'],
            'gst' => $validated['gst'],
            'project_name' => $validated['project_name'],
            'project_expense' => $validated['project_expense'],
            'rate' => $validated['rate'],
            'quantity' => $validated['quantity'],
            'cgst' => $validated['cgst'] ?? null,
            'sgst' => $validated['sgst'] ?? null,
            'igst' => $validated['igst'] ?? null,
            'amount' => $validated['amount'],
            'total' => $validated['total_amount'],
            'delivery_challan' => $validated['delivery_challan'] ?? null,
            'date' => $validated['date'],
            'purchase_invoice_id' => $validated['purchase_invoice_id'],
            'hsn_code' => $validated['hsn_code'],
            'project_month' => $project_month,
            'financial_year' => $financial_year,
            'project_name1' => $project_name1,
            'department_name1' => $department_name1,
            'officer_name1' => $officer_name1,
            'description' => $request->input('description') ?? $request->input('new_description') ?? null,
            'denom' => $request->input('denom') ?? null,
            'project_no' => $validated['project_no'],
            'created_by'     => Auth::id(),   // ✅ current logged in user ID
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Update total_item_consumption total_amount by project_name
        if ($validated['project_no']) {
            $totalConsumptionRecord = DB::table('total_item_consumption')
                ->where('project_no', $validated['project_no'])
                ->first();
            
            if ($totalConsumptionRecord) {
                DB::table('total_item_consumption')
                    ->where('project_no', $validated['project_no'])
                    ->increment('total_amount', $validated['total_amount']);
            }
        }
    });

    return redirect()->back()->with('success', 'Expense added successfully.');
}

    


public function update(Request $request): RedirectResponse
{
    $validated = $request->validate([
        'edit_company_name'   => 'required|string|max:255',
        'edit_rate'           => 'required|numeric|min:0',
        'edit_quantity'       => 'required|numeric|min:0',
        'edit_cgst'           => 'nullable|numeric|min:0',
        'edit_sgst'           => 'nullable|numeric|min:0',
        'edit_igst'           => 'nullable|numeric|min:0',
        'edit_amount'         => 'required|numeric|min:0',
        'edit_total_amount'   => 'required|numeric|min:0',
        'edit_challan'        => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp,gif|max:10240',
        'edit_hsn_code'       => 'required|string|max:50',
        'real_id'             => 'required|integer|exists:detail_item_consumption,id',
        'real_qty'            => 'nullable|numeric|min:0',
        'purchase_id'         => 'nullable|integer',
    ]);

    try {
        // Get the original consumption record
        $originalRecord = DB::table('detail_item_consumption')->where('id', $validated['real_id'])->first();
        
        if (!$originalRecord) {
            return $this->redirectBackWithFallback($request, 'Consumption record not found.', 'error');
        }

        DB::transaction(function () use ($validated, $request, $originalRecord) {
            // Calculate quantity difference
            $quantityDifference = $validated['edit_quantity'] - $originalRecord->quantity;
            $amountDifference = $validated['edit_total_amount'] - $originalRecord->total;

            // Update purchase invoice sell quantity
            if ($quantityDifference != 0) {
                DB::table('details_purchase_invoice')
                    ->where('id', $originalRecord->purchase_invoice_id)
                    ->increment('sell_quantity', $quantityDifference);
            }

            // Update total_item_consumption total_amount
            if ($amountDifference != 0 && $originalRecord->project_no) {
                $totalConsumptionRecord = DB::table('total_item_consumption')
                    ->where('project_no', $originalRecord->project_no)
                    ->first();
                
                if ($totalConsumptionRecord) {
                    DB::table('total_item_consumption')
                        ->where('project_no', $originalRecord->project_no)
                        ->increment('total_amount', $amountDifference);
                }
            }

            // Handle file upload
            $deliveryChallan = $originalRecord->delivery_challan;
            if ($request->hasFile('edit_challan')) {
                // Delete old file if exists and not default
                if ($deliveryChallan && $deliveryChallan !== 'default_image.jpg') {
                    Storage::disk('public')->delete($deliveryChallan);
                }
                $deliveryChallan = $request->file('edit_challan')->store('deliveryChallan', 'public');
            }

            // Update detail_item_consumption record
            DB::table('detail_item_consumption')
                ->where('id', $validated['real_id'])
                ->update([
                    'company_name'   => $validated['edit_company_name'],
                    'rate'           => $validated['edit_rate'],
                    'quantity'       => $validated['edit_quantity'],
                    'cgst'           => $validated['edit_cgst'] ?? 0,
                    'sgst'           => $validated['edit_sgst'] ?? 0,
                    'igst'           => $validated['edit_igst'] ?? 0,
                    'amount'         => $validated['edit_amount'],
                    'total'          => $validated['edit_total_amount'],
                    'hsn_code'       => $validated['edit_hsn_code'],
                    'delivery_challan' => $deliveryChallan,
                    'updated_at'     => now(),
                ]);
        });

        return $this->redirectBackWithFallback($request, 'Consumption record updated successfully.', 'success');
    } catch (\Exception $e) {
        return $this->redirectBackWithFallback($request, 'Error updating consumption record: ' . $e->getMessage(), 'error');
    }
}


    
    public function destroy(Request $request, $id): RedirectResponse
    {
        try {
            // Get the consumption record
            $consumptionRecord = DB::table('detail_item_consumption')->where('id', $id)->first();
            
            if (!$consumptionRecord) {
                return $this->redirectBackWithFallback($request, 'Consumption record not found.', 'error');
            }

            DB::transaction(function () use ($consumptionRecord, $id) {
                // Update purchase invoice sell quantity (subtract the consumed quantity)
                DB::table('details_purchase_invoice')
                    ->where('id', $consumptionRecord->purchase_invoice_id)
                    ->decrement('sell_quantity', $consumptionRecord->quantity);

                // Update total_item_consumption total_amount (subtract the total amount)
                // Only update if project_no exists and total_item_consumption record exists
                if ($consumptionRecord->project_no) {
                    $totalConsumptionRecord = DB::table('total_item_consumption')
                        ->where('project_no', $consumptionRecord->project_no)
                        ->first();
                    
                    if ($totalConsumptionRecord) {
                        DB::table('total_item_consumption')
                            ->where('project_no', $consumptionRecord->project_no)
                            ->decrement('total_amount', $consumptionRecord->total);
                    }
                }

                // Delete file if exists
                if ($consumptionRecord->delivery_challan && $consumptionRecord->delivery_challan !== 'default_image.jpg') {
                    Storage::disk('public')->delete($consumptionRecord->delivery_challan);
                }

                // Delete the consumption record
                DB::table('detail_item_consumption')->where('id', $id)->delete();
            });

            return $this->redirectBackWithFallback($request, 'Consumption record deleted successfully.', 'success');
        } catch (\Exception $e) {
            return $this->redirectBackWithFallback($request, 'Error deleting consumption record: ' . $e->getMessage(), 'error');
        }
    }
    
    /**
     * Redirect back with fallback to appropriate page based on referer
     */
    private function redirectBackWithFallback(Request $request, string $message, string $type = 'success')
    {
        $referer = $request->header('referer');
        
        // Check if the referer contains specific route patterns
        if ($referer) {
            if (str_contains($referer, 'purchase_total')) {
                return redirect()->route('purchase_total.index')->with($type, $message);
            } elseif (str_contains($referer, 'purchase/expenses')) {
                return redirect()->route('purchase.expenses')->with($type, $message);
            }
        }
        
        // Fallback to redirect back
        return redirect()->back()->with($type, $message);
    }
    
    public function getAutocompleteData(Request $request): JsonResponse
    {
        $type = $request->query('type');
        $search = $request->query('search');
        
        $results = [];
        
        switch ($type) {
            case 'company':
                $results = PurchaseDetail::distinct()
                    ->where('company_name_gst', 'LIKE', "%{$search}%")
                    ->pluck('company_name_gst')
                    ->toArray();
                break;
                
            case 'project':
                $results = ProjectExpense::distinct()
                    ->where('project_name', 'LIKE', "%{$search}%")
                    ->pluck('project_name')
                    ->toArray();
                break;
                
            case 'category':
                $results = PurchaseDetail::distinct()
                    ->where('item_category', 'LIKE', "%{$search}%")
                    ->pluck('item_category')
                    ->toArray();
                break;
        }
        
        return response()->json($results);
    }

        // In ProjectExpensesController.php
        public function getConsumptionHistory($id)
        {
            $consumptionHistory = DB::table('detail_item_consumption')
                ->where('purchase_invoice_id', $id)
                // ->where('status', '1')
                ->get();

            return response()->json($consumptionHistory);
        }

        // Method to get GST data by company name
        public function getCompanyGst(Request $request)
        {
            $companyName = $request->query('company_name');
            
            if (!$companyName) {
                return response()->json(['error' => 'Company name is required'], 400);
            }

            $companyGst = DB::table('company_gst')
                ->where('company_name', $companyName)
                ->first();

            if (!$companyGst) {
                return response()->json(['error' => 'Company not found'], 404);
            }

            return response()->json([
                'gst_number' => $companyGst->gst_number,
                'gst_state_code' => $companyGst->gst_state_code,
                'state_name' => $companyGst->state_name
            ]);
        }
}