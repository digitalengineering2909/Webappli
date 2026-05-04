<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\TotalItemConsumption;
use App\Models\TotalInvoice;
use App\Models\TotalQuotation;
use App\Models\Quotation;
use App\Models\AddProject;
use App\Models\CompanyGst;
use App\Models\SubGst;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;



class TotalItemConsumptionController extends Controller
{
    public function index(Request $request)
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login to access total item consumption.');
        }

        // Check if user has permission to create invoices
        if (!auth()->user()->hasPermission('create_invoices')) {
            return redirect()->back()->with('error', 'You do not have permission to access total item consumption.');
        }
        
        $financialYear = $request->get('financial_year'); // from dropdown

        // Apply project visibility logic
        if (auth()->user()->isAdmin()) {
            // Admin users get access to ALL items
            $query = DB::table('total_item_consumption')->whereRaw('1=1');
        } else {
            // Regular users can see items for:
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
                
                // Get items for projects that belong to visible posts
                // Use raw query to handle collation mismatch
                $query = DB::table('total_item_consumption')->whereRaw("
                    EXISTS (
                        SELECT 1 FROM add_project 
                        WHERE total_item_consumption.project_no COLLATE utf8mb4_unicode_ci = add_project.project_no COLLATE utf8mb4_unicode_ci
                        AND add_project.post_id IN (" . implode(',', $visiblePostIds) . ")
                    )
                ");
            } else {
                // No assignments = no items visible
                $query = DB::table('total_item_consumption')->whereRaw('1=0');
            }
        }

        if (!empty($financialYear)) {
            // Filter using financial year calculated from created_at
            $query->whereRaw("
                CASE
                    WHEN MONTH(created_at) BETWEEN 4 AND 12 THEN CONCAT(YEAR(created_at), '-', YEAR(created_at) + 1)
                    WHEN MONTH(created_at) BETWEEN 1 AND 3 THEN CONCAT(YEAR(created_at) - 1, '-', YEAR(created_at))
                END = ?
            ", [$financialYear]);
        }

        $items = $query->orderByDesc('id')->get();

        // Generate financial year list with project visibility
        if (auth()->user()->isAdmin()) {
            $financialYears = DB::table('total_item_consumption')
                ->selectRaw("
                    DISTINCT CASE
                        WHEN MONTH(created_at) BETWEEN 4 AND 12 THEN CONCAT(YEAR(created_at), '-', YEAR(created_at) + 1)
                        WHEN MONTH(created_at) BETWEEN 1 AND 3 THEN CONCAT(YEAR(created_at) - 1, '-', YEAR(created_at))
                    END as FYYear
                ")
                ->orderBy('FYYear', 'asc')
                ->pluck('FYYear');
        } else {
            // For regular users, only show financial years for visible items
            $activeAssignments = auth()->user()->getActiveAssignments();
            $userPostIds = $activeAssignments->pluck('post_id')->toArray();
            
            if (!empty($userPostIds)) {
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
                    
                    $visiblePostIds = array_unique(array_merge($visiblePostIds, $groupedPosts));
                }
                
                $financialYears = DB::table('total_item_consumption')->whereRaw("
                    EXISTS (
                        SELECT 1 FROM add_project 
                        WHERE total_item_consumption.project_no COLLATE utf8mb4_unicode_ci = add_project.project_no COLLATE utf8mb4_unicode_ci
                        AND add_project.post_id IN (" . implode(',', $visiblePostIds) . ")
                    )
                ")
                ->selectRaw("
                    DISTINCT CASE
                        WHEN MONTH(created_at) BETWEEN 4 AND 12 THEN CONCAT(YEAR(created_at), '-', YEAR(created_at) + 1)
                        WHEN MONTH(created_at) BETWEEN 1 AND 3 THEN CONCAT(YEAR(created_at) - 1, '-', YEAR(created_at))
                    END as FYYear
                ")
                ->orderBy('FYYear', 'asc')
                ->pluck('FYYear');
            } else {
                $financialYears = collect();
            }
        }

        return view('invoice.total_item_consumption', compact('items', 'financialYears', 'financialYear'));
    }
}