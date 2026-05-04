<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Monthly Attendance Report</h1>
            <p class="text-muted mb-0">View employee attendance for the entire month</p>
        </div>
        <a href="<?php echo e(route('hr.attendance.view')); ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Daily View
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

    <div class="card shadow mb-4">
        <div class="card-body">
            <form class="row g-3 mb-3" method="GET" action="<?php echo e(route('hr.attendance.monthly')); ?>">
                <div class="col-auto">
                    <label class="form-label mb-0 fw-semibold">Select Month</label>
                    <input type="month" name="month" class="form-control" value="<?php echo e($month->format('Y-m')); ?>">
                </div>
                <div class="col-auto d-flex align-items-end">
                    <button class="btn btn-primary"><i class="fas fa-filter me-1"></i> Filter</button>
                </div>
                <div class="col-auto d-flex align-items-end">
                    <a href="<?php echo e(route('hr.attendance.monthly', ['month' => \Carbon\Carbon::now('Asia/Kolkata')->format('Y-m')])); ?>" class="btn btn-outline-secondary">
                        <i class="fas fa-calendar-day me-1"></i> Current Month
                    </a>
                </div>
                <div class="col-auto d-flex align-items-end">
                    <a href="<?php echo e(route('hr.attendance.view')); ?>" class="btn btn-outline-primary">
                        <i class="fas fa-calendar-day me-1"></i> Daily View
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Attendance for <?php echo e($month->format('F Y')); ?></h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive" style="max-height: 80vh; overflow-x: auto;">
                <table class="table table-bordered table-striped align-middle mb-0" style="min-width: max-content;">
                    <thead class="table-light sticky-top">
                        <tr>
                            <th class="align-middle text-center" style="min-width: 80px; position: sticky; left: 0; background-color: #f8f9fa; z-index: 10;">Employee ID</th>
                            <th class="align-middle text-center" style="min-width: 150px; position: sticky; left: 80px; background-color: #f8f9fa; z-index: 10;">Employee Name</th>
                            <th class="align-middle text-center" style="min-width: 120px; position: sticky; left: 230px; background-color: #f8f9fa; z-index: 10;">Department</th>
                            <th class="align-middle text-center" style="min-width: 120px; position: sticky; left: 350px; background-color: #f8f9fa; z-index: 10;">Location</th>
                            <?php for($day = 1; $day <= $daysInMonth; $day++): ?>
                                <?php
                                    $currentDate = $month->copy()->day($day);
                                    $dayOfWeek = $currentDate->format('D');
                                ?>
                                <th class="text-center" style="min-width: 45px; font-size: 0.85rem; padding: 8px 4px;">
                                    <div><?php echo e($day); ?></div>
                                    <div style="font-size: 0.7rem; color: #6c757d;"><?php echo e(substr($dayOfWeek, 0, 1)); ?></div>
                                </th>
                            <?php endfor; ?>
                            <th class="text-center align-middle fw-bold" style="min-width: 100px; background-color: #e9ecef;">
                                Total Present
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $employeeTotalPresent = 0;
                            ?>
                            <tr>
                                <td class="text-center fw-bold" style="position: sticky; left: 0; background-color: white; z-index: 5;">
                                    <?php echo e($employee->employee_id); ?>

                                </td>
                                <td class="fw-semibold" style="position: sticky; left: 80px; background-color: white; z-index: 5;">
                                    <?php echo e($employee->name); ?>

                                </td>
                                <td style="position: sticky; left: 230px; background-color: white; z-index: 5;">
                                    <?php echo e($employee->department->name ?? '—'); ?>

                                </td>
                                <td style="position: sticky; left: 350px; background-color: white; z-index: 5;">
                                    <?php echo e($employee->location->name ?? '—'); ?>

                                </td>
                                <?php for($day = 1; $day <= $daysInMonth; $day++): ?>
                                    <?php
                                        $currentDate = $month->copy()->day($day);
                                        $isSunday = $currentDate->dayOfWeek === 0;
                                        $isHoliday = isset($holidaysMapping[$employee->id][$day]);
                                        $holidayName = $isHoliday ? $holidaysMapping[$employee->id][$day]->holiday->holiday_name : null;
                                        $dayData = $attendanceData[$employee->id][$day] ?? ['status' => 'absent'];
                                        $status = $dayData['status'];
                                        if($isSunday || $isHoliday || $status === 'present') {
                                            $employeeTotalPresent++;
                                        }
                                    ?>
                                    <td class="text-center align-middle" style="padding: 8px 4px;">
                                        <?php if($isHoliday): ?>
                                            <span class="badge bg-info" title="Holiday - <?php echo e($holidayName); ?> (Present)">
                                                <i class="fas fa-gift"></i>
                                            </span>
                                        <?php elseif($isSunday): ?>
                                            <span class="badge bg-primary" title="Sunday - Present">
                                                <i class="fas fa-check"></i>
                                            </span>
                                        <?php elseif($status === 'present'): ?>
                                            <span class="badge bg-success" title="Present">
                                                <i class="fas fa-check"></i>
                                            </span>
                                        <?php elseif($status === 'leave'): ?>
                                            <span class="badge bg-warning" title="On Leave - <?php echo e($dayData['leave_type'] ?? 'Leave'); ?>">
                                                <i class="fas fa-calendar-times"></i>
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-danger" title="Absent">
                                                <i class="fas fa-times"></i>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                <?php endfor; ?>
                                <td class="text-center align-middle fw-bold" style="background-color: #e9ecef; padding: 8px 4px;">
                                    <?php echo e($employeeTotalPresent); ?>

                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="<?php echo e(5 + $daysInMonth); ?>" class="text-center py-4">
                                    <p class="text-muted mb-0">No employees found.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                        
                        <?php if(count($employees) > 0): ?>
                            <tr style="background-color: #f8f9fa;">
                                <td class="text-center fw-bold" colspan="4" style="position: sticky; left: 0; background-color: #f8f9fa; z-index: 5;">
                                    <strong>Total Present</strong>
                                </td>
                                    <?php for($day = 1; $day <= $daysInMonth; $day++): ?>
                                    <?php
                                        $currentDate = $month->copy()->day($day);
                                        $isSunday = $currentDate->dayOfWeek === 0;
                                        $dayTotalPresent = 0;
                                        foreach($employees as $emp) {
                                            $empIsHoliday = isset($holidaysMapping[$emp->id][$day]);
                                            if($isSunday || $empIsHoliday) {
                                                $dayTotalPresent++;
                                            } else {
                                                $dayData = $attendanceData[$emp->id][$day] ?? ['status' => 'absent'];
                                                if($dayData['status'] === 'present') {
                                                    $dayTotalPresent++;
                                                }
                                            }
                                        }
                                    ?>
                                    <td class="text-center align-middle fw-bold" style="background-color: #f8f9fa; padding: 8px 4px;">
                                        <?php echo e($dayTotalPresent); ?>

                                    </td>
                                <?php endfor; ?>
                                <td class="text-center align-middle fw-bold" style="background-color: #e9ecef; padding: 8px 4px;">
                                    
                                    <?php
                                        $grandTotal = 0;
                                        foreach($employees as $emp) {
                                            $empTotal = 0;
                                            for($day = 1; $day <= $daysInMonth; $day++) {
                                                $currentDate = $month->copy()->day($day);
                                                $isSunday = $currentDate->dayOfWeek === 0;
                                                $empIsHoliday = isset($holidaysMapping[$emp->id][$day]);
                                                if($isSunday || $empIsHoliday) {
                                                    $empTotal++;
                                                } else {
                                                    $dayData = $attendanceData[$emp->id][$day] ?? ['status' => 'absent'];
                                                    if($dayData['status'] === 'present') {
                                                        $empTotal++;
                                                    }
                                                }
                                            }
                                            $grandTotal += $empTotal;
                                        }
                                    ?>
                                    <?php echo e($grandTotal); ?>

                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card shadow mt-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <h6 class="mb-3">Legend:</h6>
                    <div class="d-flex flex-wrap gap-3">
                        <span class="badge bg-info p-2">
                            <i class="fas fa-gift me-1"></i> Holiday (Present)
                        </span>
                        <span class="badge bg-primary p-2">
                            <i class="fas fa-check me-1"></i> Sunday (Present)
                        </span>
                        <span class="badge bg-success p-2">
                            <i class="fas fa-check me-1"></i> Present
                        </span>
                        <span class="badge bg-danger p-2">
                            <i class="fas fa-times me-1"></i> Absent
                        </span>
                        <span class="badge bg-warning p-2">
                            <i class="fas fa-calendar-times me-1"></i> On Leave
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .table-responsive {
        scrollbar-width: thin;
    }
    
    .table-responsive::-webkit-scrollbar {
        height: 8px;
        width: 8px;
    }
    
    .table-responsive::-webkit-scrollbar-track {
        background: #f1f1f1;
    }
    
    .table-responsive::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 4px;
    }
    
    .table-responsive::-webkit-scrollbar-thumb:hover {
        background: #555;
    }

    thead th {
        border-bottom: 2px solid #dee2e6;
    }

    tbody td {
        border: 1px solid #dee2e6;
    }

    .sticky-top {
        position: sticky;
        top: 0;
        z-index: 10;
    }
</style>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/hr/attendance/monthly.blade.php ENDPATH**/ ?>