<?php $__env->startSection('content'); ?>
<div class="container-fluid">

    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">
                <i class="fas fa-money-bill-wave text-success me-2"></i>Purchase Request Payments
            </h1>
            <p class="text-muted mb-0">Requests under ₹50,000 can be paid directly &nbsp;|&nbsp; Requests ≥ ₹50,000 require approval first</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?php echo e(route('purchase-request.finalized')); ?>" class="btn btn-primary shadow-sm">
                <i class="fas fa-check-double me-1"></i>Finalized Page
            </a>
            <a href="<?php echo e(route('employee.portal.index')); ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Back to Portal
            </a>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            <i class="fas fa-check-circle me-2"></i><?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if($errors->any()): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
            <i class="fas fa-exclamation-circle me-2"></i>
            <ul class="mb-0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-light py-3">
            <h6 class="mb-0 fw-bold text-primary">
                <i class="fas fa-filter me-2"></i>Filters
            </h6>
        </div>
        <div class="card-body">
            <form action="<?php echo e(route('purchase-request.pay')); ?>" method="GET" id="filterForm">
                <div class="row g-3">
                    
                    <div class="col-md-3">
                        <label for="filter_from_date" class="form-label fw-semibold small">
                            <i class="fas fa-calendar-alt text-primary me-1"></i>From Date
                        </label>
                        <input type="date" class="form-control form-control-sm" 
                               id="filter_from_date" name="from_date" 
                               value="<?php echo e(request('from_date')); ?>">
                    </div>

                    
                    <div class="col-md-3">
                        <label for="filter_to_date" class="form-label fw-semibold small">
                            <i class="fas fa-calendar-check text-success me-1"></i>To Date
                        </label>
                        <input type="date" class="form-control form-control-sm" 
                               id="filter_to_date" name="to_date" 
                               value="<?php echo e(request('to_date')); ?>">
                    </div>

                    
                    <div class="col-md-3">
                        <label for="filter_payment_status" class="form-label fw-semibold small">
                            <i class="fas fa-money-bill-wave text-warning me-1"></i>Payment Status
                        </label>
                        <select class="form-select form-select-sm" id="filter_payment_status" name="payment_status">
                            <option value="">All Status</option>
                            <option value="paid" <?php echo e(request('payment_status') == 'paid' ? 'selected' : ''); ?>>Paid</option>
                            <option value="unpaid" <?php echo e(request('payment_status') == 'unpaid' ? 'selected' : ''); ?>>Unpaid (Remaining)</option>
                            <option value="partial" <?php echo e(request('payment_status') == 'partial' ? 'selected' : ''); ?>>Partially Paid</option>
                        </select>
                    </div>

                    
                    <div class="col-md-3">
                        <label for="filter_month" class="form-label fw-semibold small">
                            <i class="fas fa-calendar text-info me-1"></i>Month
                        </label>
                        <input type="month" class="form-control form-control-sm" 
                               id="filter_month" name="month" 
                               value="<?php echo e(request('month')); ?>">
                    </div>

                    
                    <div class="col-md-2">
                        <label for="filter_fy" class="form-label fw-semibold small">
                            <i class="fas fa-calendar-check text-info me-1"></i>Financial Year
                        </label>
                        <select class="form-select form-select-sm" id="filter_fy" name="financial_year">
                            <option value="">All FY</option>
                            <?php $__currentLoopData = $financialYears; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($fy['value']); ?>" <?php echo e(request('financial_year') == $fy['value'] ? 'selected' : ''); ?>>
                                    <?php echo e($fy['label']); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    
                    <div class="col-md-3">
                        <label for="filter_employee" class="form-label fw-semibold small">
                            <i class="fas fa-user text-primary me-1"></i>Employee
                        </label>
                        <select class="form-select form-select-sm select2-multiple" id="filter_employee" name="employee_id[]" multiple="multiple" data-placeholder="All Employees">
                            <?php
                                $selectedEmployees = is_array(request('employee_id')) ? request('employee_id') : (request('employee_id') ? [request('employee_id')] : []);
                            ?>
                            <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($emp->id); ?>" <?php echo e(in_array($emp->id, $selectedEmployees) ? 'selected' : ''); ?>>
                                    <?php echo e($emp->name); ?> (<?php echo e($emp->employee_id); ?>)
                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    
                    <div class="col-md-2">
                        <label for="filter_gst" class="form-label fw-semibold small">
                            <i class="fas fa-percentage text-success me-1"></i>GST Type
                        </label>
                        <select class="form-select form-select-sm" id="filter_gst" name="gst_type">
                            <option value="">All Types</option>
                            <option value="GST" <?php echo e(request('gst_type') == 'GST' ? 'selected' : ''); ?>>GST</option>
                            <option value="NON GST" <?php echo e(request('gst_type') == 'NON GST' ? 'selected' : ''); ?>>NON GST</option>
                        </select>
                    </div>

                    
                    <div class="col-md-3">
                        <label for="filter_location" class="form-label fw-semibold small">
                            <i class="fas fa-map-marker-alt text-warning me-1"></i>Location
                        </label>
                        <select class="form-select form-select-sm" id="filter_location" name="location_id">
                            <option value="">All Locations</option>
                            <?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($loc->id); ?>" <?php echo e(request('location_id') == $loc->id ? 'selected' : ''); ?>>
                                    <?php echo e($loc->name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    
                    <?php if($user->isAdmin() || $user->hasPermission('hr')): ?>
                    <div class="col-md-3">
                        <label for="filter_bank_account" class="form-label fw-semibold small text-primary">
                            <i class="fas fa-university me-1"></i>Bank Account
                        </label>
                        <select class="form-select form-select-sm" id="filter_bank_account" name="bank_account_id">
                            <option value="">All Bank Accounts</option>
                            <?php $__currentLoopData = $bankAccounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bank): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($bank->id); ?>" <?php echo e(request('bank_account_id') == $bank->id ? 'selected' : ''); ?> 
                                    <?php if($bank->category == 1): ?> class="fw-bold" <?php endif; ?>>
                                    <?php if($bank->category == 1): ?>
                                        🏢 <?php echo e($bank->account_holder); ?> - <?php echo e($bank->bank_name); ?> (<?php echo e($bank->account_no); ?>) [Company]
                                    <?php elseif($bank->employee_id): ?>
                                        👤 <?php echo e($bank->account_holder); ?> - <?php echo e($bank->bank_name); ?> (<?php echo e($bank->account_no); ?>) [Emp: <?php echo e($bank->employee_id); ?>]
                                    <?php else: ?>
                                        <?php echo e($bank->account_holder); ?> - <?php echo e($bank->bank_name); ?> (<?php echo e($bank->account_no); ?>)
                                    <?php endif; ?>
                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <?php endif; ?>

                    
                    <div class="col-md-3 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary btn-sm flex-grow-1">
                            <i class="fas fa-search me-1"></i>Filter
                        </button>
                        <a href="<?php echo e(route('purchase-request.pay')); ?>" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-redo"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-primary bg-opacity-10">
                <div class="card-body text-center">
                    <div class="text-primary fw-bold small mb-1"><i class="fas fa-rupee-sign me-1"></i>Total Amount</div>
                    <div class="h3 fw-bold text-dark mb-0">₹<?php echo e(number_format($totalRequestAmount, 2)); ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-success bg-opacity-10">
                <div class="card-body text-center">
                    <div class="text-success fw-bold small mb-1"><i class="fas fa-check-circle me-1"></i>Total Paid</div>
                    <div class="h3 fw-bold text-dark mb-0">₹<?php echo e(number_format($totalPaidAmountFiltered, 2)); ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-warning bg-opacity-10">
                <div class="card-body text-center">
                    <div class="text-warning fw-bold small mb-1"><i class="fas fa-hourglass-half me-1"></i>Total Remaining</div>
                    <div class="h3 fw-bold text-dark mb-0">₹<?php echo e(number_format($totalRequestAmount - $totalPaidAmountFiltered, 2)); ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow border-0">
        <div class="card-body p-0">
            <?php if($requests->count() > 0): ?>
                <div class="table-responsive">
                    <table id="paymentsTable" class="table table-hover align-middle mb-0">
                        <thead class="bg-success text-white">
                            <tr>
                                <th class="ps-4">#</th>
                                <th>Employee / Location</th>
                                <th>Timeline</th>
                                <th>Project / Client</th>
                                <th>Amount</th>
                                <th>Invoice</th>
                                <th>Status / Type</th>
                                <th>Paid</th>
                                <th>Remaining</th>
                                <th>Progress</th>
                                <th class="pe-4 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $requests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $req): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    // When bank filter is active, use bank-specific paid amount
                                    $bankFilterActive = request('bank_account_id') && isset($bankSpecificPaidAmounts[$req->id]);
                                    
                                    if ($bankFilterActive) {
                                        $totalPaid = $bankSpecificPaidAmounts[$req->id];
                                    } else {
                                        $totalPaid = $req->payments->sum('amount');
                                    }
                                    
                                    $remaining   = max(0, $req->amount - $totalPaid);
                                    $pct         = $req->amount > 0 ? min(100, ($totalPaid / $req->amount) * 100) : 0;
                                    $barColor    = $pct >= 100 ? 'bg-success' : ($pct >= 50 ? 'bg-info' : 'bg-warning');
                                    
                                    $hasNonCompanyPay = $req->payments->contains(function($p) {
                                        return $p->bank && $p->bank->category != 1;
                                    });
                                    $isRowReturned = $req->is_returned;
                                ?>
                                <tr class="<?php echo e($isRowReturned ? 'bg-danger bg-opacity-10 text-danger-emphasis' : ''); ?>">
                                    <td class="ps-4 text-muted small"><?php echo e($req->id); ?></td>
                                    <td>
                                        <div class="fw-bold text-nowrap"><?php echo e($req->employee->name ?? '—'); ?></div>
                                        <small class="text-muted d-block"><?php echo e($req->location->name ?? '—'); ?></small>
                                    </td>
                                    <td>
                                        <div class="text-nowrap small"><strong>Req:</strong> <?php echo e($req->request_date->format('d M y')); ?></div>
                                        <div class="text-nowrap small text-muted mt-1"><strong>Upd:</strong> <?php echo e($req->updated_at->format('d M y H:i')); ?></div>
                                    </td>
                                    <td>
                                        <div class="fw-bold"><?php echo e($req->project_name); ?></div>
                                        <small class="text-muted"><?php echo e($req->client_name); ?></small>
                                    </td>
                                    <td class="fw-bold <?php echo e($isRowReturned ? 'text-danger' : 'text-success'); ?> text-nowrap">
                                        <?php if($isRowReturned): ?>
                                            <span class="text-decoration-line-through text-muted small">₹<?php echo e(number_format($req->amount, 2)); ?></span><br>
                                            ₹0.00
                                        <?php else: ?>
                                            ₹<?php echo e(number_format($req->amount, 2)); ?>

                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if($req->attachment): ?>
                                            <a href="<?php echo e(asset('storage/' . $req->attachment)); ?>" target="_blank"
                                               class="btn btn-sm btn-outline-<?php echo e($req->attachment_type === 'pdf' ? 'danger' : 'primary'); ?>">
                                                <i class="fas fa-file<?php echo e($req->attachment_type === 'pdf' ? '-pdf' : '-image'); ?>"></i>
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-success px-2 py-1 small mb-1">
                                            <i class="fas fa-check-circle me-1"></i>Approved
                                        </span>
                                        <div class="mb-1">
                                            <span class="badge border <?php echo e($req->gst_type == 'GST' ? 'border-primary text-primary bg-primary bg-opacity-10' : 'border-secondary text-secondary bg-secondary bg-opacity-10'); ?> px-2 py-0 small" style="font-size: 0.7rem;">
                                                <?php echo e($req->gst_type ?: '—'); ?>

                                            </span>
                                        </div>
                                        <?php if($hasNonCompanyPay): ?>
                                            <div>
                                                <span class="badge bg-danger text-white px-2 py-1 pulse-warning" style="font-size: 0.72rem;">
                                                    <i class="fas fa-exclamation-triangle me-1"></i>NON-COMPANY PAY
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                        <?php if($req->is_finalized): ?>
                                            <div>
                                                <?php if($req->is_submitted): ?>
                                                    <span class="badge bg-primary text-white px-2 py-1" style="font-size: 0.72rem;">
                                                        <i class="fas fa-paper-plane me-1"></i>SUBMITTED
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-info text-white px-2 py-1" style="font-size: 0.72rem;">
                                                        <i class="fas fa-check-circle me-1"></i>READY
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                        <?php if($isRowReturned): ?>
                                            <div>
                                                <span class="badge bg-danger text-white px-2 py-1" style="font-size: 0.72rem;">
                                                    <i class="fas fa-undo me-1"></i>RETURNED
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-success fw-bold text-nowrap">₹<?php echo e(number_format($totalPaid, 2)); ?></td>
                                    <td class="<?php echo e(($remaining > 0 && !$isRowReturned) ? 'text-danger' : 'text-success'); ?> fw-bold text-nowrap">
                                        ₹<?php echo e($isRowReturned ? '0.00' : number_format($remaining, 2)); ?>

                                    </td>
                                    <td>
                                        <div class="progress" style="height:6px; width: 70px; border-radius:3px;">
                                            <div class="progress-bar <?php echo e($barColor); ?>" style="width:<?php echo e($pct); ?>%;"></div>
                                        </div>
                                        <small class="text-muted" style="font-size: 0.65rem;"><?php echo e(number_format($pct, 0)); ?>% paid</small>
                                    </td>
                                    <td class="pe-4 text-center">
                                        <div class="d-flex gap-1 justify-content-center flex-wrap" style="max-width: 150px;">
                                            <?php if($remaining > 0): ?>
                                            <button type="button"
                                                    class="btn btn-sm fw-bold btn-pay <?php echo e($totalPaid > 0 ? 'btn-warning' : 'btn-danger'); ?>"
                                                    data-id="<?php echo e($req->id); ?>"
                                                    data-project="<?php echo e($req->project_name); ?>"
                                                    data-client="<?php echo e($req->client_name); ?>"
                                                    data-employee="<?php echo e($req->employee->name ?? '—'); ?>"
                                                    data-location="<?php echo e($req->location->name ?? '—'); ?>"
                                                    data-date="<?php echo e($req->request_date->format('d M Y')); ?>"
                                                    data-description="<?php echo e($req->description); ?>"
                                                    data-total="<?php echo e(number_format($req->amount, 2)); ?>"
                                                    data-remaining="<?php echo e(number_format($remaining, 2)); ?>"
                                                    data-gst-type="<?php echo e($req->gst_type); ?>"
                                                    data-qr="<?php echo e($req->qr_attachment ? asset('storage/' . $req->qr_attachment) : ''); ?>"
                                                    data-pay-url="<?php echo e(route('purchase-request.pay.store', $req->id)); ?>">
                                                <i class="fas fa-rupee-sign me-1"></i>Pay
                                            </button>
                                            <?php elseif(!$req->is_finalized): ?>
                                                <?php
                                                    $isLocHead = Auth::user()->isLocationHeadFor($req->location_id);
                                                    $canFinalize = $isLocHead || Auth::user()->isAdmin() || Auth::user()->hasPermission('hr');
                                                ?>
                                                <?php if($canFinalize): ?>
                                                <button type="button" 
                                                        class="btn btn-sm btn-dark fw-bold btn-finalize-request"
                                                        data-id="<?php echo e($req->id); ?>"
                                                        data-project="<?php echo e($req->project_name); ?>"
                                                        data-finalize-url="<?php echo e(route('purchase-request.finalize', $req->id)); ?>">
                                                    <i class="fas fa-check-double me-1"></i>Finalize
                                                </button>
                                                <?php else: ?>
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check-circle me-1"></i>Paid
                                                </span>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <?php if($req->is_submitted): ?>
                                                    <span class="badge bg-primary">
                                                        <i class="fas fa-paper-plane me-1"></i>Submitted
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-info">
                                                        <i class="fas fa-check-circle me-1"></i>Ready
                                                    </span>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                            
                                            
                                            <?php if(Auth::user()->isAdmin() && !$isRowReturned): ?>
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-danger btn-return-request"
                                                        data-id="<?php echo e($req->id); ?>"
                                                        data-project="<?php echo e($req->project_name); ?>"
                                                        data-return-url="<?php echo e(route('purchase-request.return', $req->id)); ?>">
                                                    <i class="fas fa-undo"></i>
                                                </button>
                                            <?php endif; ?>

                                            
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-primary fw-bold btn-view-payments"
                                                    data-id="<?php echo e($req->id); ?>"
                                                    data-project="<?php echo e($req->project_name); ?>"
                                                    data-total="<?php echo e(number_format($req->amount, 2)); ?>"
                                                    data-payments-url="<?php echo e(route('purchase-request.payments.get', $req->id)); ?>">
                                                <i class="fas fa-eye me-1"></i>View
                                            </button>
                                            
                                            <?php if($req->attachment): ?>
                                            <a href="<?php echo e(asset('storage/' . $req->attachment)); ?>" target="_blank"
                                               class="btn btn-sm btn-outline-info fw-bold">
                                                <i class="fas fa-file-<?php echo e($req->attachment_type == 'pdf' ? 'pdf' : 'image'); ?> me-1"></i>Invoice
                                            </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-check-double fa-3x text-success mb-3 d-block"></i>
                    <h5 class="text-muted">No payable purchase requests found</h5>
                    <p class="text-muted">Requests under ₹50,000 appear here automatically. Requests ≥ ₹50,000 appear after approval.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>


<div class="modal fade" id="payModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-success text-white">
                <div>
                    <h5 class="modal-title fw-bold mb-0">
                        <i class="fas fa-money-bill-wave me-2"></i>Record Payment
                    </h5>
                    <small id="payModalSubtitle" class="opacity-75"></small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="payForm" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <div class="modal-body p-4">

                    
                    <div class="card border-0 bg-light mb-4">
                        <div class="card-header bg-secondary text-white py-2">
                            <i class="fas fa-info-circle me-2"></i>Purchase Request Details
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="text-muted small mb-0">Request ID</label>
                                    <div class="fw-bold" id="payRequestId">—</div>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-muted small mb-0">Request Date</label>
                                    <div class="fw-bold" id="payDate">—</div>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-muted small mb-0">Employee</label>
                                    <div class="fw-bold" id="payEmployee">—</div>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-muted small mb-0">Location</label>
                                    <div class="fw-bold" id="payLocation">—</div>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-muted small mb-0">Client Name</label>
                                    <div class="fw-bold" id="payClient">—</div>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-muted small mb-0">Project Name</label>
                                    <div class="fw-bold" id="payProject">—</div>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-muted small mb-0">GST Type</label>
                                    <div class="fw-bold" id="payGstType">—</div>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-muted small mb-0">Total Amount</label>
                                    <div class="fw-bold text-success" id="payTotal">—</div>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-muted small mb-0">QR Code</label>
                                    <div id="payInvoiceContainer" class="d-flex flex-column gap-2">
                                        <span id="payInvoiceText">—</span>
                                        <div id="payQRImage" class="mt-1" style="display:none;">
                                            <img id="payQRImg" src="" alt="QR Code" class="img-fluid border rounded" style="max-width: 250px;">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="text-muted small mb-0">Description</label>
                                    <div class="fw-normal" id="payDescription">—</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    
                    <div class="alert alert-warning border mb-4 py-2">
                        <div class="row text-center">
                            <div class="col-4">
                                <div class="text-muted small">Total Amount</div>
                                <div class="fw-bold fs-5" id="payTotalAmount">—</div>
                            </div>
                            <div class="col-4">
                                <div class="text-muted small">Already Paid</div>
                                <div class="fw-bold fs-5 text-success" id="payAlreadyPaid">—</div>
                            </div>
                            <div class="col-4">
                                <div class="text-muted small">Remaining</div>
                                <div class="fw-bold fs-5 text-danger" id="payRemaining">—</div>
                            </div>
                        </div>
                    </div>

                    <h6 class="fw-bold text-primary mb-3"><i class="fas fa-credit-card me-2"></i>Payment Details</h6>
                    <div class="row g-3">

                        
                        <div class="col-md-6">
                            <label for="bank_form_id" class="form-label fw-semibold">
                                <i class="fas fa-university text-primary me-1"></i>Select Bank
                                <span class="text-danger">*</span>
                            </label>
                            <select name="bank_form_id" id="bank_form_id" class="form-select" required>
                                <option value="">— Choose Bank —</option>
                                <?php $__currentLoopData = $banks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bank): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($bank->id); ?>">
                                        <?php echo e($bank->bank_name); ?>

                                        <?php if($bank->account_no): ?> — A/C: <?php echo e($bank->account_no); ?> <?php endif; ?>
                                        <?php if($bank->account_holder): ?> (<?php echo e($bank->account_holder); ?>) <?php endif; ?>
                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        
                        <div class="col-md-6">
                            <label for="payment_mode_id" class="form-label fw-semibold">
                                <i class="fas fa-credit-card text-info me-1"></i>Payment Mode
                                <span class="text-danger">*</span>
                            </label>
                            <select name="payment_mode_id" id="payment_mode_id" class="form-select" required>
                                <option value="">— Choose Mode —</option>
                                <?php $__currentLoopData = $paymentModes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mode): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($mode->id); ?>"><?php echo e($mode->payment_mode); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        
                        <div class="col-md-6">
                            <label for="pay_amount" class="form-label fw-semibold">
                                <i class="fas fa-rupee-sign text-success me-1"></i>Amount (₹)
                                <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">₹</span>
                                <input type="number" step="0.01" min="0.01"
                                       name="amount" id="pay_amount"
                                       class="form-control" placeholder="0.00" required>
                            </div>
                        </div>

                        
                        <div class="col-md-6">
                            <label for="pay_notes" class="form-label fw-semibold">
                                <i class="fas fa-sticky-note text-warning me-1"></i>Notes
                                <span class="text-muted fw-normal small">(optional)</span>
                            </label>
                            <input type="text" name="notes" id="pay_notes"
                                   class="form-control" placeholder="e.g. Installment 1 of 3">
                        </div>

                        
                        <div class="col-12">
                            <label for="pay_attachment" class="form-label fw-semibold">
                                <i class="fas fa-paperclip me-1" style="color:#6f42c1"></i>Upload Proof
                                <span class="text-muted fw-normal small">(optional – PDF or Image, max 10 MB)</span>
                            </label>
                            <input type="file" name="attachment" id="pay_attachment"
                                   class="form-control"
                                   accept=".pdf,.jpg,.jpeg,.png,.gif,.webp">
                        </div>

                        
                        <div class="col-12" id="payFilePreview" style="display:none;">
                            <div class="d-flex align-items-center gap-3 p-3 rounded border border-success bg-light">
                                <i class="fa-2x" id="payFileIcon"></i>
                                <div class="flex-grow-1">
                                    <div class="fw-bold" id="payFileName"></div>
                                    <small class="text-muted" id="payFileSize"></small>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal-footer border-0 bg-light">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success px-5 fw-bold">
                        <i class="fas fa-save me-2"></i>Save Payment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="viewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-primary text-white">
                <div>
                    <h5 class="modal-title fw-bold mb-0">
                        <i class="fas fa-history me-2"></i>Payment History
                    </h5>
                    <small id="viewModalSubtitle" class="opacity-75"></small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">

                
                <div class="row g-3 mb-4">
                    <div class="col-4">
                        <div class="card border-0 bg-light text-center py-3">
                            <div class="text-muted small">Total</div>
                            <div class="fw-bold fs-5" id="viewTotal">—</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card border-0 bg-success bg-opacity-10 text-center py-3">
                            <div class="text-muted small">Paid</div>
                            <div class="fw-bold fs-5 text-success" id="viewPaid">—</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card border-0 bg-danger bg-opacity-10 text-center py-3">
                            <div class="text-muted small">Remaining</div>
                            <div class="fw-bold fs-5 text-danger" id="viewRemaining">—</div>
                        </div>
                    </div>
                </div>

                
                <div class="mb-4">
                    <div class="d-flex justify-content-between small text-muted mb-1">
                        <span>Payment Progress</span>
                        <span id="viewPct">0%</span>
                    </div>
                    <div class="progress" style="height:12px;border-radius:6px;">
                        <div class="progress-bar bg-success" id="viewProgressBar" style="width:0%;border-radius:6px;transition:width .5s"></div>
                    </div>
                </div>

                
                <div id="viewPaymentsBody">
                    <div class="text-center py-4 text-muted">
                        <span class="spinner-border spinner-border-sm me-2"></span>Loading…
                    </div>
                </div>

            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="finalizeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-dark text-white">
                <div>
                    <h5 class="modal-title fw-bold mb-0">
                        <i class="fas fa-check-double me-2"></i>Finalize Request
                    </h5>
                    <small id="finalizeModalSubtitle" class="opacity-75"></small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="finalizeForm" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body p-4">
                    <p class="text-muted small mb-4">Please select the expense type to finalize this request. This action is permanent and will lock the record.</p>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Select Expense Type <span class="text-danger">*</span></label>
                        <div class="row g-3">
                            <div class="col-6">
                                <input type="radio" class="btn-check expense-type-radio" name="expense_type" id="exp_direct" value="Direct Expense" required autocomplete="off">
                                <label class="btn btn-outline-primary w-100 py-3 fw-bold" for="exp_direct">
                                    <i class="fas fa-tools d-block mb-2 fa-lg"></i>
                                    DIRECT EXPENSE
                                </label>
                            </div>
                            <div class="col-6">
                                <input type="radio" class="btn-check expense-type-radio" name="expense_type" id="exp_indirect" value="Indirect Expense" required autocomplete="off">
                                <label class="btn btn-outline-info w-100 py-3 fw-bold" for="exp_indirect">
                                    <i class="fas fa-building d-block mb-2 fa-lg"></i>
                                    INDIRECT EXPENSE
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3" id="expense_name_container" style="display: none;">
                        <label for="expense_name" class="form-label fw-bold">Select Expense Item <span class="text-danger">*</span></label>
                        <select name="expense_name" id="expense_name" class="form-select" required>
                            <option value="">— Choose Item —</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-dark px-4 fw-bold">
                        <i class="fas fa-lock me-2"></i>Confirm Finalize
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="returnModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-danger text-white">
                <div>
                    <h5 class="modal-title fw-bold mb-0">
                        <i class="fas fa-undo me-2"></i>Return Request
                    </h5>
                    <small id="returnModalSubtitle" class="opacity-75"></small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="returnForm" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body p-4">
                    <div class="alert alert-warning small mb-4">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Marking this request as <strong>Returned</strong> will set its active amount to ₹0 for accounting purposes. 
                        It will remain visible in records but marked as inactive.
                    </div>
                    
                    <div class="mb-3">
                        <label for="return_notes" class="form-label fw-bold">Return Reason / Notes <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="return_notes" id="return_notes" rows="4" required 
                                  placeholder="Why is this item being returned? (e.g. Order cancelled, item returned to vendor, etc.)"></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger px-4 fw-bold">
                        <i class="fas fa-undo me-2"></i>Confirm Return
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="updatePaymentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="updatePaymentForm">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title fw-bold">
                        <i class="fas fa-university me-2"></i>Reconcile to Company Bank
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info py-2 small">
                        Updating payment of <strong id="up_amount_display"></strong> previously from <strong id="up_prev_bank"></strong>.
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Company Bank Account <span class="text-danger">*</span></label>
                        <select name="bank_form_id" class="form-select form-select-sm" required>
                            <option value="">Select Company Bank</option>
                            <?php $__currentLoopData = $banks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if($b->category == 1): ?>
                                    <option value="<?php echo e($b->id); ?>"><?php echo e($b->bank_name); ?> - <?php echo e($b->account_no); ?></option>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Company Payment Date <span class="text-danger">*</span></label>
                        <input type="date" name="paid_at" class="form-control form-control-sm" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Payment Mode <span class="text-danger">*</span></label>
                        <select name="payment_mode_id" class="form-select form-select-sm" required>
                            <option value="">Select Mode</option>
                            <?php $__currentLoopData = $paymentModes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($pm->id); ?>"><?php echo e($pm->payment_mode); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">Notes (Optional)</label>
                        <textarea name="notes" class="form-control form-control-sm" rows="2" placeholder="Reconciliation notes..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-warning fw-bold">Update to Company Account</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $__env->startPush('styles'); ?>
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container--default .select2-selection--multiple {
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
        min-height: 31px;
    }
    .select2-container .select2-selection--multiple .select2-selection__choice {
        background-color: #0d6efd;
        border: none;
        color: white;
        font-size: 0.75rem;
        border-radius: 4px;
        padding: 0 4px;
        margin-top: 3px;
    }
    .select2-container .select2-selection--multiple .select2-selection__choice__remove {
        color: white;
        margin-right: 5px;
    }
    .select2-container .select2-selection--multiple .select2-selection__choice__remove:hover {
        background: transparent;
        color: #ffcccc;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<!-- DataTable CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<style>
    #paymentsTable {
        width: 100% !important;
        table-layout: fixed;
    }
    #paymentsTable th,
    #paymentsTable td {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        padding: 8px;
    }
    /* Project / Client column - show full text */
    #paymentsTable td:nth-child(4) {
        white-space: normal;
        word-wrap: break-word;
        overflow: visible;
        text-overflow: clip;
        max-width: 250px;
    }
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_processing,
    .dataTables_wrapper .dataTables_paginate {
        color: #333;
    }
    @keyframes pulse-red {
        0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.4); }
        70% { transform: scale(1.05); box-shadow: 0 0 0 10px rgba(220, 53, 69, 0); }
        100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); }
    }
    .pulse-warning {
        animation: pulse-red 2s infinite;
        display: inline-block;
    }
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const canReconcile = <?php echo json_encode($user->isAdmin() || $user->hasPermission('hr'), 15, 512) ?>;
    window.canReconcile = canReconcile;
    const allExpenses = <?php echo json_encode($allExpenses, 15, 512) ?>;

    const fmt = n => '₹' + parseFloat(n).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});

    // Initialize DataTable
    try {
        // Destroy existing instance
        if ($.fn.DataTable && $.fn.DataTable.isDataTable('#paymentsTable')) {
            $('#paymentsTable').DataTable().destroy();
        }
        
        // Accurate column count check for DataTable
        var headCols = $('#paymentsTable thead th').length;
        var bodyCols = $('#paymentsTable tbody tr:first td').length;
        
        console.log('DataTable Check - Headers:', headCols, 'TDs in first row:', bodyCols);
        
        if (headCols > 0 && headCols === bodyCols) {
            $('#paymentsTable').DataTable({
                scrollX: true,
                pageLength: 25,
                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                order: [[0, 'desc']], // Sort by ID
                columnDefs: [
                    { targets: [10], orderable: false } // Actions column (index 10 is the 11th column)
                ],
                language: {
                    search: "Search:",
                    lengthMenu: "Show _MENU_",
                    info: "Showing _START_ to _END_ of _TOTAL_"
                }
            });
        }
    } catch(error) {
        console.error('DataTable error:', error);
    }

    // Initialize Select2
    $('.select2-multiple').select2({
        placeholder: "Select Employees",
        allowClear: true,
        width: '100%'
    });

    // ─── PAY MODAL ──────────────────────────────────────────────
    document.querySelectorAll('.btn-pay').forEach(btn => {
        btn.addEventListener('click', function () {
            const id          = this.dataset.id;
            const project     = this.dataset.project;
            const client      = this.dataset.client;
            const employee    = this.dataset.employee;
            const location    = this.dataset.location;
            const date        = this.dataset.date;
            const description = this.dataset.description;
            const total       = this.dataset.total;
            const remaining   = this.dataset.remaining;
            const gstType     = this.dataset.gstType;
            const qr          = this.dataset.qr;
            const payUrl      = this.dataset.payUrl;

            // Populate Purchase Request Details
            document.getElementById('payModalSubtitle').textContent = project + ' — ' + client;
            document.getElementById('payRequestId').textContent   = '#' + id;
            document.getElementById('payDate').textContent       = date;
            document.getElementById('payEmployee').textContent   = employee;
            document.getElementById('payLocation').textContent   = location;
            document.getElementById('payClient').textContent     = client;
            document.getElementById('payProject').textContent    = project;
            document.getElementById('payGstType').textContent    = gstType;
            document.getElementById('payDescription').textContent = description;
            document.getElementById('payTotal').textContent      = '₹' + total;
            document.getElementById('payTotalAmount').textContent = '₹' + total;
            document.getElementById('payRemaining').textContent  = '₹' + remaining;

            // Show QR code if available
            const invoiceContainer = document.getElementById('payInvoiceContainer');
            const invoiceText = document.getElementById('payInvoiceText');
            const qrImage = document.getElementById('payQRImage');
            const qrImg = document.getElementById('payQRImg');
            
            if (qr) {
                // Always show as image (QR code)
                invoiceText.style.display = 'none';
                qrImage.style.display = 'block';
                qrImg.src = qr;
            } else {
                invoiceText.style.display = 'inline';
                qrImage.style.display = 'none';
                invoiceText.innerHTML = '<span class="text-muted">No QR code uploaded</span>';
            }

            // Fetch already-paid fresh from server
            fetch(`/portal/purchase-requests/${id}/payments`)
                .then(r => r.json())
                .then(data => {
                    document.getElementById('payAlreadyPaid').textContent = fmt(data.total_paid);
                });

            document.getElementById('payForm').action = payUrl;

            // Reset payment fields
            document.getElementById('bank_form_id').value    = '';
            document.getElementById('payment_mode_id').value = '';
            document.getElementById('pay_amount').value      = '';
            document.getElementById('pay_notes').value       = '';
            document.getElementById('pay_attachment').value  = '';
            document.getElementById('payFilePreview').style.display = 'none';

            new bootstrap.Modal(document.getElementById('payModal')).show();
        });
    });

    // File preview inside pay modal
    document.getElementById('pay_attachment').addEventListener('change', function () {
        const file = this.files[0];
        if (!file) { document.getElementById('payFilePreview').style.display = 'none'; return; }
        document.getElementById('payFileName').textContent = file.name;
        document.getElementById('payFileSize').textContent = (file.size / 1024).toFixed(1) + ' KB';
        const isPdf = file.type === 'application/pdf';
        document.getElementById('payFileIcon').className = isPdf
            ? 'fas fa-file-pdf fa-2x text-danger'
            : 'fas fa-file-image fa-2x text-primary';
        document.getElementById('payFilePreview').style.display = 'block';
    });

    // ─── VIEW MODAL ─────────────────────────────────────────────
    document.querySelectorAll('.btn-view-payments').forEach(btn => {
        btn.addEventListener('click', function () {
            const id          = this.dataset.id;
            const project     = this.dataset.project;
            const total       = parseFloat(this.dataset.total.replace(/,/g, ''));
            const paymentsUrl = this.dataset.paymentsUrl;

            document.getElementById('viewModalSubtitle').textContent = project;
            document.getElementById('viewTotal').textContent = fmt(total);
            document.getElementById('viewPaid').textContent  = '—';
            document.getElementById('viewRemaining').textContent = '—';
            document.getElementById('viewPct').textContent   = '0%';
            document.getElementById('viewProgressBar').style.width = '0%';
            document.getElementById('viewPaymentsBody').innerHTML =
                '<div class="text-center py-4 text-muted"><span class="spinner-border spinner-border-sm me-2"></span>Loading…</div>';

            new bootstrap.Modal(document.getElementById('viewModal')).show();

            fetch(paymentsUrl)
                .then(r => r.json())
                .then(data => {
                    const pct = data.total_amount > 0
                        ? Math.min(100, (data.total_paid / data.total_amount) * 100)
                        : 0;

                    document.getElementById('viewPaid').textContent      = fmt(data.total_paid);
                    document.getElementById('viewRemaining').textContent  = fmt(data.remaining);
                    document.getElementById('viewPct').textContent        = pct.toFixed(0) + '%';
                    document.getElementById('viewProgressBar').style.width = pct + '%';

                    if (!data.payments || data.payments.length === 0) {
                        document.getElementById('viewPaymentsBody').innerHTML =
                            '<div class="text-center py-4 text-muted"><i class="fas fa-inbox fa-2x mb-2 d-block"></i>No payments recorded yet.</div>';
                        return;
                    }

                    let html = `
                        <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>#</th>
                                    <th>Date & Time</th>
                                    <th>Bank</th>
                                    <th>Mode</th>
                                    <th>Amount</th>
                                    <th>Notes</th>
                                    <th>Proof</th>
                                    <th>Paid By</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>`;

                    data.payments.forEach((p, i) => {
                        const proofHtml = p.attachment
                            ? `<a href="${p.attachment}" target="_blank" class="btn btn-xs btn-outline-${p.attachment_type === 'pdf' ? 'danger' : 'primary'} btn-sm">
                                <i class="fas fa-${p.attachment_type === 'pdf' ? 'file-pdf' : 'image'}"></i>
                               </a>`
                            : '<span class="text-muted">—</span>';
                        
                        let updateBtn = '';
                        if (canReconcile && p.bank_category != 1) {
                            updateBtn = `<button class="btn btn-xs btn-warning ms-1 update-pay-btn" 
                                            data-id="${p.id}" 
                                            data-bank="${p.bank_name}" 
                                            data-amount="${p.amount}"
                                            title="Update to Company Bank">
                                            <i class="fas fa-edit"></i>
                                         </button>`;
                        }

                        html += `
                            <tr>
                                <td class="text-muted small">${i + 1}</td>
                                <td>
                                    <div class="fw-bold">${p.paid_at}</div>
                                </td>
                                <td>
                                    <div class="fw-bold">${p.bank_name} ${p.bank_category != 1 ? '<span class="badge bg-danger ms-1" style="font-size: 0.6rem;">P</span>' : ''}</div>
                                    <small class="text-muted">${p.account_no !== '—' ? 'A/C: ' + p.account_no : ''}</small>
                                </td>
                                <td><span class="badge bg-info text-dark">${p.payment_mode}</span></td>
                                <td class="fw-bold text-success fs-6">₹${parseFloat(p.amount).toLocaleString('en-IN', {minimumFractionDigits:2})}</td>
                                <td class="text-muted small">${p.notes || '—'}</td>
                                <td>${proofHtml}</td>
                                <td class="small">${p.paid_by}</td>
                                <td>${updateBtn}</td>
                            </tr>`;
                    });

                    html += `</tbody></table></div>`;
                    document.getElementById('viewPaymentsBody').innerHTML = html;

                    // Initialize Update buttons inside the newly created HTML
                    document.querySelectorAll('.update-pay-btn').forEach(uBtn => {
                        uBtn.addEventListener('click', function() {
                            const id = this.dataset.id;
                            const bank = this.dataset.bank;
                            const amount = this.dataset.amount;
                            
                            document.getElementById('up_amount_display').textContent = '₹' + parseFloat(amount).toLocaleString('en-IN');
                            document.getElementById('up_prev_bank').textContent = bank;
                            
                            const form = document.getElementById('updatePaymentForm');
                            form.dataset.paymentId = id;
                            
                            bootstrap.Modal.getInstance(document.getElementById('viewModal')).hide();
                            new bootstrap.Modal(document.getElementById('updatePaymentModal')).show();
                        });
                    });
                })
                .catch(err => {
                    console.error('Error:', err);
                    document.getElementById('viewPaymentsBody').innerHTML = 
                        '<div class="alert alert-danger">Error loading payment details.</div>';
                });
        });
    });

    // Handle Return button (Vanilla JS)
    document.querySelectorAll('.btn-return-request').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const project = this.dataset.project;
            const url = this.dataset.returnUrl;
            
            document.getElementById('returnModalSubtitle').textContent = project + ' (#' + id + ')';
            document.getElementById('returnForm').action = url;
            document.getElementById('return_notes').value = '';
            
            new bootstrap.Modal(document.getElementById('returnModal')).show();
        });
    });

    // Handle Finalize button (Vanilla JS)
    document.querySelectorAll('.btn-finalize-request').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            const project = this.dataset.project;
            const url = this.dataset.finalizeUrl;
            
            document.getElementById('finalizeModalSubtitle').textContent = project + ' (#' + id + ')';
            document.getElementById('finalizeForm').action = url;
            
            new bootstrap.Modal(document.getElementById('finalizeModal')).show();
            
            // Reset modal state
            document.querySelectorAll('.expense-type-radio').forEach(r => r.checked = false);
            document.getElementById('expense_name_container').style.display = 'none';
            document.getElementById('expense_name').innerHTML = '<option value="">— Choose Item —</option>';
        });
    });

    // Handle Expense Type Change in Finalize Modal
    document.querySelectorAll('.expense-type-radio').forEach(radio => {
        radio.addEventListener('change', function() {
            const category = this.value === 'Direct Expense' ? 'direct' : 'indirect';
            const filtered = allExpenses.filter(e => e.type === category);
            
            const nameSelect = document.getElementById('expense_name');
            const container = document.getElementById('expense_name_container');
            
            nameSelect.innerHTML = '<option value="">— Choose Item —</option>';
            filtered.forEach(e => {
                const opt = document.createElement('option');
                opt.value = e.expense_type;
                opt.textContent = e.expense_type;
                nameSelect.appendChild(opt);
            });
            
            container.style.display = 'block';
        });
    });

    // Handle Update Payment Form Submission
    document.getElementById('updatePaymentForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const id = this.dataset.paymentId;
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.textContent = 'Updating...';

        const formData = new FormData(this);
        const url = `<?php echo e(url('portal/purchase-requests/payments')); ?>/${id}/update-company`;

        fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                'Accept': 'application/json',
                'X-HTTP-Method-Override': 'PUT'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                location.reload();
            } else {
                alert('Update failed: ' + (data.message || 'Unknown error'));
                submitBtn.disabled = false;
                submitBtn.textContent = 'Update to Company Account';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while updating.');
            submitBtn.disabled = false;
            submitBtn.textContent = 'Update to Company Account';
        });
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/employee/portal/purchase_request/pay.blade.php ENDPATH**/ ?>