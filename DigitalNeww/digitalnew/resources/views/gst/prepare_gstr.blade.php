@extends('layouts.app')

@section('content')
<!-- Alert Messages -->
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-triangle me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-1 text-primary">
                        <i class="fas fa-file-invoice me-2"></i>GSTR Preparation
                    </h2>
                    <p class="text-muted mb-0">Select invoices and prepare GSTR reports</p>
                </div>
                <div class="text-end">
                    <span class="badge bg-info fs-6">{{ count($invoices) }} Invoices Found</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-gradient-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-filter me-2"></i>Filter Options
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Filter Form -->
                    <form method="GET" id="filterForm">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-receipt me-1 text-primary"></i>GST Type
                                </label>
                                <select class="form-select form-select-lg" name="gst_type" id="gst-type-select" onchange="submitFilter()">
                                    <option value="">All GST Types</option>
                                    <option value="GST" {{ $selectedGstType == 'GST' ? 'selected' : '' }}>GST</option>
                                    <option value="NON GST" {{ $selectedGstType == 'NON GST' ? 'selected' : '' }}>NON GST</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-calendar-alt me-1 text-primary"></i>Financial Year
                                </label>
                                <select class="form-select form-select-lg" name="financial_year" id="financial-year-select" onchange="submitFilter()">
                                    @foreach($financialYears as $year)
                                        <option value="{{ $year }}" {{ $year == $selectedFinancialYear ? 'selected' : '' }}>{{ $year }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-clock me-1 text-primary"></i>Quarter
                                </label>
                               
                                <select id="choices" name="quarter" class="form-select form-select-lg">
                                    <option value="quarter1" {{ in_array('quarter1', $completedQuarters) ? 'disabled' : '' }}>
                                        Quarter 1 (Apr-Jun)
                                        @if(in_array('quarter1', $completedQuarters)) - ✅ Filed @else - Available @endif
                                    </option>
                                    <option value="quarter2" {{ in_array('quarter2', $completedQuarters) ? 'disabled' : '' }}>
                                        Quarter 2 (Jul-Sep)
                                        @if(in_array('quarter2', $completedQuarters)) - ✅ Filed @else - Available @endif
                                    </option>
                                    <option value="quarter3" {{ in_array('quarter3', $completedQuarters) ? 'disabled' : '' }}>
                                        Quarter 3 (Oct-Dec)
                                        @if(in_array('quarter3', $completedQuarters)) - ✅ Filed @else - Available @endif
                                    </option>
                                    <option value="quarter4" {{ in_array('quarter4', $completedQuarters) ? 'disabled' : '' }}>
                                        Quarter 4 (Jan-Mar)
                                        @if(in_array('quarter4', $completedQuarters)) - ✅ Filed @else - Available @endif
                                    </option>
                                    <option value="April" {{ in_array('April', $disabledMonths) ? 'disabled' : '' }}>
                                        April
                                        @if(in_array('April', $disabledMonths)) - ✅ Filed @endif
                                    </option>
                                    <option value="May" {{ in_array('May', $disabledMonths) ? 'disabled' : '' }}>
                                        May
                                        @if(in_array('May', $disabledMonths)) - ✅ Filed @endif
                                    </option>
                                    <option value="June" {{ in_array('June', $disabledMonths) ? 'disabled' : '' }}>
                                        June
                                        @if(in_array('June', $disabledMonths)) - ✅ Filed @endif
                                    </option>
                                    <option value="July" {{ in_array('July', $disabledMonths) ? 'disabled' : '' }}>
                                        July
                                        @if(in_array('July', $disabledMonths)) - ✅ Filed @endif
                                    </option>
                                    <option value="August" {{ in_array('August', $disabledMonths) ? 'disabled' : '' }}>
                                        August
                                        @if(in_array('August', $disabledMonths)) - ✅ Filed @endif
                                    </option>
                                    <option value="September" {{ in_array('September', $disabledMonths) ? 'disabled' : '' }}>
                                        September
                                        @if(in_array('September', $disabledMonths)) - ✅ Filed @endif
                                    </option>
                                    <option value="October" {{ in_array('October', $disabledMonths) ? 'disabled' : '' }}>
                                        October
                                        @if(in_array('October', $disabledMonths)) - ✅ Filed @endif
                                    </option>
                                    <option value="November" {{ in_array('November', $disabledMonths) ? 'disabled' : '' }}>
                                        November
                                        @if(in_array('November', $disabledMonths)) - ✅ Filed @endif
                                    </option>
                                    <option value="December" {{ in_array('December', $disabledMonths) ? 'disabled' : '' }}>
                                        December
                                        @if(in_array('December', $disabledMonths)) - ✅ Filed @endif
                                    </option>
                                    <option value="January" {{ in_array('January', $disabledMonths) ? 'disabled' : '' }}>
                                        January
                                        @if(in_array('January', $disabledMonths)) - ✅ Filed @endif
                                    </option>
                                    <option value="February" {{ in_array('February', $disabledMonths) ? 'disabled' : '' }}>
                                        February
                                        @if(in_array('February', $disabledMonths)) - ✅ Filed @endif
                                    </option>
                                    <option value="March" {{ in_array('March', $disabledMonths) ? 'disabled' : '' }}>
                                        March
                                        @if(in_array('March', $disabledMonths)) - ✅ Filed @endif
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <button type="button" class="btn btn-outline-primary btn-lg w-100" onclick="clearFilters()">
                                    <i class="fas fa-undo me-2"></i>Clear Filters
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Hidden Draft Form -->
                    <form method="post" id="myForm" action="{{ route('gstr.draft') }}" enctype="multipart/form-data" style="display: none;">
                        @csrf
                        <input type="hidden" name="gst_type" id="draft-gst-type">
                        <input type="hidden" name="financial_year" id="draft-financial-year">
                        <input type="hidden" name="quarter" id="draft-quarter">
                        <input type="hidden" name="selectedRows" id="selectedRows">
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Invoices Table -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 text-dark">
                            <i class="fas fa-list me-2 text-primary"></i>Invoice List
                        </h5>
                        <div class="d-flex align-items-center">
                            <span class="badge bg-success me-2" id="selectedCount">0 Selected</span>
                            <button type="button" id="btnId" disabled class="btn btn-primary btn-lg">
                                <i class="fas fa-file-alt me-2"></i>Create Draft
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-center">
                                        <input type="checkbox" id="selectAll" class="form-check-input" onchange="toggleAll(this)">
                                    </th>
                                    <th>Client Name</th>
                                    <th>Invoice No</th>
                                    <th>Invoice Date</th>
                                    <th class="text-end">Amount</th>
                                    <th class="text-end">GST Amount</th>
                                    <th class="text-end">Total Amount</th>
                                    <th class="text-end">Pay Amount</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody id="tbody">
                                @forelse($invoices as $invoice)
                                <tr class="invoice-row">
                                    <td class="text-center">
                                        @if($invoice->gstr_financial_year != null && $invoice->gstr_financial_year != 0)
                                            <input type="checkbox" class="form-check-input checkbox_row" 
                                                   id="checkbox_{{ $invoice->invoice_no }}" 
                                                   disabled>
                                        @else
                                            <input type="checkbox" class="form-check-input checkbox_row" 
                                                   id="checkbox_{{ $invoice->invoice_no }}" 
                                                   onchange="handleChange(this)"
                                                   @if($invoice->pay_amount == $invoice->total_amount) checked @endif>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-2">
                                                <i class="fas fa-building text-white"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0">{{ $invoice->company_name }}</h6>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $invoice->invoice_no }}</span>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d M Y') }}</td>
                                    <td class="text-end fw-bold">₹{{ number_format($invoice->amount, 2) }}</td>
                                    <td class="text-end fw-bold text-success">₹{{ number_format($invoice->gst_amount, 2) }}</td>
                                    <td class="text-end fw-bold text-primary">₹{{ number_format($invoice->total_amount, 2) }}</td>
                                    <td class="text-end fw-bold text-warning">₹{{ number_format($invoice->pay_amount ?? 0, 2) }}</td>
                                    <td class="text-center">
                                        @if($invoice->gstr_financial_year != null && $invoice->gstr_financial_year != 0)
                                            <span class="badge bg-success">
                                                <i class="fas fa-check me-1"></i>GSTR Done
                                            </span>
                                        @elseif($invoice->pay_amount == $invoice->total_amount)
                                            <span class="badge bg-warning">
                                                <i class="fas fa-money-bill-wave me-1"></i>Paid
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="fas fa-clock me-1"></i>Pending
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('invoice.print', $invoice->invoice_no) }}" 
                                           class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-eye me-1"></i>View
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="10" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="fas fa-inbox fa-3x mb-3"></i>
                                            <h5>No invoices found</h5>
                                            <p>Try adjusting your filter criteria</p>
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// Function to handle click event on Draft button
document.getElementById('btnId').addEventListener('click', function () {
    var selectedRows = [];
    var checkboxes = document.getElementsByClassName('checkbox_row');

    // Loop through checkboxes to collect selected rows
    for (var i = 0; i < checkboxes.length; i++) {
        if (checkboxes[i].checked) {
            selectedRows.push(checkboxes[i].id.split('_')[1]); // Assuming checkbox IDs are in format checkbox_[id]
        }
    }

    console.log('Selected rows:', selectedRows);
    console.log('Form action:', document.getElementById('myForm').action);

    // Check if any rows are selected
    if (selectedRows.length === 0) {
        alert('Please select at least one invoice');
        return;
    }

    // Validate quarter/month selection before proceeding
    var quarterSelect = document.getElementById('choices');
    var selectedOption = quarterSelect.options[quarterSelect.selectedIndex];
    
    if (selectedOption.disabled) {
        alert('This quarter/month has already been filed or is not available. Please select another option.');
        return;
    }

    // Sync values from filter form to draft form
    // GST type will be determined dynamically from selected invoices
    document.getElementById('draft-gst-type').value = document.getElementById('gst-type-select').value;
    document.getElementById('draft-financial-year').value = document.getElementById('financial-year-select').value;
    document.getElementById('draft-quarter').value = document.getElementById('choices').value;
    document.getElementById('selectedRows').value = JSON.stringify(selectedRows);

    // Submit the form directly without confirmation
    document.getElementById('myForm').submit();
});

function handleChange(checkBox){
    console.log("inside checked");
    updateSelectedCount();
    updateDraftButton();
}

// Function to submit filter form
function submitFilter() {
    document.getElementById('filterForm').submit();
}

// Function to clear all filters
function clearFilters() {
    document.getElementById('gst-type-select').value = '';
    document.getElementById('financial-year-select').value = '';
    document.getElementById('choices').value = 'quarter1';
    document.getElementById('filterForm').submit();
}

// Function to toggle all checkboxes
function toggleAll(selectAllCheckbox) {
    var checkboxes = document.getElementsByClassName('checkbox_row');
    for (var i = 0; i < checkboxes.length; i++) {
        if (!checkboxes[i].disabled) {
            checkboxes[i].checked = selectAllCheckbox.checked;
        }
    }
    updateSelectedCount();
    updateDraftButton();
}

// Function to update selected count
function updateSelectedCount() {
    var checkboxes = document.getElementsByClassName('checkbox_row');
    var count = 0;
    for (var i = 0; i < checkboxes.length; i++) {
        if (checkboxes[i].checked) {
            count++;
        }
    }
    document.getElementById('selectedCount').textContent = count + ' Selected';
}

// Function to update draft button state
function updateDraftButton() {
    var checkboxes = document.getElementsByClassName('checkbox_row');
    var anyChecked = false;
    for (var i = 0; i < checkboxes.length; i++) {
        if (checkboxes[i].checked) {
            anyChecked = true;
            break;
        }
    }
    document.getElementById("btnId").disabled = !anyChecked;
}

// Check if any checkbox is initially checked and enable button accordingly
document.addEventListener('DOMContentLoaded', function() {
    updateSelectedCount();
    updateDraftButton();
});
</script>

<style>
/* Custom Styles for Beautiful GSTR Page */
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.avatar-sm {
    width: 40px;
    height: 40px;
}

.invoice-row:hover {
    background-color: #f8f9fa;
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

.table-hover tbody tr:hover {
    background-color: #f8f9fa;
}

.card {
    border-radius: 15px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

.card:hover {
    box-shadow: 0 8px 30px rgba(0,0,0,0.15);
}

.btn {
    border-radius: 10px;
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

.form-select {
    border-radius: 10px;
    border: 2px solid #e9ecef;
    transition: all 0.3s ease;
}

.form-select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

/* Disabled option styling */
.form-select option:disabled {
    background-color: #f8f9fa;
    color: #6c757d;
    font-style: italic;
}

.badge {
    border-radius: 20px;
    padding: 8px 12px;
    font-weight: 500;
}

.table-dark th {
    background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
    border: none;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.85rem;
    letter-spacing: 0.5px;
}

.alert {
    border-radius: 15px;
    border: none;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.text-primary {
    color: #667eea !important;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
}

.btn-outline-primary {
    border: 2px solid #667eea;
    color: #667eea;
}

.btn-outline-primary:hover {
    background: #667eea;
    border-color: #667eea;
}

/* Animation for loading states */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.card {
    animation: fadeIn 0.6s ease-out;
}

/* Responsive improvements */
@media (max-width: 768px) {
    .btn-lg {
        padding: 0.5rem 1rem;
        font-size: 0.9rem;
    }
    
    .form-select-lg {
        padding: 0.5rem 0.75rem;
        font-size: 0.9rem;
    }
    
    .table-responsive {
        font-size: 0.85rem;
    }
}

/* Custom checkbox styling */
.form-check-input:checked {
    background-color: #667eea;
    border-color: #667eea;
}

.form-check-input:focus {
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

/* Status badge animations */
.badge {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}
</style>
@endsection
