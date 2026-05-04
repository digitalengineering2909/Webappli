@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h4 class="mb-0">GSTR Draft - {{ implode(', ', $draftData['gst_types']) }} | {{ $draftData['financial_year'] }} | {{ $draftData['quarter'] }}</h4>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <strong>GST Type(s):</strong> 
                            @foreach($draftData['gst_types'] as $index => $gstType)
                                <span class="badge bg-primary me-1">{{ $gstType }}</span>
                            @endforeach
                        </div>
                        <div class="col-md-3">
                            <strong>Financial Year:</strong> {{ $draftData['financial_year'] }}
                        </div>
                        <div class="col-md-3">
                            <strong>Quarter:</strong> {{ ucfirst($draftData['quarter']) }}
                        </div>
                        <div class="col-md-3">
                            <strong>Total Invoices:</strong> {{ count($draftData['selected_invoices']) }}
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>Invoice No</th>
                                    <th>Client Name</th>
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
                            <tbody>
                                @foreach($structuredData as $invoiceNo => $hsnGroups)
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
                                            
                                            <tr>
                                                <td class="align-middle invoice-header">
                                                    <strong>{{ $item->invoice_no }}</strong>
                                                </td>
                                                <td class="align-middle invoice-header">
                                                    {{ $item->client_name }}
                                                </td>
                                                <td class="align-middle invoice-header">
                                                    {{ $item->invoice_date }}
                                                </td>
                                                <td class="align-middle hsn-header">
                                                    <strong>{{ $item->hsn_gst }}</strong>
                                                </td>
                                                <td>{{ $item->item_description }}</td>
                                                <td class="text-center">{{ $item->quantity }}</td>
                                                <td class="text-right">{{ number_format($item->unit_price, 2) }}</td>
                                                <td class="text-right">{{ number_format($itemAmount, 2) }}</td>
                                                <td class="text-right">{{ number_format($item->igst, 2) }}</td>
                                                <td class="text-right">{{ number_format($item->cgst, 2) }}</td>
                                                <td class="text-right">{{ number_format($item->sgst, 2) }}</td>
                                                <td class="text-right">{{ number_format($itemTotal, 2) }}</td>
                                                <td class="text-center">{{ $item->gst_type ?? 'N/A' }}</td>
                                            </tr>
                                            
                                            @php $firstHsn = false; @endphp
                                        @endforeach
                                        
                                        {{-- HSN Total Row --}}
                                        <tr class="hsn-total-row">
                                            <td colspan="7" class="text-right"><strong>HSN {{ $hsnCode }} Total:</strong></td>
                                            <td class="text-right"><strong>{{ number_format($hsnTotalAmount, 2) }}</strong></td>
                                            <td class="text-right"><strong>{{ number_format($hsnTotalIgst, 2) }}</strong></td>
                                            <td class="text-right"><strong>{{ number_format($hsnTotalCgst, 2) }}</strong></td>
                                            <td class="text-right"><strong>{{ number_format($hsnTotalSgst, 2) }}</strong></td>
                                            <td class="text-right"><strong>{{ number_format($hsnGrandTotal, 2) }}</strong></td>
                                            <td></td>
                                        </tr>
                                        
                                        @php $firstInvoice = false; @endphp
                                    @endforeach
                                    
                                    {{-- Invoice Total Row --}}
                                    <tr class="invoice-total-row">
                                        <td colspan="7" class="text-right"><strong>Invoice {{ $invoiceNo }} Total:</strong></td>
                                        <td class="text-right"><strong>{{ number_format($invoiceTotalAmount, 2) }}</strong></td>
                                        <td class="text-right"><strong>{{ number_format($invoiceTotalIgst, 2) }}</strong></td>
                                        <td class="text-right"><strong>{{ number_format($invoiceTotalCgst, 2) }}</strong></td>
                                        <td class="text-right"><strong>{{ number_format($invoiceTotalSgst, 2) }}</strong></td>
                                        <td class="text-right"><strong>{{ number_format($invoiceGrandTotal, 2) }}</strong></td>
                                        <td></td>
                                    </tr>
                                    
                                    {{-- Empty row for spacing --}}
                                    <tr class="spacing-row">
                                        <td colspan="13">&nbsp;</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Summary Section -->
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
                                            <td class="text-right">{{ number_format($totalAmount, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Total IGST:</strong></td>
                                            <td class="text-right">{{ number_format($totalIgst, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Total CGST:</strong></td>
                                            <td class="text-right">{{ number_format($totalCgst, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Total SGST:</strong></td>
                                            <td class="text-right">{{ number_format($totalSgst, 2) }}</td>
                                        </tr>
                                        <tr class="table-success">
                                            <td><strong>Grand Total:</strong></td>
                                            <td class="text-right"><strong>{{ number_format($grandTotal, 2) }}</strong></td>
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
                                            <td><strong>GST Type(s):</strong></td>
                                            <td>
                                                @foreach($draftData['gst_types'] as $gstType)
                                                    <span class="badge bg-primary me-1">{{ $gstType }}</span>
                                                @endforeach
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Financial Year:</strong></td>
                                            <td>{{ $draftData['financial_year'] }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Quarter:</strong></td>
                                            <td>{{ ucfirst($draftData['quarter']) }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Total Invoices:</strong></td>
                                            <td>{{ count($draftData['selected_invoices']) }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Total Line Items:</strong></td>
                                            <td>{{ $invoiceDetails->count() }}</td>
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
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="row mt-3">
        <div class="col-12 text-center">
            <form method="POST" action="{{ route('gstr.prepare.final') }}" style="display: inline;">
                @csrf
                <button type="submit" class="btn btn-success btn-lg" onclick="return confirm('Are you sure you want to prepare GSTR? This action cannot be undone.')">
                    <i class="fas fa-check"></i> Prepare GSTR
                </button>
            </form>
            <a href="{{ route('gstr.prepare') }}" class="btn btn-secondary btn-lg ml-2">
                <i class="fas fa-arrow-left"></i> Back to Selection
            </a>
        </div>
    </div>
</div>

<style>
.table th {
    background-color: #343a40;
    color: white;
    font-weight: bold;
}

.table td {
    vertical-align: middle;
}

.align-middle {
    vertical-align: middle !important;
}

.card-header h4, .card-header h5 {
    margin: 0;
    color: white;
}

.card-header.bg-info {
    background-color: #17a2b8 !important;
}

.table-success {
    background-color: #d4edda;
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
</style>
@endsection