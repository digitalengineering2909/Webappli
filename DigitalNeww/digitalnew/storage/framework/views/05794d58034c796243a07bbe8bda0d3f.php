

<?php
use Carbon\Carbon;
?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Manage Shifts</h1>
        <a href="<?php echo e(route('hr.shifts.create')); ?>" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Assign Shift
        </a>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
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

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-clock me-2"></i>Shift Assignments
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('hr.shifts.index')); ?>" class="mb-3">
                <div class="row">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Search by employee name or ID..." 
                               value="<?php echo e($search); ?>">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-1"></i> Search
                        </button>
                    </div>
                    <?php if($search): ?>
                    <div class="col-md-2">
                        <a href="<?php echo e(route('hr.shifts.index')); ?>" class="btn btn-secondary">
                            <i class="fas fa-times me-1"></i> Clear
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Shift Name</th>
                            <th>Start Time</th>
                            <th>Working Hours</th>
                            <th>Effective From</th>
                            <th>Effective To</th>
                            <th>Created By</th>
                            <th>Updated At</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $shifts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $shift): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td>
                                    <strong><?php echo e($shift->employee->name); ?></strong><br>
                                    <small class="text-muted"><?php echo e($shift->employee->employee_id); ?></small>
                                </td>
                                <td><?php echo e($shift->shift_name); ?></td>
                                <td><?php echo e(Carbon::parse($shift->start_time)->format('h:i A')); ?></td>
                                <td><?php echo e(number_format($shift->total_working_hours, 2)); ?> hrs</td>
                                <td><?php echo e($shift->effective_from->format('d M Y')); ?></td>
                                <td><?php echo e($shift->effective_to ? $shift->effective_to->format('d M Y') : 'Active'); ?></td>
                                <td><?php echo e($shift->createdBy->name ?? 'System'); ?></td>
                                <td>
                                    <small><?php echo e($shift->updated_at->format('d M Y, h:i A')); ?></small>
                                </td>
                                <td>
                                    <?php if($shift->effective_to): ?>
                                        <span class="badge bg-secondary">Ended</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="<?php echo e(route('hr.shifts.edit', $shift)); ?>" class="btn btn-sm btn-primary" title="Edit Shift">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="10" class="text-center text-muted">
                                    <?php if($search): ?>
                                        No shifts found for "<?php echo e($search); ?>".
                                    <?php else: ?>
                                        No shift assignments found.
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if($shifts->hasPages()): ?>
                <div class="mt-3">
                    <?php echo e($shifts->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/hr/shifts/index.blade.php ENDPATH**/ ?>