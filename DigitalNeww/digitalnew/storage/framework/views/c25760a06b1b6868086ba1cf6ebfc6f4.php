

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Leave Assignments</h1>
        <a href="<?php echo e(route('hr.leave-assignments.create')); ?>" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Assign Leave
        </a>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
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

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-calendar-check me-2"></i>Leave Assignments Management
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('hr.leave-assignments.index')); ?>" class="mb-3">
                <div class="row">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Search by employee name, ID, or leave type..." 
                               value="<?php echo e($search); ?>">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-1"></i> Search
                        </button>
                    </div>
                    <?php if($search): ?>
                    <div class="col-md-2">
                        <a href="<?php echo e(route('hr.leave-assignments.index')); ?>" class="btn btn-secondary">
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
                            <th>Leave Type</th>
                            <th>Days</th>
                            <th>Created By</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $assignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td>
                                    <strong><?php echo e($assignment->employee->name); ?></strong><br>
                                    <small class="text-muted"><?php echo e($assignment->employee->employee_id); ?></small>
                                </td>
                                <td>
                                    <span class="badge bg-info"><?php echo e($assignment->leaveType->short_name); ?></span><br>
                                    <small class="text-muted"><?php echo e($assignment->leaveType->full_name); ?></small>
                                </td>
                                <td>
                                    <strong class="text-primary"><?php echo e($assignment->days); ?></strong> days
                                </td>
                                <td>
                                    <?php echo e($assignment->createdBy->name ?? 'System'); ?>

                                </td>
                                <td>
                                    <small><?php echo e($assignment->created_at->format('d M Y, h:i A')); ?></small>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="<?php echo e(route('hr.leave-assignments.edit', $assignment)); ?>" class="btn btn-sm btn-primary" title="Edit Assignment">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="<?php echo e(route('hr.leave-assignments.destroy', $assignment)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this leave assignment?');">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-sm btn-danger" title="Delete Assignment">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    <?php if($search): ?>
                                        No leave assignments found for "<?php echo e($search); ?>".
                                    <?php else: ?>
                                        No leave assignments found. <a href="<?php echo e(route('hr.leave-assignments.create')); ?>">Create one now</a>.
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if($assignments->hasPages()): ?>
                <div class="mt-3">
                    <?php echo e($assignments->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/hr/leave-assignments/index.blade.php ENDPATH**/ ?>