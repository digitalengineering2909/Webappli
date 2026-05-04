<?php

namespace App\Http\Controllers;

use App\Models\PurchaseDetail;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PurchaseInvoiceController extends Controller
{
    public function index(Request $request): View
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login to access purchase expenses.');
        }

        // Calculate current financial year
        $currentFinancialYear = now()->month >= 4 
            ? now()->year . '-' . (now()->year + 1)
            : (now()->year - 1) . '-' . now()->year;

        // Apply project visibility logic
        $user = auth()->user();
        $isAdmin = $user->isAdmin();
        $visiblePostIds = [];
        $userAssignments = collect();

        if ($isAdmin) {
            // Admin users get access to ALL records
            $visiblePostIds = \App\Models\CreatePost::pluck('id')->toArray();
            
            // For admin, get all unique active assignments to show in filter
            $userAssignments = \App\Models\Assignment::with(['post.wing', 'post.department', 'group'])
                ->whereNull('unassigned_at')
                ->get()
                ->unique('post_id');
        } else {
            // Regular users can see records for:
            // 1. ALL their currently assigned posts
            // 2. Posts that are in the same ACTIVE grouping as their posts (is_active = 1)
            
            $activeAssignments = $user->getActiveAssignments();
            $userAssignments = $activeAssignments;
            $userPostIds = $activeAssignments->pluck('post_id')->toArray();
            
            if (!empty($userPostIds)) {
                $visiblePostIds = $userPostIds;
                
                // Check if any of user's posts are in an ACTIVE grouping (is_active = 1)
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
                    
                    $visiblePostIds = array_unique(array_merge($visiblePostIds, $groupedPosts));
                }
            }
        }

        // Start a query builder and filter out quotation rows
        $query = PurchaseDetail::whereNull('quotation_no');

        // Filter by visible posts
        if (!$isAdmin && !empty($visiblePostIds)) {
            $query->whereIn('post_id', $visiblePostIds);
        } elseif (!$isAdmin && empty($visiblePostIds)) {
            $query->whereRaw('1=0');
        }

        // Apply default financial year filter if no financial year is selected
        $selectedFinancialYear = $request->get('financial_year', $currentFinancialYear);
        $query->where('financial_year', $selectedFinancialYear);
        
        // Filter by selected post if requested (or pre-select for single-post users)
        $selectedPostId = $request->get('post_id');
        if (!$selectedPostId && !$isAdmin && count($visiblePostIds) == 1) {
            $selectedPostId = $visiblePostIds[0];
        }

        if ($selectedPostId) {
            $query->where('post_id', $selectedPostId);
        }

        // Apply other filters
        if ($request->filled('company_name_gst')) {
            $query->where('company_name_gst', $request->company_name_gst);
        }
        
        if ($request->filled('invoice_number')) {
            $query->where('invoice_number', $request->invoice_number);
        }
        
        if ($request->filled('invoice_date1')) {
            $query->where('invoice_date', '>=', $request->invoice_date1);
        }
        
        if ($request->filled('invoice_date2')) {
            $query->where('invoice_date', '<=', $request->invoice_date2);
        }
        
        if ($request->filled('invoice_month')) {
            $selected_month = date('m', strtotime($request->invoice_month));
            $query->whereMonth('invoice_date', $selected_month);
        }
        
        if ($request->filled('new_category_name')) {
            $query->where('item_category', $request->new_category_name);
        }
        
        if ($request->filled('sub_category')) {
            $query->where('item_subcategory', $request->sub_category);
        }
        
        if ($request->filled('description')) {
            $query->where('description', $request->description);
        }
        
        $purchaseInvoices = $query->orderBy('id', 'desc')->get();

        // Provide additional data used by the blade
        $financialYears = PurchaseDetail::distinct()->pluck('financial_year')->filter()->sortDesc()->values()->toArray();
        $companies = PurchaseDetail::distinct()->pluck('company_name_gst')->filter()->values()->toArray();
        $projects = PurchaseDetail::distinct()->pluck('project_name')->filter()->values()->toArray();

        return view('purchase.purchase_expense', compact('purchaseInvoices', 'financialYears', 'companies', 'projects', 'currentFinancialYear', 'selectedFinancialYear', 'userAssignments', 'selectedPostId'));
    }
    
    public function getExpenses(PurchaseDetail $purchaseInvoice)
    {
        $expenses = $purchaseInvoice->expenses()->with('purchaseInvoice')->get();
        
        return response()->json($expenses);
    }
}