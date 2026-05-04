

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Manage Salary</h1>
        <div class="d-flex gap-2">
            <a href="<?php echo e(route('hr.employees.show', $employee)); ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Profile
            </a>
            <a href="<?php echo e(route('hr.employees.index')); ?>" class="btn btn-info">
                <i class="fas fa-users me-1"></i> All Employees
            </a>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <strong>There were some problems with your input.</strong>
            <ul class="mb-0 mt-2">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-rupee-sign me-2"></i>Update Basic Salary
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h5 class="mb-1"><?php echo e($employee->name); ?></h5>
                        <p class="text-muted mb-0">
                            <?php echo e($employee->employee_id); ?> • <?php echo e($employee->department->name ?? 'Department N/A'); ?>

                        </p>
                        <p class="text-muted">
                            <?php echo e($employee->location->name ?? 'Location N/A'); ?>

                        </p>
                        <div class="alert alert-info mb-0">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <div class="fw-semibold text-uppercase small text-muted">Basic Salary</div>
                                    <div class="h5 mb-0">₹ <?php echo e(number_format(optional($currentSalary)->amount ?? 0, 2)); ?></div>
                                </div>
                                <div class="text-end">
                                    <div class="fw-semibold text-uppercase small text-muted">Total Salary</div>
                                    <div class="h5 mb-0">₹ <?php echo e(number_format(optional($currentSalary)->total_amount ?? optional($currentSalary)->amount ?? 0, 2)); ?></div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between mt-2">
                                <div>
                                    <?php if($currentSalary?->ot_applicable ?? false): ?>
                                        <span class="badge bg-success">OT Applicable: Yes</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">OT Applicable: No</span>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <?php if($currentSalary?->effective_from): ?>
                                        <small class="text-muted">
                                            Effective since <?php echo e($currentSalary->effective_from->format('d M Y')); ?>

                                        </small>
                                    <?php else: ?>
                                        <small class="text-muted">No active salary set</small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <form method="POST" action="<?php echo e(route('hr.employees.salary.store', $employee)); ?>">
                        <?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label for="amount" class="form-label">Basic Salary Amount <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">₹</span>
                                <input type="number" step="0.01" class="form-control <?php $__errorArgs = ['amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       id="amount" name="amount" value="<?php echo e(old('amount', $currentSalary->amount ?? '')); ?>" required>
                                <?php $__errorArgs = ['amount'];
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
                        </div>
                        <div class="mb-3">
                            <label for="total_amount" class="form-label">Total Salary <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">₹</span>
                                <input type="number" step="0.01" class="form-control <?php $__errorArgs = ['total_amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       id="total_amount" name="total_amount" value="<?php echo e(old('total_amount', $currentSalary->total_amount ?? $currentSalary->amount ?? '')); ?>" required>
                                <?php $__errorArgs = ['total_amount'];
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
                            <small class="text-muted">Allowances, incentives, etc. use this total. PF stays on basic.</small>
                        </div>
                        <div class="mb-3">
                            <label for="ot_applicable" class="form-label">OT Applicable</label>
                            <select class="form-select <?php $__errorArgs = ['ot_applicable'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="ot_applicable" name="ot_applicable">
                                <option value="1" <?php echo e(old('ot_applicable', $currentSalary->ot_applicable ?? false) ? 'selected' : ''); ?>>Yes</option>
                                <option value="0" <?php echo e(old('ot_applicable', $currentSalary->ot_applicable ?? false) ? '' : 'selected'); ?>>No</option>
                            </select>
                            <?php $__errorArgs = ['ot_applicable'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <small class="text-muted">Select whether overtime is applicable for this employee.</small>
                        </div>
                        <div class="mb-3">
                            <label for="effective_from" class="form-label">Effective From <span class="text-danger">*</span></label>
                            <input type="date" class="form-control <?php $__errorArgs = ['effective_from'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                   id="effective_from" name="effective_from"
                                   value="<?php echo e(old('effective_from', now()->format('Y-m-d'))); ?>" required>
                            <?php $__errorArgs = ['effective_from'];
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
                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control <?php $__errorArgs = ['notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                      id="notes" name="notes" rows="3"
                                      placeholder="Add reason or remarks (optional)"><?php echo e(old('notes')); ?></textarea>
                            <?php $__errorArgs = ['notes'];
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
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-save me-1"></i> Save Salary
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-history me-2"></i>Salary History
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead>
                            <tr>
                                <th>Basic (₹)</th>
                                <th>Total (₹)</th>
                                <th>OT Applicable</th>
                                <th>Effective From</th>
                                <th>Effective To</th>
                                <th>Updated By</th>
                                <th>Notes</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $history; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $entry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td><?php echo e(number_format($entry->amount, 2)); ?></td>
                                    <td><?php echo e(number_format($entry->total_amount ?? $entry->amount, 2)); ?></td>
                                    <td>
                                        <?php if($entry->ot_applicable ?? false): ?>
                                            <span class="badge bg-success">Yes</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">No</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo e(optional($entry->effective_from)->format('d M Y') ?? '—'); ?></td>
                                    <td><?php echo e(optional($entry->effective_to)->format('d M Y') ?? 'Active'); ?></td>
                                    <td><?php echo e($entry->changedBy->name ?? 'System'); ?></td>
                                    <td><?php echo e($entry->notes ?? '—'); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted">No salary history found.</td>
                                </tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/hr/employees/salary.blade.php ENDPATH**/ ?>