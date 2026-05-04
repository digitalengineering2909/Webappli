@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <!-- Header -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
            <span class="text-white">
    <i class="fas fa-file-invoice"></i> 
    Delivery Challan - {{ $totalDc->dc_number }}
</span>

            </h5>
            <div>
                <button id="printButton" class="btn btn-light btn-sm me-2" type="button">
                    <i class="fas fa-print"></i> Print
                </button>
                <button onclick="printWithoutRate()" class="btn btn-warning btn-sm me-2" type="button">
                    <i class="fas fa-print"></i> Print Without Rate
                </button>
                <!-- <button onclick="showAddressSelector()" class="btn btn-info btn-sm me-2" type="button">
                    <i class="fas fa-map-marker-alt"></i> Select Address
                </button> -->
                <!-- <button onclick="restoreOriginalAddress()" class="btn btn-secondary btn-sm me-2" type="button">
                    <i class="fas fa-undo"></i> Restore Original
                </button> -->
                <a href="{{ route('purchase.dc.created', $totalDc->id) }}" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-arrow-left"></i> Back to DC
                </a>
            </div>
        </div>
    </div>

    <!-- Address Selector Modal -->
    <div class="modal fade" id="addressSelectorModal" tabindex="-1" aria-labelledby="addressSelectorModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addressSelectorModalLabel">Select Delivery Address</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <label for="companySelect" class="form-label">Select Company:</label>
                            <select id="companySelect" class="form-control" onchange="loadCompanyAddresses()">
                                <option value="">Select Company</option>
                                @foreach($groupedData as $companyName => $companyItems)
                                    <option value="{{ $companyName }}">{{ $companyName }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="addressSelect" class="form-label">Select Address:</label>
                            <select id="addressSelect" class="form-control" disabled>
                                <option value="">First select a company</option>
                            </select>
                        </div>
                    </div>
                    <div id="selectedAddressPreview" class="mt-3 p-3 bg-light border rounded" style="display: none;">
                        <h6>Selected Address:</h6>
                        <div id="addressDetails"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="applySelectedAddress()">Apply Address</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Delivery Challan Content -->
    <div class="card" id="deliveryChallan">
        <div class="card-body">
            <!-- Company Header -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <!-- <h4 class="text-primary mb-3">DELIVERY CHALLAN</h4> -->
                    <div class="border p-3 bg-light">
                        <h6 class="mb-2"><strong>From:</strong></h6>
                        @if($yourCompany)
                            <p class="mb-1 text-dark"><strong>{{ $yourCompany->company_name }}</strong></p>
                            <p class="mb-1 text-dark">{{ $yourCompany->address }}</p>
                            <p class="mb-1 text-dark">{{ $yourCompany->city }}, {{ $yourCompany->state_name }} - {{ $yourCompany->pin_code }}</p>
                            <p class="mb-1 text-dark">Phone: {{ $yourCompany->mobile_no }}</p>
                            <p class="mb-0 text-dark">Email: {{ $yourCompany->email_id }}</p>
                            @if($yourCompany->gst_number)
                                <p class="mb-0 text-dark">GST: {{ $yourCompany->gst_number }}</p>
                            @endif
                        @else
                            <p class="mb-1 text-dark"><strong>Company Name Not Found</strong></p>
                            <p class="mb-1 text-dark">Please check CompanyGst table with ID = 1</p>
                        @endif
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="text-end">
                        <div class="border p-3 bg-light">
                            <h6 class="mb-2 text-dark"><strong>DC No:</strong> {{ $totalDc->dc_number }}</h6>
                            <h6 class="mb-2 text-dark"><strong>Date:</strong> {{ \Carbon\Carbon::parse($totalDc->created_date)->format('d/m/Y') }}</h6>
                            <h6 class="mb-0 text-dark"><strong>Total Items:</strong> {{ $totalDc->detailDcs->count() }}</h6>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Items by Company -->
            @foreach($groupedData as $companyName => $companyItems)
                <div class="mb-4">
                    <div class="border-bottom pb-2 mb-3">
                        <h5 class="text-secondary mb-2">
                            <i class="fas fa-building"></i> {{ $companyName }}
                        </h5>
                        @if(isset($companyDetails[$companyName]))
                            @php $company = $companyDetails[$companyName]; @endphp
                            <div class="row">
                                <div class="col-md-6">
                                    <small class="text-dark">
                                        <strong>Billing Address:</strong> {{ $company->address }}, {{ $company->city }}, {{ $company->state_name }} - {{ $company->pin_code }}
                                    </small>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-dark">
                                        @if($company->gst_number && $company->gst_type == 'GST')
                                            <strong>GST:</strong> {{ $company->gst_number }}
                                        @endif
                                        @if($company->mobile_no)
                                            <!-- | <strong>Phone:</strong> {{ $company->mobile_no }} -->
                                        @endif
                                    </small>
                                </div>
                            </div>
                            @php
                                // Get delivery address from the first item of this company
                                $firstItem = $companyItems->first();
                                $deliveryAddress = $firstItem->delivery_address ?? null;
                                // Debug: Uncomment the line below to see what's available
                                // dd($firstItem->toArray());
                            @endphp
                            @if($deliveryAddress)
                                <div class="row mt-2">
                                    <div class="col-md-12">
                                        <small class="text-dark">
                                            <strong>Delivery Address:</strong> {{ $deliveryAddress }}
                                        </small>
                                    </div>
                                </div>
                            @endif
                        @else
                            <small class="text-dark">Company details not found in CompanyGst table</small>
                        @endif
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped dc-table">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-center" style="min-width: 45px;">S.No</th>
                                    <th class="text-left" style="min-width: 120px;">Item Description</th>
                                    <th class="text-center" style="min-width: 85px;">HSN Code</th>
                                    <th class="text-center" style="min-width: 70px;">Denom</th>
                                    <th class="text-end rate-column" style="min-width: 85px;">Rate</th>
                                    <th class="text-end" style="min-width: 70px;">Qty</th>
                                    <th class="text-end amount-column" style="min-width: 95px;">Amount</th>
                                    <th class="text-center gst-column" style="min-width: 60px;">GST%</th>
                                    <th class="text-end gst-column" style="min-width: 85px;">CGST</th>
                                    <th class="text-end gst-column" style="min-width: 85px;">SGST</th>
                                    <th class="text-end gst-column" style="min-width: 85px;">IGST</th>
                                    <th class="text-end total-column" style="min-width: 105px;">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $companyTotal = 0;
                                    $companyCgst = 0;
                                    $companySgst = 0;
                                    $companyIgst = 0;
                                    $companyGrandTotal = 0;
                                @endphp
                                
                                @foreach($companyItems as $index => $item)
                                    @php
                                        // Calculate GST percentage for display
                                        $gstPercentage = 0;
                                        if ($item->igst > 0) {
                                            $gstPercentage = ($item->igst / $item->amount) * 100;
                                        } elseif ($item->cgst > 0) {
                                            $gstPercentage = (($item->cgst * 2) / $item->amount) * 100;
                                        }
                                        
                                        // Add to company totals
                                        $companyTotal += $item->amount;
                                        $companyCgst += $item->cgst;
                                        $companySgst += $item->sgst;
                                        $companyIgst += $item->igst;
                                        $companyGrandTotal += $item->total;
                                    @endphp
                                    
                                    <tr class="dc-table-row">
                                        <td class="text-center">{{ $index + 1 }}</td>
                                        <td class="text-left">{{ $item->item_description }}</td>
                                        <td class="text-center">{{ $item->hsn_code }}</td>
                                        <td class="text-center">{{ $item->denom }}</td>
                                        <td class="text-end rate-column">₹{{ number_format($item->rate, 2) }}</td>
                                        <td class="text-end">{{ number_format($item->quantity, 2) }}</td>
                                        <td class="text-end amount-column">₹{{ number_format($item->amount, 2) }}</td>
                                        <td class="text-center gst-column">{{ number_format($gstPercentage, 1) }}%</td>
                                        <td class="text-end gst-column">₹{{ number_format($item->cgst, 2) }}</td>
                                        <td class="text-end gst-column">₹{{ number_format($item->sgst, 2) }}</td>
                                        <td class="text-end gst-column">₹{{ number_format($item->igst, 2) }}</td>
                                        <td class="text-end fw-bold total-column">₹{{ number_format($item->total, 2) }}</td>
                                    </tr>
                                @endforeach
                                
                                <!-- Company Total Row -->
                                <tr class="table-info fw-bold dc-total-row">
                                    <td colspan="4" class="text-end">Company Total:</td>
                                    <td class="text-end rate-column">-</td>
                                    <td class="text-end">-</td>
                                    <td class="text-end amount-column">₹{{ number_format($companyTotal, 2) }}</td>
                                    <td class="text-center gst-column">-</td>
                                    <td class="text-end gst-column">₹{{ number_format($companyCgst, 2) }}</td>
                                    <td class="text-end gst-column">₹{{ number_format($companySgst, 2) }}</td>
                                    <td class="text-end gst-column">₹{{ number_format($companyIgst, 2) }}</td>
                                    <td class="text-end total-column">₹{{ number_format($companyGrandTotal, 2) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach

            <!-- Grand Total Section -->
            <div class="row mt-4">
                <div class="col-md-8">
                    <div class="border p-3 bg-light">
                        <h6 class="mb-2 text-dark"><strong>Terms & Conditions:</strong></h6>
                        <ul class="mb-0 small text-dark">
                            <li>Goods once delivered will not be taken back</li>
                            <li>Payment terms as per agreement</li>
                            <li>Subject to jurisdiction of local courts</li>
                            <li>This is a computer generated document</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="border p-3 bg-primary text-white">
                        <h6 class="mb-2"><strong>GRAND TOTAL</strong></h6>
                        <div class="d-flex justify-content-between mb-1">
                            <span>Sub Total:</span>
                            <span>₹{{ number_format($totalDc->grand_amount, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>CGST:</span>
                            <span>₹{{ number_format($totalDc->grand_cgst, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>SGST:</span>
                            <span>₹{{ number_format($totalDc->grand_sgst, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>IGST:</span>
                            <span>₹{{ number_format($totalDc->grand_igst, 2) }}</span>
                        </div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between fw-bold">
                            <span>TOTAL:</span>
                            <span>₹{{ number_format($totalDc->grand_total, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Signature Section -->
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="border-top pt-3">
                        <h6 class="mb-3 text-dark"><strong>Prepared By:</strong></h6>
                        <p class="mb-1 text-dark">Name: _________________</p>
                        <p class="mb-1 text-dark">Designation: _________________</p>
                        <p class="mb-0 text-dark">Date: _________________</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="border-top pt-3">
                        <h6 class="mb-3 text-dark"><strong>Authorized Signature:</strong></h6>
                        <p class="mb-1 text-dark">Name: _________________</p>
                        <p class="mb-1 text-dark">Designation: _________________</p>
                        <p class="mb-0 text-dark">Date: _________________</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<style>
/* Print Styles */
@media print {
    /* Allow wider content in print */
    @page {
        size: auto;
        margin: 0 0.3cm 0.3cm 0.3cm;
    }
    
    /* Force colors to print */
    * {
        -webkit-print-color-adjust: exact !important;
        color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    /* Hide navigation and layout elements */
    .topnav,
    .navbar,
    .sidenav,
    #layoutSidenav_nav,
    #sidebarToggle,
    .btn,
    .dropdown,
    nav[class*="navbar"],
    nav[class*="sidenav"],
    .sidenav-menu,
    .sidenav-menu-heading,
    .nav-link {
        display: none !important;
    }
    
    /* Force sidebar to take no space */
    .sidenav {
        width: 0 !important;
        min-width: 0 !important;
        max-width: 0 !important;
    }
    
    /* Reset layout for print */
    html {
        margin-top: 0 !important;
        padding-top: 0 !important;
    }
    
    body {
        font-size: 11px !important;
        margin: 0 !important;
        padding: 0 !important;
        margin-top: 0 !important;
        padding-top: 0 !important;
        overflow: visible !important;
    }
    
    #layoutSidenav {
        display: block !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    
    #layoutSidenav_nav {
        display: none !important;
        width: 0 !important;
    }
    
    #layoutSidenav_content {
        margin-left: 0 !important;
        margin-top: 0 !important;
        width: 100% !important;
        max-width: none !important;
        padding: 0 !important;
        padding-top: 0 !important;
    }
    
    main {
        margin: 0 !important;
        padding: 0 !important;
        margin-top: 0 !important;
        padding-top: 0 !important;
        width: 100% !important;
    }
    
    .container-fluid {
        padding: 0 5px 5px 5px !important;
        margin: 0 !important;
        width: 100% !important;
        max-width: none !important;
        overflow: visible !important;
    }
    
    /* Show header card but hide only buttons */
    .card.mb-4:first-child {
        display: block !important;
        margin-top: 0 !important;
        margin-bottom: 5px !important;
    }
    
    /* Hide card header buttons but preserve header colors */
    .card-header .btn,
    .card-header a {
        display: none !important;
    }
    
    .card-header.bg-primary {
        background-color: #007bff !important;
        color: white !important;
        padding: 5px 15px !important;
        margin-top: 0 !important;
    }
    
    .card-header.bg-primary h5 {
        margin: 0 !important;
    }
    
    .card {
        border: none !important;
        box-shadow: none !important;
        margin: 0 !important;
    }
    
    .card-body {
        padding: 0 5px 5px 5px !important;
    }
    
    /* Table styles for print - allow horizontal expansion */
    .dc-table {
        font-size: 11px !important;
        width: 100% !important;
        table-layout: auto !important;
        border-collapse: collapse !important;
    }
    
    .dc-table th {
        background-color: #343a40 !important;
        color: white !important;
        font-size: 11px !important;
        font-weight: 600 !important;
        padding: 8px 4px !important;
        border: 1px solid #495057 !important;
        vertical-align: middle !important;
        text-align: center !important;
        white-space: nowrap !important;
        -webkit-print-color-adjust: exact !important;
        color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    
    .dc-table th.table-dark {
        background-color: #343a40 !important;
        color: white !important;
    }
    
    .dc-table td {
        font-size: 11px !important;
        padding: 6px 4px !important;
        vertical-align: middle !important;
        border: 1px solid #dee2e6 !important;
        word-wrap: break-word !important;
    }
    
    .dc-table-row td {
        font-size: 11px !important;
    }
    
    /* Column alignments for print - compact widths to fit all columns */
    .dc-table th:nth-child(1),
    .dc-table td:nth-child(1) {
        text-align: center !important;
        min-width: 45px !important;
        width: auto !important;
    }
    
    .dc-table th:nth-child(2),
    .dc-table td:nth-child(2) {
        text-align: left !important;
        min-width: 120px !important;
        width: auto !important;
    }
    
    .dc-table th:nth-child(3),
    .dc-table td:nth-child(3) {
        text-align: center !important;
        min-width: 85px !important;
        width: auto !important;
    }
    
    .dc-table th:nth-child(4),
    .dc-table td:nth-child(4) {
        text-align: center !important;
        min-width: 70px !important;
        width: auto !important;
    }
    
    .dc-table th:nth-child(5),
    .dc-table td:nth-child(5) {
        text-align: right !important;
        min-width: 85px !important;
        width: auto !important;
    }
    
    .dc-table th:nth-child(6),
    .dc-table td:nth-child(6) {
        text-align: right !important;
        min-width: 70px !important;
        width: auto !important;
    }
    
    .dc-table th:nth-child(7),
    .dc-table td:nth-child(7) {
        text-align: right !important;
        min-width: 95px !important;
        width: auto !important;
    }
    
    .dc-table th:nth-child(8),
    .dc-table td:nth-child(8) {
        text-align: center !important;
        min-width: 60px !important;
        width: auto !important;
    }
    
    .dc-table th:nth-child(9),
    .dc-table td:nth-child(9),
    .dc-table th:nth-child(10),
    .dc-table td:nth-child(10),
    .dc-table th:nth-child(11),
    .dc-table td:nth-child(11) {
        text-align: right !important;
        min-width: 85px !important;
        width: auto !important;
    }
    
    .dc-table th:nth-child(12),
    .dc-table td:nth-child(12) {
        text-align: right !important;
        min-width: 105px !important;
        width: auto !important;
    }
    
    /* Allow currency columns to overflow and expand */
    .dc-table td.rate-column,
    .dc-table td.amount-column,
    .dc-table td.gst-column,
    .dc-table td.total-column {
        overflow: visible !important;
    }
    
    /* Prevent currency values from wrapping in print - keep on same line */
    .dc-table td.rate-column,
    .dc-table td.amount-column,
    .dc-table td.gst-column,
    .dc-table td.total-column,
    .dc-table th:nth-child(5),
    .dc-table td:nth-child(5),  /* Rate */
    .dc-table th:nth-child(6),
    .dc-table td:nth-child(6),  /* Qty */
    .dc-table th:nth-child(7),
    .dc-table td:nth-child(7),  /* Amount */
    .dc-table th:nth-child(9),
    .dc-table td:nth-child(9),  /* CGST */
    .dc-table th:nth-child(10),
    .dc-table td:nth-child(10), /* SGST */
    .dc-table th:nth-child(11),
    .dc-table td:nth-child(11), /* IGST */
    .dc-table th:nth-child(12),
    .dc-table td:nth-child(12) { /* Total */
        white-space: nowrap !important;
        word-wrap: normal !important;
        overflow: visible !important;
    }
    
    .dc-total-row td {
        font-weight: bold !important;
        background-color: #d1ecf1 !important;
    }
    
    .table-responsive {
        overflow: visible !important;
        overflow-x: visible !important;
        width: 100% !important;
        max-width: none !important;
    }
    
    /* Ensure proper page breaks */
    .card {
        page-break-inside: avoid;
    }
    
    /* Fix page break issues */
    .table {
        page-break-inside: auto;
        page-break-before: avoid;
    }
    
    .table tr {
        page-break-inside: avoid;
        page-break-after: auto;
    }
    
    /* Ensure company sections don't break awkwardly */
    .mb-4 {
        page-break-inside: avoid;
        margin-bottom: 20px !important;
    }
    
    /* Fix header spacing */
    .card-header {
        page-break-after: avoid;
        margin-bottom: 10px !important;
    }
    
    /* Ensure delivery challan content flows properly */
    #deliveryChallan .card-body {
        padding: 5px !important;
    }
    
    /* Reduce spacing for better fit */
    .row {
        margin-bottom: 10px !important;
    }
    
    .mb-3 {
        margin-bottom: 8px !important;
    }
    
    .mb-2 {
        margin-bottom: 5px !important;
    }
    
    /* Additional layout fixes for proper centering */
    html {
        margin: 0 !important;
        padding: 0 !important;
        overflow: visible !important;
        width: auto !important;
    }
    
    * {
        box-sizing: border-box !important;
    }
    
    /* Force full width layout */
    #deliveryChallan {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: none !important;
    }
    
    /* Ensure content is centered */
    .row {
        margin-left: 0 !important;
        margin-right: 0 !important;
    }
    
    .col-md-6,
    .col-md-8,
    .col-md-4 {
        padding-left: 5px !important;
        padding-right: 5px !important;
    }
    
    /* Ensure Grand Total section stays side by side - prevent wrapping */
    .row.mt-4 {
        display: block !important;
        width: 100% !important;
        margin-left: 0 !important;
        margin-right: 0 !important;
        overflow: hidden !important;
    }
    
    .row.mt-4 .col-md-8,
    .row.mt-4 .col-md-4 {
        float: left !important;
        display: block !important;
        box-sizing: border-box !important;
    }
    
    .row.mt-4 .col-md-8 {
        width: 66.66666667% !important;
    }
    
    .row.mt-4 .col-md-4 {
        width: 33.33333333% !important;
    }
    
    /* Clear floats after the row */
    .row.mt-4::after {
        content: "" !important;
        display: table !important;
        clear: both !important;
    }
    
    /* Ensure tables fit on page */
    .table-responsive {
        max-height: none !important;
        overflow: visible !important;
    }
    
    /* Better table spacing for print */
    .dc-table {
        margin-bottom: 10px !important;
    }
    
    /* Company header spacing */
    .border-bottom {
        margin-bottom: 15px !important;
        padding-bottom: 8px !important;
    }
    
    /* Grand total section */
    .mt-4 {
        margin-top: 15px !important;
    }
    
    /* Signature section */
    .border-top {
        margin-top: 15px !important;
        padding-top: 10px !important;
    }
    
    /* Prevent awkward page breaks */
    .table-info {
        page-break-inside: avoid;
    }
    
    /* Ensure totals stay together and preserve colors */
    .bg-primary {
        page-break-inside: avoid;
        background-color: #007bff !important;
        color: white !important;
        -webkit-print-color-adjust: exact !important;
        color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    
    .bg-primary .fw-bold {
        color: white !important;
    }
    
    .bg-primary.text-white {
        background-color: #007bff !important;
        color: white !important;
    }
}

/* Screen Styles */
#deliveryChallan {
    font-family: 'Arial', sans-serif;
}

/* Printing class styles */
body.printing .dc-table th {
    background-color: #343a40 !important;
    color: white !important;
}

body.printing .bg-primary {
    background-color: #007bff !important;
    color: white !important;
}

body.printing .dc-total-row td {
    background-color: #d1ecf1 !important;
}

/* Table Container */
.table-responsive {
    overflow-x: visible;
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
    width: 100%;
}

/* Main Table Styling */
.dc-table {
    width: 100%;
    table-layout: auto;
    border-collapse: collapse;
    margin-bottom: 0;
    max-width: 100%;
}

.dc-table th {
    background-color: #343a40 !important;
    color: white !important;
    font-size: 11px;
    font-weight: 600;
    padding: 8px 4px;
    border: 1px solid #495057;
    vertical-align: middle;
    text-align: center;
    white-space: nowrap;
}

.dc-table td {
    font-size: 11px;
    padding: 6px 4px;
    vertical-align: middle;
    border: 1px solid #dee2e6;
    word-wrap: break-word;
}

/* Allow currency columns to overflow and expand */
.dc-table td.rate-column,
.dc-table td.amount-column,
.dc-table td.gst-column,
.dc-table td.total-column {
    overflow: visible !important;
}

/* Specific Column Alignments - Compact widths to fit without scrolling */
.dc-table th:nth-child(1),
.dc-table td:nth-child(1) {
    text-align: center !important;
    min-width: 45px;
    width: auto;
}

.dc-table th:nth-child(2),
.dc-table td:nth-child(2) {
    text-align: left !important;
    min-width: 120px;
    width: auto;
}

.dc-table th:nth-child(3),
.dc-table td:nth-child(3) {
    text-align: center !important;
    min-width: 85px;
    width: auto;
}

.dc-table th:nth-child(4),
.dc-table td:nth-child(4) {
    text-align: center !important;
    min-width: 70px;
    width: auto;
}

.dc-table th:nth-child(5),
.dc-table td:nth-child(5) {
    text-align: right !important;
    min-width: 85px;
    width: auto;
}

.dc-table th:nth-child(6),
.dc-table td:nth-child(6) {
    text-align: right !important;
    min-width: 70px;
    width: auto;
}

.dc-table th:nth-child(7),
.dc-table td:nth-child(7) {
    text-align: right !important;
    min-width: 95px;
    width: auto;
}

.dc-table th:nth-child(8),
.dc-table td:nth-child(8) {
    text-align: center !important;
    min-width: 60px;
    width: auto;
}

.dc-table th:nth-child(9),
.dc-table td:nth-child(9),
.dc-table th:nth-child(10),
.dc-table td:nth-child(10),
.dc-table th:nth-child(11),
.dc-table td:nth-child(11) {
    text-align: right !important;
    min-width: 85px;
    width: auto;
}

.dc-table th:nth-child(12),
.dc-table td:nth-child(12) {
    text-align: right !important;
    min-width: 105px;
    width: auto;
}

/* Prevent currency values from wrapping - keep on same line and allow expansion */
.dc-table td.rate-column,
.dc-table td.amount-column,
.dc-table td.gst-column,
.dc-table td.total-column,
.dc-table th:nth-child(5),
.dc-table td:nth-child(5),  /* Rate */
.dc-table th:nth-child(6),
.dc-table td:nth-child(6),  /* Qty */
.dc-table th:nth-child(7),
.dc-table td:nth-child(7),  /* Amount */
.dc-table th:nth-child(9),
.dc-table td:nth-child(9),  /* CGST */
.dc-table th:nth-child(10),
.dc-table td:nth-child(10), /* SGST */
.dc-table th:nth-child(11),
.dc-table td:nth-child(11), /* IGST */
.dc-table th:nth-child(12),
.dc-table td:nth-child(12) { /* Total */
    white-space: nowrap !important;
    word-wrap: normal !important;
    overflow: visible !important;
}

/* Table Row Styling */
.dc-table-row:hover {
    background-color: #f8f9fa;
}

.dc-table-row:nth-child(even) {
    background-color: #f8f9fa;
}

.dc-table-row:nth-child(odd) {
    background-color: #ffffff;
}

/* Total Row Styling */
.dc-total-row {
    background-color: #d1ecf1 !important;
    font-weight: bold !important;
}

.dc-total-row td {
    background-color: #d1ecf1 !important;
    border-top: 2px solid #17a2b8 !important;
    font-weight: bold !important;
}

/* Responsive Design */
@media (max-width: 768px) {
    .dc-table {
        font-size: 10px;
    }
    
    .dc-table th,
    .dc-table td {
        padding: 4px 2px;
    }
    
    .dc-table th:nth-child(2),
    .dc-table td:nth-child(2) {
        min-width: 120px;
    }
}

@media (max-width: 576px) {
    .dc-table {
        font-size: 9px;
    }
    
    .dc-table th,
    .dc-table td {
        padding: 2px 1px;
    }
}

/* Other Styling */
.table-info {
    background-color: #d1ecf1 !important;
}

.bg-primary {
    background-color: #007bff !important;
}

.border {
    border: 1px solid #dee2e6 !important;
}

/* Signature section styling */
.border-top {
    border-top: 2px solid #dee2e6 !important;
}

/* Grand total styling */
.bg-primary .fw-bold {
    font-size: 16px;
}

/* Company header styling */
.text-primary {
    color: #007bff !important;
}

.text-secondary {
    color: #6c757d !important;
}

/* Number formatting */
.text-end {
    font-family: 'Courier New', monospace;
    font-weight: 500;
}

.fw-bold {
    font-weight: 700 !important;
}

/* Hide columns for print without rate */
.hide-rate-columns .rate-column,
.hide-rate-columns .amount-column,
.hide-rate-columns .gst-column,
.hide-rate-columns .total-column {
    display: none !important;
}

/* Adjust colspan for company total row when columns are hidden */
.hide-rate-columns .dc-total-row td:first-child {
    colspan: 4 !important;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Make print button work exactly like Ctrl+P
    const printButton = document.getElementById('printButton');
    if (printButton) {
        printButton.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            // Add print class to preserve colors
            document.body.classList.add('printing');
            // Trigger the same print dialog as Ctrl+P
            window.print();
            // Remove print class after printing
            setTimeout(() => {
                document.body.classList.remove('printing');
            }, 1000);
        });
    }
});

// Print without rate functionality
function printWithoutRate() {
    // Add class to hide rate columns
    document.getElementById('deliveryChallan').classList.add('hide-rate-columns');
    
    // Hide grand total section - find the section with grand total
    const grandTotalSection = document.querySelector('.bg-primary.text-white');
    if (grandTotalSection) {
        grandTotalSection.style.display = 'none';
    }
    
    // Also hide the entire grand total row (col-md-4 section)
    const grandTotalContainer = document.querySelector('.col-md-4 .bg-primary');
    if (grandTotalContainer) {
        grandTotalContainer.style.display = 'none';
    }
    
    // Print
    window.print();
    
    // Remove class after printing and restore visibility
    setTimeout(() => {
        document.getElementById('deliveryChallan').classList.remove('hide-rate-columns');
        if (grandTotalSection) {
            grandTotalSection.style.display = 'block';
        }
        if (grandTotalContainer) {
            grandTotalContainer.style.display = 'block';
        }
    }, 1000);
}

// Show address selector modal
function showAddressSelector() {
    const modal = new bootstrap.Modal(document.getElementById('addressSelectorModal'));
    modal.show();
}

// Load company addresses from delivery_details table
function loadCompanyAddresses() {
    const companySelect = document.getElementById('companySelect');
    const addressSelect = document.getElementById('addressSelect');
    const selectedCompany = companySelect.value;
    
    if (selectedCompany) {
        addressSelect.disabled = false;
        addressSelect.innerHTML = '<option value="">Loading addresses...</option>';
        
        // Call backend with company_name
        const url = `/get-addresses?company_name=${encodeURIComponent(selectedCompany)}`;
        console.log('Selected Company Name:', selectedCompany);
        console.log('Encoded Company Name:', encodeURIComponent(selectedCompany));
        console.log('Fetching from URL:', url);
        
        fetch(url)
            .then(response => {
                console.log(' this is Response status:', response.status);
                console.log(' this is Response headers:', response.headers);
                
                
                // Check if response is HTML (error page) instead of JSON
                const contentType = response.headers.get('content-type');
                console.log('Content-Type:', contentType);
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                if (!contentType || !contentType.includes('application/json')) {
                    // If not JSON, get text to see what we're getting
                    return response.text().then(text => {
                        console.log('Non-JSON response:', text.substring(0, 200));
                        throw new Error('Response is not JSON. Got: ' + text.substring(0, 100));
                    });
                }
                
                return response.json();
            })
            .then(addresses => {
                // 👇 Console the full response
                console.log("Fetched addresses:", addresses);

                addressSelect.innerHTML = '<option value="">Select Address</option>';
                
                if (addresses.length > 0) {
                    addresses.forEach(address => {
                        const option = document.createElement('option');
                        option.value = JSON.stringify(address); // send all details
                        option.textContent = `${address.location} - ${address.company_address}`;
                        addressSelect.appendChild(option);
                    });
                } else {
                    addressSelect.innerHTML = '<option value="">No delivery addresses found</option>';
                }
            })
            .catch(error => {
                console.error('Error loading addresses:', error);
                addressSelect.innerHTML = '<option value="">Error loading addresses: ' + error.message + '</option>';
            });
    } else {
        addressSelect.disabled = true;
        addressSelect.innerHTML = '<option value="">First select a company</option>';
        document.getElementById('selectedAddressPreview').style.display = 'none';
    }
}


// Apply selected address
function applySelectedAddress() {
    const selectedAddress = document.getElementById('addressSelect').value;
    
    if (selectedAddress) {
        const addressData = JSON.parse(selectedAddress);
        
        // Find the "To:" section (second address section, not the "From:" section)
        const addressSections = document.querySelectorAll('.col-md-6 .border.p-3.bg-light');
        let toSection = null;
        
        // Find the section that contains "To:" or is the second address section
        for (let section of addressSections) {
            if (section.innerHTML.includes('To:') || section.innerHTML.includes('company_name')) {
                toSection = section;
                break;
            }
        }
        
        if (toSection) {
            // Store original content for restoration
            if (!toSection.dataset.originalContent) {
                toSection.dataset.originalContent = toSection.innerHTML;
            }
            
            // Replace only the address part, keep company name from original
            const originalCompanyName = toSection.querySelector('strong')?.textContent || '';
            
            toSection.innerHTML = `
                <h6 class="mb-2"><strong>To:</strong></h6>
                <p class="mb-1"><strong>${originalCompanyName}</strong></p>
                <p class="mb-1">${addressData.company_address}</p>
                <p class="mb-1">${addressData.location}, ${addressData.state} - ${addressData.pin_code}</p>
                <p class="mb-1">Phone: ${addressData.mobile_no}</p>
                <p class="mb-0">Email: ${addressData.email}</p>
            `;
        }
        
        // Update the address in "Items by Company" section
        updateCompanyAddressInItemsSection(addressData);
        
        // Close modal
        const modal = bootstrap.Modal.getInstance(document.getElementById('addressSelectorModal'));
        modal.hide();
        
        // Show success message
        alert('Address replaced for printing! You can now print multiple copies with different addresses.');
    } else {
        alert('Please select an address first.');
    }
}

// Function to update address in Items by Company section
function updateCompanyAddressInItemsSection(addressData) {
    // Find all company sections in the Items by Company area
    const companySections = document.querySelectorAll('.mb-4 .border-bottom');
    
    companySections.forEach(section => {
        // Check if this section contains the company name
        const companyNameElement = section.querySelector('h5.text-secondary');
        if (companyNameElement && companyNameElement.textContent.includes(addressData.company_name)) {
            // Find the address element in this section
            const addressElement = section.querySelector('small.text-muted');
            if (addressElement && addressElement.innerHTML.includes('<strong>Address:</strong>')) {
                // Store original content for restoration
                if (!addressElement.dataset.originalContent) {
                    addressElement.dataset.originalContent = addressElement.innerHTML;
                }
                
                // Replace the address with new selected address
                addressElement.innerHTML = `
                    <strong>Address:</strong> ${addressData.company_address}, ${addressData.location}, ${addressData.state} - ${addressData.pin_code}
                `;
            }
        }
    });
}

// Function to restore original address
function restoreOriginalAddress() {
    // Restore "To:" section address
    const addressSections = document.querySelectorAll('.col-md-6 .border.p-3.bg-light');
    
    for (let section of addressSections) {
        if (section.dataset.originalContent) {
            section.innerHTML = section.dataset.originalContent;
            delete section.dataset.originalContent;
        }
    }
    
    // Restore addresses in Items by Company section
    const companySections = document.querySelectorAll('.mb-4 .border-bottom');
    
    companySections.forEach(section => {
        const addressElement = section.querySelector('small.text-muted');
        if (addressElement && addressElement.dataset.originalContent) {
            addressElement.innerHTML = addressElement.dataset.originalContent;
            delete addressElement.dataset.originalContent;
        }
    });
}
</script>

@endsection
