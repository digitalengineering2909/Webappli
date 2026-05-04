@extends('layouts.app')

@section('title', 'Department-wise Reports')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">
                    <i class="fas fa-sitemap me-2"></i>Department-wise Reports
                </h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin Dashboard</a></li>
                        <li class="breadcrumb-item active">Department-wise Reports</li>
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
                    <form method="GET" action="{{ route('admin.reports.department-wise') }}" id="filterForm">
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
                                    <a href="{{ route('admin.reports.department-wise') }}" class="btn btn-secondary">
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
                            <a href="{{ route('admin.export.pdf', 'department-wise') }}?{{ http_build_query($filters) }}" 
                               class="btn btn-outline-danger">
                                <i class="fas fa-file-pdf me-1"></i>Export PDF
                            </a>
                            <a href="{{ route('admin.export.excel', 'department-wise') }}?{{ http_build_query($filters) }}" 
                               class="btn btn-outline-success">
                                <i class="fas fa-file-excel me-1"></i>Export Excel
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Department Reports Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Department-wise Summary</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover" id="departmentReportsTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Department Name</th>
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
                                @forelse($departmentReports as $index => $department)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <strong>{{ $department->department_name ?? 'Unassigned' }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">{{ $department->total_projects }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $department->total_quotations }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-success">{{ $department->total_invoices }}</span>
                                    </td>
                                    <td>
                                        <strong>₹{{ number_format($department->total_quoted_amount) }}</strong>
                                    </td>
                                    <td>
                                        <strong>₹{{ number_format($department->total_invoiced_amount) }}</strong>
                                    </td>
                                    <td>
                                        <strong class="text-success">₹{{ number_format($department->total_received_amount) }}</strong>
                                    </td>
                                    <td>
                                        <strong class="text-danger">₹{{ number_format($department->pending_amount) }}</strong>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-outline-primary" 
                                                    onclick="viewDepartmentDetails('{{ $department->department_id }}', '{{ $department->department_name }}')">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button type="button" class="btn btn-outline-info" 
                                                    onclick="viewDepartmentProjects('{{ $department->department_id }}')">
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
                                            <h5 class="text-muted">No department data found</h5>
                                            <p class="text-muted">Try adjusting your filters or create some projects first.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                            @if($departmentReports->count() > 0)
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="2" class="text-end">Total:</th>
                                    <th>{{ $departmentReports->sum('total_projects') }}</th>
                                    <th>{{ $departmentReports->sum('total_quotations') }}</th>
                                    <th>{{ $departmentReports->sum('total_invoices') }}</th>
                                    <th>₹{{ number_format($departmentReports->sum('total_quoted_amount')) }}</th>
                                    <th>₹{{ number_format($departmentReports->sum('total_invoiced_amount')) }}</th>
                                    <th>₹{{ number_format($departmentReports->sum('total_received_amount')) }}</th>
                                    <th>₹{{ number_format($departmentReports->sum('pending_amount')) }}</th>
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
                                    <i class="fas fa-sitemap"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-muted mb-1">Total Departments</p>
                            <h4 class="mb-0">{{ $departmentReports->count() }}</h4>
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
                            <h4 class="mb-0">₹{{ number_format($departmentReports->sum('total_invoiced_amount')) }}</h4>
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
                            <h4 class="mb-0">₹{{ number_format($departmentReports->sum('total_received_amount')) }}</h4>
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
                            <h4 class="mb-0">₹{{ number_format($departmentReports->sum('pending_amount')) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Department Details Modal -->
<div class="modal fade" id="departmentDetailsModal" tabindex="-1" aria-labelledby="departmentDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="departmentDetailsModalLabel">Department Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="departmentDetailsContent">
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
$(document).ready(function() {
    // Initialize DataTable
    $('#departmentReportsTable').DataTable({
        "pageLength": 25,
        "order": [[6, "desc"]], // Sort by invoiced amount descending
        "columnDefs": [
            { "orderable": false, "targets": [9] } // Disable sorting on Actions column
        ]
    });
});

function viewDepartmentDetails(departmentId, departmentName) {
    $('#departmentDetailsContent').html('<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</div>');
    $('#departmentDetailsModal').modal('show');
    
    setTimeout(function() {
        $('#departmentDetailsContent').html(`
            <div class="row">
                <div class="col-md-6">
                    <h6>Department Information</h6>
                    <p><strong>Name:</strong> ${departmentName || 'Unassigned'}</p>
                    <p><strong>ID:</strong> ${departmentId || 'N/A'}</p>
                    <p><strong>Status:</strong> <span class="badge bg-success">Active</span></p>
                </div>
                <div class="col-md-6">
                    <h6>Performance Summary</h6>
                    <p><strong>Total Projects:</strong> ${departmentData.find(d => d.department_id == departmentId)?.total_projects || 0}</p>
                    <p><strong>Total Invoiced:</strong> ₹${(departmentData.find(d => d.department_id == departmentId)?.total_invoiced_amount || 0).toLocaleString()}</p>
                </div>
            </div>
        `);
    }, 1000);
}

function viewDepartmentProjects(departmentId) {
    window.location.href = `{{ route('admin.dashboard') }}?department_id=${departmentId}`;
}
</script>
@endpush
