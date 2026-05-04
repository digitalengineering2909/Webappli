@extends('layouts.app')

@section('title', 'Profit & Loss Report')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">
                    <i class="fas fa-chart-line me-2"></i>Profit & Loss Report
                </h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin Dashboard</a></li>
                        <li class="breadcrumb-item active">Profit & Loss Report</li>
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
                    <form method="GET" action="{{ route('admin.profit-loss') }}" id="filterForm">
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
                            <div class="col-md-3">
                                <label for="date_from" class="form-label">From Date</label>
                                <input type="date" class="form-control" id="date_from" name="date_from" 
                                       value="{{ $filters['date_from'] ?? '' }}">
                            </div>
                            <div class="col-md-3">
                                <label for="date_to" class="form-label">To Date</label>
                                <input type="date" class="form-control" id="date_to" name="date_to" 
                                       value="{{ $filters['date_to'] ?? '' }}">
                            </div>
                        </div>
                        <div class="row g-3 mt-2">
                            <div class="col-md-3">
                                <label for="wing_id" class="form-label">Wing</label>
                                <select class="form-select" id="wing_id" name="wing_id">
                                    <option value="">All Wings</option>
                                    @php
                                        $wings = \App\Models\Wing::orderBy('name')->get();
                                    @endphp
                                    @foreach($wings as $wing)
                                        <option value="{{ $wing->id }}" {{ ($filters['wing_id'] ?? '') == $wing->id ? 'selected' : '' }}>
                                            {{ $wing->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="department_id" class="form-label">Department</label>
                                <select class="form-select" id="department_id" name="department_id">
                                    <option value="">All Departments</option>
                                    @php
                                        $departments = \App\Models\NewDepartment::orderBy('name')->get();
                                    @endphp
                                    @foreach($departments as $department)
                                        <option value="{{ $department->id }}" {{ ($filters['department_id'] ?? '') == $department->id ? 'selected' : '' }}>
                                            {{ $department->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="post_id" class="form-label">Post</label>
                                <select class="form-select" id="post_id" name="post_id">
                                    <option value="">All Posts</option>
                                    @php
                                        $posts = \App\Models\CreatePost::orderBy('user')->get();
                                    @endphp
                                    @foreach($posts as $post)
                                        <option value="{{ $post->id }}" {{ ($filters['post_id'] ?? '') == $post->id ? 'selected' : '' }}>
                                            {{ $post->user }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row g-3 mt-2">
                            <div class="col-md-12">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-filter me-1"></i>Apply Filters
                                    </button>
                                    <a href="{{ route('admin.profit-loss') }}" class="btn btn-secondary">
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

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar-sm rounded bg-success-subtle">
                                <span class="avatar-title rounded bg-success text-white font-size-20">
                                    <i class="fas fa-arrow-up"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-muted mb-1">Total Revenue</p>
                            <h4 class="mb-0">₹{{ number_format($profitLossData['summary']['total_revenue']) }}</h4>
                            <small class="text-muted">{{ $profitLossData['summary']['total_invoices'] }} Invoices</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar-sm rounded bg-danger-subtle">
                                <span class="avatar-title rounded bg-danger text-white font-size-20">
                                    <i class="fas fa-arrow-down"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-muted mb-1">Total Expenses</p>
                            <h4 class="mb-0">₹{{ number_format($profitLossData['summary']['total_expenses']) }}</h4>
                            <small class="text-muted">{{ $profitLossData['summary']['total_purchase_invoices'] }} Purchases</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar-sm rounded {{ $profitLossData['summary']['profit_loss'] >= 0 ? 'bg-primary-subtle' : 'bg-warning-subtle' }}">
                                <span class="avatar-title rounded {{ $profitLossData['summary']['profit_loss'] >= 0 ? 'bg-primary' : 'bg-warning' }} text-white font-size-20">
                                    <i class="fas fa-chart-line"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-muted mb-1">{{ $profitLossData['summary']['profit_loss'] >= 0 ? 'Net Profit' : 'Net Loss' }}</p>
                            <h4 class="mb-0 {{ $profitLossData['summary']['profit_loss'] >= 0 ? 'text-success' : 'text-danger' }}">
                                ₹{{ number_format(abs($profitLossData['summary']['profit_loss'])) }}
                            </h4>
                            <small class="text-muted">{{ $profitLossData['summary']['profit_margin'] }}% Margin</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar-sm rounded bg-info-subtle">
                                <span class="avatar-title rounded bg-info text-white font-size-20">
                                    <i class="fas fa-wallet"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-muted mb-1">Total Received</p>
                            <h4 class="mb-0">₹{{ number_format($profitLossData['summary']['total_received']) }}</h4>
                            <small class="text-muted">From Invoices</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Breakdown -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="card-title mb-0 text-white"><i class="fas fa-file-invoice me-2"></i>Revenue Breakdown</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm mb-0">
                        <tr>
                            <td>Amount Before GST:</td>
                            <td class="text-end"><strong>₹{{ number_format($profitLossData['summary']['revenue_before_gst']) }}</strong></td>
                        </tr>
                        <tr>
                            <td>GST Amount:</td>
                            <td class="text-end"><strong>₹{{ number_format($profitLossData['summary']['revenue_gst']) }}</strong></td>
                        </tr>
                        <tr class="table-success">
                            <td><strong>Total Revenue:</strong></td>
                            <td class="text-end"><strong>₹{{ number_format($profitLossData['summary']['total_revenue']) }}</strong></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h5 class="card-title mb-0 text-white"><i class="fas fa-shopping-cart me-2"></i>Expense Breakdown</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm mb-0">
                        <tr>
                            <td>Amount Before GST:</td>
                            <td class="text-end"><strong>₹{{ number_format($profitLossData['summary']['expense_before_gst']) }}</strong></td>
                        </tr>
                        <tr>
                            <td>GST Amount:</td>
                            <td class="text-end"><strong>₹{{ number_format($profitLossData['summary']['expense_gst']) }}</strong></td>
                        </tr>
                        <tr class="table-danger">
                            <td><strong>Total Expenses:</strong></td>
                            <td class="text-end"><strong>₹{{ number_format($profitLossData['summary']['total_expenses']) }}</strong></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Sales Invoices Table -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Sales Invoices (Revenue)</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover" id="invoicesTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Invoice No</th>
                                    <th>Date</th>
                                    <th>Company</th>
                                    <th>Project No</th>
                                    <th>Amount</th>
                                    <th>GST</th>
                                    <th>Total</th>
                                    <th>Received</th>
                                    <th>Financial Year</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($profitLossData['invoices'] as $index => $invoice)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><strong>{{ $invoice->invoice_no }}</strong></td>
                                    <td>{{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d-m-Y') }}</td>
                                    <td>{{ $invoice->company_name }}</td>
                                    <td>{{ $invoice->project_no ?? 'N/A' }}</td>
                                    <td>₹{{ number_format($invoice->amount) }}</td>
                                    <td>₹{{ number_format($invoice->gst_amount) }}</td>
                                    <td><strong>₹{{ number_format($invoice->total_amount) }}</strong></td>
                                    <td class="text-success"><strong>₹{{ number_format($invoice->pay_amount ?? 0) }}</strong></td>
                                    <td><span class="badge bg-secondary">{{ $invoice->financial_year }}</span></td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="10" class="text-center">
                                        <div class="py-4">
                                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No invoices found</h5>
                                            <p class="text-muted">Try adjusting your filters.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Purchase Invoices Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Purchase Invoices (Expenses)</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover" id="purchasesTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Invoice No</th>
                                    <th>Date</th>
                                    <th>Supplier</th>
                                    <th>Expense Type</th>
                                    <th>Description</th>
                                    <th>Amount</th>
                                    <th>GST</th>
                                    <th>Total</th>
                                    <th>Financial Year</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($profitLossData['purchases'] as $index => $purchase)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><strong>{{ $purchase->invoice_number }}</strong></td>
                                    <td>{{ \Carbon\Carbon::parse($purchase->invoice_date)->format('d-m-Y') }}</td>
                                    <td>{{ $purchase->supplier_name ?? 'N/A' }}</td>
                                    <td>
                                        @if($purchase->expense_type == 'direct')
                                            <span class="badge bg-primary">Direct</span>
                                        @else
                                            <span class="badge bg-warning">Indirect</span>
                                        @endif
                                    </td>
                                    <td>{{ $purchase->description ?? 'N/A' }}</td>
                                    <td>₹{{ number_format($purchase->amount) }}</td>
                                    <td>₹{{ number_format($purchase->gst_amount) }}</td>
                                    <td><strong>₹{{ number_format($purchase->total_amount) }}</strong></td>
                                    <td><span class="badge bg-secondary">{{ $purchase->financial_year }}</span></td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="10" class="text-center">
                                        <div class="py-4">
                                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No purchases found</h5>
                                            <p class="text-muted">Try adjusting your filters.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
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
$(document).ready(function() {
    // Initialize DataTables
    $('#invoicesTable').DataTable({
        "pageLength": 25,
        "order": [[2, "desc"]], // Sort by date descending
    });
    
    $('#purchasesTable').DataTable({
        "pageLength": 25,
        "order": [[2, "desc"]], // Sort by date descending
    });
});
</script>
@endpush
