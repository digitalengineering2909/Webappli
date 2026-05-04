

<?php $__env->startSection('content'); ?>
<div class="container-fluid py-4">
    
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800 fw-bold">
                <i class="fas fa-tasks text-info me-2"></i>Work Assigned
                <?php if(auth()->user()->isAdmin()): ?>
                    <span class="badge bg-primary ms-2">Admin View</span>
                <?php endif; ?>
            </h1>
            <p class="text-muted small mb-0">
                <?php if(auth()->user()->isAdmin()): ?>
                    View and manage all employee work assignments
                <?php else: ?>
                    View and manage your assigned work items
                <?php endif; ?>
            </p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#dailyReportModal">
                <i class="fas fa-edit me-1"></i> Submit Report
            </button>
            <button class="btn btn-info text-white" data-bs-toggle="modal" data-bs-target="#viewDailyReportsModal">
                <i class="fas fa-list me-1"></i> View Reports
            </button>
            <a href="<?php echo e(route('employee.portal.index')); ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Portal
            </a>
        </div>
    </div>

    
    <?php if(auth()->user()->isAdmin()): ?>
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('employee.portal.work-assigned')); ?>" class="row g-3">
                <div class="col-md-4">
                    <label for="employee_id" class="form-label">Filter by Employee</label>
                    <select class="form-select" id="employee_id" name="employee_id">
                        <option value="">All Employees</option>
                        <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($emp->user_id); ?>" <?php echo e(request('employee_id') == $emp->user_id ? 'selected' : ''); ?>>
                                <?php echo e($emp->name); ?> (<?php echo e($emp->user->email ?? 'No Email'); ?>)
                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="status" class="form-label">Filter by Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="">All Status</option>
                        <option value="pending" <?php echo e(request('status') == 'pending' ? 'selected' : ''); ?>>Pending</option>
                        <option value="in_progress" <?php echo e(request('status') == 'in_progress' ? 'selected' : ''); ?>>In Progress</option>
                        <option value="completed" <?php echo e(request('status') == 'completed' ? 'selected' : ''); ?>>Completed</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <a href="<?php echo e(route('employee.portal.work-assigned')); ?>" class="btn btn-secondary w-100">
                        <i class="fas fa-redo"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>
    <?php endif; ?>

    
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="rounded-circle bg-warning bg-opacity-10 p-3">
                                <i class="fas fa-clock text-warning fa-2x"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Pending</h6>
                            <h3 class="mb-0 fw-bold"><?php echo e($pendingCount); ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="rounded-circle bg-info bg-opacity-10 p-3">
                                <i class="fas fa-spinner text-info fa-2x"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">In Progress</h6>
                            <h3 class="mb-0 fw-bold"><?php echo e($inProgressCount); ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="rounded-circle bg-success bg-opacity-10 p-3">
                                <i class="fas fa-check-circle text-success fa-2x"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Completed</h6>
                            <h3 class="mb-0 fw-bold"><?php echo e($completedCount); ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">
                <i class="fas fa-list me-2 text-info"></i>Your Work Items
            </h5>
        </div>
        <div class="card-body p-0">
            <?php if($assignments->count() > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <?php if(auth()->user()->isAdmin()): ?>
                                    <th>Employee</th>
                                <?php endif; ?>
                                <th>Quotation No</th>
                                <th>Line Item</th>
                                <th>Work Item</th>
                                <th>Type</th>
                                <th>Denom</th>
                                <th>Qty</th>
                                <th>Assign Date</th>
                                <th>Description</th>
                                <th>Completion Remarks</th>
                                <th>Status</th>
                                <th>Actions</th>
                                <th>Assigned On</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $assignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $assignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($assignments->firstItem() + $index); ?></td>
                                    <?php if(auth()->user()->isAdmin()): ?>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0">
                                                    <div class="rounded-circle bg-info bg-opacity-10 p-2">
                                                        <i class="fas fa-user text-info"></i>
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1 ms-2">
                                                    <strong><?php echo e($assignment->employee->name ?? 'N/A'); ?></strong><br>
                                                    <small class="text-muted"><?php echo e($assignment->employee->email ?? ''); ?></small>
                                                </div>
                                            </div>
                                        </td>
                                    <?php endif; ?>
                                    <td>
                                        <span class="badge bg-secondary">
                                            <?php echo e($assignment->quotationItem->quotation_no ?? 'N/A'); ?>

                                        </span>
                                    </td>
                                    <td>
                                        <strong class="text-primary">
                                            <?php echo e($assignment->quotationItem->description ?? 'N/A'); ?>

                                        </strong>
                                    </td>
                                    <td>
                                        <strong><?php echo e($assignment->workItem->item_description ?? 'N/A'); ?></strong>
                                    </td>
                                    <td>
                                        <?php if($assignment->workItem->work_type === 'services'): ?>
                                            <span class="badge bg-info">
                                                <i class="fas fa-concierge-bell"></i> Services
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-primary">
                                                <i class="fas fa-boxes"></i> Materials
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo e($assignment->workItem->denom->denom_name ?? '-'); ?></td>
                                    <td><strong><?php echo e($assignment->workItem->qty ?? '-'); ?></strong></td>
                                    <td><?php echo e($assignment->assign_date->format('d-m-Y')); ?></td>
                                    <td><?php echo e(Str::limit($assignment->description, 50)); ?></td>
                                    <td>
                                        <div class="d-flex flex-column gap-1">
                                            <?php if($assignment->completion_remarks): ?>
                                                <button type="button" class="btn btn-sm btn-info text-white" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#remarksModal<?php echo e($assignment->id); ?>">
                                                    <i class="fas fa-comments"></i> View Remarks
                                                </button>
                                            <?php endif; ?>
                                            
                                            <?php if(!auth()->user()->isAdmin() && $assignment->status != 'completed'): ?>
                                                <button type="button" class="btn btn-sm btn-success" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#addRemarksModal<?php echo e($assignment->id); ?>">
                                                    <i class="fas fa-plus"></i> Add Remark
                                                </button>
                                            <?php endif; ?>

                                            <?php if(!$assignment->completion_remarks && (auth()->user()->isAdmin() || $assignment->status == 'completed')): ?>
                                                <span class="text-muted text-center">-</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if($assignment->status === 'pending'): ?>
                                            <span class="badge bg-warning">
                                                <i class="fas fa-clock"></i> Pending
                                            </span>
                                        <?php elseif($assignment->status === 'in_progress'): ?>
                                            <span class="badge bg-info">
                                                <i class="fas fa-spinner"></i> In Progress
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-circle"></i> Completed
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if(auth()->user()->isAdmin() || auth()->user()->hasPermission('location_head')): ?>
                                            <div class="btn-group" role="group">
                                                <?php if($assignment->status != 'completed'): ?>
                                                    <form method="POST" action="<?php echo e(route('employee.portal.approve-work', $assignment->id)); ?>" style="display:inline;">
                                                        <?php echo csrf_field(); ?>
                                                        <input type="hidden" name="status" value="completed">
                                                        <button type="submit" class="btn btn-sm btn-success" 
                                                                onclick="return confirm('Mark this work as completed?')">
                                                            <i class="fas fa-check"></i>
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                                <?php if($assignment->status == 'completed'): ?>
                                                    <span class="badge bg-success">
                                                        <i class="fas fa-check-circle"></i> Approved
                                                    </span>
                                                <?php else: ?>
                                                    <span class="text-muted small">Pending approval</span>
                                                <?php endif; ?>
                                            </div>
                                        <?php else: ?>
                                            <span class="text-muted small">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo e($assignment->created_at->format('d-m-Y H:i')); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>

                
                <div class="p-3">
                    <?php echo e($assignments->links()); ?>

                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-inbox text-muted fa-4x mb-3"></i>
                    <h5 class="text-muted">No Work Assigned Yet</h5>
                    <p class="text-muted small">When work is assigned to you, it will appear here.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>


<div class="modal fade" id="viewDailyReportsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen-lg-down modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">
                    <i class="fas fa-history me-2"></i> Daily Reports
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                
                <div class="p-3 bg-light border-bottom">
                    <form method="GET" action="<?php echo e(route('employee.portal.work-assigned')); ?>" class="row g-2 align-items-end">
                        <input type="hidden" name="show_dr" value="1">
                        
                        <?php if(auth()->user()->isAdmin()): ?>
                        <div class="col-md-3">
                            <label class="small text-muted mb-1">Employee</label>
                            <select name="dr_employee_id" class="form-select form-select-sm">
                                <option value="">All Employees</option>
                                <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($emp->user_id); ?>" <?php echo e(request('dr_employee_id') == $emp->user_id ? 'selected' : ''); ?>>
                                        <?php echo e($emp->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="small text-muted mb-1">Location</label>
                            <select name="location_id" class="form-select form-select-sm">
                                <option value="">All Locations</option>
                                <?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($loc->id); ?>" <?php echo e(request('location_id') == $loc->id ? 'selected' : ''); ?>>
                                        <?php echo e($loc->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <?php endif; ?>
                        
                        <div class="col-md-3">
                            <label class="small text-muted mb-1">Date</label>
                            <input type="date" name="report_date" class="form-control form-control-sm" value="<?php echo e(request('report_date')); ?>">
                        </div>
                        
                        <div class="col-auto">
                            <button type="submit" class="btn btn-sm btn-primary">
                                <i class="fas fa-filter"></i> Apply
                            </button>
                            <a href="<?php echo e(route('employee.portal.work-assigned')); ?>?show_dr=1" class="btn btn-sm btn-secondary">
                                <i class="fas fa-redo"></i> Reset
                            </a>
                        </div>
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <?php if(auth()->user()->isAdmin()): ?>
                                    <th>Employee</th>
                                    <th>Location</th>
                                <?php endif; ?>
                                <th>Date</th>
                                <th>Report Content</th>
                                <th>Submitted On</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $dailyReports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e($dailyReports->firstItem() + $index); ?></td>
                                    <?php if(auth()->user()->isAdmin()): ?>
                                        <td><?php echo e($report->employee->name ?? 'N/A'); ?></td>
                                        <td>
                                            <span class="badge bg-light text-dark">
                                                <?php echo e($report->employee->employee->location->name ?? 'N/A'); ?>

                                            </span>
                                        </td>
                                    <?php endif; ?>
                                    <td><?php echo e($report->report_date->format('d-m-Y')); ?></td>
                                    <td style="max-width: 400px;">
                                        <div class="text-wrap">
                                            <?php echo e($report->report_content); ?>

                                        </div>
                                    </td>
                                    <td><?php echo e($report->created_at->format('d-m-Y H:i')); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">No reports found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <?php if($dailyReports->count() > 0): ?>
                <div class="p-3 border-top">
                    <?php echo e($dailyReports->appends(request()->all())->links()); ?>

                </div>
                <?php endif; ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    // Auto-open daily reports modal if filtering happened
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('show_dr')) {
            var myModal = new bootstrap.Modal(document.getElementById('viewDailyReportsModal'));
            myModal.show();
        }
    });
</script>


<div class="modal fade" id="dailyReportModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="<?php echo e(route('employee.portal.daily-report.store')); ?>">
                <?php echo csrf_field(); ?>
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-file-signature"></i> Submit Daily Report
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="report_date" class="form-label">Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="report_date" name="report_date" value="<?php echo e(date('Y-m-d')); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="report_content" class="form-label">Report Details <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="report_content" name="report_content" rows="6" required 
                                  placeholder="What did you do today? Describe your progress, achievements, or any blockers..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-info">
                        <i class="fas fa-paper-plane"></i> Submit Report
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<?php $__currentLoopData = $dailyReports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="modal fade" id="viewDrModal<?php echo e($report->id); ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title">
                        <i class="fas fa-file-alt"></i> Daily Report: <?php echo e($report->report_date->format('d-m-Y')); ?>

                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-muted small d-block">Employee</label>
                            <strong><?php echo e($report->employee->name ?? 'N/A'); ?></strong>
                        </div>
                        <div class="col-md-6 text-end">
                            <label class="text-muted small d-block">Submitted On</label>
                            <strong><?php echo e($report->created_at->format('d-m-Y H:i')); ?></strong>
                        </div>
                    </div>
                    <?php if($report->workAssignment): ?>
                        <div class="mb-3">
                            <label class="text-muted small d-block">Linked Work Item</label>
                            <span class="badge bg-secondary p-2">
                                <?php echo e($report->workAssignment->workItem->item_description ?? 'Work Item'); ?>

                            </span>
                        </div>
                    <?php endif; ?>
                    <div class="mb-0">
                        <label class="text-muted small d-block">Report Content</label>
                        <div class="p-4 bg-light rounded" style="white-space: pre-line;">
                            <?php echo e($report->report_content); ?>

                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


<?php $__currentLoopData = $assignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    
    <div class="modal fade" id="addRemarksModal<?php echo e($assignment->id); ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="<?php echo e(route('employee.portal.submit-remarks', $assignment->id)); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title">
                            <i class="fas fa-comment-dots"></i> Add Progress Remark
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="text-muted small d-block">Work Item</label>
                            <strong><?php echo e($assignment->workItem->item_description ?? 'N/A'); ?></strong>
                        </div>
                        <div class="mb-3">
                            <label for="remarks<?php echo e($assignment->id); ?>" class="form-label">Remark <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="remarks<?php echo e($assignment->id); ?>" name="completion_remarks" rows="4" required 
                                      placeholder="Describe your progress, any issues, or completion details..."></textarea>
                            <small class="text-muted">This remark will be added to the history</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-paper-plane"></i> Submit Remarks
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    
    <?php if($assignment->completion_remarks): ?>
    <div class="modal fade" id="remarksModal<?php echo e($assignment->id); ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-history"></i> Remarks History
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="text-muted small d-block">Work Item</label>
                        <strong><?php echo e($assignment->workItem->item_description ?? 'N/A'); ?></strong>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small d-block">Employee</label>
                        <strong><?php echo e($assignment->employee->name ?? 'N/A'); ?></strong>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small d-block">Remarks History</label>
                        <div class="p-3 bg-light rounded" style="white-space: pre-line; max-height: 400px; overflow-y: auto;">
                            <?php echo e($assignment->completion_remarks); ?>

                        </div>
                    </div>
                    <?php if($assignment->completed_at): ?>
                    <div class="mb-3">
                        <label class="text-muted small d-block">Completed At</label>
                        <strong><?php echo e($assignment->completed_at->format('d-m-Y H:i')); ?></strong>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/employee/portal/work-assigned.blade.php ENDPATH**/ ?>