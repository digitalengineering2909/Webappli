@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <!-- Header -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-check-circle"></i> Delivery Challan Created Successfully
            </h5>
            <div>
                <a href="{{ route('purchase.dc.print', $totalDc->id) }}" class="btn btn-light btn-sm me-2" target="_blank">
                    <i class="fas fa-print"></i> Print DC
                </a>
                <a href="{{ route('purchase.dc.index') }}" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
            </div>
        </div>
    </div>

    <!-- DC Summary -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0"><i class="fas fa-info-circle"></i> DC Information</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-4"><strong>DC Number:</strong></div>
                        <div class="col-sm-8">{{ $totalDc->dc_number }}</div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4"><strong>Created Date:</strong></div>
                        <div class="col-sm-8">{{ \Carbon\Carbon::parse($totalDc->created_date)->format('d/m/Y') }}</div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4"><strong>Total Items:</strong></div>
                        <div class="col-sm-8">{{ $totalDc->detailDcs->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0"><i class="fas fa-calculator"></i> Financial Summary</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-4"><strong>Sub Total:</strong></div>
                        <div class="col-sm-8">₹{{ number_format($totalDc->grand_amount, 2) }}</div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4"><strong>CGST:</strong></div>
                        <div class="col-sm-8">₹{{ number_format($totalDc->grand_cgst, 2) }}</div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4"><strong>SGST:</strong></div>
                        <div class="col-sm-8">₹{{ number_format($totalDc->grand_sgst, 2) }}</div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4"><strong>IGST:</strong></div>
                        <div class="col-sm-8">₹{{ number_format($totalDc->grand_igst, 2) }}</div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-sm-4"><strong>Grand Total:</strong></div>
                        <div class="col-sm-8 fw-bold text-success">₹{{ number_format($totalDc->grand_total, 2) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- DC Details Table -->
    <div class="card">
        <div class="card-header bg-info text-white">
            <h6 class="mb-0"><i class="fas fa-list"></i> DC Line Items</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center">S.No</th>
                            <th class="text-left">Company</th>
                            <th class="text-left">Item Description</th>
                            <th class="text-center">HSN Code</th>
                            <th class="text-end">Rate</th>
                            <th class="text-end">Qty</th>
                            <th class="text-end">Amount</th>
                            <th class="text-end">CGST</th>
                            <th class="text-end">SGST</th>
                            <th class="text-end">IGST</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($totalDc->detailDcs as $index => $item)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="text-left">{{ $item->company_name }}</td>
                                <td class="text-left">{{ $item->item_description }}</td>
                                <td class="text-center">{{ $item->hsn_code }}</td>
                                <td class="text-end">₹{{ number_format($item->rate, 2) }}</td>
                                <td class="text-end">{{ number_format($item->quantity, 2) }}</td>
                                <td class="text-end">₹{{ number_format($item->amount, 2) }}</td>
                                <td class="text-end">₹{{ number_format($item->cgst, 2) }}</td>
                                <td class="text-end">₹{{ number_format($item->sgst, 2) }}</td>
                                <td class="text-end">₹{{ number_format($item->igst, 2) }}</td>
                                <td class="text-end fw-bold">₹{{ number_format($item->total, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="row mt-4">
        <div class="col-12 text-center">
            <a href="{{ route('purchase.dc.print', $totalDc->id) }}" class="btn btn-primary btn-lg me-3" target="_blank">
                <i class="fas fa-print"></i> Print Delivery Challan
            </a>
            <a href="{{ route('purchase.dc.total-created') }}" class="btn btn-info btn-lg me-3">
                <i class="fas fa-list"></i> View All Created DCs
            </a>
            <a href="{{ route('purchase.dc.index') }}" class="btn btn-secondary btn-lg">
                <i class="fas fa-arrow-left"></i> Back to DC Management
            </a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<style>
.table th {
    background-color: #343a40 !important;
    color: white !important;
    font-weight: 600;
}

.table td {
    vertical-align: middle;
}

.fw-bold {
    font-weight: 700 !important;
}

.text-success {
    color: #28a745 !important;
}
</style>
@endsection
