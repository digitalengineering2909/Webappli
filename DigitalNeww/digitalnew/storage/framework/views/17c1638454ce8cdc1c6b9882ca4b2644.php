

<?php $__env->startPush('styles'); ?>
<style>
    /* Full width for employee settings page */
    .employee-settings-full-width {
        margin-left: -1.5rem;
        margin-right: -1.5rem;
        width: calc(100% + 3rem);
        padding-left: 1.5rem;
        padding-right: 1.5rem;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="employee-settings-full-width">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800"><?php echo e($salaryType->name); ?> - Employee Settings</h1>
            <p class="text-muted mb-0"><?php echo e(ucfirst($salaryType->entry_type)); ?> - Set percentage of total salary for selected month</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?php echo e(route('hr.salary-types.index')); ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Salary Types
            </a>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <div class="card shadow">
        <div class="card-header py-3">
            <div class="row g-3">
                <div class="col-12 col-lg-5">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-user-cog me-2"></i>Employee Settings
                    </h6>
                    <small class="text-muted">Filter employees by minimum years of service. Select Amount Type (Basic/Total) before applying percentage or fixed amount.</small>
                </div>
                <div class="col-12 col-lg-7">
                    <div id="month-warning" class="alert alert-warning mb-2" style="<?php echo e(($selectedMonthHasSalaryRun ?? false) ? 'display: block;' : 'display: none;'); ?>">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Warning:</strong> A salary run for <span id="selected-month-label"><?php echo e(($isAlways ?? false) ? 'Always' : $selectedMonth->format('F Y')); ?></span> already exists. You cannot modify these values, but you can review the recorded amounts.
                    </div>
                    <div class="d-flex flex-wrap gap-2 align-items-end">
                        <form method="GET" action="<?php echo e(route('hr.salary-types.employees.edit', $salaryType)); ?>" class="d-flex gap-2 align-items-center flex-shrink-0" id="filter-form">
                            <div class="btn-group btn-group-sm" role="group" style="height: 31px;">
                                <input type="radio" class="btn-check" name="month_mode" id="month-mode-always" value="always" <?php echo e(($isAlways ?? false) ? 'checked' : ''); ?> onchange="handleMonthModeChange()">
                                <label class="btn btn-outline-secondary" for="month-mode-always">Always</label>
                                
                                <input type="radio" class="btn-check" name="month_mode" id="month-mode-specific" value="specific" <?php echo e(!($isAlways ?? false) ? 'checked' : ''); ?> onchange="handleMonthModeChange()">
                                <label class="btn btn-outline-secondary" for="month-mode-specific">Month</label>
                            </div>
                            <input type="month" 
                                   name="month" 
                                   id="month-select" 
                                   value="<?php echo e(!($isAlways ?? false) && isset($selectedMonth) && $selectedMonth ? $selectedMonth->format('Y-m') : now()->format('Y-m')); ?>" 
                                   class="form-control form-control-sm" 
                                   onchange="this.form.submit()" 
                                   style="width: 140px; <?php echo e(($isAlways ?? false) ? 'display: none;' : ''); ?>"
                                   placeholder="Select Month"
                                   <?php echo e(($isAlways ?? false) ? 'disabled' : ''); ?>>
                            <select name="min_years" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="0" <?php echo e($minYears === 0 ? 'selected' : ''); ?>>All Tenure</option>
                                <?php for($year = 1; $year <= 10; $year++): ?>
                                    <option value="<?php echo e($year); ?>" <?php echo e($minYears === $year ? 'selected' : ''); ?>>
                                        <?php echo e($year); ?>+ year<?php echo e($year > 1 ? 's' : ''); ?>

                                    </option>
                                <?php endfor; ?>
                            </select>
                            <div style="min-width: 200px; flex-shrink: 0;">
                                <select name="project_id" id="project-select" class="form-select form-select-sm select2-project" data-placeholder="Select Project (Optional)">
                                    <option value="">Select Project (Optional)</option>
                                    <?php $__currentLoopData = $completedProjects ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($project->id); ?>" <?php echo e((isset($selectedProjectId) && $selectedProjectId == $project->id) ? 'selected' : ''); ?>>
                                            <?php echo e($project->project_no); ?> - <?php echo e($project->project_name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <?php if(isset($selectedProjectId) && $selectedProjectId): ?>
                                <input type="hidden" name="project_id" value="<?php echo e($selectedProjectId); ?>">
                            <?php endif; ?>
                        </form>
                        <div class="d-flex gap-2 flex-shrink-0">
                            <select id="amount-type-select" class="form-select form-select-sm" style="width: 100px;">
                                <option value="total" selected>Total</option>
                                <option value="basic">Basic</option>
                            </select>
                            <div class="input-group input-group-sm" style="width:160px;">
                                <span class="input-group-text" style="font-size: 0.875rem;">%</span>
                                <input type="number" step="0.01" min="0" id="bulk-percentage" class="form-control form-control-sm" placeholder="e.g. 5" style="font-size: 0.875rem;">
                                <button class="btn btn-outline-success btn-sm" type="button" id="apply-percentage" onclick="applyPercentage()" style="font-size: 0.875rem; padding: 0.25rem 0.5rem;">
                                    Apply
                                </button>
                            </div>
                            <div class="input-group input-group-sm" style="width:160px;">
                                <span class="input-group-text" style="font-size: 0.875rem;">₹</span>
                                <input type="number" step="0.01" min="0" id="bulk-amount" class="form-control form-control-sm" placeholder="e.g. 1000" style="font-size: 0.875rem;">
                                <button class="btn btn-outline-primary btn-sm" type="button" id="apply-amount" onclick="applyAmount()" style="font-size: 0.875rem; padding: 0.25rem 0.5rem;">
                                    Apply
                                </button>
                            </div>
                            <button class="btn btn-outline-secondary btn-sm" type="button" id="clear-filters" onclick="clearFilters()" style="font-size: 0.875rem; padding: 0.25rem 0.75rem;" title="Clear all filters and search">
                                <i class="fas fa-filter me-1"></i> Clear Filters
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-header py-2 bg-light">
            <div class="row g-2 align-items-center">
                <div class="col-auto">
                    <label class="form-label mb-0 fw-semibold">Search Employee:</label>
                </div>
                <div class="col">
                    <input type="text" id="employee-search" class="form-control form-control-sm" placeholder="Search by name or employee ID...">
            </div>
        </div>
        <div class="card-body">
            <div class="alert alert-info d-flex justify-content-between align-items-center">
                <span>
                    <?php if($isAlways ?? false): ?>
                        Applying overrides for <strong>Always</strong> (will apply to all months unless month-specific override exists).
                    <?php else: ?>
                        Applying overrides for <strong><?php echo e($selectedMonth->format('F Y')); ?></strong> only.
                    <?php endif; ?>
                    <?php if(isset($selectedProjectId) && $selectedProjectId): ?>
                        <strong>Project:</strong> <?php echo e($completedProjects->firstWhere('id', $selectedProjectId)->project_no ?? 'N/A'); ?> - <?php echo e($completedProjects->firstWhere('id', $selectedProjectId)->project_name ?? 'N/A'); ?>

                    <?php endif; ?>
                    These amounts will be included in salary runs and shown in salary slips.
                </span>
            </div>
            <form method="POST" action="<?php echo e(route('hr.salary-types.employees.update', $salaryType)); ?>" id="employee-settings-form">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <input type="hidden" name="effective_month" value="<?php echo e(($isAlways ?? false) ? 'always' : $selectedMonth->format('Y-m')); ?>">
                <?php if(isset($selectedProjectId) && $selectedProjectId): ?>
                    <input type="hidden" name="project_id" value="<?php echo e($selectedProjectId); ?>">
                <?php endif; ?>
                <div class="table-responsive" style="max-height: 65vh;">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Department</th>
                                <th>New Amount (₹)</th>
                                <th>Include</th>
                            </tr>
                        </thead>
                        <tbody id="employee-table-body">
                            <?php
                                $previousRunAmounts = $previousRunAmounts ?? [];
                            ?>
                            <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $employeeOverrides = $overrides->get($employee->id);
                                    
                                    // Priority logic for amount:
                                    // 1. If specific month selected, first check for month-specific override by effective_month
                                    // 2. If not found, check for "always" override (null effective_month)
                                    // 3. If still not found, use empty/default
                                    $amountOverride = null;
                                    $enabledOverride = null;
                                    
                                    if ($employeeOverrides) {
                                        $selectedMonthStr = !($isAlways ?? false) && isset($selectedMonth) && $selectedMonth ? $selectedMonth->format('Y-m') : null;
                                        
                                        // Get amount override (by effective_month)
                                        if (!($isAlways ?? false) && $selectedMonthStr) {
                                            // Specific month: First try month-specific override by effective_month
                                            $amountOverride = $employeeOverrides->first(function($item) use ($selectedMonthStr) {
                                                return $item->effective_month && 
                                                    \Carbon\Carbon::parse($item->effective_month)->format('Y-m') === $selectedMonthStr;
                                            });
                                        }
                                        
                                        // If no month-specific amount override, use always override
                                        if (!$amountOverride) {
                                            $amountOverride = $employeeOverrides->first(function($item) {
                                                return is_null($item->effective_month);
                                            });
                                        }
                                        
                                        // Get enable/disable override (by enabled_month)
                                        if (!($isAlways ?? false) && $selectedMonthStr) {
                                            // Specific month: First try month-specific override by enabled_month
                                            $enabledOverride = $employeeOverrides->first(function($item) use ($selectedMonthStr) {
                                                return $item->enabled_month === $selectedMonthStr;
                                            });
                                        }
                                        
                                        // If no month-specific enabled override, use always override
                                        if (!$enabledOverride) {
                                            $enabledOverride = $employeeOverrides->first(function($item) {
                                                return is_null($item->enabled_month);
                                            });
                                        }
                                    }
                                    
                                    // Use amountOverride for amount, enabledOverride for is_enabled
                                    $override = $amountOverride; // Keep for backward compatibility
                                    $currentAmount = old('employees.' . $employee->id . '.amount', $amountOverride && $amountOverride->amount > 0 ? $amountOverride->amount : '');
                                    $currentAmountType = old('employees.' . $employee->id . '.amount_type', $amountOverride && $amountOverride->amount_type ? $amountOverride->amount_type : 'total');
                                    $currentPercentage = old('employees.' . $employee->id . '.percentage', $amountOverride && $amountOverride->percentage !== null ? $amountOverride->percentage : '');
                                    $isEnabled = old('employees.' . $employee->id . '.is_enabled', $enabledOverride ? $enabledOverride->is_enabled : true);

                                    $previousRunAmount = $previousRunAmounts[$employee->id] ?? null;
                                    $displayAmountValue = $currentAmount !== '' ? (float) $currentAmount : ($previousRunAmount ?? 0);
                                    $showPreviousFromRun = $previousRunAmount !== null && $currentAmount === '';
                                ?>
                                <tr class="employee-row" data-employee-name="<?php echo e(strtolower($employee->name)); ?>" data-employee-id="<?php echo e(strtolower($employee->employee_id ?? '')); ?>">
                                    <td>
                                        <strong><?php echo e($employee->name); ?></strong>
                                        <div class="text-muted small"><?php echo e($employee->employee_id); ?></div>
                                    </td>
                                    <td><?php echo e($employee->department->name ?? '—'); ?></td>
                                    <td style="width:250px;">
                                        <div>
                                            <strong>₹ <span class="calculated-amount" 
                                                data-basic-salary="<?php echo e($employee->effective_basic_salary ?? 0); ?>"
                                                data-total-salary="<?php echo e($employee->effective_total_salary ?? 0); ?>"><?php echo e(number_format($displayAmountValue, 2)); ?></span></strong>
                                        </div>
                                        <small class="text-muted d-block">Basic: ₹<?php echo e(number_format($employee->effective_basic_salary ?? 0, 2)); ?></small>
                                        <small class="text-muted d-block">Total: ₹<?php echo e(number_format($employee->effective_total_salary ?? 0, 2)); ?></small>
                                        <?php if($showPreviousFromRun): ?>
                                            <small class="text-muted d-block">Recorded in salary run: ₹<?php echo e(number_format($previousRunAmount, 2)); ?></small>
                                        <?php endif; ?>
                                        <input type="hidden"
                                               name="employees[<?php echo e($employee->id); ?>][amount]"
                                               class="override-amount"
                                               data-basic-salary="<?php echo e($employee->effective_basic_salary ?? 0); ?>"
                                               data-total-salary="<?php echo e($employee->effective_total_salary ?? 0); ?>"
                                               data-original-amount="<?php echo e($displayAmountValue); ?>"
                                               value="<?php echo e($displayAmountValue); ?>">
                                        <input type="hidden"
                                               name="employees[<?php echo e($employee->id); ?>][amount_type]"
                                               class="override-amount-type"
                                               data-original-amount-type="<?php echo e($currentAmountType); ?>"
                                               value="<?php echo e($currentAmountType); ?>">
                                        <input type="hidden"
                                               name="employees[<?php echo e($employee->id); ?>][original_enabled]"
                                               value="<?php echo e($isEnabled ? '1' : '0'); ?>">
                                        <input type="hidden"
                                               name="employees[<?php echo e($employee->id); ?>][percentage]"
                                               class="override-percentage"
                                               value="<?php echo e($currentPercentage); ?>">
                                    </td>
                                    <td>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input enable-toggle" 
                                                type="checkbox"
                                                name="employees[<?php echo e($employee->id); ?>][is_enabled]" 
                                                value="1"
                                                <?php echo e($isEnabled ? 'checked' : ''); ?>

                                                data-employee-id="<?php echo e($employee->id); ?>">
                                            <!-- Hidden input to ensure unchecked state is sent -->
                                            <input type="hidden" 
                                                name="employees[<?php echo e($employee->id); ?>][is_enabled]" 
                                                value="0"
                                                disabled>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
                <div class="mt-3 text-end">
                    <button type="submit" id="save-button" class="btn btn-primary" <?php echo e(($selectedMonthHasSalaryRun ?? false) ? 'disabled' : ''); ?>>
                        <i class="fas fa-save me-1"></i> Save 
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container--default .select2-selection--single {
        height: 31px;
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 31px;
        padding-left: 8px;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 29px;
    }
    /* Ensure Select2 container doesn't break layout */
    .select2-container {
        width: 100% !important;
        min-width: 200px;
    }
    /* Fix for form layout */
    #project-select {
        width: 100%;
    }
    /* Prevent layout shift */
    .select2-container--default {
        display: inline-block;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
function applyPercentage() {
    try {
        const input = document.getElementById('bulk-percentage');
        if (!input) {
            console.error('bulk-percentage input not found');
            return;
        }

        const percent = parseFloat(input.value || '0');
        if (isNaN(percent) || percent <= 0) {
            alert('Please enter a percentage greater than 0.');
            input.focus();
            return;
        }

        // Get selected amount type (basic or total)
        const amountTypeSelect = document.getElementById('amount-type-select');
        const amountType = amountTypeSelect ? amountTypeSelect.value : 'total';

        const factor = percent / 100;
        const fields = document.querySelectorAll('.override-amount');
        if (!fields.length) {
            console.warn('No override-amount fields found');
            return;
        }

        fields.forEach(function (field) {
            // Only apply to visible rows (not filtered out)
            const row = field.closest('tr');
            if (row && row.style.display === 'none') {
                return;
            }

            // Get salary based on amount type
            let baseSalary = 0;
            if (amountType === 'basic') {
                baseSalary = parseFloat(field.dataset.basicSalary) || 0;
            } else {
                baseSalary = parseFloat(field.dataset.totalSalary) || 0;
            }

            // Fallback: try to parse from text if data attribute missing/zero
            if (!baseSalary || isNaN(baseSalary) || baseSalary <= 0) {
                try {
                    const td = field.closest('td');
                    const smallElements = td ? td.querySelectorAll('small.text-muted') : [];
                    smallElements.forEach(function(smallEl) {
                        const text = smallEl.textContent || '';
                        if ((amountType === 'basic' && text.includes('Basic:')) || 
                            (amountType === 'total' && text.includes('Total:'))) {
                            const txt = text.replace(/[^0-9.]/g, '');
                            const parsed = parseFloat(txt);
                            if (!isNaN(parsed) && parsed > 0) {
                                baseSalary = parsed;
                            }
                        }
                    });
                } catch (e) {
                    console.warn('Fallback parse error', e);
                }
            }

            const calculated = (baseSalary && !isNaN(baseSalary) ? baseSalary : 0) * factor;
            field.value = calculated.toFixed(2);
            
            // Mark that this change came from percentage calculation
            field.dataset.fromPercentage = 'true';

            // Update visible text
            const td = field.closest('td');
            const span = td ? td.querySelector('.calculated-amount') : null;
            if (span) {
                span.textContent = calculated.toFixed(2);
            }

            // Update amount_type hidden field
            const amountTypeField = td ? td.querySelector('.override-amount-type') : null;
            if (amountTypeField) {
                amountTypeField.value = amountType;
            }
            
            // Update percentage hidden field with raw percentage value
            const percentageField = td ? td.querySelector('.override-percentage') : null;
            if (percentageField) {
                percentageField.value = percent.toFixed(2); // Store raw percentage value
            }
            
            // Mark employee as edited when bulk percentage is applied
            const employeeId = field.dataset.employeeId || (td?.closest('.employee-row')?.querySelector('[data-employee-id]')?.dataset.employeeId);
            if (employeeId) {
                markEmployeeAsEdited(employeeId);
            }
        });
    } catch (e) {
        console.error('Error applying percentage', e);
        alert('Something went wrong while applying percentage. Please refresh the page and try again.');
    }
}

function applyAmount() {
    try {
        const input = document.getElementById('bulk-amount');
        if (!input) {
            console.error('bulk-amount input not found');
            return;
        }

        const amount = parseFloat(input.value || '0');
        if (isNaN(amount) || amount < 0) {
            alert('Please enter a valid amount (≥ 0).');
            input.focus();
            return;
        }

        // Get selected amount type (basic or total)
        const amountTypeSelect = document.getElementById('amount-type-select');
        const amountType = amountTypeSelect ? amountTypeSelect.value : 'total';

        const fields = document.querySelectorAll('.override-amount');

        fields.forEach(function (field) {
            // Only apply to visible rows (not filtered out)
            const row = field.closest('tr');
            if (row && row.style.display === 'none') {
                return;
            }

            field.value = amount.toFixed(2);

            // Update visible text
            const td = field.closest('td');
            const span = td ? td.querySelector('.calculated-amount') : null;
            if (span) {
                span.textContent = amount.toFixed(2);
            }

            // Update amount_type hidden field
            const amountTypeField = td ? td.querySelector('.override-amount-type') : null;
            if (amountTypeField) {
                amountTypeField.value = amountType;
            }
            
            // Clear percentage field when fixed amount is applied (not percentage-based)
            const percentageField = td ? td.querySelector('.override-percentage') : null;
            if (percentageField) {
                percentageField.value = ''; // Clear percentage when fixed amount is set
            }
            
            // Mark employee as edited when bulk amount is applied
            const employeeId = field.dataset.employeeId || (td?.closest('.employee-row')?.querySelector('[data-employee-id]')?.dataset.employeeId);
            if (employeeId) {
                markEmployeeAsEdited(employeeId);
            }
        });
    } catch (e) {
        console.error('Error applying amount', e);
        alert('Something went wrong while applying amount. Please refresh the page and try again.');
    }
}

// Handle month mode change (Always vs Specific Month)
function handleMonthModeChange() {
    const alwaysMode = document.getElementById('month-mode-always')?.checked;
    const monthInput = document.getElementById('month-select');
    const filterForm = document.getElementById('filter-form');
    
    if (alwaysMode) {
        // Always mode selected - hide and disable month input
        if (monthInput) {
            monthInput.style.display = 'none';
            monthInput.disabled = true;
            monthInput.name = ''; // Remove name so it doesn't submit
        }
        // Submit form with month=always
        if (filterForm) {
            const formData = new FormData(filterForm);
            formData.delete('month'); // Remove month input value
            const params = new URLSearchParams();
            params.set('month', 'always');
            for (const [key, value] of formData.entries()) {
                if (value && key !== 'month_mode') {
                    params.set(key, value);
                }
            }
            window.location.href = filterForm.action + '?' + params.toString();
        }
    } else {
        // Specific month mode selected - show and enable month input
        if (monthInput) {
            monthInput.style.display = '';
            monthInput.disabled = false;
            monthInput.name = 'month'; // Restore name so it submits
            
            // Auto-select current month if no value is set (first time switching to month mode)
            if (!monthInput.value) {
                const currentMonth = new Date().toISOString().slice(0, 7); // Current month in YYYY-MM format
                monthInput.value = currentMonth;
            }
        }
        
        // Auto-submit form when switching to month mode to refresh with current month
        if (filterForm) {
            // Use setTimeout to ensure month input value is set before form submission
            setTimeout(function() {
                filterForm.submit();
            }, 100);
        }
    }
}

// Track which employees were actually edited
const editedEmployees = new Set();

// Function to mark employee as edited
function markEmployeeAsEdited(employeeId) {
    editedEmployees.add(employeeId.toString());
}

// Initialize Select2 for project dropdown
document.addEventListener('DOMContentLoaded', function() {
    // Store original values for all employees on page load
    const employeeRows = document.querySelectorAll('.employee-row');
    employeeRows.forEach(function(row) {
        const employeeId = row.dataset.employeeId || row.querySelector('[data-employee-id]')?.dataset.employeeId;
        if (employeeId) {
            const amountInput = row.querySelector('.override-amount');
            const enabledCheckbox = row.querySelector('.enable-toggle');
            if (amountInput) {
                amountInput.dataset.originalValue = amountInput.value || '';
            }
            if (enabledCheckbox) {
                enabledCheckbox.dataset.originalChecked = enabledCheckbox.checked ? '1' : '0';
            }
        }
    });
    
    // Track changes to amount inputs (when using bulk apply or manual edit)
    document.querySelectorAll('.override-amount').forEach(function(input) {
        input.addEventListener('change', function() {
            const row = this.closest('.employee-row');
            const employeeId = row?.querySelector('[data-employee-id]')?.dataset.employeeId || 
                             row?.dataset.employeeId?.replace('employee-', '');
            if (employeeId) {
                markEmployeeAsEdited(employeeId);
                
                // Clear percentage field when amount is manually edited (not from percentage calculation)
                const percentageField = row.querySelector('.override-percentage');
                if (percentageField) {
                    // Only clear if this change was not triggered by percentage calculation
                    // We'll set a flag when percentage is applied to prevent clearing
                    if (!this.dataset.fromPercentage) {
                        percentageField.value = '';
                    }
                    // Reset the flag
                    this.dataset.fromPercentage = '';
                }
            }
        });
    });
    
    // Track changes to enabled checkboxes
    document.querySelectorAll('.enable-toggle').forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {
            const row = this.closest('.employee-row');
            const employeeId = this.dataset.employeeId;
            if (employeeId) {
                markEmployeeAsEdited(employeeId);
            }
        });
    });
    
    // Before form submission, only include employees that were actually edited or are visible
    const employeeSettingsForm = document.getElementById('employee-settings-form');
    if (employeeSettingsForm) {
        employeeSettingsForm.addEventListener('submit', function(e) {
            // Get all employee rows
            const allRows = document.querySelectorAll('.employee-row');
            const employeesToProcess = new Set();
            
            // Find all visible and edited employees
            allRows.forEach(function(row) {
                if (row.style.display === 'none') {
                    return; // Skip hidden rows
                }
                
                // Get employee ID from checkbox or input in the row
                const enabledCheckbox = row.querySelector('.enable-toggle[data-employee-id]');
                const amountInput = row.querySelector('.override-amount');
                let employeeId = null;
                
                if (enabledCheckbox && enabledCheckbox.dataset.employeeId) {
                    employeeId = enabledCheckbox.dataset.employeeId;
                } else if (amountInput) {
                    // Extract employee ID from input name: employees[ID][amount]
                    const match = amountInput.name.match(/employees\[(\d+)\]/);
                    if (match) {
                        employeeId = match[1];
                    }
                }
                
                if (employeeId) {
                    // Check if this employee was edited
                    let wasEdited = editedEmployees.has(employeeId.toString());
                    
                    // Also check if values changed from original
                    if (amountInput && amountInput.dataset.originalValue !== undefined) {
                        const originalValue = parseFloat(amountInput.dataset.originalValue) || 0;
                        const currentValue = parseFloat(amountInput.value) || 0;
                        if (Math.abs(originalValue - currentValue) > 0.01) {
                            wasEdited = true;
                            markEmployeeAsEdited(employeeId);
                        }
                    }
                    
                    if (enabledCheckbox && enabledCheckbox.dataset.originalChecked !== undefined) {
                        const originalChecked = enabledCheckbox.dataset.originalChecked === '1';
                        const currentChecked = enabledCheckbox.checked;
                        if (originalChecked !== currentChecked) {
                            wasEdited = true;
                            markEmployeeAsEdited(employeeId);
                        }
                    }
                    
                    if (wasEdited) {
                        employeesToProcess.add(employeeId.toString());
                    }
                }
            });
            
            // Disable inputs for employees that weren't edited
            const allEmployeeInputs = this.querySelectorAll('[name^="employees["]');
            allEmployeeInputs.forEach(function(input) {
                const match = input.name.match(/employees\[(\d+)\]/);
                if (match) {
                    const employeeId = match[1];
                    if (!employeesToProcess.has(employeeId)) {
                        // Remove from form submission
                        input.disabled = true;
                        input.name = input.name.replace(/^employees\[/, 'skip_employees['); // Rename so it's ignored
                    }
                }
            });
        });
    }
    
    // Initialize Select2 for project dropdown
    const projectSelect = $('#project-select');
    if (projectSelect.length) {
        projectSelect.select2({
            placeholder: projectSelect.data('placeholder') || 'Select Project (Optional)',
            allowClear: true,
            width: '100%',
            dropdownParent: projectSelect.parent()
        });
        
        // Submit form when project changes
        projectSelect.on('change', function() {
            $(this).closest('form').submit();
        });
    }
    
    // Employee search functionality
    const searchInput = document.getElementById('employee-search');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            const rows = document.querySelectorAll('.employee-row');
            
            rows.forEach(function(row) {
                const employeeName = row.dataset.employeeName || '';
                const employeeId = row.dataset.employeeId || '';
                
                if (searchTerm === '' || 
                    employeeName.includes(searchTerm) || 
                    employeeId.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }

    // Also attach percentage and amount buttons via JS (for safety)
    document.getElementById('apply-percentage')?.addEventListener('click', applyPercentage);
    document.getElementById('apply-amount')?.addEventListener('click', applyAmount);
    document.getElementById('clear-filters')?.addEventListener('click', clearFilters);
    
    // Handle enable/disable toggle checkboxes to properly send unchecked state
    document.querySelectorAll('.enable-toggle').forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {
            // When checked, enable the hidden input (it will be ignored if checkbox is checked)
            // When unchecked, disable the hidden input so it sends 0
            const hiddenInput = this.parentElement.querySelector('input[type="hidden"]');
            if (hiddenInput) {
                hiddenInput.disabled = this.checked;
            }
        });
        
        // Initialize hidden input state on page load
        const hiddenInput = checkbox.parentElement.querySelector('input[type="hidden"]');
        if (hiddenInput) {
            hiddenInput.disabled = checkbox.checked;
        }
    });
});

function clearFilters() {
    try {
        // Clear employee search
        const searchInput = document.getElementById('employee-search');
        if (searchInput) {
            searchInput.value = '';
            // Trigger search to show all employees
            const event = new Event('input', { bubbles: true });
            searchInput.dispatchEvent(event);
        }
        
        // Clear bulk input fields (percentage and amount)
        const bulkPercentage = document.getElementById('bulk-percentage');
        const bulkAmount = document.getElementById('bulk-amount');
        if (bulkPercentage) bulkPercentage.value = '';
        if (bulkAmount) bulkAmount.value = '';
        
        // Reset amount type selector to default
        const amountTypeSelect = document.getElementById('amount-type-select');
        if (amountTypeSelect) amountTypeSelect.value = 'total';
        
        // Reset filters by redirecting to base URL (without filter parameters)
        const filterForm = document.getElementById('filter-form');
        if (filterForm) {
            // Get the base URL without query parameters
            const baseUrl = filterForm.action;
            // Redirect to base URL with only salary type ID (defaults: always mode, all tenure, no project)
            window.location.href = baseUrl;
        }
        
    } catch (e) {
        console.error('Error clearing filters', e);
        alert('Something went wrong while clearing filters. Please refresh the page and try again.');
    }
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/hr/salary-types/employees.blade.php ENDPATH**/ ?>