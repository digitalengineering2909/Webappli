@extends('layouts.app')

@section('title', 'Client-wise Reports')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">
                    <i class="fas fa-users me-2"></i>Client-wise Reports
                </h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Admin Dashboard</a></li>
                        <li class="breadcrumb-item active">Client-wise Reports</li>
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
                    <form method="GET" action="{{ route('admin.reports.client-wise') }}" id="filterForm">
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
                        </div>
                        <div class="row g-3 mt-2">
                            <div class="col-md-3">
                                <label for="client" class="form-label">Client</label>
                                <select class="form-select" id="client" name="client">
                                    <option value="">All Clients</option>
                                    @foreach($filterOptions['clients'] as $client)
                                        <option value="{{ $client }}" {{ $filters['client'] == $client ? 'selected' : '' }}>
                                            {{ $client }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="wing_id" class="form-label">Wing</label>
                                <select class="form-select" id="wing_id" name="wing_id">
                                    <option value="">All Wings</option>
                                    @foreach($filterOptions['wings'] as $wing)
                                        <option value="{{ $wing->id }}" {{ $filters['wing_id'] == $wing->id ? 'selected' : '' }}>
                                            {{ $wing->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="department_id" class="form-label">Department</label>
                                <select class="form-select" id="department_id" name="department_id">
                                    <option value="">All Departments</option>
                                    @foreach($filterOptions['departments'] as $department)
                                        <option value="{{ $department->id }}" {{ $filters['department_id'] == $department->id ? 'selected' : '' }}>
                                            {{ $department->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="post_id" class="form-label">Post</label>
                                <select class="form-select" id="post_id" name="post_id">
                                    <option value="">All Posts</option>
                                    @foreach($filterOptions['posts'] as $post)
                                        <option value="{{ $post->id }}" {{ $filters['post_id'] == $post->id ? 'selected' : '' }}>
                                            {{ $post->user }}@if(isset($post->holder_name) && $post->holder_name && $post->holder_name !== 'Post Vacant') - {{ $post->holder_name }}@endif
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
                                    <a href="{{ route('admin.reports.client-wise') }}" class="btn btn-secondary">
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
                            <a href="{{ route('admin.export.pdf', 'client-wise') }}?{{ http_build_query($filters) }}" 
                               class="btn btn-outline-danger">
                                <i class="fas fa-file-pdf me-1"></i>Export PDF
                            </a>
                            <a href="{{ route('admin.export.excel', 'client-wise') }}?{{ http_build_query($filters) }}" 
                               class="btn btn-outline-success">
                                <i class="fas fa-file-excel me-1"></i>Export Excel
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Client Reports Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Client-wise Detailed Breakdown</h5>
                    <small class="text-muted">Showing breakdown by Wings, Departments, and Posts for each client</small>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover" id="clientReportsTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Client Name</th>
                                    <th>GST Number</th>
                                    <th>Wing</th>
                                    <th>Department</th>
                                    <th>Post</th>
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
                                @forelse($clientReports as $index => $client)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <strong>{{ $client->client }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $client->gst ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-warning text-dark">{{ $client->wing_name ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $client->department_name ?? 'N/A' }}</span>
                                    </td>
                                    <td>
                                        @if(isset($client->post_id) && $client->post_id)
                                            <div class="post-holder-tooltip" style="display: inline-block;">
                                                <span class="badge bg-primary clickable-post-badge" 
                                                      onclick="showPostHolderDetails({{ $client->post_id }}, '{{ $client->post_name ?? 'N/A' }}')"
                                                      style="cursor: pointer;"
                                                      data-post-holder="{{ $client->post_holder_name ?? 'Post Vacant' }}"
                                                      title="Click to view post holder details">
                                                    {{ $client->post_name ?? 'N/A' }}
                                                </span>
                                                <span class="tooltip-text">Post Holder: {{ $client->post_holder_name ?? 'Post Vacant' }}</span>
                                            </div>
                                        @else
                                            <div class="post-holder-tooltip" style="display: inline-block;">
                                                <span class="badge bg-primary" 
                                                      data-post-holder="{{ $client->post_holder_name ?? 'Post Vacant' }}">
                                                    {{ $client->post_name ?? 'N/A' }}
                                                </span>
                                                <span class="tooltip-text">Post Holder: {{ $client->post_holder_name ?? 'Post Vacant' }}</span>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-primary clickable-badge" 
                                              onclick="showProjectsPopup('{{ $client->client }}', '{{ $client->wing_name }}', '{{ $client->department_name }}', '{{ $client->post_name }}')"
                                              style="cursor: pointer;">
                                            {{ $client->total_projects }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-info clickable-badge" 
                                              onclick="showQuotationsPopup('{{ $client->client }}', '{{ $client->wing_name }}', '{{ $client->department_name }}', '{{ $client->post_name }}')"
                                              style="cursor: pointer;">
                                            {{ $client->total_quotations }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-success clickable-badge" 
                                              onclick="showInvoicesPopup('{{ $client->client }}', '{{ $client->wing_name }}', '{{ $client->department_name }}', '{{ $client->post_name }}')"
                                              style="cursor: pointer;">
                                            {{ $client->total_invoices }}
                                        </span>
                                    </td>
                                    <td>
                                        <strong>₹{{ number_format($client->total_quoted_amount) }}</strong>
                                    </td>
                                    <td>
                                        <strong>₹{{ number_format($client->total_invoiced_amount) }}</strong>
                                    </td>
                                    <td>
                                        <strong class="text-success">₹{{ number_format($client->total_received_amount) }}</strong>
                                    </td>
                                    <td>
                                        <strong class="text-danger">₹{{ number_format($client->pending_amount) }}</strong>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-outline-primary" 
                                                    onclick="viewClientDetails('{{ $client->client }}')">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button type="button" class="btn btn-outline-info" 
                                                    onclick="viewClientProjects('{{ $client->client }}')">
                                                <i class="fas fa-project-diagram"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="14" class="text-center">
                                        <div class="py-4">
                                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No client data found</h5>
                                            <p class="text-muted">Try adjusting your filters or create some projects first.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                            @if($clientReports->count() > 0)
                            <tfoot class="table-light">
                                <tr>
                                    <th colspan="3" class="text-end">Total:</th>
                                    <th>{{ $clientReports->sum('total_projects') }}</th>
                                    <th>{{ $clientReports->sum('total_quotations') }}</th>
                                    <th>{{ $clientReports->sum('total_invoices') }}</th>
                                    <th>₹{{ number_format($clientReports->sum('total_quoted_amount')) }}</th>
                                    <th>₹{{ number_format($clientReports->sum('total_invoiced_amount')) }}</th>
                                    <th>₹{{ number_format($clientReports->sum('total_received_amount')) }}</th>
                                    <th>₹{{ number_format($clientReports->sum('pending_amount')) }}</th>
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
                                    <i class="fas fa-users"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-muted mb-1">Total Clients</p>
                            <h4 class="mb-0">{{ $clientReports->count() }}</h4>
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
                            <h4 class="mb-0">₹{{ number_format($clientReports->sum('total_invoiced_amount')) }}</h4>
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
                            <h4 class="mb-0">₹{{ number_format($clientReports->sum('total_received_amount')) }}</h4>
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
                            <h4 class="mb-0">₹{{ number_format($clientReports->sum('pending_amount')) }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Client Details Modal -->
<div class="modal fade" id="clientDetailsModal" tabindex="-1" aria-labelledby="clientDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="clientDetailsModalLabel">Client Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="clientDetailsContent">
                    <!-- Content will be loaded here -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Projects Details Modal -->
<div class="modal fade" id="projectsModal" tabindex="-1" aria-labelledby="projectsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="projectsModalLabel">Projects Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="projectsContent">
                    <!-- Content will be loaded here -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Quotations Details Modal -->
<div class="modal fade" id="quotationsModal" tabindex="-1" aria-labelledby="quotationsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="quotationsModalLabel">Quotations Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="quotationsContent">
                    <!-- Content will be loaded here -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Invoices Details Modal -->
<div class="modal fade" id="invoicesModal" tabindex="-1" aria-labelledby="invoicesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="invoicesModalLabel">Invoices Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="invoicesContent">
                    <!-- Content will be loaded here -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Post Holder Details Modal -->
<div class="modal fade" id="postHolderModal" tabindex="-1" aria-labelledby="postHolderModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="postHolderModalLabel">
                    <i class="fas fa-user-tie me-2"></i>Post Holder Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="postHolderContent">
                    <div class="text-center">
                        <i class="fas fa-spinner fa-spin"></i> Loading post holder details...
                    </div>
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
<style>
.clickable-badge:hover {
    transform: scale(1.1);
    transition: transform 0.2s ease;
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}

.clickable-post-badge:hover {
    transform: scale(1.1);
    transition: transform 0.2s ease;
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    background-color: #0a58ca !important;
}

/* Post holder hover tooltip */
.post-holder-tooltip {
    position: relative;
    display: inline-block;
}

.post-holder-tooltip .tooltip-text {
    visibility: hidden;
    background-color: #333;
    color: #fff;
    text-align: center;
    border-radius: 6px;
    padding: 5px 10px;
    position: absolute;
    z-index: 1000;
    bottom: 125%;
    left: 50%;
    margin-left: -60px;
    opacity: 0;
    transition: opacity 0.3s;
    font-size: 12px;
    white-space: nowrap;
    box-shadow: 0 2px 8px rgba(0,0,0,0.3);
}

.post-holder-tooltip .tooltip-text::after {
    content: "";
    position: absolute;
    top: 100%;
    left: 50%;
    margin-left: -5px;
    border-width: 5px;
    border-style: solid;
    border-color: #333 transparent transparent transparent;
}

.post-holder-tooltip:hover .tooltip-text {
    visibility: visible;
    opacity: 1;
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<script>
$(document).ready(function() {
    // Initialize DataTable
    $('#clientReportsTable').DataTable({
        "pageLength": 25,
        "order": [[7, "desc"]], // Sort by invoiced amount descending
        "columnDefs": [
            { "orderable": false, "targets": [10] } // Disable sorting on Actions column
        ]
    });
});

function viewClientDetails(clientName) {
    // This would load detailed client information via AJAX
    $('#clientDetailsContent').html('<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</div>');
    $('#clientDetailsModal').modal('show');
    
    // Simulate loading client details
    setTimeout(function() {
        $('#clientDetailsContent').html(`
            <div class="row">
                <div class="col-md-6">
                    <h6>Client Information</h6>
                    <p><strong>Name:</strong> ${clientName}</p>
                    <p><strong>Status:</strong> <span class="badge bg-success">Active</span></p>
                </div>
                <div class="col-md-6">
                    <h6>Contact Information</h6>
                    <p><strong>Email:</strong> contact@${clientName.toLowerCase().replace(/\s+/g, '')}.com</p>
                    <p><strong>Phone:</strong> +91-XXXX-XXXX</p>
                </div>
            </div>
        `);
    }, 1000);
}

function viewClientProjects(clientName) {
    // This would redirect to a detailed project view for the client
    window.location.href = `{{ route('admin.dashboard') }}?client=${encodeURIComponent(clientName)}`;
}

// Function to show projects popup
function showProjectsPopup(client, wing, department, post) {
    $('#projectsModalLabel').text(`Projects - ${client} (${wing} > ${department} > ${post})`);
    $('#projectsContent').html('<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading projects...</div>');
    $('#projectsModal').modal('show');
    
    // Make AJAX request to get projects data
    $.ajax({
        url: '{{ route("admin.reports.client-wise.projects") }}',
        method: 'GET',
        data: {
            financial_year: $('select[name="financial_year"]').val(),
            date_from: $('input[name="date_from"]').val(),
            date_to: $('input[name="date_to"]').val(),
            client: client,
            wing_id: getSelectValueByName('wing_id', wing),
            department_id: getSelectValueByName('department_id', department),
            post_id: getSelectValueByName('post_id', post)
        },
        success: function(response) {
            if (response.success) {
                displayProjectsData(response.data);
            } else {
                $('#projectsContent').html('<div class="alert alert-danger">Error loading projects data</div>');
            }
        },
        error: function() {
            $('#projectsContent').html('<div class="alert alert-danger">Error loading projects data</div>');
        }
    });
}

// Function to show quotations popup
function showQuotationsPopup(client, wing, department, post) {
    $('#quotationsModalLabel').text(`Quotations - ${client} (${wing} > ${department} > ${post})`);
    $('#quotationsContent').html('<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading quotations...</div>');
    $('#quotationsModal').modal('show');
    
    // Debug: Log the parameters
    console.log('showQuotationsPopup called with:', {
        client: client,
        wing: wing,
        department: department,
        post: post
    });
    
    // Get the IDs from the select options
    var wingId = getSelectValueByName('wing_id', wing);
    var departmentId = getSelectValueByName('department_id', department);
    var postId = getSelectValueByName('post_id', post);
    
    console.log('Resolved IDs:', {
        wingId: wingId,
        departmentId: departmentId,
        postId: postId
    });
    
    // Make AJAX request to get quotations data
    $.ajax({
        url: '{{ route("admin.reports.client-wise.quotations") }}',
        method: 'GET',
        data: {
            financial_year: $('select[name="financial_year"]').val(),
            date_from: $('input[name="date_from"]').val(),
            date_to: $('input[name="date_to"]').val(),
            client: client,
            wing_id: wingId,
            department_id: departmentId,
            post_id: postId
        },
        success: function(response) {
            console.log('Quotations response:', response);
            if (response.success) {
                displayQuotationsData(response.data);
            } else {
                $('#quotationsContent').html('<div class="alert alert-danger">Error loading quotations data</div>');
            }
        },
        error: function(xhr, status, error) {
            console.log('Quotations error:', xhr.responseText);
            $('#quotationsContent').html('<div class="alert alert-danger">Error loading quotations data: ' + error + '</div>');
        }
    });
}

// Function to show invoices popup
function showInvoicesPopup(client, wing, department, post) {
    $('#invoicesModalLabel').text(`Invoices - ${client} (${wing} > ${department} > ${post})`);
    $('#invoicesContent').html('<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading invoices...</div>');
    $('#invoicesModal').modal('show');
    
    // Make AJAX request to get invoices data
    $.ajax({
        url: '{{ route("admin.reports.client-wise.invoices") }}',
        method: 'GET',
        data: {
            financial_year: $('select[name="financial_year"]').val(),
            date_from: $('input[name="date_from"]').val(),
            date_to: $('input[name="date_to"]').val(),
            client: client,
            wing_id: getSelectValueByName('wing_id', wing),
            department_id: getSelectValueByName('department_id', department),
            post_id: getSelectValueByName('post_id', post)
        },
        success: function(response) {
            console.log('Invoices response:', response);
            if (response.success) {
                displayInvoicesData(response.data);
            } else {
                $('#invoicesContent').html('<div class="alert alert-danger">Error loading invoices data</div>');
            }
        },
        error: function(xhr, status, error) {
            console.log('Invoices error:', xhr.responseText);
            $('#invoicesContent').html('<div class="alert alert-danger">Error loading invoices data: ' + error + '</div>');
        }
    });
}

// Helper function to get select value by name and text
function getSelectValueByName(selectName, textValue) {
    var select = $('select[name="' + selectName + '"]');
    var option = select.find('option:contains("' + textValue + '")').first();
    var value = option.val() || '';
    
    // Debug logging
    console.log('getSelectValueByName:', {
        selectName: selectName,
        textValue: textValue,
        foundValue: value,
        allOptions: select.find('option').map(function() { return $(this).text(); }).get()
    });
    
    return value;
}

// Function to display projects data
function displayProjectsData(projects) {
    if (projects.length === 0) {
        $('#projectsContent').html('<div class="alert alert-info">No projects found for the selected criteria.</div>');
        return;
    }

    var html = '<div class="table-responsive"><table class="table table-striped table-hover">';
    html += '<thead class="table-dark"><tr>';
    html += '<th>Project No</th><th>Project Name</th><th>Client</th><th>GST</th><th>Start Date</th><th>End Date</th><th>Value</th><th>Status</th>';
    html += '</tr></thead><tbody>';

    projects.forEach(function(project) {
        var statusBadge = project.status == 1 ? '<span class="badge bg-success">Completed</span>' : '<span class="badge bg-warning">Running</span>';
        html += '<tr>';
        html += '<td><strong>' + (project.project_no || 'N/A') + '</strong></td>';
        html += '<td>' + (project.project_name || 'N/A') + '</td>';
        html += '<td>' + (project.client || 'N/A') + '</td>';
        html += '<td>' + (project.gst || 'N/A') + '</td>';
        html += '<td>' + (project.start_date || 'N/A') + '</td>';
        html += '<td>' + (project.end_date || 'N/A') + '</td>';
        html += '<td><strong>₹' + number_format(project.project_value || 0) + '</strong></td>';
        html += '<td>' + statusBadge + '</td>';
        html += '</tr>';
    });

    html += '</tbody></table></div>';
    $('#projectsContent').html(html);
}

// Function to display quotations data
function displayQuotationsData(quotations) {
    if (quotations.length === 0) {
        $('#quotationsContent').html('<div class="alert alert-info">No quotations found for the selected criteria.</div>');
        return;
    }

    var html = '<div class="table-responsive"><table class="table table-striped table-hover">';
    html += '<thead class="table-dark"><tr>';
    html += '<th>Quotation No</th><th>Project No</th><th>Project Name</th><th>Client</th><th>Wing</th><th>Department</th><th>Post</th><th>Amount</th><th>Date</th><th>Status</th>';
    html += '</tr></thead><tbody>';

    quotations.forEach(function(quotation) {
        var statusBadge = quotation.authorized == 1 ? '<span class="badge bg-success">Authorized</span>' : '<span class="badge bg-warning">Pending</span>';
        html += '<tr>';
        html += '<td><strong>' + (quotation.quotation_no || 'N/A') + '</strong></td>';
        html += '<td>' + (quotation.project_no || 'N/A') + '</td>';
        html += '<td>' + (quotation.project_name || 'N/A') + '</td>';
        html += '<td>' + (quotation.client || 'N/A') + '</td>';
        html += '<td><span class="badge bg-warning text-dark">' + (quotation.wing_name || 'N/A') + '</span></td>';
        html += '<td><span class="badge bg-info">' + (quotation.department_name || 'N/A') + '</span></td>';
        html += '<td><span class="badge bg-primary">' + (quotation.post_name || 'N/A') + '</span></td>';
        html += '<td><strong>₹' + number_format(quotation.total_amount || 0) + '</strong></td>';
        html += '<td>' + (quotation.quotation_date || 'N/A') + '</td>';
        html += '<td>' + statusBadge + '</td>';
        html += '</tr>';
    });

    html += '</tbody></table></div>';
    $('#quotationsContent').html(html);
}

// Function to display invoices data
function displayInvoicesData(invoices) {
    if (invoices.length === 0) {
        $('#invoicesContent').html('<div class="alert alert-info">No invoices found for the selected criteria.</div>');
        return;
    }

    var html = '<div class="table-responsive"><table class="table table-striped table-hover">';
    html += '<thead class="table-dark"><tr>';
    html += '<th>Invoice No</th><th>Project No</th><th>Project Name</th><th>Client</th><th>Wing</th><th>Department</th><th>Post</th><th>Amount</th><th>Date</th>';
    html += '</tr></thead><tbody>';

    invoices.forEach(function(invoice) {
        html += '<tr>';
        html += '<td><strong>' + (invoice.invoice_no || 'N/A') + '</strong></td>';
        html += '<td>' + (invoice.project_no || 'N/A') + '</td>';
        html += '<td>' + (invoice.project_name || 'N/A') + '</td>';
        html += '<td>' + (invoice.client || 'N/A') + '</td>';
        html += '<td><span class="badge bg-warning text-dark">' + (invoice.wing_name || 'N/A') + '</span></td>';
        html += '<td><span class="badge bg-info">' + (invoice.department_name || 'N/A') + '</span></td>';
        html += '<td><span class="badge bg-primary">' + (invoice.post_name || 'N/A') + '</span></td>';
        html += '<td><strong>₹' + number_format(invoice.total_amount || 0) + '</strong></td>';
        html += '<td>' + (invoice.invoice_date || 'N/A') + '</td>';
        html += '</tr>';
    });

    html += '</tbody></table></div>';
    $('#invoicesContent').html(html);
}

// Helper function to format numbers
function number_format(number) {
    return new Intl.NumberFormat('en-IN').format(number);
}

// Function to show post holder details
function showPostHolderDetails(postId, postName) {
    console.log('Opening post holder modal for post ID:', postId, 'Post Name:', postName);
    
    $('#postHolderModalLabel').html(`<i class="fas fa-user-tie me-2"></i>Post Holder: ${postName}`);
    $('#postHolderContent').html('<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading post holder details...</div>');
    $('#postHolderModal').modal('show');
    
    $.ajax({
        url: '{{ route("admin.post-holder-details") }}',
        method: 'GET',
        data: { post_id: postId },
        success: function(response) {
            console.log('Post holder response:', response);
            if (response.success && response.data) {
                displayPostHolderDetails(response.data);
            } else {
                $('#postHolderContent').html(`
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        ${response.message || 'No active assignment found for this post'}
                    </div>
                `);
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading post holder details:', xhr);
            $('#postHolderContent').html(`
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    Error loading post holder details: ${error}
                </div>
            `);
        }
    });
}

// Function to display post holder details
function displayPostHolderDetails(data) {
    const post = data.post || {};
    const holder = data.current_holder || {};
    const location = data.location || {};
    const manager = data.manager || null;
    
    let html = `
        <div class="row">
            <div class="col-12 mb-3">
                <div class="card border-primary">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0"><i class="fas fa-briefcase me-2"></i>Post Information</h6>
                    </div>
                    <div class="card-body">
                        <p class="mb-1"><strong>Post Name:</strong> ${post.name || 'N/A'}</p>
                        ${post.description ? `<p class="mb-0"><strong>Description:</strong> ${post.description}</p>` : ''}
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-12 mb-3">
                <div class="card border-success">
                    <div class="card-header bg-success text-white">
                        <h6 class="mb-0"><i class="fas fa-user me-2"></i>Current Holder</h6>
                    </div>
                    <div class="card-body">
                        <p class="mb-1"><strong>Name:</strong> ${holder.name || 'N/A'}</p>
                        <p class="mb-1"><strong>Email:</strong> ${holder.email || 'N/A'}</p>
                        <p class="mb-1"><strong>Mobile:</strong> ${holder.mobile || 'N/A'}</p>
                        ${data.assignment_date ? `<p class="mb-0"><strong>Assigned Date:</strong> ${data.assignment_date}</p>` : ''}
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-12 mb-3">
                <div class="card border-info">
                    <div class="card-header bg-info text-white">
                        <h6 class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>Location</h6>
                    </div>
                    <div class="card-body">
                        <p class="mb-0"><strong>Location:</strong> ${location.name || 'N/A'}</p>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    if (manager) {
        html += `
            <div class="row">
                <div class="col-12">
                    <div class="card border-warning">
                        <div class="card-header bg-warning text-dark">
                            <h6 class="mb-0"><i class="fas fa-user-tie me-2"></i>Manager</h6>
                        </div>
                        <div class="card-body">
                            <p class="mb-1"><strong>Name:</strong> ${manager.name || 'N/A'}</p>
                            <p class="mb-1"><strong>Email:</strong> ${manager.email || 'N/A'}</p>
                            <p class="mb-0"><strong>Mobile:</strong> ${manager.mobile || 'N/A'}</p>
                        </div>
                    </div>
                </div>
            </div>
        `;
    } else {
        html += `
            <div class="row">
                <div class="col-12">
                    <div class="alert alert-secondary">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>No Manager Assigned</strong>
                    </div>
                </div>
            </div>
        `;
    }
    
    $('#postHolderContent').html(html);
}
</script>
@endpush
