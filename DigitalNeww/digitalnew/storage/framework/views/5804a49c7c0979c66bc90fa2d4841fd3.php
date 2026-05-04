

<?php $__env->startSection('content'); ?>
<!-- DataTable CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<style>
    #projectsTable {
        width: 100% !important;
        table-layout: fixed;
    }
    #projectsTable th,
    #projectsTable td {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        padding: 8px;
    }
    /* Project Name column - show full text */
    #projectsTable td:nth-child(2) {
        white-space: normal;
        word-wrap: break-word;
        overflow: visible;
        text-overflow: clip;
        max-width: 250px;
    }
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_processing,
    .dataTables_wrapper .dataTables_paginate {
        color: #333;
    }
    
    /* Custom Post Dropdown with Search */
    .post-select-wrapper {
        position: relative;
    }
    .post-search-input {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #dee2e6;
        border-radius: 0.375rem;
        cursor: pointer;
    }
    .post-dropdown-list {
        display: none; /* Hidden by default */
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        max-height: 300px;
        overflow-y: auto;
        border: 1px solid #dee2e6;
        border-radius: 0.375rem;
        background: white;
        z-index: 1000;
        margin-top: 4px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    .post-dropdown-list.show {
        display: block; /* Show when active */
    }
    .post-dropdown-item {
        padding: 10px 15px;
        cursor: pointer;
        border-bottom: 1px solid #f0f0f0;
    }
    .post-dropdown-item:last-child {
        border-bottom: none;
    }
    .post-dropdown-item:hover {
        background-color: #f8f9fa;
    }
    .post-dropdown-item.selected {
        background-color: #0d6efd;
        color: white;
    }
    .post-dropdown-item.hidden {
        display: none !important;
    }
    .post-dropdown-list::-webkit-scrollbar {
        width: 8px;
    }
    .post-dropdown-list::-webkit-scrollbar-track {
        background: #f1f1f1;
    }
    .post-dropdown-list::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 4px;
    }
    .post-dropdown-list::-webkit-scrollbar-thumb:hover {
        background: #555;
    }
    
    /* Status Badge Styles */
    .status-clickable {
        transition: all 0.3s ease;
        user-select: none;
    }
    
    .status-clickable:hover {
        transform: scale(1.1);
        box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    }
    
    .status-clickable:active {
        transform: scale(0.95);
    }
    
    /* Debug: Ensure Actions column is visible */
    #projectsTable th:nth-child(16),
    #projectsTable td:nth-child(16) {
        display: table-cell !important;
        visibility: visible !important;
        width: 120px !important;
        min-width: 120px !important;
    }
</style>
<div class="container mt-4">
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle"></i> <?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle"></i> <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if(auth()->user()->isAdmin()): ?>
        <div class="alert alert-info">
            <i class="fas fa-crown"></i> <strong>Admin Access:</strong> You have access to all posts and can view all projects.
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> <strong>Note:</strong> You can view projects for all posts you are currently assigned to. Projects are tied to posts, not individual employees.
        </div>
    <?php endif; ?>
    
    <!-- Debug button to clear cache if needed -->
    <button type="button" class="btn btn-sm btn-outline-secondary mb-2" onclick="clearDataTableCache()">
        <i class="fas fa-sync"></i> Clear Table Cache
    </button>

    <?php if(auth()->user()->hasPermission('create_projects')): ?>
    <form action="<?php echo e(route('add_project.store')); ?>" method="POST" enctype="multipart/form-data" id="addProjectForm">
                <?php echo csrf_field(); ?>

                <div class="row g-3">
                    <!-- Post Selection -->
                    <?php
                        $isAdmin = auth()->user()->isAdmin();
                        $userAssignments = auth()->user()->getActiveAssignments();
                        
                        // For admin, get ALL active posts from ALL assignments
                        if ($isAdmin) {
                            $allActiveAssignments = \App\Models\Assignment::with(['post.wing', 'post.department', 'location', 'group', 'employee'])
                                ->whereNull('unassigned_at')
                                ->get(); // Removed unique('post_id') to show same post at different locations
                        }
                    ?>
                    
                    <?php if($isAdmin): ?>
                        <!-- Admin: Show ALL posts -->
                        <div class="col-md-12">
                            <label class="form-label">Select Post/Designation <span class="text-danger">*</span></label>
                            <div class="post-select-wrapper">
                                <!-- Search Input -->
                                <input type="text" id="postSearchInput" class="post-search-input form-control" placeholder="🔍 Type to search posts...">
                                
                                <!-- Hidden select for form submission -->
                                <select name="post_id" id="post_id" style="display: none;" required>
                                    <option value="">-- Select Post --</option>
                                    <?php $__currentLoopData = $allActiveAssignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($assignment->post_id); ?>" 
                                                data-post-name="<?php echo e($assignment->post->user); ?>"
                                                data-wing-id="<?php echo e($assignment->wing_id); ?>"
                                                data-wing-name="<?php echo e($assignment->post->wing->name ?? 'N/A'); ?>"
                                                data-department-id="<?php echo e($assignment->department_id); ?>"
                                                data-department-name="<?php echo e($assignment->post->department->name ?? 'N/A'); ?>"
                                                data-location-id="<?php echo e($assignment->location_id); ?>"
                                                data-location-name="<?php echo e($assignment->location->name ?? 'N/A'); ?>">
                                            <?php echo e($assignment->post->user); ?> (<?php echo e($assignment->group->name); ?>) - <?php echo e($assignment->employee->name); ?>

                                        </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                                
                                <!-- Dropdown List -->
                                <div class="post-dropdown-list">
                                    <?php $__currentLoopData = $allActiveAssignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="post-dropdown-item" 
                                             data-value="<?php echo e($assignment->post_id); ?>"
                                             data-post-name="<?php echo e($assignment->post->user); ?>"
                                             data-wing-id="<?php echo e($assignment->wing_id); ?>"
                                             data-wing-name="<?php echo e($assignment->post->wing->name ?? 'N/A'); ?>"
                                             data-department-id="<?php echo e($assignment->department_id); ?>"
                                             data-department-name="<?php echo e($assignment->post->department->name ?? 'N/A'); ?>"
                                             data-location-id="<?php echo e($assignment->location_id); ?>"
                                             data-location-name="<?php echo e($assignment->location->name ?? 'N/A'); ?>"
                                             data-search-text="<?php echo e(strtolower($assignment->post->user . ' ' . $assignment->group->name . ' ' . $assignment->employee->name . ' ' . ($assignment->location->name ?? ''))); ?>">
                                            <strong><?php echo e($assignment->post->user); ?></strong>
                                            <span class="badge bg-primary ms-2"><?php echo e($assignment->group->name); ?></span>
                                            <br>
                                            <small class="text-muted">
                                                <i class="fas fa-user"></i> <?php echo e($assignment->employee->name); ?> | 
                                                <i class="fas fa-layer-group"></i> <?php echo e($assignment->post->wing->name ?? 'N/A'); ?> | 
                                                <i class="fas fa-sitemap"></i> <?php echo e($assignment->post->department->name ?? 'N/A'); ?> |
                                                <i class="fas fa-map-marker-alt"></i> <?php echo e($assignment->location->name ?? 'N/A'); ?>

                                            </small>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                            <small class="text-muted">
                                <i class="fas fa-crown"></i> 
                                <strong>Admin Access:</strong> You can create project for any active post.
                            </small>
                            
                            <!-- Display selected post details -->
                            <div id="selectedPostDetails" class="mt-2 alert alert-info" style="display: none;">
                                <strong>Creating project for:</strong><br>
                                <i class="fas fa-user-tie"></i> <span id="displayPostName"></span><br>
                                <i class="fas fa-layer-group"></i> Wing: <span id="displayWingName"></span><br>
                                <i class="fas fa-sitemap"></i> Department: <span id="displayDepartmentName"></span><br>
                                <i class="fas fa-map-marker-alt"></i> Location: <span id="displayLocationName"></span>
                            </div>
                    </div>
                    <?php elseif($userAssignments->count() > 1): ?>
                        <!-- Regular user with multiple posts -->
                        <div class="col-md-12">
                            <label class="form-label">Select Post/Designation <span class="text-danger">*</span></label>
                            <div class="post-select-wrapper">
                                <!-- Search Input -->
                                <input type="text" id="postSearchInput" class="post-search-input form-control" placeholder="🔍 Type to search your posts...">
                                
                                <!-- Hidden select for form submission -->
                                <select name="post_id" id="post_id" style="display: none;" required>
                                    <option value="">-- Select Post --</option>
                                    <?php $__currentLoopData = $userAssignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($assignment->post_id); ?>" 
                                                data-post-name="<?php echo e($assignment->post->user); ?>"
                                                data-wing-id="<?php echo e($assignment->wing_id); ?>"
                                                data-wing-name="<?php echo e($assignment->post->wing->name ?? 'N/A'); ?>"
                                                data-department-id="<?php echo e($assignment->department_id); ?>"
                                                data-department-name="<?php echo e($assignment->post->department->name ?? 'N/A'); ?>"
                                                data-location-id="<?php echo e($assignment->location_id); ?>"
                                                data-location-name="<?php echo e($assignment->location->name ?? 'N/A'); ?>">
                                            <?php echo e($assignment->post->user); ?> (<?php echo e($assignment->group->name); ?>)
                                        </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                                
                                <!-- Dropdown List -->
                                <div class="post-dropdown-list">
                                    <?php $__currentLoopData = $userAssignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="post-dropdown-item" 
                                             data-value="<?php echo e($assignment->post_id); ?>"
                                             data-post-name="<?php echo e($assignment->post->user); ?>"
                                             data-wing-id="<?php echo e($assignment->wing_id); ?>"
                                             data-wing-name="<?php echo e($assignment->post->wing->name ?? 'N/A'); ?>"
                                             data-department-id="<?php echo e($assignment->department_id); ?>"
                                             data-department-name="<?php echo e($assignment->post->department->name ?? 'N/A'); ?>"
                                             data-location-id="<?php echo e($assignment->location_id); ?>"
                                             data-location-name="<?php echo e($assignment->location->name ?? 'N/A'); ?>"
                                             data-search-text="<?php echo e(strtolower($assignment->post->user . ' ' . $assignment->group->name . ' ' . ($assignment->location->name ?? ''))); ?>">
                                            <strong><?php echo e($assignment->post->user); ?></strong>
                                            <span class="badge bg-primary ms-2"><?php echo e($assignment->group->name); ?></span>
                                            <br>
                                            <small class="text-muted">
                                                <i class="fas fa-layer-group"></i> <?php echo e($assignment->post->wing->name ?? 'N/A'); ?> | 
                                                <i class="fas fa-sitemap"></i> <?php echo e($assignment->post->department->name ?? 'N/A'); ?> |
                                                <i class="fas fa-map-marker-alt"></i> <?php echo e($assignment->location->name ?? 'N/A'); ?>

                                            </small>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                            <small class="text-muted">
                                <i class="fas fa-info-circle"></i> 
                                You have multiple posts. Please select which post you're creating this project for.
                            </small>
                            
                            <!-- Display selected post details -->
                            <div id="selectedPostDetails" class="mt-2 alert alert-info" style="display: none;">
                                <strong>Creating project for:</strong><br>
                                <i class="fas fa-user-tie"></i> <span id="displayPostName"></span><br>
                                <i class="fas fa-layer-group"></i> Wing: <span id="displayWingName"></span><br>
                                <i class="fas fa-sitemap"></i> Department: <span id="displayDepartmentName"></span><br>
                                <i class="fas fa-map-marker-alt"></i> Location: <span id="displayLocationName"></span>
                            </div>
                        </div>
                    <?php elseif($userAssignments->count() == 1): ?>
                        <?php
                            $assignment = $userAssignments->first();
                        ?>
                        <!-- Hidden inputs for single post user -->
                        <input type="hidden" name="post_id" value="<?php echo e($assignment->post_id); ?>">
                        <input type="hidden" name="post_name" value="<?php echo e($assignment->post->user); ?>">
                        <input type="hidden" name="wing_id" value="<?php echo e($assignment->wing_id); ?>">
                        <input type="hidden" name="department_id" value="<?php echo e($assignment->department_id); ?>">
                        <input type="hidden" name="location_id" value="<?php echo e($assignment->location_id); ?>">
                        
                        <!-- Display current post info -->
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                <strong><i class="fas fa-user-tie"></i> Creating project as:</strong> 
                                <?php echo e($assignment->post->user); ?> 
                                (<?php echo e($assignment->group->name); ?> - <?php echo e($assignment->post->wing->name ?? 'N/A'); ?> / <?php echo e($assignment->post->department->name ?? 'N/A'); ?>)
                            </div>
                        </div>
                        <?php else: ?>
                        <!-- No assignments -->
                        <div class="col-md-12">
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle"></i> 
                                You don't have any active assignments. Please contact your administrator to assign you to a post before creating projects.
                            </div>
                        </div>
                        <?php endif; ?>

                    <!-- Select Date -->
                    <div class="col-md-4">
                        <label class="form-label">Select Date <span class="text-danger">*</span></label>
                        <input type="date" name="select_date" class="form-control" required>
                    </div>

                    <!-- Client (Autocomplete) -->
                    <div class="col-md-4">
                        <label class="form-label">Client (Company Name - GST) <span class="text-danger">*</span></label>
                        <input type="text" name="company_name" id="company_name" class="form-control" autocomplete="off" required>
                        <input type="hidden" name="gst_number" id="gst_number">
                    </div>

                    <!-- Value -->
                    <div class="col-md-4">
                        <label class="form-label">Value (₹) <span class="text-danger">*</span></label>
                        <input type="number" name="value" class="form-control" placeholder="Enter project value" required>
                    </div>

                    <!-- Department - Officer -->
                    <div class="col-md-6">
                        <label class="form-label">Department - Officer <span class="text-danger">*</span></label>
                        <select id="department_officer" class="form-select" required>
                            <option value="">Select</option>
                        </select>
                        <input type="hidden" name="department" id="department">
                        <input type="hidden" name="officer_name" id="officer_name">
                    </div>

                    <!-- Project Name -->
                    <div class="col-md-6">
                        <label class="form-label">Project Name <span class="text-danger">*</span></label>
                        <input type="text" name="project_name" class="form-control" required>
                    </div>

                    <!-- Start Date -->
                    <div class="col-md-4">
                        <label class="form-label">Start Date <span class="text-danger">*</span></label>
                        <input type="date" name="start_date" class="form-control" required>
                    </div>

                    <!-- End Date -->
                    <div class="col-md-4">
                        <label class="form-label">End Date <span class="text-danger">*</span></label>
                        <input type="date" name="end_date" class="form-control" required>
                    </div>

                    <!-- File Upload -->
                    <div class="col-md-4">
                        <label class="form-label">Upload File</label>
                        <input type="file" name="file_name" class="form-control">
                    </div>


                    
                </div>

                <div class="text-end mt-4">
                    <?php
                        $userActiveAssignments = auth()->user()->getActiveAssignments();
                    ?>
                    <?php if($userActiveAssignments->count() > 0 || auth()->user()->isAdmin()): ?>
                        <button type="submit" class="btn btn-success px-4">Save Project</button>
                    <?php else: ?>
                        <button type="button" class="btn btn-secondary px-4" disabled>Save Project (No Assignment)</button>
                    <?php endif; ?>
                </div>
            </form>
    <?php else: ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> You don't have permission to create projects. Contact your administrator for access.
        </div>
    <?php endif; ?>

    <div style="overflow-x: auto;">
        <table id="projectsTable" class="table table-bordered table-striped mt-3">
            <thead class="table-dark">
                <tr>
                    <th style="width: 100px;">Project No</th>
                    <th style="width: 250px;">Project Name</th>
                    <th style="width: 120px;">Wing</th>
                    <th style="width: 120px;">Department</th>
                    <th style="width: 120px;">Location</th>
                    <th style="width: 150px;">Post</th>
                    <th style="width: 120px;">Created By</th>
                    <th style="width: 150px;">Client</th>
                    <th style="width: 120px;">GST Number</th>
                    <th style="width: 100px;">Dept (Officer)</th>
                    <th style="width: 100px;">Officer</th>
                    <th style="width: 100px;">Value (₹)</th>
                    <th style="width: 100px;">Start Date</th>
                    <th style="width: 100px;">End Date</th>
                    <th style="width: 100px;">Status</th>
                    <th style="width: 120px;">Actions</th>
                    <th style="display: none;">ID</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($project->project_no); ?></td>
                        <td style="white-space: normal; word-wrap: break-word;"><?php echo e($project->project_name); ?></td>
                        <td><?php echo e($project->assignedWing ? $project->assignedWing->name : 'N/A'); ?></td>
                        <td><?php echo e($project->assignedDepartment ? $project->assignedDepartment->name : 'N/A'); ?></td>
                        <td><?php echo e($project->assignedLocation ? $project->assignedLocation->name : 'N/A'); ?></td>
                        <td>
                            <strong><?php echo e($project->post_name ?? 'N/A'); ?></strong>
                            <?php if($project->post && $project->post->assignments): ?>
                                <?php
                                    $currentHolder = $project->post->assignments
                                        ->where('location_id', $project->location_id)
                                        ->first();
                                ?>
                                <?php if($currentHolder && $currentHolder->employee): ?>
                                    <br>
                                    <small class="text-primary-emphasis">
                                        <i class="fas fa-user-tie"></i> <?php echo e($currentHolder->employee->name); ?>

                                    </small>
                                <?php else: ?>
                                    <br>
                                    <small class="text-danger" style="font-size: 0.75rem;">
                                        <i class="fas fa-exclamation-triangle"></i> Post Vacant
                                    </small>
                                <?php endif; ?>
                            <?php endif; ?>
                        </td>
                        <td><?php echo e($project->creator ? $project->creator->name : 'N/A'); ?></td>
                        <td><?php echo e($project->client); ?></td>
                        <td><?php echo e($project->gst); ?></td>
                        <td><?php echo e($project->department); ?></td>
                        <td><?php echo e($project->officer_name); ?></td>
                        <td class="text-end"><?php echo e(number_format($project->value, 2)); ?></td>
                        <td><?php echo e(\Carbon\Carbon::parse($project->start_date)->format('d/m/Y')); ?></td>
                        <td><?php echo e(\Carbon\Carbon::parse($project->end_date)->format('d/m/Y')); ?></td>
                        <td>
                            <span class="status-badge badge <?php echo e($project->status == 1 ? 'bg-success' : 'bg-warning'); ?> status-clickable" 
                                  data-project-id="<?php echo e($project->id); ?>" 
                                  data-current-status="<?php echo e($project->status); ?>"
                                  style="cursor: pointer;">
                                <?php echo e($project->status == 1 ? 'Completed' : 'Running'); ?>

                            </span>
                        </td>
                        <td>
                            <?php if(auth()->user()->hasPermission('delete_projects')): ?>
                                <form method="POST" action="<?php echo e(route('add_project.destroy', $project->id)); ?>">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this project?')">Delete</button>
                                </form>
                            <?php else: ?>
                                <span class="text-muted">No Permission</span>
                            <?php endif; ?>
                        </td>
                        <td style="display: none;"><?php echo e($project->id); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="17" class="text-center">No projects found.</td></tr>
                <?php endif; ?>
        </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<!-- jQuery UI Autocomplete -->
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

<!-- DataTable JS -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<script>
// Function to clear DataTable cache
function clearDataTableCache() {
    // Clear all DataTables related localStorage
    Object.keys(localStorage).forEach(function(key) {
        if (key.indexOf('DataTables') !== -1) {
            localStorage.removeItem(key);
        }
    });
    alert('Table cache cleared! Page will refresh.');
    location.reload();
}

$(document).ready(function() {
    // Show dropdown when search input is clicked or focused
    $('#postSearchInput').on('click focus', function() {
        $('.post-dropdown-list').addClass('show');
        // Clear search text to show all items
        if (!$('#post_id').val()) {
            $(this).val('');
            $('.post-dropdown-item').removeClass('hidden');
        }
    });

    // Hide dropdown when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.post-select-wrapper').length) {
            $('.post-dropdown-list').removeClass('show');
        }
    });

    // Search functionality - filter as user types
    $('#postSearchInput').on('input', function() {
        const searchText = $(this).val().toLowerCase();
        
        $('.post-dropdown-item').each(function() {
            const itemText = $(this).data('search-text');
            
            if (itemText.includes(searchText)) {
                $(this).removeClass('hidden');
            } else {
                $(this).addClass('hidden');
            }
        });
        
        // Show dropdown when typing
        $('.post-dropdown-list').addClass('show');
    });

    // Handle post item click
    $('.post-dropdown-item').on('click', function() {
        const postId = $(this).data('value');
        const postName = $(this).data('post-name');
        const wingId = $(this).data('wing-id');
        const wingName = $(this).data('wing-name');
        const departmentId = $(this).data('department-id');
        const departmentName = $(this).data('department-name');
        const locationId = $(this).data('location-id');
        const locationName = $(this).data('location-name');
        
        // Update hidden select
        $('#post_id').val(postId);
        
        // Update search input to show selection
        $('#postSearchInput').val(postName);
        
        // Update visual selection
        $('.post-dropdown-item').removeClass('selected');
        $(this).addClass('selected');
        
        // Hide dropdown after selection
        $('.post-dropdown-list').removeClass('show');
        
        // Update display
        $('#displayPostName').text(postName);
        $('#displayWingName').text(wingName);
        $('#displayDepartmentName').text(departmentName);
        $('#displayLocationName').text(locationName);
        $('#selectedPostDetails').slideDown();
        
        // Remove any existing hidden inputs
        $('input[name="wing_id"]').remove();
        $('input[name="department_id"]').remove();
        $('input[name="post_name"]').remove();
        $('input[name="location_id"]').remove();
        
        // Add new hidden inputs (only if values exist, or set to empty for admin)
        // For admin users, wing_id and department_id are optional
        if (wingId) {
            $('<input>').attr({
                type: 'hidden',
                name: 'wing_id',
                value: wingId
            }).appendTo('form');
        } else {
            // For admin users, send empty value if not available
            $('<input>').attr({
                type: 'hidden',
                name: 'wing_id',
                value: ''
            }).appendTo('form');
        }
        
        if (departmentId) {
            $('<input>').attr({
                type: 'hidden',
                name: 'department_id',
                value: departmentId
            }).appendTo('form');
        } else {
            // For admin users, send empty value if not available
            $('<input>').attr({
                type: 'hidden',
                name: 'department_id',
                value: ''
            }).appendTo('form');
        }
        
        $('<input>').attr({
            type: 'hidden',
            name: 'post_name',
            value: postName
        }).appendTo('form');
        
        $('<input>').attr({
            type: 'hidden',
            name: 'location_id',
            value: locationId
        }).appendTo('form');
    });

    // Initialize DataTable with minimal configuration
    try {
        // Clear ALL DataTable cache
        Object.keys(localStorage).forEach(function(key) {
            if (key.indexOf('DataTables') !== -1) {
                localStorage.removeItem(key);
            }
        });
        
        // Destroy existing instance
        if ($.fn.DataTable.isDataTable('#projectsTable')) {
            $('#projectsTable').DataTable().destroy();
        }
        
        // Count columns for debugging
        var headCols = $('#projectsTable thead th').length;
        var bodyRows = $('#projectsTable tbody tr').length;
        var bodyCols = $('#projectsTable tbody tr').first().find('td').length;
        var hasColspan = $('#projectsTable tbody tr').first().find('td[colspan]').length > 0;
        
        console.log('DEBUG - Header columns:', headCols, 'Body rows:', bodyRows, 'Body columns:', bodyCols, 'Has colspan:', hasColspan);
        
        // Only initialize DataTable if we have actual data rows (not just colspan row)
        if (bodyRows > 0 && bodyCols === headCols && !hasColspan) {
            // Table has proper data - initialize DataTable
            $('#projectsTable').DataTable({
                destroy: true,
                scrollX: true,
                pageLength: 25,
                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                order: [[16, 'desc']], // Sort by ID column (hidden column at index 16)
                stateSave: false,
                columnDefs: [
                    { targets: 16, visible: false, searchable: false }, // Hide ID column
                    { targets: 15, orderable: false } // Actions column not sortable
                ],
                language: {
                    search: "Search:",
                    lengthMenu: "Show _MENU_",
                    info: "Showing _START_ to _END_ of _TOTAL_"
                }
            });
            console.log('DataTable initialized successfully with 17 columns');
        } else {
            // Table is empty or has colspan - don't initialize DataTable
            console.log('Table is empty or has colspan - DataTable not initialized');
            console.log('Table will display as simple HTML table');
        }
    } catch(error) {
        console.error('DataTable error:', error);
    }

    // Autocomplete for Company Name (company_name + gst_number)
    $("#company_name").autocomplete({
        source: function (request, response) {
            $.ajax({
                url: "<?php echo e(route('autocomplete.company')); ?>",
                data: { term: request.term },
                success: function (data) {
                    // Ensure we have label property for display
                    var formattedData = data.map(function(item) {
                        return {
                            label: item.label || (item.value + ' - ' + item.gst),
                            value: item.value,
                            gst: item.gst
                        };
                    });
                    response(formattedData);
                }
            });
        },
        focus: function(event, ui) {
            // Show label in input when navigating with keyboard
            $("#company_name").val(ui.item.label);
            return false;
        },
        select: function (event, ui) {
            // Show "Company Name - GST Number" in input field (like sub_gst page)
            $("#company_name").val(ui.item.label); // Show full "Company Name - GST Number"
            $("#gst_number").val(ui.item.gst);     // Store GST number in hidden field

            // Clear previous department-officer selection
            $("#department_officer").empty().append('<option value="">Select</option>');
            $("#department").val('');
            $("#officer_name").val('');

            // Fetch department + officer dropdown based on both values
            $.ajax({
                url: "<?php echo e(route('get.officers')); ?>",
                type: "POST",
                data: {
                    _token: "<?php echo e(csrf_token()); ?>",
                    company_name: ui.item.value,  // Use company_name only
                    gst_number: ui.item.gst        // Use GST number
                },
                success: function (data) {
                    $("#department_officer").empty().append('<option value="">Select</option>');

                    if (data.length > 0) {
                        data.forEach(function (item) {
                            $("#department_officer").append(
                                `<option data-department="${item.department}" data-officer="${item.officer_name}">${item.department} - ${item.officer_name}</option>`
                            );
                        });
                    } else {
                        $("#department_officer").append('<option value="">No officers found for this company</option>');
                    }
                },
                error: function () {
                    alert("Error fetching officers");
                }
            });

            return false;
        },
        minLength: 2
    });
    
    // Clear Department - Officer dropdown when company name input changes manually
    $("#company_name").on('input', function() {
        var inputValue = $(this).val().trim();
        // If user is typing manually (not selecting from autocomplete), clear department dropdown
        if (!inputValue.includes(' - ')) {
            $("#department_officer").empty().append('<option value="">Select</option>');
            $("#department").val('');
            $("#officer_name").val('');
            $("#gst_number").val('');
        }
    });

    // When dropdown selection changes, populate hidden inputs
    $("#department_officer").on('change', function () {
        var selected = $(this).find('option:selected');
        $("#department").val(selected.data('department'));
        $("#officer_name").val(selected.data('officer'));
    });
    
    // Extract company name and GST number before form submission
    $("#addProjectForm").on('submit', function(event) {
        var companyValue = $("#company_name").val().trim();
        var hiddenGstField = $("#gst_number");
        
        // If input contains " - ", extract company name and GST number
        if (companyValue.includes(' - ')) {
            // Use lastIndexOf to handle company names with multiple hyphens
            var lastSeparatorIndex = companyValue.lastIndexOf(' - ');
            var companyName = companyValue.substring(0, lastSeparatorIndex).trim();
            var gstNumber = companyValue.substring(lastSeparatorIndex + 3).trim(); // +3 for " - "
            
            // Set only company name in input field (for form submission)
            $("#company_name").val(companyName);
            
            // Ensure GST number is in hidden field
            hiddenGstField.val(gstNumber);
        }
    });

    // Status click functionality
    $('.status-clickable').on('click', function() {
        var projectId = $(this).data('project-id');
        var currentStatus = $(this).data('current-status');
        var newStatus = currentStatus == 1 ? 0 : 1;
        var statusText = newStatus == 1 ? 'Completed' : 'Running';
        var statusClass = newStatus == 1 ? 'bg-success' : 'bg-warning';
        
        if (confirm('Are you sure you want to change project status to "' + statusText + '"?')) {
            $.ajax({
                url: '<?php echo e(route("add_project.update-status")); ?>',
                method: 'POST',
                data: {
                    project_id: projectId,
                    status: newStatus,
                    _token: '<?php echo e(csrf_token()); ?>'
                },
                success: function(response) {
                    if (response.success) {
                        // Update the badge
                        var badge = $('[data-project-id="' + projectId + '"]');
                        badge.removeClass('bg-success bg-warning').addClass(statusClass);
                        badge.text(statusText);
                        badge.data('current-status', newStatus);
                        
                        // Show success message
                        alert('Project status updated successfully!');
                    } else {
                        alert('Error updating project status: ' + response.message);
                    }
                },
                error: function() {
                    alert('Error updating project status. Please try again.');
                }
            });
        }
    });

});
</script>
<?php $__env->stopSection(); ?>





<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/company/add_project.blade.php ENDPATH**/ ?>