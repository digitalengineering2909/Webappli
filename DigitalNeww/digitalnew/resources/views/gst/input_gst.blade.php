@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">

    <!-- Filter Form -->
    <div class="card mb-3">
        <div class="card-header bg-primary text-white">
            <form method="GET" action="{{ route('input-gst.index') }}" class="d-flex align-items-center flex-wrap">
                <!-- Financial Year -->
                <select style="width:150px;" class="rounded border border-dark p-1 me-2" id="financial_year" name="financial_year">
                    <option value="">Financial Year</option>
                    @foreach($financialYears as $fy)
                        <option value="{{ $fy }}" {{ $fy == $selectedFinancialYear ? 'selected' : '' }}>{{ $fy }}</option>
                    @endforeach
                </select>

                <label class="me-2">From</label>
                <input type="date" name="from_date" value="{{ request('from_date') }}" class="form-control me-2" style="max-width: 200px;">
                
                <label class="me-2">To</label>
                <input type="date" name="to_date" value="{{ request('to_date') }}" class="form-control me-2" style="max-width: 200px;">

                <button type="submit" class="btn btn-light">Search</button>
            </form>
        </div>
    </div>

    <!-- Invoice Table -->
    <div class="card">
        <div class="card-body">
            <table id="invoiceTable" class="table table-bordered table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Client Name</th>
                        <th>Invoice No</th>
                        <th>Invoice Date</th>
                        <th>Amount</th>
                        <th>GST Amount</th>
                        <th>Total Amount</th>
                        <th>Payment</th>
                        <th>Invoice Paid</th>
                        <th>Input GST Paid</th>
                        <th>Print</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $invoice)
                        <tr>
                            <td>{{ $invoice->company_name }}</td>
                            <td>{{ $invoice->invoice_no }}</td>
                            <td>{{ $invoice->invoice_date }}</td>
                            <td>{{ number_format($invoice->amount, 2) }}</td>
                            <td>{{ number_format($invoice->gst_amount, 2) }}</td>
                            <td>{{ number_format($invoice->total_amount, 2) }}</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-success btn-pay" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#paymentModal"
                                        data-invoice-id="{{ $invoice->id }}"
                                        data-total-amount="{{ $invoice->total_amount }}"
                                        data-paid-amount="{{ $invoice->pay_amount ?? 0 }}"
                                        data-company-name="{{ $invoice->company_name }}">
                                    <i class="fas fa-credit-card"></i> Pay
                                </button>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-primary btn-invoice-paid" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#invoicePaymentDetailsModal"
                                        data-invoice-id="{{ $invoice->id }}"
                                        data-company-name="{{ $invoice->company_name }}">
                                    ₹{{ number_format($invoice->pay_amount ?? 0, 2) }}
                                </button>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-info btn-input-gst-paid" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#inputGstPaymentDetailsModal"
                                        data-invoice-id="{{ $invoice->id }}"
                                        data-company-name="{{ $invoice->company_name }}">
                                    ₹{{ number_format($invoice->input_gst_paid ?? 0, 2) }}
                                </button>
                            </td>
                            <td>
                                <a href="{{ url('create_invoice_print/'.$invoice->invoice_no) }}">Print</a> 
                            </td>
                            <td class="text-center">
                                @php
                                    $canDelete = false;
                                    try {
                                        // Check if user is admin (ID 1 or 2) OR has delete permission
                                        if (auth()->id() == 1 || auth()->id() == 2) {
                                            $canDelete = true;
                                        } else {
                                            $canDelete = auth()->check() && method_exists(auth()->user(), 'hasPermission') && auth()->user()->hasPermission('delete_invoices');
                                        }
                                    } catch (\Exception $e) {
                                        $canDelete = false;
                                    }
                                @endphp
                                
                                @if($canDelete)
                                    <form method="POST" action="{{ route('invoices.destroy', $invoice->id) }}" onsubmit="return confirm('Delete this invoice?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11">No records found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

    <!-- Summary Card -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0"><i class="fas fa-chart-bar"></i> Financial Year Summary ({{ $selectedFinancialYear }})</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="text-center">
                                <h4 class="text-primary">₹{{ number_format($totalGst, 2) }}</h4>
                                <p class="mb-0">Total GST Amount</p>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="text-center">
                                <h4 class="text-success">₹{{ number_format($grandTotal, 2) }}</h4>
                                <p class="mb-0">Total Sell Amount</p>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="text-center">
                                <h4 class="text-primary">₹{{ number_format($totalInvoicePaid, 2) }}</h4>
                                <p class="mb-0">Total Invoice Paid</p>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="text-center">
                                <h4 class="text-info">₹{{ number_format($totalInputGstPaid, 2) }}</h4>
                                <p class="mb-0">Total Input GST Paid</p>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="text-center">
                                <h4 class="text-warning">₹{{ number_format($totalDue, 2) }}</h4>
                                <p class="mb-0">Total Due Amount</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h5 class="modal-title text-white" id="paymentModalLabel">Input GST Payment Box</h5>
                <table style="margin-left:40%;" class="text-white" style="border-collapse: collapse;">
                    <thead>
                        <tr>
                            <th scope="col" style="padding-left: 1.5rem;">Amount</th>
                            <th scope="col" style="padding-left: 1.5rem;">Paid</th>
                            <th scope="col" style="padding-left: 1.5rem;">Due</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td style="padding-left: 1.5rem;"><label id="label1" class="form-label">₹0.00</label></td>
                            <td style="padding-left: 1.5rem;"><label id="label2" class="form-label">₹0.00</label></td>
                            <td style="padding-left: 1.5rem;"><label id="label3" class="form-label">₹0.00</label></td>
                        </tr>
                    </tbody>
                </table>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('input-gst.payment.store') }}" method="POST" id="paymentForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="item_id" id="payment_item_id">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="payment_date" class="form-label">Payment Date</label>
                                <input type="date" class="form-control" id="payment_date" name="payment_date" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="igst" class="form-label">IGST</label>
                                <input type="number" class="form-control" step="0.01" name="igst" id="igst" required onblur="calculateTotal()" value="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="cgst" class="form-label">CGST</label>
                                <input type="number" class="form-control" step="0.01" name="cgst" id="cgst" required onblur="calculateTotal()" value="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="sgst" class="form-label">SGST</label>
                                <input type="number" class="form-control" step="0.01" name="sgst" id="sgst" required onblur="calculateTotal()" value="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="amount" class="form-label">Amount</label>
                                <input type="number" class="form-control" step="0.01" name="amount" id="payment_amount" required onblur="calculateTotal()">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="total_amount" class="form-label">Total Amount</label>
                                <input type="number" class="form-control" step="0.01" name="total_amount" id="total_amount" required readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="remarks" class="form-label">Remarks</label>
                                <textarea style="height:10px;" class="form-control" name="remarks" id="remarks" rows="3"></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="upload" class="form-label">Upload</label>
                                <input type="file" class="form-control" accept=".pdf,.jpg,.jpeg,.png" name="upload" id="upload">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="submitPaymentForm()">Save Payment</button>
            </div>
        </div>
    </div>
</div>

<!-- Invoice Payment Details Modal -->
<div class="modal fade" id="invoicePaymentDetailsModal" tabindex="-1" aria-labelledby="invoicePaymentDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title text-white" id="invoicePaymentDetailsModalLabel">Invoice Payment Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered" id="invoicePaymentDetailsTable">
                        <thead class="table-dark">
                            <tr>
                                <th>Payment Date</th>
                                <th>Payment Mode</th>
                                <th>Account No</th>
                                <th>Amount</th>
                                <th>TDS Amount</th>
                                <th>Other Amount</th>
                                <th>Amount Type</th>
                                <th>Reference No</th>
                                <th>Remarks</th>
                                <th>Download</th>
                            </tr>
                        </thead>
                        <tbody id="invoicePaymentDetailsBody">
                            <!-- Content will be populated via JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Input GST Payment Details Modal -->
<div class="modal fade" id="inputGstPaymentDetailsModal" tabindex="-1" aria-labelledby="inputGstPaymentDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title text-white" id="inputGstPaymentDetailsModalLabel">Input GST Payment Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered" id="inputGstPaymentDetailsTable">
                        <thead class="table-dark">
                            <tr>
                                <th>Payment Date</th>
                                <th>IGST</th>
                                <th>CGST</th>
                                <th>SGST</th>
                                <th>Amount</th>
                                <th>Total Amount</th>
                                <th>Remarks</th>
                                <th>Download</th>
                            </tr>
                        </thead>
                        <tbody id="inputGstPaymentDetailsBody">
                            <!-- Content will be populated via JavaScript -->
                        </tbody>
                    </table>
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
<script>
    $(document).ready(function () {
        $('#invoiceTable').DataTable({
            "pageLength": 10,
            "lengthMenu": [5, 10, 25, 50, 100],
            "ordering": true,
            "searching": true
        });

        // Handle pay button click
        $('.btn-pay').on('click', function() {
            const invoiceId = $(this).data('invoice-id');
            const totalAmount = parseFloat($(this).data('total-amount')) || 0;
            const paidAmount = parseFloat($(this).data('paid-amount')) || 0;
            
            // Update modal labels
            $('#label1').text('₹' + totalAmount.toFixed(2));
            $('#label2').text('₹' + paidAmount.toFixed(2));
            $('#label3').text('₹' + (totalAmount - paidAmount).toFixed(2));
            
            // Set hidden field
            $('#payment_item_id').val(invoiceId);
            
            // Clear form
            $('#paymentForm')[0].reset();
            $('#payment_item_id').val(invoiceId);
        });

        // Handle invoice paid amount button click
        $('.btn-invoice-paid').on('click', function() {
            const invoiceId = $(this).data('invoice-id');
            const companyName = $(this).data('company-name');
            
            // Update modal title
            $('#invoicePaymentDetailsModalLabel').text(`Invoice Payment Details - ${companyName}`);
            
            // Clear previous data and show loading
            $('#invoicePaymentDetailsBody').empty();
            $('#invoicePaymentDetailsBody').append('<tr><td colspan="10" class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading payment details...</td></tr>');
            
            // Fetch invoice payment details
            fetch(`/input-gst/${invoiceId}/invoice-payments`)
                .then(response => response.json())
                .then(data => {
                    $('#invoicePaymentDetailsBody').empty();
                    
                    if (data.error) {
                        $('#invoicePaymentDetailsBody').append(`<tr><td colspan="10" class="text-center text-danger">${data.error}</td></tr>`);
                        return;
                    }
                    
                    const payments = data.payments || [];
                    
                    if (payments.length > 0) {
                        payments.forEach(payment => {
                            // Format date to show only YYYY-MM-DD
                            const paymentDate = new Date(payment.payment_date).toISOString().split('T')[0];
                            
                            const row = `
                                <tr>
                                    <td>${paymentDate}</td>
                                    <td>${payment.payment_mode || ''}</td>
                                    <td>${payment.account_no || ''}</td>
                                    <td class="text-end">₹${parseFloat(payment.amount || 0).toFixed(2)}</td>
                                    <td class="text-end">₹${parseFloat(payment.tds_amount || 0).toFixed(2)}</td>
                                    <td class="text-end">₹${parseFloat(payment.other_amount || 0).toFixed(2)}</td>
                                    <td>${payment.amount_type || ''}</td>
                                    <td>${payment.reference_no || ''}</td>
                                    <td>${payment.remarks || ''}</td>
                                    <td class="text-center">
                                        ${payment.photo && payment.photo !== 'default_image.jpg' ? 
                                            `<a href="/invoice/payment/download/${payment.photo}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-download"></i> Download
                                            </a>` : 
                                            'No file'
                                        }
                                    </td>
                                </tr>
                            `;
                            $('#invoicePaymentDetailsBody').append(row);
                        });
                    } else {
                        $('#invoicePaymentDetailsBody').append('<tr><td colspan="10" class="text-center">No invoice payment details found</td></tr>');
                    }
                })
                .catch(error => {
                    console.error('Error fetching invoice payment details:', error);
                    $('#invoicePaymentDetailsBody').empty();
                    $('#invoicePaymentDetailsBody').append(`<tr><td colspan="10" class="text-center text-danger">Error loading data: ${error.message}</td></tr>`);
                });
        });

        // Handle input GST paid amount button click
        $('.btn-input-gst-paid').on('click', function() {
            const invoiceId = $(this).data('invoice-id');
            const companyName = $(this).data('company-name');
            
            // Update modal title
            $('#inputGstPaymentDetailsModalLabel').text(`Input GST Payment Details - ${companyName}`);
            
            // Clear previous data and show loading
            $('#inputGstPaymentDetailsBody').empty();
            $('#inputGstPaymentDetailsBody').append('<tr><td colspan="8" class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading payment details...</td></tr>');
            
            // Fetch input GST payment details
            fetch(`/input-gst/${invoiceId}/payments`)
                .then(response => response.json())
                .then(data => {
                    $('#inputGstPaymentDetailsBody').empty();
                    
                    if (data.error) {
                        $('#inputGstPaymentDetailsBody').append(`<tr><td colspan="8" class="text-center text-danger">${data.error}</td></tr>`);
                        return;
                    }
                    
                    const payments = data.payments || [];
                    
                     if (payments.length > 0) {
                         payments.forEach(payment => {
                             // Format date to show only YYYY-MM-DD
                             const paymentDate = new Date(payment.payment_date).toISOString().split('T')[0];
                             
                             const row = `
                                 <tr>
                                     <td>${paymentDate}</td>
                                     <td class="text-end">₹${parseFloat(payment.igst || 0).toFixed(2)}</td>
                                     <td class="text-end">₹${parseFloat(payment.cgst || 0).toFixed(2)}</td>
                                     <td class="text-end">₹${parseFloat(payment.sgst || 0).toFixed(2)}</td>
                                     <td class="text-end">₹${parseFloat(payment.amount || 0).toFixed(2)}</td>
                                     <td class="text-end">₹${parseFloat(payment.total_amount || 0).toFixed(2)}</td>
                                     <td>${payment.remarks || ''}</td>
                                     <td class="text-center">
                                         ${payment.photo && payment.photo !== 'default_image.jpg' ? 
                                             `<a href="/input-gst/payment/download/${payment.photo}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                 <i class="fas fa-download"></i> Download
                                             </a>` : 
                                             'No file'
                                         }
                                     </td>
                                 </tr>
                             `;
                             $('#inputGstPaymentDetailsBody').append(row);
                         });
                     } else {
                        $('#inputGstPaymentDetailsBody').append('<tr><td colspan="8" class="text-center">No input GST payment details found</td></tr>');
                    }
                })
                .catch(error => {
                    console.error('Error fetching input GST payment details:', error);
                    $('#inputGstPaymentDetailsBody').empty();
                    $('#inputGstPaymentDetailsBody').append(`<tr><td colspan="8" class="text-center text-danger">Error loading data: ${error.message}</td></tr>`);
                });
        });
    });

    // Function to calculate total amount
    function calculateTotal() {
        const igst = parseFloat($('#igst').val()) || 0;
        const cgst = parseFloat($('#cgst').val()) || 0;
        const sgst = parseFloat($('#sgst').val()) || 0;
        const amount = parseFloat($('#payment_amount').val()) || 0;
        
        const totalAmount = igst + cgst + sgst + amount;
        $('#total_amount').val(totalAmount.toFixed(2));
    }

    // Function to submit payment form
    function submitPaymentForm() {
        const form = document.getElementById('paymentForm');
        const formData = new FormData(form);
        
        // Show loading state
        const submitBtn = event.target;
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
        submitBtn.disabled = true;

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                $('#paymentModal').modal('hide');
                location.reload();
            } else {
                alert(data.message || 'Failed to record payment. Please try again.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred. Please try again.');
        })
        .finally(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        });
    }

    // Auto-submit form when financial year changes
    document.getElementById('financial_year').addEventListener('change', function() {
        this.form.submit();
    });
</script>
@endpush