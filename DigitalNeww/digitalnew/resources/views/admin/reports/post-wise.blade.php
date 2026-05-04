@extends('layouts.app')

@section('title', 'Post-wise Reports')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">
                    <i class="fas fa-user-tie me-2"></i>Post-wise Reports
                </h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin Dashboard</a></li>
                        <li class="breadcrumb-item active">Post-wise Reports</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Filters</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.reports.post-wise') }}" id="filterForm">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label for="financial_year" class="form-label">Financial Year</label>
                                <select class="form-select" id="financial_year" name="financial_year">
                                    <option value="" {{ (empty($filters['financial_year']) || $filters['financial_year'] === null) ? 'selected' : '' }}>All Years</option>
                                    @if(!empty($availableFinancialYears))
                                        @foreach($availableFinancialYears as $fy)
                                            <option value="{{ $fy }}" {{ $filters['financial_year'] == $fy ? 'selected' : '' }}>
                                                {{ $fy }}
                                            </option>
                                        @endforeach
                                    @else
                                        {{-- Fallback to current year if no data in database --}}
                                        @php
                                            $currentYear = date('Y');
                                            $currentFinancialYear = $currentYear . '-' . ($currentYear + 1);
                                        @endphp
                                        <option value="{{ $currentFinancialYear }}" {{ $filters['financial_year'] == $currentFinancialYear ? 'selected' : '' }}>
                                            {{ $currentFinancialYear }}
                                        </option>
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="date_from" class="form-label">From Date</label>
                                <input type="date" class="form-control" id="date_from" name="date_from" 
                                       value="{{ $filters['date_from'] }}">
                            </div>
                            <div class="col-md-2">
                                <label for="date_to" class="form-label">To Date</label>
                                <input type="date" class="form-control" id="date_to" name="date_to" 
                                       value="{{ $filters['date_to'] }}">
                            </div>
                            <div class="col-md-2">
                                <label for="wing_id" class="form-label">Wing</label>
                                <select class="form-select" id="wing_id" name="wing_id">
                                    <option value="">All Wings</option>
                                    @foreach(\App\Models\Wing::all() as $wing)
                                        <option value="{{ $wing->id }}" {{ $filters['wing_id'] == $wing->id ? 'selected' : '' }}>
                                            {{ $wing->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="department_id" class="form-label">Department</label>
                                <select class="form-select" id="department_id" name="department_id">
                                    <option value="">All Departments</option>
                                    @foreach(\App\Models\NewDepartment::all() as $dept)
                                        <option value="{{ $dept->id }}" {{ $filters['department_id'] == $dept->id ? 'selected' : '' }}>
                                            {{ $dept->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="post_id" class="form-label">Post</label>
                                <select class="form-select" id="post_id" name="post_id">
                                    <option value="">All Posts</option>
                                    @foreach($posts as $post)
                                        <option value="{{ $post->id }}" {{ $filters['post_id'] == $post->id ? 'selected' : '' }}>
                                            @if($post->employee_name)
                                                {{ $post->post_name }} - {{ $post->employee_name }}
                                            @else
                                                {{ $post->post_name }} - Vacant
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-1">
                                <label class="form-label">&nbsp;</label>
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-filter me-1"></i>Apply
                                    </button>
                                    <a href="{{ route('admin.reports.post-wise') }}" class="btn btn-secondary">
                                        <i class="fas fa-times me-1"></i>Clear
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Export Options -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Export Options</h5>
                        <div class="btn-group">
                            <a href="{{ route('admin.export.pdf', 'post-wise') }}?{{ http_build_query($filters) }}" 
                               class="btn btn-outline-danger">
                                <i class="fas fa-file-pdf me-1"></i>Export PDF
                            </a>
                            <a href="{{ route('admin.export.excel', 'post-wise') }}?{{ http_build_query($filters) }}" 
                               class="btn btn-outline-success">
                                <i class="fas fa-file-excel me-1"></i>Export Excel
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- View Type Selector -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-center">
                        <div class="btn-group" role="group" aria-label="View Type Selector">
                            <input type="radio" class="btn-check" name="viewType" id="viewSales" value="sales" autocomplete="off" checked>
                            <label class="btn btn-outline-primary" for="viewSales">
                                <i class="fas fa-chart-line me-2"></i>Sales (Quotation & Invoice)
                            </label>

                            <input type="radio" class="btn-check" name="viewType" id="viewPurchaseConsumption" value="purchase-consumption" autocomplete="off">
                            <label class="btn btn-outline-info" for="viewPurchaseConsumption">
                                <i class="fas fa-shopping-cart me-2"></i>Purchase Invoice & Consumption
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Post Reports Table - Sales View -->
    <div class="row sales-view">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Post-wise Summary</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover" id="postReportsTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Post Name</th>
                                    <th>Wing</th>
                                    <th>Department</th>
                                    <th>Projects</th>
                                    <!-- Sales columns -->
                                    <th class="sales-col">Quotations</th>
                                    <th class="sales-col">Invoices</th>
                                    <th class="sales-col">Quoted Amount</th>
                                    <th class="sales-col">Invoiced Amount</th>
                                    <th class="sales-col">Received</th>
                                    <th class="sales-col">Pending</th>
                                    <!-- Purchase Invoice columns -->
                                    <th class="purchase-col" style="display: none;">Purchase Invoices</th>
                                    <th class="purchase-col" style="display: none;">Purchase Amount</th>
                                    <th class="purchase-col" style="display: none;">Paid</th>
                                    <th class="purchase-col" style="display: none;">Pending</th>
                                    <!-- Consumption columns -->
                                    <th class="consumption-col" style="display: none;">Consumed Qty</th>
                                    <th class="consumption-col" style="display: none;">Consumed Amount</th>
                                    <th class="consumption-col" style="display: none;">Projects Consumed</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($postReports as $index => $post)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <strong>{{ $post->post_name ?? 'Unassigned' }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $post->wing_name ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $post->department_name ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">{{ $post->total_projects }}</span>
                                    </td>
                                    <!-- Sales columns -->
                                    <td class="sales-col">
                                        <span class="badge bg-info">{{ $post->total_quotations }}</span>
                                    </td>
                                    <td class="sales-col">
                                        <span class="badge bg-success">{{ $post->total_invoices }}</span>
                                    </td>
                                    <td class="sales-col">
                                        <strong>₹{{ number_format($post->total_quoted_amount ?? 0) }}</strong>
                                    </td>
                                    <td class="sales-col">
                                        <strong>₹{{ number_format($post->total_invoiced_amount ?? 0) }}</strong>
                                    </td>
                                    <td class="sales-col">
                                        <strong class="text-success">₹{{ number_format($post->total_received_amount ?? 0) }}</strong>
                                    </td>
                                    <td class="sales-col">
                                        <strong class="text-danger">₹{{ number_format($post->pending_amount ?? 0) }}</strong>
                                    </td>
                                    <!-- Purchase Invoice columns -->
                                    <td class="purchase-col" style="display: none;">
                                        <span class="badge bg-info">{{ $post->total_purchase_invoices ?? 0 }}</span>
                                    </td>
                                    <td class="purchase-col" style="display: none;">
                                        <strong class="text-primary">₹{{ number_format($post->total_purchase_amount ?? 0) }}</strong>
                                    </td>
                                    <td class="purchase-col" style="display: none;">
                                        <strong class="text-success">₹{{ number_format($post->total_purchase_paid_amount ?? 0) }}</strong>
                                    </td>
                                    <td class="purchase-col" style="display: none;">
                                        <strong class="text-danger">₹{{ number_format($post->total_purchase_pending_amount ?? 0) }}</strong>
                                    </td>
                                    <!-- Consumption columns -->
                                    <td class="consumption-col" style="display: none;">
                                        <strong class="text-info">{{ number_format($post->total_consumed_quantity ?? 0) }}</strong>
                                    </td>
                                    <td class="consumption-col" style="display: none;">
                                        <strong class="text-warning">₹{{ number_format($post->total_consumed_amount ?? 0) }}</strong>
                                    </td>
                                    <td class="consumption-col" style="display: none;">
                                        <span class="badge bg-warning">{{ $post->total_projects_consumed ?? 0 }}</span>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-outline-primary" 
                                                    onclick="viewPostDetails('{{ $post->post_id }}', '{{ $post->post_name }}')">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button type="button" class="btn btn-outline-info" 
                                                    onclick="viewPostProjects('{{ $post->post_id }}')">
                                                <i class="fas fa-project-diagram"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="17" class="text-center">
                                        <div class="py-4">
                                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No post data found</h5>
                                            <p class="text-muted">Try adjusting your filters or create some projects first.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                            @if($postReports->count() > 0)
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="4" class="text-end">Total:</th>
                                    <th>{{ $postReports->sum('total_projects') }}</th>
                                    <!-- Sales totals -->
                                    <th class="sales-col">{{ $postReports->sum('total_quotations') }}</th>
                                    <th class="sales-col">{{ $postReports->sum('total_invoices') }}</th>
                                    <th class="sales-col">₹{{ number_format($postReports->sum('total_quoted_amount')) }}</th>
                                    <th class="sales-col">₹{{ number_format($postReports->sum('total_invoiced_amount')) }}</th>
                                    <th class="sales-col">₹{{ number_format($postReports->sum('total_received_amount')) }}</th>
                                    <th class="sales-col">₹{{ number_format($postReports->sum('pending_amount')) }}</th>
                                    <!-- Purchase Invoice totals -->
                                    <th class="purchase-col" style="display: none;">{{ $postReports->sum('total_purchase_invoices') }}</th>
                                    <th class="purchase-col" style="display: none;">₹{{ number_format($postReports->sum('total_purchase_amount')) }}</th>
                                    <th class="purchase-col" style="display: none;">₹{{ number_format($postReports->sum('total_purchase_paid_amount')) }}</th>
                                    <th class="purchase-col" style="display: none;">₹{{ number_format($postReports->sum('total_purchase_pending_amount')) }}</th>
                                    <!-- Consumption totals -->
                                    <th class="consumption-col" style="display: none;">{{ number_format($postReports->sum('total_consumed_quantity')) }}</th>
                                    <th class="consumption-col" style="display: none;">₹{{ number_format($postReports->sum('total_consumed_amount')) }}</th>
                                    <th class="consumption-col" style="display: none;">{{ $postReports->sum('total_projects_consumed') }}</th>
                                    <th></th>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Purchase Invoice & Consumption Detailed Table -->
    <div class="row purchase-consumption-view" style="display: none;">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Purchase Invoice & Consumption Details</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover" id="purchaseConsumptionTable" style="width:100%">
                            <thead class="table-dark">
                                <tr>
                                    <th style="width: 3%;">#</th>
                                    <th style="width: 8%;">Post Name</th>
                                    <th style="width: 6%;">Wing</th>
                                    <th style="width: 8%;">Department</th>
                                    <th style="width: 8%;">Invoice No</th>
                                    <th style="width: 7%;">Invoice Date</th>
                                    <th style="width: 10%;">Company Name</th>
                                    <th style="width: 10%;">Item Description</th>
                                    <th style="width: 6%;">Purchase Qty</th>
                                    <th style="width: 6%;">Consumed Qty</th>
                                    <th style="width: 6%;">Balanced Qty</th>
                                    <th style="width: 7%;">Consumed Amount</th>
                                    <th style="width: 10%;">Project Name</th>
                                    <th style="width: 7%;">Invoice Amount</th>
                                    <th style="width: 7%;">Paid Amount</th>
                                    <th style="width: 7%;">Pending Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($purchaseInvoiceDetails as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><strong>{{ $item['post_name'] ?? 'N/A' }}</strong></td>
                                    <td><span class="badge bg-info">{{ $item['wing_name'] ?? 'N/A' }}</span></td>
                                    <td><span class="badge bg-secondary">{{ $item['department_name'] ?? 'N/A' }}</span></td>
                                    <td><strong>{{ $item['invoice_no'] ?? 'N/A' }}</strong></td>
                                    <td>{{ $item['invoice_date'] ? \Carbon\Carbon::parse($item['invoice_date'])->format('d/m/Y') : 'N/A' }}</td>
                                    <td>{{ $item['company_name_gst'] ?? 'N/A' }}</td>
                                    <td>{{ $item['item_description'] ?? 'N/A' }}</td>
                                    <td><strong>{{ number_format($item['purchase_quantity'] ?? 0) }}</strong></td>
                                    <td><strong class="text-info">{{ number_format($item['consumed_quantity'] ?? 0) }}</strong></td>
                                    <td><strong class="text-primary">{{ number_format(($item['purchase_quantity'] ?? 0) - ($item['consumed_quantity'] ?? 0)) }}</strong></td>
                                    <td><strong class="text-warning">₹{{ number_format($item['consumed_amount'] ?? 0) }}</strong></td>
                                    <td>
                                        @if(!empty($item['consumptions']))
                                            @foreach($item['consumptions'] as $consumption)
                                                <span class="badge bg-warning mb-1 d-block">
                                                    {{ $consumption['project_name'] ?? $consumption['project_no'] ?? 'N/A' }}
                                                    (Qty: {{ number_format($consumption['quantity'] ?? 0) }}, Amt: ₹{{ number_format($consumption['amount'] ?? 0) }})
                                                </span>
                                            @endforeach
                                        @else
                                            <span class="text-muted">Not Consumed</span>
                                        @endif
                                    </td>
                                    <td><strong>₹{{ number_format($item['invoice_total_amount'] ?? 0) }}</strong></td>
                                    <td><strong class="text-success">₹{{ number_format($item['invoice_paid_amount'] ?? 0) }}</strong></td>
                                    <td><strong class="text-danger">₹{{ number_format(($item['invoice_total_amount'] ?? 0) - ($item['invoice_paid_amount'] ?? 0)) }}</strong></td>
                                </tr>
                                @empty
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td class="text-center">
                                        <div class="py-4">
                                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No purchase invoice data found</h5>
                                            <p class="text-muted">Try adjusting your filters.</p>
                                        </div>
                                    </td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                                @endforelse
                            </tbody>
                            @if($purchaseInvoiceDetails->count() > 0)
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="8" class="text-end">Total:</th>
                                    <th>{{ number_format($purchaseInvoiceDetails->sum('purchase_quantity')) }}</th>
                                    <th>{{ number_format($purchaseInvoiceDetails->sum('consumed_quantity')) }}</th>
                                    <th>{{ number_format($purchaseInvoiceDetails->sum('purchase_quantity') - $purchaseInvoiceDetails->sum('consumed_quantity')) }}</th>
                                    <th>₹{{ number_format($purchaseInvoiceDetails->sum('consumed_amount')) }}</th>
                                    <th>
                                        @php
                                            $uniqueProjects = $purchaseInvoiceDetails->flatMap(function($item) {
                                                return collect($item['consumptions'] ?? [])->pluck('project_no')->filter();
                                            })->unique()->count();
                                        @endphp
                                        {{ $uniqueProjects }}
                                    </th>
                                    <th>
                                        @php
                                            $uniqueInvoices = $purchaseInvoiceDetails->pluck('invoice_id')->filter()->unique()->count();
                                            $totalInvoiceAmount = $purchaseInvoiceDetails->groupBy('invoice_id')->map(function($items) {
                                                return $items->first()['invoice_total_amount'] ?? 0;
                                            })->sum();
                                        @endphp
                                        ₹{{ number_format($totalInvoiceAmount) }}
                                    </th>
                                    <th>
                                        @php
                                            $totalPaidAmount = $purchaseInvoiceDetails->groupBy('invoice_id')->map(function($items) {
                                                return $items->first()['invoice_paid_amount'] ?? 0;
                                            })->sum();
                                        @endphp
                                        ₹{{ number_format($totalPaidAmount) }}
                                    </th>
                                    <th>
                                        @php
                                            $totalPendingAmount = $totalInvoiceAmount - $totalPaidAmount;
                                        @endphp
                                        ₹{{ number_format($totalPendingAmount) }}
                                    </th>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mt-4">
        <!-- Common Card - Total Posts -->
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-primary">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar-sm rounded bg-primary-subtle">
                                <span class="avatar-title rounded bg-primary text-white font-size-20">
                                    <i class="fas fa-user-tie"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-muted mb-1">Total Posts</p>
                            <h4 class="mb-0">{{ $postReports->count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sales Summary Cards -->
        <div class="col-xl-3 col-md-6 mb-3 summary-card-sales">
            <div class="card border-success">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar-sm rounded bg-success-subtle">
                                <span class="avatar-title rounded bg-success text-white font-size-20">
                                    <i class="fas fa-rupee-sign"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-muted mb-1">Total Invoiced (Sales)</p>
                            <h4 class="mb-0">₹{{ number_format($postReports->sum('total_invoiced_amount')) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3 summary-card-sales">
            <div class="card border-info">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar-sm rounded bg-info-subtle">
                                <span class="avatar-title rounded bg-info text-white font-size-20">
                                    <i class="fas fa-check-circle"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-muted mb-1">Total Received (Sales)</p>
                            <h4 class="mb-0">₹{{ number_format($postReports->sum('total_received_amount')) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3 summary-card-sales">
            <div class="card border-warning">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar-sm rounded bg-warning-subtle">
                                <span class="avatar-title rounded bg-warning text-white font-size-20">
                                    <i class="fas fa-clock"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-muted mb-1">Total Pending (Sales)</p>
                            <h4 class="mb-0">₹{{ number_format($postReports->sum('pending_amount')) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Purchase Invoice Summary Cards -->
        <div class="col-xl-3 col-md-6 mb-3 summary-card-purchase" style="display: none;">
            <div class="card border-info">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar-sm rounded" style="background-color: #e7d2ff;">
                                <span class="avatar-title rounded text-white font-size-20" style="background-color: #9c27b0;">
                                    <i class="fas fa-shopping-cart"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-muted mb-1">Purchase Invoices</p>
                            <h4 class="mb-0">{{ number_format($postReports->sum('total_purchase_invoices')) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3 summary-card-purchase" style="display: none;">
            <div class="card border-primary">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar-sm rounded bg-primary-subtle">
                                <span class="avatar-title rounded bg-primary text-white font-size-20">
                                    <i class="fas fa-file-invoice"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-muted mb-1">Purchase Amount</p>
                            <h4 class="mb-0">₹{{ number_format($postReports->sum('total_purchase_amount')) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3 summary-card-purchase" style="display: none;">
            <div class="card border-success">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar-sm rounded bg-success-subtle">
                                <span class="avatar-title rounded bg-success text-white font-size-20">
                                    <i class="fas fa-money-bill-wave"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-muted mb-1">Purchase Paid</p>
                            <h4 class="mb-0">₹{{ number_format($postReports->sum('total_purchase_paid_amount')) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3 summary-card-purchase" style="display: none;">
            <div class="card border-danger">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar-sm rounded bg-danger-subtle">
                                <span class="avatar-title rounded bg-danger text-white font-size-20">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-muted mb-1">Purchase Pending</p>
                            <h4 class="mb-0">₹{{ number_format($postReports->sum('total_purchase_pending_amount')) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Consumption Summary Cards -->
        <div class="col-xl-4 col-md-6 mb-3 summary-card-consumption" style="display: none;">
            <div class="card border-warning">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar-sm rounded bg-warning-subtle">
                                <span class="avatar-title rounded bg-warning text-white font-size-20">
                                    <i class="fas fa-boxes"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-muted mb-1">Total Consumed Quantity</p>
                            <h4 class="mb-0">{{ number_format($postReports->sum('total_consumed_quantity')) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6 mb-3 summary-card-consumption" style="display: none;">
            <div class="card border-warning">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar-sm rounded bg-warning-subtle">
                                <span class="avatar-title rounded bg-warning text-white font-size-20">
                                    <i class="fas fa-rupee-sign"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-muted mb-1">Total Consumed Amount</p>
                            <h4 class="mb-0">₹{{ number_format($postReports->sum('total_consumed_amount')) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6 mb-3 summary-card-consumption" style="display: none;">
            <div class="card border-warning">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar-sm rounded bg-warning-subtle">
                                <span class="avatar-title rounded bg-warning text-white font-size-20">
                                    <i class="fas fa-project-diagram"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-muted mb-1">Projects Consumed</p>
                            <h4 class="mb-0">{{ number_format($postReports->sum('total_projects_consumed')) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Post Details Modal -->
<div class="modal fade" id="postDetailsModal" tabindex="-1" aria-labelledby="postDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="postDetailsModalLabel">Post Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="postDetailsContent">
                    <!-- Content will be loaded here -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<script>
let dataTable;
let purchaseConsumptionTable;

$(document).ready(function() {
    // Initialize Sales DataTable
    dataTable = $('#postReportsTable').DataTable({
        "pageLength": 25,
        "order": [[6, "desc"]], // Sort by invoiced amount descending
        "columnDefs": [
            { "orderable": false, "targets": [16] } // Disable sorting on Actions column
        ]
    });

    // Handle view type change
    $('input[name="viewType"]').on('change', function() {
        const viewType = $(this).val();
        toggleView(viewType);
    });

    // Initialize with Sales view
    toggleView('sales');
});

function toggleView(viewType) {
    if (viewType === 'sales') {
        // Show Sales view
        $('.sales-view').show();
        $('.purchase-consumption-view').hide();
        
        // Show/hide columns
        $('.sales-col').show();
        $('.purchase-col, .consumption-col').hide();
        
        // Show/hide summary cards
        $('.summary-card-sales').show();
        $('.summary-card-purchase, .summary-card-consumption').hide();
        
        // Redraw Sales DataTable
        if (dataTable) {
            dataTable.columns.adjust().draw();
        }
        
        // Destroy Purchase & Consumption DataTable if exists
        if (purchaseConsumptionTable) {
            purchaseConsumptionTable.destroy();
            purchaseConsumptionTable = null;
        }
    } else if (viewType === 'purchase-consumption') {
        // Show Purchase & Consumption view
        $('.sales-view').hide();
        $('.purchase-consumption-view').show();
        
        // Hide all summary cards (or show purchase-consumption specific ones)
        $('.summary-card-sales, .summary-card-purchase, .summary-card-consumption').hide();
        
        // Initialize Purchase & Consumption DataTable only if not already initialized
        // Use setTimeout to ensure table is visible before initialization
        setTimeout(function() {
            var table = $('#purchaseConsumptionTable');
            if (!table.length) return;
            
            // Destroy existing DataTable if it exists
            if (purchaseConsumptionTable) {
                try {
                    purchaseConsumptionTable.destroy();
                    purchaseConsumptionTable = null;
                } catch(e) {
                    // Ignore errors
                }
            }
            
            // Check if table already has DataTable instance
            if ($.fn.DataTable.isDataTable('#purchaseConsumptionTable')) {
                try {
                    table.DataTable().destroy();
                } catch(e) {
                    // Ignore errors
                }
            }
            
            // Initialize DataTable with explicit column count
            try {
                purchaseConsumptionTable = table.DataTable({
                    "pageLength": 25,
                    "order": [[5, "desc"]], // Sort by invoice date descending
                    "columnDefs": [
                        { "orderable": false, "targets": [0] } // Disable sorting on # column
                    ],
                    "autoWidth": false,
                    "scrollX": true
                });
            } catch(e) {
                console.error('DataTables initialization error:', e);
            }
        }, 300);
    }
}

function viewPostDetails(postId, postName) {
    $('#postDetailsContent').html('<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</div>');
    $('#postDetailsModal').modal('show');
    
    setTimeout(function() {
        $('#postDetailsContent').html(`
            <div class="row">
                <div class="col-md-6">
                    <h6>Post Information</h6>
                    <p><strong>Name:</strong> ${postName || 'Unassigned'}</p>
                    <p><strong>ID:</strong> ${postId || 'N/A'}</p>
                    <p><strong>Status:</strong> <span class="badge bg-success">Active</span></p>
                </div>
                <div class="col-md-6">
                    <h6>Performance Summary</h6>
                    <p><strong>Total Projects:</strong> ${postData.find(p => p.post_id == postId)?.total_projects || 0}</p>
                    <p><strong>Total Invoiced:</strong> ₹${(postData.find(p => p.post_id == postId)?.total_invoiced_amount || 0).toLocaleString()}</p>
                </div>
            </div>
        `);
    }, 1000);
}

function viewPostProjects(postId) {
    window.location.href = `{{ route('admin.dashboard') }}?post_id=${postId}`;
}
</script>
@endpush

