

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-4">

    <!-- Filter Form -->
    <div class="card mb-3">
        <div class="card-header bg-primary text-white">
            <form method="GET" action="<?php echo e(route('invoices.index')); ?>" class="d-flex align-items-center flex-wrap">
                <!-- Financial Year -->
                <select style="width:150px;" class="rounded border border-dark p-1 me-2" id="financial_year" name="financial_year">
                    <option value="">Financial Year</option>
                    <?php $__currentLoopData = $financialYears; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($fy); ?>" <?php echo e($fy == $selectedFinancialYear ? 'selected' : ''); ?>><?php echo e($fy); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>

                <label class="me-2">From</label>
                <input type="date" name="from_date" value="<?php echo e(request('from_date')); ?>" class="form-control me-2" style="max-width: 200px;">
                
                <label class="me-2">To</label>
                <input type="date" name="to_date" value="<?php echo e(request('to_date')); ?>" class="form-control me-2" style="max-width: 200px;">

                <button type="submit" class="btn btn-light">Search</button>
            </form>
        </div>
    </div>

    <!-- Invoice Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="invoiceTable" class="table table-bordered table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Client Name</th>
                        <th>Invoice No</th>
                        <th>Invoice Date</th>
                        <th>Wing</th>
                        <th>Department</th>
                        <th>Post</th>
                        <th>Created By</th>
                        <th>Amount</th>
                        <th>GST Amount</th>
                        <th>Total Amount</th>
                        <th>Payment</th>
                        <th>Paid Amount</th>
                        <th>Print</th>
                        <th>Warranty</th>

                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $invoice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            // Get project data for this invoice
                            $project = \App\Models\AddProject::with(['assignedWing', 'assignedDepartment', 'post'])
                                ->where('project_no', $invoice->project_no)
                                ->first();
                        ?>
                        <tr>
                            <td><?php echo e($invoice->company_name); ?></td>
                            <td><?php echo e($invoice->invoice_no); ?></td>
                            <td><?php echo e($invoice->invoice_date); ?></td>
                            <td>
                                <?php if($project && $project->assignedWing): ?>
                                    <span class="badge bg-info"><?php echo e($project->assignedWing->name); ?></span>
                                <?php else: ?>
                                    <span class="text-muted">N/A</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($project && $project->assignedDepartment): ?>
                                    <span class="badge bg-secondary"><?php echo e($project->assignedDepartment->name); ?></span>
                                <?php else: ?>
                                    <span class="text-muted">N/A</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($project && $project->post): ?>
                                    <span class="badge bg-primary"><?php echo e($project->post->user); ?></span>
                                <?php else: ?>
                                    <span class="text-muted">N/A</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($invoice->creator_data): ?>
                                    <span class="text-success">
                                        <i class="fas fa-user"></i> <?php echo e($invoice->creator_data->name); ?>

                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">N/A</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo e(number_format($invoice->amount, 2)); ?></td>
                            <td><?php echo e(number_format($invoice->gst_amount, 2)); ?></td>
                            <td><?php echo e(number_format($invoice->total_amount, 2)); ?></td>
                            <td class="text-center">
                                <?php
                                    $totalAmount = $invoice->total_amount;
                                    $paidAmount = $invoice->pay_amount ?? 0;
                                    $isFullyPaid = $paidAmount >= $totalAmount;
                                ?>
                                
                                <?php if($isFullyPaid): ?>
                                    <button class="btn btn-sm btn-secondary" disabled>
                                        <i class="fas fa-check-circle"></i> Paid
                                    </button>
                                <?php else: ?>
                                    <button class="btn btn-sm btn-success btn-pay" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#paymentModal"
                                            data-invoice-id="<?php echo e($invoice->id); ?>"
                                            data-total-amount="<?php echo e($invoice->total_amount); ?>"
                                            data-paid-amount="<?php echo e($invoice->pay_amount ?? 0); ?>"
                                            data-company-name="<?php echo e($invoice->company_name); ?>">
                                        <i class="fas fa-credit-card"></i> Pay
                                    </button>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-primary btn-paid-amount" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#paymentDetailsModal"
                                        data-invoice-id="<?php echo e($invoice->id); ?>"
                                        data-paid-amount="<?php echo e($invoice->pay_amount ?? 0); ?>">
                                    ₹<?php echo e(number_format($invoice->pay_amount ?? 0, 2)); ?>

                                </button>
                            </td>
                            <td>
                                <a href="<?php echo e(url('create_invoice_print/'.$invoice->invoice_no)); ?>">Print</a> 
                                <!-- <a href="<?php echo e(url('create_invoice_print1/'.$invoice->invoice_no)); ?>">Print2</a> -->
                            </td>
                            <td>
                                <a href="<?php echo e(route('warranty.certificate', $invoice->invoice_no)); ?>" class="btn btn-sm btn-outline-info" target="_blank">
                                    <i class="fas fa-certificate"></i> Warranty
                                </a>
                            </td>

                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="14" class="text-center text-muted">
                                <i class="fas fa-info-circle me-2"></i>
                                No invoices found for the selected criteria
                                <br>
                                <small>Try adjusting the financial year or date range filters</small>
                            </td>
                        </tr>
                    <?php endif; ?>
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
                    <h6 class="mb-0"><i class="fas fa-chart-bar"></i> Financial Year Summary (<?php echo e($selectedFinancialYear); ?>)</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="text-center">
                                <h4 class="text-primary">₹<?php echo e(number_format($totalGst, 2)); ?></h4>
                                <p class="mb-0">Total GST Amount</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h4 class="text-success">₹<?php echo e(number_format($grandTotal, 2)); ?></h4>
                                <p class="mb-0">Total Sell Amount</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h4 class="text-primary">₹<?php echo e(number_format($totalPaid, 2)); ?></h4>
                                <p class="mb-0">Total Paid Amount</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h4 class="text-warning">₹<?php echo e(number_format($totalDue, 2)); ?></h4>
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
                <h5 class="modal-title text-white" id="paymentModalLabel">Payment Box</h5>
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
                <form action="<?php echo e(route('invoice.payment.store')); ?>" method="POST" id="paymentForm" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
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
                                <label for="payment_mode" class="form-label">Payment Mode</label>
                                <select class="form-control" name="payment_mode" id="payment_mode" required>
                                    <option value="">Select payment mode</option>
                                    <?php $__currentLoopData = $paymentModes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mode): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($mode->payment_mode); ?>"><?php echo e($mode->payment_mode); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="account_no" class="form-label">Account No</label>
                                <input type="text" class="form-control" name="account_no" id="account_no">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="amount" class="form-label">Amount</label>
                                <input type="number" class="form-control" step="0.01" name="amount" id="payment_amount" required onblur="validatePaymentAmount()">
                                <p id="pamount" style="color: red; display: none;">Invalid amount</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="refrence_no" class="form-label">Reference No</label>
                                <input type="text" class="form-control" name="reference_no" id="refrence_no">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tds_amount" class="form-label">TDS Amount</label>
                                <input type="number" class="form-control" step="0.01" name="tds_amount" id="tds_amount" value="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="other_amount" class="form-label">Other Amount</label>
                                <input type="number" class="form-control" step="0.01" name="other_amount" id="other_amount" value="0">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="amount_type" class="form-label">Amount Type</label>
                                <select class="form-control" name="amount_type" id="amount_type">
                                    <option value="">Select Amount Type</option>
                                    <?php $__currentLoopData = $amountTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $amountType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($amountType->id); ?>"><?php echo e($amountType->amount_type); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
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

<!-- Payment Details Modal -->
<div class="modal fade" id="paymentDetailsModal" tabindex="-1" aria-labelledby="paymentDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title text-white" id="paymentDetailsModalLabel">Payment Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Payment Status Display -->
                <div class="row mb-3">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body py-3">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-credit-card text-primary me-3 fs-4"></i>
                                        <div>
                                            <h6 class="mb-0 text-muted">Overall Payment Status</h6>
                                            <span id="overallPaymentStatus">
                                                <span class="badge bg-secondary fs-6">Loading...</span>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="text-muted small">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Status based on total paid vs invoice amount
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered" id="paymentDetailsTable">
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
                        <tbody id="paymentDetailsBody">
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

<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<style>
/* Responsive table styles */
.table-responsive {
    overflow-x: auto;
}

/* Badge styles for new columns */
.badge {
    font-size: 0.75em;
}

/* Table cell padding adjustment */
.table td {
    padding: 0.5rem;
    vertical-align: middle;
}

/* Action buttons spacing */
.btn-group .btn {
    margin-right: 2px;
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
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
            const companyName = $(this).data('company-name');
            
            // Update modal labels
            $('#label1').text('₹' + totalAmount.toFixed(2));
            $('#label2').text('₹' + paidAmount.toFixed(2));
            $('#label3').text('₹' + (totalAmount - paidAmount).toFixed(2));
            
            // Set hidden field
            $('#payment_item_id').val(invoiceId);
            
            // Set max amount for payment
            $('#payment_amount').attr('max', totalAmount - paidAmount);
            
            // Clear form
            $('#paymentForm')[0].reset();
            $('#payment_item_id').val(invoiceId);
        });

        // Handle paid amount button click
        $('.btn-paid-amount').on('click', function() {
            const invoiceId = $(this).data('invoice-id');
            const paidAmount = parseFloat($(this).data('paid-amount')) || 0;
            
            // Update modal title
            $('#paymentDetailsModalLabel').text(`Payment Details - Total Paid: ₹${paidAmount.toFixed(2)}`);
            
            // Clear previous data and show loading
            $('#paymentDetailsBody').empty();
            $('#paymentDetailsBody').append('<tr><td colspan="10" class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading payment details...</td></tr>');
            
            // Fetch payment details
            fetch(`/invoice/${invoiceId}/payments`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    $('#paymentDetailsBody').empty();
                    
                    // Check if there's an error in the response
                    if (data.error) {
                        $('#overallPaymentStatus').html('<span class="badge bg-danger fs-6"><i class="fas fa-exclamation-triangle me-1"></i>Error</span>');
                        $('#paymentDetailsBody').append(`<tr><td colspan="10" class="text-center text-danger">${data.error}</td></tr>`);
                        return;
                    }
                    
                    const payments = data.payments || [];
                    const invoice = data.invoice || {};
                    
                    if (payments.length > 0) {
                        // Calculate overall payment status based on invoice totals
                        const totalAmount = parseFloat(invoice.total_amount) || 0;
                        const paidAmount = parseFloat(invoice.pay_amount) || 0;
                        
                        let overallStatus, statusClass, statusIcon;
                        
                        if (paidAmount >= totalAmount) {
                            overallStatus = 'Completed';
                            statusClass = 'bg-success';
                            statusIcon = 'fas fa-check-circle';
                        } else if (paidAmount > 0) {
                            overallStatus = 'Pending';
                            statusClass = 'bg-danger';
                            statusIcon = 'fas fa-clock';
                        } else {
                            overallStatus = 'No Payments';
                            statusClass = 'bg-secondary';
                            statusIcon = 'fas fa-exclamation-circle';
                        }
                        
                        // Update the overall status display with payment amounts
                        const remainingAmount = totalAmount - paidAmount;
                        const statusText = remainingAmount > 0 ? 
                            `${overallStatus} (₹${remainingAmount.toFixed(2)} remaining)` : 
                            overallStatus;
                        
                        $('#overallPaymentStatus').html(`<span class="badge ${statusClass} fs-6"><i class="${statusIcon} me-1"></i>${statusText}</span>`);
                        
                        payments.forEach(payment => {
                            const row = `
                                <tr>
                                    <td>${payment.payment_date}</td>
                                    <td>${payment.payment_mode}</td>
                                    <td>${payment.account_no || ''}</td>
                                    <td class="text-end">₹${parseFloat(payment.amount).toFixed(2)}</td>
                                    <td class="text-end">₹${parseFloat(payment.tds_amount || 0).toFixed(2)}</td>
                                    <td class="text-end">₹${parseFloat(payment.other_amount || 0).toFixed(2)}</td>
                                    <td>${payment.amount_type ? payment.amount_type.amount_type : ''}</td>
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
                            $('#paymentDetailsBody').append(row);
                        });
                    } else {
                        $('#overallPaymentStatus').html('<span class="badge bg-secondary fs-6"><i class="fas fa-exclamation-circle me-1"></i>No Payments</span>');
                        $('#paymentDetailsBody').append('<tr><td colspan="10" class="text-center">No payment details found</td></tr>');
                    }
                })
                .catch(error => {
                    console.error('Error fetching payment details:', error);
                    $('#paymentDetailsBody').empty();
                    $('#overallPaymentStatus').html('<span class="badge bg-danger fs-6"><i class="fas fa-exclamation-triangle me-1"></i>Error</span>');
                    $('#paymentDetailsBody').append(`<tr><td colspan="10" class="text-center text-danger">Error loading data: ${error.message}</td></tr>`);
                });
        });
    });

    // Function to validate payment amount
    function validatePaymentAmount() {
        const amount = parseFloat($('#payment_amount').val()) || 0;
        const maxAmount = parseFloat($('#payment_amount').attr('max')) || 0;
        
        if (amount <= 0 || amount > maxAmount) {
            $('#pamount').show();
            return false;
        } else {
            $('#pamount').hide();
            return true;
        }
    }

    // Function to submit payment form
    function submitPaymentForm() {
        if (!validatePaymentAmount()) {
            return;
        }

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
                // Show success message
                alert(data.message);
                
                // Close modal
                $('#paymentModal').modal('hide');
                
                // Reload page to show updated data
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
            // Reset button state
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        });
    }

    // Auto-submit form when financial year changes
    document.getElementById('financial_year').addEventListener('change', function() {
        this.form.submit();
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/invoice/invoice_show.blade.php ENDPATH**/ ?>