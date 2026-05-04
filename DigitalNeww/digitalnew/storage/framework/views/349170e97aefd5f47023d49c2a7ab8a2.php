

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">HR Dashboard</h1>
        <div class="d-flex gap-2">
            <a href="<?php echo e(route('hr.employees.create')); ?>" class="btn btn-primary">
                <i class="fas fa-user-plus me-2"></i>Add New Employee
            </a>
            <a href="<?php echo e(route('hr.employees.index')); ?>" class="btn btn-secondary">
                <i class="fas fa-users me-2"></i>View All Employees
            </a>
            <a href="<?php echo e(route('hierarchy.dashboard')); ?>" class="btn btn-info">
                <i class="fas fa-sitemap me-2"></i>Hierarchy Dashboard
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-2 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Employees</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($stats['total_employees']); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Pending IT</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($stats['pending_it_employees']); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Approved by IT</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($stats['approved_employees']); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Active Users</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($stats['active_employees']); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Rejected</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($stats['rejected_employees']); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-times fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-6 mb-4">
            <div class="card border-left-secondary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">
                                Inactive</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo e($stats['inactive_employees']); ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-slash fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-2 mb-3">
                            <a href="<?php echo e(route('hr.employees.create')); ?>" class="btn btn-primary btn-block">
                                <i class="fas fa-user-plus me-2"></i>Add New Employee
                            </a>
                        </div>
                        <div class="col-md-2 mb-3">
                            <a href="<?php echo e(route('hr.employees.index')); ?>" class="btn btn-secondary btn-block">
                                <i class="fas fa-users me-2"></i>View All Employees
                            </a>
                        </div>
                        <div class="col-md-2 mb-3">
                            <a href="<?php echo e(route('hr.employees.index', ['status' => 'pending_it'])); ?>" class="btn btn-warning btn-block">
                                <i class="fas fa-clock me-2"></i>Pending IT Approval
                                <span class="badge badge-light ml-2"><?php echo e($stats['pending_it_employees']); ?></span>
                            </a>
                        </div>
                        <div class="col-md-2 mb-3">
                            <a href="<?php echo e(route('hr.employees.index', ['status' => 'approved'])); ?>" class="btn btn-success btn-block">
                                <i class="fas fa-check-circle me-2"></i>Approved Employees
                                <span class="badge badge-light ml-2"><?php echo e($stats['approved_employees']); ?></span>
                            </a>
                        </div>
                        <div class="col-md-2 mb-3">
                            <a href="<?php echo e(route('hierarchy.dashboard')); ?>" class="btn btn-info btn-block">
                                <i class="fas fa-sitemap me-2"></i>Hierarchy Dashboard
                            </a>
                        </div>
                        <div class="col-md-2 mb-3">
                            <a href="<?php echo e(route('users.index')); ?>" class="btn btn-dark btn-block">
                                <i class="fas fa-user-cog me-2"></i>Manage Users
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Employees -->
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Recent Employee Requests</h6>
                </div>
                <div class="card-body">
                    <?php if($recentEmployees->count() > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Employee ID</th>
                                        <th>Name</th>
                                        <th>Location</th>
                                        <th>Status</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $recentEmployees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td>
                                                <span class="badge badge-primary"><?php echo e($employee->employee_id); ?></span>
                                            </td>
                                            <td><?php echo e($employee->name); ?></td>
                                            <td><?php echo e($employee->location->name ?? 'N/A'); ?></td>
                                            <td>
                                                <?php if($employee->approval_status == 'pending_it'): ?>
                                                    <span class="badge badge-warning">Pending IT</span>
                                                <?php elseif($employee->approval_status == 'approved'): ?>
                                                    <span class="badge badge-success">Approved</span>
                                                <?php elseif($employee->approval_status == 'rejected'): ?>
                                                    <span class="badge badge-danger">Rejected</span>
                                                <?php else: ?>
                                                    <span class="badge badge-secondary"><?php echo e(ucfirst($employee->approval_status)); ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo e($employee->created_at->format('M d, Y')); ?></td>
                                            <td>
                                                <a href="<?php echo e(route('hr.employees.show', $employee)); ?>" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-eye"></i> View
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="fas fa-users fa-3x text-gray-300 mb-3"></i>
                            <h5 class="text-gray-600">No Employee Requests Found</h5>
                            <p class="text-gray-500">Start by creating your first employee.</p>
                            <a href="<?php echo e(route('hr.employees.create')); ?>" class="btn btn-primary">
                                <i class="fas fa-user-plus me-2"></i>Add New Employee
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Status Distribution -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Status Distribution</h6>
                </div>
                <div class="card-body">
                    <?php if($employeesByStatus->count() > 0): ?>
                        <?php $__currentLoopData = $employeesByStatus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between">
                                    <span class="text-gray-600"><?php echo e(ucfirst($status->status)); ?></span>
                                    <span class="font-weight-bold"><?php echo e($status->count); ?></span>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar" role="progressbar" 
                                         style="width: <?php echo e(($status->count / $stats['total_employees']) * 100); ?>%"
                                         aria-valuenow="<?php echo e($status->count); ?>" 
                                         aria-valuemin="0" 
                                         aria-valuemax="<?php echo e($stats['total_employees']); ?>">
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                        <div class="text-center py-3">
                            <i class="fas fa-chart-pie fa-2x text-gray-300 mb-2"></i>
                            <p class="text-gray-500">No data available</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Location Distribution -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Employees by Location</h6>
                </div>
                <div class="card-body">
                    <?php if($employeesByLocation->count() > 0): ?>
                        <?php $__currentLoopData = $employeesByLocation; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $location): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between">
                                    <span class="text-gray-600"><?php echo e($location->location->name ?? 'Unknown'); ?></span>
                                    <span class="font-weight-bold"><?php echo e($location->count); ?></span>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar bg-info" role="progressbar" 
                                         style="width: <?php echo e(($location->count / $stats['total_employees']) * 100); ?>%"
                                         aria-valuenow="<?php echo e($location->count); ?>" 
                                         aria-valuemin="0" 
                                         aria-valuemax="<?php echo e($stats['total_employees']); ?>">
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                        <div class="text-center py-3">
                            <i class="fas fa-map-marker-alt fa-2x text-gray-300 mb-2"></i>
                            <p class="text-gray-500">No location data available</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/hr/dashboard.blade.php ENDPATH**/ ?>