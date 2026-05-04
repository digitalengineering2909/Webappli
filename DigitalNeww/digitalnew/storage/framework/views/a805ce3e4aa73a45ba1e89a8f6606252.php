<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Attendance Approval</h1>
            <p class="text-muted mb-0">Approve or reject daily attendance records</p>
        </div>
        <a href="<?php echo e(route('hr.attendance.daily')); ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Attendance
        </a>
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

    <div class="card shadow mb-4">
        <div class="card-body">
            <form class="row g-3 mb-3" method="GET" action="<?php echo e(route('hr.attendance.approval')); ?>">
                <div class="col-auto">
                    <label class="form-label mb-0 fw-semibold">Select Date</label>
                    <input type="date" name="date" class="form-control" value="<?php echo e($date->format('Y-m-d')); ?>">
                </div>
                <div class="col-auto d-flex align-items-end">
                    <button class="btn btn-primary"><i class="fas fa-filter me-1"></i> Filter</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Employee</th>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Start Time</th>
                            <th>End Time</th>
                            <th>Duration / Leave Type</th>
                            <th>Remarks</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $attendances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attendance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $start = $attendance->start_time ? Carbon\Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->start_time, 'Asia/Kolkata') : null;
                                $end = $attendance->end_time ? Carbon\Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->end_time, 'Asia/Kolkata') : null;
                                $duration = $start && $end ? $start->diff($end) : null;
                            ?>
                            <tr>
                                <td>
                                    <strong><?php echo e($attendance->employee->name ?? 'N/A'); ?></strong>
                                    <div class="text-muted small"><?php echo e($attendance->employee->employee_id ?? ''); ?></div>
                                </td>
                                <td><?php echo e($attendance->date->format('M d, Y')); ?></td>
                                <td>
                                    <?php if($attendance->is_leave): ?>
                                        <span class="badge bg-warning">
                                            <i class="fas fa-calendar-times me-1"></i> Leave
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-info">
                                            <i class="fas fa-clock me-1"></i> Present
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($attendance->is_leave): ?>
                                        <span class="text-muted">—</span>
                                    <?php elseif($attendance->start_time): ?>
                                        <?php echo e(Carbon\Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->start_time, 'Asia/Kolkata')->format('h:i A')); ?>

                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($attendance->is_leave): ?>
                                        <span class="text-muted">—</span>
                                    <?php elseif($attendance->end_time): ?>
                                        <?php echo e(Carbon\Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->end_time, 'Asia/Kolkata')->format('h:i A')); ?>

                                    <?php elseif($attendance->start_time): ?>
                                        <span class="badge bg-warning">
                                            <i class="fas fa-exclamation-triangle me-1"></i> Missing
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($attendance->is_leave): ?>
                                        <span class="badge bg-secondary">
                                            <?php echo e($leaveTypes[$attendance->leave_type] ?? ucfirst($attendance->leave_type ?? 'N/A')); ?>

                                        </span>
                                    <?php elseif($duration): ?>
                                        <?php echo e(sprintf('%02d:%02d:%02d', $duration->h, $duration->i, $duration->s)); ?>

                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($attendance->remarks): ?>
                                        <span class="text-muted small" title="<?php echo e($attendance->remarks); ?>">
                                            <?php echo e(Str::limit($attendance->remarks, 30)); ?>

                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo e($attendance->status === 'approved' ? 'success' : ($attendance->status === 'rejected' ? 'danger' : 'warning')); ?>">
                                        <?php echo e(ucfirst($attendance->status)); ?>

                                    </span>
                                </td>
                                <td>
                                    <?php if($attendance->status === 'pending'): ?>
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#approveModal<?php echo e($attendance->id); ?>">
                                                <i class="fas fa-check me-1"></i> Approve
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal<?php echo e($attendance->id); ?>">
                                                <i class="fas fa-times me-1"></i> Reject
                                            </button>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted small">
                                            <?php if($attendance->approver): ?>
                                                Approved by: <?php echo e($attendance->approver->name); ?>

                                            <?php endif; ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>

                            <!-- Approve Modal -->
                            <div class="modal fade" id="approveModal<?php echo e($attendance->id); ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="<?php echo e(route('hr.attendance.approve', $attendance)); ?>" method="POST" class="attendance-approve-form">
                                            <?php echo csrf_field(); ?>
                                            <div class="modal-header">
                                                <h5 class="modal-title">Approve Attendance</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Are you sure you want to approve 
                                                    <?php if($attendance->is_leave): ?>
                                                        <strong>leave</strong> for
                                                    <?php else: ?>
                                                        <strong>attendance</strong> for
                                                    <?php endif; ?>
                                                    <strong><?php echo e($attendance->employee->name); ?></strong>?
                                                </p>
                                                <?php if($attendance->is_leave): ?>
                                                    <div class="alert alert-info mb-3">
                                                        <strong>Leave Type:</strong> <?php echo e($leaveTypes[$attendance->leave_type] ?? ucfirst($attendance->leave_type ?? 'N/A')); ?><br>
                                                        <strong>Date:</strong> <?php echo e($attendance->date->format('M d, Y')); ?><br>
                                                        <?php if($attendance->remarks): ?>
                                                            <strong>Employee Remarks:</strong> <?php echo e($attendance->remarks); ?>

                                                        <?php endif; ?>
                                                    </div>
                                                <?php else: ?>
                                                    <?php if($attendance->start_time && $attendance->end_time): ?>
                                                        <div class="alert alert-info mb-3">
                                                            <strong>Start Time:</strong> <?php echo e(Carbon\Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->start_time, 'Asia/Kolkata')->format('h:i A')); ?><br>
                                                            <strong>End Time:</strong> <?php echo e(Carbon\Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->end_time, 'Asia/Kolkata')->format('h:i A')); ?><br>
                                                            <?php if($duration): ?>
                                                                <strong>Duration:</strong> <?php echo e(sprintf('%02d:%02d:%02d', $duration->h, $duration->i, $duration->s)); ?>

                                                            <?php endif; ?>
                                                        </div>
                                                    <?php elseif($attendance->start_time && !$attendance->end_time): ?>
                                                        <div class="alert alert-warning mb-3">
                                                            <i class="fas fa-exclamation-triangle me-2"></i>
                                                            <strong>Incomplete Attendance:</strong> Start time recorded but end time is missing.<br>
                                                            <strong>Start Time:</strong> <?php echo e(Carbon\Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->start_time, 'Asia/Kolkata')->format('h:i A')); ?><br>
                                                            <small class="text-muted">Please enter the end time below to complete this attendance record.</small>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="endTime<?php echo e($attendance->id); ?>" class="form-label">
                                                                <strong>End Time</strong> <span class="text-danger">*</span>
                                                            </label>
                                                            <input type="time" 
                                                                   class="form-control" 
                                                                   id="endTime<?php echo e($attendance->id); ?>" 
                                                                   name="end_time" 
                                                                   value="<?php echo e(old('end_time', $attendance->end_time ? Carbon\Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->end_time)->format('H:i') : '')); ?>"
                                                                   data-start-time="<?php echo e($attendance->start_time); ?>"
                                                                   required>
                                                            <small class="text-muted">Enter the time when attendance should be stopped (must be after start time)</small>
                                                        </div>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                                <div class="mb-3">
                                                    <label for="approveRemarks<?php echo e($attendance->id); ?>" class="form-label">Remarks (Optional)</label>
                                                    <textarea class="form-control" id="approveRemarks<?php echo e($attendance->id); ?>" name="remarks" rows="3" placeholder="Add any additional remarks..."></textarea>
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

                            <!-- Reject Modal -->
                            <div class="modal fade" id="rejectModal<?php echo e($attendance->id); ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="<?php echo e(route('hr.attendance.reject', $attendance)); ?>" method="POST" class="attendance-reject-form">
                                            <?php echo csrf_field(); ?>
                                            <div class="modal-header">
                                                <h5 class="modal-title">Reject Attendance</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Are you sure you want to reject 
                                                    <?php if($attendance->is_leave): ?>
                                                        <strong>leave</strong> for
                                                    <?php else: ?>
                                                        <strong>attendance</strong> for
                                                    <?php endif; ?>
                                                    <strong><?php echo e($attendance->employee->name); ?></strong>?
                                                </p>
                                                <?php if($attendance->is_leave): ?>
                                                    <div class="alert alert-warning mb-3">
                                                        <strong>Leave Type:</strong> <?php echo e($leaveTypes[$attendance->leave_type] ?? ucfirst($attendance->leave_type ?? 'N/A')); ?><br>
                                                        <strong>Date:</strong> <?php echo e($attendance->date->format('M d, Y')); ?><br>
                                                        <?php if($attendance->remarks): ?>
                                                            <strong>Employee Remarks:</strong> <?php echo e($attendance->remarks); ?>

                                                        <?php endif; ?>
                                                    </div>
                                                <?php else: ?>
                                                    <?php if($attendance->start_time && $attendance->end_time): ?>
                                                        <div class="alert alert-warning mb-3">
                                                            <strong>Start Time:</strong> <?php echo e(Carbon\Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->start_time, 'Asia/Kolkata')->format('h:i A')); ?><br>
                                                            <strong>End Time:</strong> <?php echo e(Carbon\Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->end_time, 'Asia/Kolkata')->format('h:i A')); ?>

                                                        </div>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                                <div class="mb-3">
                                                    <label for="rejectRemarks<?php echo e($attendance->id); ?>" class="form-label">Rejection Reason (Required)</label>
                                                    <textarea class="form-control" id="rejectRemarks<?php echo e($attendance->id); ?>" name="remarks" rows="3" required placeholder="Please provide a reason for rejection..."></textarea>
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
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">No attendance records found for this date.</td>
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
    // Confirmation for Modal Approve buttons
    document.querySelectorAll('.confirm-modal-approve-btn').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            const form = this.closest('form');
            const formType = form.className;
            
            // Validate end_time if present
            const endTimeInput = form.querySelector('input[name="end_time"]');
            if (endTimeInput && endTimeInput.required) {
                const endTime = endTimeInput.value;
                if (!endTime) {
                    e.preventDefault();
                    alert('Please enter the end time.');
                    endTimeInput.focus();
                    return false;
                }
                
                // Validate end_time is after start_time
                const startTime = endTimeInput.getAttribute('data-start-time');
                if (startTime) {
                    // Convert start_time (H:i:s) to H:i format for comparison
                    const startTime24 = startTime.substring(0, 5); // Get HH:mm from HH:mm:ss
                    
                    if (endTime <= startTime24) {
                        e.preventDefault();
                        alert('End time must be after start time (' + startTime24 + ').');
                        endTimeInput.focus();
                        return false;
                    }
                }
            }
            
            let message = 'Are you sure you want to approve this attendance?';
            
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
            let message = 'Are you sure you want to reject this attendance?';
            
            if (!confirm(message)) {
                e.preventDefault();
                return false;
            }
        });
    });
});
</script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/hr/attendance/approval.blade.php ENDPATH**/ ?>