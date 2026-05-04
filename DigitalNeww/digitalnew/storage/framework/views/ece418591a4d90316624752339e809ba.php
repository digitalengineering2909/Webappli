

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">User Management</h5>
                    <small class="text-muted">Users are created through HR Employee Management</small>
                </div>
                <div class="card-body">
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

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Current Role</th>
                                    <th>Location</th>
                                    <th>Position Level</th>
                                    <th>Department</th>
                                    <th>Wings</th>
                                    <th>Manager</th>
                                    <th>Permissions</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td>
                                        <strong><?php echo e($user->name); ?></strong>
                                        <?php if($user->id === auth()->id()): ?>
                                            <span class="badge bg-info ms-2">You</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo e($user->email); ?></td>
                                    <td>
                                        <?php
                                            // Get ALL roles from ALL active assignments
                                            $allRoles = $user->getAllAssignmentRoles();
                                        ?>
                                        <?php if($allRoles && $allRoles->count() > 0): ?>
                                            <?php $__currentLoopData = $allRoles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <span class="badge bg-primary me-1 mb-1"><?php echo e($role->display_name); ?></span>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            <?php if($allRoles->count() > 1): ?>
                                                <br><small class="text-muted"><?php echo e($allRoles->count()); ?> Active Roles</small>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <?php
                                                $primaryRole = $user->getPrimaryRoleObject();
                                            ?>
                                            <?php if($primaryRole): ?>
                                                <span class="badge bg-primary"><?php echo e($primaryRole->display_name); ?></span>
                                            <?php else: ?>
                                                <span class="text-muted">No Role</span>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($user->getAssignmentLocation()): ?>
                                            <span class="badge bg-info"><?php echo e($user->getAssignmentLocation()->name); ?></span>
                                        <?php elseif($user->location): ?>
                                            <span class="badge bg-info"><?php echo e($user->location->name); ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">No Location</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php
                                            $activeAssignments = $user->getActiveAssignments();
                                        ?>
                                        <?php if($activeAssignments && $activeAssignments->count() > 0): ?>
                                            <?php $__currentLoopData = $activeAssignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php if($assignment->post): ?>
                                                    <span class="badge bg-info me-1 mb-1"><?php echo e($assignment->post->user); ?></span>
                                                <?php endif; ?>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            <?php if($activeAssignments->count() > 1): ?>
                                                <br><small class="text-muted"><?php echo e($activeAssignments->count()); ?> Posts</small>
                                            <?php endif; ?>
                                        <?php elseif($user->hierarchy): ?>
                                            <?php
                                                $levelColors = [
                                                    'project_manager' => 'danger',
                                                    'assistant_manager' => 'warning',
                                                    'engineering_manager' => 'success',
                                                    'hr_manager' => 'primary',
                                                    'employee' => 'secondary'
                                                ];
                                            ?>
                                            <span class="badge bg-<?php echo e($levelColors[$user->hierarchy->position_level] ?? 'secondary'); ?>">
                                                <?php echo e(ucwords(str_replace('_', ' ', $user->hierarchy->position_level))); ?>

                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted">No Position</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php
                                            $assignmentDepartments = $user->getAssignmentDepartments();
                                        ?>
                                        <?php if($assignmentDepartments && $assignmentDepartments->count() > 0): ?>
                                            <?php $__currentLoopData = $assignmentDepartments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $department): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <span class="badge bg-secondary me-1"><?php echo e($department->name); ?></span>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php elseif($user->hierarchy && $user->hierarchy->newDepartment): ?>
                                            <span class="badge bg-secondary"><?php echo e($user->hierarchy->newDepartment->name); ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">No Department</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php
                                            $assignmentWings = $user->getAssignmentWings();
                                        ?>
                                        <?php if($assignmentWings && $assignmentWings->count() > 0): ?>
                                            <?php $__currentLoopData = $assignmentWings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $wing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <span class="badge bg-warning me-1"><?php echo e($wing->name); ?></span>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php else: ?>
                                            <span class="text-muted">No Wings</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php
                                            $assignmentManagers = $user->getAssignmentManagers();
                                        ?>
                                        <?php if($assignmentManagers && $assignmentManagers->count() > 0): ?>
                                            <?php $__currentLoopData = $assignmentManagers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $manager): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <span class="badge bg-success me-1"><?php echo e($manager->name); ?></span>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        <?php elseif($user->hierarchy && $user->hierarchy->manager): ?>
                                            <span class="badge bg-success"><?php echo e($user->hierarchy->manager->name); ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">No Manager</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php
                                            $permissions = $user->getAllPermissions();
                                        ?>
                                        <span class="badge bg-success"><?php echo e($permissions->count()); ?> permissions</span>
                                    </td>
                                    <td><?php echo e($user->created_at->format('d M Y')); ?></td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="<?php echo e(route('users.show', $user)); ?>" class="btn btn-sm btn-outline-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <?php if(auth()->user()->canAccessMenu('manage_users')): ?>
                                                <a href="<?php echo e(route('users.edit', $user)); ?>" class="btn btn-sm btn-outline-warning">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <?php if($user->id !== 1): ?>
                                                    <small class="text-muted">Delete via HR Employee Management</small>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/users/index.blade.php ENDPATH**/ ?>