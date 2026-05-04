<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Leave Approval</h1>
            <p class="text-muted mb-0">Approve or reject leave applications and emergency leaves</p>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Leave Applications Section -->
    <div class="card shadow mt-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-calendar-times me-2"></i> Leave Applications</h5>
            <div class="btn-group" role="group" aria-label="Status filter">
                <a href="<?php echo e(route('hr.leave.approval', ['status' => 'all'])); ?>" 
                   class="btn btn-sm <?php echo e($statusFilter === 'all' ? 'btn-primary' : 'btn-outline-primary'); ?>">
                    All
                </a>
                <a href="<?php echo e(route('hr.leave.approval', ['status' => 'pending'])); ?>" 
                   class="btn btn-sm <?php echo e($statusFilter === 'pending' ? 'btn-warning' : 'btn-outline-warning'); ?>">
                    Pending
                </a>
                <a href="<?php echo e(route('hr.leave.approval', ['status' => 'approved'])); ?>" 
                   class="btn btn-sm <?php echo e($statusFilter === 'approved' ? 'btn-success' : 'btn-outline-success'); ?>">
                    Approved
                </a>
                <a href="<?php echo e(route('hr.leave.approval', ['status' => 'rejected'])); ?>" 
                   class="btn btn-sm <?php echo e($statusFilter === 'rejected' ? 'btn-danger' : 'btn-outline-danger'); ?>">
                    Rejected
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Employee</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Days</th>
                            <th>Leave Type(s)</th>
                            <th>Category</th>
                            <th>Reason</th>
                            <th>Applied On</th>
                            <?php if($isManager || $isHR || $isAdmin): ?>
                                <th>Recommendation</th>
                            <?php endif; ?>
                            <?php if($isHR || $isAdmin || $isLocationHead): ?>
                                <th>Location Head Forwarding</th>
                            <?php endif; ?>
                            <?php if($isHR || $isAdmin): ?>
                                <th>HR Approval</th>
                            <?php endif; ?>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $allLeaves ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $leave): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="<?php echo e($leave->status === 'pending' ? 'table-warning' : ($leave->status === 'approved' ? 'table-success' : (($leave->status === 'rejected' && $leave->is_editable && ($leave->location_head_forwarding_status === 'not_forwarded' || $leave->recommendation_status === 'rejected')) ? 'table-info' : ($leave->status === 'rejected' ? 'table-danger' : '')))); ?>">
                                <td>
                                    <strong><?php echo e($leave->employee->name ?? 'N/A'); ?></strong>
                                    <div class="text-muted small"><?php echo e($leave->employee->employee_id ?? ''); ?></div>
                                </td>
                                <td><?php echo e($leave->start_date->format('M d, Y')); ?></td>
                                <td><?php echo e($leave->end_date->format('M d, Y')); ?></td>
                                <td><strong><?php echo e($leave->total_days); ?></strong></td>
                                <td>
                                    <?php if(isset($leave->leaveTypesData) && $leave->leaveTypesData->isNotEmpty()): ?>
                                        <?php $__currentLoopData = $leave->leaveTypesData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $leaveTypeData): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <span class="badge bg-secondary me-1 mb-1">
                                                <?php echo e($leaveTypeData->short_name); ?> (<?php echo e($leaveTypeData->days); ?> days)
                                            </span>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">
                                            <?php echo e($leaveTypesMap[$leave->leave_type] ?? ucfirst($leave->leave_type)); ?>

                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($leave->leave_category === 'extension'): ?>
                                        <span class="badge bg-success">
                                            <i class="fas fa-calendar-plus me-1"></i>Extension
                                        </span>
                                        <?php if($leave->parentLeave): ?>
                                            <br><small class="text-muted">Parent: <?php echo e($leave->parentLeave->start_date->format('M d')); ?> - <?php echo e($leave->parentLeave->end_date->format('M d, Y')); ?></small>
                                        <?php endif; ?>
                                    <?php elseif($leave->leave_category === 'early_return'): ?>
                                        <span class="badge bg-info">
                                            <i class="fas fa-calendar-minus me-1"></i>Early Return
                                        </span>
                                        <?php if($leave->parentLeave): ?>
                                            <br><small class="text-muted">Parent: <?php echo e($leave->parentLeave->start_date->format('M d')); ?> - <?php echo e($leave->parentLeave->end_date->format('M d, Y')); ?></small>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="badge bg-primary">Regular</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="text-muted small" title="<?php echo e($leave->reason); ?>">
                                        <?php echo e(Str::limit($leave->reason, 50)); ?>

                                    </span>
                                </td>
                                <td><?php echo e($leave->created_at->format('M d, Y')); ?></td>
                                <?php if($isManager || $isHR || $isAdmin): ?>
                                <td>
                                    <?php if($leave->recommendation_status === 'pending'): ?>
                                        <?php if(($leave->isCurrentUserManager ?? false) || $isHR || $isAdmin): ?>
                                            <?php if($leave->status === 'pending'): ?>
                                                <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#recommendActionModal<?php echo e($leave->id); ?>">
                                                    <i class="fas fa-clock me-1"></i>Pending
                                                </button>
                                            <?php else: ?>
                                                <span class="badge bg-warning">Pending</span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="badge bg-warning">Pending</span>
                                        <?php endif; ?>
                                    <?php elseif($leave->recommendation_status === 'approved'): ?>
                                        <?php if($leave->is_editable && ($leave->location_head_forwarding_status === 'not_forwarded' || $leave->hr_approval_status === 'rejected')): ?>
                                            <span class="badge bg-info">
                                                <i class="fas fa-edit me-1"></i>Leave Amendment Request
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-success">Approved</span>
                                        <?php endif; ?>
                                        <?php if($leave->recommendationBy): ?>
                                            <br><small class="text-muted"><?php echo e($leave->recommendationBy->name); ?></small>
                                            <?php if($leave->recommendation_at): ?>
                                                <br><small class="text-muted"><?php echo e($leave->recommendation_at->format('M d, Y h:i A')); ?></small>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    <?php elseif($leave->recommendation_status === 'rejected'): ?>
                                        <?php if($leave->is_editable): ?>
                                            <span class="badge bg-info">
                                                <i class="fas fa-edit me-1"></i>Leave Amendment Request
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Rejected</span>
                                        <?php endif; ?>
                                        <?php if($leave->recommendationBy): ?>
                                            <br><small class="<?php echo e($leave->is_editable ? 'text-info' : 'text-danger'); ?>"><strong><?php echo e($leave->is_editable ? 'Requested by:' : 'Rejected by:'); ?></strong> <?php echo e($leave->recommendationBy->name); ?></small>
                                            <?php if($leave->recommendation_at): ?>
                                                <br><small class="text-muted"><?php echo e($leave->recommendation_at->format('M d, Y h:i A')); ?></small>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                        <?php if($leave->rejection_reason): ?>
                                            <br><small class="text-muted"><em><?php echo e(Str::limit($leave->rejection_reason, 50)); ?></em></small>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">N/A</span>
                                    <?php endif; ?>
                                </td>
                                <?php endif; ?>
                                <?php if($isHR || $isAdmin || $isLocationHead): ?>
                                <td>
                                    <?php if($leave->location_head_forwarding_status === 'pending'): ?>
                                        <?php if(($leave->isCurrentUserLocationHead ?? false) || $isHR || $isAdmin): ?>
                                            <?php if($leave->recommendation_status === 'approved'): ?>
                                                <?php if($leave->status === 'pending'): ?>
                                                    <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#forwardActionModal<?php echo e($leave->id); ?>">
                                                        <i class="fas fa-clock me-1"></i>Pending
                                                    </button>
                                                <?php else: ?>
                                                    <span class="badge bg-warning">Pending</span>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span class="badge bg-warning">Pending</span>
                                                <br><small class="text-muted small">Waiting for recommendation</small>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="badge bg-warning">Pending</span>
                                            <?php if($leave->recommendation_status !== 'approved'): ?>
                                                <br><small class="text-muted small">Waiting for recommendation</small>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    <?php elseif($leave->location_head_forwarding_status === 'forwarded'): ?>
                                        <?php if($leave->is_editable && $leave->hr_approval_status === 'rejected'): ?>
                                            <span class="badge bg-info">
                                                <i class="fas fa-edit me-1"></i>Leave Amendment Request
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-primary">Forwarded</span>
                                        <?php endif; ?>
                                        <?php if($leave->locationHeadForwardedBy): ?>
                                            <br><small class="text-muted"><?php echo e($leave->locationHeadForwardedBy->name); ?></small>
                                            <?php if($leave->location_head_forwarded_at): ?>
                                                <br><small class="text-muted"><?php echo e($leave->location_head_forwarded_at->format('M d, Y h:i A')); ?></small>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    <?php elseif($leave->location_head_forwarding_status === 'not_forwarded'): ?>
                                        <?php if($leave->is_editable): ?>
                                            <span class="badge bg-info">
                                                <i class="fas fa-edit me-1"></i>Leave Amendment Request
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Not Forwarded (Rejected)</span>
                                        <?php endif; ?>
                                        <?php if($leave->locationHeadForwardedBy): ?>
                                            <br><small class="<?php echo e($leave->is_editable ? 'text-info' : 'text-danger'); ?>"><strong><?php echo e($leave->is_editable ? 'Requested by:' : 'Rejected by:'); ?></strong> <?php echo e($leave->locationHeadForwardedBy->name); ?></small>
                                            <?php if($leave->location_head_forwarded_at): ?>
                                                <br><small class="text-muted"><?php echo e($leave->location_head_forwarded_at->format('M d, Y h:i A')); ?></small>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                        <?php if($leave->rejection_reason): ?>
                                            <br><small class="text-muted"><em><?php echo e(Str::limit($leave->rejection_reason, 50)); ?></em></small>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">N/A</span>
                                    <?php endif; ?>
                                </td>
                                <?php endif; ?>
                                <?php if($isHR || $isAdmin): ?>
                                <td>
                                    <?php if($leave->hr_approval_status === 'pending'): ?>
                                        <?php if($leave->location_head_forwarding_status === 'forwarded'): ?>
                                            <?php if($leave->status === 'pending'): ?>
                                                <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#hrActionModal<?php echo e($leave->id); ?>">
                                                    <i class="fas fa-clock me-1"></i>Pending
                                                </button>
                                            <?php else: ?>
                                                <span class="badge bg-warning">Pending</span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="badge bg-warning">Pending</span>
                                            <?php if($leave->location_head_forwarding_status !== 'forwarded'): ?>
                                                <br><small class="text-muted small">Waiting for forwarding</small>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    <?php elseif($leave->hr_approval_status === 'approved'): ?>
                                        <span class="badge bg-success">Approved</span>
                                        <?php if($leave->hrApprovedBy): ?>
                                            <br><small class="text-muted"><?php echo e($leave->hrApprovedBy->name); ?></small>
                                            <?php if($leave->hr_approved_at): ?>
                                                <br><small class="text-muted"><?php echo e($leave->hr_approved_at->format('M d, Y h:i A')); ?></small>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    <?php elseif($leave->hr_approval_status === 'rejected'): ?>
                                        <?php if($leave->is_editable): ?>
                                            <span class="badge bg-info">
                                                <i class="fas fa-edit me-1"></i>Leave Amendment Request
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Rejected</span>
                                        <?php endif; ?>
                                        <?php if($leave->hrApprovedBy): ?>
                                            <br><small class="<?php echo e($leave->is_editable ? 'text-info' : 'text-danger'); ?>"><strong><?php echo e($leave->is_editable ? 'Requested by:' : 'Rejected by:'); ?></strong> <?php echo e($leave->hrApprovedBy->name); ?></small>
                                            <?php if($leave->hr_approved_at): ?>
                                                <br><small class="text-muted"><?php echo e($leave->hr_approved_at->format('M d, Y h:i A')); ?></small>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                        <?php if($leave->rejection_reason): ?>
                                            <br><small class="text-muted"><em><?php echo e(Str::limit($leave->rejection_reason, 50)); ?></em></small>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">N/A</span>
                                    <?php endif; ?>
                                </td>
                                <?php endif; ?>
                                <td>
                                    <?php if($leave->status === 'rejected' && $leave->is_editable && ($leave->location_head_forwarding_status === 'not_forwarded' || $leave->recommendation_status === 'rejected')): ?>
                                        <span class="badge bg-info">
                                            <i class="fas fa-edit me-1"></i>Leave Amendment Request
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-<?php echo e($leave->status === 'approved' ? 'success' : ($leave->status === 'rejected' ? 'danger' : 'warning')); ?>">
                                            <?php echo e(ucfirst($leave->status)); ?>

                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>

                            <!-- Recommendation Action Modal (Approve/Reject) -->
                            <div class="modal fade" id="recommendActionModal<?php echo e($leave->id); ?>" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Leave Recommendation Action</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="alert alert-info mb-3">
                                                <strong>Employee:</strong> <?php echo e($leave->employee->name ?? 'N/A'); ?><br>
                                                <strong>Period:</strong> <?php echo e($leave->start_date->format('M d, Y')); ?> to <?php echo e($leave->end_date->format('M d, Y')); ?><br>
                                                <strong>Total Days:</strong> <?php echo e($leave->total_days); ?> days<br>
                                                <strong>Reason:</strong> <?php echo e($leave->reason); ?>

                                            </div>
                                            
                                            <div class="d-grid gap-2">
                                                <!-- Approve Form -->
                                                <form action="<?php echo e(route('hr.leave.recommend', $leave)); ?>" method="POST" class="recommend-approve-form" id="recommendApproveForm<?php echo e($leave->id); ?>">
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="recommendation_status" value="approved">
                                                    <button type="submit" class="btn btn-success w-100 confirm-approve-btn" data-status="approved" data-leave-id="<?php echo e($leave->id); ?>">
                                                        <i class="fas fa-check me-2"></i>Approve Recommendation
                                                    </button>
                                                </form>
                                                
                                                <!-- Reject Form -->
                                                <form action="<?php echo e(route('hr.leave.recommend', $leave)); ?>" method="POST" class="recommend-reject-form" id="recommendRejectForm<?php echo e($leave->id); ?>">
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="recommendation_status" value="rejected">
                                                    
                                                    <div class="card border-danger mt-3">
                                                        <div class="card-header bg-danger text-white">
                                                            <h6 class="mb-0">Reject Leave Recommendation</h6>
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="mb-3">
                                                                <label class="form-label fw-bold">Rejection Type <span class="text-danger">*</span></label>
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="rejection_type" id="recommendRejectionEditable<?php echo e($leave->id); ?>" value="editable" checked>
                                                                    <label class="form-check-label" for="recommendRejectionEditable<?php echo e($leave->id); ?>">
                                                                        <strong>Editable</strong> - User can edit and reapply this leave application
                                                                    </label>
                                                                </div>
                                                                <div class="form-check mt-2">
                                                                    <input class="form-check-input" type="radio" name="rejection_type" id="recommendRejectionNotEditable<?php echo e($leave->id); ?>" value="not_editable">
                                                                    <label class="form-check-label" for="recommendRejectionNotEditable<?php echo e($leave->id); ?>">
                                                                        <strong>Not Editable</strong> - Permanently rejected, user must apply new leave
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            
                                                            <div class="mb-3">
                                                                <label class="form-label">Rejection Reason <span class="text-danger">*</span></label>
                                                                <textarea class="form-control" name="rejection_reason" rows="3" required placeholder="Please provide a reason for rejection..."></textarea>
                                                            </div>
                                                            
                                                            <button type="submit" class="btn btn-danger w-100 confirm-modal-reject-btn">
                                                                <i class="fas fa-times me-2"></i>Reject Recommendation
                                                            </button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Location Head Forwarding Action Modal (Forward/Not Forward) -->
                            <?php if($isHR || $isAdmin || ($isLocationHead && ($leave->isCurrentUserLocationHead ?? false))): ?>
                            <div class="modal fade" id="forwardActionModal<?php echo e($leave->id); ?>" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Location Head Forwarding Action</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="alert alert-info mb-3">
                                                <strong>Employee:</strong> <?php echo e($leave->employee->name ?? 'N/A'); ?><br>
                                                <strong>Period:</strong> <?php echo e($leave->start_date->format('M d, Y')); ?> to <?php echo e($leave->end_date->format('M d, Y')); ?><br>
                                                <strong>Total Days:</strong> <?php echo e($leave->total_days); ?> days<br>
                                                <strong>Reason:</strong> <?php echo e($leave->reason); ?>

                                            </div>
                                            
                                            <div class="d-grid gap-2">
                                                <!-- Forward Form -->
                                                <form action="<?php echo e(route('hr.leave.forward', $leave)); ?>" method="POST" class="forward-form" id="forwardForm<?php echo e($leave->id); ?>">
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="location_head_forwarding_status" value="forwarded">
                                                    <button type="submit" class="btn btn-primary w-100 confirm-forward-btn" data-status="forwarded" data-leave-id="<?php echo e($leave->id); ?>">
                                                        <i class="fas fa-forward me-2"></i>Forward to HR
                                                    </button>
                                                </form>
                                                
                                                <!-- Not Forward Form -->
                                                <form action="<?php echo e(route('hr.leave.forward', $leave)); ?>" method="POST" class="not-forward-form" id="notForwardForm<?php echo e($leave->id); ?>">
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="location_head_forwarding_status" value="not_forwarded">
                                                    
                                                    <div class="card border-danger mt-3">
                                                        <div class="card-header bg-danger text-white">
                                                            <h6 class="mb-0">Not Forward Leave Application</h6>
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="mb-3">
                                                                <label class="form-label fw-bold">Rejection Type <span class="text-danger">*</span></label>
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="rejection_type" id="forwardRejectionEditable<?php echo e($leave->id); ?>" value="editable" checked>
                                                                    <label class="form-check-label" for="forwardRejectionEditable<?php echo e($leave->id); ?>">
                                                                        <strong>Editable</strong> - User can edit and reapply this leave application
                                                                    </label>
                                                                </div>
                                                                <div class="form-check mt-2">
                                                                    <input class="form-check-input" type="radio" name="rejection_type" id="forwardRejectionNotEditable<?php echo e($leave->id); ?>" value="not_editable">
                                                                    <label class="form-check-label" for="forwardRejectionNotEditable<?php echo e($leave->id); ?>">
                                                                        <strong>Not Editable</strong> - Permanently rejected, user must apply new leave
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            
                                                            <div class="mb-3">
                                                                <label class="form-label">Rejection Reason <span class="text-danger">*</span></label>
                                                                <textarea class="form-control" name="rejection_reason" rows="3" required placeholder="Please provide a reason for not forwarding..."></textarea>
                                                            </div>
                                                            
                                                            <button type="submit" class="btn btn-danger w-100 confirm-modal-reject-btn">
                                                                <i class="fas fa-times me-2"></i>Not Forward
                                                            </button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>

                            <!-- HR Action Modal (Approve/Reject) -->
                            <?php if($isHR || $isAdmin): ?>
                            <div class="modal fade" id="hrActionModal<?php echo e($leave->id); ?>" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Leave Application Action</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="alert alert-info mb-3">
                                                <strong>Employee:</strong> <?php echo e($leave->employee->name ?? 'N/A'); ?><br>
                                                <strong>Period:</strong> <?php echo e($leave->start_date->format('M d, Y')); ?> to <?php echo e($leave->end_date->format('M d, Y')); ?><br>
                                                <strong>Total Days:</strong> <?php echo e($leave->total_days); ?> days<br>
                                                <strong>Reason:</strong> <?php echo e($leave->reason); ?>

                                            </div>
                                            
                                            <div class="d-grid gap-2">
                                                <!-- Approve Form -->
                                                <form action="<?php echo e(route('hr.leave.hr-approve', $leave)); ?>" method="POST" class="hr-approve-form" id="hrApproveForm<?php echo e($leave->id); ?>">
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="hr_approval_status" value="approved">
                                                    <button type="submit" class="btn btn-success w-100 confirm-hr-approve-btn">
                                                        <i class="fas fa-check me-2"></i>Approve Leave
                                                    </button>
                                                </form>
                                                
                                                <!-- Reject Form -->
                                                <form action="<?php echo e(route('hr.leave.hr-approve', $leave)); ?>" method="POST" class="hr-reject-form" id="hrRejectForm<?php echo e($leave->id); ?>">
                                                    <?php echo csrf_field(); ?>
                                                    <input type="hidden" name="hr_approval_status" value="rejected">
                                                    
                                                    <div class="card border-danger mt-3">
                                                        <div class="card-header bg-danger text-white">
                                                            <h6 class="mb-0">Reject Leave Application</h6>
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="mb-3">
                                                                <label class="form-label fw-bold">Rejection Type <span class="text-danger">*</span></label>
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="rejection_type" id="rejectionEditable<?php echo e($leave->id); ?>" value="editable" checked>
                                                                    <label class="form-check-label" for="rejectionEditable<?php echo e($leave->id); ?>">
                                                                        <strong>Editable</strong> - User can edit and reapply this leave application
                                                                    </label>
                                                                </div>
                                                                <div class="form-check mt-2">
                                                                    <input class="form-check-input" type="radio" name="rejection_type" id="rejectionNotEditable<?php echo e($leave->id); ?>" value="not_editable">
                                                                    <label class="form-check-label" for="rejectionNotEditable<?php echo e($leave->id); ?>">
                                                                        <strong>Not Editable</strong> - Permanently rejected, user must apply new leave
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            
                                                            <div class="mb-3">
                                                                <label class="form-label">Rejection Reason <span class="text-danger">*</span></label>
                                                                <textarea class="form-control" name="rejection_reason" rows="3" required placeholder="Please provide a reason for rejection..."></textarea>
                                                            </div>
                                                            
                                                            <button type="submit" class="btn btn-danger w-100 confirm-modal-reject-btn">
                                                                <i class="fas fa-times me-2"></i>Reject Leave
                                                            </button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="<?php echo e(7 + (($isManager || $isHR || $isAdmin) ? 1 : 0) + (($isHR || $isAdmin) ? 1 : 0) + (($isHR || $isAdmin) ? 1 : 0) + 1); ?>" class="text-center text-muted py-4">No pending leave applications found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Emergency Leaves Section -->
    <div class="card shadow mt-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i> Emergency Leaves</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Employee</th>
                            <th>Leave Date</th>
                            <th>Leave Type</th>
                            <th>Remarks</th>
                            <th>Applied On</th>
                            <th>Status</th>
                            <?php if($isHR || $isAdmin): ?>
                                <th>Actions</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $allEmergencyLeaves ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emergencyLeave): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="<?php echo e($emergencyLeave->status === 'pending' ? 'table-warning' : ($emergencyLeave->status === 'approved' ? 'table-success' : ($emergencyLeave->status === 'rejected' ? 'table-danger' : ''))); ?>">
                                <td>
                                    <strong><?php echo e($emergencyLeave->employee->name ?? 'N/A'); ?></strong>
                                    <div class="text-muted small"><?php echo e($emergencyLeave->employee->employee_id ?? ''); ?></div>
                                </td>
                                <td><?php echo e($emergencyLeave->leave_date->format('M d, Y')); ?></td>
                                <td>
                                    <span class="badge bg-warning">
                                        <?php echo e($leaveTypesMap[$emergencyLeave->leave_type] ?? ucfirst($emergencyLeave->leave_type)); ?>

                                    </span>
                                </td>
                                <td>
                                    <?php if($emergencyLeave->remarks): ?>
                                        <span class="text-muted small" title="<?php echo e($emergencyLeave->remarks); ?>">
                                            <?php echo e(Str::limit($emergencyLeave->remarks, 50)); ?>

                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo e($emergencyLeave->created_at->format('M d, Y h:i A')); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo e($emergencyLeave->status === 'approved' ? 'success' : ($emergencyLeave->status === 'rejected' ? 'danger' : 'warning')); ?>">
                                        <?php echo e(ucfirst($emergencyLeave->status)); ?>

                                    </span>
                                </td>
                                <?php if($isHR || $isAdmin): ?>
                                <td>
                                    <?php if($emergencyLeave->status === 'pending'): ?>
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#approveEmergencyLeaveModal<?php echo e($emergencyLeave->id); ?>">
                                                <i class="fas fa-check me-1"></i> Approve
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#rejectEmergencyLeaveModal<?php echo e($emergencyLeave->id); ?>">
                                                <i class="fas fa-times me-1"></i> Reject
                                            </button>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted small">
                                            <?php if($emergencyLeave->approver): ?>
                                                <?php echo e(ucfirst($emergencyLeave->status)); ?> by: <?php echo e($emergencyLeave->approver->name); ?>

                                                <?php if($emergencyLeave->approved_at): ?>
                                                    <br><?php echo e($emergencyLeave->approved_at->format('M d, Y h:i A')); ?>

                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <?php endif; ?>
                            </tr>

                            <!-- Approve Emergency Leave Modal -->
                            <?php if($isHR || $isAdmin): ?>
                            <div class="modal fade" id="approveEmergencyLeaveModal<?php echo e($emergencyLeave->id); ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="<?php echo e(route('hr.attendance.approveEmergencyLeave', $emergencyLeave)); ?>" method="POST" class="emergency-approve-form">
                                            <?php echo csrf_field(); ?>
                                            <div class="modal-header">
                                                <h5 class="modal-title">Approve Emergency Leave</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Are you sure you want to approve <strong>emergency leave</strong> for <strong><?php echo e($emergencyLeave->employee->name); ?></strong>?</p>
                                                <div class="alert alert-info mb-3">
                                                    <strong>Leave Type:</strong> <?php echo e($leaveTypesMap[$emergencyLeave->leave_type] ?? ucfirst($emergencyLeave->leave_type)); ?><br>
                                                    <strong>Date:</strong> <?php echo e($emergencyLeave->leave_date->format('M d, Y')); ?><br>
                                                    <?php if($emergencyLeave->remarks): ?>
                                                        <strong>Employee Remarks:</strong> <?php echo e($emergencyLeave->remarks); ?>

                                                    <?php endif; ?>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="approveEmergencyRemarks<?php echo e($emergencyLeave->id); ?>" class="form-label">Remarks (Optional)</label>
                                                    <textarea class="form-control" id="approveEmergencyRemarks<?php echo e($emergencyLeave->id); ?>" name="remarks" rows="3" placeholder="Add any additional remarks..."></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-success confirm-modal-approve-btn">Approve</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Reject Emergency Leave Modal -->
                            <div class="modal fade" id="rejectEmergencyLeaveModal<?php echo e($emergencyLeave->id); ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="<?php echo e(route('hr.attendance.rejectEmergencyLeave', $emergencyLeave)); ?>" method="POST" class="emergency-reject-form">
                                            <?php echo csrf_field(); ?>
                                            <div class="modal-header">
                                                <h5 class="modal-title">Reject Emergency Leave</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Are you sure you want to reject <strong>emergency leave</strong> for <strong><?php echo e($emergencyLeave->employee->name); ?></strong>?</p>
                                                <div class="alert alert-warning mb-3">
                                                    <strong>Leave Type:</strong> <?php echo e($leaveTypesMap[$emergencyLeave->leave_type] ?? ucfirst($emergencyLeave->leave_type)); ?><br>
                                                    <strong>Date:</strong> <?php echo e($emergencyLeave->leave_date->format('M d, Y')); ?><br>
                                                    <?php if($emergencyLeave->remarks): ?>
                                                        <strong>Employee Remarks:</strong> <?php echo e($emergencyLeave->remarks); ?>

                                                    <?php endif; ?>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="rejectEmergencyRemarks<?php echo e($emergencyLeave->id); ?>" class="form-label">Rejection Reason (Required)</label>
                                                    <textarea class="form-control" id="rejectEmergencyRemarks<?php echo e($emergencyLeave->id); ?>" name="remarks" rows="3" required placeholder="Please provide a reason for rejection..."></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-danger confirm-modal-reject-btn">Reject</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="<?php echo e(($isHR || $isAdmin) ? 7 : 6); ?>" class="text-center text-muted py-4">No pending emergency leaves found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Confirmation for Leave Recommendation Approve (direct form submission)
    // Use event delegation to handle dynamically added buttons
    document.addEventListener('click', function(e) {
        if (e.target.closest('.confirm-approve-btn')) {
            const btn = e.target.closest('.confirm-approve-btn');
            e.preventDefault();
            e.stopPropagation();
            
            // Find the form - button should be inside form
            let form = btn.closest('form');
            
            // If not found, try to find by ID using data-leave-id
            if (!form) {
                const leaveId = btn.getAttribute('data-leave-id');
                if (leaveId) {
                    form = document.getElementById('recommendApproveForm' + leaveId);
                }
            }
            
            // If still not found, try to find by class
            if (!form) {
                const modal = btn.closest('.modal');
                if (modal) {
                    form = modal.querySelector('form.recommend-approve-form');
                }
            }
            
            if (!form) {
                console.error('Form not found for approve button', btn);
                alert('Error: Form not found. Please refresh the page and try again.');
                return false;
            }
            
            // Get employee name from modal
            const modal = btn.closest('.modal');
            let employeeName = 'this employee';
            if (modal) {
                const alertInfo = modal.querySelector('.alert-info');
                if (alertInfo) {
                    const employeeText = alertInfo.textContent;
                    const match = employeeText.match(/Employee:\s*([^\n]+)/);
                    if (match && match[1]) {
                        employeeName = match[1].trim();
                    }
                }
            }
            
            if (!confirm('Are you sure you want to approve leave recommendation for ' + employeeName + '?')) {
                return false;
            }
            
            form.submit();
            return false;
        }
    });

    // Confirmation for Location Head Forward
    // Use event delegation to handle dynamically added buttons
    document.addEventListener('click', function(e) {
        if (e.target.closest('.confirm-forward-btn')) {
            const btn = e.target.closest('.confirm-forward-btn');
            e.preventDefault();
            e.stopPropagation();
            
            // Find the form - button should be inside form
            let form = btn.closest('form');
            
            // If not found, try to find by ID using data-leave-id
            if (!form) {
                const leaveId = btn.getAttribute('data-leave-id');
                if (leaveId) {
                    form = document.getElementById('forwardForm' + leaveId);
                }
            }
            
            // If still not found, try to find by class
            if (!form) {
                const modal = btn.closest('.modal');
                if (modal) {
                    form = modal.querySelector('form.forward-form');
                }
            }
            
            if (!form) {
                console.error('Form not found for forward button', btn);
                alert('Error: Form not found. Please refresh the page and try again.');
                return false;
            }
            
            // Get employee name from modal
            const modal = btn.closest('.modal');
            let employeeName = 'this employee';
            if (modal) {
                const alertInfo = modal.querySelector('.alert-info');
                if (alertInfo) {
                    const employeeText = alertInfo.textContent;
                    const match = employeeText.match(/Employee:\s*([^\n]+)/);
                    if (match && match[1]) {
                        employeeName = match[1].trim();
                    }
                }
            }
            
            if (!confirm('Are you sure you want to forward leave application for ' + employeeName + '?')) {
                return false;
            }
            
            form.submit();
            return false;
        }
    });

    // Confirmation for HR Approve (direct form submission)
    // Use event delegation to handle dynamically added buttons
    document.addEventListener('click', function(e) {
        if (e.target.closest('.confirm-hr-approve-btn')) {
            const btn = e.target.closest('.confirm-hr-approve-btn');
            e.preventDefault();
            e.stopPropagation();
            
            // Find the form - button should be inside form
            let form = btn.closest('form');
            
            // If not found, try to find by class in modal
            if (!form) {
                const modal = btn.closest('.modal');
                if (modal) {
                    form = modal.querySelector('form.hr-approve-form');
                }
            }
            
            if (!form) {
                console.error('Form not found for HR approve button', btn);
                alert('Error: Form not found. Please refresh the page and try again.');
                return false;
            }
            
            // Get employee name from modal
            const modal = btn.closest('.modal');
            let employeeName = 'this employee';
            if (modal) {
                const alertInfo = modal.querySelector('.alert-info');
                if (alertInfo) {
                    const employeeText = alertInfo.textContent;
                    const match = employeeText.match(/Employee:\s*([^\n]+)/);
                    if (match && match[1]) {
                        employeeName = match[1].trim();
                    }
                }
            }
            
            if (!confirm('Are you sure you want to approve leave application for ' + employeeName + '?')) {
                return false;
            }
            
            form.submit();
            return false;
        }
    });

    // Confirmation for Modal Approve buttons
    document.querySelectorAll('.confirm-modal-approve-btn').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            const form = this.closest('form');
            const formType = form.className;
            let message = 'Are you sure you want to approve?';
            
            if (formType.includes('emergency-approve-form')) {
                message = 'Are you sure you want to approve this emergency leave?';
            }
            
            if (!confirm(message)) {
                e.preventDefault();
                return false;
            }
        });
    });

    // Confirmation for Modal Reject buttons
    document.querySelectorAll('.confirm-modal-reject-btn').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            const form = this.closest('form');
            const formType = form.className;
            let message = 'Are you sure you want to reject?';
            
            if (formType.includes('recommend-reject-form')) {
                message = 'Are you sure you want to reject this leave recommendation?';
            } else if (formType.includes('hr-reject-form')) {
                message = 'Are you sure you want to reject this leave application?';
            } else if (formType.includes('not-forward-form')) {
                message = 'Are you sure you want to not forward this leave application?';
            } else if (formType.includes('emergency-reject-form')) {
                message = 'Are you sure you want to reject this emergency leave?';
            }
            
            if (!confirm(message)) {
                e.preventDefault();
                return false;
            }
        });
    });
});
</script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/hr/leave/approval.blade.php ENDPATH**/ ?>