@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <!-- Header -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-list"></i> All Created Delivery Challans - {{ $selectedFinancialYear }}-{{ $selectedFinancialYear + 1 }}
            </h5>
            <div>
                <a href="{{ route('purchase.dc.index') }}" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-arrow-left"></i> Back to DC Management
                </a>
            </div>
        </div>
    </div>

    <!-- Financial Year Filter -->
    <div class="card mb-4">
        <div class="card-header bg-info text-white">
            <h6 class="mb-0"><i class="fas fa-filter"></i> Filter by Financial Year</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('purchase.dc.total-created') }}" id="financialYearForm">
                <div class="row align-items-end">
                    <div class="col-md-4">
                        <label for="financial_year" class="form-label">Select Financial Year:</label>
                        <select name="financial_year" id="financial_year" class="form-select" onchange="this.form.submit()">
                            @foreach($availableFinancialYears as $year)
                                <option value="{{ $year }}" {{ $year == $selectedFinancialYear ? 'selected' : '' }}>
                                    {{ $year }}-{{ $year + 1 }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Filter DCs
                        </button>
                        <a href="{{ route('purchase.dc.total-created') }}" class="btn btn-secondary">
                            <i class="fas fa-refresh"></i> Reset
                        </a>
                    </div>
                    <div class="col-md-4 text-end">
                        <small class="text-muted">
                            Showing DCs for Financial Year: <strong>{{ $selectedFinancialYear }}-{{ $selectedFinancialYear + 1 }}</strong>
                        </small>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- DC List Table -->
    <div class="card">
        <div class="card-header bg-info text-white">
            <h6 class="mb-0"><i class="fas fa-table"></i> Delivery Challan Records</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="dcTable" class="table table-bordered table-striped table-hover table-sm">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center">S.No</th>
                            <th class="text-center">DC Number</th>
                            <th class="text-center">Created Date</th>
                            <th class="text-end">Sub Total</th>
                            <th class="text-end">CGST</th>
                            <th class="text-end">SGST</th>
                            <th class="text-end">IGST</th>
                            <th class="text-end">Grand Total</th>
                            <th class="text-center">File Upload</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($totalDcs as $index => $dc)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="text-center fw-bold text-primary">{{ $dc->dc_number }}</td>
                                <td class="text-center">{{ \Carbon\Carbon::parse($dc->created_date)->format('d/m/Y') }}</td>
                                <td class="text-end">₹{{ number_format($dc->grand_amount, 2) }}</td>
                                <td class="text-end">₹{{ number_format($dc->grand_cgst, 2) }}</td>
                                <td class="text-end">₹{{ number_format($dc->grand_sgst, 2) }}</td>
                                <td class="text-end">₹{{ number_format($dc->grand_igst, 2) }}</td>
                                <td class="text-end fw-bold text-success">₹{{ number_format($dc->grand_total, 2) }}</td>
                                <td class="text-center">
                                    <div class="upload-section-compact">
                                        @if($dc->file_name)
                                            <div class="file-info-compact">
                                                <small class="text-success d-block mb-1" style="font-size: 0.7rem;">
                                                    <i class="fas fa-file"></i> {{ Str::limit($dc->file_name, 15) }}
                                                </small>
                                                <a href="{{ Storage::url('dc/' . $dc->file_name) }}" 
                                                   target="_blank" 
                                                   class="btn btn-xs btn-outline-primary" 
                                                   title="View File">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </div>
                                        @else
                                            <div class="no-file-compact">
                                                <small class="text-muted d-block mb-1" style="font-size: 0.7rem;">No file</small>
                                            </div>
                                        @endif
                                        <div class="upload-controls-compact">
                                            <input type="file" 
                                                   id="file-upload-{{ $dc->id }}" 
                                                   class="form-control form-control-sm d-none" 
                                                   accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                                                   data-dc-id="{{ $dc->id }}">
                                            <button type="button" 
                                                    class="btn btn-xs btn-outline-success upload-btn" 
                                                    data-dc-id="{{ $dc->id }}"
                                                    title="Upload File">
                                                <i class="fas fa-upload"></i>
                                            </button>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('purchase.dc.print', $dc->id) }}" 
                                       class="btn btn-primary btn-xs" 
                                       target="_blank"
                                       title="Print DC">
                                        <i class="fas fa-print"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Summary Card -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0"><i class="fas fa-chart-bar"></i> Financial Year Summary - {{ $selectedFinancialYear }}-{{ $selectedFinancialYear + 1 }}</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="text-center">
                                <h4 class="text-primary">{{ $totalDcs->count() }}</h4>
                                <p class="mb-0">Total DCs Created</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h4 class="text-success">₹{{ number_format($totalDcs->sum('grand_amount'), 2) }}</h4>
                                <p class="mb-0">Total Sub Amount</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h4 class="text-info">₹{{ number_format($totalDcs->sum('grand_cgst') + $totalDcs->sum('grand_sgst') + $totalDcs->sum('grand_igst'), 2) }}</h4>
                                <p class="mb-0">Total GST</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h4 class="text-warning">₹{{ number_format($totalDcs->sum('grand_total'), 2) }}</h4>
                                <p class="mb-0">Grand Total</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<!-- DataTables CSS and JS -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
<script type="text/javascript" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>

<style>
.table th {
    background-color: #343a40 !important;
    color: white !important;
    font-weight: 600;
    vertical-align: middle;
}

.table td {
    vertical-align: middle;
}

.fw-bold {
    font-weight: 700 !important;
}

.text-primary {
    color: #007bff !important;
}

.text-success {
    color: #28a745 !important;
}

.text-info {
    color: #17a2b8 !important;
}

.text-warning {
    color: #ffc107 !important;
}

.btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.875rem;
}

/* DataTable styling */
.dataTables_wrapper .dataTables_length,
.dataTables_wrapper .dataTables_filter,
.dataTables_wrapper .dataTables_info,
.dataTables_wrapper .dataTables_processing,
.dataTables_wrapper .dataTables_paginate {
    color: #333;
}

.dataTables_wrapper .dataTables_paginate .paginate_button {
    padding: 0.5rem 0.75rem;
    margin-left: 2px;
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
}

.dataTables_wrapper .dataTables_paginate .paginate_button.current {
    background: #007bff;
    color: white !important;
    border-color: #007bff;
}

.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
    background: #e9ecef;
    border-color: #adb5bd;
}

/* Compact upload section styling */
.upload-section-compact {
    min-width: 80px;
    max-width: 100px;
}

.file-info-compact {
    margin-bottom: 3px;
}

.file-info-compact small {
    font-size: 0.7rem;
    word-break: break-all;
    line-height: 1.2;
}

.upload-controls-compact {
    margin-top: 3px;
}

.btn-xs {
    padding: 0.15rem 0.3rem;
    font-size: 0.65rem;
    line-height: 1.2;
}

.btn-sm {
    padding: 0.2rem 0.4rem;
    font-size: 0.7rem;
}

/* Table optimization for no-scroll layout */
.table-sm th,
.table-sm td {
    padding: 0.3rem 0.4rem;
    font-size: 0.8rem;
}

.table-sm th {
    font-size: 0.75rem;
    font-weight: 600;
}

/* Responsive table */
@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.8rem;
    }
    
    .btn-xs {
        padding: 0.1rem 0.25rem;
        font-size: 0.6rem;
    }
    
    .btn-sm {
        padding: 0.15rem 0.3rem;
        font-size: 0.65rem;
    }
    
    .upload-section-compact {
        min-width: 70px;
        max-width: 80px;
    }
    
    .table-sm th,
    .table-sm td {
        padding: 0.25rem 0.3rem;
        font-size: 0.75rem;
    }
}
</style>

<script>
$(document).ready(function() {
    // Add custom sorting function for DC numbers
    $.fn.dataTable.ext.type.order['dc-number-pre'] = function(data) {
        // Extract the numeric part after the hyphen
        const match = data.match(/DEE\d{4}-(\d+)/);
        return match ? parseInt(match[1], 10) : 0;
    };

    // Initialize DataTable
    $('#dcTable').DataTable({
        "pageLength": 25,
        "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        "order": [[1, "desc"]], // Sort by DC Number descending
        "columnDefs": [
            { "orderable": false, "targets": [8, 9] }, // Disable sorting on File Upload and Action columns
            { "className": "text-center", "targets": [0, 1, 2, 8, 9] }, // Center align specific columns
            { "className": "text-end", "targets": [3, 4, 5, 6, 7] }, // Right align numeric columns
            { "width": "5%", "targets": [0] }, // S.No column
            { "width": "12%", "targets": [1] }, // DC Number column
            { "width": "10%", "targets": [2] }, // Created Date column
            { "width": "9%", "targets": [3, 4, 5, 6] }, // Amount columns
            { "width": "11%", "targets": [7] }, // Grand Total column
            { "width": "12%", "targets": [8] }, // File Upload column
            { "width": "8%", "targets": [9] }, // Action column
            { "type": "dc-number", "targets": [1] } // Apply custom DC number sorting to column 1
        ],
        "language": {
            "search": "Search DCs:",
            "lengthMenu": "Show _MENU_ DCs per page",
            "info": "Showing _START_ to _END_ of _TOTAL_ DCs",
            "infoEmpty": "No DCs found",
            "infoFiltered": "(filtered from _MAX_ total DCs)",
            "paginate": {
                "first": "First",
                "last": "Last",
                "next": "Next",
                "previous": "Previous"
            },
            "emptyTable": "No DCs created for this financial year"
        },
        "dom": '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
               '<"row"<"col-sm-12"tr>>' +
               '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        "responsive": false,
        "scrollX": false,
        "autoWidth": false
    });

    // Add click event for table rows (optional - for future enhancements)
    $('#dcTable tbody tr').on('click', function() {
        // You can add row click functionality here if needed
        // For example, highlight the row or show details
    });

    console.log('DC List page loaded with {{ $totalDcs->count() }} DCs for FY {{ $selectedFinancialYear }}-{{ $selectedFinancialYear + 1 }}');
    
    // Add event listeners for upload buttons
    $('.upload-btn').on('click', function() {
        const dcId = $(this).data('dc-id');
        $('#file-upload-' + dcId).click();
    });
    
    // Add event listeners for file inputs
    $('input[type="file"]').on('change', function() {
        const dcId = $(this).data('dc-id');
        uploadFile(dcId);
    });
});

// File upload function
function uploadFile(dcId) {
    const fileInput = document.getElementById('file-upload-' + dcId);
    const file = fileInput.files[0];
    
    if (!file) {
        return;
    }
    
    // Validate file size (10MB max)
    if (file.size > 10 * 1024 * 1024) {
        alert('File size must be less than 10MB');
        return;
    }
    
    // Validate file type
    const allowedTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'image/jpeg', 'image/jpg', 'image/png'];
    if (!allowedTypes.includes(file.type)) {
        alert('Please upload only PDF, DOC, DOCX, JPG, JPEG, or PNG files');
        return;
    }
    
    // Create FormData
    const formData = new FormData();
    formData.append('file', file);
    formData.append('_token', '{{ csrf_token() }}');
    
    // Show loading state
    const uploadBtn = fileInput.nextElementSibling;
    const originalText = uploadBtn.innerHTML;
    uploadBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Uploading...';
    uploadBtn.disabled = true;
    
    // Upload file
    fetch('{{ route("purchase.dc.upload-file", ":id") }}'.replace(':id', dcId), {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Reload the page to show updated file info
            location.reload();
        } else {
            alert('Error: ' + data.message);
            uploadBtn.innerHTML = originalText;
            uploadBtn.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error uploading file. Please try again.');
        uploadBtn.innerHTML = originalText;
        uploadBtn.disabled = false;
    });
}
</script>
@endsection
