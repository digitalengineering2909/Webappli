

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Employee Salary</h1>
        <a href="<?php echo e(route('hr.employees.create')); ?>" class="btn btn-primary">
            <i class="fas fa-user-plus me-1"></i> Add Employee
        </a>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-list me-2"></i>Employees
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Employee ID</th>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Location</th>
                            <th>Current Salary (₹)</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php $latest = $latestSalaries->get($employee->id); ?>
                            <tr>
                                <td><?php echo e($employee->employee_id); ?></td>
                                <td><?php echo e($employee->name); ?></td>
                                <td><?php echo e($employee->department->name ?? 'N/A'); ?></td>
                                <td><?php echo e($employee->location->name ?? 'N/A'); ?></td>
                                <td><?php echo e($latest ? number_format($latest->amount, 2) : '—'); ?></td>
                                <td class="text-end">
                                    <a href="<?php echo e(route('hr.employees.salary.edit', $employee)); ?>" class="btn btn-sm btn-warning text-white">
                                        <i class="fas fa-edit me-1"></i>Manage Salary
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted">No employees found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/hr/employees/salary-index.blade.php ENDPATH**/ ?>