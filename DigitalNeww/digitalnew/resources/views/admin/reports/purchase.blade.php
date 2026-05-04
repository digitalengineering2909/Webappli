@extends('layouts.app')

@section('title', 'Purchase Reports')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">
                    <i class="fas fa-shopping-cart me-2"></i>Purchase Reports
                </h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin Dashboard</a></li>
                        <li class="breadcrumb-item active">Purchase Reports</li>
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
                    <form method="GET" action="{{ route('admin.reports.purchase') }}" id="filterForm">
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
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="date_from" class="form-label">From Date</label>
                                <input type="date" class="form-control" id="date_from" name="date_from" 
                                       value="{{ $filters['date_from'] }}">
                            </div>
                            <div class="col-md-3">
                                <label for="date_to" class="form-label">To Date</label>
                                <input type="date" class="form-control" id="date_to" name="date_to" 
                                       value="{{ $filters['date_to'] }}">
                            </div>
                        </div>
                        <div class="row g-3 mt-2">
                            <div class="col-md-4">
                                <label for="location_id" class="form-label">Location</label>
                                <select class="form-select" id="location_id" name="location_id">
                                    <option value="">All Locations</option>
                                    @foreach($filterOptions['locations'] as $location)
                                        <option value="{{ $location->id }}" {{ $filters['location_id'] == $location->id ? 'selected' : '' }}>
                                            {{ $location->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="post_id" class="form-label">Post (Current Holder)</label>
                                <select class="form-select select2" id="post_id" name="post_id" data-placeholder="Select Post">
                                    <option value="">All Posts</option>
                                    @foreach($filterOptions['posts'] as $post)
                                        <option value="{{ $post->id }}" {{ $filters['post_id'] == $post->id ? 'selected' : '' }}>
                                            {{ $post->user }}@if($post->holder_name && $post->holder_name !== 'Post Vacant') - {{ $post->holder_name }}@endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">&nbsp;</label>
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fas fa-filter me-1"></i>Apply Filters
                                    </button>
                                    <a href="{{ route('admin.reports.purchase') }}" class="btn btn-secondary w-100">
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

    <!-- Purchase Reports Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Detailed Purchase Report</h5>
                    <div class="btn-group">
                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="exportReport('pdf')">
                            <i class="fas fa-file-pdf me-1"></i>Export PDF
                        </button>
                        <button type="button" class="btn btn-outline-success btn-sm" onclick="exportReport('excel')">
                            <i class="fas fa-file-excel me-1"></i>Export Excel
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover" id="purchaseReportsTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Invoice No / Date</th>
                                    <th>Client / Vendor</th>
                                    <th>Employee (Holder)</th>
                                    <th>Post Name</th>
                                    <th>Location</th>
                                    <th>Items</th>
                                    <th>Total Amount</th>
                                    <th>Paid Amount</th>
                                    <th>Payment Modes</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($purchaseReports as $index => $report)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <strong>{{ $report->invoice_no }}</strong><br>
                                        <small class="text-muted">{{ date('d-M-Y', strtotime($report->invoice_date)) }}</small>
                                    </td>
                                    <td>{{ $report->client }}</td>
                                    <td>
                                        @if($report->post_holder_name && $report->post_holder_name !== 'Post Vacant')
                                            <span class="badge bg-primary">
                                                <i class="fas fa-user-tie me-1"></i> {{ $report->post_holder_name }}
                                            </span>
                                        @else
                                            <span class="badge bg-secondary text-white">Post Vacant</span>
                                        @endif
                                    </td>
                                    <td>{{ $report->post_name }}</td>
                                    <td>
                                        <span class="badge bg-info text-dark">
                                            {{ $report->location_name ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-dark">
                                            {{ $report->items_count }}
                                        </span>
                                    </td>
                                    <td><strong>₹{{ number_format($report->total_amount, 2) }}</strong></td>
                                    <td><strong class="text-success">₹{{ number_format($report->pay_amount, 2) }}</strong></td>
                                    <td>
                                        @if($report->payment_modes)
                                            <small>{{ $report->payment_modes }}</small>
                                        @else
                                            <small class="text-muted">No processing yet</small>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $remaining = $report->total_amount - $report->pay_amount;
                                        @endphp
                                        @if($remaining <= 0)
                                            <span class="badge bg-success">Fully Paid</span>
                                        @elseif($report->pay_amount > 0)
                                            <span class="badge bg-warning text-dark">Partially Paid</span>
                                        @else
                                            <span class="badge bg-danger">Unpaid</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-primary btn-sm" 
                                                onclick="showDetailConsumption({{ $report->id }}, '{{ $report->invoice_no }}')">
                                            <i class="fas fa-eye me-1"></i>Details
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="11" class="text-center">
                                        <div class="py-4">
                                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No purchase records found</h5>
                                            <p class="text-muted">Try adjusting your filters.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                            @if($purchaseReports->count() > 0)
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="7" class="text-end">Total:</th>
                                    <th>₹{{ number_format($purchaseReports->sum('total_amount'), 2) }}</th>
                                    <th>₹{{ number_format($purchaseReports->sum('pay_amount'), 2) }}</th>
                                    <th colspan="2"></th>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Purchase Details & Consumption Modal -->
<div class="modal fade" id="purchaseDetailModal" tabindex="-1" aria-labelledby="purchaseDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="purchaseDetailModalLabel">
                    <i class="fas fa-shopping-bag me-2"></i>Invoice Details & Consumption
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3 d-flex justify-content-between align-items-center">
                    <h6>Invoice: <span id="modalInvoiceNo" class="text-primary"></span></h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="detailedConsumptionTable">
                        <thead class="table-dark">
                            <tr>
                                <th>Item Description</th>
                                <th class="text-center">Purchased Qty</th>
                                <th class="text-center">Consumed Qty</th>
                                <th class="text-center">Balance Qty</th>
                                <th class="text-end">Cost Price</th>
                                <th class="text-end">Item Total</th>
                                <th>Project Client</th>
                                <th>Consumption Report (Project-wise)</th>
                            </tr>
                        </thead>
                        <tbody id="purchaseDetailBody">
                            <!-- Loaded via AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    /* Custom styles for matching dashboards */
    .table-dark {
        background-color: #343a40;
    }
    
    /* Select2 Bootstrap 5 compatibility */
    .select2-container .select2-selection--single {
        height: 38px;
        border: 1px solid #ced4da;
        border-radius: 0.375rem;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 36px;
        padding-left: 12px;
        color: #212529;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<script>
$(document).ready(function() {
    // Initialize Select2
    $('.select2').select2({
        theme: 'default',
        width: '100%',
        allowClear: true
    });

    $('#purchaseReportsTable').DataTable({
        "pageLength": 25,
        "order": [[1, "desc"]], // Sort by date descending
    });
});

function showDetailConsumption(invoiceId, invoiceNo) {
    $('#modalInvoiceNo').text(invoiceNo);
    $('#purchaseDetailBody').html('<tr><td colspan="7" class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading details...</td></tr>');
    $('#purchaseDetailModal').modal('show');

    $.ajax({
        url: `/admin/reports/purchase/${invoiceId}/details`,
        method: 'GET',
        success: function(response) {
            if (response.success) {
                renderDetailConsumption(response.data);
            } else {
                $('#purchaseDetailBody').html('<tr><td colspan="7" class="text-center text-danger">Error: ' + response.message + '</td></tr>');
            }
        },
        error: function() {
            $('#purchaseDetailBody').html('<tr><td colspan="7" class="text-center text-danger">Failed to fetch details from server.</td></tr>');
        }
    });
}

function renderDetailConsumption(data) {
    let html = '';
    if (data.length === 0) {
        html = '<tr><td colspan="8" class="text-center">No line items found for this invoice.</td></tr>';
    } else {
        data.forEach(item => {
            let balance = item.purchase_quantity - item.total_consumed_quantity;
            let consumptionHtml = '';
            let clientHtml = '';
            
            if (item.consumptions && item.consumptions.length > 0) {
                // Collect unique clients to show in the client column
                let clients = [...new Set(item.consumptions.map(c => c.project_client))];
                clientHtml = clients.map(c => `<span class="badge bg-info text-dark mb-1 d-block text-start">${c}</span>`).join('');

                item.consumptions.forEach(c => {
                    consumptionHtml += `
                        <div class="badge bg-warning text-dark mb-1 d-block text-start">
                            <i class="fas fa-project-diagram me-1"></i> [${c.project_no}] ${c.project_name} 
                            <br><small>(Qty: ${c.quantity}, Total: ₹${parseFloat(c.amount).toLocaleString()})</small>
                        </div>`;
                });
            } else {
                consumptionHtml = '<span class="text-muted italic">No consumption recorded</span>';
                clientHtml = '<span class="text-muted italic">N/A</span>';
            }

            html += `
                <tr>
                    <td>${item.item_description}</td>
                    <td class="text-center">${item.purchase_quantity}</td>
                    <td class="text-center text-info"><strong>${item.total_consumed_quantity}</strong></td>
                    <td class="text-center ${balance > 0 ? 'text-success' : 'text-danger'}"><strong>${balance}</strong></td>
                    <td class="text-end">₹${parseFloat(item.cost_price).toLocaleString()}</td>
                    <td class="text-end"><strong>₹${parseFloat(item.item_total_amount).toLocaleString()}</strong></td>
                    <td>${clientHtml}</td>
                    <td>${consumptionHtml}</td>
                </tr>`;
        });
    }
    $('#purchaseDetailBody').html(html);
}

function exportReport(type) {
    let filters = @json($filters);
    let queryString = new URLSearchParams(filters).toString();
    // window.location.href = `{{ route('admin.export.pdf', 'purchase') }}?${queryString}`;
    alert(type.toUpperCase() + ' Export functionality will be implemented soon.');
}
</script>
@endpush
