<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use App\Models\AddProject;
use App\Models\TotalQuotation;
use App\Models\TotalSellInvoice;
use App\Models\InvoicePaymentDetail;
use App\Models\Wing;
use App\Models\NewDepartment;
use App\Models\CreatePost;
use App\Models\SalaryRun;
use App\Models\SalaryRunItem;
use App\Models\EmployeeSalary;
use App\Models\Employee;
use App\Models\WorkItemEmployeeAssignment;
use App\Models\EmployeeDailyReport;
use Carbon\Carbon;

class AdminDashboardService
{
    /**
     * Get comprehensive dashboard data
     */
    public function getDashboardData($filters = [])
    {
        $query = $this->buildBaseQuery($filters);

        // Summary statistics
        $summary = [
            'total_projects' => $this->getTotalProjects($filters),
            'total_quotations' => $this->getTotalQuotations($filters),
            'total_invoices' => $this->getTotalInvoices($filters),
            'total_quoted_amount' => $this->getTotalQuotedAmount($filters),
            'total_invoiced_amount' => $this->getTotalInvoicedAmount($filters),
            'total_received_amount' => $this->getTotalReceivedAmount($filters),
            'pending_amount' => $this->getPendingAmount($filters),
            // Purchase invoice statistics
            'total_purchase_invoices' => $this->getTotalPurchaseInvoices($filters),
            'total_purchase_invoice_amount' => $this->getTotalPurchaseInvoiceAmount($filters),
            'total_purchase_paid_amount' => $this->getTotalPurchasePaidAmount($filters),
            'total_purchase_pending_amount' => $this->getTotalPurchasePendingAmount($filters),
            // Purchase invoice by expense type
            'direct_expense_count' => $this->getDirectExpensePurchaseCount($filters),
            'direct_expense_amount' => $this->getDirectExpensePurchaseAmount($filters),
            'direct_expense_paid' => $this->getDirectExpensePurchasePaid($filters),
            'direct_expense_pending' => $this->getDirectExpensePurchasePending($filters),
            'indirect_expense_count' => $this->getIndirectExpensePurchaseCount($filters),
            'indirect_expense_amount' => $this->getIndirectExpensePurchaseAmount($filters),
            'indirect_expense_paid' => $this->getIndirectExpensePurchasePaid($filters),
            'indirect_expense_pending' => $this->getIndirectExpensePurchasePending($filters),
            // Salary management statistics
            'total_salary_runs' => $this->getTotalSalaryRuns($filters),
            'total_employees_with_salary' => $this->getTotalEmployeesWithSalary($filters),
            'total_gross_salary' => $this->getTotalGrossSalary($filters),
            'total_net_salary' => $this->getTotalNetSalary($filters),
            'current_month_salary_runs' => $this->getCurrentMonthSalaryRuns($filters),
            'total_consumed_projects_count' => $this->getTotalConsumedProjectsCount($filters),
            // New quotation stats
            'total_created_quotations_count' => $this->getTotalCreatedQuotationsCount($filters),
            'total_created_quotations_amount' => $this->getTotalCreatedQuotationsAmount($filters),
            'authorized_quotations_count' => $this->getAuthorizedQuotationsCount($filters),
            'authorized_quotations_amount' => $this->getAuthorizedQuotationsAmount($filters),
            'work_timeline_stats' => $this->getWorkTimelineStats($filters),
        ];

        // Recent activities
        $recentActivities = $this->getRecentActivities($filters);

        // Chart data
        $chartData = [
            'projects_by_month' => $this->getProjectsByMonth($filters),
            'quotations_by_month' => $this->getQuotationsByMonth($filters),
            'invoices_by_month' => $this->getInvoicesByMonth($filters),
            'payments_by_month' => $this->getPaymentsByMonth($filters),
        ];

        // Top performers
        $topPerformers = [
            'top_clients' => $this->getTopClients($filters),
            'top_wings' => $this->getTopWings($filters),
            'top_departments' => $this->getTopDepartments($filters),
            'top_posts' => $this->getTopPosts($filters),
        ];

        return [
            'summary' => $summary,
            'recent_activities' => $recentActivities,
            'chart_data' => $chartData,
            'top_performers' => $topPerformers,
            'work_assignments' => $this->getAdminWorkAssignments($filters),
            'daily_reports' => $this->getAdminDailyReports($filters),
        ];
    }

    /**
     * Get client-wise reports with detailed breakdown by wings, departments, and posts
     */
    public function getClientWiseReports($filters = [])
    {
        $query = DB::table('add_project as ap')
            ->leftJoin('wings as w', 'ap.wing_id', '=', 'w.id')
            ->leftJoin('new_departments as nd', 'ap.department_id', '=', 'nd.id')
            ->leftJoin('user_post as up', 'ap.post_id', '=', 'up.id')
            ->leftJoin('total_quotations as tq', function ($join) {
                $join->on(DB::raw('ap.project_no COLLATE utf8mb4_unicode_ci'), '=', DB::raw('tq.project_no COLLATE utf8mb4_unicode_ci'));
            })
            ->leftJoin('total_sell_invoice as tsi', function ($join) {
                $join->on(DB::raw('ap.project_no COLLATE utf8mb4_unicode_ci'), '=', DB::raw('tsi.project_no COLLATE utf8mb4_unicode_ci'));
            })
            ->leftJoin('invoice_payment_details as ipd', 'tsi.id', '=', 'ipd.item_id')
            ->select([
                'ap.client',
                'ap.gst',
                'w.id as wing_id',
                'w.name as wing_name',
                'nd.id as department_id',
                'nd.name as department_name',
                'up.id as post_id',
                'up.user as post_name',
                DB::raw('(SELECT u.name FROM assignments a 
                    LEFT JOIN users u ON a.employee_id = u.id 
                    WHERE a.post_id = up.id AND a.unassigned_at IS NULL 
                    ORDER BY a.created_at DESC LIMIT 1) as post_holder_name'),
                DB::raw('COUNT(DISTINCT ap.id) as total_projects'),
                DB::raw('COUNT(DISTINCT tq.id) as total_quotations'),
                DB::raw('COUNT(DISTINCT tsi.id) as total_invoices'),
                DB::raw('COALESCE(SUM(CASE WHEN tq.authorized = 1 OR tq.authorized = true OR tq.authorized = \'1\' THEN tq.total_amount ELSE 0 END), 0) as total_quoted_amount'),
                DB::raw('COALESCE(SUM(tsi.total_amount), 0) as total_invoiced_amount'),
                DB::raw('COALESCE(SUM(ipd.amount), 0) as total_received_amount'),
                DB::raw('COALESCE(SUM(tsi.total_amount), 0) - COALESCE(SUM(ipd.amount), 0) as pending_amount'),
            ])
            ->groupBy('ap.client', 'ap.gst', 'w.id', 'w.name', 'nd.id', 'nd.name', 'up.id', 'up.user');

        $this->applyFilters($query, $filters);

        return $query->orderBy('ap.client', 'asc')
            ->orderBy('w.name', 'asc')
            ->orderBy('nd.name', 'asc')
            ->orderBy('up.user', 'asc')
            ->get();
    }

    /**
     * Get filter options for client-wise reports
     */
    public function getClientWiseFilterOptions()
    {
        return [
            'clients' => DB::table('add_project')
                ->select('client')
                ->whereNotNull('client')
                ->where('client', '!=', '')
                ->distinct()
                ->orderBy('client')
                ->pluck('client'),

            'wings' => DB::table('wings')
                ->select('id', 'name')
                ->orderBy('name')
                ->get(),

            'departments' => DB::table('new_departments')
                ->select('id', 'name')
                ->orderBy('name')
                ->get(),

            'posts' => DB::table('user_post as up')
                ->select(
                    'up.id',
                    'up.user',
                    DB::raw('COALESCE((SELECT u.name FROM assignments a 
                        LEFT JOIN users u ON a.employee_id = u.id 
                        WHERE a.post_id = up.id AND a.unassigned_at IS NULL 
                        ORDER BY a.created_at DESC LIMIT 1), "Post Vacant") as holder_name')
                )
                ->orderBy('up.user')
                ->get(),
        ];
    }

    /**
     * Get detailed projects data for popup
     */
    public function getDetailedProjectsData($filters)
    {
        $query = DB::table('add_project as ap')
            ->leftJoin('wings as w', 'ap.wing_id', '=', 'w.id')
            ->leftJoin('new_departments as nd', 'ap.department_id', '=', 'nd.id')
            ->leftJoin('user_post as up', 'ap.post_id', '=', 'up.id')
            ->select([
                'ap.id',
                'ap.project_no',
                'ap.project_name',
                'ap.client',
                'ap.gst',
                'ap.start_date',
                'ap.end_date',
                'ap.value as project_value',
                'ap.status',
                'w.name as wing_name',
                'nd.name as department_name',
                'up.user as post_name',
                'ap.created_at'
            ])
            ->orderBy('ap.created_at', 'desc');

        $this->applyFilters($query, $filters);

        return $query->get();
    }

    /**
     * Get detailed quotations data for popup
     */
    public function getDetailedQuotationsData($filters)
    {
        try {
            \Log::info('Service: Starting getDetailedQuotationsData with filters:', $filters);

            // Debug: First check what data exists for the client
            if (!empty($filters['client'])) {
                $clientQuotations = DB::table('total_quotations')
                    ->where('company_name', 'like', '%' . $filters['client'] . '%')
                    ->get();
                \Log::info('Service: Found quotations for client "' . $filters['client'] . '":', ['count' => $clientQuotations->count()]);

                if ($clientQuotations->count() > 0) {
                    \Log::info('Service: Sample quotation data:', (array) $clientQuotations->first());
                }
            }

            // Debug: Check projects for the client
            if (!empty($filters['client'])) {
                $clientProjects = DB::table('add_project')
                    ->where('client', $filters['client'])
                    ->get();
                \Log::info('Service: Found projects for client "' . $filters['client'] . '":', ['count' => $clientProjects->count()]);

                if ($clientProjects->count() > 0) {
                    \Log::info('Service: Sample project data:', (array) $clientProjects->first());
                }
            }

            // Build query with joins to get project information
            $query = DB::table('total_quotations as tq')
                ->leftJoin('add_project as ap', function ($join) {
                    $join->on(DB::raw('tq.project_no COLLATE utf8mb4_unicode_ci'), '=', DB::raw('ap.project_no COLLATE utf8mb4_unicode_ci'));
                })
                ->leftJoin('wings as w', 'ap.wing_id', '=', 'w.id')
                ->leftJoin('new_departments as nd', 'ap.department_id', '=', 'nd.id')
                ->leftJoin('user_post as up', 'ap.post_id', '=', 'up.id')
                ->select([
                    'tq.id',
                    'tq.quotation_no',
                    'tq.project_no',
                    'tq.company_name as client',  // Use company_name as client
                    'tq.total_amount',
                    'tq.quotation_date',
                    'tq.authorized',
                    'tq.created_at',
                    'ap.project_name',
                    'ap.client as project_client',  // Also get client from project table
                    'w.name as wing_name',
                    'nd.name as department_name',
                    'up.user as post_name'
                ]);

            // Apply filters - but make them more flexible
            if (!empty($filters['client'])) {
                $query->where(function ($q) use ($filters) {
                    $q->where('tq.company_name', 'like', '%' . $filters['client'] . '%')
                        ->orWhere('ap.client', 'like', '%' . $filters['client'] . '%');
                });
            }

            // Only apply wing/department/post filters if they have valid values
            if (!empty($filters['wing_id']) && $filters['wing_id'] !== '') {
                $query->where('ap.wing_id', $filters['wing_id']);
            }

            if (!empty($filters['department_id']) && $filters['department_id'] !== '') {
                $query->where('ap.department_id', $filters['department_id']);
            }

            if (!empty($filters['post_id']) && $filters['post_id'] !== '') {
                $query->where('ap.post_id', $filters['post_id']);
            }

            if (!empty($filters['financial_year'])) {
                $query->where('tq.financial_year', $filters['financial_year']);
            }

            if (!empty($filters['date_from'])) {
                $query->whereDate('tq.quotation_date', '>=', $filters['date_from']);
            }

            if (!empty($filters['date_to'])) {
                $query->whereDate('tq.quotation_date', '<=', $filters['date_to']);
            }

            // Filter by authorization status
            if (!empty($filters['quotation_type'])) {
                if ($filters['quotation_type'] === 'authorized') {
                    $query->where(function ($q) {
                        $q->where('tq.authorized', 1)
                            ->orWhere('tq.authorized', true)
                            ->orWhere('tq.authorized', '1');
                    });
                }
            }

            // Filter by work timeline status
            if (!empty($filters['work_status'])) {
                if ($filters['work_status'] === 'started') {
                    $query->whereNotNull('tq.work_start_date');
                } elseif ($filters['work_status'] === 'in_progress') {
                    $query->whereNotNull('tq.work_start_date')
                          ->whereNull('tq.work_end_date');
                } elseif ($filters['work_status'] === 'completed') {
                    $query->whereNotNull('tq.work_end_date');
                }
            }

            // Include work timeline columns in selection
            $query->addSelect([
                'tq.work_start_date',
                'tq.work_end_date',
                'tq.work_start_description',
                'tq.work_end_description'
            ]);

            // Filter by state - join with company_gst table
            if (!empty($filters['state'])) {
                $query->join('company_gst as cg_state', function ($join) {
                    $join->on('ap.client', '=', 'cg_state.company_name');
                })->where('cg_state.state_name', $filters['state']);
            }

            // Filter by city - join with company_gst table (city stored in designation column)
            if (!empty($filters['city'])) {
                if (empty($filters['state'])) {
                    $query->join('company_gst as cg_city', function ($join) {
                        $join->on('ap.client', '=', 'cg_city.company_name');
                    })->where('cg_city.designation', $filters['city']);
                } else {
                    // State filter already joined, so just add city condition
                    $query->where('cg_state.designation', $filters['city']);
                }
            }

            $quotations = $query->orderBy('tq.created_at', 'desc')->get();

            \Log::info('Service: Final quotations fetched:', ['count' => $quotations->count()]);
            if ($quotations->count() > 0) {
                \Log::info('Service: Sample final quotation:', (array) $quotations->first());
            }

            return $quotations;

        } catch (\Exception $e) {
            \Log::error('Service: Error in getDetailedQuotationsData: ' . $e->getMessage());
            \Log::error('Service: Stack trace: ' . $e->getTraceAsString());
            return collect([]);
        }
    }

    /**
     * Get detailed invoices data for popup
     */
    public function getDetailedInvoicesData($filters)
    {
        try {
            \Log::info('Service: Starting getDetailedInvoicesData with filters:', $filters);

            // Build query with joins to get project information
            $query = DB::table('total_sell_invoice as tsi')
                ->leftJoin('add_project as ap', function ($join) {
                    $join->on(DB::raw('tsi.project_no COLLATE utf8mb4_unicode_ci'), '=', DB::raw('ap.project_no COLLATE utf8mb4_unicode_ci'));
                })
                ->leftJoin('wings as w', 'ap.wing_id', '=', 'w.id')
                ->leftJoin('new_departments as nd', 'ap.department_id', '=', 'nd.id')
                ->leftJoin('user_post as up', 'ap.post_id', '=', 'up.id')
                ->select([
                    'tsi.id',
                    'tsi.invoice_no',
                    'tsi.project_no',
                    'tsi.company_name as client',  // Use company_name as client
                    'tsi.total_amount',
                    'tsi.invoice_date',
                    'tsi.created_at',
                    'ap.project_name',
                    'ap.client as project_client',  // Also get client from project table
                    'ap.status as project_status',  // Get project status
                    'w.name as wing_name',
                    'nd.name as department_name',
                    'up.user as post_name'
                ]);

            // Apply filters
            if (!empty($filters['client'])) {
                $query->where(function ($q) use ($filters) {
                    $q->where('tsi.company_name', 'like', '%' . $filters['client'] . '%')
                        ->orWhere('ap.client', 'like', '%' . $filters['client'] . '%');
                });
            }

            // Only apply wing/department/post filters if they have valid values
            if (!empty($filters['wing_id']) && $filters['wing_id'] !== '') {
                $query->where('ap.wing_id', $filters['wing_id']);
            }

            if (!empty($filters['department_id']) && $filters['department_id'] !== '') {
                $query->where('ap.department_id', $filters['department_id']);
            }

            if (!empty($filters['post_id']) && $filters['post_id'] !== '') {
                $query->where('ap.post_id', $filters['post_id']);
            }

            if (!empty($filters['financial_year'])) {
                $query->where('tsi.financial_year', $filters['financial_year']);
            }

            if (!empty($filters['date_from'])) {
                $query->whereDate('tsi.invoice_date', '>=', $filters['date_from']);
            }

            if (!empty($filters['date_to'])) {
                $query->whereDate('tsi.invoice_date', '<=', $filters['date_to']);
            }

            // Filter by state - join with company_gst table
            if (!empty($filters['state'])) {
                $query->join('company_gst as cg_state', function ($join) {
                    $join->on('ap.client', '=', 'cg_state.company_name');
                })->where('cg_state.state_name', $filters['state']);
            }

            // Filter by city - join with company_gst table (city stored in designation column)
            if (!empty($filters['city'])) {
                if (empty($filters['state'])) {
                    $query->join('company_gst as cg_city', function ($join) {
                        $join->on('ap.client', '=', 'cg_city.company_name');
                    })->where('cg_city.designation', $filters['city']);
                } else {
                    // State filter already joined, so just add city condition
                    $query->where('cg_state.designation', $filters['city']);
                }
            }

            $invoices = $query->orderBy('tsi.created_at', 'desc')->get();

            \Log::info('Service: Invoices fetched:', ['count' => $invoices->count()]);
            return $invoices;

        } catch (\Exception $e) {
            \Log::error('Service: Error in getDetailedInvoicesData: ' . $e->getMessage());
            \Log::error('Service: Stack trace: ' . $e->getTraceAsString());
            return collect([]);
        }
    }

    /**
     * Get wing-wise reports
     */
    public function getWingWiseReports($filters = [])
    {
        $query = DB::table('add_project as ap')
            ->leftJoin('wings as w', 'ap.wing_id', '=', 'w.id')
            ->leftJoin('total_quotations as tq', function ($join) {
                $join->on(DB::raw('ap.project_no COLLATE utf8mb4_unicode_ci'), '=', DB::raw('tq.project_no COLLATE utf8mb4_unicode_ci'));
            })
            ->leftJoin('total_sell_invoice as tsi', function ($join) {
                $join->on(DB::raw('ap.project_no COLLATE utf8mb4_unicode_ci'), '=', DB::raw('tsi.project_no COLLATE utf8mb4_unicode_ci'));
            })
            ->leftJoin('invoice_payment_details as ipd', 'tsi.id', '=', 'ipd.item_id')
            ->select([
                'w.id as wing_id',
                'w.name as wing_name',
                DB::raw('COUNT(DISTINCT ap.id) as total_projects'),
                DB::raw('COUNT(DISTINCT tq.id) as total_quotations'),
                DB::raw('COUNT(DISTINCT tsi.id) as total_invoices'),
                DB::raw('COALESCE(SUM(CASE WHEN tq.authorized = 1 OR tq.authorized = true OR tq.authorized = \'1\' THEN tq.total_amount ELSE 0 END), 0) as total_quoted_amount'),
                DB::raw('COALESCE(SUM(tsi.total_amount), 0) as total_invoiced_amount'),
                DB::raw('COALESCE(SUM(ipd.amount), 0) as total_received_amount'),
                DB::raw('COALESCE(SUM(tsi.total_amount), 0) - COALESCE(SUM(ipd.amount), 0) as pending_amount'),
            ])
            ->groupBy('w.id', 'w.name');

        $this->applyFilters($query, $filters);

        return $query->orderBy('total_invoiced_amount', 'desc')->get();
    }

    /**
     * Get department-wise reports
     */
    public function getDepartmentWiseReports($filters = [])
    {
        $query = DB::table('add_project as ap')
            ->leftJoin('new_departments as nd', 'ap.department_id', '=', 'nd.id')
            ->leftJoin('total_quotations as tq', function ($join) {
                $join->on(DB::raw('ap.project_no COLLATE utf8mb4_unicode_ci'), '=', DB::raw('tq.project_no COLLATE utf8mb4_unicode_ci'));
            })
            ->leftJoin('total_sell_invoice as tsi', function ($join) {
                $join->on(DB::raw('ap.project_no COLLATE utf8mb4_unicode_ci'), '=', DB::raw('tsi.project_no COLLATE utf8mb4_unicode_ci'));
            })
            ->leftJoin('invoice_payment_details as ipd', 'tsi.id', '=', 'ipd.item_id')
            ->select([
                'nd.id as department_id',
                'nd.name as department_name',
                DB::raw('COUNT(DISTINCT ap.id) as total_projects'),
                DB::raw('COUNT(DISTINCT tq.id) as total_quotations'),
                DB::raw('COUNT(DISTINCT tsi.id) as total_invoices'),
                DB::raw('COALESCE(SUM(CASE WHEN tq.authorized = 1 OR tq.authorized = true OR tq.authorized = \'1\' THEN tq.total_amount ELSE 0 END), 0) as total_quoted_amount'),
                DB::raw('COALESCE(SUM(tsi.total_amount), 0) as total_invoiced_amount'),
                DB::raw('COALESCE(SUM(ipd.amount), 0) as total_received_amount'),
                DB::raw('COALESCE(SUM(tsi.total_amount), 0) - COALESCE(SUM(ipd.amount), 0) as pending_amount'),
            ])
            ->groupBy('nd.id', 'nd.name');

        $this->applyFilters($query, $filters);

        return $query->orderBy('total_invoiced_amount', 'desc')->get();
    }

    /**
     * Get project-wise reports
     */
    public function getProjectWiseReports($filters = [])
    {
        $query = DB::table('add_project as ap')
            ->leftJoin('wings as w', 'ap.wing_id', '=', 'w.id')
            ->leftJoin('new_departments as nd', 'ap.department_id', '=', 'nd.id')
            ->leftJoin('user_post as up', 'ap.post_id', '=', 'up.id')
            ->leftJoin('total_quotations as tq', function ($join) {
                $join->on(DB::raw('ap.project_no COLLATE utf8mb4_unicode_ci'), '=', DB::raw('tq.project_no COLLATE utf8mb4_unicode_ci'));
            })
            ->leftJoin('total_sell_invoice as tsi', function ($join) {
                $join->on(DB::raw('ap.project_no COLLATE utf8mb4_unicode_ci'), '=', DB::raw('tsi.project_no COLLATE utf8mb4_unicode_ci'));
            })
            ->leftJoin('invoice_payment_details as ipd', 'tsi.id', '=', 'ipd.item_id')
            ->select([
                'ap.id as project_id',
                'ap.project_no',
                'ap.project_name',
                'ap.client',
                'ap.gst',
                'ap.start_date',
                'ap.end_date',
                'ap.value as project_value',
                'w.name as wing_name',
                'nd.name as department_name',
                'up.user as post_name',
                DB::raw('COUNT(DISTINCT tq.id) as total_quotations'),
                DB::raw('COUNT(DISTINCT tsi.id) as total_invoices'),
                DB::raw('COALESCE(SUM(CASE WHEN tq.authorized = 1 OR tq.authorized = true OR tq.authorized = \'1\' THEN tq.total_amount ELSE 0 END), 0) as total_quoted_amount'),
                DB::raw('COALESCE(SUM(tsi.total_amount), 0) as total_invoiced_amount'),
                DB::raw('COALESCE(SUM(ipd.amount), 0) as total_received_amount'),
                DB::raw('COALESCE(SUM(tsi.total_amount), 0) - COALESCE(SUM(ipd.amount), 0) as pending_amount'),
            ])
            ->groupBy('ap.id', 'ap.project_no', 'ap.project_name', 'ap.client', 'ap.gst', 'ap.start_date', 'ap.end_date', 'ap.value', 'w.name', 'nd.name', 'up.user');

        $this->applyFilters($query, $filters);

        return $query->orderBy('ap.created_at', 'desc')->get();
    }

    /**
     * Get post-wise reports with enhanced filtering
     */
    public function getPostWiseReports($filters = [])
    {
        // First get the base query with projects, quotations, and invoices
        $query = DB::table('add_project as ap')
            ->leftJoin('user_post as up', 'ap.post_id', '=', 'up.id')
            ->leftJoin('wings as w', 'ap.wing_id', '=', 'w.id')
            ->leftJoin('new_departments as nd', 'ap.department_id', '=', 'nd.id')
            ->leftJoin('total_quotations as tq', function ($join) {
                $join->on(DB::raw('ap.project_no COLLATE utf8mb4_unicode_ci'), '=', DB::raw('tq.project_no COLLATE utf8mb4_unicode_ci'));
            })
            ->leftJoin('total_sell_invoice as tsi', function ($join) {
                $join->on(DB::raw('ap.project_no COLLATE utf8mb4_unicode_ci'), '=', DB::raw('tsi.project_no COLLATE utf8mb4_unicode_ci'));
            })
            ->leftJoin('invoice_payment_details as ipd', 'tsi.id', '=', 'ipd.item_id')
            ->select([
                'up.id as post_id',
                'up.user as post_name',
                'w.name as wing_name',
                'nd.name as department_name',
                DB::raw('COUNT(DISTINCT ap.id) as total_projects'),
                DB::raw('COUNT(DISTINCT tq.id) as total_quotations'),
                DB::raw('COUNT(DISTINCT tsi.id) as total_invoices'),
                DB::raw('COALESCE(SUM(CASE WHEN tq.authorized = 1 OR tq.authorized = true OR tq.authorized = \'1\' THEN tq.total_amount ELSE 0 END), 0) as total_quoted_amount'),
                DB::raw('COALESCE(SUM(tsi.total_amount), 0) as total_invoiced_amount'),
                DB::raw('COALESCE(SUM(ipd.amount), 0) as total_received_amount'),
                DB::raw('COALESCE(SUM(tsi.total_amount), 0) - COALESCE(SUM(ipd.amount), 0) as pending_amount'),
            ])
            ->groupBy('up.id', 'up.user', 'w.name', 'nd.name');

        $this->applyFilters($query, $filters);

        $results = $query->orderBy('total_invoiced_amount', 'desc')->get();

        // Now get purchase invoice data for each post
        $purchaseInvoiceQuery = DB::table('total_invoice as ti')
            ->leftJoin('user_post as up', 'ti.post_id', '=', 'up.id')
            ->select([
                'ti.post_id',
                DB::raw('COUNT(DISTINCT ti.id) as total_purchase_invoices'),
                DB::raw('COALESCE(SUM(ti.total_amount), 0) as total_purchase_amount'),
                DB::raw('COALESCE(SUM(ti.pay_amount), 0) as total_purchase_paid_amount'),
                DB::raw('COALESCE(SUM(ti.total_amount - COALESCE(ti.pay_amount, 0)), 0) as total_purchase_pending_amount')
            ])
            ->whereNotNull('ti.post_id')
            ->groupBy('ti.post_id');

        // Apply filters for purchase invoices
        if (!empty($filters['financial_year'])) {
            $purchaseInvoiceQuery->where('ti.financial_year', $filters['financial_year']);
        }

        if (!empty($filters['date_from'])) {
            $purchaseInvoiceQuery->whereDate('ti.invoice_date', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $purchaseInvoiceQuery->whereDate('ti.invoice_date', '<=', $filters['date_to']);
        }

        if (!empty($filters['wing_id'])) {
            $purchaseInvoiceQuery->where('ti.wing_id', $filters['wing_id']);
        }

        if (!empty($filters['department_id'])) {
            $purchaseInvoiceQuery->where('ti.department_id', $filters['department_id']);
        }

        if (!empty($filters['post_id'])) {
            $purchaseInvoiceQuery->where('ti.post_id', $filters['post_id']);
        }

        $purchaseInvoiceData = $purchaseInvoiceQuery->get()->keyBy('post_id');

        // Get consumption data for each post
        $consumptionQuery = DB::table('detail_item_consumption as dic')
            ->leftJoin('details_purchase_invoice as dpi', 'dic.purchase_invoice_id', '=', 'dpi.id')
            ->select([
                'dpi.post_id',
                DB::raw('COALESCE(SUM(dic.quantity), 0) as total_consumed_quantity'),
                DB::raw('COALESCE(SUM(dic.total), 0) as total_consumed_amount'),
                DB::raw('COUNT(DISTINCT dic.project_no) as total_projects_consumed')
            ])
            ->whereNotNull('dpi.post_id')
            ->groupBy('dpi.post_id');

        // Apply filters for consumption
        if (!empty($filters['financial_year'])) {
            $consumptionQuery->where('dic.financial_year', $filters['financial_year']);
        }

        if (!empty($filters['date_from'])) {
            $consumptionQuery->whereDate('dic.date', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $consumptionQuery->whereDate('dic.date', '<=', $filters['date_to']);
        }

        if (!empty($filters['wing_id'])) {
            $consumptionQuery->leftJoin('total_invoice as ti_wing', 'dpi.total_invoice_id', '=', 'ti_wing.id')
                ->where('ti_wing.wing_id', $filters['wing_id']);
        }

        if (!empty($filters['department_id'])) {
            if (!empty($filters['wing_id'])) {
                $consumptionQuery->where('ti_wing.department_id', $filters['department_id']);
            } else {
                $consumptionQuery->leftJoin('total_invoice as ti_dept', 'dpi.total_invoice_id', '=', 'ti_dept.id')
                    ->where('ti_dept.department_id', $filters['department_id']);
            }
        }

        if (!empty($filters['post_id'])) {
            $consumptionQuery->where('dpi.post_id', $filters['post_id']);
        }

        $consumptionData = $consumptionQuery->get()->keyBy('post_id');

        // Merge purchase invoice and consumption data with results
        foreach ($results as $result) {
            $postId = $result->post_id;

            // Add purchase invoice data
            if (isset($purchaseInvoiceData[$postId])) {
                $result->total_purchase_invoices = $purchaseInvoiceData[$postId]->total_purchase_invoices ?? 0;
                $result->total_purchase_amount = $purchaseInvoiceData[$postId]->total_purchase_amount ?? 0;
                $result->total_purchase_paid_amount = $purchaseInvoiceData[$postId]->total_purchase_paid_amount ?? 0;
                $result->total_purchase_pending_amount = $purchaseInvoiceData[$postId]->total_purchase_pending_amount ?? 0;
            } else {
                $result->total_purchase_invoices = 0;
                $result->total_purchase_amount = 0;
                $result->total_purchase_paid_amount = 0;
                $result->total_purchase_pending_amount = 0;
            }

            // Add consumption data
            if (isset($consumptionData[$postId])) {
                $result->total_consumed_quantity = $consumptionData[$postId]->total_consumed_quantity ?? 0;
                $result->total_consumed_amount = $consumptionData[$postId]->total_consumed_amount ?? 0;
                $result->total_projects_consumed = $consumptionData[$postId]->total_projects_consumed ?? 0;
            } else {
                $result->total_consumed_quantity = 0;
                $result->total_consumed_amount = 0;
                $result->total_projects_consumed = 0;
            }
        }

        return $results;
    }

    /**
     * Get chart data for different chart types
     */
    public function getChartData($chartType, $filters = [])
    {
        switch ($chartType) {
            case 'projects_by_month':
                return $this->getProjectsByMonth($filters);
            case 'quotations_by_month':
                return $this->getQuotationsByMonth($filters);
            case 'invoices_by_month':
                return $this->getInvoicesByMonth($filters);
            case 'payments_by_month':
                return $this->getPaymentsByMonth($filters);
            case 'client_distribution':
                return $this->getClientDistribution($filters);
            case 'wing_distribution':
                return $this->getWingDistribution($filters);
            default:
                return [];
        }
    }

    /**
     * Export report to PDF
     */
    public function exportReportToPdf($type, $filters = [])
    {
        // This would integrate with a PDF library like DomPDF or TCPDF
        // For now, return a placeholder response
        return response()->json(['message' => 'PDF export functionality will be implemented']);
    }

    /**
     * Export report to Excel
     */
    public function exportReportToExcel($type, $filters = [])
    {
        // This would integrate with Laravel Excel
        // For now, return a placeholder response
        return response()->json(['message' => 'Excel export functionality will be implemented']);
    }

    // Private helper methods

    private function buildBaseQuery($filters = [])
    {
        return DB::table('add_project as ap')
            ->leftJoin('total_quotations as tq', function ($join) {
                $join->on(DB::raw('ap.project_no COLLATE utf8mb4_unicode_ci'), '=', DB::raw('tq.project_no COLLATE utf8mb4_unicode_ci'));
            })
            ->leftJoin('total_sell_invoice as tsi', function ($join) {
                $join->on(DB::raw('ap.project_no COLLATE utf8mb4_unicode_ci'), '=', DB::raw('tsi.project_no COLLATE utf8mb4_unicode_ci'));
            })
            ->leftJoin('invoice_payment_details as ipd', 'tsi.id', '=', 'ipd.item_id');
    }

    private function applyFilters($query, $filters)
    {
        if (!empty($filters['financial_year'])) {
            // Use the financial_year column directly from add_project table
            $query->where('ap.financial_year', $filters['financial_year']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('ap.start_date', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('ap.start_date', '<=', $filters['date_to']);
        }

        if (!empty($filters['client'])) {
            $query->where('ap.client', 'like', '%' . $filters['client'] . '%');
        }

        if (!empty($filters['wing_id'])) {
            $query->where('ap.wing_id', $filters['wing_id']);
        }

        if (!empty($filters['department_id'])) {
            $query->where('ap.department_id', $filters['department_id']);
        }

        if (!empty($filters['post_id'])) {
            $query->where('ap.post_id', $filters['post_id']);
        }

        // Filter by state - join with company_gst table
        if (!empty($filters['state'])) {
            $query->join('company_gst as cg_state', 'ap.client', '=', 'cg_state.company_name')
                ->where('cg_state.state_name', $filters['state']);
        }

        // Filter by city - join with company_gst table (city stored in designation column)
        if (!empty($filters['city'])) {
            // If state filter already applied, use existing join
            if (empty($filters['state'])) {
                $query->join('company_gst as cg_city', 'ap.client', '=', 'cg_city.company_name')
                    ->where('cg_city.designation', $filters['city']);
            } else {
                // State filter already joined, so just add city condition
                $query->where('cg_state.designation', $filters['city']);
            }
        }
    }

    private function getTotalProjects($filters)
    {
        $query = AddProject::query();
        $this->applyFiltersToModel($query, $filters);
        return $query->count();
    }

    private function getTotalQuotations($filters)
    {
        $query = TotalQuotation::query();
        if (!empty($filters['financial_year'])) {
            $query->where('financial_year', $filters['financial_year']);
            // When filtering by financial year, count ALL quotations for that year
            return $query->count();
        } else {
            // When no financial year filter, only count authorized quotations
            $query->where(function ($q) {
                $q->where('authorized', 1)
                    ->orWhere('authorized', true)
                    ->orWhere('authorized', '1');
            });
            return $query->count();
        }
    }

    private function getTotalCreatedQuotationsCount($filters)
    {
        $query = TotalQuotation::query();
        if (!empty($filters['financial_year'])) {
            $query->where('financial_year', $filters['financial_year']);
        }
        return $query->count();
    }

    private function getTotalCreatedQuotationsAmount($filters)
    {
        $query = TotalQuotation::query();
        if (!empty($filters['financial_year'])) {
            $query->where('financial_year', $filters['financial_year']);
        }
        return $query->sum('total_amount') ?? 0;
    }

    private function getAuthorizedQuotationsCount($filters)
    {
        $query = TotalQuotation::query();
        $query->where(function ($q) {
            $q->where('authorized', 1)
                ->orWhere('authorized', true)
                ->orWhere('authorized', '1');
        });
        if (!empty($filters['financial_year'])) {
            $query->where('financial_year', $filters['financial_year']);
        }
        return $query->count();
    }

    private function getAuthorizedQuotationsAmount($filters)
    {
        return $this->getTotalQuotedAmount($filters);
    }

    private function getWorkTimelineStats($filters)
    {
        $baseQuery = TotalQuotation::query();
        if (!empty($filters['financial_year'])) {
            $baseQuery->where('financial_year', $filters['financial_year']);
        }

        return [
            'started' => (clone $baseQuery)->whereNotNull('work_start_date')->count(),
            'in_progress' => (clone $baseQuery)->whereNotNull('work_start_date')->whereNull('work_end_date')->count(),
            'completed' => (clone $baseQuery)->whereNotNull('work_end_date')->count(),
        ];
    }

    private function getTotalInvoices($filters)
    {
        $query = TotalSellInvoice::query();
        if (!empty($filters['financial_year'])) {
            // Use financial_year column directly from total_sell_invoice table
            $query->where('financial_year', $filters['financial_year']);
        }
        return $query->count();
    }

    private function getTotalQuotedAmount($filters)
    {
        $query = TotalQuotation::query();

        // Always filter for authorized quotations only
        $query->where(function ($q) {
            $q->where('authorized', 1)
                ->orWhere('authorized', true)
                ->orWhere('authorized', '1');
        });

        if (!empty($filters['financial_year'])) {
            $query->where('financial_year', $filters['financial_year']);
        }

        return $query->sum('total_amount') ?? 0;
    }

    private function getTotalInvoicedAmount($filters)
    {
        $query = TotalSellInvoice::query();
        if (!empty($filters['financial_year'])) {
            // Use financial_year column directly from total_sell_invoice table
            $query->where('financial_year', $filters['financial_year']);
        }
        return $query->sum('total_amount') ?? 0;
    }

    private function getTotalReceivedAmount($filters)
    {
        $query = InvoicePaymentDetail::query()
            ->join('total_sell_invoice as tsi', 'invoice_payment_details.item_id', '=', 'tsi.id');

        if (!empty($filters['financial_year'])) {
            // Use financial_year column from total_sell_invoice table
            $query->where('tsi.financial_year', $filters['financial_year']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('invoice_payment_details.created_at', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->whereDate('invoice_payment_details.created_at', '<=', $filters['date_to']);
        }
        return $query->sum('invoice_payment_details.amount') ?? 0;
    }

    /**
     * Get pending amount (invoiced amount - received amount)
     */
    private function getPendingAmount($filters)
    {
        $invoicedAmount = $this->getTotalInvoicedAmount($filters);
        $receivedAmount = $this->getTotalReceivedAmount($filters);
        return $invoicedAmount - $receivedAmount;
    }

    /**
     * Get total purchase invoices count
     */
    private function getTotalPurchaseInvoices($filters)
    {
        $query = DB::table('total_invoice');

        if (!empty($filters['financial_year'])) {
            $query->where('financial_year', $filters['financial_year']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('invoice_date', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('invoice_date', '<=', $filters['date_to']);
        }

        return $query->count();
    }

    /**
     * Get total purchase invoice amount
     */
    private function getTotalPurchaseInvoiceAmount($filters)
    {
        $query = DB::table('total_invoice');

        if (!empty($filters['financial_year'])) {
            $query->where('financial_year', $filters['financial_year']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('invoice_date', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('invoice_date', '<=', $filters['date_to']);
        }

        return $query->sum('total_amount') ?? 0;
    }

    /**
     * Get total purchase paid amount
     */
    private function getTotalPurchasePaidAmount($filters)
    {
        $query = DB::table('total_invoice');

        if (!empty($filters['financial_year'])) {
            $query->where('financial_year', $filters['financial_year']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('invoice_date', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('invoice_date', '<=', $filters['date_to']);
        }

        return $query->sum('pay_amount') ?? 0;
    }

    /**
     * Get total purchase pending amount (total amount - paid amount)
     */
    private function getTotalPurchasePendingAmount($filters)
    {
        $totalAmount = $this->getTotalPurchaseInvoiceAmount($filters);
        $paidAmount = $this->getTotalPurchasePaidAmount($filters);
        return $totalAmount - $paidAmount;
    }

    /**
     * Get direct expense purchase invoice count
     */
    private function getDirectExpensePurchaseCount($filters)
    {
        $query = DB::table('total_invoice')
            ->where('expense_type', 'direct');

        if (!empty($filters['financial_year'])) {
            $query->where('financial_year', $filters['financial_year']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('invoice_date', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('invoice_date', '<=', $filters['date_to']);
        }

        return $query->count();
    }

    /**
     * Get direct expense purchase invoice amount
     */
    private function getDirectExpensePurchaseAmount($filters)
    {
        $query = DB::table('total_invoice')
            ->where('expense_type', 'direct');

        if (!empty($filters['financial_year'])) {
            $query->where('financial_year', $filters['financial_year']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('invoice_date', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('invoice_date', '<=', $filters['date_to']);
        }

        return $query->sum('total_amount') ?? 0;
    }

    /**
     * Get direct expense purchase paid amount
     */
    private function getDirectExpensePurchasePaid($filters)
    {
        $query = DB::table('total_invoice')
            ->where('expense_type', 'direct');

        if (!empty($filters['financial_year'])) {
            $query->where('financial_year', $filters['financial_year']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('invoice_date', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('invoice_date', '<=', $filters['date_to']);
        }

        return $query->sum('pay_amount') ?? 0;
    }

    /**
     * Get direct expense purchase pending amount
     */
    private function getDirectExpensePurchasePending($filters)
    {
        $totalAmount = $this->getDirectExpensePurchaseAmount($filters);
        $paidAmount = $this->getDirectExpensePurchasePaid($filters);
        return $totalAmount - $paidAmount;
    }

    /**
     * Get indirect expense purchase invoice count
     */
    private function getIndirectExpensePurchaseCount($filters)
    {
        $query = DB::table('total_invoice')
            ->where('expense_type', 'indirect');

        if (!empty($filters['financial_year'])) {
            $query->where('financial_year', $filters['financial_year']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('invoice_date', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('invoice_date', '<=', $filters['date_to']);
        }

        return $query->count();
    }

    /**
     * Get indirect expense purchase invoice amount
     */
    private function getIndirectExpensePurchaseAmount($filters)
    {
        $query = DB::table('total_invoice')
            ->where('expense_type', 'indirect');

        if (!empty($filters['financial_year'])) {
            $query->where('financial_year', $filters['financial_year']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('invoice_date', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('invoice_date', '<=', $filters['date_to']);
        }

        return $query->sum('total_amount') ?? 0;
    }

    /**
     * Get indirect expense purchase paid amount
     */
    private function getIndirectExpensePurchasePaid($filters)
    {
        $query = DB::table('total_invoice')
            ->where('expense_type', 'indirect');

        if (!empty($filters['financial_year'])) {
            $query->where('financial_year', $filters['financial_year']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('invoice_date', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('invoice_date', '<=', $filters['date_to']);
        }

        return $query->sum('pay_amount') ?? 0;
    }

    /**
     * Get total number of projects where items have been consumed
     */
    public function getTotalConsumedProjectsCount($filters = [])
    {
        $query = DB::table('detail_item_consumption as dic');

        if (!empty($filters['financial_year'])) {
            $query->where('dic.financial_year', $filters['financial_year']);
        }
        if (!empty($filters['date_from'])) {
            $query->whereDate('dic.date', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->whereDate('dic.date', '<=', $filters['date_to']);
        }

        // Apply project-related filters if provided
        if (!empty($filters['client']) || !empty($filters['wing_id']) || !empty($filters['department_id']) || !empty($filters['post_id'])) {
            $query->leftJoin('add_project as ap', function ($join) {
                $join->on(DB::raw('dic.project_no COLLATE utf8mb4_unicode_ci'), '=', DB::raw('ap.project_no COLLATE utf8mb4_unicode_ci'));
            });
            if (!empty($filters['client']))
                $query->where('ap.client', 'like', '%' . $filters['client'] . '%');
            if (!empty($filters['wing_id']))
                $query->where('ap.wing_id', $filters['wing_id']);
            if (!empty($filters['department_id']))
                $query->where('ap.department_id', $filters['department_id']);
            if (!empty($filters['post_id']))
                $query->where('ap.post_id', $filters['post_id']);
        }

        return $query->distinct('dic.project_no')->count('dic.project_no');
    }

    /**
     * Get summary of projects with item consumption
     */
    public function getConsumedProjectsSummary($filters = [])
    {
        $query = DB::table('detail_item_consumption as dic')
            ->leftJoin('add_project as ap', function ($join) {
                $join->on(DB::raw('dic.project_no COLLATE utf8mb4_unicode_ci'), '=', DB::raw('ap.project_no COLLATE utf8mb4_unicode_ci'));
            })
            ->leftJoin('wings as w', 'ap.wing_id', '=', 'w.id')
            ->leftJoin('new_departments as nd', 'ap.department_id', '=', 'nd.id')
            ->leftJoin('user_post as up', 'ap.post_id', '=', 'up.id')
            ->select([
                'dic.project_no',
                'dic.project_name',
                'ap.client',
                'w.name as wing_name',
                'nd.name as department_name',
                'up.user as post_name',
                DB::raw('SUM(dic.total) as total_consumed_amount'),
                DB::raw('COUNT(dic.id) as total_consumption_entries'),
                DB::raw('MAX(dic.date) as last_consumption_date'),
                'ap.id as project_id'
            ])
            ->groupBy('dic.project_no', 'dic.project_name', 'ap.client', 'w.name', 'nd.name', 'up.user', 'ap.id');

        if (!empty($filters['financial_year'])) {
            $query->where('dic.financial_year', $filters['financial_year']);
        }
        if (!empty($filters['date_from'])) {
            $query->whereDate('dic.date', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->whereDate('dic.date', '<=', $filters['date_to']);
        }

        if (!empty($filters['client'])) {
            $query->where('ap.client', 'like', '%' . $filters['client'] . '%');
        }
        if (!empty($filters['wing_id'])) {
            $query->where('ap.wing_id', $filters['wing_id']);
        }
        if (!empty($filters['department_id'])) {
            $query->where('ap.department_id', $filters['department_id']);
        }
        if (!empty($filters['post_id'])) {
            $query->where('ap.post_id', $filters['post_id']);
        }

        return $query->orderBy('total_consumed_amount', 'desc')->get();
    }

    /**
     * Get detailed consumption for a specific project
     */
    public function getProjectDetailedConsumption($projectNo, $filters = [])
    {
        $query = DB::table('detail_item_consumption as dic')
            ->where('dic.project_no', '=', $projectNo)
            ->select([
                'dic.id',
                'dic.date',
                'dic.company_name',
                'dic.description as item_description',
                'dic.hsn_code',
                'dic.rate',
                'dic.quantity',
                'dic.cgst',
                'dic.sgst',
                'dic.igst',
                'dic.amount',
                'dic.total',
                'dic.delivery_challan',
                'dic.project_expense',
                'dic.project_month',
                'dic.financial_year'
            ])
            ->orderBy('dic.date', 'desc');

        if (!empty($filters['financial_year'])) {
            $query->where('dic.financial_year', $filters['financial_year']);
        }
        if (!empty($filters['date_from'])) {
            $query->whereDate('dic.date', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->whereDate('dic.date', '<=', $filters['date_to']);
        }

        return $query->get();
    }

    /**
     * Get indirect expense purchase pending amount
     */
    private function getIndirectExpensePurchasePending($filters)
    {
        $totalAmount = $this->getIndirectExpensePurchaseAmount($filters);
        $paidAmount = $this->getIndirectExpensePurchasePaid($filters);
        return $totalAmount - $paidAmount;
    }

    /**
     * Get all quotations and invoices for a specific project
     */
    public function getProjectQuotationsAndInvoices($projectNo, $filters = [])
    {
        try {

            // Get all quotations for the project (including non-authorized for display)
            // Join with project table to get wing, department, and post information
            $quotationsQuery = DB::table('total_quotations as tq')
                ->leftJoin('add_project as ap', function ($join) {
                    $join->on(DB::raw('tq.project_no COLLATE utf8mb4_unicode_ci'), '=', DB::raw('ap.project_no COLLATE utf8mb4_unicode_ci'));
                })
                ->leftJoin('wings as w', 'ap.wing_id', '=', 'w.id')
                ->leftJoin('new_departments as nd', 'ap.department_id', '=', 'nd.id')
                ->leftJoin('user_post as up', 'ap.post_id', '=', 'up.id')
                ->where('tq.project_no', $projectNo)
                ->select([
                    'tq.id',
                    'tq.quotation_no',
                    'tq.quotation_date',
                    'tq.total_amount',
                    'tq.authorized',
                    'tq.created_at',
                    'w.name as wing_name',
                    'nd.name as department_name',
                    'up.user as post_name'
                ]);

            // Apply date filters to quotations
            if (!empty($filters['financial_year'])) {
                $quotationsQuery->where('tq.financial_year', $filters['financial_year']);
            }

            if (!empty($filters['date_from'])) {
                $quotationsQuery->whereDate('tq.quotation_date', '>=', $filters['date_from']);
            }

            if (!empty($filters['date_to'])) {
                $quotationsQuery->whereDate('tq.quotation_date', '<=', $filters['date_to']);
            }

            $quotations = $quotationsQuery->orderBy('tq.created_at', 'desc')->get();

            // Get all invoices for the project
            // Join with project table to get wing, department, and post information
            $invoicesQuery = DB::table('total_sell_invoice as tsi')
                ->leftJoin('add_project as ap', function ($join) {
                    $join->on(DB::raw('tsi.project_no COLLATE utf8mb4_unicode_ci'), '=', DB::raw('ap.project_no COLLATE utf8mb4_unicode_ci'));
                })
                ->leftJoin('wings as w', 'ap.wing_id', '=', 'w.id')
                ->leftJoin('new_departments as nd', 'ap.department_id', '=', 'nd.id')
                ->leftJoin('user_post as up', 'ap.post_id', '=', 'up.id')
                ->where('tsi.project_no', $projectNo)
                ->select([
                    'tsi.id',
                    'tsi.invoice_no',
                    'tsi.invoice_date',
                    'tsi.total_amount',
                    'tsi.created_at',
                    'w.name as wing_name',
                    'nd.name as department_name',
                    'up.user as post_name'
                ]);

            // Apply date filters to invoices
            if (!empty($filters['financial_year'])) {
                // Use financial_year column directly from total_sell_invoice table
                $invoicesQuery->where('tsi.financial_year', $filters['financial_year']);
            }

            if (!empty($filters['date_from'])) {
                $invoicesQuery->whereDate('tsi.invoice_date', '>=', $filters['date_from']);
            }

            if (!empty($filters['date_to'])) {
                $invoicesQuery->whereDate('tsi.invoice_date', '<=', $filters['date_to']);
            }

            $invoices = $invoicesQuery->orderBy('tsi.created_at', 'desc')->get();

            // Calculate totals - only include authorized quotations for quoted amount
            $totalQuotedAmount = $quotations->where(function ($q) {
                return $q->authorized == 1 || $q->authorized == true || $q->authorized == '1';
            })->sum('total_amount');
            $totalInvoicedAmount = $invoices->sum('total_amount');

            // Get payments for invoices
            $paymentsQuery = DB::table('invoice_payment_details as ipd')
                ->join('total_sell_invoice as tsi', 'ipd.item_id', '=', 'tsi.id')
                ->leftJoin('add_project as ap', function ($join) {
                    $join->on(DB::raw('tsi.project_no COLLATE utf8mb4_unicode_ci'), '=', DB::raw('ap.project_no COLLATE utf8mb4_unicode_ci'));
                })
                ->leftJoin('wings as w', 'ap.wing_id', '=', 'w.id')
                ->leftJoin('new_departments as nd', 'ap.department_id', '=', 'nd.id')
                ->leftJoin('user_post as up', 'ap.post_id', '=', 'up.id')
                ->where('tsi.project_no', $projectNo)
                ->select([
                    'ipd.id',
                    'ipd.amount',
                    'ipd.created_at as payment_date',
                    'tsi.invoice_no',
                    'ipd.created_at',
                    'w.name as wing_name',
                    'nd.name as department_name',
                    'up.user as post_name'
                ]);

            // Apply date filters to payments
            if (!empty($filters['financial_year'])) {
                // Use financial_year column directly from total_sell_invoice table
                $paymentsQuery->where('tsi.financial_year', $filters['financial_year']);
            }

            if (!empty($filters['date_from'])) {
                $paymentsQuery->whereDate('ipd.created_at', '>=', $filters['date_from']);
            }

            if (!empty($filters['date_to'])) {
                $paymentsQuery->whereDate('ipd.created_at', '<=', $filters['date_to']);
            }

            $payments = $paymentsQuery->orderBy('created_at', 'desc')->get();

            $totalReceivedAmount = $payments->sum('amount');
            $pendingAmount = $totalInvoicedAmount - $totalReceivedAmount;

            // Get DC count for this project
            $dcCount = $this->getProjectDcCount($projectNo, $filters);

            return [
                'project_no' => $projectNo,
                'quotations' => $quotations,
                'invoices' => $invoices,
                'payments' => $payments,
                'totals' => [
                    'total_quoted_amount' => $totalQuotedAmount,
                    'total_invoiced_amount' => $totalInvoicedAmount,
                    'total_received_amount' => $totalReceivedAmount,
                    'pending_amount' => $pendingAmount,
                    'quotations_count' => $quotations->count(),
                    'invoices_count' => $invoices->count(),
                    'payments_count' => $payments->count(),
                    'dc_count' => $dcCount
                ]
            ];
        } catch (\Exception $e) {
            \Log::error('Error in getProjectQuotationsAndInvoices: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get DC count for a specific project
     * This method counts DCs that reference detail_item_consumption records for the given project
     */
    private function getProjectDcCount($projectNo, $filters = [])
    {
        try {
            // Get all detail_item_consumption IDs for this project
            $consumptionIds = DB::table('detail_item_consumption')
                ->where('project_no', $projectNo)
                ->pluck('id')
                ->toArray();

            if (empty($consumptionIds)) {
                return 0;
            }

            // Count DCs that have any of these consumption IDs in their detail_item_consumption_id JSON field
            $dcCount = DB::table('total_dc')
                ->where(function ($query) use ($consumptionIds) {
                    foreach ($consumptionIds as $id) {
                        $query->orWhere('detail_item_consumption_id', 'like', '%"' . $id . '"%');
                    }
                })
                ->count();

            return $dcCount;
        } catch (\Exception $e) {
            \Log::error('Error in getProjectDcCount: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Get detailed DC items for a specific project
     * This method gets all detail_dc records that belong to DCs referencing this project's consumption items
     */
    public function getProjectDcDetails($projectNo, $filters = [])
    {
        try {
            // Get all detail_item_consumption IDs for this project
            $consumptionIds = DB::table('detail_item_consumption')
                ->where('project_no', $projectNo)
                ->pluck('id')
                ->toArray();

            if (empty($consumptionIds)) {
                return collect([]);
            }

            // Get all total_dc IDs that reference these consumption items
            $totalDcIds = DB::table('total_dc')
                ->where(function ($query) use ($consumptionIds) {
                    foreach ($consumptionIds as $id) {
                        $query->orWhere('detail_item_consumption_id', 'like', '%"' . $id . '"%');
                    }
                })
                ->pluck('id')
                ->toArray();

            if (empty($totalDcIds)) {
                return collect([]);
            }

            // Get all detail_dc records for these total_dc IDs
            $query = DB::table('detail_dc as dd')
                ->leftJoin('total_dc as td', 'dd.total_dc_id', '=', 'td.id')
                ->whereIn('dd.total_dc_id', $totalDcIds)
                ->select([
                    'dd.id',
                    'dd.total_dc_id',
                    'dd.dc_number',
                    'dd.company_name',
                    'dd.delivery_address',
                    'dd.delivery_address_id',
                    'dd.billing_address',
                    'dd.item_description',
                    'dd.hsn_code',
                    'dd.denom',
                    'dd.rate',
                    'dd.quantity',
                    'dd.amount',
                    'dd.cgst',
                    'dd.sgst',
                    'dd.igst',
                    'dd.total',
                    'dd.created_date',
                    'dd.created_by',
                    'td.dc_number as total_dc_number',
                    'td.file_name'
                ]);

            // Apply date filters if provided
            if (!empty($filters['date_from'])) {
                $query->whereDate('dd.created_date', '>=', $filters['date_from']);
            }

            if (!empty($filters['date_to'])) {
                $query->whereDate('dd.created_date', '<=', $filters['date_to']);
            }

            return $query->orderBy('dd.created_date', 'desc')->get();

        } catch (\Exception $e) {
            \Log::error('Error in getProjectDcDetails: ' . $e->getMessage());
            return collect([]);
        }
    }

    /**
     * Debug method to check project and quotation data
     */
    public function debugProjectData()
    {
        try {
            // Check total projects
            $totalProjects = DB::table('add_project')->count();

            // Check total quotations
            $totalQuotations = DB::table('total_quotations')->count();

            // Check authorized quotations with different values
            $authorizedQuotationsBool = DB::table('total_quotations')->where('authorized', true)->count();
            $authorizedQuotationsInt = DB::table('total_quotations')->where('authorized', 1)->count();
            $authorizedQuotationsString = DB::table('total_quotations')->where('authorized', '1')->count();

            // Check projects with authorized quotations using simple join
            $projectsWithAuthQuotes = DB::table('add_project as ap')
                ->join('total_quotations as tq', function ($join) {
                    $join->on(DB::raw('ap.project_no COLLATE utf8mb4_unicode_ci'), '=', DB::raw('tq.project_no COLLATE utf8mb4_unicode_ci'));
                })
                ->where(function ($q) {
                    $q->where('tq.authorized', true)
                        ->orWhere('tq.authorized', 1)
                        ->orWhere('tq.authorized', '1');
                })
                ->groupBy('ap.id')
                ->count();

            // Get sample data
            $sampleProjects = DB::table('add_project')->select('project_no')->limit(5)->get();
            $sampleQuotations = DB::table('total_quotations')->select('project_no', 'authorized')->limit(5)->get();

            return [
                'total_projects' => $totalProjects,
                'total_quotations' => $totalQuotations,
                'authorized_quotations_bool' => $authorizedQuotationsBool,
                'authorized_quotations_int' => $authorizedQuotationsInt,
                'authorized_quotations_string' => $authorizedQuotationsString,
                'projects_with_auth_quotes' => $projectsWithAuthQuotes,
                'sample_projects' => $sampleProjects,
                'sample_quotations' => $sampleQuotations
            ];
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Get running projects (projects with at least one authorized quotation) - Alternative approach
     */
    public function getRunningProjectsAlternative($filters = [])
    {
        try {
            $query = DB::table('add_project as ap')
                ->leftJoin('wings as w', 'ap.wing_id', '=', 'w.id')
                ->leftJoin('new_departments as nd', 'ap.department_id', '=', 'nd.id')
                ->leftJoin('user_post as up', 'ap.post_id', '=', 'up.id')
                ->join('total_quotations as tq', function ($join) {
                    $join->on(DB::raw('ap.project_no COLLATE utf8mb4_unicode_ci'), '=', DB::raw('tq.project_no COLLATE utf8mb4_unicode_ci'));
                })
                ->select([
                    'ap.id',
                    'ap.project_no',
                    'ap.project_name',
                    'ap.client',
                    'ap.start_date',
                    'ap.end_date',
                    DB::raw('SUM(tq.total_amount) as project_value'),
                    'w.name as wing_name',
                    'nd.name as department_name',
                    'up.user as post_name'
                ])
                ->where(function ($q) {
                    $q->where('tq.authorized', true)
                        ->orWhere('tq.authorized', 1)
                        ->orWhere('tq.authorized', '1');
                })
                ->where('ap.status', '!=', 1) // Exclude completed projects (status = 1)
                ->groupBy('ap.id', 'ap.project_no', 'ap.project_name', 'ap.client', 'ap.start_date', 'ap.end_date', 'w.name', 'nd.name', 'up.user');

            $this->applyFilters($query, $filters);
            return $query->orderBy('ap.id', 'desc')->get();
        } catch (\Exception $e) {
            \Log::error('Error in getRunningProjectsAlternative: ' . $e->getMessage());
            return collect([]);
        }
    }
    /**
     * Get running projects (projects with at least one authorized quotation)
     */
    public function getRunningProjects($filters = [])
    {
        // Use the alternative method which handles multiple quotations correctly
        return $this->getRunningProjectsAlternative($filters);
    }

    /**
     * Get completed projects (projects with status = 1)
     */
    public function getCompletedProjects($filters = [])
    {
        try {
            $query = DB::table('add_project as ap')
                ->leftJoin('wings as w', 'ap.wing_id', '=', 'w.id')
                ->leftJoin('new_departments as nd', 'ap.department_id', '=', 'nd.id')
                ->leftJoin('user_post as up', 'ap.post_id', '=', 'up.id')
                ->leftJoin('total_quotations as tq', function ($join) {
                    $join->on(DB::raw('ap.project_no COLLATE utf8mb4_unicode_ci'), '=', DB::raw('tq.project_no COLLATE utf8mb4_unicode_ci'));
                })
                ->select([
                    'ap.id',
                    'ap.project_no',
                    'ap.project_name',
                    'ap.client',
                    'ap.start_date',
                    'ap.end_date',
                    DB::raw('COALESCE(SUM(tq.total_amount), 0) as project_value'),
                    'w.name as wing_name',
                    'nd.name as department_name',
                    'up.user as post_name'
                ])
                ->where('ap.status', 1)
                ->groupBy('ap.id', 'ap.project_no', 'ap.project_name', 'ap.client', 'ap.start_date', 'ap.end_date', 'w.name', 'nd.name', 'up.user');

            $this->applyFilters($query, $filters);
            return $query->orderBy('ap.id', 'desc')->get();
        } catch (\Exception $e) {
            \Log::error('Error in getCompletedProjects: ' . $e->getMessage());
            return collect([]);
        }
    }

    /**
     * Get detailed project information by project number
     */
    public function getProjectDetails($projectNo, $filters = [])
    {
        // Get project basic info
        $project = DB::table('add_project as ap')
            ->leftJoin('wings as w', 'ap.wing_id', '=', 'w.id')
            ->leftJoin('new_departments as nd', 'ap.department_id', '=', 'nd.id')
            ->leftJoin('user_post as up', 'ap.post_id', '=', 'up.id')
            ->select([
                'ap.id',
                'ap.project_no',
                'ap.project_name',
                'ap.client',
                'ap.gst',
                'ap.start_date',
                'ap.end_date',
                'ap.value as project_value',
                'ap.status',
                'w.name as wing_name',
                'nd.name as department_name',
                'up.user as post_name'
            ])
            ->where('ap.project_no', $projectNo)
            ->first();

        if (!$project) {
            return null;
        }

        // Get quotations data - include all quotations when filtering by financial year
        $quotationsQuery = DB::table('total_quotations')
            ->where('project_no', $projectNo);

        if (!empty($filters['financial_year'])) {
            $quotationsQuery->where('financial_year', $filters['financial_year']);
        }

        $quotationsQuery->selectRaw('COUNT(*) as total_quotations, COALESCE(SUM(CASE WHEN authorized = 1 OR authorized = true OR authorized = \'1\' THEN total_amount ELSE 0 END), 0) as quoted_amount');
        $quotationsData = $quotationsQuery->first();

        // Get invoices data
        $invoicesQuery = DB::table('total_sell_invoice')
            ->where('project_no', $projectNo);

        if (!empty($filters['financial_year'])) {
            $invoicesQuery->where('financial_year', $filters['financial_year']);
        }

        $invoicesQuery->selectRaw('COUNT(*) as total_invoices, COALESCE(SUM(total_amount), 0) as invoiced_amount');
        $invoicesData = $invoicesQuery->first();

        // Get payments data
        $paymentsQuery = DB::table('invoice_payment_details as ipd')
            ->join('total_sell_invoice as tsi', 'ipd.item_id', '=', 'tsi.id')
            ->where('tsi.project_no', $projectNo);

        if (!empty($filters['financial_year'])) {
            $paymentsQuery->where('tsi.financial_year', $filters['financial_year']);
        }

        $paymentsQuery->selectRaw('COALESCE(SUM(ipd.amount), 0) as received_amount');
        $paymentsData = $paymentsQuery->first();

        // Calculate pending amount
        $pendingAmount = ($invoicesData->invoiced_amount ?? 0) - ($paymentsData->received_amount ?? 0);

        // Update project value to show sum of quotation amounts
        $project->project_value = $quotationsData->quoted_amount ?? 0;

        return [
            'project' => $project,
            'total_quotations' => $quotationsData->total_quotations ?? 0,
            'total_invoices' => $invoicesData->total_invoices ?? 0,
            'quoted_amount' => $quotationsData->quoted_amount ?? 0,
            'invoiced_amount' => $invoicesData->invoiced_amount ?? 0,
            'received_amount' => $paymentsData->received_amount ?? 0,
            'pending_amount' => $pendingAmount
        ];
    }

    private function getRecentActivities($filters)
    {
        // Get recent projects, quotations, invoices, and payments
        $recentProjects = AddProject::with(['assignedWing', 'assignedDepartment', 'post'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recentQuotations = TotalQuotation::orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recentInvoices = TotalSellInvoice::orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return [
            'projects' => $recentProjects,
            'quotations' => $recentQuotations,
            'invoices' => $recentInvoices,
        ];
    }

    private function getProjectsByMonth($filters)
    {
        $query = AddProject::selectRaw('MONTH(selecte_date) as month, COUNT(*) as count')
            ->groupBy(DB::raw('MONTH(selecte_date)'))
            ->orderBy(DB::raw('MONTH(selecte_date)'));

        if (!empty($filters['financial_year'])) {
            $query->where('financial_year', $filters['financial_year']);
        }

        return $query->get();
    }

    private function getQuotationsByMonth($filters)
    {
        $query = TotalQuotation::selectRaw('MONTH(quotation_date) as month, COUNT(*) as count')
            ->groupBy(DB::raw('MONTH(quotation_date)'))
            ->orderBy(DB::raw('MONTH(quotation_date)'));

        if (!empty($filters['financial_year'])) {
            // When filtering by financial year, show ALL quotations for that year
            $query->where('financial_year', $filters['financial_year']);
        } else {
            // When no financial year filter, only show authorized quotations
            $query->where(function ($q) {
                $q->where('authorized', 1)
                    ->orWhere('authorized', true)
                    ->orWhere('authorized', '1');
            });
        }

        return $query->get();
    }

    private function getInvoicesByMonth($filters)
    {
        $query = TotalSellInvoice::selectRaw('MONTH(invoice_date) as month, COUNT(*) as count')
            ->groupBy(DB::raw('MONTH(invoice_date)'))
            ->orderBy(DB::raw('MONTH(invoice_date)'));

        if (!empty($filters['financial_year'])) {
            // Use financial_year column directly from total_sell_invoice table
            $query->where('financial_year', $filters['financial_year']);
        }

        return $query->get();
    }

    private function getPaymentsByMonth($filters)
    {
        $query = InvoicePaymentDetail::selectRaw('MONTH(invoice_payment_details.created_at) as month, COUNT(*) as count')
            ->join('total_sell_invoice as tsi', 'invoice_payment_details.item_id', '=', 'tsi.id')
            ->groupBy(DB::raw('MONTH(invoice_payment_details.created_at)'))
            ->orderBy(DB::raw('MONTH(invoice_payment_details.created_at)'));

        if (!empty($filters['financial_year'])) {
            // Use financial_year column from total_sell_invoice table
            $query->where('tsi.financial_year', $filters['financial_year']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('invoice_payment_details.created_at', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->whereDate('invoice_payment_details.created_at', '<=', $filters['date_to']);
        }

        return $query->get();
    }

    private function getTopClients($filters)
    {
        return $this->getClientWiseReports($filters)->take(5);
    }

    private function getTopWings($filters)
    {
        return $this->getWingWiseReports($filters)->take(5);
    }

    private function getTopDepartments($filters)
    {
        return $this->getDepartmentWiseReports($filters)->take(5);
    }

    private function getTopPosts($filters)
    {
        return $this->getPostWiseReports($filters)->take(5);
    }

    private function getClientDistribution($filters)
    {
        return AddProject::selectRaw('client, COUNT(*) as count')
            ->groupBy('client')
            ->orderBy('count', 'desc')
            ->limit(10)
            ->get();
    }

    private function getWingDistribution($filters)
    {
        return DB::table('add_project as ap')
            ->join('wings as w', 'ap.wing_id', '=', 'w.id')
            ->selectRaw('w.name as wing_name, COUNT(*) as count')
            ->groupBy('w.id', 'w.name')
            ->orderBy('count', 'desc')
            ->limit(10)
            ->get();
    }

    /**
     * Get available financial years from add_project table
     */
    public function getAvailableFinancialYears()
    {
        try {
            $financialYears = DB::table('add_project')
                ->select('financial_year')
                ->whereNotNull('financial_year')
                ->where('financial_year', '!=', '')
                ->distinct()
                ->orderBy('financial_year', 'desc')
                ->pluck('financial_year')
                ->toArray();

            return $financialYears;
        } catch (\Exception $e) {
            \Log::error('Error getting available financial years: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get current financial year
     */
    public function getCurrentFinancialYear()
    {
        $currentYear = date('Y');
        $currentMonth = date('m');

        if ($currentMonth >= 4) {
            return $currentYear . '-' . ($currentYear + 1);
        } else {
            return ($currentYear - 1) . '-' . $currentYear;
        }
    }

    /**
     * Debug financial year data
     */
    public function debugFinancialYearData()
    {
        try {
            // Check financial years in add_project table
            $projectFinancialYears = DB::table('add_project')
                ->select('financial_year', DB::raw('COUNT(*) as count'))
                ->whereNotNull('financial_year')
                ->where('financial_year', '!=', '')
                ->groupBy('financial_year')
                ->get();

            // Check financial years in total_quotations table
            $quotationFinancialYears = DB::table('total_quotations')
                ->select('financial_year', DB::raw('COUNT(*) as count'))
                ->whereNotNull('financial_year')
                ->where('financial_year', '!=', '')
                ->groupBy('financial_year')
                ->get();

            // Check financial years in total_sell_invoice table
            $invoiceFinancialYears = DB::table('total_sell_invoice')
                ->select('financial_year', DB::raw('COUNT(*) as count'))
                ->whereNotNull('financial_year')
                ->where('financial_year', '!=', '')
                ->groupBy('financial_year')
                ->get();

            // Check sample data from each table
            $sampleProjectData = DB::table('add_project')
                ->select('financial_year', 'project_no')
                ->limit(5)
                ->get();

            $sampleQuotationData = DB::table('total_quotations')
                ->select('financial_year', 'quotation_no', 'authorized')
                ->limit(5)
                ->get();

            $sampleInvoiceData = DB::table('total_sell_invoice')
                ->select('financial_year', 'invoice_no')
                ->limit(5)
                ->get();

            return [
                'current_financial_year' => $this->getCurrentFinancialYear(),
                'project_financial_years' => $projectFinancialYears,
                'quotation_financial_years' => $quotationFinancialYears,
                'invoice_financial_years' => $invoiceFinancialYears,
                'sample_project_data' => $sampleProjectData,
                'sample_quotation_data' => $sampleQuotationData,
                'sample_invoice_data' => $sampleInvoiceData
            ];
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Get purchase invoice details based on expense type and field type
     */
    public function getPurchaseInvoiceDetails($filters = [])
    {
        $query = DB::table('total_invoice as ti')
            ->leftJoin('wings as w', 'ti.wing_id', '=', 'w.id')
            ->leftJoin('new_departments as nd', 'ti.department_id', '=', 'nd.id')
            ->leftJoin('user_post as up', 'ti.post_id', '=', 'up.id')
            ->select([
                'ti.id',
                'ti.invoice_no',
                'ti.company_name_gst',
                'ti.invoice_date',
                'ti.expense_type',
                'ti.sub_expense',
                'ti.total_amount',
                'ti.pay_amount',
                'ti.financial_year',
                'ti.pdf_file_path',
                'w.name as wing_name',
                'nd.name as department_name',
                'up.user as post_name'
            ]);

        // Apply expense type filter
        if (!empty($filters['expense_type']) && $filters['expense_type'] !== 'total') {
            $query->where('ti.expense_type', $filters['expense_type']);
        }

        // Apply financial year filter
        if (!empty($filters['financial_year'])) {
            $query->where('ti.financial_year', $filters['financial_year']);
        }

        // Apply date filters
        if (!empty($filters['date_from'])) {
            $query->whereDate('ti.invoice_date', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('ti.invoice_date', '<=', $filters['date_to']);
        }

        // Apply field type filter (for pending, show only invoices with pending amount > 0)
        if (!empty($filters['field_type'])) {
            if ($filters['field_type'] === 'pending') {
                $query->whereRaw('(ti.total_amount - COALESCE(ti.pay_amount, 0)) > 0');
            } elseif ($filters['field_type'] === 'paid') {
                $query->whereRaw('COALESCE(ti.pay_amount, 0) > 0');
            }
            // For 'invoices' and 'amount', show all invoices
        }

        return $query->orderBy('ti.invoice_date', 'desc')
            ->orderBy('ti.id', 'desc')
            ->get();
    }

    /**
     * Get summary details for dashboard cards
     */
    public function getSummaryDetails($type, $filters = [])
    {
        $titleMap = [
            'quotations' => 'Authorized Quotations',
            'total_created_quotations' => 'Total Created Quotations',
            'authorized_quotations' => 'Authorized Quotations',
            'work_status_started' => 'Work Started Quotations',
            'work_status_in_progress' => 'Work In Progress Quotations',
            'work_status_completed' => 'Work Completed Quotations',
            'quoted_amount' => 'Quoted Amount Details',
            'invoices' => 'Total Invoices',
            'invoice_amount' => 'Invoice Amount Details',
            'invoiced_amount' => 'Invoiced Amount Details',
            'received_amount' => 'Received Amount Details',
            'pending_amount' => 'Pending Amount Details',
        ];

        $records = collect();
        $totalValue = 0;

        switch ($type) {
            case 'quotations':
            case 'authorized_quotations':
            case 'quoted_amount':
                $filters['quotation_type'] = 'authorized';
                $records = $this->getDetailedQuotationsData($filters);
                $totalValue = $records->sum('total_amount');
                break;
            case 'total_created_quotations':
                $records = $this->getDetailedQuotationsData($filters);
                $totalValue = $records->sum('total_amount');
                break;
            case 'work_status_started':
                $filters['work_status'] = 'started';
                $records = $this->getDetailedQuotationsData($filters);
                $totalValue = $records->sum('total_amount');
                break;
            case 'work_status_in_progress':
                $filters['work_status'] = 'in_progress';
                $records = $this->getDetailedQuotationsData($filters);
                $totalValue = $records->sum('total_amount');
                break;
            case 'work_status_completed':
                $filters['work_status'] = 'completed';
                $records = $this->getDetailedQuotationsData($filters);
                $totalValue = $records->sum('total_amount');
                break;
            case 'invoices':
            case 'invoice_amount':
            case 'invoiced_amount':
                $records = $this->attachInvoicePayments($this->getDetailedInvoicesData($filters));
                $totalValue = $records->sum('total_amount');
                break;
            case 'pending_amount':
                $records = $this->attachInvoicePayments($this->getDetailedInvoicesData($filters));
                $records = $records->filter(function ($invoice) {
                    return ($invoice->pending_amount ?? (($invoice->total_amount ?? 0) - ($invoice->paid_amount ?? 0))) > 0;
                })->values();
                $totalValue = $records->sum(function ($invoice) {
                    return $invoice->pending_amount ?? (($invoice->total_amount ?? 0) - ($invoice->paid_amount ?? 0));
                });
                break;
            case 'received_amount':
                $records = $this->getInvoicePaymentsData($filters);
                $totalValue = $records->sum('amount');
                break;
            default:
                $records = collect();
                $totalValue = 0;
        }

        return [
            'type' => $type,
            'title' => $titleMap[$type] ?? 'Summary Details',
            'count' => $records->count(),
            'total_value' => $totalValue,
            'records' => $records->values(),
        ];
    }

    /**
     * Attach paid and pending amounts to invoice records
     */
    private function attachInvoicePayments($invoices)
    {
        $invoices = $invoices instanceof \Illuminate\Support\Collection ? $invoices : collect($invoices);

        if ($invoices->isEmpty()) {
            return $invoices;
        }

        $invoiceIds = $invoices->pluck('id')->filter()->values();

        $payments = DB::table('invoice_payment_details')
            ->select('item_id', DB::raw('SUM(amount) as paid_amount'))
            ->whereIn('item_id', $invoiceIds)
            ->groupBy('item_id')
            ->pluck('paid_amount', 'item_id');

        return $invoices->map(function ($invoice) use ($payments) {
            $paid = $payments[$invoice->id] ?? 0;
            $invoice->paid_amount = $paid;
            $invoice->pending_amount = ($invoice->total_amount ?? 0) - $paid;
            return $invoice;
        });
    }

    /**
     * Get invoice payment details list
     */
    private function getInvoicePaymentsData($filters = [])
    {
        $query = DB::table('invoice_payment_details as ipd')
            ->join('total_sell_invoice as tsi', 'ipd.item_id', '=', 'tsi.id')
            ->leftJoin('add_project as ap', function ($join) {
                $join->on(DB::raw('tsi.project_no COLLATE utf8mb4_unicode_ci'), '=', DB::raw('ap.project_no COLLATE utf8mb4_unicode_ci'));
            })
            ->leftJoin('wings as w', 'ap.wing_id', '=', 'w.id')
            ->leftJoin('new_departments as nd', 'ap.department_id', '=', 'nd.id')
            ->leftJoin('user_post as up', 'ap.post_id', '=', 'up.id')
            ->select([
                'ipd.id',
                'ipd.amount',
                'ipd.created_at as payment_date',
                'ipd.payment_mode',
                'ipd.reference_no as payment_reference',
                'tsi.invoice_no',
                'tsi.company_name as client',
                'w.name as wing_name',
                'nd.name as department_name',
                'up.user as post_name',
            ]);

        if (!empty($filters['financial_year'])) {
            $query->where('tsi.financial_year', $filters['financial_year']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('ipd.created_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('ipd.created_at', '<=', $filters['date_to']);
        }

        // Filter by state - join with company_gst table
        if (!empty($filters['state'])) {
            $query->join('company_gst as cg_state', function ($join) {
                $join->on('ap.client', '=', 'cg_state.company_name');
            })->where('cg_state.state_name', $filters['state']);
        }

        // Filter by city - join with company_gst table (city stored in designation column)
        if (!empty($filters['city'])) {
            if (empty($filters['state'])) {
                $query->join('company_gst as cg_city', function ($join) {
                    $join->on('ap.client', '=', 'cg_city.company_name');
                })->where('cg_city.designation', $filters['city']);
            } else {
                // State filter already joined, so just add city condition
                $query->where('cg_state.designation', $filters['city']);
            }
        }

        return $query->orderBy('ipd.created_at', 'desc')->get();
    }

    private function applyFiltersToModel($query, $filters)
    {
        if (!empty($filters['financial_year'])) {
            // Use the financial_year column directly from add_project table
            $query->where('financial_year', $filters['financial_year']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('selecte_date', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('selecte_date', '<=', $filters['date_to']);
        }

        if (!empty($filters['client'])) {
            $query->where('client', 'like', '%' . $filters['client'] . '%');
        }

        if (!empty($filters['wing_id'])) {
            $query->where('wing_id', $filters['wing_id']);
        }

        if (!empty($filters['department_id'])) {
            $query->where('department_id', $filters['department_id']);
        }

        if (!empty($filters['post_id'])) {
            $query->where('post_id', $filters['post_id']);
        }
    }

    /**
     * Get total salary runs count
     */
    private function getTotalSalaryRuns($filters)
    {
        $query = SalaryRun::query();

        if (!empty($filters['date_from'])) {
            $query->whereDate('run_month', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('run_month', '<=', $filters['date_to']);
        }

        return $query->count();
    }

    /**
     * Get total employees with salary
     */
    private function getTotalEmployeesWithSalary($filters)
    {
        $query = EmployeeSalary::whereNull('effective_to');

        if (!empty($filters['date_from'])) {
            $query->where('effective_from', '<=', $filters['date_to'] ?? Carbon::now());
        }

        if (!empty($filters['date_to'])) {
            $query->where('effective_from', '<=', $filters['date_to']);
        }

        return $query->distinct('employee_id')->count('employee_id');
    }

    /**
     * Get total gross salary amount from salary runs
     */
    private function getTotalGrossSalary($filters)
    {
        $query = DB::table('salary_run_items')
            ->join('salary_runs', 'salary_run_items.salary_run_id', '=', 'salary_runs.id')
            ->where('salary_run_items.is_skipped', false);

        if (!empty($filters['date_from'])) {
            $query->whereDate('salary_runs.run_month', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('salary_runs.run_month', '<=', $filters['date_to']);
        }

        return $query->sum('salary_run_items.gross_amount') ?? 0;
    }

    /**
     * Get total net salary amount from salary runs
     */
    private function getTotalNetSalary($filters)
    {
        $query = DB::table('salary_run_items')
            ->join('salary_runs', 'salary_run_items.salary_run_id', '=', 'salary_runs.id')
            ->where('salary_run_items.is_skipped', false);

        if (!empty($filters['date_from'])) {
            $query->whereDate('salary_runs.run_month', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('salary_runs.run_month', '<=', $filters['date_to']);
        }

        return $query->sum('salary_run_items.net_amount') ?? 0;
    }

    /**
     * Get current month salary runs count
     */
    private function getCurrentMonthSalaryRuns($filters)
    {
        $currentMonth = Carbon::now()->startOfMonth();
        $query = SalaryRun::where('run_month', $currentMonth->format('Y-m-d'));

        return $query->count();
    }

    /**
     * Get post-wise purchase entry and consumption data
     */
    public function getPostWisePurchaseAndConsumption($filters = [])
    {
        // Get purchase entry data grouped by post
        $purchaseEntryQuery = DB::table('total_invoice as ti')
            ->leftJoin('user_post as up', 'ti.post_id', '=', 'up.id')
            ->leftJoin('wings as w', 'ti.wing_id', '=', 'w.id')
            ->leftJoin('new_departments as nd', 'ti.department_id', '=', 'nd.id')
            ->select([
                'ti.post_id',
                'up.user as post_name',
                'w.name as wing_name',
                'nd.name as department_name',
                DB::raw('COUNT(DISTINCT ti.id) as total_invoices'),
                DB::raw('COALESCE(SUM(ti.total_amount), 0) as total_purchase_amount'),
                DB::raw('COALESCE(SUM(ti.pay_amount), 0) as total_paid_amount'),
                DB::raw('COALESCE(SUM(ti.total_amount - COALESCE(ti.pay_amount, 0)), 0) as total_pending_amount')
            ])
            ->whereNotNull('ti.post_id')
            ->groupBy('ti.post_id', 'up.user', 'w.name', 'nd.name');

        // Apply filters
        if (!empty($filters['financial_year'])) {
            $purchaseEntryQuery->where('ti.financial_year', $filters['financial_year']);
        }

        if (!empty($filters['date_from'])) {
            $purchaseEntryQuery->whereDate('ti.invoice_date', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $purchaseEntryQuery->whereDate('ti.invoice_date', '<=', $filters['date_to']);
        }

        $purchaseEntries = $purchaseEntryQuery->get();

        // Get consumption data grouped by post
        $consumptionQuery = DB::table('detail_item_consumption as dic')
            ->leftJoin('details_purchase_invoice as dpi', 'dic.purchase_invoice_id', '=', 'dpi.id')
            ->leftJoin('user_post as up', 'dpi.post_id', '=', 'up.id')
            ->leftJoin('wings as w', 'dpi.wing_id', '=', 'w.id')
            ->leftJoin('new_departments as nd', 'dpi.department_id', '=', 'nd.id')
            ->leftJoin('add_project as ap', 'dic.project_no', '=', 'ap.project_no')
            ->select([
                'dpi.post_id',
                'up.user as post_name',
                'w.name as wing_name',
                'nd.name as department_name',
                DB::raw('COALESCE(SUM(dic.quantity), 0) as total_consumed_quantity'),
                DB::raw('COALESCE(SUM(dic.total), 0) as total_consumed_amount'),
                DB::raw('COUNT(DISTINCT dic.project_no) as total_projects_consumed'),
                DB::raw('GROUP_CONCAT(DISTINCT ap.project_name SEPARATOR ", ") as project_names')
            ])
            ->whereNotNull('dpi.post_id')
            ->groupBy('dpi.post_id', 'up.user', 'w.name', 'nd.name');

        // Apply filters for consumption
        if (!empty($filters['financial_year'])) {
            $consumptionQuery->where('dic.financial_year', $filters['financial_year']);
        }

        if (!empty($filters['date_from'])) {
            $consumptionQuery->whereDate('dic.date', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $consumptionQuery->whereDate('dic.date', '<=', $filters['date_to']);
        }

        $consumptions = $consumptionQuery->get();

        // Merge purchase entry and consumption data by post_id
        $postWiseData = [];

        // Process purchase entries
        foreach ($purchaseEntries as $entry) {
            $postId = $entry->post_id;
            $postWiseData[$postId] = [
                'post_id' => $postId,
                'post_name' => $entry->post_name ?? 'N/A',
                'wing_name' => $entry->wing_name ?? 'N/A',
                'department_name' => $entry->department_name ?? 'N/A',
                'total_invoices' => $entry->total_invoices ?? 0,
                'total_purchase_amount' => $entry->total_purchase_amount ?? 0,
                'total_paid_amount' => $entry->total_paid_amount ?? 0,
                'total_pending_amount' => $entry->total_pending_amount ?? 0,
                'total_consumed_quantity' => 0,
                'total_consumed_amount' => 0,
                'total_projects_consumed' => 0,
                'project_names' => ''
            ];
        }

        // Process consumptions
        foreach ($consumptions as $consumption) {
            $postId = $consumption->post_id;
            if (isset($postWiseData[$postId])) {
                $postWiseData[$postId]['total_consumed_quantity'] = $consumption->total_consumed_quantity ?? 0;
                $postWiseData[$postId]['total_consumed_amount'] = $consumption->total_consumed_amount ?? 0;
                $postWiseData[$postId]['total_projects_consumed'] = $consumption->total_projects_consumed ?? 0;
                $postWiseData[$postId]['project_names'] = $consumption->project_names ?? '';
            } else {
                // Post has consumption but no purchase entry
                $postWiseData[$postId] = [
                    'post_id' => $postId,
                    'post_name' => $consumption->post_name ?? 'N/A',
                    'wing_name' => $consumption->wing_name ?? 'N/A',
                    'department_name' => $consumption->department_name ?? 'N/A',
                    'total_invoices' => 0,
                    'total_purchase_amount' => 0,
                    'total_paid_amount' => 0,
                    'total_pending_amount' => 0,
                    'total_consumed_quantity' => $consumption->total_consumed_quantity ?? 0,
                    'total_consumed_amount' => $consumption->total_consumed_amount ?? 0,
                    'total_projects_consumed' => $consumption->total_projects_consumed ?? 0,
                    'project_names' => $consumption->project_names ?? ''
                ];
            }
        }

        // Convert to collection and sort by total purchase amount descending
        return collect($postWiseData)->values()->sortByDesc('total_purchase_amount')->values();
    }

    /**
     * Get post-wise purchase invoice details with consumption data
     */
    public function getPostWisePurchaseInvoiceDetails($filters = [])
    {
        // Get purchase invoice items with consumption details
        // Check post_id in both details_purchase_invoice and total_invoice tables
        $query = DB::table('details_purchase_invoice as dpi')
            ->leftJoin('total_invoice as ti', 'dpi.total_invoice_id', '=', 'ti.id')
            ->leftJoin('user_post as up_dpi', 'dpi.post_id', '=', 'up_dpi.id')
            ->leftJoin('user_post as up_ti', 'ti.post_id', '=', 'up_ti.id')
            ->leftJoin('wings as w_dpi', 'dpi.wing_id', '=', 'w_dpi.id')
            ->leftJoin('wings as w_ti', 'ti.wing_id', '=', 'w_ti.id')
            ->leftJoin('new_departments as nd_dpi', 'dpi.department_id', '=', 'nd_dpi.id')
            ->leftJoin('new_departments as nd_ti', 'ti.department_id', '=', 'nd_ti.id')
            ->leftJoin('detail_item_consumption as dic', 'dpi.id', '=', 'dic.purchase_invoice_id')
            ->leftJoin('add_project as ap', function ($join) {
                $join->on(DB::raw('dic.project_no COLLATE utf8mb4_unicode_ci'), '=', DB::raw('ap.project_no COLLATE utf8mb4_unicode_ci'));
            })
            ->select([
                'dpi.id as purchase_detail_id',
                DB::raw('COALESCE(dpi.post_id, ti.post_id) as post_id'),
                DB::raw('COALESCE(up_dpi.user, up_ti.user) as post_name'),
                DB::raw('COALESCE(w_dpi.name, w_ti.name) as wing_name'),
                DB::raw('COALESCE(nd_dpi.name, nd_ti.name) as department_name'),
                'ti.id as invoice_id',
                'ti.invoice_no',
                'ti.invoice_date',
                'ti.company_name_gst',
                'ti.total_amount as invoice_total_amount',
                'ti.pay_amount as invoice_paid_amount',
                'dpi.description as item_description',
                'dpi.quantity as purchase_quantity',
                'dpi.sell_quantity as consumed_quantity',
                'dpi.total_amount as item_total_amount',
                'dic.id as consumption_id',
                'dic.quantity as consumption_qty',
                'dic.total as consumption_amount',
                'dic.project_no',
                'ap.project_name',
                'dic.date as consumption_date'
            ])
            ->whereNotNull('dpi.id'); // Ensure we have purchase detail records

        // Apply post filter first (most important)
        if (!empty($filters['post_id'])) {
            // When post filter is selected, check both tables
            // Convert to integer to ensure proper comparison
            $postId = (int) $filters['post_id'];
            $query->where(function ($q) use ($postId) {
                $q->whereRaw('CAST(dpi.post_id AS UNSIGNED) = ?', [$postId])
                    ->orWhereRaw('CAST(ti.post_id AS UNSIGNED) = ?', [$postId]);
            });
        } else {
            // If no post filter, show all records that have post_id in either table
            $query->where(function ($q) {
                $q->whereNotNull('dpi.post_id')
                    ->orWhereNotNull('ti.post_id');
            });
        }

        // Apply other filters
        if (!empty($filters['financial_year'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('ti.financial_year', $filters['financial_year'])
                    ->orWhere('dpi.financial_year', $filters['financial_year'])
                    ->orWhereNull('ti.financial_year')
                    ->orWhereNull('dpi.financial_year');
            });
        }

        if (!empty($filters['date_from'])) {
            $query->where(function ($q) use ($filters) {
                $q->whereDate('ti.invoice_date', '>=', $filters['date_from'])
                    ->orWhereDate('dpi.invoice_date', '>=', $filters['date_from'])
                    ->orWhereNull('ti.invoice_date')
                    ->orWhereNull('dpi.invoice_date');
            });
        }

        if (!empty($filters['date_to'])) {
            $query->where(function ($q) use ($filters) {
                $q->whereDate('ti.invoice_date', '<=', $filters['date_to'])
                    ->orWhereDate('dpi.invoice_date', '<=', $filters['date_to'])
                    ->orWhereNull('ti.invoice_date')
                    ->orWhereNull('dpi.invoice_date');
            });
        }

        if (!empty($filters['wing_id'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('dpi.wing_id', $filters['wing_id'])
                    ->orWhere('ti.wing_id', $filters['wing_id']);
            });
        }

        if (!empty($filters['department_id'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('dpi.department_id', $filters['department_id'])
                    ->orWhere('ti.department_id', $filters['department_id']);
            });
        }

        $results = $query->orderByRaw('CASE WHEN ti.invoice_date IS NULL THEN 1 ELSE 0 END')
            ->orderBy('ti.invoice_date', 'desc')
            ->orderByRaw('CASE WHEN ti.invoice_no IS NULL THEN 1 ELSE 0 END')
            ->orderBy('ti.invoice_no', 'desc')
            ->orderBy('dpi.id', 'asc')
            ->get();

        // Group by purchase detail and aggregate consumption
        $groupedData = [];
        foreach ($results as $row) {
            // Skip if purchase_detail_id is null
            if (!$row->purchase_detail_id) {
                continue;
            }

            $key = $row->purchase_detail_id;

            if (!isset($groupedData[$key])) {
                $groupedData[$key] = [
                    'purchase_detail_id' => $row->purchase_detail_id,
                    'post_id' => $row->post_id,
                    'post_name' => $row->post_name ?? 'N/A',
                    'wing_name' => $row->wing_name ?? 'N/A',
                    'department_name' => $row->department_name ?? 'N/A',
                    'invoice_id' => $row->invoice_id,
                    'invoice_no' => $row->invoice_no ?? 'N/A',
                    'invoice_date' => $row->invoice_date,
                    'company_name_gst' => $row->company_name_gst ?? 'N/A',
                    'invoice_total_amount' => $row->invoice_total_amount ?? 0,
                    'invoice_paid_amount' => $row->invoice_paid_amount ?? 0,
                    'item_description' => $row->item_description ?? 'N/A',
                    'purchase_quantity' => $row->purchase_quantity ?? 0,
                    'item_total_amount' => $row->item_total_amount ?? 0,
                    'consumed_quantity' => 0,
                    'consumed_amount' => 0,
                    'consumptions' => []
                ];
            }

            // Add consumption data if exists
            if ($row->consumption_id) {
                $groupedData[$key]['consumed_quantity'] += $row->consumption_qty ?? 0;
                $groupedData[$key]['consumed_amount'] += $row->consumption_amount ?? 0;

                // Add project consumption details
                if ($row->project_no) {
                    $projectKey = $row->project_no;
                    if (!isset($groupedData[$key]['consumptions'][$projectKey])) {
                        $groupedData[$key]['consumptions'][$projectKey] = [
                            'project_no' => $row->project_no,
                            'project_name' => $row->project_name ?? $row->project_no,
                            'quantity' => 0,
                            'amount' => 0
                        ];
                    }
                    $groupedData[$key]['consumptions'][$projectKey]['quantity'] += $row->consumption_qty ?? 0;
                    $groupedData[$key]['consumptions'][$projectKey]['amount'] += $row->consumption_amount ?? 0;
                }
            }
        }

        // Convert to collection and format
        $formattedData = [];
        foreach ($groupedData as $data) {
            $data['consumptions'] = array_values($data['consumptions']);
            $formattedData[] = $data;
        }

        return collect($formattedData);
    }

    /**
     * Get purchase reports with item count and payment details
     */
    public function getPurchaseReports($filters = [])
    {
        $query = DB::table('total_invoice as ti')
            ->leftJoin('user_post as up', 'ti.post_id', '=', 'up.id')
            ->leftJoin('wings as w', 'ti.wing_id', '=', 'w.id')
            ->leftJoin('new_departments as nd', 'ti.department_id', '=', 'nd.id')
            ->select([
                'ti.id',
                'ti.invoice_no',
                'ti.invoice_date',
                'ti.company_name_gst as client',
                'ti.total_amount',
                'ti.pay_amount',
                'up.user as post_name',
                'w.name as wing_name',
                'nd.name as department_name',
                DB::raw('(SELECT u.name FROM assignments a 
                    LEFT JOIN users u ON a.employee_id = u.id 
                    WHERE a.post_id = ti.post_id AND a.unassigned_at IS NULL 
                    ORDER BY a.created_at DESC LIMIT 1) as post_holder_name'),
                DB::raw('(SELECT l.name FROM assignments a 
                    LEFT JOIN locations l ON a.location_id = l.id 
                    WHERE a.post_id = ti.post_id AND a.unassigned_at IS NULL 
                    ORDER BY a.created_at DESC LIMIT 1) as location_name'),
                DB::raw('(SELECT COUNT(*) FROM details_purchase_invoice dpi WHERE dpi.total_invoice_id = ti.id) as items_count'),
                DB::raw('(SELECT GROUP_CONCAT(DISTINCT payment_mode SEPARATOR ", ") FROM transactions t WHERE t.item_id = ti.id) as payment_modes')
            ]);

        // Fix: Use standard where comparison instead of whereDate for reliability
        if (!empty($filters['financial_year'])) {
            $query->where('ti.financial_year', $filters['financial_year']);
        }

        if (!empty($filters['date_from'])) {
            $query->where('ti.invoice_date', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->where('ti.invoice_date', '<=', $filters['date_to']);
        }

        if (!empty($filters['post_id'])) {
            $query->where('ti.post_id', $filters['post_id']);
        }

        if (!empty($filters['location_id'])) {
            $query->whereExists(function ($q) use ($filters) {
                $q->select(DB::raw(1))
                    ->from('assignments as a')
                    ->whereColumn('a.post_id', 'ti.post_id')
                    ->whereNull('a.unassigned_at')
                    ->where('a.location_id', $filters['location_id']);
            });
        }

        return $query->orderBy('ti.invoice_date', 'desc')->get();
    }

    /**
     * Get filter options for purchase report
     */
    public function getPurchaseFilterOptions()
    {
        return [
            'locations' => DB::table('locations')
                ->select('id', 'name')
                ->orderBy('name')
                ->get(),

            'posts' => DB::table('user_post as up')
                ->select(
                    'up.id',
                    'up.user',
                    DB::raw('COALESCE((SELECT u.name FROM assignments a 
                        LEFT JOIN users u ON a.employee_id = u.id 
                        WHERE a.post_id = up.id AND a.unassigned_at IS NULL 
                        ORDER BY a.created_at DESC LIMIT 1), "Post Vacant") as holder_name')
                )
                ->orderBy('up.user')
                ->get(),
        ];
    }

    /**
     * Get detailed line items and consumption for a specific purchase invoice
     */
    public function getPurchaseInvoiceDetailsForModal($invoiceId)
    {
        $results = DB::table('details_purchase_invoice as dpi')
            ->leftJoin('detail_item_consumption as dic', 'dpi.id', '=', 'dic.purchase_invoice_id')
            ->leftJoin('add_project as ap', function ($join) {
                $join->on(DB::raw('dic.project_no COLLATE utf8mb4_unicode_ci'), '=', DB::raw('ap.project_no COLLATE utf8mb4_unicode_ci'));
            })
            ->select([
                'dpi.id as purchase_detail_id',
                'dpi.description as item_description',
                'dpi.quantity as purchase_quantity',
                'dpi.sell_quantity as total_consumed_quantity',
                'dpi.stock_balance',
                'dpi.cost_price',
                'dpi.total_amount as item_total_amount',
                'dic.id as consumption_id',
                'dic.quantity as consumption_qty',
                'dic.total as consumption_amount',
                'dic.project_no',
                'ap.project_name',
                'ap.client as project_client',
                'dic.date as consumption_date'
            ])
            ->where('dpi.total_invoice_id', $invoiceId)
            ->get();

        $groupedData = [];
        foreach ($results as $row) {
            $key = $row->purchase_detail_id;

            if (!isset($groupedData[$key])) {
                $groupedData[$key] = [
                    'item_description' => $row->item_description ?? 'N/A',
                    'purchase_quantity' => $row->purchase_quantity ?? 0,
                    'total_consumed_quantity' => $row->total_consumed_quantity ?? 0,
                    'stock_balance' => $row->stock_balance ?? 0,
                    'cost_price' => $row->cost_price ?? 0,
                    'item_total_amount' => $row->item_total_amount ?? 0,
                    'consumptions' => []
                ];
            }

            if ($row->consumption_id) {
                $groupedData[$key]['consumptions'][] = [
                    'project_no' => $row->project_no,
                    'project_name' => $row->project_name ?? $row->project_no,
                    'project_client' => $row->project_client ?? 'N/A',
                    'quantity' => $row->consumption_qty ?? 0,
                    'amount' => $row->consumption_amount ?? 0,
                    'date' => $row->consumption_date
                ];
            }
        }

        return array_values($groupedData);
    }

    /**
     * Get Profit & Loss data
     */
    public function getProfitAndLossData($filters = [])
    {
        // Get total revenue from invoices (sales)
        $revenueQuery = DB::table('total_sell_invoice as tsi')
            ->select([
                DB::raw('COUNT(*) as total_invoices'),
                DB::raw('COALESCE(SUM(tsi.amount), 0) as total_amount_before_gst'),
                DB::raw('COALESCE(SUM(tsi.gst_amount), 0) as total_gst'),
                DB::raw('COALESCE(SUM(tsi.total_amount), 0) as total_revenue'),
                DB::raw('COALESCE(SUM(tsi.pay_amount), 0) as total_received')
            ]);

        // Apply filters to revenue query
        if (!empty($filters['financial_year'])) {
            $revenueQuery->where('tsi.financial_year', $filters['financial_year']);
        }
        if (!empty($filters['date_from'])) {
            $revenueQuery->whereDate('tsi.invoice_date', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $revenueQuery->whereDate('tsi.invoice_date', '<=', $filters['date_to']);
        }

        $revenueData = $revenueQuery->first();

        // Get total expenses from purchases
        $expenseQuery = DB::table('details_purchase_invoice as dpi')
            ->select([
                DB::raw('COUNT(DISTINCT dpi.invoice_number) as total_purchase_invoices'),
                DB::raw('COALESCE(SUM(dpi.amount), 0) as total_amount_before_gst'),
                DB::raw('COALESCE(SUM(dpi.igst + dpi.cgst + dpi.sgst), 0) as total_gst'),
                DB::raw('COALESCE(SUM(dpi.total_amount), 0) as total_expenses')
            ]);

        // Apply filters to expense query
        if (!empty($filters['financial_year'])) {
            $expenseQuery->where('dpi.financial_year', $filters['financial_year']);
        }
        if (!empty($filters['date_from'])) {
            $expenseQuery->whereDate('dpi.invoice_date', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $expenseQuery->whereDate('dpi.invoice_date', '<=', $filters['date_to']);
        }
        if (!empty($filters['wing_id'])) {
            $expenseQuery->where('dpi.wing_id', $filters['wing_id']);
        }
        if (!empty($filters['department_id'])) {
            $expenseQuery->where('dpi.department_id', $filters['department_id']);
        }
        if (!empty($filters['post_id'])) {
            $expenseQuery->where('dpi.post_id', $filters['post_id']);
        }

        $expenseData = $expenseQuery->first();

        // Calculate profit/loss
        $totalRevenue = $revenueData->total_revenue ?? 0;
        $totalExpenses = $expenseData->total_expenses ?? 0;
        $profitLoss = $totalRevenue - $totalExpenses;
        $profitMargin = $totalRevenue > 0 ? ($profitLoss / $totalRevenue) * 100 : 0;

        // Get detailed invoice list
        $invoicesQuery = DB::table('total_sell_invoice as tsi')
            ->select([
                'tsi.id',
                'tsi.invoice_no',
                'tsi.invoice_date',
                'tsi.company_name',
                'tsi.amount',
                'tsi.gst_amount',
                'tsi.total_amount',
                'tsi.pay_amount',
                'tsi.financial_year',
                'tsi.project_no'
            ])
            ->orderBy('tsi.invoice_date', 'desc');

        // Apply same filters
        if (!empty($filters['financial_year'])) {
            $invoicesQuery->where('tsi.financial_year', $filters['financial_year']);
        }
        if (!empty($filters['date_from'])) {
            $invoicesQuery->whereDate('tsi.invoice_date', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $invoicesQuery->whereDate('tsi.invoice_date', '<=', $filters['date_to']);
        }

        $invoices = $invoicesQuery->get();

        // Get detailed purchase list
        $purchasesQuery = DB::table('details_purchase_invoice as dpi')
            ->select([
                'dpi.id',
                'dpi.invoice_number',
                'dpi.invoice_date',
                'dpi.name as supplier_name',
                'dpi.expense_type',
                'dpi.amount',
                DB::raw('(dpi.igst + dpi.cgst + dpi.sgst) as gst_amount'),
                'dpi.total_amount',
                'dpi.financial_year',
                'dpi.description'
            ])
            ->orderBy('dpi.invoice_date', 'desc');

        // Apply same filters
        if (!empty($filters['financial_year'])) {
            $purchasesQuery->where('dpi.financial_year', $filters['financial_year']);
        }
        if (!empty($filters['date_from'])) {
            $purchasesQuery->whereDate('dpi.invoice_date', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $purchasesQuery->whereDate('dpi.invoice_date', '<=', $filters['date_to']);
        }
        if (!empty($filters['wing_id'])) {
            $purchasesQuery->where('dpi.wing_id', $filters['wing_id']);
        }
        if (!empty($filters['department_id'])) {
            $purchasesQuery->where('dpi.department_id', $filters['department_id']);
        }
        if (!empty($filters['post_id'])) {
            $purchasesQuery->where('dpi.post_id', $filters['post_id']);
        }

        $purchases = $purchasesQuery->get();

        return [
            'summary' => [
                'total_revenue' => $totalRevenue,
                'total_expenses' => $totalExpenses,
                'profit_loss' => $profitLoss,
                'profit_margin' => round($profitMargin, 2),
                'total_invoices' => $revenueData->total_invoices ?? 0,
                'total_purchase_invoices' => $expenseData->total_purchase_invoices ?? 0,
                'revenue_before_gst' => $revenueData->total_amount_before_gst ?? 0,
                'revenue_gst' => $revenueData->total_gst ?? 0,
                'expense_before_gst' => $expenseData->total_amount_before_gst ?? 0,
                'expense_gst' => $expenseData->total_gst ?? 0,
                'total_received' => $revenueData->total_received ?? 0,
            ],
            'invoices' => $invoices,
            'purchases' => $purchases,
        ];
    }

    /**
     * Get work assignments for admin dashboard
     */
    public function getAdminWorkAssignments($filters = [])
    {
        $query = WorkItemEmployeeAssignment::with(['employee', 'workItem.quotationItem.totalQuotation.project'])
            ->orderBy('created_at', 'desc');

        if (!empty($filters['employee_id'])) {
            $query->where('employee_id', $filters['employee_id']);
        }

        if (!empty($filters['location_id'])) {
            $query->whereHas('employee.employee', function($q) use ($filters) {
                $q->where('location_id', $filters['location_id']);
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->take(50)->get();
    }

    /**
     * Get daily reports for admin dashboard
     */
    public function getAdminDailyReports($filters = [])
    {
        $query = EmployeeDailyReport::with(['employee.employee.location'])
            ->orderBy('report_date', 'desc')
            ->orderBy('created_at', 'desc');

        if (!empty($filters['dr_employee_id'])) {
            $query->where('employee_id', $filters['dr_employee_id']);
        }

        if (!empty($filters['location_id'])) {
            $query->whereHas('employee.employee', function($q) use ($filters) {
                $q->where('location_id', $filters['location_id']);
            });
        }

        if (!empty($filters['report_date'])) {
            $query->whereDate('report_date', $filters['report_date']);
        }

        return $query->take(50)->get();
    }
}
