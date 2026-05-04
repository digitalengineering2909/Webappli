

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-4">

    <!-- Financial Year Dropdown -->
    <div class="card mb-3">
        <div class="card-header bg-primary text-white">
            <form method="GET" action="<?php echo e(route('total.item.consumption')); ?>">
                <label for="financial_year" class="me-2">Financial Year</label>
                <select name="financial_year" id="financial_year" class="form-control d-inline w-auto"
                        onchange="this.form.submit()">
                    <option value="">Select Financial Year</option>
                    <?php $__currentLoopData = $financialYears; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($fy); ?>" <?php echo e($financialYear == $fy ? 'selected' : ''); ?>>
                            <?php echo e($fy); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </form>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="itemsTable" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Company Name</th>
                        <th>Project Name</th>
                        <th>Wing</th>
                        <th>Department</th>
                        <th>Post</th>
                        <th>Total Amount</th>
                        <th>View</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        // Get project data for this item
                        $project = \App\Models\AddProject::with(['assignedWing', 'assignedDepartment', 'post'])
                            ->where('project_no', $item->project_no)
                            ->first();
                    ?>
                    <tr>
                        <td><?php echo e($item->company_name); ?></td>
                        <td><?php echo e($item->project_name); ?></td>
                        <td>
                            <?php if($project && $project->assignedWing): ?>
                                <span class="badge bg-info"><?php echo e($project->assignedWing->name); ?></span>
                            <?php else: ?>
                                <span class="text-muted">N/A</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($project && $project->assignedDepartment): ?>
                                <span class="badge bg-secondary"><?php echo e($project->assignedDepartment->name); ?></span>
                            <?php else: ?>
                                <span class="text-muted">N/A</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($project && $project->post): ?>
                                <span class="badge bg-primary"><?php echo e($project->post->user); ?></span>
                            <?php else: ?>
                                <span class="text-muted">N/A</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo e(number_format($item->total_amount, 2)); ?></td>
                        <td>
                            <a href="<?php echo e(route('invoice.create', ['project_no' => $item->project_no])); ?>" class="btn btn-sm btn-primary">
                                View
                            </a>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#studentModal">Edit</button>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="8">No data found</td></tr>
                <?php endif; ?>
                </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<style>
/* Responsive table styles */
.table-responsive {
    overflow-x: auto;
}

/* Badge styles for new columns */
.badge {
    font-size: 0.75em;
}

/* Table cell padding adjustment */
.table td {
    padding: 0.5rem;
    vertical-align: middle;
}

/* Action buttons spacing */
.btn-group .btn {
    margin-right: 2px;
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<!-- jQuery and DataTables JS -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
$(document).ready(function() {
    $('#itemsTable').DataTable({
        "pageLength": 10,       // default rows per page
        "lengthMenu": [5, 10, 25, 50, 100],
        // Preserve server-side ordering (id desc). Disable client-side initial ordering.
        "order": [],
        "ordering": true,
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/invoice/total_item_consumption.blade.php ENDPATH**/ ?>