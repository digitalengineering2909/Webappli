<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Salary Draft Preview – <?php echo e($runMonth->format('F Y')); ?></h1>
            <p class="text-muted mb-0">
                Review and edit salary calculations before generating the final run
                <?php if($runCount > 0): ?>
                    <span class="badge bg-info ms-2">Run Count: <?php echo e($runCount); ?> time<?php echo e($runCount > 1 ? 's' : ''); ?></span>
                <?php endif; ?>
                <?php if(!empty($runEmployeeIds)): ?>
                    <span class="badge bg-warning ms-2">Already Run Employees: <?php echo e(count($runEmployeeIds)); ?></span>
                <?php endif; ?>
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?php echo e(route('hr.salary-runs.create')); ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>
        </div>
    </div>

    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('hr.salary-runs.store')); ?>" id="salaryDraftForm">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="run_month" value="<?php echo e($runMonth->format('Y-m')); ?>">

        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0"><i class="fas fa-users me-2"></i>Employees (<?php echo e($draftData['total_employees']); ?>)</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover mb-0" id="salaryDraftTable">
                        <thead class="table-light">
                            <tr>
                                <th style="position: sticky; left: 0; background: white; z-index: 10; min-width: 200px;">Employee</th>
                                <th class="text-center">Present Days</th>
                                <th class="text-center" style="background-color: #e7f3ff;">Total Present Days</th>
                                <th class="text-center">Total Days</th>
                                <th class="text-center">Leave Days</th>
                                <th class="text-center">Leave Deduction</th>
                                <th class="text-center">Emergency Leave</th>
                                <th class="text-center">Holidays</th>
                                <th class="text-center">OT Hours</th>
                                <th class="text-center">OT Amount</th>
                                <th class="text-center" style="background-color: #fff3cd;">Expected Hours</th>
                                <th class="text-center" style="background-color: #fff3cd;">Actual Hours</th>
                                <th class="text-center" style="background-color: #fff3cd;">Shortfall Hours</th>
                                <th class="text-center" style="background-color: #f8d7da;">Attendance Deduction</th>
                                <th class="text-center">Basic</th>
                                <th class="text-center">Total</th>
                                
                                <?php
                                    $creditTypes = $enabledSalaryTypes->where('entry_type', 'credit');
                                    $debitTypes = $enabledSalaryTypes->where('entry_type', 'debit');
                                ?>
                                
                                <?php $__currentLoopData = $creditTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <th class="text-center" style="background-color: #d4edda;">
                                        <?php echo e($type->name); ?><br>
                                        <small class="text-success">(Credit)</small>
                                    </th>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                
                                <th class="text-center" style="background-color: #d4edda;">OTHER ALLOWANCE<br><small class="text-success">(Credit)</small></th>
                                <th class="text-center">Gross</th>
                                
                                <?php $__currentLoopData = $debitTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <th class="text-center" style="background-color: #f8d7da;">
                                        <?php echo e($type->name); ?><br>
                                        <small class="text-danger">(Debit)</small>
                                    </th>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                
                                <th class="text-center">Leave Deduction</th>
                                <th class="text-center">Net Salary</th>
                                <th class="text-center">Skip</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $draftData['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $totalLeaveDays = $item['leave_days'] + $item['emergency_leave_days'];
                                    // Check if employee has already been run for this month (excluding draft)
                                    // $runEmployeeIds is an array of employee IDs that have been processed
                                    $employeeId = $item['employee_id'];
                                    $isAlreadyRun = isset($runEmployeeIds) && is_array($runEmployeeIds) && !empty($runEmployeeIds) && in_array($employeeId, $runEmployeeIds, true);
                                ?>
                                <tr data-employee-id="<?php echo e($item['employee_id']); ?>"
                                    data-credits-total="<?php echo e($item['credits_total']); ?>"
                                    data-debits-total="<?php echo e($item['debits_total']); ?>"
                                    data-original-total="<?php echo e($item['original_total']); ?>"
                                    data-original-basic="<?php echo e($item['original_basic']); ?>"
                                    data-payable-leave-days="<?php echo e($item['payable_leave_days'] ?? 0); ?>"
                                    class="<?php if($isAlreadyRun): ?> table-warning already-run-row <?php endif; ?>"
                                    <?php if($isAlreadyRun): ?> style="background-color: #fff3cd !important;" <?php endif; ?>>
                                    <td style="position: sticky; left: 0; background: white; z-index: 9;">
                                        <strong><?php echo e($item['employee']->name); ?></strong>
                                        <?php if($isAlreadyRun): ?>
                                            <span class="badge bg-warning text-dark ms-2">Already Run</span>
                                        <?php elseif(!($item['is_complete'] ?? true)): ?>
                                            <span class="badge bg-danger ms-2">Incomplete</span>
                                        <?php else: ?>
                                            <span class="badge bg-success ms-2">Ready to Run</span>
                                        <?php endif; ?>
                                        <div class="text-muted small"><?php echo e($item['employee']->employee_id ?? ''); ?></div>
                                        <div class="text-muted small"><?php echo e($item['employee']->department->name ?? ''); ?></div>
                                    </td>
                                    <td>
                                        <input type="number" 
                                               step="0.5" 
                                               min="0" 
                                               max="<?php echo e($item['total_days']); ?>" 
                                               class="form-control form-control-sm present-days-input" 
                                               name="employees[<?php echo e($item['employee_id']); ?>][present_days]" 
                                               value="<?php echo e($item['present_days']); ?>"
                                               data-employee-id="<?php echo e($item['employee_id']); ?>"
                                               <?php if($isAlreadyRun): ?> disabled <?php endif; ?>
                                               style="width: 80px;">
                                    </td>
                                    <td class="text-center" style="background-color: #e7f3ff;">
                                        <?php
                                            // Calculate total present days = actual + sundays + holidays
                                            // Note: If a Sunday is also a holiday, it's counted ONLY in sundays_count (not in holidays_count)
                                            // This prevents double-counting - holidays_count only includes non-Sunday holidays
                                            $totalPresentDays = $item['total_present_days'] ?? ($item['present_days'] + ($item['sundays_count'] ?? 0) + ($item['holidays_count'] ?? 0));
                                            $sundaysCount = $item['sundays_count'] ?? 0;
                                            $holidaysCount = $item['holidays_count'] ?? 0;
                                        ?>
                                        <strong class="total-present-days-display" 
                                                data-employee-id="<?php echo e($item['employee_id']); ?>"
                                                data-present-days="<?php echo e($item['present_days']); ?>"
                                                data-sundays-count="<?php echo e($sundaysCount); ?>"
                                                data-holidays-count="<?php echo e($holidaysCount); ?>">
                                            <?php echo e(number_format($totalPresentDays, 1)); ?>

                                        </strong>
                                        <div class="text-muted small" style="font-size: 0.75rem;">
                                            (<?php echo e($item['present_days']); ?> + <?php echo e($sundaysCount); ?>S + <?php echo e($holidaysCount); ?>H)
                                            <?php if($sundaysCount > 0 && $holidaysCount > 0): ?>
                                                <br><small class="text-info" style="font-size: 0.7rem;">Note: Sunday holidays counted in S only</small>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <strong class="total-days-display" data-total-days="<?php echo e($runMonth->daysInMonth); ?>"><?php echo e($runMonth->daysInMonth); ?></strong>
                                    </td>
                                    <td class="text-center">
                                        <?php
                                            $payableDays = $item['payable_leave_days'] ?? 0;
                                            $nonPayableDays = $item['non_payable_leave_days'] ?? 0;
                                            $leaveDetails = $item['leave_details'] ?? [];
                                            
                                            // Build tooltip HTML
                                            $tooltipHtml = '';
                                            if ($payableDays > 0 || $nonPayableDays > 0 || count($leaveDetails) > 0) {
                                                $tooltipHtml = '<div style="text-align: left; min-width: 200px;">';
                                                $tooltipHtml .= '<div style="margin-bottom: 8px;"><strong>Leave Summary:</strong></div>';
                                                if ($payableDays > 0) {
                                                    $tooltipHtml .= '<div style="color: #28a745; margin-bottom: 4px;">✓ Payable: <strong>' . $payableDays . ' days</strong></div>';
                                                }
                                                if ($nonPayableDays > 0) {
                                                    $tooltipHtml .= '<div style="color: #dc3545; margin-bottom: 4px;">✗ Non-Payable: <strong>' . $nonPayableDays . ' days</strong></div>';
                                                }
                                                
                                                if (count($leaveDetails) > 0) {
                                                    $tooltipHtml .= '<hr style="margin: 8px 0; border-color: #ddd;">';
                                                    $tooltipHtml .= '<div style="margin-bottom: 4px;"><strong>Breakdown:</strong></div>';
                                                    foreach ($leaveDetails as $detail) {
                                                        $statusColor = $detail['is_payable'] ? '#28a745' : '#dc3545';
                                                        $statusIcon = $detail['is_payable'] ? '✓' : '✗';
                                                        $statusText = $detail['is_payable'] ? 'Payable' : 'Non-Payable';
                                                        $tooltipHtml .= '<div style="color: ' . $statusColor . '; margin-bottom: 2px; font-size: 12px;">' . $statusIcon . ' ' . htmlspecialchars($detail['type']) . ': ' . $detail['days'] . ' days <span style="color: #666;">(' . $statusText . ')</span></div>';
                                                    }
                                                }
                                                $tooltipHtml .= '</div>';
                                            } else {
                                                $tooltipHtml = '<div style="text-align: left;">No leave details available</div>';
                                            }
                                        ?>
                                        <span class="badge bg-info leave-days-badge" 
                                        data-bs-toggle="tooltip" 
                                        data-bs-placement="top"
                                        data-bs-html="true"
                                        data-bs-title="<?php echo e($tooltipHtml); ?>"
                                        style="cursor: help;">
                                        <?php echo e(number_format($item['leave_days'], 0)); ?>

                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-danger leave-deduction-display" 
                                              data-employee-id="<?php echo e($item['employee_id']); ?>"
                                              data-non-payable-days="<?php echo e($item['non_payable_leave_days'] ?? 0); ?>"
                                              data-total-days="<?php echo e($item['total_days']); ?>"
                                              data-original-total="<?php echo e($item['original_total']); ?>">
                                            ₹<?php echo e(number_format($item['leave_deduction_amount'] ?? 0, 2)); ?>

                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-warning"><?php echo e($item['emergency_leave_days']); ?></span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-success"><?php echo e($item['holiday_days']); ?></span>
                                    </td>
                                    <td>
                                        <input type="number" 
                                               step="0.01" 
                                               min="0" 
                                               class="form-control form-control-sm ot-hours-input" 
                                               name="employees[<?php echo e($item['employee_id']); ?>][ot_hours]" 
                                               value="<?php echo e($item['ot_hours']); ?>"
                                               data-employee-id="<?php echo e($item['employee_id']); ?>"
                                               <?php if($isAlreadyRun): ?> disabled <?php endif; ?>
                                               style="width: 100px;">
                                    </td>
                                    <td>
                                        <input type="number" 
                                               step="0.01" 
                                               min="0" 
                                               class="form-control form-control-sm ot-amount-input" 
                                               name="employees[<?php echo e($item['employee_id']); ?>][ot_amount]" 
                                               value="<?php echo e($item['ot_amount']); ?>"
                                               data-employee-id="<?php echo e($item['employee_id']); ?>"
                                               <?php if($isAlreadyRun): ?> disabled <?php endif; ?>
                                               style="width: 120px;">
                                    </td>
                                    
                                    <td class="text-center" style="background-color: #fff3cd;">
                                        <strong class="text-dark">
                                            <?php echo e(number_format($item['expected_hours'] ?? 0, 2)); ?> hrs
                                        </strong>
                                        <small class="d-block text-muted">
                                            (<?php echo e($item['expected_days'] ?? (($item['attendance_present_days'] ?? 0) + ($item['leave_days'] ?? $item['payable_leave_days'] ?? 0) + ($item['sundays_count'] ?? 0) + ($item['holidays_count'] ?? 0))); ?> days × <?php echo e($item['working_hours'] ?? 8); ?> hrs)
                                        </small>
                                    </td>
                                    <td class="text-center" style="background-color: #fff3cd;">
                                        <strong class="text-dark">
                                            <?php echo e(number_format($item['actual_hours'] ?? 0, 2)); ?> hrs
                                        </strong>
                                        <small class="d-block text-muted">
                                            Net: <?php echo e(number_format($item['actual_net_hours'] ?? $item['actual_hours'] ?? 0, 2)); ?> hrs
                                        </small>
                                    </td>
                                    <td class="text-center" style="background-color: #fff3cd;">
                                        <strong class="<?php echo e(($item['shortfall_hours'] ?? 0) > 0 ? 'text-danger' : 'text-success'); ?>">
                                            <?php echo e(number_format($item['shortfall_hours'] ?? 0, 2)); ?> hrs
                                        </strong>
                                    </td>
                                    <td class="text-center" style="background-color: #f8d7da;">
                                        <strong class="text-danger attendance-deduction-display" 
                                                data-employee-id="<?php echo e($item['employee_id']); ?>"
                                                data-deduction-hours="<?php echo e($item['attendance_deduction_hours'] ?? 0); ?>">
                                            ₹<?php echo e(number_format($item['attendance_deduction_amount'] ?? 0, 2)); ?>

                                        </strong>
                                        <?php if(($item['attendance_deduction_hours'] ?? 0) > 0): ?>
                                            <small class="d-block text-muted">
                                                (<?php echo e(number_format($item['attendance_deduction_hours'] ?? 0, 2)); ?> hrs)
                                            </small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <input type="number" 
                                               step="0.01" 
                                               min="0" 
                                               class="form-control form-control-sm basic-input" 
                                               name="employees[<?php echo e($item['employee_id']); ?>][basic_amount]" 
                                               value="<?php echo e($item['basic']); ?>"
                                               data-employee-id="<?php echo e($item['employee_id']); ?>"
                                               <?php if($isAlreadyRun): ?> disabled <?php endif; ?>
                                               style="width: 120px;">
                                        <small class="text-muted d-block">Original: ₹<?php echo e(number_format($item['original_basic'], 2)); ?></small>
                                    </td>
                                    <td>
                                        <input type="number" 
                                               step="0.01" 
                                               min="0" 
                                               class="form-control form-control-sm total-input" 
                                               name="employees[<?php echo e($item['employee_id']); ?>][total_amount]" 
                                               value="<?php echo e($item['total']); ?>"
                                               data-employee-id="<?php echo e($item['employee_id']); ?>"
                                               <?php if($isAlreadyRun): ?> disabled <?php endif; ?>
                                               style="width: 120px;">
                                        <small class="text-muted d-block">Original: ₹<?php echo e(number_format($item['original_total'], 2)); ?></small>
                                    </td>
                                    
                                    <?php
                                        // Group components by salary_type_id and sum amounts
                                        $componentsByType = collect($item['components'])->groupBy('salary_type_id')->map(function($group) {
                                            return $group->sum('amount');
                                        });
                                    ?>
                                    
                                    
                                    <?php $__currentLoopData = $creditTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $typeAmount = $componentsByType->get($type->id, 0);
                                            // Get percentage information from breakdown
                                            $componentData = collect($item['components'])->firstWhere('salary_type_id', $type->id);
                                            $isPercentageBased = $componentData['is_percentage_based'] ?? false;
                                            $percentage = $componentData['percentage'] ?? null;
                                        ?>
                                        <td class="text-center salary-type-cell" 
                                            style="background-color: #f0f8f0;"
                                            data-salary-type-id="<?php echo e($type->id); ?>"
                                            data-entry-type="credit"
                                            data-amount="<?php echo e($typeAmount); ?>"
                                            data-original-amount="<?php echo e($typeAmount); ?>"
                                            data-is-percentage="<?php echo e($isPercentageBased ? '1' : '0'); ?>"
                                            data-percentage="<?php echo e($percentage ?? ''); ?>">
                                            <strong class="text-success">
                                                ₹<?php echo e(number_format($typeAmount, 2)); ?>

                                            </strong>
                                        </td>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    
                                    
                                    <?php
                                        // OTHER ALLOWANCE = total - (basic + credits_total)
                                        // Using attendance-adjusted values: total and basic (not original)
                                        // Credits total is already in original form, but we use it directly without adjustment
                                        $otherAllowance = round($item['total'] - ($item['basic'] + $item['credits_total']), 2);
                                    ?>
                                    <td class="text-center" style="background-color: #f0f8f0;">
                                        <strong class="other-allowance-display text-success" 
                                                data-employee-id="<?php echo e($item['employee_id']); ?>"
                                                data-original-total="<?php echo e($item['original_total']); ?>"
                                                data-original-basic="<?php echo e($item['original_basic']); ?>">
                                            ₹<?php echo e(number_format($otherAllowance, 2)); ?>

                                        </strong>
                                    </td>
                                    
                                    
                                    <?php
                                        // Calculate gross: adjusted basic + credits total + OTHER ALLOWANCE
                                        // Credits are already adjusted by present days percentage
                                        // OTHER ALLOWANCE should also be adjusted by present days percentage
                                        $attendanceRatio = ($item['total_days'] > 0) ? ($item['present_days'] / $item['total_days']) : 1;
                                        $adjustedOtherAllowance = round($otherAllowance * $attendanceRatio);
                                        $gross = round($item['basic'] + $item['credits_total'] + $adjustedOtherAllowance);
                                    ?>
                                    <td class="text-center">
                                        <strong class="gross-display" data-employee-id="<?php echo e($item['employee_id']); ?>">
                                            ₹<?php echo e(number_format($gross, 0)); ?>

                                        </strong>
                                    </td>
                                    
                                    
                                    <?php $__currentLoopData = $debitTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $typeAmount = $componentsByType->get($type->id, 0);
                                            // Get percentage information from breakdown
                                            $componentData = collect($item['components'])->firstWhere('salary_type_id', $type->id);
                                            $isPercentageBased = $componentData['is_percentage_based'] ?? false;
                                            $percentage = $componentData['percentage'] ?? null;
                                            
                                            // Check if this is PF, ESI, or ESIC-EMPLOYEE CONTRIBUTION
                                            $typeNameLower = strtolower($type->name ?? '');
                                            $isPF = (strpos($typeNameLower, 'pf') !== false || strpos($typeNameLower, 'provident fund') !== false);
                                            $isESI = (strpos($typeNameLower, 'esi') !== false || strpos($typeNameLower, 'employee state insurance') !== false);
                                            // ESIC should match "esic" AND ("employee contribution" OR "emp contribution") to avoid false matches
                                            // This ensures we only match "ESIC-EMPLOYEE CONTRIBUTION" type, not other ESIC-related types
                                            $isESIC = (strpos($typeNameLower, 'esic') !== false) && 
                                                     (strpos($typeNameLower, 'employee contribution') !== false || 
                                                      strpos($typeNameLower, 'emp contribution') !== false ||
                                                      strpos($typeNameLower, 'contribution') !== false);
                                            
                                            // For ESIC, get percentage from employee override if available, otherwise use component data
                                            if ($isESIC) {
                                                // Try to get from employee override first
                                                $typeOverrides = $allOverrides->get($type->id, collect());
                                                $employeeOverride = null;
                                                if ($typeOverrides->isNotEmpty()) {
                                                    // allOverrides is grouped by [salary_type_id, employee_id]
                                                    $employeeOverrides = $typeOverrides->get($item['employee_id'], collect());
                                                    if ($employeeOverrides->isNotEmpty()) {
                                                        // Get the most relevant override (month-specific or always)
                                                        $runMonthStr = $start->format('Y-m-d');
                                                        $employeeOverride = $employeeOverrides->first(function($override) use ($runMonthStr) {
                                                            if (is_null($override->effective_month)) {
                                                                return true; // Always override
                                                            }
                                                            $effectiveMonthStr = $override->effective_month instanceof \Carbon\Carbon 
                                                                ? $override->effective_month->format('Y-m-d')
                                                                : \Carbon\Carbon::parse($override->effective_month)->format('Y-m-d');
                                                            return $effectiveMonthStr === $runMonthStr;
                                                        });
                                                        
                                                        // If no month-specific, get always override
                                                        if (!$employeeOverride) {
                                                            $employeeOverride = $employeeOverrides->first(function($override) {
                                                                return is_null($override->effective_month);
                                                            });
                                                        }
                                                    }
                                                }
                                                
                                                // Use override percentage if available, otherwise use component data percentage
                                                if ($employeeOverride && $employeeOverride->percentage !== null) {
                                                    $percentage = (float) $employeeOverride->percentage;
                                                    $isPercentageBased = true;
                                                } elseif ($percentage === null || $percentage == 0) {
                                                    // If still no percentage, check if salary type has a default percentage
                                                    // (This would be in a different field, but for now use component data)
                                                    $percentage = $componentData['percentage'] ?? null;
                                                }
                                            }
                                            
                                            // Note: ESIC eligibility will be checked dynamically based on Original Total Salary in JavaScript
                                            // Initial eligibility check (will be recalculated in JS based on Original Total Salary)
                                            $originalTotalForESIC = $item['original_total'] ?? 0;
                                            $isEligibleForESIC = $originalTotalForESIC <= 21000;
                                        ?>
                                        <td class="text-center salary-type-cell" 
                                            style="background-color: #fff0f0;"
                                            data-salary-type-id="<?php echo e($type->id); ?>"
                                            data-entry-type="debit"
                                            data-amount="<?php echo e($typeAmount); ?>"
                                            data-original-amount="<?php echo e($typeAmount); ?>"
                                            data-is-percentage="<?php echo e($isPercentageBased ? '1' : '0'); ?>"
                                            data-percentage="<?php echo e($percentage ?? ''); ?>"
                                            data-is-pf="<?php echo e($isPF ? '1' : '0'); ?>"
                                            data-is-esi="<?php echo e($isESI ? '1' : '0'); ?>"
                                            data-is-esic="<?php echo e($isESIC ? '1' : '0'); ?>"
                                            data-is-eligible-esic="<?php echo e($isEligibleForESIC ? '1' : '0'); ?>"
                                            data-salary-type-name="<?php echo e($type->name ?? ''); ?>">
                                            <strong class="text-danger">
                                                ₹<?php echo e(number_format($typeAmount, 2)); ?>

                                            </strong>
                                        </td>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <td class="text-center">
                                        <strong class="leave-deduction-display text-danger" 
                                                data-employee-id="<?php echo e($item['employee_id']); ?>"
                                                data-non-payable-days="<?php echo e($item['non_payable_leave_days'] ?? 0); ?>"
                                                data-total-days="<?php echo e($item['total_days']); ?>"
                                                data-original-total="<?php echo e($item['original_total']); ?>">
                                            ₹<?php echo e(number_format($item['leave_deduction_amount'] ?? 0, 2)); ?>

                                        </strong>
                                    </td>
                                    <td class="text-center">
                                        <strong class="net-display text-primary" data-employee-id="<?php echo e($item['employee_id']); ?>">
                                            ₹<?php echo e(number_format(round($item['net']), 0)); ?>

                                        </strong>
                                    </td>
                                    <td class="text-center">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input skip-checkbox" 
                                                   type="checkbox" 
                                                   name="employees[<?php echo e($item['employee_id']); ?>][is_skipped]" 
                                                   value="1"
                                                   data-employee-id="<?php echo e($item['employee_id']); ?>"
                                                   <?php if($isAlreadyRun): ?> disabled <?php endif; ?>>
                                            <input type="hidden" name="employees[<?php echo e($item['employee_id']); ?>][employee_id]" value="<?php echo e($item['employee_id']); ?>">
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="9" class="text-end">Total:</th>
                                <th class="text-center" id="totalOtHours">-</th>
                                <th class="text-center" id="totalOtAmount">-</th>
                                <th class="text-center" id="totalBasic">-</th>
                                <th class="text-center" id="totalTotal">-</th>
                                
                                <?php $__currentLoopData = $creditTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <th class="text-center" style="background-color: #d4edda;" id="totalCreditType<?php echo e($type->id); ?>">
                                        -
                                    </th>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                
                                <th class="text-center" style="background-color: #d4edda;" id="totalOtherAllowance">-</th>
                                <th class="text-center" id="totalGross">-</th>
                                
                                <?php $__currentLoopData = $debitTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <th class="text-center" style="background-color: #f8d7da;" id="totalDebitType<?php echo e($type->id); ?>">
                                        -
                                    </th>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                
                                <th class="text-center text-danger" id="totalLeaveDeduction">-</th>
                                <th class="text-center" style="background-color: #fff3cd;" id="totalExpectedHours">-</th>
                                <th class="text-center" style="background-color: #fff3cd;" id="totalActualHours">-</th>
                                <th class="text-center" style="background-color: #fff3cd;" id="totalShortfallHours">-</th>
                                <th class="text-center" style="background-color: #f8d7da;" id="totalAttendanceDeduction">-</th>
                                <th class="text-center text-primary" id="totalNet">-</th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        
        <div class="card shadow mb-4">
            <div class="card-header bg-gradient-primary text-white">
                <h6 class="mb-0"><i class="fas fa-calculator me-2"></i>Salary Summary</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card border-success mb-3">
                            <div class="card-header bg-success text-white">
                                <h6 class="mb-0"><i class="fas fa-arrow-up me-2"></i>Total Gross Salary</h6>
                            </div>
                            <div class="card-body">
                                <h3 class="text-success mb-0" id="summaryTotalGross">₹0</h3>
                                <small class="text-muted">Basic + Credits + Overtime</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-danger mb-3">
                            <div class="card-header bg-danger text-white">
                                <h6 class="mb-0"><i class="fas fa-arrow-down me-2"></i>Total Deductions</h6>
                            </div>
                            <div class="card-body">
                                <h3 class="text-danger mb-0" id="summaryTotalDeductions">₹0</h3>
                                <small class="text-muted">Debits + Leave Deductions</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-12">
                        <div class="card border-primary">
                            <div class="card-header bg-primary text-white">
                                <h6 class="mb-0"><i class="fas fa-wallet me-2"></i>Net Payable</h6>
                            </div>
                            <div class="card-body">
                                <h2 class="text-primary mb-0" id="summaryNetPayable">₹0</h2>
                                <small class="text-muted">Gross Salary - Total Deductions</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- <div class="card shadow mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <h6><i class="fas fa-info-circle me-2"></i>Calculation Details</h6>
                        <div class="alert alert-info mb-0">
                            <small>
                                <strong>Salary Calculation:</strong> Basic salary is adjusted based on attendance ratio (Present Days / Total Days).<br>
                                <strong>Important:</strong> Credits are calculated using <strong>original basic salary</strong>, while debits are calculated using <strong>new basic salary</strong> (attendance-adjusted).<br><br>
                                
                                <?php
                                    $creditTypes = $enabledSalaryTypes->where('entry_type', 'credit');
                                    $debitTypes = $enabledSalaryTypes->where('entry_type', 'debit');
                                ?>
                                
                                <?php if($creditTypes->count() > 0): ?>
                                    <strong>Credits (Additions):</strong><br>
                                    <?php $__currentLoopData = $creditTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            // Get global amount or check if any employee has override
                                            $typeOverrides = $allOverrides->get($type->id, collect());
                                            $hasOverrides = $typeOverrides->isNotEmpty();
                                            $globalAmount = $type->amount ?? 0;
                                        ?>
                                        • <strong><?php echo e($type->name); ?></strong>
                                        <?php if($globalAmount > 0): ?>
                                            - ₹<?php echo e(number_format($globalAmount, 2)); ?> (Global)
                                        <?php endif; ?>
                                        <?php if($hasOverrides): ?>
                                            <span class="text-success">(Amounts set per employee in Manage)</span>
                                        <?php elseif($globalAmount == 0): ?>
                                            <span class="text-muted">(No amount set - set in Salary Types > Manage)</span>
                                        <?php endif; ?>
                                        <?php if($type->description): ?>
                                            <em> - <?php echo e($type->description); ?></em>
                                        <?php endif; ?>
                                        <br>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <small class="text-muted">Note: Amounts are set in Salary Types > Manage section. Employee-specific amounts override global amounts.</small><br><br>
                                <?php endif; ?>
                                
                                <?php if($debitTypes->count() > 0): ?>
                                    <strong>Debits (Deductions):</strong><br>
                                    <?php $__currentLoopData = $debitTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            // Get global amount or check if any employee has override
                                            $typeOverrides = $allOverrides->get($type->id, collect());
                                            $hasOverrides = $typeOverrides->isNotEmpty();
                                            $globalAmount = $type->amount ?? 0;
                                        ?>
                                        • <strong><?php echo e($type->name); ?></strong>
                                        <?php if($globalAmount > 0): ?>
                                            - ₹<?php echo e(number_format($globalAmount, 2)); ?> (Global)
                                        <?php endif; ?>
                                        <?php if($hasOverrides): ?>
                                            <span class="text-success">(Amounts set per employee in Manage)</span>
                                        <?php elseif($globalAmount == 0): ?>
                                            <span class="text-muted">(No amount set - set in Salary Types > Manage)</span>
                                        <?php endif; ?>
                                        <?php if($type->description): ?>
                                            <em> - <?php echo e($type->description); ?></em>
                                        <?php endif; ?>
                                        <br>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <small class="text-muted">Note: Amounts are set in Salary Types > Manage section. Employee-specific amounts override global amounts.</small><br><br>
                                <?php endif; ?>
                                
                                <strong>Overtime:</strong> Calculated at 1.5x hourly rate. You can manually adjust OT hours and amount if needed.<br>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->

        <div class="d-flex justify-content-end gap-2 mb-4">
            <a href="<?php echo e(route('hr.salary-runs.create')); ?>" class="btn btn-secondary">
                <i class="fas fa-times me-1"></i> Cancel
            </a>
            <button type="submit" name="action" value="save_draft" class="btn btn-info btn-lg" id="saveDraftBtn">
                <i class="fas fa-save me-1"></i> Save Draft
            </button>
            <button type="submit" name="action" value="generate" class="btn btn-primary btn-lg" id="generateBtn">
                <i class="fas fa-check me-1"></i> Generate Salary Run
            </button>
        </div>
    </form>
</div>

<style>
    #salaryDraftTable {
        font-size: 0.875rem;
    }
    
    #salaryDraftTable th {
        white-space: nowrap;
        vertical-align: middle;
        font-weight: 600;
    }
    
    /* Style for already run rows */
    .already-run-row {
        background-color: #fff3cd !important;
        opacity: 0.85;
    }
    
    .already-run-row input:disabled,
    .already-run-row select:disabled,
    .already-run-row .form-check-input:disabled {
        background-color: #e9ecef !important;
        cursor: not-allowed !important;
        opacity: 0.6;
    }
    
    .already-run-row td {
        position: relative;
    }
    
    #salaryDraftTable td {
        vertical-align: middle;
    }
    
    .table-responsive {
        max-height: 75vh;
        overflow-y: auto;
    }
    
    .form-control-sm {
        font-size: 0.8rem;
    }
    
    .skip-checkbox:checked + input[type="hidden"] {
        display: none;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Bootstrap tooltips for leave days
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    // Recalculate all employees on page load to ensure gross uses original basic
    document.querySelectorAll('#salaryDraftTable tbody tr').forEach(function(row) {
        const employeeId = row.dataset.employeeId;
        if (employeeId) {
            recalculateEmployee(employeeId);
        }
    });
    
    // Calculate totals on page load
    calculateTotals();
    
    // Recalculate when inputs change
    // Update Total Present Days when present days change
    document.querySelectorAll('.present-days-input').forEach(function(input) {
        input.addEventListener('input', function() {
            const row = this.closest('tr');
            const employeeId = this.dataset.employeeId;
            const presentDays = parseFloat(this.value) || 0;
            const sundaysCount = parseFloat(row.querySelector('.total-present-days-display')?.dataset.sundaysCount || 0);
            const holidaysCount = parseFloat(row.querySelector('.total-present-days-display')?.dataset.holidaysCount || 0);
            const totalPresentDays = presentDays + sundaysCount + holidaysCount;
            
            const totalPresentDaysDisplay = row.querySelector('.total-present-days-display');
            if (totalPresentDaysDisplay) {
                totalPresentDaysDisplay.textContent = totalPresentDays.toFixed(1);
                // Update the breakdown text
                const breakdownDiv = totalPresentDaysDisplay.nextElementSibling;
                if (breakdownDiv && breakdownDiv.classList.contains('text-muted')) {
                    breakdownDiv.textContent = `(${presentDays} + ${sundaysCount}S + ${holidaysCount}H)`;
                }
            }
        });
    });
    
    document.querySelectorAll('.present-days-input, .ot-hours-input, .ot-amount-input, .basic-input, .total-input, .skip-checkbox').forEach(function(input) {
        input.addEventListener('change', function() {
            const employeeId = this.dataset.employeeId;
            if (this.classList.contains('skip-checkbox')) {
                toggleEmployeeRow(this);
            } else {
                recalculateEmployee(employeeId);
            }
            calculateTotals();
        });
        
        input.addEventListener('input', function() {
            if (!this.classList.contains('skip-checkbox')) {
                const employeeId = this.dataset.employeeId;
                recalculateEmployee(employeeId);
                calculateTotals();
            }
        });
    });
    
    function toggleEmployeeRow(checkbox) {
        const row = checkbox.closest('tr');
        if (checkbox.checked) {
            row.classList.add('table-secondary');
            row.style.opacity = '0.6';
        } else {
            row.classList.remove('table-secondary');
            row.style.opacity = '1';
        }
    }
    
    function recalculateEmployee(employeeId) {
        const row = document.querySelector(`tr[data-employee-id="${employeeId}"]`);
        if (!row) return;
        
        // Store employeeId in scope for debugging
        window.currentEmployeeId = employeeId;
        
        const basic = parseFloat(row.querySelector('.basic-input').value) || 0;
        const total = parseFloat(row.querySelector('.total-input').value) || 0;
        const otAmount = parseFloat(row.querySelector('.ot-amount-input').value) || 0;
        const originalBasic = parseFloat(row.dataset.originalBasic) || 0;
        const originalTotal = parseFloat(row.dataset.originalTotal) || 0;
        
        // STEP 1: Calculate leave deduction first (for non-payable leaves)
        const leaveDeductionEl = row.querySelector('.leave-deduction-display');
        let leaveDeduction = 0;
        if (leaveDeductionEl) {
            const nonPayableDays = parseFloat(leaveDeductionEl.dataset.nonPayableDays) || 0;
            const totalDays = parseFloat(leaveDeductionEl.dataset.totalDays) || 0;
            const originalTotalForLeave = parseFloat(leaveDeductionEl.dataset.originalTotal) || 0;
            
            if (nonPayableDays > 0 && totalDays > 0) {
                const dailyRate = originalTotalForLeave / totalDays;
                leaveDeduction = Math.round(nonPayableDays * dailyRate * 100) / 100; // Round to 2 decimal places
                leaveDeductionEl.textContent = '₹' + leaveDeduction.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            } else {
                leaveDeductionEl.textContent = '₹0.00';
            }
        }
        
        // STEP 2: Deduct leave deduction from basic and total to get adjusted amounts
        // IMPORTANT: Leave deduction should NOT be deducted from basic for debit calculations
        // Leave deduction is only deducted from total/gross, not from basic
        // For debit calculations, we should use the attendance-adjusted basic directly (without leave deduction)
        // Leave deduction affects net salary, not the base for percentage calculations
        
        // Debug: Log leave deduction details
        if (leaveDeduction > 0) {
            console.log('Leave Deduction Debug:', {
                employeeId: employeeId,
                basic: basic,
                originalBasic: originalBasic,
                total: total,
                originalTotal: originalTotal,
                leaveDeduction: leaveDeduction,
                nonPayableDays: parseFloat(leaveDeductionEl?.dataset.nonPayableDays || 0),
                totalDays: parseFloat(leaveDeductionEl?.dataset.totalDays || 0)
            });
        }
        
        // For debit calculations, use basic directly (attendance-adjusted, but without leave deduction)
        // Leave deduction is applied to total/gross/net, not to basic for percentage calculations
        const adjustedBasic = basic; // Use basic directly, don't subtract leave deduction
        const adjustedTotal = Math.max(0, total - leaveDeduction);
        
        // STEP 3: Recalculate credits with original basic (credits adjusted by attendance ratio)
        // Calculate attendance ratio
        // Total present days = present days + payable leave days (for calculation purposes)
        const presentDays = parseFloat(row.querySelector('.present-days-input').value) || 0;
        const payableLeaveDays = parseFloat(row.dataset.payableLeaveDays || 0);
        const totalPresentDays = presentDays + payableLeaveDays;
        // Get total days from the display element
        const totalDaysEl = row.querySelector('.total-days-display');
        const totalDays = totalDaysEl ? parseFloat(totalDaysEl.dataset.totalDays || totalDaysEl.textContent) || 30 : 30;
        const attendanceRatio = (totalDays > 0) ? (totalPresentDays / totalDays) : 1;
        
        // First, calculate original credits total (before attendance adjustment)
        let originalCreditsTotal = 0;
        row.querySelectorAll('.salary-type-cell[data-entry-type="credit"]').forEach(function(cell) {
            const isPercentage = cell.dataset.isPercentage === '1';
            const percentage = parseFloat(cell.dataset.percentage) || 0;
            const originalAmount = parseFloat(cell.dataset.originalAmount) || 0;
            
            let amount = 0;
            if (isPercentage && percentage > 0 && basic > 0) {
                // Percentage-based: Calculate from NEW basic (attendance-adjusted)
                amount = Math.round((basic * percentage / 100) * 100) / 100;
            } else {
                // Fixed amount - use original
                amount = originalAmount;
            }
            
            originalCreditsTotal += amount;
        });
        originalCreditsTotal = Math.round(originalCreditsTotal * 100) / 100;
        
        // Now calculate adjusted credits total (after attendance adjustment)
        let creditsTotal = 0;
        row.querySelectorAll('.salary-type-cell[data-entry-type="credit"]').forEach(function(cell) {
            const isPercentage = cell.dataset.isPercentage === '1';
            const percentage = parseFloat(cell.dataset.percentage) || 0;
            const originalAmount = parseFloat(cell.dataset.originalAmount) || 0;
            
            let amount = 0;
            if (isPercentage && percentage > 0 && basic > 0) {
                // Percentage-based: Calculate from NEW basic (attendance-adjusted)
                amount = Math.round((basic * percentage / 100) * 100) / 100;
            } else {
                // Fixed amount: Use the amount as-is (already set from backend), NO attendance ratio applied
                amount = originalAmount;
            }
            
            // Update cell display
            cell.querySelector('strong').textContent = '₹' + amount.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            cell.dataset.amount = amount;
            
            creditsTotal += amount;
        });
        // Round credits total to 2 decimal places
        creditsTotal = Math.round(creditsTotal * 100) / 100;
        
        // STEP 3.5: Calculate OTHER ALLOWANCE (hard-coded)
        // OTHER ALLOWANCE = total - (basic + credits_total)
        // Using attendance-adjusted values: total and basic (not original)
        // Credits total is already in original form, but we use it directly without adjustment
        const otherAllowanceEl = row.querySelector('.other-allowance-display');
        // Use total and basic (attendance-adjusted), not originalTotal and originalBasic
        // Use creditsTotal directly (it's already the sum of all credits in original form)
        const otherAllowance = Math.round((total - (basic + creditsTotal)) * 100) / 100;
        if (otherAllowanceEl) {
            otherAllowanceEl.textContent = '₹' + otherAllowance.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            otherAllowanceEl.dataset.amount = otherAllowance;
        }
        
        // STEP 4: Calculate Gross (using attendance-adjusted amounts, WITHOUT OT)
        // Gross = Adjusted Basic + Credits + OTHER ALLOWANCE (all adjusted by present days percentage)
        // Credits and OTHER ALLOWANCE are already adjusted by attendance ratio
        const gross = Math.round(adjustedBasic + creditsTotal + otherAllowance);
        
        // STEP 5: Calculate Payable Gross for ESI calculation
        // Payable Gross = Adjusted Basic + Credits + OTHER ALLOWANCE (all already adjusted by present days)
        const payableGross = adjustedBasic + creditsTotal + otherAllowance;
        
        // STEP 6: Check ESIC eligibility (Original Total Salary <= 21000)
        // ESIC is calculated only if employee's original total salary <= 21000
        // ESIC calculation uses gross (which is already attendance-adjusted)
        const isEligibleForESIC = originalTotal <= 21000;
        
        // STEP 7: Recalculate debit salary types
        // All debits use attendance-adjusted amounts (already adjusted by present days)
        let debitsTotal = 0;
        row.querySelectorAll('.salary-type-cell[data-entry-type="debit"]').forEach(function(cell) {
            const isPF = cell.dataset.isPf === '1';
            const isESI = cell.dataset.isEsi === '1';
            const isESIC = cell.dataset.isEsic === '1';
            const isEligibleESIC = cell.dataset.isEligibleEsic === '1';
            const isPercentage = cell.dataset.isPercentage === '1';
            let percentage = parseFloat(cell.dataset.percentage) || 0;
            const originalAmount = parseFloat(cell.dataset.originalAmount) || 0;
            const salaryTypeName = cell.dataset.salaryTypeName || '';
            
            let amount = 0;
            
            // Priority: ESIC > PF > ESI > Other percentage-based > Fixed
            // ESIC must be checked first because it has special conditions (Original Total <= 21000)
            if (isESIC) {
                // ESIC-EMPLOYEE CONTRIBUTION: Only calculate if Original Total Salary <= 21000
                // Calculate ESIC based on Gross (which is already attendance-adjusted) using percentage from database
                if (isEligibleForESIC && gross > 0) {
                    // Use percentage from salary type configuration (database)
                    // The percentage is stored in database (e.g., 0.75 means 0.75%)
                    // Note: If percentage is 12 or other high value, it might be wrong salary type - use 0.75% as standard
                    if (isPercentage && percentage > 0 && percentage <= 1) {
                        // Only use percentage if it's between 0 and 1 (like 0.75 for 0.75%)
                        // This ensures we don't accidentally use 12% or other wrong percentages
                        // Calculate: Gross × (percentage / 100)
                        const calculatedESIC = gross * (percentage / 100);
                        amount = Math.round(calculatedESIC * 100) / 100;
                    } else {
                        // If percentage is > 1 (like 12) or not set, use 0.75% as standard ESIC rate
                        const calculatedESIC = gross * (0.75 / 100);
                        amount = Math.round(calculatedESIC * 100) / 100;
                    }
                } else {
                    // Not eligible (Original Total > 21000) - set to 0
                    amount = 0;
                }
            } else if (isPF) {
                // PF = 12% of attendance-adjusted basic (adjustedBasic)
                // adjustedBasic is already calculated based on present days
                amount = Math.round((adjustedBasic * 12 / 100) * 100) / 100;
            } else if (isESI) {
                // ESI = 0.75% of Payable Gross
                // Payable Gross = Adjusted Basic + Credits + OTHER ALLOWANCE (all already adjusted by present days)
                amount = Math.round((payableGross * 0.75 / 100) * 100) / 100;
            } else if (isPercentage && percentage > 0 && adjustedBasic > 0) {
                // All other percentage-based debits: Use attendance-adjusted basic (adjustedBasic)
                const calculatedAmount = adjustedBasic * percentage / 100;
                amount = Math.round(calculatedAmount * 100) / 100;
                
                // Debug: Log all percentage-based debit calculations
                console.log('Percentage-based Debit Calculation:', {
                    employeeId: row.dataset.employeeId,
                    salaryTypeName: salaryTypeName,
                    isPF: isPF,
                    isESI: isESI,
                    isESIC: isESIC,
                    adjustedBasic: adjustedBasic,
                    basic: basic,
                    originalBasic: originalBasic,
                    percentage: percentage,
                    percentageType: typeof percentage,
                    calculatedAmount: calculatedAmount,
                    finalAmount: amount,
                    leaveDeduction: leaveDeduction,
                    leaveDeductionFromBasic: leaveDeductionFromBasic,
                    originalAmount: originalAmount
                });
            } else {
                // Fixed amount - keep original
                amount = originalAmount;
            }
            
            // Update cell display
            cell.querySelector('strong').textContent = '₹' + amount.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            cell.dataset.amount = amount;
            
            debitsTotal += amount;
        });
        // Round debits total to 2 decimal places
        debitsTotal = Math.round(debitsTotal * 100) / 100;
        
        // STEP 9: Calculate Net (Gross - Debits + OT Amount - Attendance Deduction)
        // Net = Gross - Sum of all Debit amounts (including PF/ESI/ESIC) + OT Amount - Attendance Deduction
        // Note: Leave Deduction is NOT subtracted from net because all calculations are already based on present days
        // Attendance Deduction IS subtracted from net (based on actual working hours shortfall)
        const attendanceDeductionEl = row.querySelector('.attendance-deduction-display');
        let attendanceDeduction = 0;
        if (attendanceDeductionEl) {
            const deductionText = attendanceDeductionEl.textContent.trim();
            const deductionMatch = deductionText.match(/₹([\d,]+\.?\d*)/);
            if (deductionMatch) {
                attendanceDeduction = parseFloat(deductionMatch[1].replace(/,/g, '')) || 0;
            }
        }
        const net = Math.round(gross - debitsTotal + otAmount - attendanceDeduction);
        
        // STEP 10: Update displays
        row.querySelector('.gross-display').textContent = '₹' + gross.toLocaleString('en-IN');
        row.querySelector('.net-display').textContent = '₹' + net.toLocaleString('en-IN');
    }
    
    function calculateTotals() {
        let totalOtHours = 0;
        let totalOtAmount = 0;
        let totalBasic = 0;
        let totalTotal = 0;
        let totalOtherAllowance = 0;
        let totalGross = 0;
        let totalLeaveDeduction = 0;
        let totalExpectedHours = 0;
        let totalActualHours = 0;
        let totalShortfallHours = 0;
        let totalAttendanceDeduction = 0;
        let totalNet = 0;
        
        // Initialize salary type totals
        const creditTypeTotals = {};
        const debitTypeTotals = {};
        <?php $__currentLoopData = $creditTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            creditTypeTotals[<?php echo e($type->id); ?>] = 0;
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php $__currentLoopData = $debitTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            debitTypeTotals[<?php echo e($type->id); ?>] = 0;
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        
        document.querySelectorAll('#salaryDraftTable tbody tr').forEach(function(row) {
            const checkbox = row.querySelector('.skip-checkbox');
            if (checkbox && !checkbox.checked) {
                const otHours = parseFloat(row.querySelector('.ot-hours-input').value) || 0;
                const otAmount = parseFloat(row.querySelector('.ot-amount-input').value) || 0;
                const basic = parseFloat(row.querySelector('.basic-input').value) || 0;
                const total = parseFloat(row.querySelector('.total-input').value) || 0;
                const gross = parseFloat(row.querySelector('.gross-display').textContent.replace(/[₹,]/g, '')) || 0;
                const net = parseFloat(row.querySelector('.net-display').textContent.replace(/[₹,]/g, '')) || 0;
                const leaveDeduction = parseFloat(row.querySelector('.leave-deduction-display')?.textContent.replace(/[₹,]/g, '') || 0) || 0;
                const otherAllowanceText = row.querySelector('.other-allowance-display')?.textContent || '';
                const otherAllowance = parseFloat(otherAllowanceText.replace(/[₹,]/g, '') || 0) || 0;
                
                totalOtHours += otHours;
                totalOtAmount += otAmount;
                totalBasic += basic;
                totalTotal += total;
                totalOtherAllowance += otherAllowance;
                totalGross += gross;
                totalLeaveDeduction += leaveDeduction;
                
                // Get attendance deduction values
                const expectedHoursEl = row.querySelector('td[style*="background-color: #fff3cd"]:nth-of-type(1)');
                const actualHoursEl = row.querySelector('td[style*="background-color: #fff3cd"]:nth-of-type(2)');
                const shortfallHoursEl = row.querySelector('td[style*="background-color: #fff3cd"]:nth-of-type(3)');
                const attendanceDeductionEl = row.querySelector('.attendance-deduction-display');
                
                if (expectedHoursEl) {
                    const expectedHoursText = expectedHoursEl.textContent.trim();
                    const expectedHoursMatch = expectedHoursText.match(/([\d.]+)\s*hrs/);
                    if (expectedHoursMatch) {
                        totalExpectedHours += parseFloat(expectedHoursMatch[1]) || 0;
                    }
                }
                
                if (actualHoursEl) {
                    const actualHoursText = actualHoursEl.textContent.trim();
                    const actualHoursMatch = actualHoursText.match(/([\d.]+)\s*hrs/);
                    if (actualHoursMatch) {
                        totalActualHours += parseFloat(actualHoursMatch[1]) || 0;
                    }
                }
                
                if (shortfallHoursEl) {
                    const shortfallHoursText = shortfallHoursEl.textContent.trim();
                    const shortfallHoursMatch = shortfallHoursText.match(/([\d.]+)\s*hrs/);
                    if (shortfallHoursMatch) {
                        totalShortfallHours += parseFloat(shortfallHoursMatch[1]) || 0;
                    }
                }
                
                if (attendanceDeductionEl) {
                    const deductionText = attendanceDeductionEl.textContent.trim();
                    const deductionMatch = deductionText.match(/₹([\d,]+\.?\d*)/);
                    if (deductionMatch) {
                        totalAttendanceDeduction += parseFloat(deductionMatch[1].replace(/,/g, '')) || 0;
                    }
                }
                
                totalNet += net;
                
                // Calculate salary type totals from cells - read actual displayed amounts
                row.querySelectorAll('td.salary-type-cell').forEach(function(cell) {
                    const typeId = cell.dataset.salaryTypeId;
                    const entryType = cell.dataset.entryType;
                    // Read actual displayed amount from text content (handles both direct amounts and percentage-calculated)
                    const amountText = cell.querySelector('strong')?.textContent || '';
                    const amount = parseFloat(amountText.replace(/[₹,\s]/g, '')) || 0;
                    
                    if (entryType === 'credit' && creditTypeTotals[typeId] !== undefined) {
                        creditTypeTotals[typeId] += amount;
                    } else if (entryType === 'debit' && debitTypeTotals[typeId] !== undefined) {
                        debitTypeTotals[typeId] += amount;
                    }
                });
            }
        });
        
        // Round all totals to nearest whole number before displaying
        totalOtAmount = Math.round(totalOtAmount);
        totalBasic = Math.round(totalBasic);
        totalTotal = Math.round(totalTotal);
        totalGross = Math.round(totalGross);
        totalOtherAllowance = Math.round(totalOtherAllowance * 100) / 100;
        totalLeaveDeduction = Math.round(totalLeaveDeduction);
        totalNet = Math.round(totalNet);
        
        // Round salary type totals to nearest whole number
        <?php $__currentLoopData = $creditTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            creditTypeTotals[<?php echo e($type->id); ?>] = Math.round(creditTypeTotals[<?php echo e($type->id); ?>]);
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php $__currentLoopData = $debitTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            debitTypeTotals[<?php echo e($type->id); ?>] = Math.round(debitTypeTotals[<?php echo e($type->id); ?>]);
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        
        document.getElementById('totalOtHours').textContent = totalOtHours.toFixed(2);
        document.getElementById('totalOtAmount').textContent = '₹' + totalOtAmount.toLocaleString('en-IN');
        document.getElementById('totalBasic').textContent = '₹' + totalBasic.toLocaleString('en-IN');
        document.getElementById('totalTotal').textContent = '₹' + totalTotal.toLocaleString('en-IN');
        const totalOtherAllowanceEl = document.getElementById('totalOtherAllowance');
        if (totalOtherAllowanceEl) {
            totalOtherAllowanceEl.textContent = '₹' + totalOtherAllowance.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        }
        document.getElementById('totalGross').textContent = '₹' + totalGross.toLocaleString('en-IN');
        document.getElementById('totalLeaveDeduction').textContent = '₹' + totalLeaveDeduction.toLocaleString('en-IN');
        document.getElementById('totalExpectedHours').textContent = totalExpectedHours.toFixed(2) + ' hrs';
        document.getElementById('totalActualHours').textContent = totalActualHours.toFixed(2) + ' hrs';
        document.getElementById('totalShortfallHours').textContent = totalShortfallHours.toFixed(2) + ' hrs';
        document.getElementById('totalAttendanceDeduction').textContent = '₹' + totalAttendanceDeduction.toFixed(2);
        document.getElementById('totalNet').textContent = '₹' + totalNet.toLocaleString('en-IN');
        
        // Calculate total deductions (debits + leave deductions)
        let totalDeductions = 0;
        <?php $__currentLoopData = $debitTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            totalDeductions += debitTypeTotals[<?php echo e($type->id); ?>];
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        totalDeductions += totalLeaveDeduction;
        totalDeductions = Math.round(totalDeductions);
        
        // Update professional summary
        const summaryTotalGross = document.getElementById('summaryTotalGross');
        const summaryTotalDeductions = document.getElementById('summaryTotalDeductions');
        const summaryNetPayable = document.getElementById('summaryNetPayable');
        
        if (summaryTotalGross) {
            summaryTotalGross.textContent = '₹' + totalGross.toLocaleString('en-IN');
        }
        if (summaryTotalDeductions) {
            summaryTotalDeductions.textContent = '₹' + totalDeductions.toLocaleString('en-IN');
        }
        if (summaryNetPayable) {
            summaryNetPayable.textContent = '₹' + totalNet.toLocaleString('en-IN');
        }
        
        // Update salary type totals
        <?php $__currentLoopData = $creditTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            const totalCreditEl<?php echo e($type->id); ?> = document.getElementById('totalCreditType<?php echo e($type->id); ?>');
            if (totalCreditEl<?php echo e($type->id); ?>) {
                // Already rounded above, display without decimals
                totalCreditEl<?php echo e($type->id); ?>.textContent = '₹' + creditTypeTotals[<?php echo e($type->id); ?>].toLocaleString('en-IN');
            }
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        
        <?php $__currentLoopData = $debitTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            const totalDebitEl<?php echo e($type->id); ?> = document.getElementById('totalDebitType<?php echo e($type->id); ?>');
            if (totalDebitEl<?php echo e($type->id); ?>) {
                // Already rounded above, display without decimals
                totalDebitEl<?php echo e($type->id); ?>.textContent = '₹' + debitTypeTotals[<?php echo e($type->id); ?>].toLocaleString('en-IN');
            }
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    }
});
</script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/hr/salary-runs/preview.blade.php ENDPATH**/ ?>