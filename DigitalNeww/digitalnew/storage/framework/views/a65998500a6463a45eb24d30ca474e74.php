<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">
                <i class="fas fa-calendar-check text-primary me-2"></i>Apply for Leave
            </h1>
            <p class="text-muted mb-0">Submit your leave application for approval</p>
        </div>
        <a href="<?php echo e(route('hr.attendance.daily')); ?>" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back
        </a>
    </div>

    <!-- Success/Error Messages -->
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i><?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i><?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <!-- Main Form Section -->
        <div class="col-lg-8">
                    <form action="<?php echo e(route('hr.leave.apply')); ?>" method="POST" id="leaveApplicationForm">
                        <?php echo csrf_field(); ?>
                <?php if(isset($leaveApplication) && $leaveApplication): ?>
                    <input type="hidden" name="leave_application_id" value="<?php echo e($leaveApplication->id); ?>">
                <?php endif; ?>
                
                <!-- Step 1: Employee Selection (for Admin/HR) -->
                <?php if($isAdminOrHR): ?>
                <div class="card shadow-sm mb-4 border-0">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0">
                            <i class="fas fa-user me-2"></i>Step 1: Select Employee
                        </h6>
                    </div>
                    <div class="card-body">
                        <label for="employee_id" class="form-label fw-bold">Employee <span class="text-danger">*</span></label>
                        <select name="employee_id" id="employee_id" class="form-select form-select-lg employee-select" required>
                            <option value="">Choose an employee...</option>
                            <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($emp->id); ?>" <?php echo e((old('employee_id', $selectedEmployee->id) == $emp->id) ? 'selected' : ''); ?>>
                                    <?php echo e($emp->employee_id); ?> - <?php echo e($emp->name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                </div>
                <?php else: ?>
                <input type="hidden" name="employee_id" value="<?php echo e($selectedEmployee->id); ?>">
                <?php endif; ?>

                <!-- Step 2: Leave Balance Display -->
                <?php if(isset($leaveBalances) && count($leaveBalances) > 0): ?>
                <div class="card shadow-sm mb-4 border-0">
                    <div class="card-header bg-info text-white">
                        <h6 class="mb-0">
                            <i class="fas fa-wallet me-2"></i>Step 2: Your Leave Balance
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <?php $__currentLoopData = $leaveBalances; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $balance): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="card h-100 border-left-<?php echo e($balance['available'] > 0 ? 'success' : 'danger'); ?> shadow-sm" style="border-left-width: 4px;">
                                    <div class="card-body p-3">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div>
                                                <h6 class="mb-1 fw-bold text-primary"><?php echo e($balance['leave_type']->short_name); ?></h6>
                                                <small class="text-muted"><?php echo e($balance['leave_type']->full_name); ?></small>
                                            </div>
                                            <span class="badge bg-<?php echo e($balance['available'] > 0 ? 'success' : 'danger'); ?> rounded-pill">
                                                <?php echo e($balance['available']); ?>

                                            </span>
                                        </div>
                                        <div class="mt-2">
                                            <div class="d-flex justify-content-between small mb-1">
                                                <span class="text-muted">Assigned:</span>
                                                <span class="fw-bold"><?php echo e($balance['assigned']); ?> days</span>
                                            </div>
                                            <div class="d-flex justify-content-between small mb-1">
                                                <span class="text-muted">Used:</span>
                                                <span class="fw-bold text-warning"><?php echo e($balance['used']); ?> days</span>
                                            </div>
                                            <?php if(isset($balance['pending']) && $balance['pending'] > 0): ?>
                                            <div class="d-flex justify-content-between small mb-1">
                                                <span class="text-muted">Pending:</span>
                                                <span class="fw-bold text-info"><?php echo e($balance['pending']); ?> days</span>
                                            </div>
                                            <?php endif; ?>
                                            <div class="d-flex justify-content-between small">
                                                <span class="text-muted">Available:</span>
                                                <span class="fw-bold text-<?php echo e($balance['available'] > 0 ? 'success' : 'danger'); ?>">
                                                    <?php echo e($balance['available']); ?> days
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <div class="alert alert-warning shadow-sm mb-4">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>No Leave Types Assigned</strong><br>
                    No leave types have been assigned to this employee. Please contact HR to assign leave types.
                </div>
                <?php endif; ?>

                <!-- Step 3: Leave Type Selection -->
                <?php if(isset($activeLeave) && $activeLeave): ?>
                <!-- Active Leave Detected - Show Regular/Extension/Early Return Options -->
                <div class="alert alert-info shadow-sm mb-4">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-info-circle fa-2x me-3 mt-1"></i>
                        <div class="flex-grow-1">
                            <h5 class="alert-heading mb-2">Active Leave Detected</h5>
                            <p class="mb-2">You currently have an approved leave from <strong><?php echo e($activeLeave->start_date->format('M d, Y')); ?></strong> to <strong><?php echo e($activeLeave->end_date->format('M d, Y')); ?></strong>.</p>
                            <p class="mb-0">You can apply for <strong>Regular Leave</strong>, <strong>Extension</strong>, or <strong>Early Return</strong>.</p>
                        </div>
                    </div>
                </div>
                
                <div class="card shadow-sm mb-4 border-0">
                    <div class="card-header bg-secondary text-white">
                        <h6 class="mb-0">
                            <i class="fas fa-tasks me-2"></i>Step 3: Choose Action
                        </h6>
                    </div>
                    <div class="card-body">
                        <input type="hidden" name="parent_leave_id" id="parent_leave_id" value="<?php echo e($activeLeave->id); ?>" data-required-for="extension,early_return">
                        <?php if(isset($effectiveEndDate) && $effectiveEndDate): ?>
                        <input type="hidden" id="effective_end_date" value="<?php echo e($effectiveEndDate->format('Y-m-d')); ?>">
                        <input type="hidden" id="effective_total_days" value="<?php echo e($effectiveTotalDays ?? 0); ?>">
                        <?php else: ?>
                        <input type="hidden" id="effective_end_date" value="<?php echo e($activeLeave->end_date->format('Y-m-d')); ?>">
                        <input type="hidden" id="effective_total_days" value="<?php echo e($activeLeave->total_days ?? ($activeLeave->start_date->diffInDays($activeLeave->end_date) + 1)); ?>">
                        <?php endif; ?>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <input type="radio" class="btn-check" name="leave_category" id="regularLeaveActive" value="regular" checked>
                                <label class="btn btn-outline-primary w-100 p-4 h-100 leave-type-card" for="regularLeaveActive">
                                    <div class="text-center">
                                        <i class="fas fa-calendar-alt fa-3x mb-3 text-primary"></i>
                                        <h5 class="fw-bold">Regular Leave</h5>
                                        <p class="small mb-0 text-muted">Apply for a new regular leave</p>
                                        <div class="mt-3">
                                            <span class="badge bg-primary">Requires Approval Chain</span>
                                        </div>
                                    </div>
                                </label>
                            </div>
                            <div class="col-md-4">
                                <input type="radio" class="btn-check" name="leave_category" id="extensionLeave" value="extension">
                                <label class="btn btn-outline-success w-100 p-4 h-100 leave-type-card" for="extensionLeave">
                                    <div class="text-center">
                                        <i class="fas fa-calendar-plus fa-3x mb-3 text-success"></i>
                                        <h5 class="fw-bold">Extension</h5>
                                        <p class="small mb-0 text-muted">Extend your current leave</p>
                                        <div class="mt-3">
                                            <span class="badge bg-success">Requires Approval Chain</span>
                                        </div>
                                    </div>
                                </label>
                            </div>
                            <div class="col-md-4">
                                <input type="radio" class="btn-check" name="leave_category" id="earlyReturnLeave" value="early_return">
                                <label class="btn btn-outline-info w-100 p-4 h-100 leave-type-card" for="earlyReturnLeave">
                                    <div class="text-center">
                                        <i class="fas fa-calendar-minus fa-3x mb-3 text-info"></i>
                                        <h5 class="fw-bold">Early Return</h5>
                                        <p class="small mb-0 text-muted">Return early from leave</p>
                                        <div class="mt-3">
                                            <span class="badge bg-info">Requires Approval Chain</span>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>
                        <div class="alert alert-info mt-3 mb-0">
                            <div class="row">
                                <div class="col-md-4">
                                    <strong><i class="fas fa-info-circle me-1"></i>Regular Leave:</strong>
                                    <ul class="mb-0 small">
                                        <li>Apply for a completely new leave</li>
                                        <li>Can overlap with current leave</li>
                                        <li>Approval: Manager → Location Head → HR</li>
                                    </ul>
                                </div>
                                <div class="col-md-4">
                                    <strong><i class="fas fa-info-circle me-1"></i>Extension:</strong>
                                    <ul class="mb-0 small">
                                        <li>Extend leave beyond current end date</li>
                                        <li>Start date: Day after current leave ends</li>
                                        <li>Approval: Manager → Location Head → HR</li>
                                    </ul>
                                </div>
                                <div class="col-md-4">
                                    <strong><i class="fas fa-info-circle me-1"></i>Early Return:</strong>
                                    <ul class="mb-0 small">
                                        <li>Return before current leave ends</li>
                                        <li>End date must be before current leave end date</li>
                                        <li>Approval: Manager → Location Head → HR</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <!-- No Active Leave - Show Regular/Temporary Options -->
                <div class="card shadow-sm mb-4 border-0">
                    <div class="card-header bg-secondary text-white">
                        <h6 class="mb-0">
                            <i class="fas fa-tasks me-2"></i>Step 3: Choose Leave Type
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <input type="radio" class="btn-check" name="leave_category" id="regularLeave" value="regular" checked>
                                <label class="btn btn-outline-primary w-100 p-4 h-100 leave-type-card" for="regularLeave">
                                    <div class="text-center">
                                        <i class="fas fa-calendar-alt fa-3x mb-3 text-primary"></i>
                                        <h5 class="fw-bold">Regular Leave</h5>
                                        <p class="small mb-0 text-muted">Multiple days leave</p>
                                        <div class="mt-3">
                                            <span class="badge bg-primary">Requires Approval Chain</span>
                                        </div>
                                    </div>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <input type="radio" class="btn-check" name="leave_category" id="temporaryLeave" value="temporary">
                                <label class="btn btn-outline-warning w-100 p-4 h-100 leave-type-card" for="temporaryLeave">
                                    <div class="text-center">
                                        <i class="fas fa-exclamation-triangle fa-3x mb-3 text-warning"></i>
                                        <h5 class="fw-bold">Temporary Leave</h5>
                                        <p class="small mb-0 text-muted">Single day emergency leave</p>
                                        <div class="mt-3">
                                            <span class="badge bg-warning text-dark">Quick Approval</span>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>
                        <div class="alert alert-info mt-3 mb-0">
                            <div class="row">
                                <div class="col-md-6">
                                    <strong><i class="fas fa-info-circle me-1"></i>Regular Leave:</strong>
                                    <ul class="mb-0 small">
                                        <li>For multiple days</li>
                                        <li>Approval: Manager → Location Head → HR</li>
                                        <li>Can combine multiple leave types</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <strong><i class="fas fa-info-circle me-1"></i>Temporary Leave:</strong>
                                    <ul class="mb-0 small">
                                        <li>For single day only</li>
                                        <li>Apply 24 hours before until 7 AM</li>
                                        <li>Direct HR approval</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Step 4: Leave Application Details (Regular Leave) -->
                <div id="leaveTypeField" class="card shadow-sm mb-4 border-0" style="display: none;">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0">
                            <i class="fas fa-layer-group me-2"></i>Step 4: Leave Details
                        </h6>
                    </div>
                    <div class="card-body">
                        <!-- Total Days Input First -->
                        <div class="mb-4">
                            <label for="total_leave_days" class="form-label fw-bold">
                                <i class="fas fa-calendar-alt me-1 text-primary"></i>Total Leave Days Required <span class="text-danger">*</span>
                            </label>
                            <input type="number" 
                                   class="form-control form-control-lg <?php $__errorArgs = ['total_leave_days'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="total_leave_days" 
                                   name="total_leave_days"
                                   min="1" 
                                   max="365" 
                                   placeholder="Enter total number of days"
                                   value="<?php echo e(old('total_leave_days', isset($leaveApplication) ? $leaveApplication->total_days : '')); ?>"
                                   required>
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Enter the total number of days you need leave for.
                            </small>
                            <?php $__errorArgs = ['total_leave_days'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        
                        <!-- Leave Types Distribution (Shown after total days entered) -->
                        <div id="leaveTypesSection" style="display: none;">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <label class="form-label fw-bold mb-0">
                                    <i class="fas fa-tags me-1 text-primary"></i>Select Leave Types & Distribute Days
                                </label>
                                <button type="button" class="btn btn-sm btn-success" id="addLeaveTypeRow">
                                    <i class="fas fa-plus me-1"></i> Add Leave Type
                                </button>
                            </div>
                            <div id="leaveTypesContainer">
                                <!-- Leave type rows will be added here -->
                            </div>
                            <div class="alert alert-info mt-3 mb-0">
                                <i class="fas fa-lightbulb me-2"></i>
                                <strong>Tip:</strong> Select leave types and distribute days. Total distributed days must match the total days entered above.
                            </div>
                            <div class="mt-3">
                                <div class="alert alert-light border">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <i class="fas fa-calculator me-2 text-primary"></i>
                                            <strong>Distributed: <span class="text-primary" id="totalDistributedDays">0</span> / <span id="requiredTotalDays">0</span> days</strong>
                                        </div>
                                        <div id="daysMatchStatus">
                                            <span class="badge bg-secondary">Not matched</span>
                                        </div>
                                    </div>
                                </div>
                                <div id="balanceWarning" class="alert mt-2" style="display: none;">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <span id="balanceWarningText"></span>
                                </div>
                            </div>
                        </div>

                        <!-- Start Date Selection (Shown after days are distributed) -->
                        <div id="startDateSection" style="display: none;" class="mt-4">
                            <hr>
                            <label for="start_date" class="form-label fw-bold">
                                <i class="fas fa-calendar-alt me-1 text-success"></i>Start Date <span class="text-danger">*</span>
                            </label>
                            <input type="date" 
                                   class="form-control form-control-lg <?php $__errorArgs = ['start_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="start_date" 
                                   name="start_date"
                                   value="<?php echo e(old('start_date', isset($leaveApplication) ? $leaveApplication->start_date->format('Y-m-d') : '')); ?>" 
                                   <?php if(!$isAdminOrHR): ?> min="<?php echo e(\Carbon\Carbon::today('Asia/Kolkata')->format('Y-m-d')); ?>" <?php endif; ?>
                                   required>
                                <?php $__errorArgs = ['start_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                        <!-- End Date Display Section (Always visible for regular/extension/early return) -->
                        <div id="endDateDisplaySection" style="display: none;" class="mt-4">
                            <hr>
                            <div class="alert alert-success">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <i class="fas fa-calendar-check me-2"></i>
                                                <strong>End Date:</strong>
                                            </div>
                                            <div>
                                                <strong id="calculatedEndDate" class="text-success">-</strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <i class="fas fa-sign-in-alt me-2"></i>
                                                <strong>Joining Date:</strong>
                                            </div>
                                            <div>
                                                <strong id="calculatedJoiningDate" class="text-info">-</strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-2">
                                    <small class="text-muted" id="dateCalculationInfo">
                                        <i class="fas fa-info-circle me-1"></i>
                                        <span id="dateCalculationText">End date and joining date will be calculated automatically based on start date and total days.</span>
                                    </small>
                                </div>
                            </div>
                            <input type="hidden" id="end_date" name="end_date">
                        </div>

                        <?php $__errorArgs = ['leave_types'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="alert alert-danger mt-2"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                        
                <!-- Step 4: Date Selection (Temporary Leave) -->
                <div id="temporaryLeaveFields" style="display: none;" class="card shadow-sm mb-4 border-0">
                    <div class="card-header bg-warning text-dark">
                        <h6 class="mb-0">
                            <i class="fas fa-calendar-day me-2"></i>Step 4: Select Leave Date
                        </h6>
                    </div>
                    <div class="card-body">
                        <label for="temporary_leave_date" class="form-label fw-bold">
                            <i class="fas fa-calendar me-1 text-warning"></i>Leave Date <span class="text-danger">*</span>
                        </label>
                        <input type="date" 
                               class="form-control form-control-lg <?php $__errorArgs = ['temporary_leave_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                               id="temporary_leave_date" 
                               name="temporary_leave_date" 
                                       value="<?php echo e(old('temporary_leave_date')); ?>" 
                                       <?php if(!$isAdminOrHR): ?> min="<?php echo e(\Carbon\Carbon::today('Asia/Kolkata')->format('Y-m-d')); ?>" <?php endif; ?>>
                                <?php $__errorArgs = ['temporary_leave_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <div class="alert alert-warning mt-3 mb-0">
                            <i class="fas fa-clock me-2"></i>
                            <strong>Time Restriction:</strong> Can be applied 24 hours before the leave date until 7:00 AM on that day.
                            </div>
                        <div id="temporaryLeaveTimeRestriction" class="alert alert-danger mt-2" style="display: none;">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <span id="temporaryLeaveTimeMessage"></span>
                        </div>
                            </div>
                        </div>
                        

                <!-- Step 5: Leave Type Selection (Temporary Leave) -->
                <div id="temporaryLeaveTypeField" style="display: none;" class="card shadow-sm mb-4 border-0">
                    <div class="card-header bg-warning text-dark">
                        <h6 class="mb-0">
                            <i class="fas fa-tag me-2"></i>Step 5: Select Leave Type
                        </h6>
                    </div>
                    <div class="card-body">
                        <label for="temporary_leave_type_select" class="form-label fw-bold">Leave Type <span class="text-danger">*</span></label>
                        <select class="form-select form-select-lg <?php $__errorArgs = ['temporary_leave_type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                id="temporary_leave_type_select">
                            <option value="">Choose a leave type...</option>
                            <?php $__currentLoopData = $leaveTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $leaveType): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if(!$leaveType->is_payable): ?>
                                <option value="<?php echo e($leaveType->short_name); ?>" <?php echo e(old('temporary_leave_type') == $leaveType->short_name ? 'selected' : ''); ?>>
                                    <?php echo e($leaveType->short_name); ?> - <?php echo e($leaveType->full_name); ?>

                                    </option>
                                <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        <input type="hidden" name="temporary_leave_type" id="temporary_leave_type_hidden">
                        <?php $__errorArgs = ['temporary_leave_type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <div class="alert alert-warning mt-3 mb-0">
                            <i class="fas fa-info-circle me-2"></i>
                            Only non-payable leave types are available for temporary leave.
                        </div>
                    </div>
                        </div>

                <!-- Step 5: Reason -->
                <div class="card shadow-sm mb-4 border-0" id="reasonCard">
                    <div class="card-header bg-dark text-white">
                        <h6 class="mb-0">
                            <i class="fas fa-comment-alt me-2"></i>Step 5: Leave Reason
                        </h6>
                    </div>
                    <div class="card-body">
                        <label for="reason" class="form-label fw-bold">Reason for Leave <span class="text-danger">*</span></label>
                            <textarea class="form-control <?php $__errorArgs = ['reason'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                  id="reason" 
                                  name="reason" 
                                  rows="4" 
                                  placeholder="Please provide a detailed reason for your leave application..."
                                  required><?php echo e(old('reason', isset($leaveApplication) ? $leaveApplication->reason : '')); ?></textarea>
                            <?php $__errorArgs = ['reason'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>Be specific and clear about your leave reason.
                        </small>
                    </div>
                        </div>

                <!-- Submit Button -->
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <button type="submit" class="btn btn-primary btn-lg w-100" id="submitLeaveBtn">
                            <i class="fas fa-paper-plane me-2"></i>Submit Leave Application
                            </button>
                    </div>
                        </div>
                    </form>
                </div>

        <!-- Sidebar: Recent Leave Applications -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-secondary text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-history me-2"></i>Recent Applications
                    </h6>
                </div>
                <div class="card-body p-0">
                    <?php if($myLeaves->count() > 0 || $myTemporaryLeaves->count() > 0): ?>
                        <div class="list-group list-group-flush">
                            <?php $__currentLoopData = $myLeaves->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $leave): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1">
                                                <span class="badge bg-primary"><?php echo e($leave->leave_type); ?></span>
                                                <?php if($leave->status === 'rejected' && $leave->is_editable && ($leave->location_head_forwarding_status === 'not_forwarded' || $leave->recommendation_status === 'rejected')): ?>
                                                    <span class="badge bg-info">
                                                        <i class="fas fa-edit me-1"></i>Amendment Request
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-<?php echo e($leave->status === 'approved' ? 'success' : ($leave->status === 'rejected' ? 'danger' : 'warning')); ?>">
                                                        <?php echo e(ucfirst($leave->status)); ?>

                                                    </span>
                                                <?php endif; ?>
                                            </h6>
                                            <small class="text-muted">
                                                <?php echo e($leave->start_date->format('M d')); ?> - <?php echo e($leave->end_date->format('M d, Y')); ?>

                                            </small>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php $__currentLoopData = $myTemporaryLeaves->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tempLeave): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1">
                                                <span class="badge bg-warning text-dark">Temporary</span>
                                                <span class="badge bg-<?php echo e($tempLeave->status === 'approved' ? 'success' : ($tempLeave->status === 'rejected' ? 'danger' : 'warning')); ?>">
                                                    <?php echo e(ucfirst($tempLeave->status)); ?>

                                                </span>
                                            </h6>
                                            <small class="text-muted"><?php echo e($tempLeave->leave_date->format('M d, Y')); ?></small>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <div class="card-footer text-center">
                            <a href="#leaveHistory" class="btn btn-sm btn-outline-primary" onclick="document.getElementById('leaveHistory').scrollIntoView({behavior: 'smooth'})">
                                View All <i class="fas fa-arrow-down ms-1"></i>
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <p class="text-muted mb-0">No leave applications yet</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
                </div>
            </div>

    <!-- Leave History Section -->
    <div class="row mt-4" id="leaveHistory">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">
                        <i class="fas fa-list me-2"></i>Leave History
                    </h6>
                    <div class="btn-group btn-group-sm" role="group">
                        <input type="radio" class="btn-check" name="leaveFilter" id="filterAll" value="all" checked>
                        <label class="btn btn-outline-primary" for="filterAll">All</label>
                        
                        <input type="radio" class="btn-check" name="leaveFilter" id="filterRegular" value="regular">
                        <label class="btn btn-outline-primary" for="filterRegular">Regular</label>
                        
                        <input type="radio" class="btn-check" name="leaveFilter" id="filterTemporary" value="temporary">
                        <label class="btn btn-outline-primary" for="filterTemporary">Temporary</label>
                    </div>
                </div>
                <div class="card-body">
                    <?php if($myLeaves->count() > 0 || $myTemporaryLeaves->count() > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Type</th>
                                        <th>Date Range</th>
                                        <th>Days</th>
                                        <th>Leave Type</th>
                                        <th>Status</th>
                                        <th>Pending On</th>
                                        <th>Applied</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="leaveApplicationsTableBody">
                                    <?php $__currentLoopData = $myLeaves; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $leave): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $pendingOn = null;
                                            $pendingOnName = null;
                                            
                                            if ($leave->status === 'pending') {
                                                if ($leave->recommendation_status === 'pending') {
                                                    $pendingOn = 'Manager';
                                                    $pendingOnName = $leave->managerName ?? 'Not Assigned';
                                                } elseif ($leave->recommendation_status === 'approved' && $leave->location_head_forwarding_status === 'pending') {
                                                    $pendingOn = 'Location Head';
                                                    $pendingOnName = $leave->locationHeadName ?? 'Not Assigned';
                                                } elseif ($leave->recommendation_status === 'approved' && $leave->location_head_forwarding_status === 'forwarded' && $leave->hr_approval_status === 'pending') {
                                                    $pendingOn = 'HR';
                                                    $pendingOnName = $leave->hrNames ?? 'Not Assigned';
                                                } elseif ($leave->recommendation_status === 'rejected') {
                                                    $pendingOn = 'Rejected';
                                                    $pendingOnName = $leave->recommendationBy ? $leave->recommendationBy->name : 'Manager';
                                                } elseif ($leave->location_head_forwarding_status === 'not_forwarded') {
                                                    $pendingOn = 'Not Forwarded';
                                                    $pendingOnName = $leave->locationHeadForwardedBy ? $leave->locationHeadForwardedBy->name : 'Location Head';
                                                } elseif ($leave->hr_approval_status === 'rejected') {
                                                    $pendingOn = 'Rejected';
                                                    $pendingOnName = $leave->hrApprovedBy ? $leave->hrApprovedBy->name : 'HR';
                                                }
                                            } elseif ($leave->status === 'approved') {
                                                $pendingOn = 'Approved';
                                                $pendingOnName = $leave->hrApprovedBy ? $leave->hrApprovedBy->name : ($leave->approver ? $leave->approver->name : 'HR');
                                            } elseif ($leave->status === 'rejected') {
                                                // Determine who rejected based on which stage rejected
                                                if ($leave->hr_approval_status === 'rejected' && $leave->hrApprovedBy) {
                                                    $pendingOn = 'Rejected by HR';
                                                    $pendingOnName = $leave->hrApprovedBy->name;
                                                } elseif ($leave->location_head_forwarding_status === 'not_forwarded' && $leave->locationHeadForwardedBy) {
                                                    $pendingOn = 'Rejected by Location Head';
                                                    $pendingOnName = $leave->locationHeadForwardedBy->name;
                                                } elseif ($leave->recommendation_status === 'rejected' && $leave->recommendationBy) {
                                                    $pendingOn = 'Rejected by Manager';
                                                    $pendingOnName = $leave->recommendationBy->name;
                                                } else {
                                                $pendingOn = 'Rejected';
                                                $pendingOnName = $leave->hrApprovedBy ? $leave->hrApprovedBy->name : ($leave->approver ? $leave->approver->name : 'HR');
                                                }
                                            }
                                            
                                            $leaveTypeName = ucfirst($leave->leave_type);
                                            foreach($leaveTypes as $lt) {
                                                if($lt->short_name == $leave->leave_type) {
                                                    $leaveTypeName = $lt->full_name;
                                                    break;
                                                }
                                            }
                                        ?>
                                        <tr class="leave-row regular-leave" data-leave-type="<?php echo e($leave->leave_category ?? 'regular'); ?>">
                                            <td>
                                                <?php if($leave->leave_category === 'extension'): ?>
                                                    <span class="badge bg-success">
                                                        <i class="fas fa-calendar-plus me-1"></i>Extension
                                                </span>
                                                <?php elseif($leave->leave_category === 'early_return'): ?>
                                                    <span class="badge bg-info">
                                                        <i class="fas fa-calendar-minus me-1"></i>Early Return
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-primary">Regular</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo e($leave->start_date->format('M d, Y')); ?> - <?php echo e($leave->end_date->format('M d, Y')); ?></td>
                                            <td><strong><?php echo e($leave->entered_days ?? $leave->total_days); ?></strong></td>
                                            <td><?php echo e($leaveTypeName); ?></td>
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
                                            <td>
                                                <?php if($leave->status === 'pending' && $pendingOn): ?>
                                                    <small class="text-info"><?php echo e($pendingOn); ?></small>
                                                        <?php if($pendingOnName && $pendingOnName !== 'Not Assigned'): ?>
                                                        <br><small class="text-muted"><?php echo e($pendingOnName); ?></small>
                                                        <?php endif; ?>
                                                <?php elseif($leave->status === 'approved'): ?>
                                                    <small class="text-success">Approved</small>
                                                <?php elseif($leave->status === 'rejected'): ?>
                                                    <?php if($leave->is_editable && ($leave->location_head_forwarding_status === 'not_forwarded' || $leave->recommendation_status === 'rejected')): ?>
                                                        <small class="text-info">Leave Amendment Request</small>
                                                    <?php if($pendingOnName): ?>
                                                            <br><small class="text-muted"><strong><?php echo e($pendingOn); ?>:</strong> <?php echo e($pendingOnName); ?></small>
                                                    <?php endif; ?>
                                                    <?php else: ?>
                                                        <small class="text-danger">Rejected</small>
                                                    <?php if($pendingOnName): ?>
                                                            <br><small class="text-danger"><strong><?php echo e($pendingOn); ?>:</strong> <?php echo e($pendingOnName); ?></small>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                    <?php if($leave->rejection_reason): ?>
                                                        <br><small class="text-muted"><em><?php echo e(Str::limit($leave->rejection_reason, 50)); ?></em></small>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><small class="text-muted"><?php echo e($leave->created_at->format('M d, Y')); ?></small></td>
                                            <td>
                                                <?php if($leave->status === 'rejected' && $leave->is_editable): ?>
                                                    <a href="<?php echo e(route('hr.leave.edit', $leave->id)); ?>" class="btn btn-sm btn-warning" title="Edit and Reapply">
                                                        <i class="fas fa-edit me-1"></i>Edit
                                                    </a>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    
                                    <?php $__currentLoopData = $myTemporaryLeaves; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tempLeave): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $tempLeaveTypeName = ucfirst($tempLeave->leave_type);
                                            foreach($leaveTypes as $lt) {
                                                if($lt->short_name == $tempLeave->leave_type) {
                                                    $tempLeaveTypeName = $lt->full_name;
                                                    break;
                                                }
                                            }
                                        ?>
                                        <tr class="leave-row temporary-leave" data-leave-type="temporary">
                                            <td><span class="badge bg-warning text-dark">Temporary</span></td>
                                            <td><?php echo e($tempLeave->leave_date->format('M d, Y')); ?></td>
                                            <td><strong>1</strong></td>
                                            <td><?php echo e($tempLeaveTypeName); ?></td>
                                            <td>
                                                <span class="badge bg-<?php echo e($tempLeave->status === 'approved' ? 'success' : ($tempLeave->status === 'rejected' ? 'danger' : 'warning')); ?>">
                                                    <?php echo e(ucfirst($tempLeave->status)); ?>

                                                </span>
                                            </td>
                                            <td>
                                                <?php if($tempLeave->status === 'pending'): ?>
                                                    <small class="text-info">HR</small>
                                                <?php elseif($tempLeave->status === 'approved'): ?>
                                                    <small class="text-success">Approved</small>
                                                <?php elseif($tempLeave->status === 'rejected'): ?>
                                                    <small class="text-danger">Rejected</small>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><small class="text-muted"><?php echo e($tempLeave->created_at->format('M d, Y')); ?></small></td>
                                            <td>
                                                <span class="text-muted">-</span>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5" id="noLeavesMessage">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No leave applications found.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container {
        width: 100% !important;
    }
    .leave-type-card {
        transition: all 0.3s ease;
        border: 2px solid transparent !important;
    }
    .leave-type-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .btn-check:checked + .leave-type-card {
        border-color: var(--bs-primary) !important;
        background-color: rgba(var(--bs-primary-rgb), 0.1);
    }
    .leave-type-row {
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 15px;
        border: 2px solid #e9ecef;
        transition: all 0.3s ease;
    }
    .leave-type-row:hover {
        border-color: #007bff;
        box-shadow: 0 2px 8px rgba(0,123,255,0.1);
    }
    .leave-type-row:last-child {
        margin-bottom: 0;
    }
    .border-left-success {
        border-left: 4px solid #28a745 !important;
    }
    .border-left-danger {
        border-left: 4px solid #dc3545 !important;
    }
    .card-header {
        border-bottom: 2px solid rgba(0,0,0,0.1);
    }
    .form-control-lg, .form-select-lg {
        font-size: 1rem;
        padding: 0.75rem 1rem;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
// Initialize Select2 for employee dropdown
<?php if($isAdminOrHR): ?>
$(document).ready(function() {
    $('#employee_id').select2({
        placeholder: 'Choose an employee...',
        allowClear: true,
        width: '100%',
    });
    
    $('#employee_id').on('change', function() {
        const employeeId = $(this).val();
        if (employeeId) {
            window.location.href = '<?php echo e(route("hr.leave.apply")); ?>?employee_id=' + employeeId;
        }
    });
});
<?php endif; ?>

// Leave balances data
const leaveBalances = <?php echo json_encode($leaveBalances ?? [], 15, 512) ?>;
const leaveTypes = <?php echo json_encode($leaveTypes ?? [], 15, 512) ?>;
const parentLeaveTypes = <?php echo json_encode($parentLeaveTypes ?? [], 15, 512) ?>;
const parentLeaveRemainingDays = <?php echo json_encode($parentLeaveRemainingDays ?? [], 15, 512) ?>;

// Debug: Log initial values
console.log('Initial leaveTypes:', leaveTypes);
console.log('Initial parentLeaveTypes:', parentLeaveTypes);
console.log('Initial parentLeaveRemainingDays:', parentLeaveRemainingDays);

let leaveTypeRowCount = 0;
let requiredTotalDays = 0;

// Get available leave types based on category
function getAvailableLeaveTypes() {
    const leaveCategory = document.querySelector('input[name="leave_category"]:checked');
    const categoryValue = leaveCategory ? leaveCategory.value : 'regular';
    
    // For early return, only show parent leave's leave types (the ones actually applied for)
    if (categoryValue === 'early_return') {
        // Check if parentLeaveTypes exists and has items
        // parentLeaveTypes might be a collection object, so check for length property or convert to array
        let availableTypes = [];
        if (parentLeaveTypes) {
            if (Array.isArray(parentLeaveTypes)) {
                availableTypes = parentLeaveTypes;
            } else if (parentLeaveTypes.length !== undefined) {
                // It's a collection-like object, convert to array
                availableTypes = Array.from(parentLeaveTypes);
            } else if (typeof parentLeaveTypes === 'object') {
                // Try to get values from object
                availableTypes = Object.values(parentLeaveTypes);
            }
        }
        
        if (availableTypes.length > 0) {
            console.log('Early return: Using parent leave types', availableTypes);
            return availableTypes;
        }
        
        // If no parent leave types found, show warning but don't break - fallback to all leave types
        console.warn('Early return selected but no parent leave types found. Showing all leave types as fallback.');
        // Fallback to all leave types if parent leave types not found
        if (leaveTypes && Array.isArray(leaveTypes) && leaveTypes.length > 0) {
            return leaveTypes;
        }
        return [];
    }
    // For regular/extension, show all leave types
    if (leaveTypes && Array.isArray(leaveTypes) && leaveTypes.length > 0) {
        return leaveTypes;
    }
    console.error('No leave types available! leaveTypes:', leaveTypes);
    return [];
}

// Refresh leave type rows when category changes
function refreshLeaveTypeRows() {
    const container = document.getElementById('leaveTypesContainer');
    const existingRows = container.querySelectorAll('.leave-type-row');
    const selectedValues = [];
    
    // Save current selections
    existingRows.forEach(row => {
        const select = row.querySelector('.leave-type-select');
        const daysInput = row.querySelector('.leave-days-input');
        if (select && select.value) {
            selectedValues.push({
                leave_type_id: select.value,
                days: daysInput ? daysInput.value : 0
            });
        }
    });
    
    // Clear and rebuild rows
    container.innerHTML = '';
    leaveTypeRowCount = 0;
    
    // Re-add rows with updated options
    if (selectedValues.length > 0) {
        selectedValues.forEach(val => {
            addLeaveTypeRow();
            const lastRow = container.lastElementChild;
            const select = lastRow.querySelector('.leave-type-select');
            const daysInput = lastRow.querySelector('.leave-days-input');
            if (select) select.value = val.leave_type_id;
            if (daysInput) daysInput.value = val.days;
        });
    } else {
        addLeaveTypeRow();
    }
}

// Handle total days input
if (document.getElementById('total_leave_days')) {
    document.getElementById('total_leave_days').addEventListener('input', function() {
        const totalDays = parseInt(this.value) || 0;
        requiredTotalDays = totalDays;
        
        const leaveTypesSection = document.getElementById('leaveTypesSection');
        const requiredTotalDaysElement = document.getElementById('requiredTotalDays');
        
        if (totalDays > 0) {
            if (leaveTypesSection) leaveTypesSection.style.display = 'block';
            if (requiredTotalDaysElement) {
                requiredTotalDaysElement.textContent = totalDays;
            }
            // Clear existing leave type rows and add first one
            const leaveTypesContainer = document.getElementById('leaveTypesContainer');
            if (leaveTypesContainer) leaveTypesContainer.innerHTML = '';
            leaveTypeRowCount = 0;
            addLeaveTypeRow();
        } else {
            if (leaveTypesSection) leaveTypesSection.style.display = 'none';
            const startDateSectionEl = document.getElementById('startDateSection');
            if (startDateSectionEl) {
                startDateSectionEl.style.display = 'none';
            }
        }
        updateDaysMatchStatus();
    });
}

// Add first leave type row on page load (if total days already entered)
function initializeLeaveTypes() {
    const totalDaysInput = document.getElementById('total_leave_days');
    if (totalDaysInput && totalDaysInput.value) {
    const totalDays = parseInt(totalDaysInput.value) || 0;
    if (totalDays > 0) {
        requiredTotalDays = totalDays;
        const leaveTypesSectionEl = document.getElementById('leaveTypesSection');
        if (leaveTypesSectionEl) leaveTypesSectionEl.style.display = 'block';
        const requiredTotalDaysEl = document.getElementById('requiredTotalDays');
        if (requiredTotalDaysEl) requiredTotalDaysEl.textContent = totalDays;
        addLeaveTypeRow();
    }
    }
}

// Add new leave type row with improved design
function addLeaveTypeRow() {
    leaveTypeRowCount++;
    const rowHtml = `
        <div class="leave-type-row" data-row-index="${leaveTypeRowCount}">
            <div class="row align-items-end g-3">
                <div class="col-md-6">
                    <label class="form-label fw-bold small">Leave Type <span class="text-danger">*</span></label>
                    <select name="leave_types[${leaveTypeRowCount}][leave_type_id]" class="form-select leave-type-select" required>
                        <option value="">Select Leave Type...</option>
                        ${(() => {
                            const availableTypes = getAvailableLeaveTypes();
                            console.log('Available leave types for dropdown:', availableTypes);
                            if (!availableTypes || availableTypes.length === 0) {
                                console.error('No leave types available! leaveTypes:', leaveTypes, 'parentLeaveTypes:', parentLeaveTypes);
                                return '<option value="" disabled>No leave types available</option>';
                            }
                            const leaveCategory = document.querySelector('input[name="leave_category"]:checked');
                            const categoryValue = leaveCategory ? leaveCategory.value : 'regular';
                            
                            return availableTypes.map(type => {
                                let available = 0;
                                let maxDays = 365;
                                let displayText = '';
                                
                                if (categoryValue === 'early_return' && parentLeaveRemainingDays && parentLeaveRemainingDays[type.id] !== undefined) {
                                    // For early return, use parent leave's original days
                                    maxDays = type.pivot ? type.pivot.days : parentLeaveRemainingDays[type.id];
                                    available = maxDays;
                                    displayText = `[Max: ${maxDays} days from original leave]`;
                                } else {
                                    // For regular/extension, use actual balance
                                    const balance = leaveBalances[type.id] || null;
                                    available = balance ? balance.available : 0;
                                    maxDays = type.pivot ? type.pivot.days : 365;
                                    displayText = balance ? `(${available} available)` : '(Not Assigned)';
                                }
                                
                                return `<option value="${type.id}" data-available="${available}" data-max-days="${maxDays}">
                                    ${type.short_name} - ${type.full_name} ${displayText}
                                </option>`;
                            }).join('');
                        })()}
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold small">Days <span class="text-danger">*</span></label>
                    <input type="number" 
                           name="leave_types[${leaveTypeRowCount}][days]" 
                           class="form-control leave-days-input" 
                           min="0" 
                           max="365" 
                           placeholder="Enter days"
                           data-row-index="${leaveTypeRowCount}"
                           required>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger w-100 remove-leave-type-row" title="Remove this leave type">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
            <div class="mt-2">
                <small class="leave-balance-info"></small>
            </div>
        </div>
    `;
    const container = document.getElementById('leaveTypesContainer');
    const tempDiv = document.createElement('div');
    tempDiv.innerHTML = rowHtml;
    const newRow = tempDiv.firstElementChild;
    container.appendChild(newRow);
    
    // Don't use Select2 for leave type selects to avoid aria-hidden conflicts
    // Regular select is sufficient and works better with form validation
    
    // Add event listeners
    attachLeaveTypeListeners();
    updateTotalDistributedDays();
}

// Remove leave type row
function removeLeaveTypeRow(button) {
    if (confirm('Are you sure you want to remove this leave type?')) {
        const row = button.closest('.leave-type-row');
        // Destroy Select2 if it exists on the select element
        const select = row.querySelector('.leave-type-select');
        if (select && $(select).hasClass('select2-hidden-accessible')) {
            $(select).select2('destroy');
        }
        row.remove();
        updateTotalDistributedDays();
        checkAllLeaveBalances();
    }
}

// Attach event listeners to leave type rows
function attachLeaveTypeListeners() {
    // Remove button
    document.querySelectorAll('.remove-leave-type-row').forEach(btn => {
        if (!btn.hasAttribute('data-listener-attached')) {
            btn.setAttribute('data-listener-attached', 'true');
            btn.addEventListener('click', function() {
                removeLeaveTypeRow(this);
            });
        }
    });
    
    // Leave type change
    document.querySelectorAll('.leave-type-select').forEach(select => {
        if (!select.hasAttribute('data-listener-attached')) {
            select.setAttribute('data-listener-attached', 'true');
            select.addEventListener('change', function() {
                handleLeaveTypeChange(this);
            });
        }
    });
    
    // Days input change
    document.querySelectorAll('.leave-days-input').forEach(input => {
        if (!input.hasAttribute('data-listener-attached')) {
            input.setAttribute('data-listener-attached', 'true');
            input.addEventListener('input', function() {
                handleDaysChange();
            });
        }
    });
}

function handleLeaveTypeChange(select) {
    const row = select.closest('.leave-type-row');
    const leaveTypeId = select.value;
    const balanceInfo = row.querySelector('.leave-balance-info');
    const daysInput = row.querySelector('.leave-days-input');
    const selectedOption = select.options[select.selectedIndex];
    
    // Get max days from data attribute
    const maxDays = selectedOption ? parseInt(selectedOption.getAttribute('data-max-days')) || 365 : 365;
    
    // Update max attribute on days input
    if (daysInput) {
        daysInput.setAttribute('max', maxDays);
    }
    
    if (leaveTypeId) {
        const leaveCategory = document.querySelector('input[name="leave_category"]:checked');
        const categoryValue = leaveCategory ? leaveCategory.value : 'regular';
        
        if (categoryValue === 'early_return' && parentLeaveRemainingDays && parentLeaveRemainingDays[leaveTypeId] !== undefined) {
            // For early return, calculate and show updated balance
            const balance = leaveBalances[leaveTypeId];
            const enteredDays = parseInt(daysInput ? daysInput.value : 0) || 0;
            const maxDaysFromParent = parentLeaveRemainingDays[leaveTypeId];
            
            if (balance && enteredDays > 0) {
                // Calculate new balance: original used - early return days = new used
                const originalUsed = balance.used || 0;
                const newUsed = Math.max(0, originalUsed - enteredDays);
                const newAvailable = balance.assigned - newUsed;
                
                balanceInfo.innerHTML = `<i class="fas fa-info-circle text-info me-1"></i>After early return: Used <strong>${newUsed}</strong> days, Available <strong>${newAvailable}</strong> days (reducing by ${enteredDays} days)`;
                balanceInfo.className = 'text-info small';
            } else {
                // Show max days if no days entered yet
                balanceInfo.innerHTML = `<i class="fas fa-info-circle text-info me-1"></i>Max: <strong>${maxDaysFromParent}</strong> days (from original leave)`;
                balanceInfo.className = 'text-info small';
            }
        } else {
            // For regular/extension, show actual balance
            const balance = leaveBalances[leaveTypeId];
            if (balance) {
                balanceInfo.innerHTML = `<i class="fas fa-check-circle text-success me-1"></i>Available: <strong>${balance.available}</strong> days`;
                balanceInfo.className = 'text-success small';
            } else {
                balanceInfo.innerHTML = `<i class="fas fa-exclamation-triangle text-danger me-1"></i>This leave type is not assigned to the employee`;
                balanceInfo.className = 'text-danger small';
            }
        }
    } else {
        balanceInfo.textContent = '';
    }
    updateTotalDistributedDays();
    checkAllLeaveBalances();
}

function handleDaysChange() {
    updateTotalDistributedDays();
    
    // Update balance display for early return when days change
    const leaveCategory = document.querySelector('input[name="leave_category"]:checked');
    const categoryValue = leaveCategory ? leaveCategory.value : 'regular';
    
    if (categoryValue === 'early_return') {
        const leaveTypeRows = document.querySelectorAll('.leave-type-row');
        leaveTypeRows.forEach(row => {
            const select = row.querySelector('.leave-type-select');
            const daysInput = row.querySelector('.leave-days-input');
            const balanceInfo = row.querySelector('.leave-balance-info');
            const leaveTypeId = select ? select.value : null;
            const enteredDays = parseInt(daysInput ? daysInput.value : 0) || 0;
            
            if (leaveTypeId && balanceInfo && parentLeaveRemainingDays && parentLeaveRemainingDays[leaveTypeId] !== undefined) {
                const balance = leaveBalances[leaveTypeId];
                if (balance && enteredDays > 0) {
                    // Calculate new balance: original used - early return days = new used
                    const originalUsed = balance.used || 0;
                    const newUsed = Math.max(0, originalUsed - enteredDays);
                    const newAvailable = balance.assigned - newUsed;
                    
                    balanceInfo.innerHTML = `<i class="fas fa-info-circle text-info me-1"></i>After early return: Used <strong>${newUsed}</strong> days, Available <strong>${newAvailable}</strong> days (reducing by ${enteredDays} days)`;
                    balanceInfo.className = 'text-info small';
                } else if (balance) {
                    // Show original balance if no days entered
                    const maxDaysFromParent = parentLeaveRemainingDays[leaveTypeId];
                    balanceInfo.innerHTML = `<i class="fas fa-info-circle text-info me-1"></i>Max: <strong>${maxDaysFromParent}</strong> days (from original leave)`;
                    balanceInfo.className = 'text-info small';
                }
            }
        });
    }
    
    checkAllLeaveBalances();
    // Recalculate end date when days change (especially important for early return)
    calculateEndDate();
}

// Update total distributed days
function updateTotalDistributedDays() {
    const total = getTotalDistributedDays();
    
    const totalDaysElement = document.getElementById('totalDistributedDays');
    if (totalDaysElement) {
        totalDaysElement.textContent = total;
    }
    
    // Show/hide start date field based on whether days match
    updateDaysMatchStatus();
    
    // Recalculate end date if start date is already selected
    calculateEndDate();
}

// Update days match status
function updateDaysMatchStatus() {
    const total = getTotalDistributedDays();
    const startDateSection = document.getElementById('startDateSection');
    const endDateDisplaySection = document.getElementById('endDateDisplaySection');
    const daysMatchStatus = document.getElementById('daysMatchStatus');
    
    // Check if early return is selected
    const leaveCategory = document.querySelector('input[name="leave_category"]:checked');
    const categoryValue = leaveCategory ? leaveCategory.value : 'regular';
    const isEarlyReturn = categoryValue === 'early_return';
    
    if (requiredTotalDays > 0) {
        if (total === requiredTotalDays) {
            // Days match - show start date section only for regular/extension, not for early return
            if (startDateSection) {
                if (isEarlyReturn) {
                    // Hide start date section for early return
                    startDateSection.style.display = 'none';
                    const startDateInput = document.getElementById('start_date');
                    if (startDateInput) {
                        startDateInput.removeAttribute('required');
                    }
                } else {
                    // Show start date section for regular/extension
                    startDateSection.style.display = 'block';
                    const startDateInput = document.getElementById('start_date');
                    if (startDateInput) {
                        startDateInput.setAttribute('required', 'required');
                    }
                }
            }
            
            // Always show end date display section when days match
            if (endDateDisplaySection) {
                endDateDisplaySection.style.display = 'block';
            }
            
            if (daysMatchStatus) {
                daysMatchStatus.innerHTML = '<span class="badge bg-success"><i class="fas fa-check me-1"></i>Matched</span>';
            }
        } else if (total > requiredTotalDays) {
            // Exceeded
            if (startDateSection) {
                // Hide for early return, but show for regular/extension
                if (isEarlyReturn) {
                    startDateSection.style.display = 'none';
                } else {
                    startDateSection.style.display = 'block';
                }
            }
            // Hide end date display when days don't match
            if (endDateDisplaySection) {
                endDateDisplaySection.style.display = 'none';
            }
            if (daysMatchStatus) {
                daysMatchStatus.innerHTML = '<span class="badge bg-danger"><i class="fas fa-exclamation-triangle me-1"></i>Exceeded by ' + (total - requiredTotalDays) + '</span>';
            }
        } else {
            // Less than required
            if (startDateSection) {
                // Hide for early return, but show for regular/extension
                if (isEarlyReturn) {
                    startDateSection.style.display = 'none';
                } else {
                    startDateSection.style.display = 'block';
                }
            }
            // Hide end date display when days don't match
            if (endDateDisplaySection) {
                endDateDisplaySection.style.display = 'none';
            }
            if (daysMatchStatus) {
                daysMatchStatus.innerHTML = '<span class="badge bg-warning"><i class="fas fa-info-circle me-1"></i>Need ' + (requiredTotalDays - total) + ' more</span>';
            }
        }
    }
}


// Function to set extension start date
function setExtensionStartDate() {
    const parentLeaveId = document.querySelector('input[name="parent_leave_id"]');
    const startDateInput = document.getElementById('start_date');
    const extensionRadio = document.getElementById('extensionLeave');
    
    if (extensionRadio && extensionRadio.checked && parentLeaveId && parentLeaveId.value && startDateInput) {
        // Fetch parent leave details and set start date
        fetch(`/hr/leave/${parentLeaveId.value}/details`)
            .then(response => response.json())
            .then(data => {
                if (data.end_date && startDateInput) {
                    const parentEndDate = new Date(data.end_date);
                    parentEndDate.setDate(parentEndDate.getDate() + 1);
                    const nextDay = parentEndDate.toISOString().split('T')[0];
                    startDateInput.value = nextDay;
                    startDateInput.setAttribute('readonly', 'readonly');
                    startDateInput.setAttribute('required', 'required');
                }
            })
            .catch(err => console.error('Error fetching parent leave:', err));
    }
}

// Handle leave category toggle
document.querySelectorAll('input[name="leave_category"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const regularFields = document.getElementById('regularLeaveFields');
        const temporaryFields = document.getElementById('temporaryLeaveFields');
        const leaveTypeField = document.getElementById('leaveTypeField');
        const temporaryLeaveTypeField = document.getElementById('temporaryLeaveTypeField');
        const startDateInput = document.getElementById('start_date');
        const endDateInput = document.getElementById('end_date');
        const temporaryDateInput = document.getElementById('temporary_leave_date');
        const parentLeaveId = document.querySelector('input[name="parent_leave_id"]');
        
        if (this.value === 'temporary') {
            // Redirect to temporary leave page
            const employeeId = document.querySelector('input[name="employee_id"]')?.value || 
                              document.getElementById('employee_id')?.value || '';
            let url = '<?php echo e(route("hr.leave.temporary")); ?>';
            if (employeeId) {
                url += '?employee_id=' + employeeId;
            }
            window.location.href = url;
            return;
        } else if (this.value === 'extension') {
            // Extension: Auto-fill start date as parent end date + 1, show both start and end date
            if (regularFields) regularFields.style.display = 'block';
            if (temporaryFields) temporaryFields.style.display = 'none';
            if (leaveTypeField) leaveTypeField.style.display = 'block';
            if (temporaryLeaveTypeField) temporaryLeaveTypeField.style.display = 'none';
            
            // Show leave types section for extension (no need to wait for total days)
            const leaveTypesSection = document.getElementById('leaveTypesSection');
            if (leaveTypesSection) {
                leaveTypesSection.style.display = 'block';
            }
            
            // Initialize leave types if container is empty
            const container = document.getElementById('leaveTypesContainer');
            if (container && container.children.length === 0) {
                addLeaveTypeRow();
            }
            
            // Restore parent_leave_id for extension (required for extension)
            if (parentLeaveId) {
                // First try to get from data-original-value attribute
                let originalValue = parentLeaveId.getAttribute('data-original-value');
                
                // If not found, try to get from DOM value attribute
                if (!originalValue) {
                    originalValue = parentLeaveId.getAttribute('value');
                }
                
                // If still not found, try current value
                if (!originalValue) {
                    originalValue = parentLeaveId.value;
                }
                
                // Restore the value
                if (originalValue) {
                    parentLeaveId.value = originalValue;
                    // Also ensure it's stored in data-original-value for future use
                    if (!parentLeaveId.getAttribute('data-original-value')) {
                        parentLeaveId.setAttribute('data-original-value', originalValue);
                    }
                }
            }
            
            // Check if parent_leave_id is available
            if (!parentLeaveId || !parentLeaveId.value) {
                console.error('Parent leave ID is required for extension but not found');
                console.error('parentLeaveId element:', parentLeaveId);
                console.error('data-original-value:', parentLeaveId ? parentLeaveId.getAttribute('data-original-value') : 'N/A');
                console.error('value attribute:', parentLeaveId ? parentLeaveId.getAttribute('value') : 'N/A');
                alert('Error: Parent leave information is missing. Please refresh the page and try again.');
                return;
            }
            
            // Show start date section for extension
            const startDateSection = document.getElementById('startDateSection');
            if (startDateSection) {
                startDateSection.style.display = 'block';
            }
            
            // Show end date display section for extension
            const endDateDisplaySection = document.getElementById('endDateDisplaySection');
            if (endDateDisplaySection) {
                endDateDisplaySection.style.display = 'block';
            }
            
            // Reset info text for extension
            const dateCalculationText = document.getElementById('dateCalculationText');
            if (dateCalculationText) {
                dateCalculationText.textContent = 'End date and joining date will be calculated automatically based on start date and total days.';
            }
            
            // Fetch parent leave details and set start date
            fetch(`/hr/leave/${parentLeaveId.value}/details`)
                .then(response => response.json())
                .then(data => {
                    if (data.end_date && startDateInput) {
                        const parentEndDate = new Date(data.end_date);
                        parentEndDate.setDate(parentEndDate.getDate() + 1);
                        const nextDay = parentEndDate.toISOString().split('T')[0];
                        startDateInput.value = nextDay;
                        startDateInput.setAttribute('readonly', 'readonly');
                        startDateInput.setAttribute('required', 'required');
                    }
                    // Calculate end date after setting start date
                    calculateEndDate();
                })
                .catch(err => console.error('Error fetching parent leave:', err));
        } else if (this.value === 'early_return') {
            // Early Return: Hide start date field, auto-set start date as parent start date
            if (regularFields) regularFields.style.display = 'block';
            if (temporaryFields) temporaryFields.style.display = 'none';
            if (leaveTypeField) leaveTypeField.style.display = 'block';
            if (temporaryLeaveTypeField) temporaryLeaveTypeField.style.display = 'none';
            
            // Restore parent_leave_id for early return (required for early return)
            if (parentLeaveId) {
                // First try to get from data-original-value attribute
                let originalValue = parentLeaveId.getAttribute('data-original-value');
                
                // If not found, try to get from DOM value attribute
                if (!originalValue) {
                    originalValue = parentLeaveId.getAttribute('value');
                }
                
                // If still not found, try current value
                if (!originalValue) {
                    originalValue = parentLeaveId.value;
                }
                
                // Restore the value
                if (originalValue) {
                    parentLeaveId.value = originalValue;
                    // Also ensure it's stored in data-original-value for future use
                    if (!parentLeaveId.getAttribute('data-original-value')) {
                        parentLeaveId.setAttribute('data-original-value', originalValue);
                    }
                }
            }
            
            // Check if parent_leave_id is available
            if (!parentLeaveId || !parentLeaveId.value) {
                console.error('Early return: Parent leave ID is required but not found');
                console.error('parentLeaveId element:', parentLeaveId);
                console.error('data-original-value:', parentLeaveId ? parentLeaveId.getAttribute('data-original-value') : 'N/A');
                console.error('value attribute:', parentLeaveId ? parentLeaveId.getAttribute('value') : 'N/A');
                alert('Error: Parent leave information is missing. Please refresh the page and try again.');
                return;
            }
            
            // Show leave types section for early return (no need to wait for total days)
            const leaveTypesSection = document.getElementById('leaveTypesSection');
            if (leaveTypesSection) {
                leaveTypesSection.style.display = 'block';
                console.log('Early return selected: Showing leaveTypesSection');
            } else {
                console.error('Early return selected: leaveTypesSection not found!');
            }
            
            // Hide start date section for early return
            const startDateSection = document.getElementById('startDateSection');
            if (startDateSection) {
                startDateSection.style.display = 'none';
            }
            
            // Show end date display section for early return (even though start date is hidden)
            const endDateDisplaySection = document.getElementById('endDateDisplaySection');
            if (endDateDisplaySection) {
                endDateDisplaySection.style.display = 'block';
            }
            
            // Update info text for early return
            const dateCalculationText = document.getElementById('dateCalculationText');
            if (dateCalculationText) {
                dateCalculationText.textContent = 'New end date will be calculated automatically based on days entered (calculated from current leave end date backwards).';
            }
            
            // First, refresh leave types dropdown to show only parent leave types
            // This must happen before fetching parent leave details
            const container = document.getElementById('leaveTypesContainer');
            if (container) {
                container.innerHTML = '';
                leaveTypeRowCount = 0;
                // Add a new row with filtered leave types (only parent leave types)
                addLeaveTypeRow();
                console.log('Refreshed leave type dropdown for early return. Available parent leave types:', parentLeaveTypes);
            }
            
            // Fetch parent leave details and set start date (hidden, for form submission)
            if (parentLeaveId && parentLeaveId.value) {
                console.log('Early return: Fetching parent leave details for ID:', parentLeaveId.value);
                fetch(`/hr/leave/${parentLeaveId.value}/details`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.start_date && startDateInput) {
                            const parentStartDate = new Date(data.start_date);
                            const startDateStr = parentStartDate.toISOString().split('T')[0];
                            startDateInput.value = startDateStr;
                            // Remove required attribute since field is hidden (but value is set)
                            startDateInput.removeAttribute('required');
                            // Ensure the field is not disabled
                            startDateInput.removeAttribute('disabled');
                            console.log('Early return: Set start_date from parent leave:', startDateStr);
                            
                            // Set max end date as parent end date - 1
                            if (data.end_date && endDateInput) {
                                const parentEndDate = new Date(data.end_date);
                                parentEndDate.setDate(parentEndDate.getDate() - 1);
                                const maxEndDate = parentEndDate.toISOString().split('T')[0];
                                endDateInput.setAttribute('max', maxEndDate);
                            }
                        }
                        
                        // Update effective_end_date and effective_total_days from fetched data
                        const effectiveEndDateInput = document.getElementById('effective_end_date');
                        const effectiveTotalDaysInput = document.getElementById('effective_total_days');
                        
                        if (effectiveEndDateInput && data.end_date) {
                            effectiveEndDateInput.value = data.end_date;
                            console.log('Set effective_end_date to:', data.end_date);
                        }
                        
                        if (effectiveTotalDaysInput && data.start_date && data.end_date) {
                            // Calculate effective total days from start_date to end_date
                            const startDate = new Date(data.start_date);
                            const endDate = new Date(data.end_date);
                            const diffTime = Math.abs(endDate - startDate);
                            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
                            effectiveTotalDaysInput.value = diffDays;
                            console.log('Set effective_total_days to:', diffDays, '(from', data.start_date, 'to', data.end_date, ')');
                        } else if (effectiveTotalDaysInput && data.total_days) {
                            effectiveTotalDaysInput.value = data.total_days;
                            console.log('Set effective_total_days to:', data.total_days);
                        }
                        
                        // Ensure start date section stays hidden and update days match status
                        if (startDateSection) {
                            startDateSection.style.display = 'none';
                        }
                        updateDaysMatchStatus();
                        // Calculate and display end date immediately for early return (after values are set)
                        setTimeout(() => {
                            console.log('Calling calculateEndDate after setting values');
                            calculateEndDate();
                        }, 100);
                    })
                    .catch(err => {
                        console.error('Error fetching parent leave:', err);
                        console.error('Parent leave ID was:', parentLeaveId ? parentLeaveId.value : 'N/A');
                    });
            } else {
                console.error('Early return: Cannot fetch parent leave - parentLeaveId is missing or empty');
                console.error('parentLeaveId element:', parentLeaveId);
                console.error('parentLeaveId.value:', parentLeaveId ? parentLeaveId.value : 'N/A');
            }
        } else if (this.value === 'regular') {
            // Regular leave: Show regular fields, allow manual date entry
            if (regularFields) regularFields.style.display = 'block';
            if (temporaryFields) temporaryFields.style.display = 'none';
            if (leaveTypeField) leaveTypeField.style.display = 'block';
            if (temporaryLeaveTypeField) temporaryLeaveTypeField.style.display = 'none';
            
            // Show start date section for regular leave
            const startDateSection = document.getElementById('startDateSection');
            if (startDateSection) {
                startDateSection.style.display = 'block';
            }
            
            // Show end date display section for regular leave
            const endDateDisplaySection = document.getElementById('endDateDisplaySection');
            if (endDateDisplaySection) {
                endDateDisplaySection.style.display = 'block';
            }
            
            // Reset info text for regular leave
            const dateCalculationText = document.getElementById('dateCalculationText');
            if (dateCalculationText) {
                dateCalculationText.textContent = 'End date and joining date will be calculated automatically based on start date and total days.';
            }
            
            // Clear and make start date editable for regular leave (not readonly)
            if (startDateInput) {
                startDateInput.removeAttribute('readonly');
                startDateInput.setAttribute('required', 'required');
                // Clear the value if it was set for extension/early return
                if (parentLeaveId && parentLeaveId.value) {
                    startDateInput.value = '';
                }
            }
            
            // Clear parent_leave_id for regular leave (set to empty, only needed for extension/early return)
            if (parentLeaveId) {
                // Store original value but clear it for form submission
                parentLeaveId.setAttribute('data-original-value', parentLeaveId.value);
                parentLeaveId.value = '';
                parentLeaveId.removeAttribute('required');
            }
            
            // Remove max from end date if it was set for early return
            if (endDateInput) {
                endDateInput.removeAttribute('max');
            }
            
            // Refresh leave types dropdown to show all leave types (not just parent leave types)
            const container = document.getElementById('leaveTypesContainer');
            if (container) {
                container.innerHTML = '';
                leaveTypeRowCount = 0;
                // Add a new row with all leave types
                addLeaveTypeRow();
            }
            
            // Update days match status
            updateDaysMatchStatus();
        } else if (this.value === 'extension') {
            // Extension: Auto-fill start date as parent end date + 1, show both start and end date
            if (regularFields) regularFields.style.display = 'block';
            if (temporaryFields) temporaryFields.style.display = 'none';
            if (leaveTypeField) leaveTypeField.style.display = 'block';
            if (temporaryLeaveTypeField) temporaryLeaveTypeField.style.display = 'none';
            
            // Show leave types section for extension (no need to wait for total days)
            const leaveTypesSection = document.getElementById('leaveTypesSection');
            if (leaveTypesSection) {
                leaveTypesSection.style.display = 'block';
            }
            
            // Initialize leave types if container is empty
            const container = document.getElementById('leaveTypesContainer');
            if (container && container.children.length === 0) {
                addLeaveTypeRow();
            }
            
            // Restore parent_leave_id for extension (required for extension)
            if (parentLeaveId) {
                // First try to get from data-original-value attribute
                let originalValue = parentLeaveId.getAttribute('data-original-value');
                
                // If not found, try to get from DOM value attribute
                if (!originalValue) {
                    originalValue = parentLeaveId.getAttribute('value');
                }
                
                // If still not found, try current value
                if (!originalValue) {
                    originalValue = parentLeaveId.value;
                }
                
                // Restore the value
                if (originalValue) {
                    parentLeaveId.value = originalValue;
                    // Also ensure it's stored in data-original-value for future use
                    if (!parentLeaveId.getAttribute('data-original-value')) {
                        parentLeaveId.setAttribute('data-original-value', originalValue);
                    }
                }
            }
            
            // Check if parent_leave_id is available
            if (!parentLeaveId || !parentLeaveId.value) {
                console.error('Parent leave ID is required for extension but not found');
                console.error('parentLeaveId element:', parentLeaveId);
                console.error('data-original-value:', parentLeaveId ? parentLeaveId.getAttribute('data-original-value') : 'N/A');
                console.error('value attribute:', parentLeaveId ? parentLeaveId.getAttribute('value') : 'N/A');
                alert('Error: Parent leave information is missing. Please refresh the page and try again.');
                return;
            }
            
            // Show start date section for extension
            const startDateSection = document.getElementById('startDateSection');
            if (startDateSection) {
                startDateSection.style.display = 'block';
            }
            
            // Show end date display section for extension
            const endDateDisplaySection = document.getElementById('endDateDisplaySection');
            if (endDateDisplaySection) {
                endDateDisplaySection.style.display = 'block';
            }
            
            // Reset info text for extension
            const dateCalculationText = document.getElementById('dateCalculationText');
            if (dateCalculationText) {
                dateCalculationText.textContent = 'End date and joining date will be calculated automatically based on start date and total days.';
            }
            
            // Fetch parent leave details and set start date
            fetch(`/hr/leave/${parentLeaveId.value}/details`)
                .then(response => response.json())
                .then(data => {
                    if (data.end_date && startDateInput) {
                        const parentEndDate = new Date(data.end_date);
                        parentEndDate.setDate(parentEndDate.getDate() + 1);
                        const nextDay = parentEndDate.toISOString().split('T')[0];
                        startDateInput.value = nextDay;
                        startDateInput.setAttribute('readonly', 'readonly');
                        startDateInput.setAttribute('required', 'required');
                    }
                    // Calculate end date after setting start date
                    calculateEndDate();
                })
                .catch(err => console.error('Error fetching parent leave:', err));
        } else {
            // Handle any other category (shouldn't happen, but just in case)
            if (regularFields) regularFields.style.display = 'block';
            if (temporaryFields) temporaryFields.style.display = 'none';
            if (leaveTypeField) leaveTypeField.style.display = 'block';
            if (temporaryLeaveTypeField) temporaryLeaveTypeField.style.display = 'none';
        }
    });
});

// Add Leave Type button click handler
if (document.getElementById('addLeaveTypeRow')) {
    document.getElementById('addLeaveTypeRow').addEventListener('click', function() {
        addLeaveTypeRow();
    });
}

// Show leave type field for regular leave on page load
// This will be handled in DOMContentLoaded to ensure proper timing

// Set extension start date on page load if extension is selected
setExtensionStartDate();

// Initialize page on load based on selected leave category
document.addEventListener('DOMContentLoaded', function() {
    // First, ensure leaveTypeField is visible
    const leaveTypeFieldEl = document.getElementById('leaveTypeField');
    if (leaveTypeFieldEl) {
        leaveTypeFieldEl.style.display = 'block';
        console.log('DOMContentLoaded: Showing leaveTypeField');
    }
    
    const leaveCategory = document.querySelector('input[name="leave_category"]:checked');
    const startDateInput = document.getElementById('start_date');
    const parentLeaveId = document.querySelector('input[name="parent_leave_id"]');
    
    // Ensure leave types are available before initializing
    if (leaveTypes && Array.isArray(leaveTypes) && leaveTypes.length > 0) {
        initializeLeaveTypes();
    } else {
        console.error('Cannot initialize leave types: leaveTypes is empty or not an array', leaveTypes);
    }
    
    // Show leave types section for extension/early return on page load
    if (leaveCategory && (leaveCategory.value === 'extension' || leaveCategory.value === 'early_return')) {
        const leaveTypesSection = document.getElementById('leaveTypesSection');
        if (leaveTypesSection) {
            leaveTypesSection.style.display = 'block';
            console.log('DOMContentLoaded: Showing leaveTypesSection for', leaveCategory.value);
        }
        const container = document.getElementById('leaveTypesContainer');
        if (container && container.children.length === 0) {
            addLeaveTypeRow();
            console.log('DOMContentLoaded: Added leave type row for', leaveCategory.value);
        }
    }
    
    if (leaveCategory) {
        if (leaveCategory.value === 'early_return') {
            // Early return: Hide start date section but ensure start_date is set from parent leave
            const startDateSection = document.getElementById('startDateSection');
            if (startDateSection) {
                startDateSection.style.display = 'none';
            }
            if (startDateInput) {
                startDateInput.removeAttribute('required');
            }
            
            // Show leave types section for early return
            const leaveTypesSection = document.getElementById('leaveTypesSection');
            if (leaveTypesSection) {
                leaveTypesSection.style.display = 'block';
                console.log('Page load: Showing leave types section for early return');
            }
            
            // Initialize leave types if container is empty
            const container = document.getElementById('leaveTypesContainer');
            if (container && container.children.length === 0) {
                addLeaveTypeRow();
                console.log('Page load: Added leave type row for early return');
            }
            
            // Ensure start_date is set from parent leave for form submission
            if (parentLeaveId && parentLeaveId.value && startDateInput) {
                fetch(`/hr/leave/${parentLeaveId.value}/details`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.start_date && startDateInput) {
                            const parentStartDate = new Date(data.start_date);
                            const startDateStr = parentStartDate.toISOString().split('T')[0];
                            startDateInput.value = startDateStr;
                            startDateInput.removeAttribute('required');
                            console.log('Page load: Set start_date for early return:', startDateStr);
                        }
                    })
                    .catch(err => console.error('Error fetching parent leave on page load:', err));
            }
        } else if (leaveCategory.value === 'regular') {
            // Regular leave: Clear start date, make it editable, and clear parent_leave_id
            if (startDateInput) {
                startDateInput.removeAttribute('readonly');
                startDateInput.setAttribute('required', 'required');
                // Always clear the value for regular leave on page load
                startDateInput.value = '';
            }
            
            // Clear parent_leave_id for regular leave (but keep original value stored)
            if (parentLeaveId) {
                // Store original value from DOM attribute if not already stored
                if (!parentLeaveId.getAttribute('data-original-value')) {
                    const originalValue = parentLeaveId.value || parentLeaveId.getAttribute('value');
                    if (originalValue) {
                        parentLeaveId.setAttribute('data-original-value', originalValue);
                    }
                }
                // Clear the value for regular leave submission
                parentLeaveId.value = '';
                parentLeaveId.removeAttribute('required');
            }
            
            // Show start date section if days are already matched
            const startDateSection = document.getElementById('startDateSection');
            if (startDateSection && requiredTotalDays > 0) {
                // Only show if total days are entered
                const total = getTotalDistributedDays();
                if (total === requiredTotalDays) {
                    startDateSection.style.display = 'block';
                }
            }
        } else if (leaveCategory.value === 'extension') {
            // Extension: Restore parent_leave_id and set readonly with auto-fill date
            if (parentLeaveId) {
                const originalValue = parentLeaveId.getAttribute('data-original-value');
                if (originalValue) {
                    parentLeaveId.value = originalValue;
                }
                // If no original value stored but parent_leave_id exists in DOM, use it
                if (!parentLeaveId.value && parentLeaveId.getAttribute('value')) {
                    parentLeaveId.value = parentLeaveId.getAttribute('value');
                }
            }
            
            // Show leave types section for extension
            const leaveTypesSection = document.getElementById('leaveTypesSection');
            if (leaveTypesSection) {
                leaveTypesSection.style.display = 'block';
                console.log('Page load: Showing leave types section for extension');
            }
            
            // Initialize leave types if container is empty
            const container = document.getElementById('leaveTypesContainer');
            if (container && container.children.length === 0) {
                addLeaveTypeRow();
                console.log('Page load: Added leave type row for extension');
            }
            
            if (startDateInput && parentLeaveId && parentLeaveId.value) {
                startDateInput.setAttribute('readonly', 'readonly');
                startDateInput.setAttribute('required', 'required');
                // Auto-fill extension start date (parent end date + 1)
                fetch(`/hr/leave/${parentLeaveId.value}/details`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.end_date && startDateInput) {
                            const parentEndDate = new Date(data.end_date);
                            parentEndDate.setDate(parentEndDate.getDate() + 1);
                            const nextDay = parentEndDate.toISOString().split('T')[0];
                            startDateInput.value = nextDay;
                        }
                    })
                    .catch(err => console.error('Error fetching parent leave:', err));
            }
        }
    }
});

// Helper function to format date as YYYY-MM-DD in local timezone
function formatDateForInput(date) {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
}

// Calculate end date and joining date based on start date and total days
function calculateEndDate() {
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    const calculatedEndDateElement = document.getElementById('calculatedEndDate');
    const calculatedJoiningDateElement = document.getElementById('calculatedJoiningDate');
    
    if (!endDateInput) return;
    
    const totalDays = getTotalDistributedDays();
    const leaveCategory = document.querySelector('input[name="leave_category"]:checked');
    const categoryValue = leaveCategory ? leaveCategory.value : 'regular';
    
    console.log('calculateEndDate called:', {
        totalDays: totalDays,
        categoryValue: categoryValue,
        leaveCategory: leaveCategory ? leaveCategory.value : 'null'
    });
    
    if (totalDays > 0) {
        let end;
        
        if (categoryValue === 'early_return') {
            // For early return: calculate from effective end date backwards (no start date needed)
            const effectiveEndDateInput = document.getElementById('effective_end_date');
            const effectiveTotalDaysInput = document.getElementById('effective_total_days');
            
            console.log('Early return calculation:', {
                effectiveEndDateInput: effectiveEndDateInput ? effectiveEndDateInput.value : 'null',
                effectiveTotalDaysInput: effectiveTotalDaysInput ? effectiveTotalDaysInput.value : 'null',
                totalDays: totalDays
            });
            
            if (effectiveEndDateInput && effectiveEndDateInput.value && effectiveTotalDaysInput && effectiveTotalDaysInput.value) {
                const effectiveEndDateStr = effectiveEndDateInput.value;
                const effectiveTotalDays = parseInt(effectiveTotalDaysInput.value) || 0;
                
                // Parse effective end date properly (YYYY-MM-DD format)
                const effectiveEndDateParts = effectiveEndDateStr.split('-');
                if (effectiveEndDateParts.length !== 3) {
                    console.error('Invalid effective end date format:', effectiveEndDateStr);
                    return;
                }
                
                // Parse date in local timezone (not UTC) to avoid timezone issues
                const effectiveEndDate = new Date(
                    parseInt(effectiveEndDateParts[0]), 
                    parseInt(effectiveEndDateParts[1]) - 1, 
                    parseInt(effectiveEndDateParts[2])
                );
                // Set to start of day in local timezone
                effectiveEndDate.setHours(0, 0, 0, 0);
                
                // Ensure effective end date is valid
                if (isNaN(effectiveEndDate.getTime())) {
                    console.error('Invalid effective end date:', effectiveEndDateStr);
                    return;
                }
                
                // For early return: user enters days to REDUCE from the end date
                // The entered days represent how many days EARLY they want to return
                // Example: If end date is Feb 8 and user enters 3 days, new end date = Feb 8 - 3 = Feb 5
                const daysToReduce = totalDays; // Entered days = reduction amount
                
                console.log('Early return calculation details:', {
                    effectiveEndDateStr: effectiveEndDateStr,
                    effectiveEndDate: formatDateForInput(effectiveEndDate),
                    effectiveTotalDays: effectiveTotalDays,
                    totalDays: totalDays,
                    daysToReduce: daysToReduce
                });
                
                if (daysToReduce <= 0) {
                    console.error('Days to reduce must be positive. Effective total days:', effectiveTotalDays, 'Entered days:', totalDays);
                    return;
                }
                
                // New end date = effective end date - days to reduce
                end = new Date(effectiveEndDate);
                end.setDate(end.getDate() - daysToReduce);
                // Ensure end date is at start of day
                end.setHours(0, 0, 0, 0);
                
                console.log('Calculated end date:', formatDateForInput(end));
                
                // Ensure we're working with a valid date
                if (isNaN(end.getTime())) {
                    console.error('Invalid end date calculated');
                    return;
                }
            } else {
                // Fallback: shouldn't happen, but return early
                console.error('Missing effective_end_date or effective_total_days for early return');
                console.log('Available elements:', {
                    effectiveEndDateInput: effectiveEndDateInput,
                    effectiveTotalDaysInput: effectiveTotalDaysInput,
                    effectiveEndDateValue: effectiveEndDateInput ? effectiveEndDateInput.value : 'null',
                    effectiveTotalDaysValue: effectiveTotalDaysInput ? effectiveTotalDaysInput.value : 'null'
                });
                return; // Don't calculate if values are missing
            }
        } else {
            // For regular/extension: need start date
            if (!startDateInput) return;
            const startDate = startDateInput.value;
            if (!startDate) return;
            
        const start = new Date(startDate);
            // For regular/extension: start date + (total days - 1) because start date is day 1
            end = new Date(start);
            end.setDate(end.getDate() + (totalDays - 1));
        }
        
        // Calculate joining date: end date + 1 day
        const joining = new Date(end);
        joining.setDate(joining.getDate() + 1);
        
        // Format end date as YYYY-MM-DD (use local timezone, not UTC)
        const endDateStr = formatDateForInput(end);
        endDateInput.value = endDateStr;
        
        // Display formatted end date
        if (calculatedEndDateElement) {
            const formattedEndDate = end.toLocaleDateString('en-IN', { 
                weekday: 'short', 
                year: 'numeric', 
                month: 'short', 
                day: 'numeric' 
            });
            calculatedEndDateElement.textContent = formattedEndDate;
        }
        
        // Display formatted joining date
        if (calculatedJoiningDateElement) {
            const formattedJoiningDate = joining.toLocaleDateString('en-IN', { 
                weekday: 'short', 
                year: 'numeric', 
                month: 'short', 
                day: 'numeric' 
            });
            calculatedJoiningDateElement.textContent = formattedJoiningDate;
        }
    } else {
        if (calculatedEndDateElement) {
            calculatedEndDateElement.textContent = '-';
        }
        if (calculatedJoiningDateElement) {
            calculatedJoiningDateElement.textContent = '-';
        }
        endDateInput.value = '';
    }
}

// Get total distributed days
function getTotalDistributedDays() {
    const daysInputs = document.querySelectorAll('.leave-days-input');
    let total = 0;
    daysInputs.forEach(input => {
        const days = parseInt(input.value) || 0;
        total += days;
    });
    return total;
}

// Start date change handler
if (document.getElementById('start_date')) {
    document.getElementById('start_date').addEventListener('change', function() {
        calculateEndDate();
    });
}

// Check leave balance for all selected leave types
function checkAllLeaveBalances() {
    const leaveCategory = document.querySelector('input[name="leave_category"]:checked');
    const categoryValue = leaveCategory ? leaveCategory.value : 'regular';
    
    // Skip balance check for early return (it's reducing days from already approved leave)
    if (categoryValue === 'early_return') {
        const balanceWarning = document.getElementById('balanceWarning');
        if (balanceWarning) {
            balanceWarning.style.display = 'none';
        }
        return;
    }
    
    const leaveTypeRows = document.querySelectorAll('.leave-type-row');
    let hasError = false;
    let errorMessages = [];
    let successMessages = [];
    
    leaveTypeRows.forEach(row => {
        const select = row.querySelector('.leave-type-select');
        const daysInput = row.querySelector('.leave-days-input');
        const leaveTypeId = select.value;
        const days = parseInt(daysInput.value) || 0;
        
        if (leaveTypeId && days > 0) {
            const balance = leaveBalances[leaveTypeId];
            if (balance) {
                if (days > balance.available) {
                    hasError = true;
                    const leaveTypeName = select.options[select.selectedIndex].text.split(' - ')[0] || select.options[select.selectedIndex].text;
                    errorMessages.push(`${leaveTypeName}: Requested ${days} days, but only ${balance.available} days available.`);
    } else {
                    const leaveTypeName = select.options[select.selectedIndex].text.split(' - ')[0] || select.options[select.selectedIndex].text;
                    successMessages.push(`${leaveTypeName}: ${days} days (${balance.available} available)`);
                }
            } else {
                hasError = true;
                const leaveTypeName = select.options[select.selectedIndex].text.split(' - ')[0] || select.options[select.selectedIndex].text;
                errorMessages.push(`${leaveTypeName}: This leave type is not assigned to the employee.`);
            }
        }
    });
    
    const balanceWarning = document.getElementById('balanceWarning');
    const balanceWarningText = document.getElementById('balanceWarningText');
    
    if (balanceWarning && balanceWarningText) {
        if (hasError && errorMessages.length > 0) {
            balanceWarning.className = 'alert alert-danger mt-2';
            balanceWarning.style.display = 'block';
            balanceWarningText.innerHTML = '<strong>Balance Issues:</strong><br>' + errorMessages.join('<br>');
        } else if (successMessages.length > 0 && !hasError) {
            balanceWarning.className = 'alert alert-success mt-2';
            balanceWarning.style.display = 'block';
            balanceWarningText.innerHTML = '<strong>Balance Check:</strong><br>' + successMessages.join('<br>');
        } else if (leaveTypeRows.length === 0) {
            balanceWarning.style.display = 'none';
        }
    }
}

// Temporary leave date restrictions
function updateTemporaryLeaveRestrictions() {
    const temporaryDateInput = document.getElementById('temporary_leave_date');
    const restrictionDiv = document.getElementById('temporaryLeaveTimeRestriction');
    const messageSpan = document.getElementById('temporaryLeaveTimeMessage');
    
    if (!temporaryDateInput) return;
    
    temporaryDateInput.addEventListener('change', function() {
        const selectedDate = new Date(this.value);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        selectedDate.setHours(0, 0, 0, 0);
        
        const now = new Date();
        const currentHour = now.getHours();
        const currentMinute = now.getMinutes();
        const currentTime = currentHour * 60 + currentMinute;
        const sevenAM = 7 * 60;
        
        const daysDiff = Math.floor((selectedDate - today) / (1000 * 60 * 60 * 24));
        
        if (daysDiff === 0) {
            if (currentTime >= sevenAM) {
                restrictionDiv.style.display = 'block';
                messageSpan.textContent = 'Leave for today can only be added before 7:00 AM. The deadline has passed.';
                this.setCustomValidity('Leave for today can only be added before 7:00 AM');
            } else {
                restrictionDiv.style.display = 'none';
                this.setCustomValidity('');
            }
        } else if (daysDiff === 1) {
            if (currentTime < sevenAM) {
                restrictionDiv.style.display = 'block';
                messageSpan.textContent = 'You can apply for tomorrow\'s leave only after 7:00 AM today.';
                this.setCustomValidity('You can apply for tomorrow\'s leave only after 7:00 AM today');
            } else {
                restrictionDiv.style.display = 'none';
                this.setCustomValidity('');
            }
        } else if (daysDiff > 1) {
            const targetDate = new Date(selectedDate);
            targetDate.setHours(7, 0, 0, 0);
            const deadline = new Date(targetDate.getTime() - 24 * 60 * 60 * 1000);
            
            if (now > deadline) {
                restrictionDiv.style.display = 'block';
                messageSpan.textContent = `Leave for this date can only be added before ${deadline.toLocaleString('en-IN', { timeZone: 'Asia/Kolkata' })}.`;
                this.setCustomValidity('Leave deadline has passed');
            } else {
                restrictionDiv.style.display = 'none';
                this.setCustomValidity('');
            }
        } else {
            restrictionDiv.style.display = 'block';
            messageSpan.textContent = 'Cannot apply leave for past dates.';
            this.setCustomValidity('Cannot apply leave for past dates');
        }
    });
}

// Handle leave filter toggle
document.querySelectorAll('input[name="leaveFilter"]').forEach(radio => {
    radio.addEventListener('change', function() {
        filterLeaveTable(this.value);
    });
});

function filterLeaveTable(filterType) {
    const allRows = document.querySelectorAll('.leave-row');
    const noLeavesMessage = document.getElementById('noLeavesMessage');
    let visibleCount = 0;
    
    allRows.forEach(row => {
        const leaveType = row.getAttribute('data-leave-type');
        
        if (filterType === 'all') {
            row.style.display = '';
            visibleCount++;
        } else if (filterType === 'regular' && leaveType === 'regular') {
            row.style.display = '';
            visibleCount++;
        } else if (filterType === 'temporary' && leaveType === 'temporary') {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });
    
    if (visibleCount === 0 && allRows.length > 0) {
        if (noLeavesMessage) {
            noLeavesMessage.style.display = 'block';
        }
    } else {
        if (noLeavesMessage) {
            noLeavesMessage.style.display = 'none';
        }
    }
}

// Form submission handler
if (document.getElementById('leaveApplicationForm')) {
    document.getElementById('leaveApplicationForm').addEventListener('submit', function(e) {
        // For early return, ensure start_date is set from parent leave before submission
        const leaveCategory = document.querySelector('input[name="leave_category"]:checked');
        const startDateInput = document.getElementById('start_date');
        const parentLeaveId = document.querySelector('input[name="parent_leave_id"]');
        
        if (leaveCategory && leaveCategory.value === 'early_return') {
            // If start_date is not set, fetch it from parent leave synchronously
            if (!startDateInput.value && parentLeaveId && parentLeaveId.value) {
                e.preventDefault(); // Prevent form submission
                
                fetch(`/hr/leave/${parentLeaveId.value}/details`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.start_date && startDateInput) {
                            const parentStartDate = new Date(data.start_date);
                            const startDateStr = parentStartDate.toISOString().split('T')[0];
                            startDateInput.value = startDateStr;
                            startDateInput.removeAttribute('required');
                            console.log('Form submit: Set start_date for early return:', startDateStr);
                            
                            // Now submit the form
                            document.getElementById('leaveApplicationForm').submit();
                        } else {
                            alert('Error: Could not retrieve parent leave start date. Please refresh and try again.');
                        }
                    })
                    .catch(err => {
                        console.error('Error fetching parent leave on form submit:', err);
                        alert('Error: Could not retrieve parent leave information. Please refresh and try again.');
                    });
                
                return false;
            } else if (startDateInput.value) {
                // Start date is already set, just ensure required is removed
                startDateInput.removeAttribute('required');
            }
        }
        
        // Remove aria-hidden from all select2 elements before submission
        document.querySelectorAll('.select2-hidden-accessible').forEach(select => {
            if (select.hasAttribute('aria-hidden')) {
                select.removeAttribute('aria-hidden');
            }
            // Also remove tabindex="-1" to allow proper focus
            if (select.getAttribute('tabindex') === '-1') {
                select.removeAttribute('tabindex');
            }
        });
        
        // CRITICAL: Remove required attribute from hidden fields BEFORE browser validation
        const leaveCategoryValue = leaveCategory ? leaveCategory.value : 'regular';
        
        // Get all form fields (startDateInput already declared above, so don't redeclare)
        const temporaryDateInput = document.getElementById('temporary_leave_date');
        const temporaryLeaveTypeSelect = document.getElementById('temporary_leave_type_select');
        const totalLeaveDaysInput = document.getElementById('total_leave_days');
        const leaveTypeSelects = document.querySelectorAll('.leave-type-select');
        const leaveDaysInputs = document.querySelectorAll('.leave-days-input');
        const temporaryFields = document.getElementById('temporaryLeaveFields');
        const regularFields = document.getElementById('regularLeaveFields');
        const leaveTypeField = document.getElementById('leaveTypeField');
        
        if (leaveCategoryValue === 'temporary') {
            // Remove required from ALL regular leave fields and ensure they're hidden
            if (startDateInput) {
                startDateInput.removeAttribute('required');
                startDateInput.value = '';
            }
            if (totalLeaveDaysInput) {
                totalLeaveDaysInput.removeAttribute('required');
                totalLeaveDaysInput.value = '';
            }
            leaveTypeSelects.forEach(select => {
                select.removeAttribute('required');
            });
            leaveDaysInputs.forEach(input => {
                input.removeAttribute('required');
                input.value = '';
            });
            if (regularFields) {
                regularFields.style.display = 'none';
            }
            if (leaveTypeField) {
                leaveTypeField.style.display = 'none';
            }
        } else {
            // For regular/extension/early_return, remove required from temporary leave fields
            if (temporaryDateInput) {
                temporaryDateInput.removeAttribute('required');
                temporaryDateInput.value = ''; // Clear value
            }
            if (temporaryLeaveTypeSelect) {
                temporaryLeaveTypeSelect.removeAttribute('required');
            }
            if (temporaryFields) {
                temporaryFields.style.display = 'none';
            }
        }
        
    const submitBtn = document.getElementById('submitLeaveBtn');
    const originalBtnText = submitBtn.innerHTML;
    
    if (leaveCategory === 'temporary') {
        const temporaryDate = document.getElementById('temporary_leave_date').value;
            const temporaryLeaveType = document.getElementById('temporary_leave_type_select').value;
            
            document.getElementById('temporary_leave_type_hidden').value = temporaryLeaveType;
        if (!temporaryDate) {
            e.preventDefault();
            alert('Please select a leave date for temporary leave.');
            return;
        }
            if (!temporaryLeaveType) {
                e.preventDefault();
                alert('Please select a leave type for temporary leave.');
            return;
        }
        
        const hiddenInput = document.createElement('input');
        hiddenInput.type = 'hidden';
        hiddenInput.name = 'is_temporary_leave';
        hiddenInput.value = '1';
        this.appendChild(hiddenInput);
    } else {
            const totalLeaveDaysInput = document.getElementById('total_leave_days');
            const leaveTypeField = document.getElementById('leaveTypeField');
            
            // Only validate if leaveTypeField is visible (for regular/extension/early_return)
            if (leaveTypeField && leaveTypeField.style.display !== 'none') {
                const totalLeaveDays = parseInt(totalLeaveDaysInput && totalLeaveDaysInput.value ? totalLeaveDaysInput.value : 0);
                // startDateInput already declared in form submission handler scope above (line 2229)
                const endDateInput = document.getElementById('end_date');
                const startDate = startDateInput ? startDateInput.value : '';
                const endDate = endDateInput ? endDateInput.value : '';
                const leaveTypeRows = document.querySelectorAll('.leave-type-row');
                const totalDistributed = getTotalDistributedDays();
                
                if (!totalLeaveDays || totalLeaveDays <= 0) {
            e.preventDefault();
                    alert('Please enter total leave days required.');
                    if (totalLeaveDaysInput) {
                        totalLeaveDaysInput.focus();
                    }
            return;
                }
                
                if (leaveTypeRows.length === 0) {
                    e.preventDefault();
                    alert('Please add at least one leave type and enter days.');
                    return;
                }
                
                if (totalDistributed === 0) {
                    e.preventDefault();
                    alert('Please enter days for at least one leave type.');
                    return;
                }
                
                if (totalDistributed !== totalLeaveDays) {
                    e.preventDefault();
                    alert(`Total distributed days (${totalDistributed}) must match total leave days (${totalLeaveDays}).`);
                    return;
                }
                
                if (!startDate) {
                    e.preventDefault();
                    alert('Please select a start date.');
                    if (startDateInput) {
                        startDateInput.focus();
                    }
                    return;
                }
            }
            
            let hasError = false;
            let errorMessage = '';
            
            leaveTypeRows.forEach(row => {
                const select = row.querySelector('.leave-type-select');
                const daysInput = row.querySelector('.leave-days-input');
                const leaveTypeId = select.value;
                const days = parseInt(daysInput.value) || 0;
                
                if (!leaveTypeId || !days) {
                    hasError = true;
                    errorMessage = 'Please fill all leave type and days fields.';
                    return;
                }
                
                const balance = leaveBalances[leaveTypeId];
                if (!balance) {
                    hasError = true;
                    errorMessage = 'One or more leave types are not assigned to the employee.';
                    return;
                }
                
                if (days > balance.available) {
                    hasError = true;
                    const leaveTypeName = select.options[select.selectedIndex].text.split(' - ')[0];
                    errorMessage = `${leaveTypeName}: Insufficient balance. Available: ${balance.available} days, Requested: ${days} days.`;
                    return;
                }
            });
            
            if (hasError) {
                e.preventDefault();
                alert(errorMessage);
                return;
            }
            
            // Ensure end date is set
            if (!endDate) {
                calculateEndDate();
        }
    }
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Submitting...';
});
}
</script>
<?php $__env->stopPush(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/hr/leave/apply.blade.php ENDPATH**/ ?>