

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Manual Attendance & Leave Entry</h1>
            <p class="text-muted mb-0">Manually add attendance records or mark leave for employees</p>
        </div>
        <a href="<?php echo e(route('hr.attendance.view')); ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Attendance View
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

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Add Manual Entry</h6>
                    <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#monthlyAttendanceModal">
                        <i class="fas fa-calendar-alt me-1"></i> View Monthly Attendance
                    </button>
                </div>
                <div class="card-body">
                    <form action="<?php echo e(route('hr.attendance.manual.store')); ?>" method="POST" id="manualAttendanceForm">
                        <?php echo csrf_field(); ?>

                        <div class="row g-3">
                            <!-- Entry Type Selection -->
                            <div class="col-12">
                                <label class="form-label">
                                    Entry Type <span class="text-danger">*</span>
                                </label>
                                <div class="btn-group w-100" role="group">
                                    <input type="radio" class="btn-check" name="entry_type" id="entry_type_attendance" value="attendance" <?php echo e(old('entry_type', 'attendance') == 'attendance' ? 'checked' : ''); ?> required>
                                    <label class="btn btn-outline-primary" for="entry_type_attendance">
                                        <i class="fas fa-clock me-1"></i> Attendance
                                    </label>

                                    <input type="radio" class="btn-check" name="entry_type" id="entry_type_leave" value="leave" <?php echo e(old('entry_type') == 'leave' ? 'checked' : ''); ?> required>
                                    <label class="btn btn-outline-primary" for="entry_type_leave">
                                        <i class="fas fa-calendar-times me-1"></i> Leave
                                    </label>
                                </div>
                                <?php $__errorArgs = ['entry_type'];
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

                            <div class="col-md-6">
                                <label for="employee_id" class="form-label">
                                    Employee <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="employee_id" name="employee_id" required>
                                    <option value="">Select Employee</option>
                                    <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($employee->id); ?>"
                                                <?php echo e(old('employee_id') == $employee->id ? 'selected' : ''); ?>>
                                            <?php echo e($employee->name); ?> (<?php echo e($employee->employee_id); ?>)
                                            <?php if($employee->department): ?>
                                                - <?php echo e($employee->department->name); ?>

                                            <?php endif; ?>
                                            <?php if($employee->location): ?>
                                                | <?php echo e($employee->location->name); ?>

                                            <?php endif; ?>
                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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

                            <div class="col-md-6" id="date_field_container">
                                <label for="attendance_date" class="form-label" id="date_label">
                                    Date <span class="text-danger">*</span>
                                </label>
                                <input type="date"
                                       class="form-control"
                                       id="attendance_date"
                                       name="attendance_date"
                                       value="<?php echo e(old('attendance_date', date('Y-m-d'))); ?>"
                                       max="<?php echo e(date('Y-m-d')); ?>"
                                       required>
                                <?php $__errorArgs = ['attendance_date'];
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

                            <div class="col-md-6 attendance-fields" id="end_date_container">
                                <label for="end_date" class="form-label">
                                    End Date <span class="text-muted">(Optional for Range)</span>
                                </label>
                                <input type="date"
                                       class="form-control"
                                       id="end_date"
                                       name="end_date"
                                       value="<?php echo e(old('end_date')); ?>"
                                       max="<?php echo e(date('Y-m-d')); ?>">
                                <?php $__errorArgs = ['end_date'];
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

                            <!-- Attendance Fields -->
                            <div class="col-12 attendance-fields">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="start_time" class="form-label">
                                            Start Time <span class="text-danger">*</span>
                                        </label>
                                        <input type="time"
                                               class="form-control"
                                               id="start_time"
                                               name="start_time"
                                               value="<?php echo e(old('start_time')); ?>">
                                        <?php $__errorArgs = ['start_time'];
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

                                    <div class="col-md-6">
                                        <label for="end_time" class="form-label">
                                            End Time <span class="text-danger">*</span>
                                        </label>
                                        <input type="time"
                                               class="form-control"
                                               id="end_time"
                                               name="end_time"
                                               value="<?php echo e(old('end_time')); ?>">
                                        <?php $__errorArgs = ['end_time'];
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
                                </div>
                            </div>

                            <!-- Leave Fields -->
                            <div class="col-12 leave-fields" style="display: none;">
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <label for="leave_type_id" class="form-label">
                                            Leave Type <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-select" id="leave_type_id" name="leave_type_id">
                                            <option value="">Select Leave Type</option>
                                        </select>
                                        <div id="leave_balance_info" class="mt-2" style="display: none;">
                                            <div class="card bg-light">
                                                <div class="card-body p-2">
                                                    <small class="text-muted">
                                                        <strong>Balance:</strong>
                                                        <span id="balance_assigned">0</span> assigned,
                                                        <span id="balance_used">0</span> used,
                                                        <span id="balance_pending">0</span> pending,
                                                        <span id="balance_remaining" class="fw-bold">0</span> available
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                        <?php $__errorArgs = ['leave_type_id'];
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
                                </div>
                            </div>

                            <div class="col-12">
                                <label for="remarks" class="form-label">Remarks (Optional)</label>
                                <textarea class="form-control"
                                          id="remarks"
                                          name="remarks"
                                          rows="3"
                                          placeholder="Add any additional remarks..."><?php echo e(old('remarks')); ?></textarea>
                                <?php $__errorArgs = ['remarks'];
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
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="button" class="btn btn-secondary me-2" onclick="resetForm()">
                                <i class="fas fa-undo me-1"></i> Reset
                            </button>
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="fas fa-save me-1"></i> <span id="submitBtnText">Save Attendance</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info">How It Works</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6 class="text-primary"><i class="fas fa-user-check me-2"></i>Select Employee</h6>
                        <p class="small text-muted">Choose the employee for whom you want to add attendance.</p>
                    </div>

                    <div class="mb-3">
                        <h6 class="text-primary"><i class="fas fa-tasks me-2"></i>Choose Entry Type</h6>
                        <p class="small text-muted">Select either Attendance or Leave for the employee.</p>
                    </div>

                    <div class="mb-3">
                        <h6 class="text-primary"><i class="fas fa-calendar me-2"></i>Pick Date & Time</h6>
                        <p class="small text-muted">For attendance: Select date and enter start/end times. For leave: Select date and leave type.</p>
                    </div>

                    <div class="mb-3">
                        <h6 class="text-primary"><i class="fas fa-balance-scale me-2"></i>Leave Balance</h6>
                        <p class="small text-muted">When marking leave, the system shows assigned, used, and remaining balance for each leave type.</p>
                    </div>

                    <div class="mb-3">
                        <h6 class="text-primary"><i class="fas fa-clock me-2"></i>Auto OT Calculation</h6>
                        <p class="small text-muted">Overtime is automatically calculated for attendance entries if the end time exceeds working hours.</p>
                    </div>

                    <div class="mb-3">
                        <h6 class="text-primary"><i class="fas fa-check-circle me-2"></i>Auto Approval</h6>
                        <p class="small text-muted">Manual entries are automatically approved and appear in reports immediately.</p>
                    </div>

                    <hr>

                    <div class="alert alert-info">
                        <small>
                            <strong>Note:</strong> Make sure the employee has an active shift assigned for accurate OT calculation.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Entry type change handler
document.querySelectorAll('input[name="entry_type"]').forEach(radio => {
    radio.addEventListener('change', function() {
        toggleEntryFields();
        updateSubmitButton();
    });
});

// Employee change handler - load leave types
document.getElementById('employee_id').addEventListener('change', function() {
    const employeeId = this.value;
    const entryType = document.querySelector('input[name="entry_type"]:checked')?.value;
    
    if (employeeId && entryType === 'leave') {
        loadLeaveTypes(employeeId);
    } else {
        clearLeaveTypes();
    }
});

// Leave type change handler - show balance
document.getElementById('leave_type_id').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    if (selectedOption.value) {
        const balanceData = JSON.parse(selectedOption.dataset.balance || '{}');
        displayLeaveBalance(balanceData);
    } else {
        hideLeaveBalance();
    }
});

function toggleEntryFields() {
    const entryType = document.querySelector('input[name="entry_type"]:checked')?.value;
    const attendanceFields = document.querySelectorAll('.attendance-fields');
    const leaveFields = document.querySelector('.leave-fields');
    const startTime = document.getElementById('start_time');
    const endTime = document.getElementById('end_time');
    const leaveTypeId = document.getElementById('leave_type_id');
    const dateLabel = document.getElementById('date_label');
    const endDateContainer = document.getElementById('end_date_container');

    if (entryType === 'attendance') {
        attendanceFields.forEach(el => el.style.display = 'block');
        leaveFields.style.display = 'none';
        startTime.setAttribute('required', 'required');
        endTime.setAttribute('required', 'required');
        leaveTypeId.removeAttribute('required');
        dateLabel.innerHTML = 'Start Date <span class="text-danger">*</span>';
        endDateContainer.style.display = 'block';
        clearLeaveTypes();
    } else {
        attendanceFields.forEach(el => {
            if (el.id !== 'end_date_container') { // Keep general attendance fields hidden
                el.style.display = 'none';
            }
        });
        endDateContainer.style.display = 'none'; // Specifically hide end date for leave
        leaveFields.style.display = 'block';
        startTime.removeAttribute('required');
        endTime.removeAttribute('required');
        leaveTypeId.setAttribute('required', 'required');
        dateLabel.innerHTML = 'Date <span class="text-danger">*</span>';
        
        const employeeId = document.getElementById('employee_id').value;
        if (employeeId) {
            loadLeaveTypes(employeeId);
        }
    }
}

function updateSubmitButton() {
    const entryType = document.querySelector('input[name="entry_type"]:checked')?.value;
    const submitBtnText = document.getElementById('submitBtnText');
    const endDate = document.getElementById('end_date').value;
    
    if (entryType === 'leave') {
        submitBtnText.textContent = 'Mark Leave';
    } else {
        if (endDate) {
            submitBtnText.textContent = 'Save Attendance Range';
        } else {
            submitBtnText.textContent = 'Save Attendance';
        }
    }
}

function loadLeaveTypes(employeeId) {
    const leaveTypeSelect = document.getElementById('leave_type_id');
    const balanceInfo = document.getElementById('leave_balance_info');
    
    // Show loading state
    leaveTypeSelect.innerHTML = '<option value="">Loading...</option>';
    leaveTypeSelect.disabled = true;
    balanceInfo.style.display = 'none';

    fetch(`<?php echo e(route('hr.attendance.manual.leave-types')); ?>?employee_id=${employeeId}`, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        leaveTypeSelect.disabled = false;
        
        // Debug: Log the response
        console.log('Leave Types API Response:', data);
        console.log('Debug Info:', data.debug);
        
        if (!data.success) {
            console.error('API Error:', data.error || 'Unknown error');
            leaveTypeSelect.innerHTML = '<option value="">Error loading leave types</option>';
            return;
        }
        
        if (data.leave_types && data.leave_types.length > 0) {
            leaveTypeSelect.innerHTML = '<option value="">Select Leave Type</option>';
            
            data.leave_types.forEach(leaveType => {
                // Debug: Log each leave type
                console.log('Processing Leave Type:', {
                    id: leaveType.id,
                    name: leaveType.full_name,
                    assigned: leaveType.assigned,
                    used: leaveType.used,
                    pending: leaveType.pending,
                    remaining: leaveType.remaining,
                    available: leaveType.available
                });
                
                const option = document.createElement('option');
                option.value = leaveType.id;
                option.textContent = `${leaveType.full_name} (${leaveType.short_name})`;
                
                // Ensure all values are numbers
                const assigned = Number(leaveType.assigned) || 0;
                const used = Number(leaveType.used) || 0;
                const pending = Number(leaveType.pending) || 0;
                const remaining = Number(leaveType.remaining) || Number(leaveType.available) || 0;
                
                option.dataset.balance = JSON.stringify({
                    assigned: assigned,
                    used: used,
                    pending: pending,
                    remaining: remaining
                });
                
                // Disable if no balance (check both remaining and available)
                if (remaining <= 0) {
                    option.disabled = true;
                    option.textContent += ` - No Balance (Assigned: ${assigned}, Used: ${used}, Pending: ${pending})`;
                    console.warn('Leave type with no balance:', leaveType.full_name, {
                        assigned, used, pending, remaining
                    });
                } else {
                    // Show balance in option text for better visibility
                    option.textContent += ` (${remaining} available)`;
                }
                
                leaveTypeSelect.appendChild(option);
            });
        } else {
            console.warn('No leave types found', {
                success: data.success,
                leave_types: data.leave_types,
                debug: data.debug
            });
            leaveTypeSelect.innerHTML = '<option value="">No leave types assigned to this employee</option>';
        }
    })
    .catch(error => {
        console.error('Error loading leave types:', error);
        leaveTypeSelect.innerHTML = '<option value="">Error loading leave types</option>';
        leaveTypeSelect.disabled = false;
    });
}

function clearLeaveTypes() {
    const leaveTypeSelect = document.getElementById('leave_type_id');
    leaveTypeSelect.innerHTML = '<option value="">Select Leave Type</option>';
    hideLeaveBalance();
}

function displayLeaveBalance(balanceData) {
    document.getElementById('balance_assigned').textContent = balanceData.assigned || 0;
    document.getElementById('balance_used').textContent = balanceData.used || 0;
    document.getElementById('balance_pending').textContent = balanceData.pending || 0;
    const available = balanceData.remaining || balanceData.available || 0;
    document.getElementById('balance_remaining').textContent = available;
    
    // Color code remaining balance
    const remainingEl = document.getElementById('balance_remaining');
    if (available <= 0) {
        remainingEl.className = 'fw-bold text-danger';
    } else if (available <= 3) {
        remainingEl.className = 'fw-bold text-warning';
    } else {
        remainingEl.className = 'fw-bold text-success';
    }
    
    document.getElementById('leave_balance_info').style.display = 'block';
}

function hideLeaveBalance() {
    document.getElementById('leave_balance_info').style.display = 'none';
}

function resetForm() {
    document.getElementById('manualAttendanceForm').reset();
    // Reset to attendance by default
    document.getElementById('entry_type_attendance').checked = true;
    toggleEntryFields();
    updateSubmitButton();
    clearLeaveTypes();
    
    // Clear any validation errors
    const errorElements = document.querySelectorAll('.text-danger');
    errorElements.forEach(element => {
        if (element.textContent.includes('validation')) {
            element.remove();
        }
    });
}

// End date change handler
document.getElementById('end_date').addEventListener('change', updateSubmitButton);

// Validate form on submit
document.getElementById('manualAttendanceForm').addEventListener('submit', function(e) {
    const entryType = document.querySelector('input[name="entry_type"]:checked')?.value;
    const attendanceDate = document.getElementById('attendance_date').value;
    const endDate = document.getElementById('end_date').value;
    
    if (entryType === 'attendance') {
        // Validate date range
        if (endDate && endDate < attendanceDate) {
            e.preventDefault();
            alert('End date must be after start date.');
            document.getElementById('end_date').focus();
            return false;
        }

        // Validate attendance times
        const startTime = document.getElementById('start_time').value;
        const endTime = document.getElementById('end_time').value;

        if (startTime && endTime && endTime <= startTime) {
            e.preventDefault();
            alert('End time must be after start time.');
            document.getElementById('end_time').focus();
            return false;
        }
    } else if (entryType === 'leave') {
        // Validate leave type and balance
        const leaveTypeId = document.getElementById('leave_type_id').value;
        const selectedOption = document.getElementById('leave_type_id').options[document.getElementById('leave_type_id').selectedIndex];
        
        if (!leaveTypeId) {
            e.preventDefault();
            alert('Please select a leave type.');
            return false;
        }
        
        if (selectedOption.disabled) {
            e.preventDefault();
            alert('Cannot select a leave type with zero balance.');
            return false;
        }
        
        const balanceData = JSON.parse(selectedOption.dataset.balance || '{}');
        const available = balanceData.remaining || balanceData.available || 0;
        if (available <= 0) {
            e.preventDefault();
            alert('Insufficient leave balance. Please select a leave type with available balance.');
            return false;
        }
    }
});

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    toggleEntryFields();
    updateSubmitButton();
    
    // If employee is pre-selected and leave is selected, load leave types
    const employeeId = document.getElementById('employee_id').value;
    const entryType = document.querySelector('input[name="entry_type"]:checked')?.value;
    if (employeeId && entryType === 'leave') {
        loadLeaveTypes(employeeId);
    }
    
    // Monthly Attendance Modal - Load button
    document.getElementById('loadMonthlyAttendance').addEventListener('click', loadMonthlyAttendance);
    
    // Save attendance time button
    document.getElementById('saveAttendanceTime').addEventListener('click', saveAttendanceTime);
});

// Load monthly attendance
function loadMonthlyAttendance() {
    const employeeId = document.getElementById('modal_employee_id').value;
    const month = document.getElementById('modal_month').value;
    
    if (!employeeId) {
        alert('Please select an employee');
        return;
    }
    
    if (!month) {
        alert('Please select a month');
        return;
    }
    
    // Show loading
    document.getElementById('monthlyLoading').style.display = 'block';
    document.getElementById('monthlyAttendanceTable').style.display = 'none';
    document.getElementById('noRecordsMessage').style.display = 'none';
    
    fetch(`<?php echo e(route('hr.attendance.monthly-records')); ?>?employee_id=${employeeId}&month=${month}`, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        document.getElementById('monthlyLoading').style.display = 'none';
        
        console.log('Monthly Attendance Data:', data);
        
        if (!data.success) {
            alert('Error: ' + (data.error || 'Failed to load attendance'));
            return;
        }
        
        // Update employee and month info
        document.getElementById('selected_employee_name').textContent = data.employee.name + ' (' + data.employee.employee_id + ')';
        const monthDate = new Date(data.month + '-01');
        document.getElementById('selected_month').textContent = monthDate.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
        
        // Render attendance records
        renderMonthlyAttendance(data.attendances);
    })
    .catch(error => {
        console.error('Error loading monthly attendance:', error);
        document.getElementById('monthlyLoading').style.display = 'none';
        alert('Error loading attendance records');
    });
}

// Render monthly attendance table
function renderMonthlyAttendance(attendances) {
    const tbody = document.getElementById('monthlyAttendanceBody');
    tbody.innerHTML = '';
    
    console.log('Rendering attendances:', attendances);
    
    if (!attendances || attendances.length === 0) {
        document.getElementById('noRecordsMessage').style.display = 'block';
        document.getElementById('monthlyAttendanceTable').style.display = 'none';
        return;
    }
    
    document.getElementById('monthlyAttendanceTable').style.display = 'block';
    document.getElementById('noRecordsMessage').style.display = 'none';
    
    attendances.forEach(record => {
        const row = document.createElement('tr');
        
        console.log('Processing record:', record);
        
        // Format date
        const dateObj = new Date(record.date);
        const dateDisplay = dateObj.toLocaleDateString('en-GB', { day: '2-digit', month: 'short' });
        
        // Status badge - Debug the condition
        let statusBadge = '';
        console.log(`Date: ${record.date}, start_time: "${record.start_time}", end_time: "${record.end_time}", is_leave: ${record.is_leave}`);
        
        if (record.is_leave) {
            statusBadge = '<span class="badge bg-warning">Leave (' + record.leave_type + ')</span>';
        } else if (record.start_time && record.start_time !== '' && record.end_time && record.end_time !== '') {
            statusBadge = '<span class="badge bg-success">Present</span>';
        } else if (record.start_time && record.start_time !== '' && (!record.end_time || record.end_time === '')) {
            statusBadge = '<span class="badge bg-warning">Incomplete</span>';
        } else {
            statusBadge = '<span class="badge bg-secondary">No Record</span>';
        }
        
        // Remarks (truncate if too long)
        const remarks = record.remarks ? (record.remarks.length > 50 ? record.remarks.substring(0, 50) + '...' : record.remarks) : '-';
        
        // Action button
        let actionBtn = '';
        if (!record.is_leave && record.attendance_id) {
            actionBtn = `<button class="btn btn-sm btn-primary" onclick="openEditAttendance(${record.attendance_id}, '${record.date}', '${record.start_time}', '${record.end_time}')">
                            <i class="fas fa-edit"></i> Edit
                         </button>`;
        } else if (record.is_leave) {
            actionBtn = '<span class="text-muted small">Leave</span>';
        } else {
            actionBtn = '<span class="text-muted small">N/A</span>';
        }
        
        row.innerHTML = `
            <td><strong>${dateDisplay}</strong></td>
            <td>${record.day_name}</td>
            <td class="text-success">${record.start_time || '-'}</td>
            <td class="text-danger">${record.end_time || '-'}</td>
            <td>${statusBadge}</td>
            <td><small>${remarks}</small></td>
            <td>${actionBtn}</td>
        `;
        
        tbody.appendChild(row);
    });
}

// Open edit attendance modal
function openEditAttendance(attendanceId, date, startTime, endTime) {
    document.getElementById('edit_attendance_id').value = attendanceId;
    
    // Format date for display
    const dateObj = new Date(date);
    const dateDisplay = dateObj.toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
    document.getElementById('edit_date_display').textContent = dateDisplay;
    
    // Set current times
    document.getElementById('edit_start_time').value = startTime;
    document.getElementById('edit_end_time').value = endTime;
    
    // Hide message
    document.getElementById('editAttendanceMessage').style.display = 'none';
    
    // Show modal
    const editModal = new bootstrap.Modal(document.getElementById('editAttendanceModal'));
    editModal.show();
}

// Save attendance time
function saveAttendanceTime() {
    const attendanceId = document.getElementById('edit_attendance_id').value;
    const startTime = document.getElementById('edit_start_time').value;
    const endTime = document.getElementById('edit_end_time').value;
    const messageDiv = document.getElementById('editAttendanceMessage');
    
    if (!startTime || !endTime) {
        showMessage(messageDiv, 'Please fill in both start and end time', 'danger');
        return;
    }
    
    if (endTime <= startTime) {
        showMessage(messageDiv, 'End time must be after start time', 'danger');
        return;
    }
    
    // Disable button
    const saveBtn = document.getElementById('saveAttendanceTime');
    saveBtn.disabled = true;
    saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Saving...';
    
    // Prepare form data
    const formData = new FormData();
    formData.append('attendance_id', attendanceId);
    formData.append('start_time', startTime);
    formData.append('end_time', endTime);
    
    fetch('<?php echo e(route('hr.attendance.update-time')); ?>', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        saveBtn.disabled = false;
        saveBtn.innerHTML = '<i class="fas fa-save me-1"></i> Save Changes';
        
        if (data.success) {
            showMessage(messageDiv, data.message, 'success');
            
            // Reload monthly attendance after 1 second
            setTimeout(() => {
                const editModal = bootstrap.Modal.getInstance(document.getElementById('editAttendanceModal'));
                editModal.hide();
                loadMonthlyAttendance();
            }, 1000);
        } else {
            showMessage(messageDiv, data.error || 'Failed to update attendance', 'danger');
        }
    })
    .catch(error => {
        console.error('Error saving attendance:', error);
        saveBtn.disabled = false;
        saveBtn.innerHTML = '<i class="fas fa-save me-1"></i> Save Changes';
        showMessage(messageDiv, 'Error saving attendance. Please try again.', 'danger');
    });
}

// Show message helper
function showMessage(element, message, type) {
    element.textContent = message;
    element.className = 'alert alert-' + type;
    element.style.display = 'block';
}
</script>

<!-- Monthly Attendance Modal -->
<div class="modal fade" id="monthlyAttendanceModal" tabindex="-1" aria-labelledby="monthlyAttendanceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="monthlyAttendanceModalLabel">
                    <i class="fas fa-calendar-alt me-2"></i>Monthly Attendance - View & Update
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Selection Form -->
                <div class="row g-3 mb-4">
                    <div class="col-md-5">
                        <label for="modal_employee_id" class="form-label">
                            <strong>Employee</strong> <span class="text-danger">*</span>
                        </label>
                        <select class="form-select" id="modal_employee_id">
                            <option value="">Select Employee</option>
                            <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($employee->id); ?>">
                                    <?php echo e($employee->name); ?> (<?php echo e($employee->employee_id); ?>)
                                    <?php if($employee->department): ?>
                                        - <?php echo e($employee->department->name); ?>

                                    <?php endif; ?>
                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label for="modal_month" class="form-label">
                            <strong>Month</strong> <span class="text-danger">*</span>
                        </label>
                        <input type="month" class="form-control" id="modal_month" value="<?php echo e(date('Y-m')); ?>">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="button" class="btn btn-primary w-100" id="loadMonthlyAttendance">
                            <i class="fas fa-search me-1"></i> Load
                        </button>
                    </div>
                </div>

                <!-- Loading Indicator -->
                <div id="monthlyLoading" class="text-center py-5" style="display: none;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2 text-muted">Loading attendance records...</p>
                </div>

                <!-- Attendance Table -->
                <div id="monthlyAttendanceTable" style="display: none;">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Employee:</strong> <span id="selected_employee_name"></span> | 
                        <strong>Month:</strong> <span id="selected_month"></span>
                    </div>
                    
                    <div class="table-responsive" style="max-height: 500px; overflow-y: auto;">
                        <table class="table table-hover table-bordered table-sm">
                            <thead class="table-primary sticky-top">
                                <tr>
                                    <th width="80">Date</th>
                                    <th width="100">Day</th>
                                    <th width="130">Start Time</th>
                                    <th width="130">End Time</th>
                                    <th width="100">Status</th>
                                    <th>Remarks</th>
                                    <th width="100">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="monthlyAttendanceBody">
                                <!-- Records will be loaded here -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- No Records Message -->
                <div id="noRecordsMessage" class="text-center py-5" style="display: none;">
                    <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No attendance records found for the selected month.</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Attendance Modal -->
<div class="modal fade" id="editAttendanceModal" tabindex="-1" aria-labelledby="editAttendanceModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="editAttendanceModalLabel">
                    <i class="fas fa-edit me-2"></i>Update Attendance Time
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editAttendanceForm">
                    <input type="hidden" id="edit_attendance_id">
                    
                    <div class="mb-3">
                        <label class="form-label"><strong>Date:</strong></label>
                        <p id="edit_date_display" class="mb-0"></p>
                    </div>

                    <div class="mb-3">
                        <label for="edit_start_time" class="form-label">
                            <strong>Start Time</strong> <span class="text-danger">*</span>
                        </label>
                        <input type="time" class="form-control" id="edit_start_time" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_end_time" class="form-label">
                            <strong>End Time</strong> <span class="text-danger">*</span>
                        </label>
                        <input type="time" class="form-control" id="edit_end_time" required>
                    </div>

                    <div id="editAttendanceMessage" class="alert" style="display: none;"></div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Cancel
                </button>
                <button type="button" class="btn btn-success" id="saveAttendanceTime">
                    <i class="fas fa-save me-1"></i> Save Changes
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.form-select, .form-control {
    border-radius: 0.375rem;
}

.card {
    border: none;
    border-radius: 0.5rem;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
}

.btn {
    border-radius: 0.375rem;
}
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/hr/attendance/manual.blade.php ENDPATH**/ ?>