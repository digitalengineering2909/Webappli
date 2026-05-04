

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Salary Types</h1>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <strong>Fix the errors below.</strong>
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
                        <i class="fas fa-plus me-2"></i>Add Salary Type
                    </h6>
                </div>
                <div class="card-body">
                    <form action="<?php echo e(route('hr.salary-types.store')); ?>" method="POST" id="add-salary-type-form">
                        <?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label for="entry_type" class="form-label">Type <span class="text-danger">*</span></label>
                            <select name="entry_type" id="entry_type" class="form-control">
                                <option value="">Select</option>
                                <option value="debit" <?php echo e(old('entry_type') === 'debit' ? 'selected' : ''); ?>>Debit</option>
                                <option value="credit" <?php echo e(old('entry_type') === 'credit' ? 'selected' : ''); ?>>Credit</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="name" class="form-label">Type Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control" value="<?php echo e(old('name')); ?>" placeholder="e.g. Performance Bonus">
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea name="description" id="description" class="form-control" rows="3" placeholder="Optional notes"><?php echo e(old('description')); ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-save me-1"></i> Save Type
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-list me-2"></i>Existing Salary Types
                    </h6>
                    <small class="text-muted">Toggle ON to include in salary slips</small>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Select</th>
                                    <th>Type</th>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Overrides</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td>
                                            <form action="<?php echo e(route('hr.salary-types.toggle', $type)); ?>" method="POST">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('PATCH'); ?>
                                                <input type="hidden" name="is_selected" value="0">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" name="is_selected" value="1"
                                                        onchange="this.form.submit()" <?php echo e($type->is_selected ? 'checked' : ''); ?>>
                                                </div>
                                            </form>
                                        </td>
                                        <td class="text-capitalize"><?php echo e($type->entry_type); ?></td>
                                        <td><?php echo e($type->name); ?></td>
                                        <td><?php echo e($type->description ?? '—'); ?></td>
                                        <td>
                                            <a href="<?php echo e(route('hr.salary-types.employees.edit', ['salaryType' => $type->id])); ?>" class="btn btn-sm btn-outline-primary">
                                                Manage
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">
                                            No salary types created.
                                            <br><small>Create a new salary type using the form on the left.</small>
                                        </td>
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


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/hr/salary-types/index.blade.php ENDPATH**/ ?>