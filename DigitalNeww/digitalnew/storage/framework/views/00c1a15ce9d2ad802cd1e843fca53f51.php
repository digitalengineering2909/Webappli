

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Assign Leave</h1>
        <a href="<?php echo e(route('hr.leave-assignments.index')); ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Leave Assignments
        </a>
    </div>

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
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-calendar-plus me-2"></i>Leave Assignment Details
                    </h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?php echo e(route('hr.leave-assignments.store')); ?>" id="leaveAssignmentForm">
                        <?php echo csrf_field(); ?>
                        
                        <div class="mb-4">
                            <label for="employee_id" class="form-label">Select Employee <span class="text-danger">*</span></label>
                            <select name="employee_id" id="employee_id" class="form-control" required style="width: 100%;">
                                <option value="">Select Employee</option>
                                <?php $__empty_1 = true; $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <option value="<?php echo e($employee->id); ?>" <?php echo e(old('employee_id') == $employee->id ? 'selected' : ''); ?>>
                                        <?php echo e($employee->employee_id); ?> - <?php echo e($employee->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <option value="">No employees found</option>
                                <?php endif; ?>
                            </select>
                            <?php $__errorArgs = ['employee_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="text-danger small"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label mb-0">Leave Types & Days <span class="text-danger">*</span></label>
                                <button type="button" class="btn btn-sm btn-success" id="addLeaveTypeRow">
                                    <i class="fas fa-plus me-1"></i> Add Leave Type
                                </button>
                            </div>
                            <div id="leaveTypesContainer">
                                <!-- Leave type rows will be added here -->
                            </div>
                            <?php $__errorArgs = ['leave_types'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="text-danger small"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Assign Leave
                        </button>
                        <a href="<?php echo e(route('hr.leave-assignments.index')); ?>" class="btn btn-secondary">
                            <i class="fas fa-times me-1"></i> Cancel
                        </a>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info">
                        <i class="fas fa-info-circle me-2"></i>Information
                    </h6>
                </div>
                <div class="card-body">
                    <h6>How to assign leave:</h6>
                    <ol>
                        <li>Select an employee from the dropdown</li>
                        <li>Click "Add Leave Type" to add leave types</li>
                        <li>Select a leave type and enter the number of days</li>
                        <li>You can add multiple leave types for the same employee</li>
                        <li>Click "Remove" to remove a leave type row</li>
                    </ol>
                    <div class="alert alert-warning mt-3">
                        <strong>Note:</strong> If an employee already has a leave type assigned, it will be updated with the new days value.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('styles'); ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container {
        width: 100% !important;
    }
    .leave-type-row {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 10px;
        border: 1px solid #dee2e6;
    }
    .leave-type-row:last-child {
        margin-bottom: 0;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    let rowCount = 0;
    const leaveTypes = <?php echo json_encode($leaveTypes, 15, 512) ?>;

    // Initialize Select2 for employee dropdown
    $('#employee_id').select2({
        placeholder: 'Select Employee',
        allowClear: true,
        width: '100%',
    });

    // Add first leave type row
    addLeaveTypeRow();

    // Add new leave type row
    $('#addLeaveTypeRow').on('click', function() {
        addLeaveTypeRow();
    });

    // Remove leave type row
    $(document).on('click', '.remove-leave-type-row', function() {
        $(this).closest('.leave-type-row').remove();
        updateRowIndices();
    });

    function addLeaveTypeRow() {
        rowCount++;
        const rowHtml = `
            <div class="leave-type-row" data-row-index="${rowCount}">
                <div class="row align-items-end">
                    <div class="col-md-5">
                        <label class="form-label small">Leave Type <span class="text-danger">*</span></label>
                        <select name="leave_types[${rowCount}][leave_type_id]" class="form-control leave-type-select" required>
                            <option value="">Select Leave Type</option>
                            ${leaveTypes.map(type => `
                                <option value="${type.id}">${type.short_name} - ${type.full_name}</option>
                            `).join('')}
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">Days <span class="text-danger">*</span></label>
                        <input type="number" 
                               name="leave_types[${rowCount}][days]" 
                               class="form-control" 
                               min="0" 
                               max="365" 
                               placeholder="Enter days"
                               required>
                    </div>
                    <div class="col-md-3">
                        <button type="button" class="btn btn-sm btn-danger remove-leave-type-row w-100">
                            <i class="fas fa-trash"></i> Remove
                        </button>
                    </div>
                </div>
            </div>
        `;
        $('#leaveTypesContainer').append(rowHtml);
        
        // Initialize Select2 for the new leave type select
        $('#leaveTypesContainer .leave-type-select').last().select2({
            placeholder: 'Select Leave Type',
            allowClear: true,
            width: '100%',
        });
    }

    function updateRowIndices() {
        $('#leaveTypesContainer .leave-type-row').each(function(index) {
            const newIndex = index + 1;
            $(this).attr('data-row-index', newIndex);
            $(this).find('select').attr('name', `leave_types[${newIndex}][leave_type_id]`);
            $(this).find('input[type="number"]').attr('name', `leave_types[${newIndex}][days]`);
        });
    }

    // Form validation
    $('#leaveAssignmentForm').on('submit', function(e) {
        const leaveTypeRows = $('#leaveTypesContainer .leave-type-row');
        if (leaveTypeRows.length === 0) {
            e.preventDefault();
            alert('Please add at least one leave type.');
            return false;
        }

        let hasError = false;
        leaveTypeRows.each(function() {
            const leaveTypeId = $(this).find('.leave-type-select').val();
            const days = $(this).find('input[type="number"]').val();
            
            if (!leaveTypeId || !days) {
                hasError = true;
            }
        });

        if (hasError) {
            e.preventDefault();
            alert('Please fill all leave type and days fields.');
            return false;
        }
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/hr/leave-assignments/create.blade.php ENDPATH**/ ?>