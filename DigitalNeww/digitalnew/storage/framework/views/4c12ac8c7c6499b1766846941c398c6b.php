

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Salary Runs</h1>
        <a href="<?php echo e(route('hr.salary-runs.create')); ?>" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> New Salary Run
        </a>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if(session('info')): ?>
        <div class="alert alert-info"><?php echo e(session('info')); ?></div>
    <?php endif; ?>

    <div class="card shadow">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Month</th>
                            <th>Status</th>
                            <th>Employees</th>
                            <th>Total Gross</th>
                            <th>Total Net</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $runs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $run): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($run->run_month->format('F Y')); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo e($run->status === 'locked' ? 'success' : ($run->status === 'approved' ? 'info' : 'secondary')); ?>">
                                        <?php echo e(ucfirst($run->status)); ?>

                                    </span>
                                </td>
                                <td><?php echo e($run->processed_employees); ?>/<?php echo e($run->total_employees); ?></td>
                                <td>₹ <?php echo e(number_format($run->total_gross, 2)); ?></td>
                                <td>₹ <?php echo e(number_format($run->total_net, 2)); ?></td>
                                <td><?php echo e($run->created_at->format('d M Y')); ?></td>
                                <td>
                                    <a href="<?php echo e(route('hr.salary-runs.show', $run)); ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">No salary runs yet. Create the first one!</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">
            <?php echo e($runs->links()); ?>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/hr/salary-runs/index.blade.php ENDPATH**/ ?>