@extends('layouts.app')

@section('title', 'Wing-wise Reports')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">
                    <i class="fas fa-building me-2"></i>Wing-wise Reports
                </h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin Dashboard</a></li>
                        <li class="breadcrumb-item active">Wing-wise Reports</li>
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
                    <form method="GET" action="{{ route('admin.reports.wing-wise') }}" id="filterForm">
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
                                       value="{{ $filters['date_from'] }}">
                            </div>
                            <div class="col-md-3">
                                <label for="date_to" class="form-label">To Date</label>
                                <input type="date" class="form-control" id="date_to" name="date_to" 
                                       value="{{ $filters['date_to'] }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">&nbsp;</label>
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-filter me-1"></i>Apply Filters
                                    </button>
                                    <a href="{{ route('admin.reports.wing-wise') }}" class="btn btn-secondary">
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
                            <a href="{{ route('admin.export.pdf', 'wing-wise') }}?{{ http_build_query($filters) }}" 
                               class="btn btn-outline-danger">
                                <i class="fas fa-file-pdf me-1"></i>Export PDF
                            </a>
                            <a href="{{ route('admin.export.excel', 'wing-wise') }}?{{ http_build_query($filters) }}" 
                               class="btn btn-outline-success">
                                <i class="fas fa-file-excel me-1"></i>Export Excel
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Wing Reports Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Wing-wise Summary</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover" id="wingReportsTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Wing Name</th>
                                    <th>Projects</th>
                                    <th>Quotations</th>
                                    <th>Invoices</th>
                                    <th>Quoted Amount</th>
                                    <th>Invoiced Amount</th>
                                    <th>Received Amount</th>
                                    <th>Pending Amount</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($wingReports as $index => $wing)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <strong>{{ $wing->wing_name ?? 'Unassigned' }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">{{ $wing->total_projects }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $wing->total_quotations }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-success">{{ $wing->total_invoices }}</span>
                                    </td>
                                    <td>
                                        <strong>₹{{ number_format($wing->total_quoted_amount) }}</strong>
                                    </td>
                                    <td>
                                        <strong>₹{{ number_format($wing->total_invoiced_amount) }}</strong>
                                    </td>
                                    <td>
                                        <strong class="text-success">₹{{ number_format($wing->total_received_amount) }}</strong>
                                    </td>
                                    <td>
                                        <strong class="text-danger">₹{{ number_format($wing->pending_amount) }}</strong>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-outline-primary" 
                                                    onclick="viewWingDetails('{{ $wing->wing_id }}', '{{ $wing->wing_name }}')">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button type="button" class="btn btn-outline-info" 
                                                    onclick="viewWingProjects('{{ $wing->wing_id }}')">
                                                <i class="fas fa-project-diagram"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="10" class="text-center">
                                        <div class="py-4">
                                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No wing data found</h5>
                                            <p class="text-muted">Try adjusting your filters or create some projects first.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                            @if($wingReports->count() > 0)
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="2" class="text-end">Total:</th>
                                    <th>{{ $wingReports->sum('total_projects') }}</th>
                                    <th>{{ $wingReports->sum('total_quotations') }}</th>
                                    <th>{{ $wingReports->sum('total_invoices') }}</th>
                                    <th>₹{{ number_format($wingReports->sum('total_quoted_amount')) }}</th>
                                    <th>₹{{ number_format($wingReports->sum('total_invoiced_amount')) }}</th>
                                    <th>₹{{ number_format($wingReports->sum('total_received_amount')) }}</th>
                                    <th>₹{{ number_format($wingReports->sum('pending_amount')) }}</th>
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

    <!-- Summary Cards -->
    <div class="row mt-4">
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar-sm rounded bg-primary-subtle">
                                <span class="avatar-title rounded bg-primary text-white font-size-20">
                                    <i class="fas fa-building"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-muted mb-1">Total Wings</p>
                            <h4 class="mb-0">{{ $wingReports->count() }}</h4>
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
                            <div class="avatar-sm rounded bg-success-subtle">
                                <span class="avatar-title rounded bg-success text-white font-size-20">
                                    <i class="fas fa-rupee-sign"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-muted mb-1">Total Invoiced</p>
                            <h4 class="mb-0">₹{{ number_format($wingReports->sum('total_invoiced_amount')) }}</h4>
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
                                    <i class="fas fa-check-circle"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-muted mb-1">Total Received</p>
                            <h4 class="mb-0">₹{{ number_format($wingReports->sum('total_received_amount')) }}</h4>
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
                            <div class="avatar-sm rounded bg-warning-subtle">
                                <span class="avatar-title rounded bg-warning text-white font-size-20">
                                    <i class="fas fa-clock"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-muted mb-1">Total Pending</p>
                            <h4 class="mb-0">₹{{ number_format($wingReports->sum('pending_amount')) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Wing Performance Chart -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Wing Performance Chart</h5>
                </div>
                <div class="card-body">
                    <canvas id="wingPerformanceChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Wing Details Modal -->
<div class="modal fade" id="wingDetailsModal" tabindex="-1" aria-labelledby="wingDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="wingDetailsModalLabel">Wing Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="wingDetailsContent">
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
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<script>
$(document).ready(function() {
    // Initialize DataTable
    $('#wingReportsTable').DataTable({
        "pageLength": 25,
        "order": [[6, "desc"]], // Sort by invoiced amount descending
        "columnDefs": [
            { "orderable": false, "targets": [9] } // Disable sorting on Actions column
        ]
    });

    // Wing Performance Chart
    const wingCtx = document.getElementById('wingPerformanceChart').getContext('2d');
    const wingData = @json($wingReports);
    
    const wingChart = new Chart(wingCtx, {
        type: 'bar',
        data: {
            labels: wingData.map(wing => wing.wing_name || 'Unassigned'),
            datasets: [{
                label: 'Invoiced Amount',
                data: wingData.map(wing => wing.total_invoiced_amount),
                backgroundColor: 'rgba(54, 162, 235, 0.8)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }, {
                label: 'Received Amount',
                data: wingData.map(wing => wing.total_received_amount),
                backgroundColor: 'rgba(75, 192, 192, 0.8)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '₹' + value.toLocaleString();
                        }
                    }
                }
            },
            plugins: {
                legend: {
                    position: 'top',
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': ₹' + context.parsed.y.toLocaleString();
                        }
                    }
                }
            }
        }
    });
});

function viewWingDetails(wingId, wingName) {
    $('#wingDetailsContent').html('<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</div>');
    $('#wingDetailsModal').modal('show');
    
    setTimeout(function() {
        $('#wingDetailsContent').html(`
            <div class="row">
                <div class="col-md-6">
                    <h6>Wing Information</h6>
                    <p><strong>Name:</strong> ${wingName || 'Unassigned'}</p>
                    <p><strong>ID:</strong> ${wingId || 'N/A'}</p>
                    <p><strong>Status:</strong> <span class="badge bg-success">Active</span></p>
                </div>
                <div class="col-md-6">
                    <h6>Performance Summary</h6>
                    <p><strong>Total Projects:</strong> ${wingData.find(w => w.wing_id == wingId)?.total_projects || 0}</p>
                    <p><strong>Total Invoiced:</strong> ₹${(wingData.find(w => w.wing_id == wingId)?.total_invoiced_amount || 0).toLocaleString()}</p>
                </div>
            </div>
        `);
    }, 1000);
}

function viewWingProjects(wingId) {
    window.location.href = `{{ route('admin.dashboard') }}?wing_id=${wingId}`;
}
</script>
@endpush
