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

<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-1 text-primary">
                        <i class="fas fa-file-invoice me-2"></i>All Prepared GSTR
                    </h2>
                    <p class="text-muted mb-0">View and export all filed GSTR reports</p>
                </div>
                <div class="text-end">
                    <span class="badge bg-success fs-6">{{ count($invoiceDetails) }} Line Items Found</span>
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
                                    <i class="fas fa-receipt me-1 text-primary"></i>GST Type
                                </label>
                                <select class="form-select form-select-lg" name="gst_type" id="gst-type-select" onchange="submitFilter()">
                                    <option value="">All GST Types</option>
                                    @foreach($availableGstTypes as $gstType)
                                        <option value="{{ $gstType }}" {{ $gstType == $selectedGstType ? 'selected' : '' }}>{{ $gstType }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-clock me-1 text-primary"></i>Quarter/Month
                                </label>
                                <select class="form-select form-select-lg" name="quarter" id="quarter-select" onchange="submitFilter()">
                                    <option value="">All Quarters/Months</option>
                                    @foreach($availableQuarters as $quarter)
                                        <option value="{{ $quarter }}" {{ $quarter == $selectedQuarter ? 'selected' : '' }}>
                                            @if(in_array($quarter, ['quarter1', 'quarter2', 'quarter3', 'quarter4']))
                                                {{ ucfirst($quarter) }}
                                            @else
                                                {{ $quarter }}
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-barcode me-1 text-primary"></i>Select HSN Code
                                </label>
                                <select class="form-select form-select-lg" name="hsn_code" id="hsn-code-select" onchange="submitFilter()">
                                    <option value="">All HSN Codes</option>
                                    @foreach($availableHsnCodes as $hsnCode)
                                        <option value="{{ $hsnCode }}" {{ $hsnCode == $selectedHsnCode ? 'selected' : '' }}>{{ $hsnCode }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="button" class="btn btn-outline-primary btn-lg w-100" onclick="clearFilters()">
                                    <i class="fas fa-undo me-2"></i>Clear Filters
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Export Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1 text-dark">
                                <i class="fas fa-download me-2 text-success"></i>Export Options
                            </h5>
                            <p class="text-muted mb-0">Export filtered data to Excel/CSV format</p>
                        </div>
                        <div>
                            <form method="GET" action="{{ route('gstr.export') }}" style="display: inline;">
                                <input type="hidden" name="financial_year" value="{{ $selectedFinancialYear }}">
                                <input type="hidden" name="gst_type" value="{{ $selectedGstType }}">
                                <input type="hidden" name="quarter" value="{{ $selectedQuarter }}">
                                <input type="hidden" name="hsn_code" value="{{ $selectedHsnCode }}">
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="fas fa-file-excel me-2"></i>Export to Excel
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- GSTR Data Table -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 text-dark">
                            <i class="fas fa-list me-2 text-primary"></i>Prepared GSTR Data
                        </h5>
                        <div class="d-flex align-items-center">
                            <span class="badge bg-info me-2">{{ count($structuredData) }} Invoices</span>
                            <span class="badge bg-warning">{{ count($invoiceDetails) }} Line Items</span>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>Client Name</th>
                                    <th>GST Number</th>
                                    <th>Invoice No</th>
                                    <th>Invoice Date</th>
                                    <th>HSN Code</th>
                                    <th>Item Description</th>
                                    <th>Quantity</th>
                                    <th>Unit Price</th>
                                    <th>Amount</th>
                                    <th>IGST</th>
                                    <th>CGST</th>
                                    <th>SGST</th>
                                    <th>Total</th>
                                    <th>GST Type</th>
                                </tr>
                            </thead>
                            <tbody id="tbody">
                                @forelse($structuredData as $invoiceNo => $hsnGroups)
                                    @php
                                        $invoiceTotalAmount = 0;
                                        $invoiceTotalIgst = 0;
                                        $invoiceTotalCgst = 0;
                                        $invoiceTotalSgst = 0;
                                        $invoiceGrandTotal = 0;
                                        $firstInvoice = true;
                                    @endphp
                                    
                                    @foreach($hsnGroups as $hsnCode => $items)
                                        @php
                                            $hsnTotalAmount = 0;
                                            $hsnTotalIgst = 0;
                                            $hsnTotalCgst = 0;
                                            $hsnTotalSgst = 0;
                                            $hsnGrandTotal = 0;
                                            $firstHsn = true;
                                        @endphp
                                        
                                        @foreach($items as $index => $item)
                                            @php
                                                $itemAmount = $item->unit_price * $item->quantity;
                                                $itemTotal = $item->total;
                                                
                                                $hsnTotalAmount += $itemAmount;
                                                $hsnTotalIgst += $item->igst;
                                                $hsnTotalCgst += $item->cgst;
                                                $hsnTotalSgst += $item->sgst;
                                                $hsnGrandTotal += $itemTotal;
                                                
                                                $invoiceTotalAmount += $itemAmount;
                                                $invoiceTotalIgst += $item->igst;
                                                $invoiceTotalCgst += $item->cgst;
                                                $invoiceTotalSgst += $item->sgst;
                                                $invoiceGrandTotal += $itemTotal;
                                            @endphp
                                            
                                            <tr class="invoice-row">
                                                <td class="align-middle invoice-header">
                                                    {{ $item->client_name }}
                                                </td>
                                                <td class="align-middle invoice-header">
                                                    {{ $item->gst_number }}
                                                </td>
                                                <td class="align-middle invoice-header">
                                                    <strong>{{ $item->invoice_no }}</strong>
                                                </td>
                                                <td class="align-middle invoice-header">
                                                    {{ \Carbon\Carbon::parse($item->invoice_date)->format('d M Y') }}
                                                </td>
                                                <td class="align-middle hsn-header">
                                                    <strong>{{ $item->hsn_gst }}</strong>
                                                </td>
                                                <td>{{ $item->item_description }}</td>
                                                <td class="text-center">{{ $item->quantity }}</td>
                                                <td class="text-right">₹{{ number_format($item->unit_price, 2) }}</td>
                                                <td class="text-right">₹{{ number_format($itemAmount, 2) }}</td>
                                                <td class="text-right">₹{{ number_format($item->igst, 2) }}</td>
                                                <td class="text-right">₹{{ number_format($item->cgst, 2) }}</td>
                                                <td class="text-right">₹{{ number_format($item->sgst, 2) }}</td>
                                                <td class="text-right">₹{{ number_format($itemTotal, 2) }}</td>
                                                <td class="text-center">
                                                    <span class="badge bg-primary">{{ $item->gst_type ?? 'N/A' }}</span>
                                                </td>
                                            </tr>
                                            
                                            @php $firstHsn = false; @endphp
                                        @endforeach
                                        
                                        {{-- HSN Total Row --}}
                                        <tr class="hsn-total-row">
                                            <td colspan="7" class="text-right"><strong>HSN {{ $hsnCode }} Total:</strong></td>
                                            <td class="text-right"><strong>₹{{ number_format($hsnTotalAmount, 2) }}</strong></td>
                                            <td class="text-right"><strong>₹{{ number_format($hsnTotalIgst, 2) }}</strong></td>
                                            <td class="text-right"><strong>₹{{ number_format($hsnTotalCgst, 2) }}</strong></td>
                                            <td class="text-right"><strong>₹{{ number_format($hsnTotalSgst, 2) }}</strong></td>
                                            <td class="text-right"><strong>₹{{ number_format($hsnGrandTotal, 2) }}</strong></td>
                                            <td></td>
                                        </tr>
                                        
                                        @php $firstInvoice = false; @endphp
                                    @endforeach
                                    
                                    {{-- Invoice Total Row --}}
                                    <tr class="invoice-total-row">
                                        <td colspan="7" class="text-right"><strong>Invoice {{ $invoiceNo }} Total:</strong></td>
                                        <td class="text-right"><strong>₹{{ number_format($invoiceTotalAmount, 2) }}</strong></td>
                                        <td class="text-right"><strong>₹{{ number_format($invoiceTotalIgst, 2) }}</strong></td>
                                        <td class="text-right"><strong>₹{{ number_format($invoiceTotalCgst, 2) }}</strong></td>
                                        <td class="text-right"><strong>₹{{ number_format($invoiceTotalSgst, 2) }}</strong></td>
                                        <td class="text-right"><strong>₹{{ number_format($invoiceGrandTotal, 2) }}</strong></td>
                                        <td></td>
                                    </tr>
                                    
                                    {{-- Empty row for spacing --}}
                                    <tr class="spacing-row">
                                        <td colspan="13">&nbsp;</td>
                                    </tr>
                                @empty
                                <tr>
                                    <td colspan="13" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="fas fa-inbox fa-3x mb-3"></i>
                                            <h5>No prepared GSTR data found</h5>
                                            <p>Try adjusting your filter criteria or prepare some GSTR data first</p>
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

    <!-- Summary Section -->
    @if(count($invoiceDetails) > 0)
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Overall Summary</h5>
                </div>
                <div class="card-body">
                    @php
                        $totalAmount = $invoiceDetails->sum(function($item) {
                            return $item->unit_price * $item->quantity;
                        });
                        $totalIgst = $invoiceDetails->sum('igst');
                        $totalCgst = $invoiceDetails->sum('cgst');
                        $totalSgst = $invoiceDetails->sum('sgst');
                        $totalGst = $totalIgst + $totalCgst + $totalSgst;
                        $grandTotal = $totalAmount + $totalGst;
                    @endphp
                    <table class="table table-sm">
                        <tr>
                            <td><strong>Total Amount:</strong></td>
                            <td class="text-right">₹{{ number_format($totalAmount, 2) }}</td>
                        </tr>
                        <tr>
                            <td><strong>Total IGST:</strong></td>
                            <td class="text-right">₹{{ number_format($totalIgst, 2) }}</td>
                        </tr>
                        <tr>
                            <td><strong>Total CGST:</strong></td>
                            <td class="text-right">₹{{ number_format($totalCgst, 2) }}</td>
                        </tr>
                        <tr>
                            <td><strong>Total SGST:</strong></td>
                            <td class="text-right">₹{{ number_format($totalSgst, 2) }}</td>
                        </tr>
                        <tr class="table-success">
                            <td><strong>Grand Total:</strong></td>
                            <td class="text-right"><strong>₹{{ number_format($grandTotal, 2) }}</strong></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>GSTR Details</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <tr>
                            <td><strong>Financial Year:</strong></td>
                            <td>{{ $selectedFinancialYear }}</td>
                        </tr>
                        <tr>
                            <td><strong>GST Type:</strong></td>
                            <td>{{ $selectedGstType ?: 'All Types' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Quarter/Month:</strong></td>
                            <td>{{ $selectedQuarter ?: 'All Periods' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Total Invoices:</strong></td>
                            <td>{{ count($structuredData) }}</td>
                        </tr>
                        <tr>
                            <td><strong>Total Line Items:</strong></td>
                            <td>{{ count($invoiceDetails) }}</td>
                        </tr>
                        <tr>
                            <td><strong>Unique HSN Codes:</strong></td>
                            <td>{{ $invoiceDetails->pluck('hsn_gst')->unique()->count() }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// Function to submit filter form
function submitFilter() {
    document.getElementById('filterForm').submit();
}

// Function to clear all filters
function clearFilters() {
    document.getElementById('financial-year-select').value = '';
    document.getElementById('gst-type-select').value = '';
    document.getElementById('quarter-select').value = '';
    document.getElementById('hsn-code-select').value = '';
    document.getElementById('filterForm').submit();
}
</script>

<style>
/* Custom Styles for Beautiful GSTR Page */
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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

.btn-success {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    border: none;
}

.btn-success:hover {
    background: linear-gradient(135deg, #218838 0%, #1e7e34 100%);
}

.btn-outline-primary {
    border: 2px solid #667eea;
    color: #667eea;
}

.btn-outline-primary:hover {
    background: #667eea;
    border-color: #667eea;
}

.align-middle {
    vertical-align: middle !important;
}

.invoice-header {
    background-color: #e3f2fd !important;
    font-weight: bold;
}

.hsn-header {
    background-color: #f3e5f5 !important;
    font-weight: bold;
}

.hsn-total-row {
    background-color: #fff3e0 !important;
    font-weight: bold;
}

.invoice-total-row {
    background-color: #e8f5e8 !important;
    font-weight: bold;
    border-top: 2px solid #28a745 !important;
}

.spacing-row {
    height: 10px;
}

.spacing-row td {
    border: none !important;
    padding: 0 !important;
}

.table-success {
    background-color: #d4edda;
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
</style>
@endsection
