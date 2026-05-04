

<?php $__env->startSection('title', 'Admin Dashboard'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">
                    <i class="fas fa-tachometer-alt me-2"></i>Admin Dashboard
                </h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="<?php echo e(route('dashboard')); ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active">Admin Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Filters</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="<?php echo e(route('admin.dashboard')); ?>" id="filterForm">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label for="financial_year" class="form-label">Financial Year</label>
                                <select class="form-select" id="financial_year" name="financial_year">
                                    <option value="" <?php echo e((empty($filters['financial_year']) || $filters['financial_year'] === null) ? 'selected' : ''); ?>>All Years</option>
                                    <?php if(!empty($availableFinancialYears)): ?>
                                        <?php $__currentLoopData = $availableFinancialYears; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($fy); ?>" <?php echo e($filters['financial_year'] == $fy ? 'selected' : ''); ?>>
                                                <?php echo e($fy); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php else: ?>
                                        
                                        <option value="<?php echo e($currentFinancialYear); ?>" <?php echo e($filters['financial_year'] == $currentFinancialYear ? 'selected' : ''); ?>>
                                            <?php echo e($currentFinancialYear); ?>

                                        </option>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="date_from" class="form-label">From Date</label>
                                <input type="date" class="form-control" id="date_from" name="date_from" 
                                       value="<?php echo e($filters['date_from']); ?>">
                            </div>
                            <div class="col-md-3">
                                <label for="date_to" class="form-label">To Date</label>
                                <input type="date" class="form-control" id="date_to" name="date_to" 
                                       value="<?php echo e($filters['date_to']); ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">&nbsp;</label>
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-filter me-1"></i>Apply Filters
                                    </button>
                                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-secondary">
                                        <i class="fas fa-times me-1"></i>Clear
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card project-card" id="totalProjectsCard" style="cursor: pointer;">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar-sm rounded bg-primary-subtle">
                                <span class="avatar-title rounded bg-primary text-white font-size-20">
                                    <i class="fas fa-project-diagram"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-muted mb-1">Total Projects</p>
                            <h4 class="mb-0"><?php echo e(number_format($dashboardData['summary']['total_projects'])); ?></h4>
                            <small class="text-muted">Click to view details</small>
                        </div>
                        <div class="flex-shrink-0">
                            <i class="fas fa-chevron-right text-muted"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card summary-card-clickable" data-summary-type="total_created_quotations" style="cursor: pointer;">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar-sm rounded bg-info-subtle">
                                <span class="avatar-title rounded bg-info text-white font-size-20">
                                    <i class="fas fa-file-invoice"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-muted mb-1">Total Created Quotations</p>
                            <h4 class="mb-0"><?php echo e(number_format($dashboardData['summary']['total_created_quotations_count'])); ?></h4>
                            <div class="d-flex justify-content-between align-items-center mt-1">
                                <span class="text-info fw-medium">₹<?php echo e(number_format($dashboardData['summary']['total_created_quotations_amount'])); ?></span>
                                <small class="text-muted">Details <i class="fas fa-external-link-alt ms-1"></i></small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card summary-card-clickable" data-summary-type="authorized_quotations" style="cursor: pointer;">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar-sm rounded bg-success-subtle">
                                <span class="avatar-title rounded bg-success text-white font-size-20">
                                    <i class="fas fa-check-double"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-muted mb-1">Authorized Quotations</p>
                            <h4 class="mb-0"><?php echo e(number_format($dashboardData['summary']['authorized_quotations_count'])); ?></h4>
                            <div class="d-flex justify-content-between align-items-center mt-1">
                                <span class="text-success fw-medium">₹<?php echo e(number_format($dashboardData['summary']['authorized_quotations_amount'])); ?></span>
                                <small class="text-muted">Details <i class="fas fa-external-link-alt ms-1"></i></small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card summary-card-clickable" data-summary-type="invoices" style="cursor: pointer;">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="avatar-sm rounded bg-info-subtle">
                                <span class="avatar-title rounded bg-info text-white font-size-20">
                                    <i class="fas fa-receipt"></i>
                                </span>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-muted mb-1">Total Invoices</p>
                            <h4 class="mb-0"><?php echo e(number_format($dashboardData['summary']['total_invoices'])); ?></h4>
                            <div class="d-flex justify-content-between align-items-center mt-1">
                                <span class="text-info fw-medium">₹<?php echo e(number_format($dashboardData['summary']['total_invoiced_amount'])); ?></span>
                                <small class="text-muted">Details <i class="fas fa-external-link-alt ms-1"></i></small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Financial Summary Cards -->
    <div class="row mb-4">
        <div class="col-xl-4 col-md-6">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title mb-0" style="color: rgba(255,255,255,0.9);">Work Progress Status</h5>
                        <i class="fas fa-tasks fa-lg" style="color: rgba(255,255,255,0.7);"></i>
                    </div>
                    <div class="row text-center g-2">
                        <div class="col-4 summary-card-clickable" data-summary-type="work_status_started" style="cursor: pointer;">
                            <div class="p-2 rounded" style="background: rgba(255,255,255,0.15);">
                                <div class="h4 mb-0 fw-bold"><?php echo e($dashboardData['summary']['work_timeline_stats']['started']); ?></div>
                                <div class="small" style="font-size: 0.75rem;">Started</div>
                            </div>
                        </div>
                        <div class="col-4 summary-card-clickable" data-summary-type="work_status_in_progress" style="cursor: pointer;">
                            <div class="p-2 rounded" style="background: rgba(255,255,255,0.15);">
                                <div class="h4 mb-0 fw-bold"><?php echo e($dashboardData['summary']['work_timeline_stats']['in_progress']); ?></div>
                                <div class="small" style="font-size: 0.75rem;">In Progress</div>
                            </div>
                        </div>
                        <div class="col-4 summary-card-clickable" data-summary-type="work_status_completed" style="cursor: pointer;">
                            <div class="p-2 rounded" style="background: rgba(255,255,255,0.15);">
                                <div class="h4 mb-0 fw-bold"><?php echo e($dashboardData['summary']['work_timeline_stats']['completed']); ?></div>
                                <div class="small" style="font-size: 0.75rem;">Completed</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-8 col-md-12">
            <div class="row row-cols-1 row-cols-md-3 g-4">
                <div class="col">
                    <div class="card summary-card-clickable h-100" data-summary-type="received_amount" style="cursor: pointer;">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm rounded bg-success-subtle me-3">
                                    <span class="avatar-title rounded bg-success text-white">
                                        <i class="fas fa-check-circle"></i>
                                    </span>
                                </div>
                                <div>
                                    <p class="text-muted mb-1">Received Amount</p>
                                    <h4 class="mb-0">₹<?php echo e(number_format($dashboardData['summary']['total_received_amount'])); ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card summary-card-clickable h-100" data-summary-type="pending_amount" style="cursor: pointer;">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm rounded bg-danger-subtle me-3">
                                    <span class="avatar-title rounded bg-danger text-white">
                                        <i class="fas fa-clock"></i>
                                    </span>
                                </div>
                                <div>
                                    <p class="text-muted mb-1">Pending Amount</p>
                                    <h4 class="mb-0">₹<?php echo e(number_format($dashboardData['summary']['pending_amount'])); ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card summary-card-clickable h-100" data-summary-type="invoiced_amount" style="cursor: pointer;">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm rounded bg-warning-subtle me-3">
                                    <span class="avatar-title rounded bg-warning text-white">
                                        <i class="fas fa-rupee-sign"></i>
                                    </span>
                                </div>
                                <div>
                                    <p class="text-muted mb-1">Invoiced Amount</p>
                                    <h4 class="mb-0">₹<?php echo e(number_format($dashboardData['summary']['total_invoiced_amount'])); ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Purchase Invoice Summary Cards -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-shopping-cart me-2"></i>Purchase Invoice Summary
                    </h5>
                    <div class="d-flex align-items-center">
                        <label for="expenseTypeFilter" class="form-label me-2 mb-0">Filter by:</label>
                        <select class="form-select form-select-sm" id="expenseTypeFilter" style="width: auto; min-width: 150px;">
                            <option value="total" selected>Total</option>
                            <option value="direct">Direct</option>
                            <option value="indirect">Indirect</option>
                        </select>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="card border-primary purchase-card-clickable" data-click-field="invoices" style="cursor: pointer;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <div class="avatar-sm rounded" style="background-color: #e7d2ff;">
                                                <span class="avatar-title rounded text-white font-size-20" style="background-color: #9c27b0;">
                                                    <i class="fas fa-shopping-cart"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <p class="text-muted mb-1" id="invoiceCountLabel">Total Purchase Invoices</p>
                                            <h4 class="mb-0" id="invoiceCount"><?php echo e(number_format($dashboardData['summary']['total_purchase_invoices'])); ?></h4>
                                            <small class="text-muted">Click to view details</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="card border-primary purchase-card-clickable" data-click-field="amount" style="cursor: pointer;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <div class="avatar-sm rounded bg-primary-subtle">
                                                <span class="avatar-title rounded bg-primary text-white font-size-20">
                                                    <i class="fas fa-file-invoice"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <p class="text-muted mb-1" id="amountLabel">Total Purchase Amount</p>
                                            <h4 class="mb-0" id="totalAmount">₹<?php echo e(number_format($dashboardData['summary']['total_purchase_invoice_amount'])); ?></h4>
                                            <small class="text-muted">Click to view details</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="card border-success purchase-card-clickable" data-click-field="paid" style="cursor: pointer;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <div class="avatar-sm rounded bg-success-subtle">
                                                <span class="avatar-title rounded bg-success text-white font-size-20">
                                                    <i class="fas fa-money-bill-wave"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <p class="text-muted mb-1" id="paidLabel">Total Paid Amount</p>
                                            <h4 class="mb-0" id="paidAmount">₹<?php echo e(number_format($dashboardData['summary']['total_purchase_paid_amount'])); ?></h4>
                                            <small class="text-muted">Click to view details</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="card border-warning purchase-card-clickable" data-click-field="pending" style="cursor: pointer;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <div class="avatar-sm rounded bg-warning-subtle">
                                                <span class="avatar-title rounded bg-warning text-white font-size-20">
                                                    <i class="fas fa-exclamation-triangle"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <p class="text-muted mb-1" id="pendingLabel">Total Pending Amount</p>
                                            <h4 class="mb-0" id="pendingAmount">₹<?php echo e(number_format($dashboardData['summary']['total_purchase_pending_amount'])); ?></h4>
                                            <small class="text-muted">Click to view details</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="card border-info purchase-card-clickable" id="consumedProjectsCard" style="cursor: pointer;">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <div class="avatar-sm rounded bg-info-subtle">
                                                <span class="avatar-title rounded bg-info text-white font-size-20">
                                                    <i class="fas fa-project-diagram"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <p class="text-muted mb-1">Consume Project</p>
                                            <h4 class="mb-0"><?php echo e(number_format($dashboardData['summary']['total_consumed_projects_count'] ?? 0)); ?></h4>
                                            <small class="text-muted">Click to view details</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Salary Management Summary Cards -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-money-check-alt me-2"></i>Salary Management Summary
                    </h5>
                    <a href="<?php echo e(route('hr.salary-runs.index')); ?>" class="btn btn-sm btn-primary">
                        <i class="fas fa-external-link-alt me-1"></i>View Salary Runs
                    </a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="card border-info salary-card-clickable" style="cursor: pointer;" onclick="window.location.href='<?php echo e(route('hr.salary-runs.index')); ?>'">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <div class="avatar-sm rounded bg-info-subtle">
                                                <span class="avatar-title rounded bg-info text-white font-size-20">
                                                    <i class="fas fa-calendar-check"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <p class="text-muted mb-1">Total Salary Runs</p>
                                            <h4 class="mb-0"><?php echo e(number_format($dashboardData['summary']['total_salary_runs'])); ?></h4>
                                            <small class="text-muted">Click to view details</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="card border-success salary-card-clickable" style="cursor: pointer;" onclick="window.location.href='<?php echo e(route('hr.employees.salary.index')); ?>'">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <div class="avatar-sm rounded bg-success-subtle">
                                                <span class="avatar-title rounded bg-success text-white font-size-20">
                                                    <i class="fas fa-users"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <p class="text-muted mb-1">Employees with Salary</p>
                                            <h4 class="mb-0"><?php echo e(number_format($dashboardData['summary']['total_employees_with_salary'])); ?></h4>
                                            <small class="text-muted">Click to view details</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="card border-warning salary-card-clickable" style="cursor: pointer;" onclick="window.location.href='<?php echo e(route('hr.salary-runs.index')); ?>'">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <div class="avatar-sm rounded bg-warning-subtle">
                                                <span class="avatar-title rounded bg-warning text-white font-size-20">
                                                    <i class="fas fa-money-bill-wave"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <p class="text-muted mb-1">Total Gross Salary</p>
                                            <h4 class="mb-0">₹<?php echo e(number_format($dashboardData['summary']['total_gross_salary'])); ?></h4>
                                            <small class="text-muted">Click to view details</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-3">
                            <div class="card border-primary salary-card-clickable" style="cursor: pointer;" onclick="window.location.href='<?php echo e(route('hr.salary-runs.index')); ?>'">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0">
                                            <div class="avatar-sm rounded bg-primary-subtle">
                                                <span class="avatar-title rounded bg-primary text-white font-size-20">
                                                    <i class="fas fa-hand-holding-usd"></i>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <p class="text-muted mb-1">Total Net Salary</p>
                                            <h4 class="mb-0">₹<?php echo e(number_format($dashboardData['summary']['total_net_salary'])); ?></h4>
                                            <small class="text-muted">Click to view details</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mb-4">
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Projects by Month</h5>
                </div>
                <div class="card-body">
                    <canvas id="projectsChart" height="300"></canvas>
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Financial Overview</h5>
                </div>
                <div class="card-body">
                    <canvas id="financialChart" height="300"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Employee Work & Daily Reports Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 fw-bold">
                        <i class="fas fa-tasks me-2 text-primary"></i>Employee Work & Daily Reports
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Nav Tabs -->
                    <ul class="nav nav-tabs nav-tabs-custom nav-success mb-4" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="work-tab" data-bs-toggle="tab" data-bs-target="#work-pane" type="button" role="tab" aria-controls="work-pane" aria-selected="true">
                                <i class="fas fa-briefcase me-1"></i> Work Assignments
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="reports-tab" data-bs-toggle="tab" data-bs-target="#reports-pane" type="button" role="tab" aria-controls="reports-pane" aria-selected="false">
                                <i class="fas fa-file-alt me-1"></i> Daily Reports
                            </button>
                        </li>
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content pt-2">
                        <!-- Work Assignments Pane -->
                        <div class="tab-pane fade show active" id="work-pane" role="tabpanel" aria-labelledby="work-tab">
                            <form method="GET" action="<?php echo e(route('admin.dashboard')); ?>" class="row g-2 mb-4 align-items-end">
                                <input type="hidden" name="active_tab" value="work">
                                <div class="col-md-3">
                                    <label class="small text-muted mb-1">Employee</label>
                                    <select name="employee_id" class="form-select form-select-sm">
                                        <option value="">All Employees</option>
                                        <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($emp->user_id); ?>" <?php echo e(request('employee_id') == $emp->user_id ? 'selected' : ''); ?>>
                                                <?php echo e($emp->name); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="small text-muted mb-1">Status</label>
                                    <select name="status" class="form-select form-select-sm">
                                        <option value="">All Status</option>
                                        <option value="assigned" <?php echo e(request('status') == 'assigned' ? 'selected' : ''); ?>>Assigned</option>
                                        <option value="in_progress" <?php echo e(request('status') == 'in_progress' ? 'selected' : ''); ?>>In Progress</option>
                                        <option value="completed" <?php echo e(request('status') == 'completed' ? 'selected' : ''); ?>>Completed</option>
                                        <option value="cancelled" <?php echo e(request('status') == 'cancelled' ? 'selected' : ''); ?>>Cancelled</option>
                                    </select>
                                </div>
                                <div class="col-auto">
                                    <button type="submit" class="btn btn-sm btn-primary">Apply</button>
                                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-sm btn-secondary">Reset</a>
                                </div>
                            </form>

                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Employee</th>
                                            <th>Work Description</th>
                                            <th>Project</th>
                                            <th>Status</th>
                                            <th>Assigned Date</th>
                                            <th>Remarks</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__empty_1 = true; $__currentLoopData = $dashboardData['work_assignments']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $work): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="flex-shrink-0">
                                                            <div class="avatar-xs">
                                                                <span class="avatar-title rounded-circle bg-primary-subtle text-primary">
                                                                    <?php echo e(strtoupper(substr($work->employee->name ?? '?', 0, 1))); ?>

                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="flex-grow-1 ms-2">
                                                            <?php echo e($work->employee->name ?? 'N/A'); ?>

                                                        </div>
                                                    </div>
                                                </td>
                                                <td><?php echo e(Str::limit($work->workItem->item_description ?? 'N/A', 50)); ?></td>
                                                <td><?php echo e($work->workItem->quotationItem->totalQuotation->project->project_name ?? 'N/A'); ?></td>
                                                <td>
                                                    <?php
                                                        $statusClass = [
                                                            'assigned' => 'bg-secondary',
                                                            'in_progress' => 'bg-info',
                                                            'completed' => 'bg-success',
                                                            'cancelled' => 'bg-danger'
                                                        ][$work->status] ?? 'bg-secondary';
                                                    ?>
                                                    <span class="badge <?php echo e($statusClass); ?>">
                                                        <?php echo e(ucwords(str_replace('_', ' ', $work->status))); ?>

                                                    </span>
                                                </td>
                                                <td><?php echo e($work->created_at->format('d M, Y')); ?></td>
                                                <td>
                                                    <small class="text-muted"><?php echo e(Str::limit($work->completion_remarks ?? 'No remarks yet', 40)); ?></small>
                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                            <tr>
                                                <td colspan="6" class="text-center py-4 text-muted">No assignments found.</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Daily Reports Pane -->
                        <div class="tab-pane fade" id="reports-pane" role="tabpanel" aria-labelledby="reports-tab">
                            <form method="GET" action="<?php echo e(route('admin.dashboard')); ?>" class="row g-2 mb-4 align-items-end">
                                <input type="hidden" name="active_tab" value="reports">
                                <div class="col-md-3">
                                    <label class="small text-muted mb-1">Employee</label>
                                    <select name="dr_employee_id" class="form-select form-select-sm">
                                        <option value="">All Employees</option>
                                        <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($emp->user_id); ?>" <?php echo e(request('dr_employee_id') == $emp->user_id ? 'selected' : ''); ?>>
                                                <?php echo e($emp->name); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="small text-muted mb-1">Location</label>
                                    <select name="location_id" class="form-select form-select-sm">
                                        <option value="">All Locations</option>
                                        <?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($loc->id); ?>" <?php echo e(request('location_id') == $loc->id ? 'selected' : ''); ?>>
                                                <?php echo e($loc->name); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="small text-muted mb-1">Report Date</label>
                                    <input type="date" name="report_date" class="form-control form-control-sm" value="<?php echo e(request('report_date')); ?>">
                                </div>
                                <div class="col-auto">
                                    <button type="submit" class="btn btn-sm btn-primary">Apply</button>
                                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn btn-sm btn-secondary">Reset</a>
                                </div>
                            </form>

                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Employee</th>
                                            <th>Location</th>
                                            <th>Date</th>
                                            <th>Report Details</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $__empty_1 = true; $__currentLoopData = $dashboardData['daily_reports']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="flex-grow-1">
                                                            <strong><?php echo e($report->employee->name ?? 'N/A'); ?></strong>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge bg-light text-dark">
                                                        <?php echo e($report->employee->employee->location->name ?? 'N/A'); ?>

                                                    </span>
                                                </td>
                                                <td><?php echo e($report->report_date->format('d M, Y')); ?></td>
                                                <td><?php echo e(Str::limit($report->report_content, 100)); ?></td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#viewAdminDrModal<?php echo e($report->id); ?>">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                            <tr>
                                                <td colspan="5" class="text-center py-4 text-muted">No reports found.</td>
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
    </div>

    <!-- Reports Navigation -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Detailed Reports</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-2">
                            <a href="<?php echo e(route('admin.reports.client-wise')); ?>" class="btn btn-outline-primary w-100">
                                <i class="fas fa-users me-2"></i>Client-wise Reports
                            </a>
                        </div>
                        <div class="col-md-2">
                            <a href="<?php echo e(route('admin.reports.wing-wise')); ?>" class="btn btn-outline-success w-100">
                                <i class="fas fa-building me-2"></i>Wing-wise Reports
                            </a>
                        </div>
                        <div class="col-md-2">
                            <a href="<?php echo e(route('admin.reports.department-wise')); ?>" class="btn btn-outline-info w-100">
                                <i class="fas fa-sitemap me-2"></i>Department-wise Reports
                            </a>
                        </div>
                        <div class="col-md-2">
                            <a href="<?php echo e(route('admin.reports.project-wise')); ?>" class="btn btn-outline-secondary w-100">
                                <i class="fas fa-project-diagram me-2"></i>Project-wise Reports
                            </a>
                        </div>
                        <div class="col-md-2">
                            <a href="<?php echo e(route('admin.reports.post-wise')); ?>" class="btn btn-outline-warning w-100">
                                <i class="fas fa-user-tie me-2"></i>Post-wise Reports
                            </a>
                        </div>
                        <div class="col-md-2">
                            <a href="<?php echo e(route('admin.reports.purchase')); ?>" class="btn btn-outline-danger w-100">
                                <i class="fas fa-shopping-cart me-2"></i>Purchase Reports
                            </a>
                        </div>
                        <div class="col-md-2">
                            <a href="<?php echo e(route('admin.profit-loss')); ?>" class="btn btn-outline-dark w-100">
                                <i class="fas fa-chart-line me-2"></i>Profit & Loss
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Performers -->
    <div class="row">
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Top Clients</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Client</th>
                                    <th>Projects</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $dashboardData['top_performers']['top_clients']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $client): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($client->client); ?></td>
                                    <td><?php echo e($client->total_projects); ?></td>
                                    <td>₹<?php echo e(number_format($client->total_invoiced_amount)); ?></td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Top Wings</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Wing</th>
                                    <th>Projects</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $dashboardData['top_performers']['top_wings']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $wing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($wing->wing_name); ?></td>
                                    <td><?php echo e($wing->total_projects); ?></td>
                                    <td>₹<?php echo e(number_format($wing->total_invoiced_amount)); ?></td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>


<?php $__currentLoopData = $dashboardData['daily_reports']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="modal fade" id="viewAdminDrModal<?php echo e($report->id); ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-file-alt me-2"></i>Daily Report Detail
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p class="text-muted mb-1 small uppercase font-weight-bold">Employee</p>
                            <h6 class="mb-0"><?php echo e($report->employee->name ?? 'N/A'); ?></h6>
                        </div>
                        <div class="col-md-6 text-end">
                            <p class="text-muted mb-1 small uppercase font-weight-bold">Report Date</p>
                            <h6 class="mb-0"><?php echo e($report->report_date->format('l, d F Y')); ?></h6>
                        </div>
                    </div>
                    <div class="mb-0">
                        <p class="text-muted mb-1 small uppercase font-weight-bold">Report Content</p>
                        <div class="p-3 bg-light rounded" style="white-space: pre-line;">
                            <?php echo e($report->report_content); ?>

                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-switch to correct tab if filtering happened
        const urlParams = new URLSearchParams(window.location.search);
        const activeTab = urlParams.get('active_tab');
        if (activeTab === 'reports') {
            const tabEl = document.querySelector('#reports-tab');
            if (tabEl) bootstrap.Tab.getOrCreateInstance(tabEl).show();
        } else if (activeTab === 'work') {
            const tabEl = document.querySelector('#work-tab');
            if (tabEl) bootstrap.Tab.getOrCreateInstance(tabEl).show();
        }
    });
</script>
<?php $__env->stopSection(); ?>

<!-- Project Status Modal -->
<div class="modal fade" id="projectStatusModal" tabindex="-1" aria-labelledby="projectStatusModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="projectStatusModalLabel">
                    <i class="fas fa-project-diagram me-2"></i>Project Status Overview
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Filters Section -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card border-primary">
                            <div class="card-header bg-primary text-white">
                                <h6 class="mb-0">
                                    <i class="fas fa-filter me-2"></i>Filter Projects
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-5">
                                        <label for="modalStateFilter" class="form-label">State</label>
                                        <select class="form-select" id="modalStateFilter">
                                            <option value="">All States</option>
                                        </select>
                                    </div>
                                    <div class="col-md-5">
                                        <label for="modalCityFilter" class="form-label">City</label>
                                        <select class="form-select" id="modalCityFilter">
                                            <option value="">All Cities</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">&nbsp;</label>
                                        <button type="button" class="btn btn-primary w-100" id="applyModalFilters">
                                            <i class="fas fa-search me-1"></i>Filter
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <!-- Running Projects -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header bg-success text-white">
                                <h6 class="mb-0">
                                    <i class="fas fa-play-circle me-2"></i>Running Projects
                                    <span class="badge bg-light text-success ms-2" id="runningCount">0</span>
                                </h6>
                            </div>
                            <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                                <div id="runningProjectsList">
                                    <div class="text-center">
                                        <i class="fas fa-spinner fa-spin"></i> Loading...
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Completed Projects -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <h6 class="mb-0">
                                    <i class="fas fa-check-circle me-2"></i>Completed Projects
                                    <span class="badge bg-light text-primary ms-2" id="completedCount">0</span>
                                </h6>
                            </div>
                            <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                                <div id="completedProjectsList">
                                    <div class="text-center">
                                        <i class="fas fa-spinner fa-spin"></i> Loading...
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Project Quotations and Invoices Modal -->
<div class="modal fade" id="projectQuotationsInvoicesModal" tabindex="-1" aria-labelledby="projectQuotationsInvoicesModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="projectQuotationsInvoicesModalLabel">
                    <i class="fas fa-file-invoice me-2"></i>Project Quotations & Invoices
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="projectQuotationsInvoicesContent">
                    <div class="text-center">
                        <i class="fas fa-spinner fa-spin"></i> Loading project data...
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Project Details Modal -->
<div class="modal fade" id="projectDetailsModal" tabindex="-1" aria-labelledby="projectDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="projectDetailsModalLabel">
                    <i class="fas fa-info-circle me-2"></i>Project Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="projectDetailsContent">
                    <div class="text-center">
                        <i class="fas fa-spinner fa-spin"></i> Loading project details...
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Quotation Print Modal -->
<div class="modal fade" id="quotationPrintModal" tabindex="-1" aria-labelledby="quotationPrintModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="quotationPrintModalLabel">
                    <i class="fas fa-file-alt me-2"></i>Quotation Print View
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div id="quotationPrintContent" style="height: 80vh; overflow-y: auto;">
                    <div class="text-center p-5">
                        <i class="fas fa-spinner fa-spin"></i> Loading quotation...
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" onclick="printQuotation()">
                    <i class="fas fa-print me-1"></i>Print
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Invoice Print Modal -->
<div class="modal fade" id="invoicePrintModal" tabindex="-1" aria-labelledby="invoicePrintModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="invoicePrintModalLabel">
                    <i class="fas fa-file-invoice me-2"></i>Invoice Print View
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div id="invoicePrintContent" style="height: 80vh; overflow-y: auto;">
                    <div class="text-center p-5">
                        <i class="fas fa-spinner fa-spin"></i> Loading invoice...
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" onclick="printInvoice()">
                    <i class="fas fa-print me-1"></i>Print
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- DC Print Modal -->
<div class="modal fade" id="dcPrintModal" tabindex="-1" aria-labelledby="dcPrintModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="dcPrintModalLabel">
                    <i class="fas fa-truck me-2"></i>Delivery Challan Print View
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div id="dcPrintContent" style="height: 80vh; overflow-y: auto;">
                    <div class="text-center p-5">
                        <i class="fas fa-spinner fa-spin"></i> Loading...
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Consumed Projects Modal -->
<div class="modal fade" id="consumedProjectsModal" tabindex="-1" aria-labelledby="consumedProjectsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="consumedProjectsModalLabel">
                    <i class="fas fa-project-diagram me-2"></i>Projects with Item Consumption
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="consumedProjectsContent">
                    <div class="text-center p-5">
                        <i class="fas fa-spinner fa-spin fa-2x"></i>
                        <p class="mt-2">Loading consumed projects...</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Project Consumption Details Modal -->
<div class="modal fade" id="projectConsumptionDetailsModal" tabindex="-1" aria-labelledby="projectConsumptionDetailsModalLabel" aria-hidden="true" style="z-index: 1061;">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="projectConsumptionDetailsModalLabel">
                    <i class="fas fa-info-circle me-2"></i>Project Consumption Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="projectConsumptionDetailsContent">
                    <div class="text-center p-5">
                        <i class="fas fa-spinner fa-spin fa-2x"></i>
                        <p class="mt-2">Loading consumption history...</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- DC Details Modal -->
<div class="modal fade" id="dcDetailsModal" tabindex="-1" aria-labelledby="dcDetailsModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="dcDetailsModalLabel">
                    <i class="fas fa-truck me-2"></i>Delivery Challan Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="dcDetailsContent">
                    <div class="text-center">
                        <i class="fas fa-spinner fa-spin"></i> Loading DC details...
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Purchase Invoice Details Modal -->
<div class="modal fade" id="purchaseInvoiceDetailsModal" tabindex="-1" aria-labelledby="purchaseInvoiceDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="purchaseInvoiceDetailsModalLabel">
                    <i class="fas fa-shopping-cart me-2"></i>Purchase Invoice Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="purchaseInvoiceDetailsContent">
                    <div class="text-center">
                        <i class="fas fa-spinner fa-spin"></i> Loading purchase invoice details...
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Post-wise Purchase & Consumption Modal -->
<div class="modal fade" id="postWisePurchaseModal" tabindex="-1" aria-labelledby="postWisePurchaseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="postWisePurchaseModalLabel">
                    <i class="fas fa-chart-bar me-2"></i>Post-wise Purchase Entry & Consumption
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="postWisePurchaseContent">
                    <div class="text-center p-5">
                        <i class="fas fa-spinner fa-spin"></i> Loading post-wise data...
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Summary Details Modal -->
<div class="modal fade" id="summaryDetailsModal" tabindex="-1" aria-labelledby="summaryDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="summaryDetailsModalLabel">
                    <i class="fas fa-info-circle me-2"></i>Summary Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Filters Section -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card border-primary">
                            <div class="card-header bg-primary text-white">
                                <h6 class="mb-0">
                                    <i class="fas fa-filter me-2"></i>Filter by Location
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-5">
                                        <label for="summaryStateFilter" class="form-label">State</label>
                                        <select class="form-select" id="summaryStateFilter">
                                            <option value="">All States</option>
                                        </select>
                                    </div>
                                    <div class="col-md-5">
                                        <label for="summaryCityFilter" class="form-label">City</label>
                                        <select class="form-select" id="summaryCityFilter">
                                            <option value="">All Cities</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">&nbsp;</label>
                                        <button type="button" class="btn btn-primary w-100" id="applySummaryFilters">
                                            <i class="fas fa-search me-1"></i>Filter
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div id="summaryDetailsContent">
                    <div class="text-center">
                        <i class="fas fa-spinner fa-spin"></i> Loading summary details...
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('styles'); ?>
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
.project-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

.project-item-hover:hover {
    background-color: #e3f2fd;
    cursor: pointer;
    transform: translateY(-3px);
    box-shadow: 0 6px 12px rgba(0,0,0,0.15);
    border-color: #2196f3;
    transition: all 0.3s ease;
}

.project-item-hover {
    transition: all 0.3s ease;
    cursor: pointer;
}

.project-item-hover:hover h6 {
    color: #1976d2 !important;
}

.project-item-hover:hover .badge {
    transform: scale(1.05);
}

.quotation-link {
    color: #0d6efd !important;
    cursor: pointer;
    transition: all 0.3s ease;
}

.quotation-link:hover {
    color: #0a58ca !important;
    text-decoration: underline !important;
    transform: scale(1.02);
}

.invoice-link {
    color: #0dcaf0 !important;
    cursor: pointer;
    transition: all 0.3s ease;
}

.invoice-link:hover {
    color: #0aa2c0 !important;
    text-decoration: underline !important;
    transform: scale(1.02);
}

.dc-details-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    background-color: #fff3cd !important;
}

.dc-details-card:hover h5 {
    color: #856404 !important;
}

.dc-details-card:hover strong {
    color: #856404 !important;
}

.purchase-card-clickable {
    transition: all 0.3s ease;
}

.purchase-card-clickable:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 12px rgba(0,0,0,0.15);
    border-color: #2196f3 !important;
}

.purchase-card-clickable:hover h4 {
    color: #1976d2 !important;
}

.summary-card-clickable {
    transition: all 0.3s ease;
}

.summary-card-clickable:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 12px rgba(0,0,0,0.15);
    border-color: #0d6efd !important;
}

.summary-card-clickable:hover h4 {
    color: #0d6efd !important;
}

/* Quotation Print Modal Styles */
#quotationPrintModal .modal-dialog {
    max-width: 95%;
    height: 90vh;
}

#quotationPrintModal .modal-content {
    height: 100%;
}

#quotationPrintModal .modal-body {
    padding: 0;
    height: calc(100% - 120px);
}

#quotationPrintContent iframe {
    width: 100%;
    height: 100%;
    border: none;
}

/* Z-index fix for Quotation Print Modal - should appear above Summary Details Modal */
#quotationPrintModal {
    z-index: 1070 !important;
}

#quotationPrintModal.show {
    z-index: 1070 !important;
}

/* Invoice Print Modal Styles */
#invoicePrintModal .modal-dialog {
    max-width: 95%;
    height: 90vh;
}

#invoicePrintModal .modal-content {
    height: 100%;
}

#invoicePrintModal .modal-body {
    padding: 0;
    height: calc(100% - 120px);
}

#invoicePrintContent iframe {
    width: 100%;
    height: 100%;
    border: none;
}

/* Z-index fix for Invoice Print Modal - should appear above Summary Details Modal */
#invoicePrintModal {
    z-index: 1070 !important;
}

#invoicePrintModal.show {
    z-index: 1070 !important;
}

/* DC Print Modal Styles */
#dcPrintModal .modal-dialog {
    max-width: 95%;
    height: 90vh;
}

#dcPrintModal .modal-content {
    height: 100%;
}

#dcPrintModal .modal-body {
    padding: 0;
    height: calc(100% - 120px);
}

#dcPrintContent iframe {
    width: 100%;
    height: 100%;
    border: none;
}

/* Z-index fix for nested modals - DC Print Modal should appear above DC Details Modal */
#dcPrintModal {
    z-index: 1070 !important;
}

#dcPrintModal.show {
    z-index: 1070 !important;
}

/* Ensure DC Print Modal backdrop appears above DC Details Modal */
body.modal-open .modal-backdrop.show ~ .modal-backdrop.show {
    z-index: 1060 !important;
}

/* When DC Print Modal is open, ensure its backdrop is on top */
#dcPrintModal.show ~ .modal-backdrop.show,
.modal-backdrop.show:last-of-type {
    z-index: 1060 !important;
}

/* DC Details Modal z-index - should appear above Project Quotations Modal */
#dcDetailsModal {
    z-index: 1060 !important;
}

#dcDetailsModal.show {
    z-index: 1060 !important;
}

/* Ensure DC Details Modal backdrop appears above Project Quotations Modal */
#dcDetailsModal.show ~ .modal-backdrop.show,
body.modal-open .modal-backdrop.show:last-of-type {
    z-index: 1059 !important;
}

/* Summary Details Modal z-index */
#summaryDetailsModal {
    z-index: 1050 !important;
}

#summaryDetailsModal.show {
    z-index: 1050 !important;
}

/* Project Status Modal z-index */
#projectStatusModal {
    z-index: 1040 !important;
}

#projectStatusModal.show {
    z-index: 1040 !important;
}

/* Project Quotations and Invoices Modal z-index - should appear above Project Status Modal */
#projectQuotationsInvoicesModal {
    z-index: 1055 !important;
}

#projectQuotationsInvoicesModal.show {
    z-index: 1055 !important;
}

/* Ensure Project Quotations Modal backdrop appears above Project Status Modal */
#projectQuotationsInvoicesModal.show ~ .modal-backdrop.show,
body.modal-open .modal-backdrop.show:last-of-type {
    z-index: 1054 !important;
}
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Global modal cleanup function - call this whenever a modal closes
function cleanupModalBackdrops() {
    // Remove all backdrops except the active one
    const backdrops = document.querySelectorAll('.modal-backdrop');
    const openModals = document.querySelectorAll('.modal.show');
    
    // If no modals are open, remove all backdrops and restore body
    if (openModals.length === 0) {
        backdrops.forEach(function(backdrop) {
            backdrop.remove();
        });
        document.body.classList.remove('modal-open');
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
    } else {
        // Keep only one backdrop for the active modal
        if (backdrops.length > 1) {
            for (let i = 0; i < backdrops.length - 1; i++) {
                backdrops[i].remove();
            }
        }
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // Purchase Invoice Expense Type Data
    const purchaseInvoiceData = {
        total: {
            invoices: <?php echo e($dashboardData['summary']['total_purchase_invoices']); ?>,
            amount: <?php echo e($dashboardData['summary']['total_purchase_invoice_amount']); ?>,
            paid: <?php echo e($dashboardData['summary']['total_purchase_paid_amount']); ?>,
            pending: <?php echo e($dashboardData['summary']['total_purchase_pending_amount']); ?>,
            labels: {
                count: 'Total Purchase Invoices',
                amount: 'Total Purchase Amount',
                paid: 'Total Paid Amount',
                pending: 'Total Pending Amount'
            }
        },
        direct: {
            invoices: <?php echo e($dashboardData['summary']['direct_expense_count']); ?>,
            amount: <?php echo e($dashboardData['summary']['direct_expense_amount']); ?>,
            paid: <?php echo e($dashboardData['summary']['direct_expense_paid']); ?>,
            pending: <?php echo e($dashboardData['summary']['direct_expense_pending']); ?>,
            labels: {
                count: 'Direct Expense Invoices',
                amount: 'Direct Expense Amount',
                paid: 'Direct Expense Paid',
                pending: 'Direct Expense Pending'
            }
        },
        indirect: {
            invoices: <?php echo e($dashboardData['summary']['indirect_expense_count']); ?>,
            amount: <?php echo e($dashboardData['summary']['indirect_expense_amount']); ?>,
            paid: <?php echo e($dashboardData['summary']['indirect_expense_paid']); ?>,
            pending: <?php echo e($dashboardData['summary']['indirect_expense_pending']); ?>,
            labels: {
                count: 'Indirect Expense Invoices',
                amount: 'Indirect Expense Amount',
                paid: 'Indirect Expense Paid',
                pending: 'Indirect Expense Pending'
            }
        }
    };

    // Function to format number with Indian locale
    function formatNumber(num) {
        return new Intl.NumberFormat('en-IN').format(num);
    }

    // Function to update purchase invoice cards based on selected expense type
    function updatePurchaseInvoiceCards(expenseType) {
        const data = purchaseInvoiceData[expenseType];
        
        // Update invoice count
        document.getElementById('invoiceCount').textContent = formatNumber(data.invoices);
        
        // Update labels
        document.getElementById('invoiceCountLabel').textContent = data.labels.count;
        document.getElementById('amountLabel').textContent = data.labels.amount;
        document.getElementById('paidLabel').textContent = data.labels.paid;
        document.getElementById('pendingLabel').textContent = data.labels.pending;
        
        // Update amounts
        document.getElementById('totalAmount').textContent = '₹' + formatNumber(data.amount);
        document.getElementById('paidAmount').textContent = '₹' + formatNumber(data.paid);
        document.getElementById('pendingAmount').textContent = '₹' + formatNumber(data.pending);
    }

    // Handle expense type filter change
    const expenseTypeFilter = document.getElementById('expenseTypeFilter');
    if (expenseTypeFilter) {
        expenseTypeFilter.addEventListener('change', function() {
            const selectedType = this.value;
            updatePurchaseInvoiceCards(selectedType);
        });
    }

    // Add click event listeners to purchase invoice cards
    document.querySelectorAll('.purchase-card-clickable').forEach(function(card) {
        card.addEventListener('click', function() {
            const fieldType = this.getAttribute('data-click-field');
            console.log('Card clicked, field type:', fieldType);
            if (fieldType) {
                openPurchaseInvoiceModal(fieldType);
            }
        });
    });


    // Add click handlers for summary cards (excluding total projects)
    document.querySelectorAll('.summary-card-clickable').forEach(function(card) {
        card.addEventListener('click', function() {
            const summaryType = this.getAttribute('data-summary-type');
            console.log('Summary card clicked:', summaryType);
            if (summaryType) {
                openSummaryDetailsModal(summaryType);
            }
        });
    });

    // Projects Chart
    const projectsCtx = document.getElementById('projectsChart').getContext('2d');
    const projectsData = <?php echo json_encode($dashboardData['chart_data']['projects_by_month'], 15, 512) ?>;
    
    const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 
                       'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    
    const projectsChart = new Chart(projectsCtx, {
        type: 'line',
        data: {
            labels: projectsData.map(item => monthNames[item.month - 1]),
            datasets: [{
                label: 'Projects',
                data: projectsData.map(item => item.count),
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Financial Chart
    const financialCtx = document.getElementById('financialChart').getContext('2d');
    const financialChart = new Chart(financialCtx, {
        type: 'doughnut',
        data: {
            labels: ['Quoted', 'Invoiced', 'Received', 'Pending'],
            datasets: [{
                data: [
                    <?php echo e($dashboardData['summary']['total_quoted_amount']); ?>,
                    <?php echo e($dashboardData['summary']['total_invoiced_amount']); ?>,
                    <?php echo e($dashboardData['summary']['total_received_amount']); ?>,
                    <?php echo e($dashboardData['summary']['pending_amount']); ?>

                ],
                backgroundColor: [
                    'rgba(54, 162, 235, 0.8)',
                    'rgba(255, 206, 86, 0.8)',
                    'rgba(75, 192, 192, 0.8)',
                    'rgba(255, 99, 132, 0.8)'
                ],
                borderColor: [
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(255, 99, 132, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                }
            }
        }
    });

    // Project Status Modal Functionality
    $('#totalProjectsCard').click(function() {
        showProjectStatusModal();
    });

    function showProjectStatusModal() {
        $('#projectStatusModal').modal('show');
        loadFilterOptions();
        loadProjectStatusData();
    }

    // Load state and city filter options
    window.loadFilterOptions = function() {
        $.ajax({
            url: '<?php echo e(route("admin.get-location-filters")); ?>',
            method: 'GET',
            success: function(response) {
                // Populate state dropdown for Project Status Modal
                let stateOptions = '<option value="">All States</option>';
                response.states.forEach(function(state) {
                    stateOptions += `<option value="${state}">${state}</option>`;
                });
                $('#modalStateFilter').html(stateOptions);
                $('#summaryStateFilter').html(stateOptions);

                // Initialize city dropdowns as empty (will be populated when state is selected)
                $('#modalCityFilter').html('<option value="">All Cities</option>');
                $('#summaryCityFilter').html('<option value="">All Cities</option>');
                
                // Initialize Select2 on city dropdowns for searchable functionality
                $('#modalCityFilter').select2({
                    placeholder: 'All Cities',
                    allowClear: true,
                    width: '100%'
                });
                
                $('#summaryCityFilter').select2({
                    placeholder: 'All Cities',
                    allowClear: true,
                    width: '100%'
                });
            },
            error: function(xhr) {
                console.error('Error loading filter options:', xhr);
            }
        });
    }

    // Load cities by state for Project Status Modal
    $('#modalStateFilter').on('change', function() {
        const stateName = $(this).val();
        const citySelect = $('#modalCityFilter');
        
        // Clear and disable city dropdown
        citySelect.empty().append('<option value="">All Cities</option>');
        citySelect.val('').trigger('change');
        
        if (stateName) {
            $.ajax({
                url: '<?php echo e(route("admin.get-cities-by-state")); ?>',
                method: 'GET',
                data: { state_name: stateName },
                success: function(cities) {
                    citySelect.empty().append('<option value="">All Cities</option>');
                    
                    if (cities && cities.length > 0) {
                        cities.forEach(function(city) {
                            citySelect.append(
                                $('<option></option>')
                                    .attr('value', city.city_name)
                                    .text(city.city_name)
                            );
                        });
                    }
                    
                    citySelect.trigger('change');
                },
                error: function(xhr) {
                    console.error('Error loading cities:', xhr);
                    citySelect.empty().append('<option value="">Error loading cities</option>');
                }
            });
        }
    });

    // Load cities by state for Summary Details Modal
    $('#summaryStateFilter').on('change', function() {
        const stateName = $(this).val();
        const citySelect = $('#summaryCityFilter');
        
        // Clear and disable city dropdown
        citySelect.empty().append('<option value="">All Cities</option>');
        citySelect.val('').trigger('change');
        
        if (stateName) {
            $.ajax({
                url: '<?php echo e(route("admin.get-cities-by-state")); ?>',
                method: 'GET',
                data: { state_name: stateName },
                success: function(cities) {
                    citySelect.empty().append('<option value="">All Cities</option>');
                    
                    if (cities && cities.length > 0) {
                        cities.forEach(function(city) {
                            citySelect.append(
                                $('<option></option>')
                                    .attr('value', city.city_name)
                                    .text(city.city_name)
                            );
                        });
                    }
                    
                    citySelect.trigger('change');
                },
                error: function(xhr) {
                    console.error('Error loading cities:', xhr);
                    citySelect.empty().append('<option value="">Error loading cities</option>');
                }
            });
        }
    });

    // Apply modal filters for Project Status Modal
    $('#applyModalFilters').click(function() {
        loadProjectStatusData();
    });

    // Apply filters for Summary Details Modal
    window.currentSummaryType = null;
    $('#applySummaryFilters').click(function() {
        if (window.currentSummaryType) {
            loadSummaryDetails(window.currentSummaryType);
        }
    });

    function loadProjectStatusData() {
        const filters = {
            financial_year: $('#financial_year').val(),
            date_from: $('#date_from').val(),
            date_to: $('#date_to').val(),
            state: $('#modalStateFilter').val(),
            city: $('#modalCityFilter').val()
        };

        $.ajax({
            url: '<?php echo e(route("admin.project-status-data")); ?>',
            method: 'GET',
            data: filters,
            success: function(response) {
                displayProjectStatus(response);
            },
            error: function(xhr) {
                console.error('Error loading project status:', xhr);
                let errorMessage = 'Error loading data';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                $('#runningProjectsList').html(`<div class="text-center text-danger">${errorMessage}</div>`);
                $('#completedProjectsList').html(`<div class="text-center text-danger">${errorMessage}</div>`);
            }
        });
    }

    function displayProjectStatus(data) {
        // Update counts
        $('#runningCount').text(data.running_count);
        $('#completedCount').text(data.completed_count);

        // Display running projects
        let runningHtml = '';
        if (data.running.length > 0) {
            data.running.forEach(function(project) {
                runningHtml += `
                    <div class="project-item mb-3 p-3 border rounded project-item-hover" onclick="showProjectQuotationsInvoices('${project.project_no}')" title="Click to view quotations and invoices">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="mb-1 text-primary">${project.project_no}</h6>
                                <p class="mb-1 fw-bold">${project.project_name || 'N/A'}</p>
                                <small class="text-muted">Client: ${project.client || 'N/A'}</small>
                                <br>
                                <small class="text-muted">
                                    <i class="fas fa-building me-1"></i>${project.wing_name || 'N/A'} | 
                                    <i class="fas fa-sitemap me-1"></i>${project.department_name || 'N/A'} | 
                                    <i class="fas fa-user-tie me-1"></i>${project.post_name || 'N/A'}
                                </small>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-success">Running</span>
                                <br>
                                <small class="text-muted">₹${formatNumber(project.project_value || 0)}</small>
                            </div>
                        </div>
                    </div>
                `;
            });
        } else {
            runningHtml = '<div class="text-center text-muted">No running projects found</div>';
        }
        $('#runningProjectsList').html(runningHtml);

        // Display completed projects
        let completedHtml = '';
        if (data.completed.length > 0) {
            data.completed.forEach(function(project) {
                completedHtml += `
                    <div class="project-item mb-3 p-3 border rounded project-item-hover" onclick="showProjectQuotationsInvoices('${project.project_no}')" title="Click to view quotations and invoices">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="mb-1 text-primary">${project.project_no}</h6>
                                <p class="mb-1 fw-bold">${project.project_name || 'N/A'}</p>
                                <small class="text-muted">Client: ${project.client || 'N/A'}</small>
                                <br>
                                <small class="text-muted">
                                    <i class="fas fa-building me-1"></i>${project.wing_name || 'N/A'} | 
                                    <i class="fas fa-sitemap me-1"></i>${project.department_name || 'N/A'} | 
                                    <i class="fas fa-user-tie me-1"></i>${project.post_name || 'N/A'}
                                </small>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-primary">Completed</span>
                                <br>
                                <small class="text-muted">₹${formatNumber(project.project_value || 0)}</small>
                            </div>
                        </div>
                    </div>
                `;
            });
        } else {
            completedHtml = '<div class="text-center text-muted">No completed projects found</div>';
        }
        $('#completedProjectsList').html(completedHtml);
    }

    function showProjectDetails(projectNo) {
        $('#projectDetailsModal').modal('show');
        loadProjectDetails(projectNo);
    }

    function loadProjectDetails(projectNo) {
        const filters = {
            financial_year: $('#financial_year').val(),
            date_from: $('#date_from').val(),
            date_to: $('#date_to').val()
        };

        $.ajax({
            url: `<?php echo e(route("admin.project-details", ":projectNo")); ?>`.replace(':projectNo', projectNo),
            method: 'GET',
            data: filters,
            success: function(response) {
                displayProjectDetails(response);
            },
            error: function(xhr) {
                console.error('Error loading project details:', xhr);
                $('#projectDetailsContent').html('<div class="text-center text-danger">Error loading project details</div>');
            }
        });
    }

    function displayProjectDetails(data) {
        const project = data.project;
        const detailsHtml = `
            <div class="row">
                <div class="col-md-6">
                    <h6 class="text-primary mb-3">Project Information</h6>
                    <table class="table table-sm">
                        <tr>
                            <td><strong>Project No:</strong></td>
                            <td>${project.project_no}</td>
                        </tr>
                        <tr>
                            <td><strong>Project Name:</strong></td>
                            <td>${project.project_name || 'N/A'}</td>
                        </tr>
                        <tr>
                            <td><strong>Client:</strong></td>
                            <td>${project.client || 'N/A'}</td>
                        </tr>
                        <tr>
                            <td><strong>GST:</strong></td>
                            <td>${project.gst || 'N/A'}</td>
                        </tr>
                        <tr>
                            <td><strong>Wing:</strong></td>
                            <td>${project.wing_name || 'N/A'}</td>
                        </tr>
                        <tr>
                            <td><strong>Department:</strong></td>
                            <td>${project.department_name || 'N/A'}</td>
                        </tr>
                        <tr>
                            <td><strong>Post:</strong></td>
                            <td>${project.post_name || 'N/A'}</td>
                        </tr>
                        <tr>
                            <td><strong>Start Date:</strong></td>
                            <td>${project.start_date ? formatDate(project.start_date) : 'N/A'}</td>
                        </tr>
                        <tr>
                            <td><strong>End Date:</strong></td>
                            <td>${project.end_date ? formatDate(project.end_date) : 'N/A'}</td>
                        </tr>
                        <tr>
                            <td><strong>Project Value:</strong></td>
                            <td>₹${formatNumber(project.project_value || 0)}</td>
                        </tr>
                        <tr>
                            <td><strong>Status:</strong></td>
                            <td><span class="badge ${project.status == 1 ? 'bg-primary' : 'bg-success'}">${project.status == 1 ? 'Completed' : 'Running'}</span></td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h6 class="text-success mb-3">Financial Metrics</h6>
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h5 class="text-primary">${data.total_quotations}</h5>
                                    <small class="text-muted">Total Quotations</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h5 class="text-info">${data.total_invoices}</h5>
                                    <small class="text-muted">Total Invoices</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h5 class="text-warning">₹${formatNumber(data.quoted_amount)}</h5>
                                    <small class="text-muted">Quoted Amount</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h5 class="text-info">₹${formatNumber(data.invoiced_amount)}</h5>
                                    <small class="text-muted">Invoiced Amount</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h5 class="text-success">₹${formatNumber(data.received_amount)}</h5>
                                    <small class="text-muted">Received Amount</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <h5 class="text-danger">₹${formatNumber(data.pending_amount)}</h5>
                                    <small class="text-muted">Pending Amount</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
        $('#projectDetailsContent').html(detailsHtml);
    }

    function formatNumber(num) {
        return new Intl.NumberFormat('en-IN').format(num);
    }

    function formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('en-IN');
    }

    // Test function for modal
    function testModal() {
        alert('Modal is working!');
        $('#projectQuotationsInvoicesContent').html('<div class="text-center text-success"><h5>Modal Test Successful!</h5><p>This confirms the modal is working properly.</p></div>');
    }

    // Handle nested modal z-index - ensure DC Print Modal appears above DC Details Modal
    $('#dcPrintModal').on('show.bs.modal', function() {
        // Set high z-index for DC Print Modal
        $(this).css('z-index', '1070');
        
        // Adjust backdrop z-index after a short delay to ensure it's created
        setTimeout(function() {
            const backdrops = document.querySelectorAll('.modal-backdrop');
            if (backdrops.length > 1) {
                // Set the last backdrop (for DC print modal) to highest z-index
                backdrops[backdrops.length - 1].style.zIndex = '1060';
            }
        }, 10);
    });

    // Also handle when modal is shown (for Bootstrap 5 compatibility)
    const dcPrintModalElement = document.getElementById('dcPrintModal');
    if (dcPrintModalElement) {
        dcPrintModalElement.addEventListener('shown.bs.modal', function() {
            this.style.zIndex = '1070';
            // Ensure backdrop is on top
            setTimeout(function() {
                const backdrops = document.querySelectorAll('.modal-backdrop');
                if (backdrops.length > 1) {
                    backdrops[backdrops.length - 1].style.zIndex = '1060';
                }
            }, 10);
        });
    }

    // Handle nested modal z-index - ensure Quotation Print Modal appears above Summary Details Modal
    $('#quotationPrintModal').on('show.bs.modal', function() {
        $(this).css('z-index', '1070');
        setTimeout(function() {
            const backdrops = document.querySelectorAll('.modal-backdrop');
            if (backdrops.length > 1) {
                backdrops[backdrops.length - 1].style.zIndex = '1060';
            }
        }, 10);
    });

    const quotationPrintModalElement = document.getElementById('quotationPrintModal');
    if (quotationPrintModalElement) {
        quotationPrintModalElement.addEventListener('shown.bs.modal', function() {
            this.style.zIndex = '1070';
            setTimeout(function() {
                const backdrops = document.querySelectorAll('.modal-backdrop');
                if (backdrops.length > 1) {
                    backdrops[backdrops.length - 1].style.zIndex = '1060';
                }
            }, 10);
        });
    }

    // Handle nested modal z-index - ensure Invoice Print Modal appears above Summary Details Modal
    $('#invoicePrintModal').on('show.bs.modal', function() {
        $(this).css('z-index', '1070');
        setTimeout(function() {
            const backdrops = document.querySelectorAll('.modal-backdrop');
            if (backdrops.length > 1) {
                backdrops[backdrops.length - 1].style.zIndex = '1060';
            }
        }, 10);
    });

    const invoicePrintModalElement = document.getElementById('invoicePrintModal');
    if (invoicePrintModalElement) {
        invoicePrintModalElement.addEventListener('shown.bs.modal', function() {
            this.style.zIndex = '1070';
            setTimeout(function() {
                const backdrops = document.querySelectorAll('.modal-backdrop');
                if (backdrops.length > 1) {
                    backdrops[backdrops.length - 1].style.zIndex = '1060';
                }
            }, 10);
        });
    }

    // Fix: Clean up modal backdrops and body classes when modals are hidden
    // This prevents screen freeze issues
    const allModals = document.querySelectorAll('.modal');
    allModals.forEach(function(modal) {
        // Bootstrap 5 event
        modal.addEventListener('hidden.bs.modal', function() {
            setTimeout(cleanupModalBackdrops, 100);
        });
        
        // Bootstrap 4/jQuery fallback
        if (typeof $ !== 'undefined' && $.fn.modal) {
            $(modal).on('hidden.bs.modal', function() {
                setTimeout(cleanupModalBackdrops, 100);
            });
        }

        // Also handle when modal starts hiding
        modal.addEventListener('hide.bs.modal', function() {
            // Prevent multiple backdrops
            const backdrops = document.querySelectorAll('.modal-backdrop');
            if (backdrops.length > 1) {
                for (let i = 0; i < backdrops.length - 1; i++) {
                    backdrops[i].remove();
                }
            }
        });
    });

    // Also clean up on page unload
    window.addEventListener('beforeunload', function() {
        cleanupModalBackdrops();
    });

    // Fix: Ensure click events work on modal content and backdrop
    document.addEventListener('click', function(e) {
        // If clicking on a backdrop, close the topmost modal
        if (e.target.classList.contains('modal-backdrop')) {
            const openModals = document.querySelectorAll('.modal.show');
            if (openModals.length > 0) {
                const topModal = openModals[openModals.length - 1];
                // Don't close if it's a modal with static backdrop (should only close via close button)
                if (topModal.id === 'projectQuotationsInvoicesModal' || topModal.id === 'dcDetailsModal') {
                    e.stopPropagation();
                    return;
                }
                if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                    const modalInstance = bootstrap.Modal.getInstance(topModal);
                    if (modalInstance) {
                        modalInstance.hide();
                    }
                } else if (typeof $ !== 'undefined' && $.fn.modal) {
                    $(topModal).modal('hide');
                }
            }
            e.stopPropagation();
        }
    }, true);

    // Handle Project Quotations Modal z-index and backdrop when shown
    $('#projectQuotationsInvoicesModal').on('show.bs.modal', function() {
        $(this).css('z-index', '1055');
        setTimeout(function() {
            const backdrops = document.querySelectorAll('.modal-backdrop');
            if (backdrops.length > 1) {
                backdrops[backdrops.length - 1].style.zIndex = '1054';
            }
        }, 10);
    });

    // Also handle when modal is shown (for Bootstrap 5 compatibility)
    const projectQuotationsModalElement = document.getElementById('projectQuotationsInvoicesModal');
    if (projectQuotationsModalElement) {
        projectQuotationsModalElement.addEventListener('shown.bs.modal', function() {
            this.style.zIndex = '1055';
            // Ensure backdrop is on top
            setTimeout(function() {
                const backdrops = document.querySelectorAll('.modal-backdrop');
                if (backdrops.length > 1) {
                    backdrops[backdrops.length - 1].style.zIndex = '1054';
                }
            }, 10);
        });
    }

    // Handle DC Details Modal z-index and backdrop when shown
    $('#dcDetailsModal').on('show.bs.modal', function() {
        $(this).css('z-index', '1060');
        setTimeout(function() {
            const backdrops = document.querySelectorAll('.modal-backdrop');
            if (backdrops.length > 1) {
                backdrops[backdrops.length - 1].style.zIndex = '1059';
            }
        }, 10);
    });

    // Also handle when DC Details modal is shown (for Bootstrap 5 compatibility)
    const dcDetailsModalElement = document.getElementById('dcDetailsModal');
    if (dcDetailsModalElement) {
        dcDetailsModalElement.addEventListener('shown.bs.modal', function() {
            this.style.zIndex = '1060';
            // Ensure backdrop is on top
            setTimeout(function() {
                const backdrops = document.querySelectorAll('.modal-backdrop');
                if (backdrops.length > 1) {
                    backdrops[backdrops.length - 1].style.zIndex = '1059';
                }
            }, 10);
        });
    }

    // Fix: Prevent body scroll lock when modals are open
    const observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
                const openModals = document.querySelectorAll('.modal.show');
                if (openModals.length === 0 && document.body.classList.contains('modal-open')) {
                    // Clean up if no modals are open but body still has modal-open class
                    cleanupModalBackdrops();
                }
            }
        });
    });

    // Observe body for class changes
    observer.observe(document.body, {
        attributes: true,
        attributeFilter: ['class']
    });
});

// Global functions for onclick handlers
function showProjectQuotationsInvoices(projectNo) {
    console.log('Opening quotations/invoices modal for project:', projectNo);
    
    // Ensure proper z-index for nested modals
    const quotationsModal = document.getElementById('projectQuotationsInvoicesModal');
    if (quotationsModal) {
        quotationsModal.style.zIndex = '1055';
    }
    
    // Show modal using jQuery or Bootstrap
    if (typeof $ !== 'undefined' && $.fn.modal) {
        // Remove any existing modal instance to avoid conflicts
        const existingModal = $('#projectQuotationsInvoicesModal').data('bs.modal');
        if (existingModal) {
            existingModal.dispose();
        }
        
        $('#projectQuotationsInvoicesModal').modal({
            backdrop: 'static', // Prevent closing when clicking backdrop
            keyboard: false // Prevent closing with ESC key
        });
        $('#projectQuotationsInvoicesModal').modal('show');
    } else if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        // Get or create modal instance
        let modal = bootstrap.Modal.getInstance(quotationsModal);
        if (!modal) {
            modal = new bootstrap.Modal(quotationsModal, {
                backdrop: 'static',
                keyboard: false
            });
        }
        modal.show();
    }
    
    // Ensure backdrop has proper z-index after modal is shown
    setTimeout(function() {
        const backdrops = document.querySelectorAll('.modal-backdrop');
        if (backdrops.length > 1) {
            // Set the last backdrop (for quotations modal) to highest z-index
            backdrops[backdrops.length - 1].style.zIndex = '1054';
        }
    }, 150);
    
    loadProjectQuotationsInvoices(projectNo);
}

function loadProjectQuotationsInvoices(projectNo) {
    console.log('Loading quotations/invoices for project:', projectNo);
    const filters = {
        financial_year: $('#financial_year').val(),
        date_from: $('#date_from').val(),
        date_to: $('#date_to').val()
    };

    const url = `<?php echo e(route("admin.project-quotations-invoices", ":projectNo")); ?>`.replace(':projectNo', projectNo);
    console.log('AJAX URL:', url);
    console.log('Filters:', filters);

    $.ajax({
        url: url,
        method: 'GET',
        data: filters,
        success: function(response) {
            console.log('Success response:', response);
            displayProjectQuotationsInvoices(response);
        },
        error: function(xhr) {
            console.error('Error loading project quotations and invoices:', xhr);
            console.error('Response text:', xhr.responseText);
            $('#projectQuotationsInvoicesContent').html('<div class="text-center text-danger">Error loading project data: ' + (xhr.responseJSON?.message || 'Unknown error') + '</div>');
        }
    });
}

function displayProjectQuotationsInvoices(data) {
    const totals = data.totals;
    const quotations = data.quotations;
    const invoices = data.invoices;
    const payments = data.payments;

    const contentHtml = `
        <div class="row mb-4">
            <div class="col-12">
                <h4 class="text-primary mb-3">Project: ${data.project_no}</h4>
                
                <!-- Summary Cards -->
                <div class="row g-3 mb-4">
                    <div class="col-md-2">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h5 class="text-primary">${totals.quotations_count}</h5>
                                <small class="text-muted">Total Quotations</small>
                                <br>
                                <strong class="text-success">₹${formatNumber(totals.total_quoted_amount)}</strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h5 class="text-info">${totals.invoices_count}</h5>
                                <small class="text-muted">Total Invoices</small>
                                <br>
                                <strong class="text-info">₹${formatNumber(totals.total_invoiced_amount)}</strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h5 class="text-success">${totals.payments_count}</h5>
                                <small class="text-muted">Total Payments</small>
                                <br>
                                <strong class="text-success">₹${formatNumber(totals.total_received_amount)}</strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card bg-light dc-details-card" style="cursor: pointer;" onclick="showProjectDcDetails('${data.project_no}')" title="Click to view DC details">
                            <div class="card-body text-center">
                                <h5 class="text-warning">${totals.dc_count || 0}</h5>
                                <small class="text-muted">Total DC Created</small>
                                <br>
                                <strong class="text-warning">Delivery Challans</strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card bg-light">
                            <div class="card-body text-center">
                                <h5 class="text-danger">Pending</h5>
                                <small class="text-muted">Outstanding</small>
                                <br>
                                <strong class="text-danger">₹${formatNumber(totals.pending_amount)}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Quotations Section -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0">
                            <i class="fas fa-file-alt me-2"></i>Quotations (${quotations.length})
                        </h6>
                    </div>
                    <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                        ${quotations.length > 0 ? quotations.map(quote => `
                            <div class="border-bottom pb-2 mb-2">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1 text-primary">
                                            <a href="#" onclick="openQuotationPrint('${quote.quotation_no}')" class="text-decoration-none quotation-link" title="Click to view/print quotation">
                                                ${quote.quotation_no}
                                            </a>
                                        </h6>
                                        <small class="text-muted">Date: ${formatDate(quote.quotation_date)}</small>
                                        <br>
                                        <small class="text-muted">
                                            <i class="fas fa-building me-1"></i>${quote.wing_name || 'N/A'} | 
                                            <i class="fas fa-sitemap me-1"></i>${quote.department_name || 'N/A'} | 
                                            <i class="fas fa-user-tie me-1"></i>${quote.post_name || 'N/A'}
                                        </small>
                                        <br>
                                        <span class="badge ${quote.authorized ? 'bg-success' : 'bg-warning'}">
                                            ${quote.authorized ? 'Authorized' : 'Pending'}
                                        </span>
                                    </div>
                                    <div class="text-end">
                                        <strong class="text-success">₹${formatNumber(quote.total_amount)}</strong>
                                    </div>
                                </div>
                            </div>
                        `).join('') : '<div class="text-center text-muted">No quotations found</div>'}
                    </div>
                </div>
            </div>

            <!-- Invoices Section -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h6 class="mb-0">
                            <i class="fas fa-file-invoice me-2"></i>Invoices (${invoices.length})
                        </h6>
                    </div>
                    <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                        ${invoices.length > 0 ? invoices.map(invoice => `
                            <div class="border-bottom pb-2 mb-2">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1 text-info">
                                            <a href="#" onclick="openInvoicePrint('${invoice.invoice_no}')" class="text-decoration-none invoice-link" title="Click to view/print invoice">
                                                ${invoice.invoice_no}
                                            </a>
                                        </h6>
                                        <small class="text-muted">Date: ${formatDate(invoice.invoice_date)}</small>
                                        <br>
                                        <small class="text-muted">
                                            <i class="fas fa-building me-1"></i>${invoice.wing_name || 'N/A'} | 
                                            <i class="fas fa-sitemap me-1"></i>${invoice.department_name || 'N/A'} | 
                                            <i class="fas fa-user-tie me-1"></i>${invoice.post_name || 'N/A'}
                                        </small>
                                    </div>
                                    <div class="text-end">
                                        <strong class="text-info">₹${formatNumber(invoice.total_amount)}</strong>
                                    </div>
                                </div>
                            </div>
                        `).join('') : '<div class="text-center text-muted">No invoices found</div>'}
                    </div>
                </div>
            </div>
        </div>

        ${payments.length > 0 ? `
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h6 class="mb-0">
                            <i class="fas fa-credit-card me-2"></i>Payments (${payments.length})
                        </h6>
                    </div>
                    <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                        ${payments.map(payment => `
                            <div class="border-bottom pb-2 mb-2">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1 text-success">${payment.invoice_no}</h6>
                                        <small class="text-muted">Date: ${formatDate(payment.payment_date)}</small>
                                        <br>
                                        <small class="text-muted"> 
                                            <i class="fas fa-building me-1"></i>${payment.wing_name || 'N/A'} | 
                                            <i class="fas fa-sitemap me-1"></i>${payment.department_name || 'N/A'} | 
                                            <i class="fas fa-user-tie me-1"></i>${payment.post_name || 'N/A'}
                                        </small>
                                        <br>
                                        <small class="text-muted">Payment ID: ${payment.id}</small>
                                    </div>
                                    <div class="text-end">
                                        <strong class="text-success">₹${formatNumber(payment.amount)}</strong>
                                    </div>
                                </div>
                            </div>
                        `).join('')}
                    </div>
                </div>
            </div>
        </div>
        ` : ''}
    `;

    $('#projectQuotationsInvoicesContent').html(contentHtml);
}

function formatNumber(num) {
    return new Intl.NumberFormat('en-IN').format(num);
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-IN');
}

// Global function to open quotation print modal
function openQuotationPrint(quotationNo) {
    console.log('Opening quotation print modal for:', quotationNo);
    
    // Ensure proper z-index for nested modals
    const quotationPrintModal = document.getElementById('quotationPrintModal');
    if (quotationPrintModal) {
        quotationPrintModal.style.zIndex = '1070';
    }
    
    // Show modal using jQuery or Bootstrap
    if (typeof $ !== 'undefined' && $.fn.modal) {
        $('#quotationPrintModal').modal('show');
    } else if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        const modal = new bootstrap.Modal(quotationPrintModal);
        modal.show();
    }
    
    // Ensure backdrop has proper z-index
    setTimeout(function() {
        const backdrops = document.querySelectorAll('.modal-backdrop');
        if (backdrops.length > 1) {
            backdrops[backdrops.length - 1].style.zIndex = '1060';
        }
    }, 100);
    
    loadQuotationPrint(quotationNo);
}

function loadQuotationPrint(quotationNo) {
    console.log('Loading quotation print for:', quotationNo);
    
    // Show loading state
    $('#quotationPrintContent').html(`
        <div class="text-center p-5">
            <i class="fas fa-spinner fa-spin"></i> Loading quotation...
        </div>
    `);
    
    // Create iframe to load the quotation print page
    const printUrl = `<?php echo e(route("quotations.print", ":quotationNo")); ?>`.replace(':quotationNo', quotationNo);
    console.log('Print URL:', printUrl);
    
    const iframeHtml = `
        <iframe 
            src="${printUrl}" 
            style="width: 100%; height: 100%; border: none;"
            onload="this.style.display='block'"
            onerror="showQuotationError()">
        </iframe>
    `;
    
    $('#quotationPrintContent').html(iframeHtml);
}

function showQuotationError() {
    $('#quotationPrintContent').html(`
        <div class="text-center p-5 text-danger">
            <i class="fas fa-exclamation-triangle"></i>
            <h5>Error Loading Quotation</h5>
            <p>Unable to load the quotation print view. Please try again.</p>
        </div>
    `);
}

function printQuotation() {
    const iframe = document.querySelector('#quotationPrintContent iframe');
    if (iframe && iframe.contentWindow) {
        iframe.contentWindow.print();
    } else {
        alert('Unable to print. Please try refreshing the quotation view.');
    }
}

// Global function to open invoice print modal
function openInvoicePrint(invoiceNo) {
    console.log('Opening invoice print modal for:', invoiceNo);
    
    // Ensure proper z-index for nested modals
    const invoicePrintModal = document.getElementById('invoicePrintModal');
    if (invoicePrintModal) {
        invoicePrintModal.style.zIndex = '1070';
    }
    
    // Show modal using jQuery or Bootstrap
    if (typeof $ !== 'undefined' && $.fn.modal) {
        $('#invoicePrintModal').modal('show');
    } else if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        const modal = new bootstrap.Modal(invoicePrintModal);
        modal.show();
    }
    
    // Ensure backdrop has proper z-index
    setTimeout(function() {
        const backdrops = document.querySelectorAll('.modal-backdrop');
        if (backdrops.length > 1) {
            backdrops[backdrops.length - 1].style.zIndex = '1060';
        }
    }, 100);
    
    loadInvoicePrint(invoiceNo);
}

function loadInvoicePrint(invoiceNo) {
    console.log('Loading invoice print for:', invoiceNo);
    
    // Show loading state
    $('#invoicePrintContent').html(`
        <div class="text-center p-5">
            <i class="fas fa-spinner fa-spin"></i> Loading invoice...
        </div>
    `);
    
    // Create iframe to load the invoice print page
    const printUrl = `<?php echo e(route("invoice.print", ":invoiceNo")); ?>`.replace(':invoiceNo', invoiceNo);
    console.log('Invoice Print URL:', printUrl);
    
    const iframeHtml = `
        <iframe 
            src="${printUrl}" 
            style="width: 100%; height: 100%; border: none;"
            onload="this.style.display='block'"
            onerror="showInvoiceError()">
        </iframe>
    `;
    
    $('#invoicePrintContent').html(iframeHtml);
}

function showInvoiceError() {
    $('#invoicePrintContent').html(`
        <div class="text-center p-5 text-danger">
            <i class="fas fa-exclamation-triangle"></i>
            <h5>Error Loading Invoice</h5>
            <p>Unable to load the invoice print view. Please try again.</p>
        </div>
    `);
}

function printInvoice() {
    const iframe = document.querySelector('#invoicePrintContent iframe');
    if (iframe && iframe.contentWindow) {
        iframe.contentWindow.print();
    } else {
        alert('Unable to print. Please try refreshing the invoice view.');
    }
}

// Global function to open DC print modal
function openDcPrint(dcId) {
    // Ensure proper z-index for nested modals
    const dcPrintModal = document.getElementById('dcPrintModal');
    if (dcPrintModal) {
        // Set high z-index to appear above other modals
        dcPrintModal.style.zIndex = '1070';
    }
    
    // Show modal using jQuery or Bootstrap
    if (typeof $ !== 'undefined' && $.fn.modal) {
        $('#dcPrintModal').modal('show');
    } else if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        const modal = new bootstrap.Modal(dcPrintModal);
        modal.show();
    }
    
    // Ensure backdrop has proper z-index
    setTimeout(function() {
        const backdrops = document.querySelectorAll('.modal-backdrop');
        if (backdrops.length > 1) {
            // Set the last backdrop (for DC print modal) to highest z-index
            backdrops[backdrops.length - 1].style.zIndex = '1060';
        }
    }, 100);
    
    loadDcPrint(dcId);
}

function loadDcPrint(dcId) {
    $('#dcPrintContent').html(`
        <div class="text-center p-5">
            <i class="fas fa-spinner fa-spin"></i> Loading delivery challan...
        </div>
    `);

    const printUrl = `<?php echo e(route("purchase.dc.print", ":dcId")); ?>`.replace(':dcId', dcId);

    const iframeHtml = `
        <iframe 
            src="${printUrl}" 
            style="width: 100%; height: 100%; border: none;"
            onload="this.style.display='block'"
            onerror="showDcError()">
        </iframe>
    `;

    $('#dcPrintContent').html(iframeHtml);
}

function showDcError() {
    $('#dcPrintContent').html(`
        <div class="text-center p-5 text-danger">
            <i class="fas fa-exclamation-triangle"></i>
            <h5>Error Loading Delivery Challan</h5>
            <p>Unable to load the DC print view. Please try again.</p>
        </div>
    `);
}

function printDc() {
    const iframe = document.querySelector('#dcPrintContent iframe');
    if (iframe && iframe.contentWindow) {
        iframe.contentWindow.print();
    } else {
        alert('Unable to print. Please try refreshing the DC view.');
    }
}

// Global function to show DC details modal
function showProjectDcDetails(projectNo) {
    console.log('Opening DC details modal for project:', projectNo);
    
    // Ensure proper z-index for nested modals
    const dcDetailsModal = document.getElementById('dcDetailsModal');
    if (dcDetailsModal) {
        dcDetailsModal.style.zIndex = '1060';
    }
    
    // Show modal using jQuery or Bootstrap
    if (typeof $ !== 'undefined' && $.fn.modal) {
        // Remove any existing modal instance to avoid conflicts
        const existingModal = $('#dcDetailsModal').data('bs.modal');
        if (existingModal) {
            existingModal.dispose();
        }
        
        $('#dcDetailsModal').modal({
            backdrop: 'static', // Prevent closing when clicking backdrop
            keyboard: false // Prevent closing with ESC key
        });
        $('#dcDetailsModal').modal('show');
    } else if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        // Get or create modal instance
        let modal = bootstrap.Modal.getInstance(dcDetailsModal);
        if (!modal) {
            modal = new bootstrap.Modal(dcDetailsModal, {
                backdrop: 'static',
                keyboard: false
            });
        }
        modal.show();
    }
    
    // Ensure backdrop has proper z-index after modal is shown
    setTimeout(function() {
        const backdrops = document.querySelectorAll('.modal-backdrop');
        if (backdrops.length > 1) {
            // Set the last backdrop (for DC details modal) to highest z-index
            backdrops[backdrops.length - 1].style.zIndex = '1059';
        }
    }, 150);
    
    loadProjectDcDetails(projectNo);
}

function loadProjectDcDetails(projectNo) {
    console.log('Loading DC details for project:', projectNo);
    const filters = {
        financial_year: $('#financial_year').val(),
        date_from: $('#date_from').val(),
        date_to: $('#date_to').val()
    };

    const url = `<?php echo e(route("admin.project-dc-details", ":projectNo")); ?>`.replace(':projectNo', projectNo);
    console.log('DC Details AJAX URL:', url);
    console.log('DC Details Filters:', filters);

    $.ajax({
        url: url,
        method: 'GET',
        data: filters,
        success: function(response) {
            console.log('DC Details Success response:', response);
            displayProjectDcDetails(response);
        },
        error: function(xhr) {
            console.error('Error loading project DC details:', xhr);
            console.error('Response text:', xhr.responseText);
            $('#dcDetailsContent').html('<div class="text-center text-danger">Error loading DC details: ' + (xhr.responseJSON?.message || 'Unknown error') + '</div>');
        }
    });
}

function displayProjectDcDetails(data) {
    const dcDetails = data.dc_details;
    const projectNo = data.project_no;
    const count = data.count;
    const dcFileBaseUrl = "<?php echo e(rtrim(Storage::url('dc'), '/')); ?>";

    const contentHtml = `
        <div class="row mb-4">
            <div class="col-12">
                <h4 class="text-warning mb-3">Project: ${projectNo} - Delivery Challan Details</h4>
                <p class="text-muted">Total DC Items: <strong>${count}</strong></p>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-warning text-white">
                        <h6 class="mb-0">
                            <i class="fas fa-truck me-2"></i>DC Items (${count})
                        </h6>
                    </div>
                    <div class="card-body" style="max-height: 500px; overflow-y: auto;">
                        ${dcDetails.length > 0 ? `
                            <div class="table-responsive">
                                <table class="table table-sm table-striped">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Project No</th>
                                            <th>DC Number</th>
                                            <th>Company</th>
                                            <th>Item Description</th>
                                            <th>HSN Code</th>
                                            <th>Rate</th>
                                            <th>Quantity</th>
                                            <th>Amount</th>
                                            <th>CGST</th>
                                            <th>SGST</th>
                                            <th>IGST</th>
                                            <th>Total</th>
                                            <th>Print File</th>
                                            <th>Created Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        ${dcDetails.map(dc => `
                                            <tr>
                                                <td><strong>${projectNo}</strong></td>
                                                <td>
                                                    ${dc.total_dc_id ? `
                                                        <a href="#" class="text-decoration-none fw-bold dc-link" onclick="openDcPrint(${dc.total_dc_id}); return false;" title="Click to view/print DC">
                                                            ${dc.dc_number || 'N/A'}
                                                        </a>
                                                    ` : `<strong>${dc.dc_number || 'N/A'}</strong>`}
                                                </td>
                                                <td>${dc.company_name || 'N/A'}</td>
                                                <td>${dc.item_description || 'N/A'}</td>
                                                <td>${dc.hsn_code || 'N/A'}</td>
                                                <td>₹${formatNumber(dc.rate || 0)}</td>
                                                <td>${dc.quantity || 0}</td>
                                                <td>₹${formatNumber(dc.amount || 0)}</td>
                                                <td>₹${formatNumber(dc.cgst || 0)}</td>
                                                <td>₹${formatNumber(dc.sgst || 0)}</td>
                                                <td>₹${formatNumber(dc.igst || 0)}</td>
                                                <td><strong>₹${formatNumber(dc.total || 0)}</strong></td>
                                                <td class="text-center">
                                                    ${dc.file_name ? `
                                                        <a href="${dcFileBaseUrl}/${dc.file_name}" target="_blank" class="btn btn-sm btn-outline-primary" title="View uploaded DC file">
                                                            <i class="fas fa-file-download me-1"></i>View
                                                        </a>
                                                    ` : '<span class="badge bg-light text-muted">No file</span>'}
                                                </td>
                                                <td>${dc.created_date ? formatDate(dc.created_date) : 'N/A'}</td>
                                            </tr>
                                        `).join('')}
                                    </tbody>
                                </table>
                            </div>
                        ` : '<div class="text-center text-muted">No DC details found for this project</div>'}
                    </div>
                </div>
            </div>
        </div>
    `;

    $('#dcDetailsContent').html(contentHtml);
}

// Global function to open purchase invoice details modal
function openPurchaseInvoiceModal(fieldType) {
    console.log('openPurchaseInvoiceModal called with fieldType:', fieldType);
    try {
        const expenseTypeElement = document.getElementById('expenseTypeFilter');
        if (!expenseTypeElement) {
            console.error('expenseTypeFilter element not found');
            return;
        }
        const expenseType = expenseTypeElement.value;
        console.log('Expense type:', expenseType);
        
        // Try jQuery first (Bootstrap 4 style)
        if (typeof $ !== 'undefined' && $.fn.modal) {
            console.log('Using jQuery modal');
            const modalElement = $('#purchaseInvoiceDetailsModal');
            if (modalElement.length) {
                modalElement.modal('show');
                loadPurchaseInvoiceDetails(expenseType, fieldType);
                return;
            }
        }
        
        // Try Bootstrap 5
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            console.log('Using Bootstrap 5 modal');
            const modalElement = document.getElementById('purchaseInvoiceDetailsModal');
            if (modalElement) {
                const modal = new bootstrap.Modal(modalElement);
                modal.show();
                loadPurchaseInvoiceDetails(expenseType, fieldType);
                return;
            }
        }
        
        // Fallback: try to show modal by manipulating classes
        console.log('Using fallback method');
        const modalElement = document.getElementById('purchaseInvoiceDetailsModal');
        if (modalElement) {
            modalElement.classList.add('show');
            modalElement.style.display = 'block';
            document.body.classList.add('modal-open');
            const backdrop = document.createElement('div');
            backdrop.className = 'modal-backdrop fade show';
            backdrop.id = 'purchaseInvoiceModalBackdrop';
            document.body.appendChild(backdrop);
            loadPurchaseInvoiceDetails(expenseType, fieldType);
        } else {
            console.error('Modal element not found');
            alert('Modal not found. Please refresh the page.');
        }
    } catch (error) {
        console.error('Error opening modal:', error);
        alert('Error opening modal: ' + error.message);
    }
}

function loadPurchaseInvoiceDetails(expenseType, fieldType) {
    const filters = {
        financial_year: $('#financial_year').val(),
        date_from: $('#date_from').val(),
        date_to: $('#date_to').val(),
        expense_type: expenseType,
        field_type: fieldType
    };

    // Show loading state
    $('#purchaseInvoiceDetailsContent').html(`
        <div class="text-center p-5">
            <i class="fas fa-spinner fa-spin"></i> Loading purchase invoice details...
        </div>
    `);

    $.ajax({
        url: '<?php echo e(route("admin.purchase-invoice-details")); ?>',
        method: 'GET',
        data: filters,
        success: function(response) {
            displayPurchaseInvoiceDetails(response, fieldType);
        },
        error: function(xhr) {
            console.error('Error loading purchase invoice details:', xhr);
            $('#purchaseInvoiceDetailsContent').html(`
                <div class="text-center p-5 text-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                    <h5>Error Loading Details</h5>
                    <p>${xhr.responseJSON?.message || 'Unable to load purchase invoice details. Please try again.'}</p>
                </div>
            `);
        }
    });
}

function displayPurchaseInvoiceDetails(data, fieldType) {
    const invoices = data.invoices || [];
    const expenseType = data.expense_type || 'total';
    const fieldTypeLabel = {
        'invoices': 'Purchase Invoices',
        'amount': 'Purchase Invoice Amount',
        'paid': 'Paid Amount',
        'pending': 'Pending Amount'
    }[fieldType] || 'Purchase Invoice Details';

    let modalTitle = `${expenseType.charAt(0).toUpperCase() + expenseType.slice(1)} Expense - ${fieldTypeLabel}`;
    document.getElementById('purchaseInvoiceDetailsModalLabel').innerHTML = `<i class="fas fa-shopping-cart me-2"></i>${modalTitle}`;

    let contentHtml = `
        <div class="row mb-3">
            <div class="col-12">
                <div class="alert alert-info">
                    <strong>Total Records:</strong> ${invoices.length}
                </div>
            </div>
        </div>
    `;

    if (invoices.length > 0) {
        contentHtml += `
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Invoice No</th>
                            <th>Company Name</th>
                            <th>Invoice Date</th>
                            <th>Expense Type</th>
                            <th>Sub Expense</th>
                            <th>Total Amount</th>
                            <th>Paid Amount</th>
                            <th>Pending Amount</th>
                            <th>Wing</th>
                            <th>Department</th>
                            <th>Post</th>
                            <th>PDF File</th>
                        </tr>
                    </thead>
                    <tbody>
        `;

        invoices.forEach(function(invoice) {
            const pendingAmount = (invoice.total_amount || 0) - (invoice.pay_amount || 0);
            const pdfFileUrl = invoice.pdf_file_path ? '<?php echo e(url("/storage")); ?>/' + invoice.pdf_file_path : null;
            const fileName = invoice.pdf_file_path ? invoice.pdf_file_path.split('/').pop() : null;
            
            contentHtml += `
                <tr>
                    <td><strong>${invoice.invoice_no || 'N/A'}</strong></td>
                    <td>${invoice.company_name_gst || 'N/A'}</td>
                    <td>${invoice.invoice_date ? formatDate(invoice.invoice_date) : 'N/A'}</td>
                    <td><span class="badge ${invoice.expense_type === 'direct' ? 'bg-info' : 'bg-secondary'}">${invoice.expense_type || 'N/A'}</span></td>
                    <td>${invoice.sub_expense || 'N/A'}</td>
                    <td><strong>₹${formatNumber(invoice.total_amount || 0)}</strong></td>
                    <td class="text-success"><strong>₹${formatNumber(invoice.pay_amount || 0)}</strong></td>
                    <td class="text-danger"><strong>₹${formatNumber(pendingAmount)}</strong></td>
                    <td>${invoice.wing_name || 'N/A'}</td>
                    <td>${invoice.department_name || 'N/A'}</td>
                    <td>${invoice.post_name || 'N/A'}</td>
                    <td>
                        ${pdfFileUrl ? `
                            <a href="${pdfFileUrl}" target="_blank" class="btn btn-sm btn-outline-primary" title="View PDF file">
                                <i class="fas fa-file-pdf me-1"></i>View PDF
                            </a>
                        ` : '<span class="badge bg-light text-muted">No file</span>'}
                    </td>
                </tr>
            `;
        });

        contentHtml += `
                    </tbody>
                </table>
            </div>
        `;
    } else {
        contentHtml += `
            <div class="text-center p-5 text-muted">
                <i class="fas fa-inbox fa-3x mb-3"></i>
                <h5>No Purchase Invoices Found</h5>
                <p>No purchase invoices match the selected criteria.</p>
            </div>
        `;
    }

    $('#purchaseInvoiceDetailsContent').html(contentHtml);
}

// Post-wise Purchase & Consumption Modal Handler
function openPostWisePurchaseModal() {
    try {
        // Try jQuery first (Bootstrap 4 style)
        if (typeof $ !== 'undefined' && $.fn.modal) {
            const modalElement = $('#postWisePurchaseModal');
            if (modalElement.length) {
                modalElement.modal('show');
                loadPostWisePurchaseData();
                return;
            }
        }
        
        // Try Bootstrap 5
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            const modalElement = document.getElementById('postWisePurchaseModal');
            if (modalElement) {
                const modal = new bootstrap.Modal(modalElement);
                modal.show();
                loadPostWisePurchaseData();
                return;
            }
        }
        
        console.error('Modal element not found');
        alert('Modal not found. Please refresh the page.');
    } catch (error) {
        console.error('Error opening post-wise modal:', error);
        alert('Error opening modal: ' + error.message);
    }
}

function loadPostWisePurchaseData() {
    const filters = {
        financial_year: $('#financial_year').val(),
        date_from: $('#date_from').val(),
        date_to: $('#date_to').val()
    };

    // Show loading state
    $('#postWisePurchaseContent').html(`
        <div class="text-center p-5">
            <i class="fas fa-spinner fa-spin fa-2x"></i>
            <p class="mt-3">Loading post-wise purchase entry and consumption data...</p>
        </div>
    `);

    $.ajax({
        url: '<?php echo e(route("admin.post-wise-purchase-consumption")); ?>',
        method: 'GET',
        data: filters,
        success: function(response) {
            if (response.success) {
                displayPostWisePurchaseData(response.data);
            } else {
                $('#postWisePurchaseContent').html(`
                    <div class="text-center p-5 text-danger">
                        <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
                        <h5>Error Loading Data</h5>
                        <p>${response.message || 'Unable to load post-wise data. Please try again.'}</p>
                    </div>
                `);
            }
        },
        error: function(xhr) {
            console.error('Error loading post-wise data:', xhr);
            $('#postWisePurchaseContent').html(`
                <div class="text-center p-5 text-danger">
                    <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
                    <h5>Error Loading Data</h5>
                    <p>${xhr.responseJSON?.message || 'Unable to load post-wise purchase and consumption data. Please try again.'}</p>
                </div>
            `);
        }
    });
}

function displayPostWisePurchaseData(data) {
    const posts = data || [];
    
    let contentHtml = `
        <div class="row mb-3">
            <div class="col-12">
                <div class="alert alert-info">
                    <strong>Total Posts:</strong> ${posts.length}
                </div>
            </div>
        </div>
    `;

    if (posts.length > 0) {
        contentHtml += `
            <div class="table-responsive">
                <table class="table table-striped table-hover table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>Post Name</th>
                            <th>Wing</th>
                            <th>Department</th>
                            <th class="text-end">Total Invoices</th>
                            <th class="text-end">Purchase Amount</th>
                            <th class="text-end">Paid Amount</th>
                            <th class="text-end">Pending Amount</th>
                            <th class="text-end">Consumed Quantity</th>
                            <th class="text-end">Consumed Amount</th>
                            <th class="text-end">Projects Consumed</th>
                            <th>Project Names</th>
                        </tr>
                    </thead>
                    <tbody>
        `;

        posts.forEach(function(post) {
            const consumedQty = parseFloat(post.total_consumed_quantity || 0);
            const consumedAmount = parseFloat(post.total_consumed_amount || 0);
            const purchaseAmount = parseFloat(post.total_purchase_amount || 0);
            const consumedPercentage = purchaseAmount > 0 ? ((consumedAmount / purchaseAmount) * 100).toFixed(2) : 0;
            
            contentHtml += `
                <tr>
                    <td><strong>${post.post_name || 'N/A'}</strong></td>
                    <td>${post.wing_name || 'N/A'}</td>
                    <td>${post.department_name || 'N/A'}</td>
                    <td class="text-end"><strong>${formatNumber(post.total_invoices || 0)}</strong></td>
                    <td class="text-end"><strong class="text-primary">₹${formatNumber(post.total_purchase_amount || 0)}</strong></td>
                    <td class="text-end"><strong class="text-success">₹${formatNumber(post.total_paid_amount || 0)}</strong></td>
                    <td class="text-end"><strong class="text-danger">₹${formatNumber(post.total_pending_amount || 0)}</strong></td>
                    <td class="text-end"><strong class="text-info">${formatNumber(consumedQty)}</strong></td>
                    <td class="text-end"><strong class="text-warning">₹${formatNumber(consumedAmount)}</strong></td>
                    <td class="text-end">${formatNumber(post.total_projects_consumed || 0)}</td>
                    <td>
                        <small class="text-muted" title="${post.project_names || 'No projects'}">
                            ${post.project_names ? (post.project_names.length > 50 ? post.project_names.substring(0, 50) + '...' : post.project_names) : 'N/A'}
                        </small>
                    </td>
                </tr>
            `;
        });

        // Calculate totals
        const totals = {
            total_invoices: posts.reduce((sum, p) => sum + (parseInt(p.total_invoices) || 0), 0),
            total_purchase_amount: posts.reduce((sum, p) => sum + (parseFloat(p.total_purchase_amount) || 0), 0),
            total_paid_amount: posts.reduce((sum, p) => sum + (parseFloat(p.total_paid_amount) || 0), 0),
            total_pending_amount: posts.reduce((sum, p) => sum + (parseFloat(p.total_pending_amount) || 0), 0),
            total_consumed_quantity: posts.reduce((sum, p) => sum + (parseFloat(p.total_consumed_quantity) || 0), 0),
            total_consumed_amount: posts.reduce((sum, p) => sum + (parseFloat(p.total_consumed_amount) || 0), 0),
            total_projects_consumed: posts.reduce((sum, p) => sum + (parseInt(p.total_projects_consumed) || 0), 0)
        };

        contentHtml += `
                    </tbody>
                    <tfoot class="table-secondary">
                        <tr>
                            <th colspan="3" class="text-end"><strong>TOTAL:</strong></th>
                            <th class="text-end"><strong>${formatNumber(totals.total_invoices)}</strong></th>
                            <th class="text-end"><strong class="text-primary">₹${formatNumber(totals.total_purchase_amount)}</strong></th>
                            <th class="text-end"><strong class="text-success">₹${formatNumber(totals.total_paid_amount)}</strong></th>
                            <th class="text-end"><strong class="text-danger">₹${formatNumber(totals.total_pending_amount)}</strong></th>
                            <th class="text-end"><strong class="text-info">${formatNumber(totals.total_consumed_quantity)}</strong></th>
                            <th class="text-end"><strong class="text-warning">₹${formatNumber(totals.total_consumed_amount)}</strong></th>
                            <th class="text-end"><strong>${formatNumber(totals.total_projects_consumed)}</strong></th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        `;
    } else {
        contentHtml += `
            <div class="text-center p-5 text-muted">
                <i class="fas fa-inbox fa-3x mb-3"></i>
                <h5>No Data Found</h5>
                <p>No post-wise purchase entry or consumption data found for the selected criteria.</p>
            </div>
        `;
    }

    $('#postWisePurchaseContent').html(contentHtml);
}

// Summary cards modal logic
let currentSummaryCardInfo = null;

function openSummaryDetailsModal(summaryType) {
    const cardElement = document.querySelector(`.summary-card-clickable[data-summary-type="${summaryType}"]`);
    if (cardElement) {
        // Try different selectors to find label and value
        let label = cardElement.querySelector('.small')?.textContent?.trim() || 
                    cardElement.querySelector('p.text-muted')?.textContent?.trim() || '';
        
        let value = cardElement.querySelector('.h4')?.textContent?.trim() || 
                    cardElement.querySelector('h4.mb-0')?.textContent?.trim() || '';
        
        currentSummaryCardInfo = { label, value };
    } else {
        currentSummaryCardInfo = null;
    }

    if (typeof $ !== 'undefined' && $.fn.modal) {
        $('#summaryDetailsModal').modal('show');
    } else if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        const modalElement = document.getElementById('summaryDetailsModal');
        if (modalElement) {
            const modal = new bootstrap.Modal(modalElement);
            modal.show();
        }
    }

    // Load filter options for state and city dropdowns
    loadFilterOptions();
    
    // Store current summary type for filter button
    window.currentSummaryType = summaryType;
    loadSummaryDetails(summaryType);
}

function loadSummaryDetails(summaryType) {
    const filters = {
        financial_year: $('#financial_year').val(),
        date_from: $('#date_from').val(),
        date_to: $('#date_to').val(),
        state: $('#summaryStateFilter').val(),
        city: $('#summaryCityFilter').val(),
        type: summaryType
    };

    $('#summaryDetailsContent').html(`
        <div class="text-center p-5">
            <i class="fas fa-spinner fa-spin"></i> Loading summary details...
        </div>
    `);

    $.ajax({
        url: '<?php echo e(route("admin.summary-details")); ?>',
        method: 'GET',
        data: filters,
        success: function(response) {
            displaySummaryDetails(response);
        },
        error: function(xhr) {
            console.error('Error loading summary details:', xhr);
            console.error('Status:', xhr.status);
            console.error('Response:', xhr.responseText);
            $('#summaryDetailsContent').html(`
                <div class="text-center p-5 text-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                    <h5>Error Loading Details</h5>
                    <p>${xhr.responseJSON?.message || 'Unable to load summary details. Please try again.'}</p>
                    <small class="text-muted">Status: ${xhr.status} - ${xhr.statusText}</small>
                </div>
            `);
        }
    });
}

function displaySummaryDetails(data) {
    const type = data.type;
    const records = data.records || [];
    const count = data.count || records.length;
    const totalValue = data.total_value || 0;
    const title = data.title || 'Summary Details';

    document.getElementById('summaryDetailsModalLabel').innerHTML = `<i class="fas fa-info-circle me-2"></i>${title}`;

    const cardInfoHtml = currentSummaryCardInfo
        ? `<div class="alert alert-secondary mb-3">
                <strong>${currentSummaryCardInfo.label}:</strong> ${currentSummaryCardInfo.value}
           </div>`
        : '';

    const currencyTypes = [
        'quoted_amount', 
        'quotations', 
        'total_created_quotations', 
        'authorized_quotations', 
        'work_status_started', 
        'work_status_in_progress', 
        'work_status_completed',
        'invoices', 
        'invoice_amount', 
        'invoiced_amount', 
        'received_amount', 
        'pending_amount'
    ];
    const showCurrency = currencyTypes.includes(type);
    const totalValueDisplay = showCurrency ? `₹${formatNumber(totalValue)}` : formatNumber(totalValue);

    const summaryHtml = `
        ${cardInfoHtml}
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <div class="alert alert-info mb-0">
                    <strong>Total Records:</strong> ${formatNumber(count)}
                </div>
            </div>
            <div class="col-md-6">
                <div class="alert alert-primary mb-0">
                    <strong>Total Value:</strong> ${totalValueDisplay}
                </div>
            </div>
        </div>
    `;

    let tableHtml = '';
    const quotationTypes = [
        'quotations', 
        'quoted_amount', 
        'total_created_quotations', 
        'authorized_quotations', 
        'work_status_started', 
        'work_status_in_progress', 
        'work_status_completed'
    ];

    if (quotationTypes.includes(type)) {
        tableHtml = renderQuotationDetailsTable(records);
    } else if (['invoices', 'invoice_amount', 'invoiced_amount', 'pending_amount'].includes(type)) {
        tableHtml = renderInvoiceDetailsTable(records);
    } else if (type === 'received_amount') {
        tableHtml = renderPaymentDetailsTable(records);
    } else {
        tableHtml = `
            <div class="text-center p-5 text-muted">
                <i class="fas fa-inbox fa-3x mb-3"></i>
                <h5>No Details Found</h5>
                <p>No records available for this summary type: ${type}</p>
            </div>
        `;
    }

    $('#summaryDetailsContent').html(summaryHtml + tableHtml);
}

function renderQuotationDetailsTable(records) {
    if (!records.length) {
        return `
            <div class="text-center p-5 text-muted">
                <i class="fas fa-inbox fa-3x mb-3"></i>
                <h5>No Quotations Found</h5>
            </div>
        `;
    }

    const rows = records.map(function(quote) {
        const statusBadge = (quote.authorized == 1 || quote.authorized === true || quote.authorized === '1')
            ? '<span class="badge bg-success">Authorized</span>'
            : '<span class="badge bg-warning text-dark">Pending</span>';

        let workStatusBadge = '<span class="badge bg-secondary">Not Started</span>';
        if (quote.work_end_date) {
            workStatusBadge = '<span class="badge bg-primary">Completed</span>';
        } else if (quote.work_start_date) {
            workStatusBadge = '<span class="badge bg-info">In Progress</span>';
        }

        const quotationNo = quote.quotation_no || 'N/A';
        const quotationLink = quotationNo !== 'N/A' 
            ? `<a href="#" onclick="openQuotationPrint('${quotationNo}'); return false;" class="text-decoration-none quotation-link" title="Click to view/print quotation"><strong>${quotationNo}</strong></a>`
            : '<strong>N/A</strong>';

        return `
            <tr>
                <td>${quotationLink}</td>
                <td>${quote.project_no || 'N/A'}</td>
                <td>${quote.client || quote.project_client || 'N/A'}</td>
                <td>${quote.quotation_date ? formatDate(quote.quotation_date) : 'N/A'}</td>
                <td>₹${formatNumber(quote.total_amount || 0)}</td>
                <td>${quote.project_name || 'N/A'}</td>
                <td>${quote.wing_name || 'N/A'}</td>
                <td>${quote.department_name || 'N/A'}</td>
                <td>${quote.post_name || 'N/A'}</td>
                <td>${statusBadge}</td>
                <td>${workStatusBadge}</td>
            </tr>
        `;
    }).join('');

    return `
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Quotation No</th>
                        <th>Project No</th>
                        <th>Client</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Project</th>
                        <th>Wing</th>
                        <th>Department</th>
                        <th>Post</th>
                        <th>Status</th>
                        <th>Work Status</th>
                    </tr>
                </thead>
                <tbody>
                    ${rows}
                </tbody>
            </table>
        </div>
    `;
}

function renderInvoiceDetailsTable(records) {
    if (!records.length) {
        return `
            <div class="text-center p-5 text-muted">
                <i class="fas fa-inbox fa-3x mb-3"></i>
                <h5>No Invoices Found</h5>
            </div>
        `;
    }

    const rows = records.map(function(invoice) {
        const paidAmount = invoice.paid_amount || 0;
        const pendingAmount = invoice.pending_amount !== undefined
            ? invoice.pending_amount
            : ((invoice.total_amount || 0) - paidAmount);

        const invoiceNo = invoice.invoice_no || 'N/A';
        const invoiceLink = invoiceNo !== 'N/A' 
            ? `<a href="#" onclick="openInvoicePrint('${invoiceNo}'); return false;" class="text-decoration-none invoice-link" title="Click to view/print invoice"><strong>${invoiceNo}</strong></a>`
            : '<strong>N/A</strong>';

        // Determine project status
        const projectStatus = invoice.project_status;
        const statusBadge = projectStatus == 1 || projectStatus === 1 || projectStatus === '1'
            ? '<span class="badge bg-primary">Completed</span>'
            : '<span class="badge bg-success">Running</span>';

        return `
            <tr>
                <td>${invoiceLink}</td>
                <td>${invoice.project_no || 'N/A'}</td>
                <td>${invoice.client || 'N/A'}</td>
                <td>${invoice.invoice_date ? formatDate(invoice.invoice_date) : 'N/A'}</td>
                <td>₹${formatNumber(invoice.total_amount || 0)}</td>
                <td class="text-success">₹${formatNumber(paidAmount)}</td>
                <td class="text-danger">₹${formatNumber(pendingAmount)}</td>
                <td>${invoice.project_name || 'N/A'}</td>
                <td>${invoice.wing_name || 'N/A'}</td>
                <td>${invoice.department_name || 'N/A'}</td>
                <td>${invoice.post_name || 'N/A'}</td>
                <td>${statusBadge}</td>
            </tr>
        `;
    }).join('');

    return `
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Invoice No</th>
                        <th>Project No</th>
                        <th>Client</th>
                        <th>Date</th>
                        <th>Total Amount</th>
                        <th>Paid Amount</th>
                        <th>Pending Amount</th>
                        <th>Project</th>
                        <th>Wing</th>
                        <th>Department</th>
                        <th>Post</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    ${rows}
                </tbody>
            </table>
        </div>
    `;
}

function renderPaymentDetailsTable(records) {
    if (!records.length) {
        return `
            <div class="text-center p-5 text-muted">
                <i class="fas fa-inbox fa-3x mb-3"></i>
                <h5>No Payments Found</h5>
            </div>
        `;
    }

    const rows = records.map(function(payment) {
        const invoiceNo = payment.invoice_no || 'N/A';
        const invoiceLink = invoiceNo !== 'N/A' 
            ? `<a href="#" onclick="openInvoicePrint('${invoiceNo}'); return false;" class="text-decoration-none invoice-link" title="Click to view/print invoice"><strong>${invoiceNo}</strong></a>`
            : '<strong>N/A</strong>';

        return `
            <tr>
                <td><strong>${payment.payment_reference || ('#' + (payment.id || ''))}</strong></td>
                <td>${invoiceLink}</td>
                <td>₹${formatNumber(payment.amount || 0)}</td>
                <td>${payment.payment_date ? formatDate(payment.payment_date) : 'N/A'}</td>
                <td>${payment.client || 'N/A'}</td>
                <td>${payment.wing_name || 'N/A'}</td>
                <td>${payment.department_name || 'N/A'}</td>
                <td>${payment.post_name || 'N/A'}</td>
            </tr>
        `;
    }).join('');

    return `
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Payment Ref</th>
                        <th>Invoice No</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Client</th>
                        <th>Wing</th>
                        <th>Department</th>
                        <th>Post</th>
                    </tr>
                </thead>
                <tbody>
                    ${rows}
                </tbody>
            </table>
        </div>
    `;
}

// Consumed Projects Card Click
$(document).ready(function() {
    $('#consumedProjectsCard').on('click', function() {
        openConsumedProjectsModal();
    });
});

function openConsumedProjectsModal() {
    if (typeof $ !== 'undefined' && $.fn.modal) {
        $('#consumedProjectsModal').modal('show');
    } else if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        const modalElement = document.getElementById('consumedProjectsModal');
        if (modalElement) {
            const modal = new bootstrap.Modal(modalElement);
            modal.show();
        }
    }
    loadConsumedProjects();
}

function loadConsumedProjects() {
    const filters = {
        financial_year: $('#financial_year').val(),
        date_from: $('#date_from').val(),
        date_to: $('#date_to').val()
    };

    $('#consumedProjectsContent').html(`
        <div class="text-center p-5">
            <i class="fas fa-spinner fa-spin fa-2x"></i>
            <p class="mt-2 text-muted">Loading projects with item consumption...</p>
        </div>
    `);

    $.ajax({
        url: '<?php echo e(route("admin.dashboard.consumed-projects")); ?>',
        method: 'GET',
        data: filters,
        success: function(response) {
            if (response.success) {
                displayConsumedProjects(response.data);
            } else {
                $('#consumedProjectsContent').html('<div class="alert alert-danger">Error loading consumed projects: ' + (response.message || 'Unknown error') + '</div>');
            }
        },
        error: function(xhr) {
            console.error('Error loading consumed projects:', xhr);
            $('#consumedProjectsContent').html('<div class="alert alert-danger">Error loading consumed projects. Please try again.</div>');
        }
    });
}

function displayConsumedProjects(projects) {
    if (!projects || projects.length === 0) {
        $('#consumedProjectsContent').html(`
            <div class="text-center p-5 text-muted">
                <i class="fas fa-inbox fa-3x mb-3"></i>
                <h5>No Consumed Projects Found</h5>
                <p>No item consumption records match the selected criteria.</p>
            </div>
        `);
        return;
    }

    let totalAmount = 0;
    let totalEntries = 0;
    projects.forEach(p => {
        totalAmount += parseFloat(p.total_consumed_amount || 0);
        totalEntries += parseInt(p.total_consumption_entries || 0);
    });

    let html = `
        <div class="table-responsive">
            <table class="table table-striped table-hover table-bordered">
                <thead class="table-info">
                    <tr>
                        <th>Project No</th>
                        <th>Project Name</th>
                        <th>Client</th>
                        <th>Wing</th>
                        <th>Department</th>
                        <th class="text-end">Total Consumed</th>
                        <th class="text-center">Entries</th>
                        <th>Last Consumed</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    ${projects.map(p => `
                        <tr>
                            <td><strong>${p.project_no}</strong></td>
                            <td>${p.project_name || 'N/A'}</td>
                            <td>${p.client || 'N/A'}</td>
                            <td>${p.wing_name || 'N/A'}</td>
                            <td>${p.department_name || 'N/A'}</td>
                            <td class="text-end text-primary"><strong>₹${formatNumber(p.total_consumed_amount || 0)}</strong></td>
                            <td class="text-center">${p.total_consumption_entries}</td>
                            <td>${p.last_consumption_date ? formatDate(p.last_consumption_date) : 'N/A'}</td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-primary" onclick="openProjectConsumptionDetails('${p.project_no}')">
                                    <i class="fas fa-eye me-1"></i>View Details
                                </button>
                            </td>
                        </tr>
                    `).join('')}
                </tbody>
                <tfoot class="table-light">
                    <tr class="fw-bold">
                        <td colspan="5" class="text-end">Grand Total:</td>
                        <td class="text-end text-primary">₹${formatNumber(totalAmount)}</td>
                        <td class="text-center">${totalEntries}</td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    `;
    $('#consumedProjectsContent').html(html);
}

function openProjectConsumptionDetails(projectNo) {
    if (typeof $ !== 'undefined' && $.fn.modal) {
        $('#projectConsumptionDetailsModal').modal('show');
    } else if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
        const modalElement = document.getElementById('projectConsumptionDetailsModal');
        if (modalElement) {
            const modal = new bootstrap.Modal(modalElement);
            modal.show();
        }
    }
    
    // Adjust backdrop for nested modals
    setTimeout(function() {
        const backdrops = document.querySelectorAll('.modal-backdrop');
        if (backdrops.length > 1) {
            backdrops[backdrops.length - 1].style.zIndex = '1060';
        }
    }, 150);
    
    loadProjectConsumptionDetails(projectNo);
}

function loadProjectConsumptionDetails(projectNo) {
    const filters = {
        financial_year: $('#financial_year').val(),
        date_from: $('#date_from').val(),
        date_to: $('#date_to').val()
    };

    $('#projectConsumptionDetailsContent').html(`
        <div class="text-center p-5">
            <i class="fas fa-spinner fa-spin fa-2x"></i>
            <p class="mt-2 text-muted">Loading consumption details for project...</p>
        </div>
    `);

    const url = `<?php echo e(route("admin.dashboard.project-consumption", ":project_no")); ?>`.replace(':project_no', projectNo);

    $.ajax({
        url: url,
        method: 'GET',
        data: filters,
        success: function(response) {
            if (response.success) {
                displayProjectConsumptionDetails(response.data, projectNo);
            } else {
                $('#projectConsumptionDetailsContent').html('<div class="alert alert-danger">Error loading details: ' + (response.message || 'Unknown error') + '</div>');
            }
        },
        error: function(xhr) {
             console.error('Error loading consumption details:', xhr);
             $('#projectConsumptionDetailsContent').html('<div class="alert alert-danger">Error loading details. Please try again.</div>');
        }
    });
}

function displayProjectConsumptionDetails(details, projectNo) {
    if (!details || details.length === 0) {
        $('#projectConsumptionDetailsContent').html('<div class="text-center p-5 text-muted"><h5>No consumption history found for this project</h5></div>');
        return;
    }

    let totalAmount = 0;
    let totalTax = 0;
    let totalQty = 0;
    details.forEach(d => {
        totalAmount += parseFloat(d.total || 0);
        totalTax += (parseFloat(d.cgst || 0) + parseFloat(d.sgst || 0) + parseFloat(d.igst || 0));
        totalQty += parseFloat(d.quantity || 0);
    });

    let html = `
        <div class="alert alert-warning border-warning">
            <h6 class="mb-0 text-dark">
                <i class="fas fa-info-circle me-1"></i>Consumption Details for Project: <strong>${projectNo}</strong>
            </h6>
        </div>
        <div class="table-responsive">
            <table class="table table-sm table-striped table-hover table-bordered">
                <thead class="table-warning">
                    <tr>
                        <th>Date</th>
                        <th>Vendor (Company)</th>
                        <th>Item Description</th>
                        <th>HSN Code</th>
                        <th class="text-center">Qty</th>
                        <th class="text-end">Rate</th>
                        <th class="text-end">Amount</th>
                        <th class="text-end">Tax (GST)</th>
                        <th class="text-end">Total</th>
                        <th>Expense Type</th>
                        <th>DC</th>
                    </tr>
                </thead>
                <tbody>
                    ${details.map(d => {
                        const tax = (parseFloat(d.cgst || 0) + parseFloat(d.sgst || 0) + parseFloat(d.igst || 0));
                        return `
                        <tr>
                            <td>${formatDate(d.date)}</td>
                            <td>${d.company_name || 'N/A'}</td>
                            <td>${d.item_description || 'N/A'}</td>
                            <td>${d.hsn_code || 'N/A'}</td>
                            <td class="text-center">${d.quantity}</td>
                            <td class="text-end">₹${formatNumber(d.rate)}</td>
                            <td class="text-end">₹${formatNumber(d.amount)}</td>
                            <td class="text-end text-muted">₹${formatNumber(tax)}</td>
                            <td class="text-end text-success"><strong>₹${formatNumber(d.total)}</strong></td>
                            <td><span class="badge bg-light text-dark">${d.project_expense || 'N/A'}</span></td>
                            <td class="text-center">
                                ${d.delivery_challan ? `
                                    <a href="<?php echo e(asset('storage')); ?>/${d.delivery_challan}" target="_blank" class="btn btn-sm btn-outline-info" title="View/Print Delivery Challan">
                                        <i class="fas fa-print me-1"></i>Print
                                    </a>
                                ` : '<span class="text-muted">N/A</span>'}
                            </td>
                        </tr>`;
                    }).join('')}
                </tbody>
                <tfoot class="table-light">
                    <tr class="fw-bold">
                        <td colspan="4" class="text-end">Grand Total:</td>
                        <td class="text-center">${totalQty}</td>
                        <td></td>
                        <td></td>
                        <td class="text-end text-muted">₹${formatNumber(totalTax)}</td>
                        <td class="text-end text-success">₹${formatNumber(totalAmount)}</td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    `;
    $('#projectConsumptionDetailsContent').html(html);
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>