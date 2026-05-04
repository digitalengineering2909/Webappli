<?php $__env->startSection('content'); ?>
<div class="container-fluid">

    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">
                <i class="fas fa-tasks text-warning me-2"></i>Manage Purchase Requests
            </h1>
            <p class="text-muted mb-0">Review and approve / reject incoming purchase requests</p>
        </div>
        <a href="<?php echo e(route('employee.portal.index')); ?>" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>Back to Portal
        </a>
    </div>

    
    <ul class="nav nav-tabs mb-4" id="approvalTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link <?php echo e(!request('tab') || request('tab') == 'regular' ? 'active' : ''); ?>" 
                    id="regular-tab" data-bs-toggle="tab" data-bs-target="#regular" type="button" role="tab">
                <i class="fas fa-file-invoice me-2"></i>Regular Requests
                <?php if($stats['pending'] > 0): ?>
                    <span class="badge bg-warning ms-1"><?php echo e($stats['pending']); ?></span>
                <?php endif; ?>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link <?php echo e(request('tab') == 'non-gst' ? 'active' : ''); ?>" 
                    id="non-gst-tab" data-bs-toggle="tab" data-bs-target="#non-gst" type="button" role="tab">
                <i class="fas fa-user-check me-2"></i>NON GST Multi-Level Approval
                <?php if(($nonGstStats['pending_location_head'] ?? 0) + ($nonGstStats['pending_hr'] ?? 0) + ($nonGstStats['pending_director'] ?? 0) > 0): ?>
                    <span class="badge bg-warning ms-1"><?php echo e(($nonGstStats['pending_location_head'] ?? 0) + ($nonGstStats['pending_hr'] ?? 0) + ($nonGstStats['pending_director'] ?? 0)); ?></span>
                <?php endif; ?>
            </button>
        </li>
    </ul>

    <div class="tab-content" id="approvalTabsContent">

    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            <i class="fas fa-check-circle me-2"></i><?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    
    <div class="tab-pane fade <?php echo e(!request('tab') || request('tab') == 'regular' ? 'show active' : ''); ?>" 
         id="regular" role="tabpanel">
        
        
        <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Requests</div>
                    <div class="h4 font-weight-bold text-gray-800"><?php echo e($stats['total']); ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pending</div>
                    <div class="h4 font-weight-bold text-gray-800"><?php echo e($stats['pending']); ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Approved</div>
                    <div class="h4 font-weight-bold text-gray-800"><?php echo e($stats['approved']); ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Rejected</div>
                    <div class="h4 font-weight-bold text-gray-800"><?php echo e($stats['rejected']); ?></div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('purchase-request.manage')); ?>" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-bold">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="pending"  <?php echo e(request('status') === 'pending'  ? 'selected' : ''); ?>>Pending</option>
                        <option value="approved" <?php echo e(request('status') === 'approved' ? 'selected' : ''); ?>>Approved</option>
                        <option value="rejected" <?php echo e(request('status') === 'rejected' ? 'selected' : ''); ?>>Rejected</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Location</label>
                    <select name="location_id" class="form-select">
                        <option value="">All Locations</option>
                        <?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($loc->id); ?>" <?php echo e(request('location_id') == $loc->id ? 'selected' : ''); ?>>
                                <?php echo e($loc->name); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter me-1"></i>Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    
    <div class="card shadow border-0">
        <div class="card-body p-0">
            <?php if($requests->count() > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-dark text-white">
                            <tr>
                                <th class="ps-4">#</th>
                                <th>Employee</th>
                                <th>Date</th>
                                <th>Project / Client</th>
                                <th>Amount</th>
                                <th>Description</th>
                                <th>Attachment</th>
                                <?php if(auth()->user()->isAdmin() || auth()->user()->hasPermission('hr') || $isLocationHead): ?>
                                    <th>Location Head</th>
                                    <th>HR Manager</th>
                                    <th>Director</th>
                                <?php endif; ?>
                                <th>Status</th>
                                <th class="pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $requests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $req): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $isHighValue = ($req->amount >= 50000);
                                    // Permissions for multilevel (for GST >= 50k) AND single approval
                                    $canApproveAsLH = auth()->user()->isAdmin() || ($isLocationHead && in_array($req->location_id, $locationHeadLocationIds));
                                    $canApproveAsHR = auth()->user()->isAdmin() || auth()->user()->hasPermission('hr');
                                    $canApproveAsDirector = auth()->user()->isAdmin();
                                    
                                    // Anyone of these can approve < 50k
                                    $canApproveSingle = $canApproveAsLH || $canApproveAsHR || auth()->user()->isAdmin();
                                ?>
                                <tr class="<?php echo e($req->status === 'pending' ? 'table-warning' : ''); ?>">
                                    <td class="ps-4 text-muted small"><?php echo e($req->id); ?></td>
                                    <td>
                                        <div class="fw-bold"><?php echo e($req->employee->name ?? '—'); ?></div>
                                        <small class="text-muted"><?php echo e($req->employee->employee_id ?? ''); ?></small>
                                        <br><small class="text-muted"><?php echo e($req->location->name ?? '—'); ?></small>
                                    </td>
                                    <td><?php echo e($req->request_date->format('d M Y')); ?></td>
                                    <td>
                                        <div class="fw-bold"><?php echo e($req->project_name); ?></div>
                                        <small class="text-muted"><?php echo e($req->client_name); ?></small>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-success">₹<?php echo e(number_format($req->amount, 2)); ?></div>
                                        <span class="badge border border-<?php echo e($req->gst_type == 'GST' ? 'primary text-primary' : 'secondary text-secondary'); ?> px-1 py-0 small">
                                            <?php echo e($req->gst_type ?: '—'); ?>

                                        </span>
                                    </td>
                                    <td>
                                        <span class="text-muted small" title="<?php echo e($req->description); ?>">
                                            <?php echo e(Str::limit($req->description, 40)); ?>

                                        </span>
                                    </td>
                                    <td>
                                        <?php if($req->attachment): ?>
                                            <a href="<?php echo e(asset('storage/' . $req->attachment)); ?>" target="_blank"
                                               class="btn btn-sm btn-outline-<?php echo e($req->attachment_type === 'pdf' ? 'danger' : 'primary'); ?>">
                                                <i class="fas fa-file<?php echo e($req->attachment_type === 'pdf' ? '-pdf' : '-image'); ?>"></i>
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>

                                    
                                    <?php if(auth()->user()->isAdmin() || auth()->user()->hasPermission('hr') || $isLocationHead): ?>
                                    <td>
                                        <?php if(!$isHighValue): ?>
                                            <span class="text-muted small">N/A</span>
                                        <?php else: ?>
                                            <?php if($req->location_head_approval_status === 'pending'): ?>
                                                <?php if($canApproveAsLH): ?>
                                                    <button type="button" class="btn btn-xs btn-warning" data-bs-toggle="modal" data-bs-target="#locationHeadModal<?php echo e($req->id); ?>">
                                                        Pending
                                                    </button>
                                                <?php else: ?>
                                                    <span class="badge bg-warning">Pending</span>
                                                <?php endif; ?>
                                            <?php elseif($req->location_head_approval_status === 'approved'): ?>
                                                <span class="badge bg-success">Approved</span>
                                                <?php if($req->locationHeadApprover): ?>
                                                    <br><small class="text-muted"><?php echo e($req->locationHeadApprover->name); ?></small>
                                                <?php endif; ?>
                                            <?php elseif($req->location_head_approval_status === 'rejected'): ?>
                                                <span class="badge bg-danger">Rejected</span>
                                                <?php if($req->locationHeadApprover): ?>
                                                    <br><small class="text-danger">By: <?php echo e($req->locationHeadApprover->name); ?></small>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if(!$isHighValue): ?>
                                            <span class="text-muted small">N/A</span>
                                        <?php else: ?>
                                            <?php if($req->hr_approval_status === 'pending'): ?>
                                                <?php if($req->location_head_approval_status !== 'approved'): ?>
                                                    <span class="badge bg-secondary">Wait LH</span>
                                                <?php elseif($canApproveAsHR): ?>
                                                    <button type="button" class="btn btn-xs btn-info" data-bs-toggle="modal" data-bs-target="#hrModal<?php echo e($req->id); ?>">
                                                        Pending
                                                    </button>
                                                <?php else: ?>
                                                    <span class="badge bg-info">Pending</span>
                                                <?php endif; ?>
                                            <?php elseif($req->hr_approval_status === 'approved'): ?>
                                                <span class="badge bg-success">Approved</span>
                                                <?php if($req->hrApprover): ?>
                                                    <br><small class="text-muted"><?php echo e($req->hrApprover->name); ?></small>
                                                <?php endif; ?>
                                            <?php elseif($req->hr_approval_status === 'rejected'): ?>
                                                <span class="badge bg-danger">Rejected</span>
                                                <?php if($req->hrApprover): ?>
                                                    <br><small class="text-danger">By: <?php echo e($req->hrApprover->name); ?></small>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if(!$isHighValue): ?>
                                            <span class="text-muted small">N/A</span>
                                        <?php else: ?>
                                            <?php if($req->director_approval_status === 'pending'): ?>
                                                <?php if($req->hr_approval_status !== 'approved'): ?>
                                                    <span class="badge bg-secondary">Wait HR</span>
                                                <?php elseif($canApproveAsDirector): ?>
                                                    <button type="button" class="btn btn-xs btn-primary" data-bs-toggle="modal" data-bs-target="#directorModal<?php echo e($req->id); ?>">
                                                        Pending
                                                    </button>
                                                <?php else: ?>
                                                    <span class="badge bg-primary">Pending</span>
                                                <?php endif; ?>
                                            <?php elseif($req->director_approval_status === 'approved'): ?>
                                                <span class="badge bg-success">Approved</span>
                                                <?php if($req->directorApprover): ?>
                                                    <br><small class="text-muted"><?php echo e($req->directorApprover->name); ?></small>
                                                <?php endif; ?>
                                            <?php elseif($req->director_approval_status === 'rejected'): ?>
                                                <span class="badge bg-danger">Rejected</span>
                                                <?php if($req->directorApprover): ?>
                                                    <br><small class="text-danger">By: <?php echo e($req->directorApprover->name); ?></small>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                    <?php endif; ?>

                                    <td>
                                        <span class="badge bg-<?php echo e($req->getStatusBadgeClass()); ?> px-2 py-1">
                                            <?php echo e(ucfirst($req->status)); ?>

                                        </span>
                                        <?php if($req->reviewer && $req->status !== 'pending'): ?>
                                            <br><small class="text-muted"><strong>By:</strong> <?php echo e($req->reviewer->name); ?></small>
                                        <?php endif; ?>
                                        <?php if($isHighValue && $req->status === 'pending'): ?>
                                            <?php if($req->director_approval_status === 'approved'): ?>  <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                    <td class="pe-4 text-nowrap">
                                        <?php if($req->status === 'pending'): ?>
                                            <?php if(!$isHighValue): ?>
                                                <?php if($canApproveSingle): ?>
                                                    <button type="button" class="btn btn-sm btn-success mb-1"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#actionModal"
                                                            data-id="<?php echo e($req->id); ?>"
                                                            data-action="approve"
                                                            data-project="<?php echo e($req->project_name); ?>">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                            <?php if(!$isHighValue): ?>
                                                <button type="button" class="btn btn-sm btn-danger mb-1"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#actionModal"
                                                        data-id="<?php echo e($req->id); ?>"
                                                        data-action="reject"
                                                        data-project="<?php echo e($req->project_name); ?>">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            <?php endif; ?>
                                        <?php elseif($req->status === 'rejected'): ?>
                                            <form action="<?php echo e(route('purchase-request.destroy', $req->id)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to permanently delete this rejected request?');">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-center py-3">
                    <?php echo e($requests->links()); ?>

                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No purchase requests found</h5>
                    <p class="text-muted">Try adjusting the filters above.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    </div> 

    
    <div class="tab-pane fade <?php echo e(request('tab') == 'non-gst' ? 'show active' : ''); ?>" 
         id="non-gst" role="tabpanel">
        
        
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm bg-warning bg-opacity-10">
                    <div class="card-body text-center">
                        <div class="text-warning fw-bold small mb-1">Pending Location Head</div>
                        <div class="h3 fw-bold text-dark mb-0"><?php echo e($nonGstStats['pending_location_head'] ?? 0); ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm bg-info bg-opacity-10">
                    <div class="card-body text-center">
                        <div class="text-info fw-bold small mb-1">Pending HR</div>
                        <div class="h3 fw-bold text-dark mb-0"><?php echo e($nonGstStats['pending_hr'] ?? 0); ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm bg-success bg-opacity-10">
                    <div class="card-body text-center">
                        <div class="text-success fw-bold small mb-1">Pending Director</div>
                        <div class="h3 fw-bold text-dark mb-0"><?php echo e($nonGstStats['pending_director'] ?? 0); ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm bg-primary bg-opacity-10">
                    <div class="card-body text-center">
                        <div class="text-primary fw-bold small mb-1">Completed</div>
                        <div class="h3 fw-bold text-dark mb-0"><?php echo e($nonGstStats['completed'] ?? 0); ?></div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-light py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-primary">
                    <i class="fas fa-filter me-2"></i>Filter by Status
                </h6>
                <div class="btn-group" role="group">
                    <a href="?tab=non-gst&status=all" 
                       class="btn btn-sm <?php echo e((request('tab') == 'non-gst' && (!request('status') || request('status') == 'all')) ? 'btn-primary' : 'btn-outline-primary'); ?>">
                        All
                    </a>
                    <a href="?tab=non-gst&status=pending_location_head" 
                       class="btn btn-sm <?php echo e(request('status') == 'pending_location_head' ? 'btn-warning' : 'btn-outline-warning'); ?>">
                        Pending LH
                    </a>
                    <a href="?tab=non-gst&status=pending_hr" 
                       class="btn btn-sm <?php echo e(request('status') == 'pending_hr' ? 'btn-info' : 'btn-outline-info'); ?>">
                        Pending HR
                    </a>
                    <a href="?tab=non-gst&status=pending_director" 
                       class="btn btn-sm <?php echo e(request('status') == 'pending_director' ? 'btn-success' : 'btn-outline-success'); ?>">
                        Pending Director
                    </a>
                </div>
            </div>
        </div>

        
        <div class="card shadow border-0">
            <div class="card-body p-0">
                <?php if($nonGstRequests->count() > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">ID</th>
                                    <th>Employee</th>
                                    <th>Date</th>
                                    <th>Project / Client</th>
                                    <th>Amount</th>
                                    <th>Description</th>
                                    <th>Attachment</th>
                                    <?php if(auth()->user()->isAdmin() || auth()->user()->hasPermission('hr')): ?>
                                        <th>Location Head</th>
                                    <?php endif; ?>
                                    <?php if(auth()->user()->isAdmin() || auth()->user()->hasPermission('hr')): ?>
                                        <th>HR Manager</th>
                                    <?php endif; ?>
                                    <?php if(auth()->user()->isAdmin()): ?>
                                        <th>Director</th>
                                    <?php endif; ?>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $nonGstRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $req): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <?php
                                        // Admin can approve as Location Head from any location
                                        // HR Manager and Location Heads can only approve from their assigned locations
                                        $canApproveAsLH = auth()->user()->isAdmin() || ($isLocationHead && in_array($req->location_id, $locationHeadLocationIds));
                                        
                                        // Admin and HR Manager can approve as HR Manager
                                        $canApproveAsHR = auth()->user()->isAdmin() || auth()->user()->hasPermission('hr');
                                        
                                        $canApproveAsDirector = auth()->user()->isAdmin(); // Only Admin can approve as Director
                                        
                                        $rowClass = '';
                                        if($req->status === 'pending') $rowClass = 'table-warning';
                                        elseif($req->status === 'approved') $rowClass = 'table-success';
                                        elseif($req->status === 'rejected') $rowClass = 'table-danger';
                                    ?>
                                    <tr class="<?php echo e($rowClass); ?>">
                                        <td class="ps-4">
                                            <span class="badge bg-primary">#<?php echo e($req->id); ?></span>
                                        </td>
                                        <td>
                                            <strong><?php echo e($req->employee->name ?? 'N/A'); ?></strong>
                                            <div class="text-muted small"><?php echo e($req->employee->employee_id ?? ''); ?></div>
                                            <small class="text-muted"><?php echo e($req->location->name ?? ''); ?></small>
                                        </td>
                                        <td><?php echo e($req->request_date->format('d M Y')); ?></td>
                                        <td>
                                            <div class="fw-bold"><?php echo e($req->project_name); ?></div>
                                            <small class="text-muted"><?php echo e($req->client_name); ?></small>
                                        </td>
                                        <td>
                                            <span class="badge bg-dark">₹<?php echo e(number_format($req->amount, 2)); ?></span>
                                        </td>
                                        <td>
                                            <span class="text-muted small" title="<?php echo e($req->description); ?>">
                                                <?php echo e(Str::limit($req->description, 50)); ?>

                                            </span>
                                        </td>
                                        <td>
                                            <?php if($req->attachment): ?>
                                                <?php if($req->attachment_type === 'pdf'): ?>
                                                    <a href="<?php echo e(asset('storage/' . $req->attachment)); ?>" target="_blank"
                                                       class="btn btn-sm btn-outline-danger">
                                                        <i class="fas fa-file-pdf"></i>
                                                    </a>
                                                <?php else: ?>
                                                    <a href="<?php echo e(asset('storage/' . $req->attachment)); ?>" target="_blank"
                                                       class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-image"></i>View
                                                    </a>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span class="text-muted">—</span>
                                            <?php endif; ?>
                                        </td>

                                        
                                        <?php if(auth()->user()->isAdmin() || auth()->user()->hasPermission('hr') || $isLocationHead): ?>
                                        <td>
                                            <?php if($req->location_head_approval_status === 'pending'): ?>
                                                <?php if($canApproveAsLH): ?>
                                                    <button type="button" class="btn btn-sm btn-warning" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#locationHeadModal<?php echo e($req->id); ?>">
                                                        <i class="fas fa-clock me-1"></i>Pending
                                                    </button>
                                                <?php else: ?>
                                                    <span class="badge bg-warning">Pending</span>
                                                <?php endif; ?>
                                            <?php elseif($req->location_head_approval_status === 'approved'): ?>
                                                <span class="badge bg-success">Approved</span>
                                                <?php if($req->locationHeadApprover): ?>
                                                    <br><small class="text-muted"><?php echo e($req->locationHeadApprover->name); ?></small>
                                                    <?php if($req->location_head_approved_at): ?>
                                                        <br><small class="text-muted"><?php echo e($req->location_head_approved_at->format('d M Y h:i A')); ?></small>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            <?php elseif(is_null($req->location_head_approval_status) && $req->status === 'rejected' && ($req->hr_approval_status === 'rejected' || $req->director_approval_status === 'rejected')): ?>
                                                
                                                <span class="badge bg-danger">
                                                    <i class="fas fa-times-circle me-1"></i>Overruled
                                                </span>
                                                <?php if($req->hr_approval_status === 'rejected' && $req->hrApprover): ?>
                                                    <br><small class="text-danger"><strong>By HR:</strong> <?php echo e($req->hrApprover->name); ?></small>
                                                    <?php if($req->hr_notes): ?>
                                                        <br><small class="text-muted"><em><?php echo e(Str::limit($req->hr_notes, 40)); ?></em></small>
                                                    <?php endif; ?>
                                                <?php elseif($req->director_approval_status === 'rejected' && $req->directorApprover): ?>
                                                    <br><small class="text-danger"><strong>By Director:</strong> <?php echo e($req->directorApprover->name); ?></small>
                                                    <?php if($req->director_notes): ?>
                                                        <br><small class="text-muted"><em><?php echo e(Str::limit($req->director_notes, 40)); ?></em></small>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            <?php elseif($req->location_head_approval_status === 'rejected'): ?>
                                                <?php if($req->is_editable && $req->status === 'rejected'): ?>
                                                    <span class="badge bg-info">
                                                        <i class="fas fa-edit me-1"></i>Requested by Employee
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger">Rejected</span>
                                                <?php endif; ?>
                                                <?php if($req->locationHeadApprover): ?>
                                                    <br><small class="<?php echo e($req->is_editable && $req->status === 'rejected' ? 'text-info' : 'text-danger'); ?>"><strong><?php echo e($req->is_editable && $req->status === 'rejected' ? 'Requested by:' : 'Rejected by:'); ?></strong> <?php echo e($req->locationHeadApprover->name); ?></small>
                                                    <?php if($req->location_head_approved_at): ?>
                                                        <br><small class="text-muted"><?php echo e($req->location_head_approved_at->format('d M Y h:i A')); ?></small>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                                <?php if($req->location_head_notes): ?>
                                                    <br><small class="text-muted"><em><?php echo e(Str::limit($req->location_head_notes, 50)); ?></em></small>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">N/A</span>
                                            <?php endif; ?>
                                        </td>
                                        <?php endif; ?>

                                        
                                        <?php if(auth()->user()->isAdmin() || auth()->user()->hasPermission('hr')): ?>
                                        <td>
                                            <?php if($req->hr_approval_status === 'pending'): ?>
                                                <?php if($req->location_head_approval_status !== 'approved'): ?>
                                                    <span class="badge bg-secondary">Waiting LH</span>
                                                    <br><small class="text-muted small">After LH approves</small>
                                                <?php elseif($canApproveAsHR): ?>
                                                    <button type="button" class="btn btn-sm btn-info" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#hrModal<?php echo e($req->id); ?>">
                                                        <i class="fas fa-clock me-1"></i>Pending
                                                    </button>
                                                <?php else: ?>
                                                    <span class="badge bg-info">Pending</span>
                                                <?php endif; ?>
                                            <?php elseif($req->hr_approval_status === 'approved'): ?>
                                                <span class="badge bg-success">Approved</span>
                                                <?php if($req->hrApprover): ?>
                                                    <br><small class="text-muted"><?php echo e($req->hrApprover->name); ?></small>
                                                    <?php if($req->hr_approved_at): ?>
                                                        <br><small class="text-muted"><?php echo e($req->hr_approved_at->format('d M Y h:i A')); ?></small>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            <?php elseif($req->hr_approval_status === 'rejected'): ?>
                                                <span class="badge bg-danger">Rejected</span>
                                                <?php if($req->hrApprover): ?>
                                                    <br><small class="text-danger"><strong>By:</strong> <?php echo e($req->hrApprover->name); ?></small>
                                                <?php endif; ?>
                                                <?php if($req->hr_notes): ?>
                                                    <br><small class="text-muted"><em><?php echo e(Str::limit($req->hr_notes, 40)); ?></em></small>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </td>
                                        <?php endif; ?>

                                        
                                        <?php if(auth()->user()->isAdmin()): ?>
                                        <td>
                                            <?php if($req->director_approval_status === 'pending'): ?>
                                                <?php if($req->hr_approval_status !== 'approved' && $req->location_head_approval_status !== 'approved'): ?>
                                                    <span class="badge bg-secondary">Waiting</span>
                                                    <br><small class="text-muted small">After LH & HR approve</small>
                                                <?php elseif($canApproveAsDirector): ?>
                                                    <button type="button" class="btn btn-sm btn-primary" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#directorModal<?php echo e($req->id); ?>">
                                                        <i class="fas fa-clock me-1"></i>Pending
                                                    </button>
                                                <?php else: ?>
                                                    <span class="badge bg-primary">Pending</span>
                                                <?php endif; ?>
                                            <?php elseif($req->director_approval_status === 'approved'): ?>
                                                <span class="badge bg-success">Approved</span>
                                                <?php if($req->directorApprover): ?>
                                                    <br><small class="text-muted"><?php echo e($req->directorApprover->name); ?></small>
                                                    <?php if($req->director_approved_at): ?>
                                                        <br><small class="text-muted"><?php echo e($req->director_approved_at->format('d M Y h:i A')); ?></small>
                                                    <?php endif; ?>
                                                <?php endif; ?>
                                            <?php elseif($req->director_approval_status === 'rejected'): ?>
                                                <span class="badge bg-danger">Rejected</span>
                                                <?php if($req->directorApprover): ?>
                                                    <br><small class="text-danger"><strong>By:</strong> <?php echo e($req->directorApprover->name); ?></small>
                                                <?php endif; ?>
                                                <?php if($req->director_notes): ?>
                                                    <br><small class="text-muted"><em><?php echo e(Str::limit($req->director_notes, 40)); ?></em></small>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </td>
                                        <?php endif; ?>

                                        
                                        <td>
                                            <?php if($req->status === 'pending'): ?>
                                                <?php if($req->director_approval_status === 'approved'): ?>
                                                    <span class="badge bg-success">
                                                        <i class="fas fa-check-circle me-1"></i>Approved
                                                    </span>
                                                <?php elseif($req->hr_approval_status === 'approved'): ?>
                                                    <span class="badge bg-info">
                                                        <i class="fas fa-hourglass-half me-1"></i>With Director
                                                    </span>
                                                <?php elseif($req->location_head_approval_status === 'approved'): ?>
                                                    <span class="badge bg-warning">
                                                        <i class="fas fa-hourglass-start me-1"></i>With HR
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning">
                                                        <i class="fas fa-hourglass-start me-1"></i>With LH
                                                    </span>
                                                <?php endif; ?>
                                            <?php elseif($req->status === 'approved'): ?>
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check-circle me-1"></i>Final Approved
                                                </span>
                                            <?php elseif($req->status === 'rejected'): ?>
                                                <div class="d-flex align-items-center gap-2">
                                                    <span class="badge bg-danger">
                                                        <i class="fas fa-times-circle me-1"></i>Rejected
                                                    </span>
                                                    <?php if($req->is_editable): ?>
                                                        <span class="badge bg-info" title="Employee can edit and resubmit">
                                                            <i class="fas fa-edit me-1"></i>Editable
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="badge bg-secondary" title="Cannot edit - must create new request">
                                                            <i class="fas fa-lock me-1"></i>Not Editable
                                                        </span>
                                                    <?php endif; ?>
                                                    <form action="<?php echo e(route('purchase-request.destroy', $req->id)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to permanently delete this rejected request?');">
                                                        <?php echo csrf_field(); ?>
                                                        <?php echo method_field('DELETE'); ?>
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                                <?php
                                                    $rejectionNotes = $req->location_head_notes ?? $req->hr_notes ?? $req->director_notes ?? null;
                                                ?>
                                                <?php if($rejectionNotes): ?>
                                                    <br><small class="text-muted"><em><i class="fas fa-comment me-1"></i><?php echo e(Str::limit($rejectionNotes, 50)); ?></em></small>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-5">
                                            <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                                            <p class="text-muted">No requests pending multi-level approval.</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <?php if($nonGstRequests->hasPages()): ?>
                    <div class="d-flex justify-content-center py-3">
                        <?php echo e($nonGstRequests->links()); ?>

                    </div>
                    <?php endif; ?>
                    
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-check-circle fa-3x text-success mb-3 d-block"></i>
                        <h5 class="text-muted">All caught up!</h5>
                        <p class="text-muted">No requests requiring multi-level approval at the moment.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div> 

    </div> 
</div>


<?php $__currentLoopData = $nonGstRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $req): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php if(auth()->user()->isAdmin() || auth()->user()->hasPermission('hr') || $isLocationHead): ?>
    <div class="modal fade" id="locationHeadModal<?php echo e($req->id); ?>" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title"><i class="fas fa-user-tie me-2"></i>Location Head Approval</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="<?php echo e(route('purchase-request.location-head-approve', $req->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="location_head_approval_status" value="approved">
                    <div class="modal-body">
                        <div class="alert alert-light border">
                            <strong>Request #<?php echo e($req->id); ?></strong><br>
                            <strong>Employee:</strong> <?php echo e($req->employee->name); ?><br>
                            <strong>Amount:</strong> ₹<?php echo e(number_format($req->amount, 2)); ?><br>
                            <strong>Project:</strong> <?php echo e($req->project_name); ?>

                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Approval Notes (Optional)</label>
                            <textarea name="location_head_notes" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success"><i class="fas fa-check me-1"></i>Approve</button>
                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectLHModal<?php echo e($req->id); ?>"><i class="fas fa-times me-1"></i>Reject</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="rejectLHModal<?php echo e($req->id); ?>" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="fas fa-times-circle me-2"></i>Reject Request</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="<?php echo e(route('purchase-request.location-head-approve', $req->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="location_head_approval_status" value="rejected">
                    <div class="modal-body">
                        <div class="alert alert-danger d-flex align-items-center">
                            <i class="fas fa-exclamation-triangle me-2 fs-4"></i>
                            <div>
                                <strong>Warning:</strong> Rejecting this request will reset all subsequent approvals.
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Rejection Type <span class="text-danger">*</span></label>
                            <div class="card border-0">
                                <div class="card-body">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="radio" name="is_editable" id="lhEditable<?php echo e($req->id); ?>" value="editable" checked>
                                        <label class="form-check-label" for="lhEditable<?php echo e($req->id); ?>">
                                            <strong class="text-primary">Editable</strong> - Employee can edit and resubmit this request
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="is_editable" id="lhNotEditable<?php echo e($req->id); ?>" value="not_editable">
                                        <label class="form-check-label" for="lhNotEditable<?php echo e($req->id); ?>">
                                            <strong class="text-danger">Not Editable</strong> - Permanently rejected, employee must create new request
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Rejection Reason <span class="text-danger">*</span></label>
                            <textarea name="location_head_notes" class="form-control" rows="3" required placeholder="Please provide a reason for rejection..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger"><i class="fas fa-times me-1"></i>Confirm Rejection</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

    
    <?php if(auth()->user()->isAdmin() || auth()->user()->hasPermission('hr')): ?>
    <div class="modal fade" id="hrModal<?php echo e($req->id); ?>" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title"><i class="fas fa-user-tie me-2"></i>HR Manager Approval</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="<?php echo e(route('purchase-request.hr-approve', $req->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="hr_approval_status" value="approved">
                    <div class="modal-body">
                        <div class="alert alert-light border">
                            <strong>Request #<?php echo e($req->id); ?></strong><br>
                            <strong>Employee:</strong> <?php echo e($req->employee->name); ?><br>
                            <strong>Amount:</strong> ₹<?php echo e(number_format($req->amount, 2)); ?><br>
                            <strong>Project:</strong> <?php echo e($req->project_name); ?>

                            <?php if($req->location_head_approval_status === 'approved' && $req->locationHeadApprover): ?>
                                <hr class="my-2">
                                <small class="text-success"><strong>Approved by LH:</strong> <?php echo e($req->locationHeadApprover->name); ?></small>
                            <?php endif; ?>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Approval Notes (Optional)</label>
                            <textarea name="hr_notes" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success"><i class="fas fa-check me-1"></i>Approve</button>
                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectHRModal<?php echo e($req->id); ?>"><i class="fas fa-times me-1"></i>Reject</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="rejectHRModal<?php echo e($req->id); ?>" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="fas fa-times-circle me-2"></i>Reject Request</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="<?php echo e(route('purchase-request.hr-approve', $req->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="hr_approval_status" value="rejected">
                    <div class="modal-body">
                        <div class="alert alert-danger d-flex align-items-center">
                            <i class="fas fa-exclamation-triangle me-2 fs-4"></i>
                            <div>
                                <strong>Warning:</strong> Rejecting this request will reset Location Head and Director approvals.
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Rejection Type <span class="text-danger">*</span></label>
                            <div class="card border-0">
                                <div class="card-body">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="radio" name="is_editable" id="hrEditable<?php echo e($req->id); ?>" value="editable" checked>
                                        <label class="form-check-label" for="hrEditable<?php echo e($req->id); ?>">
                                            <strong class="text-primary">Editable</strong> - Employee can edit and resubmit this request
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="is_editable" id="hrNotEditable<?php echo e($req->id); ?>" value="not_editable">
                                        <label class="form-check-label" for="hrNotEditable<?php echo e($req->id); ?>">
                                            <strong class="text-danger">Not Editable</strong> - Permanently rejected, employee must create new request
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Rejection Reason <span class="text-danger">*</span></label>
                            <textarea name="hr_notes" class="form-control" rows="3" required placeholder="Please provide a reason for rejection..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger"><i class="fas fa-times me-1"></i>Confirm Rejection</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

    
    <?php if(auth()->user()->isAdmin()): ?>
    <div class="modal fade" id="directorModal<?php echo e($req->id); ?>" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-user-tie me-2"></i>Director Approval</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="<?php echo e(route('purchase-request.director-approve', $req->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="director_approval_status" value="approved">
                    <div class="modal-body">
                        <div class="alert alert-light border">
                            <strong>Request #<?php echo e($req->id); ?></strong><br>
                            <strong>Employee:</strong> <?php echo e($req->employee->name); ?><br>
                            <strong>Amount:</strong> ₹<?php echo e(number_format($req->amount, 2)); ?><br>
                            <strong>Project:</strong> <?php echo e($req->project_name); ?>

                            <?php if($req->location_head_approval_status === 'approved' && $req->locationHeadApprover): ?>
                                <hr class="my-2">
                                <small class="text-success"><strong>LH Approved:</strong> <?php echo e($req->locationHeadApprover->name); ?></small>
                            <?php endif; ?>
                            <?php if($req->hr_approval_status === 'approved' && $req->hrApprover): ?>
                                <hr class="my-2">
                                <small class="text-success"><strong>HR Approved:</strong> <?php echo e($req->hrApprover->name); ?></small>
                            <?php endif; ?>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Approval Notes (Optional)</label>
                            <textarea name="director_notes" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success"><i class="fas fa-check me-1"></i>Approve</button>
                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectDirectorModal<?php echo e($req->id); ?>"><i class="fas fa-times me-1"></i>Reject</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="rejectDirectorModal<?php echo e($req->id); ?>" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="fas fa-times-circle me-2"></i>Reject Request</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form action="<?php echo e(route('purchase-request.director-approve', $req->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="director_approval_status" value="rejected">
                    <div class="modal-body">
                        <div class="alert alert-danger d-flex align-items-center">
                            <i class="fas fa-exclamation-triangle me-2 fs-4"></i>
                            <div>
                                <strong>Warning:</strong> Rejecting this request will reset ALL previous approvals (Location Head & HR).
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Rejection Type <span class="text-danger">*</span></label>
                            <div class="card border-0">
                                <div class="card-body">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="radio" name="is_editable" id="directorEditable<?php echo e($req->id); ?>" value="editable" checked>
                                        <label class="form-check-label" for="directorEditable<?php echo e($req->id); ?>">
                                            <strong class="text-primary">Editable</strong> - Employee can edit and resubmit this request
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="is_editable" id="directorNotEditable<?php echo e($req->id); ?>" value="not_editable">
                                        <label class="form-check-label" for="directorNotEditable<?php echo e($req->id); ?>">
                                            <strong class="text-danger">Not Editable</strong> - Permanently rejected, employee must create new request
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Rejection Reason <span class="text-danger">*</span></label>
                            <textarea name="director_notes" class="form-control" rows="3" required placeholder="Please provide a reason for rejection..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger"><i class="fas fa-times me-1"></i>Confirm Rejection</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


<?php $__currentLoopData = $requests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $req): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <?php $isHighValue = ($req->amount >= 50000); ?>
    <?php if($isHighValue && (auth()->user()->isAdmin() || auth()->user()->hasPermission('hr') || $isLocationHead)): ?>
        
        <div class="modal fade" id="locationHeadModal<?php echo e($req->id); ?>" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-warning">
                        <h5 class="modal-title"><i class="fas fa-user-tie me-2"></i>Location Head Approval (GST)</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="<?php echo e(route('purchase-request.location-head-approve', $req->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="location_head_approval_status" value="approved">
                        <div class="modal-body">
                            <div class="alert alert-light border">
                                <strong>Request #<?php echo e($req->id); ?></strong><br>
                                <strong>Employee:</strong> <?php echo e($req->employee->name); ?><br>
                                <strong>Amount:</strong> ₹<?php echo e(number_format($req->amount, 2)); ?><br>
                                <strong>Project:</strong> <?php echo e($req->project_name); ?>

                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Approval Notes (Optional)</label>
                                <textarea name="location_head_notes" class="form-control" rows="3"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-success"><i class="fas fa-check me-1"></i>Approve</button>
                            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectLHModal<?php echo e($req->id); ?>"><i class="fas fa-times me-1"></i>Reject</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        
        <div class="modal fade" id="rejectLHModal<?php echo e($req->id); ?>" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title"><i class="fas fa-times-circle me-2"></i>Reject Request (GST)</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="<?php echo e(route('purchase-request.location-head-approve', $req->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="location_head_approval_status" value="rejected">
                        <div class="modal-body">
                            <div class="alert alert-danger d-flex align-items-center">
                                <i class="fas fa-exclamation-triangle me-2 fs-4"></i>
                                <div>
                                    <strong>Warning:</strong> Rejecting this request will reset subsequent approvals.
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Rejection Type <span class="text-danger">*</span></label>
                                <div class="card border-0">
                                    <div class="card-body">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="radio" name="is_editable" id="lhEditableGst<?php echo e($req->id); ?>" value="editable" checked>
                                            <label class="form-check-label" for="lhEditableGst<?php echo e($req->id); ?>">
                                                <strong class="text-primary">Editable</strong> - Employee can edit and resubmit
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="is_editable" id="lhNotEditableGst<?php echo e($req->id); ?>" value="not_editable">
                                            <label class="form-check-label" for="lhNotEditableGst<?php echo e($req->id); ?>">
                                                <strong class="text-danger">Not Editable</strong> - Permanently rejected
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Rejection Reason <span class="text-danger">*</span></label>
                                <textarea name="location_head_notes" class="form-control" rows="3" required></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger"><i class="fas fa-times me-1"></i>Confirm Rejection</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        
        <div class="modal fade" id="hrModal<?php echo e($req->id); ?>" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-info text-white">
                        <h5 class="modal-title"><i class="fas fa-user-tie me-2"></i>HR Manager Approval (GST)</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="<?php echo e(route('purchase-request.hr-approve', $req->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="hr_approval_status" value="approved">
                        <div class="modal-body">
                            <div class="alert alert-light border">
                                <strong>Request #<?php echo e($req->id); ?></strong><br>
                                <strong>Employee:</strong> <?php echo e($req->employee->name); ?><br>
                                <strong>Amount:</strong> ₹<?php echo e(number_format($req->amount, 2)); ?><br>
                                <strong>Project:</strong> <?php echo e($req->project_name); ?>

                                <?php if($req->location_head_approval_status === 'approved' && $req->locationHeadApprover): ?>
                                    <hr class="my-2">
                                    <small class="text-success"><strong>Approved by LH:</strong> <?php echo e($req->locationHeadApprover->name); ?></small>
                                <?php endif; ?>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Approval Notes (Optional)</label>
                                <textarea name="hr_notes" class="form-control" rows="3"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-success"><i class="fas fa-check me-1"></i>Approve</button>
                            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectHRModal<?php echo e($req->id); ?>"><i class="fas fa-times me-1"></i>Reject</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        
        <div class="modal fade" id="rejectHRModal<?php echo e($req->id); ?>" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title"><i class="fas fa-times-circle me-2"></i>Reject Request (GST)</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="<?php echo e(route('purchase-request.hr-approve', $req->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="hr_approval_status" value="rejected">
                        <div class="modal-body">
                            <div class="alert alert-danger d-flex align-items-center">
                                <i class="fas fa-exclamation-triangle me-2 fs-4"></i>
                                <div>
                                    <strong>Warning:</strong> Rejecting this will reset previous approvals.
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Rejection Reason <span class="text-danger">*</span></label>
                                <textarea name="hr_notes" class="form-control" rows="3" required></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger">Confirm Rejection</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        
        <div class="modal fade" id="directorModal<?php echo e($req->id); ?>" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title"><i class="fas fa-user-tie me-2"></i>Director Approval (GST)</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="<?php echo e(route('purchase-request.director-approve', $req->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="director_approval_status" value="approved">
                        <div class="modal-body">
                            <div class="alert alert-light border">
                                <strong>Request #<?php echo e($req->id); ?></strong><br>
                                <strong>Employee:</strong> <?php echo e($req->employee->name); ?><br>
                                <strong>Amount:</strong> ₹<?php echo e(number_format($req->amount, 2)); ?><br>
                                <strong>Project:</strong> <?php echo e($req->project_name); ?>

                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Approval Notes (Optional)</label>
                                <textarea name="director_notes" class="form-control" rows="3"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-success"><i class="fas fa-check me-1"></i>Approve</button>
                            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectDirectorModal<?php echo e($req->id); ?>"><i class="fas fa-times me-1"></i>Reject</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        
        <div class="modal fade" id="rejectDirectorModal<?php echo e($req->id); ?>" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title"><i class="fas fa-times-circle me-2"></i>Reject Request (GST)</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="<?php echo e(route('purchase-request.director-approve', $req->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="director_approval_status" value="rejected">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Rejection Reason <span class="text-danger">*</span></label>
                                <textarea name="director_notes" class="form-control" rows="3" required></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger">Confirm Rejection</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>


<div class="modal fade" id="actionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header" id="actionModalHeader">
                <h5 class="modal-title fw-bold" id="actionModalTitle">Confirm Action</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="actionForm" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PATCH'); ?>
                <div class="modal-body">
                    <p id="actionModalBody" class="mb-3"></p>
                    <div class="mb-3">
                        <label for="review_notes" class="form-label fw-bold">Notes / Remarks (optional)</label>
                        <textarea class="form-control" id="review_notes" name="review_notes" rows="3"
                                  placeholder="Add any notes for the employee…"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn" id="actionSubmitBtn">Confirm</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const actionModal = document.getElementById('actionModal');
    actionModal.addEventListener('show.bs.modal', function (event) {
        const button    = event.relatedTarget;
        const id        = button.dataset.id;
        const action    = button.dataset.action;
        const project   = button.dataset.project;

        const header    = document.getElementById('actionModalHeader');
        const title     = document.getElementById('actionModalTitle');
        const body      = document.getElementById('actionModalBody');
        const submitBtn = document.getElementById('actionSubmitBtn');
        const form      = document.getElementById('actionForm');
        const notes     = document.getElementById('review_notes');

        notes.value = '';

        if (action === 'approve') {
            header.className = 'modal-header bg-success text-white';
            title.textContent = 'Approve Request';
            body.innerHTML = `Are you sure you want to <strong>approve</strong> the purchase request for <em>${project}</em>?`;
            submitBtn.className = 'btn btn-success';
            submitBtn.textContent = 'Approve';
            form.action = `/portal/purchase-requests/${id}/approve`;
        } else {
            header.className = 'modal-header bg-danger text-white';
            title.textContent = 'Reject Request';
            body.innerHTML = `Are you sure you want to <strong>reject</strong> the purchase request for <em>${project}</em>?`;
            submitBtn.className = 'btn btn-danger';
            submitBtn.textContent = 'Reject';
            form.action = `/portal/purchase-requests/${id}/reject`;
        }
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/employee/portal/purchase_request/manage.blade.php ENDPATH**/ ?>