@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <!-- Header -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                <i class="fas fa-file-invoice"></i> Delivery Challan Draft
            </h5>
            <div>
                <button id="create-dc-btn" class="btn btn-success btn-sm me-2" disabled>
                    <i class="fas fa-plus"></i> Create DC
                </button>
                <button type="button" class="btn btn-info btn-sm me-2" data-bs-toggle="modal" data-bs-target="#addressModal">
                    <i class="fas fa-map-marker-alt"></i> Select Delivery Address
                </button>
                <button onclick="window.print()" class="btn btn-light btn-sm me-2">
                    <i class="fas fa-print"></i> Print
                </button>
                <a href="{{ route('purchase.dc.index') }}" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
            </div>
        </div>
    </div>

    <!-- Simple Address Modal -->
    <div class="modal fade" id="addressModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Select Delivery Address</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addressForm">
                        <div class="mb-3">
                            <label class="form-label">Company:</label>
                            <select class="form-control" id="companySelect" required>
                                <option value="">Select Company</option>
                                @foreach($groupedData as $companyName => $companyItems)
                                    <option value="{{ $companyName }}">{{ $companyName }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Delivery Address:</label>
                            <select class="form-control" id="addressSelect" disabled required>
                                <option value="">Select company first</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="applyAddress">Apply</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Hidden data for JavaScript -->
    <input type="hidden" id="selectedIds" value="{{ json_encode($selectedData->pluck('id')->toArray()) }}">

    <!-- Delivery Challan Content -->
    <div class="card" id="deliveryChallan">
        <div class="card-body">
            <!-- Company Header -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <h4 class="text-primary mb-3">DELIVERY CHALLAN</h4>
                    <div class="border p-3 bg-light">
                        <h6 class="mb-2"><strong>From:</strong></h6>
                        @if($yourCompany)
                            <p class="mb-1"><strong>{{ $yourCompany->company_name }}</strong></p>
                            <p class="mb-1">{{ $yourCompany->address }}</p>
                            <p class="mb-1">{{ $yourCompany->city }}, {{ $yourCompany->state_name }} - {{ $yourCompany->pin_code }}</p>
                            <p class="mb-1">Phone: {{ $yourCompany->mobile_no }}</p>
                            <p class="mb-0">Email: {{ $yourCompany->email_id }}</p>
                            @if($yourCompany->gst_number)
                                <p class="mb-0">GST: {{ $yourCompany->gst_number }}</p>
                            @endif
                        @else
                            <p class="mb-1"><strong>Company Name Not Found</strong></p>
                            <p class="mb-1">Please check CompanyGst table with ID = 1</p>
                        @endif
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="text-end">
                        <div class="border p-3 bg-light">
                            <h6 class="mb-2"><strong>DC No:</strong> <span id="dc-number">Temp</span></h6>
                            <h6 class="mb-2"><strong>Date:</strong> <input type="date" id="dc-date" class="form-control form-control-sm d-inline-block w-auto"></h6>
                            <h6 class="mb-0"><strong>Total Items:</strong> {{ $selectedData->count() }}</h6>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Items by Company -->
            @foreach($groupedData as $companyName => $companyItems)
                <div class="mb-4">
                    <div class="border-bottom pb-2 mb-3">
                        <h5 class="text-secondary mb-2">
                            <i class="fas fa-building"></i style="color: #a8329e;"> {{ $companyName }}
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
                                        @if($company->gst_number)
                                            <strong>GST:</strong> {{ $company->gst_number }}
                                        @endif
                                        @if($company->mobile_no)
                                            | <strong>Phone:</strong> {{ $company->mobile_no }}
                                        @endif
                                    </small>
                                </div>
                            </div>
                            <div class="row mt-2 delivery-address-row" data-company="{{ $companyName }}" style="display: none;">
                                <div class="col-md-12">
                                    <small class="text-dark">
                                        <strong>Delivery Address:</strong> <span class="delivery-address-text"></span>
                                    </small>
                                </div>
                            </div>
                        @else
                            <small class="text-dark">Company details not found in CompanyGst table</small>
                        @endif
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped dc-table">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-center" style="width: 5%; min-width: 50px;">S.No</th>
                                    <th class="text-left" style="width: 20%; min-width: 150px;">Item Description</th>
                                    <th class="text-center" style="width: 10%; min-width: 100px;">HSN Code</th>
                                    <th class="text-center" style="width: 10%; min-width: 100px;">Denom</th>
                                    <th class="text-end" style="width: 8%; min-width: 80px;">Rate</th>
                                    <th class="text-end" style="width: 8%; min-width: 80px;">Qty</th>
                                    <th class="text-end" style="width: 10%; min-width: 100px;">Amount</th>
                                    <th class="text-center" style="width: 6%; min-width: 60px;">GST%</th>
                                    <th class="text-end" style="width: 8%; min-width: 80px;">CGST</th>
                                    <th class="text-end" style="width: 8%; min-width: 80px;">SGST</th>
                                    <th class="text-end" style="width: 8%; min-width: 80px;">IGST</th>
                                    <th class="text-end" style="width: 10%; min-width: 100px;">Total</th>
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
                                        // Use actual GST values from database
                                        $cgst = $item->cgst ?? 0;
                                        $sgst = $item->sgst ?? 0;
                                        $igst = $item->igst ?? 0;
                                        
                                        // Calculate GST percentage for display (from CGST or IGST)
                                        $gstPercentage = 0;
                                        if ($igst > 0) {
                                            // IGST case - calculate percentage from IGST
                                            $gstPercentage = ($igst / $item->amount) * 100;
                                        } elseif ($cgst > 0) {
                                            // CGST/SGST case - calculate percentage from CGST (multiply by 2)
                                            $gstPercentage = (($cgst * 2) / $item->amount) * 100;
                                        }
                                        
                                        $totalWithGst = $item->amount + $cgst + $sgst + $igst;
                                        
                                        // Add to company totals
                                        $companyTotal += $item->amount;
                                        $companyCgst += $cgst;
                                        $companySgst += $sgst;
                                        $companyIgst += $igst;
                                        $companyGrandTotal += $totalWithGst;
                                    @endphp
                                    
                                    <tr class="dc-table-row">
                                        <td class="text-center">{{ $index + 1 }}</td>
                                        <td class="text-left">{{ $item->description }}</td>
                                        <td class="text-center">{{ $item->hsn_code }}</td>
                                        <td class="text-center">{{ $item->denom }}</td>
                                        <td class="text-end">₹{{ number_format($item->rate, 2) }}</td>
                                        <td class="text-end">{{ number_format($item->quantity, 2) }}</td>
                                        <td class="text-end">₹{{ number_format($item->amount, 2) }}</td>
                                        <td class="text-center">{{ $gstPercentage }}%</td>
                                        <td class="text-end">₹{{ number_format($item->cgst, 2) }}</td>
                                        <td class="text-end">₹{{ number_format($item->sgst, 2) }}</td>
                                        <td class="text-end">₹{{ number_format($item->igst, 2) }}</td>
                                        <td class="text-end fw-bold">₹{{ number_format($item->total, 2) }}</td>
                                    </tr>
                                @endforeach
                                
                                <!-- Company Total Row -->
                                <tr class="table-info fw-bold dc-total-row">
                                    <td colspan="7" class="text-end">Company Total:</td>
                                    <td class="text-center">-</td>
                                    <td class="text-end">₹{{ number_format($companyCgst, 2) }}</td>
                                    <td class="text-end">₹{{ number_format($companySgst, 2) }}</td>
                                    <td class="text-end">₹{{ number_format($companyIgst, 2) }}</td>
                                    <td class="text-end">₹{{ number_format($companyGrandTotal, 2) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach

            <!-- Grand Total Section -->
            @php
                $grandTotal = 0;
                $grandCgst = 0;
                $grandSgst = 0;
                $grandIgst = 0;
                $grandTotalWithGst = 0;
                
                foreach($selectedData as $item) {
                    // Use actual GST values from database
                    $cgst = $item->cgst ?? 0;
                    $sgst = $item->sgst ?? 0;
                    $igst = $item->igst ?? 0;
                    
                    $totalWithGst = $item->amount + $cgst + $sgst + $igst;
                    
                    $grandTotal += $item->amount;
                    $grandCgst += $cgst;
                    $grandSgst += $sgst;
                    $grandIgst += $igst;
                    $grandTotalWithGst += $totalWithGst;
                }
            @endphp

            <div class="row mt-4">
                <div class="col-md-8">
                    <div class="border p-3 bg-light">
                        <h6 class="mb-2"><strong>Terms & Conditions:</strong></h6>
                        <ul class="mb-0 small">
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
                            <span>₹{{ number_format($grandTotal, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>CGST:</span>
                            <span>₹{{ number_format($grandCgst, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>SGST:</span>
                            <span>₹{{ number_format($grandSgst, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>IGST:</span>
                            <span>₹{{ number_format($grandIgst, 2) }}</span>
                        </div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between fw-bold">
                            <span>TOTAL:</span>
                            <span>₹{{ number_format($grandTotalWithGst, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Signature Section -->
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="border-top pt-3">
                        <h6 class="mb-3"><strong>Prepared By:</strong></h6>
                        <p class="mb-1">Name: _________________</p>
                        <p class="mb-1">Designation: _________________</p>
                        <p class="mb-0">Date: _________________</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="border-top pt-3">
                        <h6 class="mb-3"><strong>Authorized Signature:</strong></h6>
                        <p class="mb-1">Name: _________________</p>
                        <p class="mb-1">Designation: _________________</p>
                        <p class="mb-0">Date: _________________</p>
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
    .card-header .btn,
    .card-header a {
        display: none !important;
    }
    
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    
    .dc-table {
        font-size: 11px !important;
        width: 100% !important;
        table-layout: fixed !important;
    }
    
    .dc-table th,
    .dc-table td {
        padding: 3px 2px !important;
        border: 1px solid #000 !important;
        vertical-align: middle !important;
        word-wrap: break-word !important;
    }
    
    .dc-table th {
        background-color: #f8f9fa !important;
        color: #000 !important;
        font-weight: bold !important;
    }
    
    .dc-table-row td {
        font-size: 10px !important;
    }
    
    .dc-total-row td {
        font-weight: bold !important;
        background-color: #f8f9fa !important;
    }
    
    body {
        font-size: 11px !important;
    }
    
    .container-fluid {
        padding: 0 !important;
    }
    
    .table-responsive {
        overflow: visible !important;
    }
}

/* Screen Styles */
#deliveryChallan {
    font-family: 'Arial', sans-serif;
}

/* Table Container */
.table-responsive {
    overflow-x: auto;
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
}

/* Main Table Styling */
.dc-table {
    width: 100%;
    table-layout: fixed;
    border-collapse: collapse;
    margin-bottom: 0;
}

.dc-table th {
    background-color: #343a40 !important;
    color: white !important;
    font-size: 12px;
    font-weight: 600;
    padding: 10px 6px;
    border: 1px solid #495057;
    vertical-align: middle;
    text-align: center;
    white-space: nowrap;
}

.dc-table td {
    font-size: 12px;
    padding: 8px 6px;
    vertical-align: middle;
    border: 1px solid #dee2e6;
    word-wrap: break-word;
    overflow: hidden;
}

/* Specific Column Alignments */
.dc-table th:nth-child(1),
.dc-table td:nth-child(1) {
    text-align: center !important;
    width: 5% !important;
}

.dc-table th:nth-child(2),
.dc-table td:nth-child(2) {
    text-align: left !important;
    width: 20% !important;
}

.dc-table th:nth-child(3),
.dc-table td:nth-child(3) {
    text-align: center !important;
    width: 10% !important;
}

.dc-table th:nth-child(4),
.dc-table td:nth-child(4),
.dc-table th:nth-child(5),
.dc-table td:nth-child(5),
.dc-table th:nth-child(6),
.dc-table td:nth-child(6),
.dc-table th:nth-child(8),
.dc-table td:nth-child(8),
.dc-table th:nth-child(9),
.dc-table td:nth-child(9),
.dc-table th:nth-child(10),
.dc-table td:nth-child(10),
.dc-table th:nth-child(11),
.dc-table td:nth-child(11) {
    text-align: right !important;
}

.dc-table th:nth-child(7),
.dc-table td:nth-child(7) {
    text-align: center !important;
    width: 6% !important;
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
</style>

<script>
$(document).ready(function() {
    // Add print functionality
    window.print = function() {
        window.print();
    };
    
    // Handle date input change
    $('#dc-date').on('change', function() {
        const dateValue = $(this).val();
        const createBtn = $('#create-dc-btn');
        
        if (dateValue) {
            createBtn.prop('disabled', false);
        } else {
            createBtn.prop('disabled', true);
        }
    });
    
    // Handle Create DC button click
    $('#create-dc-btn').on('click', function() {
        const dateValue = $('#dc-date').val();
        
        if (!dateValue) {
            alert('Please select a date first.');
            return;
        }
        
        // Get selected data IDs
        const selectedIds = JSON.parse(document.getElementById('selectedIds').value);
        
        // Show loading state
        $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Creating...');
        
        // Prepare data
        const data = {
            _token: '{{ csrf_token() }}',
            dc_date: dateValue,
            selected_items: selectedIds
        };
        
        // Add delivery address if selected
        if (selectedDeliveryAddress) {
            data.delivery_address_id = selectedDeliveryAddress.id;
            data.delivery_address = `${selectedDeliveryAddress.company_address}, ${selectedDeliveryAddress.location}, ${selectedDeliveryAddress.state} - ${selectedDeliveryAddress.pin_code}`;
        }
        
        // Create DC
        $.ajax({
            url: '{{ route("purchase.dc.store") }}',
            method: 'POST',
            data: data,
            success: function(response) {
                if (response.success) {
                    // Redirect to created DC page
                    window.location.href = response.redirect_url;
                } else {
                    alert('Error creating DC: ' + response.message);
                    $('#create-dc-btn').prop('disabled', false).html('<i class="fas fa-plus"></i> Create DC');
                }
            },
            error: function(xhr) {
                alert('Error creating DC. Please try again.');
                $('#create-dc-btn').prop('disabled', false).html('<i class="fas fa-plus"></i> Create DC');
            }
        });
    });
    
    // Add any additional JavaScript functionality here
    console.log('Delivery Challan loaded');
    
    // Debug: Check if delivery address rows exist
    console.log('Delivery address rows found:', $('.delivery-address-row').length);
    $('.delivery-address-row').each(function() {
        console.log('Company:', $(this).data('company'));
    });
    
    // Simple address selection functionality
    let selectedDeliveryAddress = null;
    
    // Company select change
    $('#companySelect').on('change', function() {
        const companyName = $(this).val();
        const addressSelect = $('#addressSelect');
        
        if (companyName) {
            addressSelect.prop('disabled', false).html('<option value="">Loading...</option>');
            
            // Simple fetch
            fetch(`/get-addresses?company_name=${encodeURIComponent(companyName)}`)
                .then(response => response.json())
                .then(addresses => {
                    addressSelect.html('<option value="">Select Address</option>');
                    addresses.forEach(address => {
                        addressSelect.append(`<option value='${JSON.stringify(address)}'>${address.location} - ${address.company_address}</option>`);
                    });
                })
                .catch(() => {
                    addressSelect.html('<option value="">Error loading addresses</option>');
                });
        } else {
            addressSelect.prop('disabled', true).html('<option value="">Select company first</option>');
        }
    });
    
    // Apply address
    $('#applyAddress').on('click', function() {
        const addressData = $('#addressSelect').val();
        
        if (addressData) {
            const address = JSON.parse(addressData);
            selectedDeliveryAddress = address;
            
            // Show delivery address in company section
            const companyName = address.company_name;
            const deliveryText = `${address.company_address}, ${address.location}, ${address.state} - ${address.pin_code}`;
            
            // Find the delivery address row for this company using data attribute
            const deliveryRow = $(`.delivery-address-row[data-company="${companyName}"]`);
            if (deliveryRow.length > 0) {
                deliveryRow.find('.delivery-address-text').text(deliveryText);
                deliveryRow.show();
                console.log('Delivery address set for:', companyName);
            } else {
                console.log('Company not found:', companyName);
                console.log('Available companies:', $('.delivery-address-row').map(function() { return $(this).data('company'); }).get());
                
                // Fallback: Try to find by partial match
                const allRows = $('.delivery-address-row');
                let found = false;
                allRows.each(function() {
                    const rowCompany = $(this).data('company');
                    if (rowCompany && rowCompany.includes(companyName)) {
                        $(this).find('.delivery-address-text').text(deliveryText);
                        $(this).show();
                        found = true;
                        console.log('Found by partial match:', rowCompany);
                        return false; // break loop
                    }
                });
                
                if (!found) {
                    console.log('No matching company found, showing all available rows');
                    // Show all delivery address rows as fallback
                    $('.delivery-address-row').show();
                    $('.delivery-address-text').text(deliveryText);
                }
            }
            
            // Close modal
            $('#addressModal').modal('hide');
            alert('Delivery address selected!');
        } else {
            alert('Please select an address');
        }
    });
});
</script>
@endsection
