@extends('layouts.app')

@section('title', 'Project-wise Reports')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">
                    <i class="fas fa-project-diagram me-2"></i>Project-wise Reports
                </h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin Dashboard</a></li>
                        <li class="breadcrumb-item active">Project-wise Reports</li>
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
                    <form method="GET" action="{{ route('admin.reports.project-wise') }}" id="filterForm">
                        <div class="row g-3">
                            <div class="col-md-2">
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
                                <label for="client" class="form-label">Client</label>
                                <input type="text" class="form-control" id="client" name="client" 
                                       value="{{ $filters['client'] }}" placeholder="Search client...">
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
                        </div>
                        <div class="row g-3 mt-2">
                            <div class="col-md-2">
                                <label for="post_id" class="form-label">Post</label>
                                <select class="form-select" id="post_id" name="post_id">
                                    <option value="">All Posts</option>
                                    @foreach(\App\Models\CreatePost::all() as $post)
                                        <option value="{{ $post->id }}" {{ $filters['post_id'] == $post->id ? 'selected' : '' }}>
                                            {{ $post->user }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-10">
                                <label class="form-label">&nbsp;</label>
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-filter me-1"></i>Apply Filters
                                    </button>
                                    <a href="{{ route('admin.reports.project-wise') }}" class="btn btn-secondary">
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
                            <a href="{{ route('admin.export.pdf', 'project-wise') }}?{{ http_build_query($filters) }}" 
                               class="btn btn-outline-danger">
                                <i class="fas fa-file-pdf me-1"></i>Export PDF
                            </a>
                            <a href="{{ route('admin.export.excel', 'project-wise') }}?{{ http_build_query($filters) }}" 
                               class="btn btn-outline-success">
                                <i class="fas fa-file-excel me-1"></i>Export Excel
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Project Reports Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Project-wise Summary</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover" id="projectReportsTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Project No</th>
                                    <th>Project Name</th>
                                    <th>Client</th>
                                    <th>Wing</th>
                                    <th>Department</th>
                                    <th>Post</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Project Value</th>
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
                                @forelse($projectReports as $index => $project)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <strong class="text-primary">{{ $project->project_no }}</strong>
                                    </td>
                                    <td>
                                        <strong>{{ $project->project_name }}</strong>
                                    </td>
                                    <td>{{ $project->client }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ $project->wing_name ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $project->department_name ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-warning">{{ $project->post_name ?? 'N/A' }}</span>
                                    </td>
                                    <td>{{ $project->start_date ? \Carbon\Carbon::parse($project->start_date)->format('d/m/Y') : 'N/A' }}</td>
                                    <td>{{ $project->end_date ? \Carbon\Carbon::parse($project->end_date)->format('d/m/Y') : 'N/A' }}</td>
                                    <td>
                                        <strong>₹{{ number_format($project->project_value) }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $project->total_quotations }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-success">{{ $project->total_invoices }}</span>
                                    </td>
                                    <td>
                                        <strong>₹{{ number_format($project->total_quoted_amount) }}</strong>
                                    </td>
                                    <td>
                                        <strong>₹{{ number_format($project->total_invoiced_amount) }}</strong>
                                    </td>
                                    <td>
                                        <strong class="text-success">₹{{ number_format($project->total_received_amount) }}</strong>
                                    </td>
                                    <td>
                                        <strong class="text-danger">₹{{ number_format($project->pending_amount) }}</strong>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-outline-primary" 
                                                    onclick="viewProjectDetails('{{ $project->project_no }}')">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button type="button" class="btn btn-outline-info" 
                                                    onclick="viewProjectQuotations('{{ $project->project_no }}')">
                                                <i class="fas fa-file-invoice"></i>
                                            </button>
                                            <button type="button" class="btn btn-outline-success" 
                                                    onclick="viewProjectInvoices('{{ $project->project_no }}')">
                                                <i class="fas fa-receipt"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="17" class="text-center">
                                        <div class="py-4">
                                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No project data found</h5>
                                            <p class="text-muted">Try adjusting your filters or create some projects first.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                            @if($projectReports->count() > 0)
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="10" class="text-end">Total:</th>
                                    <th>{{ $projectReports->sum('total_quotations') }}</th>
                                    <th>{{ $projectReports->sum('total_invoices') }}</th>
                                    <th>₹{{ number_format($projectReports->sum('total_quoted_amount')) }}</th>
                                    <th>₹{{ number_format($projectReports->sum('total_invoiced_amount')) }}</th>
                                    <th>₹{{ number_format($projectReports->sum('total_received_amount')) }}</th>
                                    <th>₹{{ number_format($projectReports->sum('pending_amount')) }}</th>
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
                                    <i class="fas fa-project-diagram"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-muted mb-1">Total Projects</p>
                            <h4 class="mb-0">{{ $projectReports->count() }}</h4>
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
                            <h4 class="mb-0">₹{{ number_format($projectReports->sum('total_invoiced_amount')) }}</h4>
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
                            <h4 class="mb-0">₹{{ number_format($projectReports->sum('total_received_amount')) }}</h4>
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
                            <h4 class="mb-0">₹{{ number_format($projectReports->sum('pending_amount')) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Project Details Modal -->
<div class="modal fade" id="projectDetailsModal" tabindex="-1" aria-labelledby="projectDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="projectDetailsModalLabel">Project Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="projectDetailsContent">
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
    $('#projectReportsTable').DataTable({
        "pageLength": 25,
        "order": [[1, "desc"]], // Sort by project_no descending
        "columnDefs": [
            { "orderable": false, "targets": [16] } // Disable sorting on Actions column
        ]
    });
});

function viewProjectDetails(projectNo) {
    $('#projectDetailsContent').html('<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</div>');
    $('#projectDetailsModal').modal('show');
    
    setTimeout(function() {
        $('#projectDetailsContent').html(`
            <div class="row">
                <div class="col-md-6">
                    <h6>Project Information</h6>
                    <p><strong>Project No:</strong> ${projectNo}</p>
                    <p><strong>Status:</strong> <span class="badge bg-success">Active</span></p>
                </div>
                <div class="col-md-6">
                    <h6>Performance Summary</h6>
                    <p><strong>Total Quotations:</strong> ${projectData.find(p => p.project_no == projectNo)?.total_quotations || 0}</p>
                    <p><strong>Total Invoices:</strong> ${projectData.find(p => p.project_no == projectNo)?.total_invoices || 0}</p>
                </div>
            </div>
        `);
    }, 1000);
}

function viewProjectQuotations(projectNo) {
    window.location.href = `{{ route('quotations.index') }}?project_no=${projectNo}`;
}

function viewProjectInvoices(projectNo) {
    window.location.href = `{{ route('invoices.index') }}?project_no=${projectNo}`;
}
</script>
@endpush
