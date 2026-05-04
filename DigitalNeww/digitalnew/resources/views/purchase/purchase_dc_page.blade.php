@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <!-- Search Form -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="mb-0">Purchase DC Filter</h6>
                <small class="badge bg-light text-dark">
                    Showing: {{ $currentFinancialYear }} 
                    <span class="text-success">(Current FY)</span>
                </small>
            </div>
            <form method="GET" action="{{ route('purchase.dc.filter') }}">
                <div class="d-flex flex-wrap align-items-center">
                    <!-- Financial Year -->
                    <select class="form-select me-2 mb-2" style="width: 140px;" name="financial_year">
                        <option value="">Financial Year</option>
                        @foreach($financialYears as $year)
                            <option value="{{ $year }}" {{ request('financial_year') == $year ? 'selected' : '' }}>{{ $year }}</option>
                        @endforeach
                    </select>

                    <!-- Company Name -->
                    <input class="form-control me-2 mb-2" style="width: 200px;" list="companyList" name="company_name" value="{{ request('company_name') }}" placeholder="Company Name">
                    <datalist id="companyList">
                        @foreach($companies as $company)
                            <option value="{{ $company }}">
                        @endforeach
                    </datalist>

                    <!-- Project Name -->
                    <input class="form-control me-2 mb-2" style="width: 200px;" list="projectList" name="project_name" value="{{ request('project_name') }}" placeholder="Project Name">
                    <datalist id="projectList">
                        @foreach($projects as $project)
                            <option value="{{ $project }}">
                        @endforeach
                    </datalist>

                    <!-- Date From -->
                    <input class="form-control me-2 mb-2" style="width: 140px;" type="date" name="date_from" value="{{ request('date_from') }}" placeholder="From Date">
                    <span class="me-2 mb-2">To</span>
                    
                    <!-- Date To -->
                    <input class="form-control me-2 mb-2" style="width: 140px;" type="date" name="date_to" value="{{ request('date_to') }}" placeholder="To Date">

                    <!-- Search Button -->
                    <button type="submit" class="btn btn-success mb-2">SEARCH</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0">Consumption Data</h6>
                <div>
                    <a href="{{ route('purchase.dc.total-created') }}" class="btn btn-info btn-sm me-2">
                        <i class="fas fa-list"></i> View All Created DCs
                    </a>
                    <button type="button" class="btn btn-primary" id="viewInDraftBtn" disabled>
                        <i class="fas fa-eye"></i> View in Draft
                    </button>
                </div>
            </div>
            
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover" id="consumptionTable">
                    <thead class="table-dark">
                        <tr>
                            <th width="50">
                                <!-- <input type="checkbox" id="selectAll" class="form-check-input"> -->
                            </th>
                            <th>Company Name</th>
                            <th>Project Name</th>
                            <th>Project No</th>
                            <!-- <th>Invoice No</th> -->
                            <th>Description</th>
                            <th>Date</th>
                            <th>Wing</th>
                            <th>Department</th>
                            <th>Post</th>
                            <th>Created By</th>
                            <th>HSN Code</th>
                            <th>Rate</th>
                            <th>Quantity</th>
                            <th>Amount</th>
                            <th>DC Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($consumptionData as $item)
                            @php
                                // Get project data for this consumption item
                                $project = \App\Models\AddProject::with(['assignedWing', 'assignedDepartment', 'post'])
                                    ->where('project_no', $item->project_no)
                                    ->first();
                            @endphp
                            <tr>
                                <td>
                                    @if($item->dc_status == 1)
                                        <input type="checkbox" class="form-check-input row-checkbox" value="{{ $item->id }}" disabled title="Already created as DC">
                                    @else
                                        <input type="checkbox" class="form-check-input row-checkbox" value="{{ $item->id }}">
                                    @endif
                                </td>
                                <td>{{ $item->company_name }}</td>
                                <td>{{ $item->project_name }}</td>
                                <td>{{ $item->project_no }}</td>
                                <!-- <td>{{ $item->invoice_no ?? '-' }}</td> -->
                                <td>{{ $item->description }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->date)->format('d-m-Y') }}</td>
                                <td>
                                    @if($project && $project->assignedWing)
                                        <span class="badge bg-info">{{ $project->assignedWing->name }}</span>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    @if($project && $project->assignedDepartment)
                                        <span class="badge bg-secondary">{{ $project->assignedDepartment->name }}</span>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    @if($project && $project->post)
                                        <span class="badge bg-primary">{{ $project->post->user }}</span>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    @if($item->created_by)
                                        <span class="text-success">
                                            <i class="fas fa-user"></i> {{ Auth::user()->name }}
                                        </span>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>

                                <td>{{ $item->hsn_code }}</td>
                                <td class="text-end">₹{{ number_format($item->rate, 2) }}</td>
                                <td class="text-end">{{ number_format($item->quantity, 2) }}</td>
                                <td class="text-end">₹{{ number_format($item->amount, 2) }}</td>
                                <td class="text-center">
                                    @if($item->dc_status == 1)
                                        <span class="badge bg-success">Created</span>
                                    @else
                                        <span class="badge bg-warning">Available</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="15" class="text-center">No consumption data found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Hidden form for View in Draft functionality -->
<form id="viewInDraftForm" method="POST" action="{{ route('purchase.dc.view-draft') }}" style="display: none;">
    @csrf
    <input type="hidden" name="selected_items" id="selectedItems">
</form>
@endsection

@section('scripts')
<style>
/* Ensure checkboxes are properly aligned */
.table td:first-child {
    text-align: center;
    vertical-align: middle;
}

/* DataTable horizontal scrolling */
.table-responsive {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

/* Ensure table has proper width for horizontal scrolling */
#consumptionTable {
    min-width: 1600px;
    width: 100%;
}

/* DataTable wrapper styling */
.dataTables_wrapper {
    overflow-x: auto;
}

.dataTables_scrollHead {
    overflow-x: auto;
}

.dataTables_scrollBody {
    overflow-x: auto;
}

/* Style for disabled button */
#viewInDraftBtn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

/* Style for selected rows */
.table tbody tr.selected {
    background-color: #e3f2fd;
}

/* Style for disabled checkboxes only */
.form-check-input:disabled {
    cursor: not-allowed;
    opacity: 1;
    background-color: #28a745 !important;
    border-color: #28a745 !important;
    color: white !important;
}

.form-check-input:disabled:checked {
    background-color: #28a745 !important;
    border-color: #28a745 !important;
    color: white !important;
}

.form-check-input:disabled:focus {
    box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25) !important;
}

/* Ensure proper spacing for action buttons */
.table td:last-child {
    white-space: nowrap;
}

/* Badge styling */
.badge {
    font-size: 0.75rem;
    padding: 0.375rem 0.75rem;
}

.bg-success {
    background-color: #28a745 !important;
}

.bg-warning {
    background-color: #ffc107 !important;
    color: #000 !important;
}

/* Table header styling for horizontal scroll */
.table thead th {
    white-space: nowrap;
    position: sticky;
    top: 0;
    background-color: #343a40;
    z-index: 10;
}

/* Ensure proper table layout */
.table {
    table-layout: fixed;
    width: 100%;
}

/* Column specific styling */
.table td:nth-child(1) { width: 50px; } /* Checkbox */
.table td:nth-child(2) { width: 150px; } /* Company Name */
.table td:nth-child(3) { width: 150px; } /* Project Name */
.table td:nth-child(4) { width: 100px; } /* Project No */
.table td:nth-child(5) { width: 120px; } /* Invoice No */
.table td:nth-child(6) { width: 100px; } /* Date */
.table td:nth-child(7) { width: 120px; } /* Wing */
.table td:nth-child(8) { width: 120px; } /* Department */
.table td:nth-child(9) { width: 120px; } /* Post */
.table td:nth-child(10) { width: 120px; } /* Created By */
.table td:nth-child(11) { width: 100px; } /* HSN Code */
.table td:nth-child(12) { width: 100px; } /* Rate */
.table td:nth-child(13) { width: 100px; } /* Quantity */
.table td:nth-child(14) { width: 100px; } /* Amount */
.table td:nth-child(15) { width: 100px; } /* DC Status */
</style>

<script>
$(document).ready(function() {
    // Initialize DataTable
    $('#consumptionTable').DataTable({
        responsive: false, // Disable responsive to show all columns
        scrollX: true, // Enable horizontal scrolling
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        order: [[5, 'desc']], // Sort by date descending by default
        columnDefs: [
            {
                targets: [0], // Checkbox column
                orderable: false,
                searchable: false,
                className: 'text-center',
                width: '50px'
            },
            {
                targets: [1], // Company Name column
                width: '150px'
            },
            {
                targets: [2], // Project Name column
                width: '150px'
            },
            {
                targets: [3], // Project No column
                width: '100px'
            },
            {
                targets: [4], // Invoice No column
                width: '120px'
            },
            {
                targets: [5], // Date column
                type: 'date',
                width: '100px',
                render: function(data, type, row) {
                    if (type === 'sort' || type === 'type') {
                        // Convert DD-MM-YYYY to YYYY-MM-DD for proper sorting
                        const parts = data.split('-');
                        if (parts.length === 3) {
                            return parts[2] + '-' + parts[1] + '-' + parts[0];
                        }
                    }
                    return data; // Return original format for display
                }
            },
            {
                targets: [6, 7, 8, 9], // Wing, Department, Post, Created By columns
                orderable: false,
                searchable: false,
                width: '120px'
            },
            {
                targets: [10], // HSN Code column
                width: '100px'
            },
            {
                targets: [11, 12, 13], // Rate, Quantity, Amount columns
                className: 'text-end',
                width: '100px'
            },
            {
                targets: [14], // DC Status column
                orderable: false,
                className: 'text-center',
                width: '100px'
            }
        ],
        language: {
            search: "Search consumption data:",
            lengthMenu: "Show _MENU_ entries per page",
            info: "Showing _START_ to _END_ of _TOTAL_ entries",
            infoEmpty: "No entries found",
            infoFiltered: "(filtered from _MAX_ total entries)",
            paginate: {
                first: "First",
                last: "Last",
                next: "Next",
                previous: "Previous"
            },
            emptyTable: "No consumption data available"
        },
        dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
             '<"row"<"col-sm-12"tr>>' +
             '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        initComplete: function() {
            // Add custom styling to search box
            $('.dataTables_filter input').addClass('form-control form-control-sm');
            $('.dataTables_length select').addClass('form-select form-select-sm');
            
            // Ensure all columns are visible
            this.api().columns().visible(true);
            
            // Force table to redraw with proper column widths
            this.api().draw();
        }
    });

    // Select All functionality
    $('#selectAll').on('change', function() {
        const isChecked = $(this).is(':checked');
        $('.row-checkbox:not(:disabled)').prop('checked', isChecked);
        updateViewInDraftButton();
        updateRowSelection();
    });

    // Individual checkbox change
    $(document).on('change', '.row-checkbox', function() {
        updateSelectAllCheckbox();
        updateViewInDraftButton();
        updateRowSelection();
    });

    // View in Draft button click
    $('#viewInDraftBtn').on('click', function() {
        const selectedIds = $('.row-checkbox:checked').map(function() {
            return $(this).val();
        }).get();

        if (selectedIds.length === 0) {
            alert('Please select at least one item to view in draft.');
            return;
        }

        // Set selected items in hidden form
        $('#selectedItems').val(JSON.stringify(selectedIds));
        
        // Submit form
        $('#viewInDraftForm').submit();
    });

    // Function to update Select All checkbox
    function updateSelectAllCheckbox() {
        const totalCheckboxes = $('.row-checkbox:not(:disabled)').length;
        const checkedCheckboxes = $('.row-checkbox:checked').length;
        
        if (checkedCheckboxes === 0) {
            $('#selectAll').prop('indeterminate', false).prop('checked', false);
        } else if (checkedCheckboxes === totalCheckboxes) {
            $('#selectAll').prop('indeterminate', false).prop('checked', true);
        } else {
            $('#selectAll').prop('indeterminate', true);
        }
    }

    // Function to update View in Draft button state
    function updateViewInDraftButton() {
        const checkedCount = $('.row-checkbox:checked').length;
        const button = $('#viewInDraftBtn');
        
        if (checkedCount > 0) {
            button.prop('disabled', false);
            button.html(`<i class="fas fa-eye"></i> View in Draft (${checkedCount})`);
        } else {
            button.prop('disabled', true);
            button.html('<i class="fas fa-eye"></i> View in Draft');
        }
    }

    // Function to update row selection visual feedback
    function updateRowSelection() {
        $('.row-checkbox').each(function() {
            const row = $(this).closest('tr');
            if ($(this).is(':checked')) {
                row.addClass('selected');
            } else {
                row.removeClass('selected');
            }
        });
    }

    // Handle window resize to ensure proper table display
    $(window).on('resize', function() {
        $('#consumptionTable').DataTable().columns.adjust();
    });

});
</script>

@if(session('success'))
<script>
    $(document).ready(function() {
        toastr.success('{{ session("success") }}');
    });
</script>
@endif

@if(session('error'))
<script>
    $(document).ready(function() {
        toastr.error('{{ session("error") }}');
    });
</script>
@endif
@endsection
