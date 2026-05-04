<?php $__env->startSection('content'); ?>
<div class="container-xl px-4 mt-4">
    <hr class="mt-0 mb-4" />

    <div class="row">
        <div class="col-xl-12">
            <div class="card mb-4">
                <div class="card-header">Create New Assignment</div>
                <div class="card-body">
                    <form action="<?php echo e(route('assignment.store')); ?>" method="POST" id="assignment_form">
                        <?php echo csrf_field(); ?>
                        <div class="row gx-3 mb-3">
                            <div class="col-md-2">
                                <label class="small mb-1">Select Group</label>
                                <select name="group_id" id="group_id" class="form-control" required>
                                    <option value="">Select Group</option>
                                    <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($group->group_id); ?>" <?php echo e(old('group_id') == $group->group_id ? 'selected' : ''); ?>>
                                            <?php echo e($group->name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="small mb-1">Select Post</label>
                                <select name="post_id" id="post_id" class="form-control" required disabled>
                                    <option value="">Select Post</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="small mb-1">Select Location</label>
                                <select name="location_id" id="location_id" class="form-control" required>
                                    <option value="">Select Location</option>
                                    <?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $location): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($location->id); ?>" <?php echo e(old('location_id') == $location->id ? 'selected' : ''); ?>>
                                            <?php echo e($location->name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="small mb-1">Select Employee</label>
                                <select name="employee_id" id="employee_id" class="form-control" required disabled>
                                    <option value="">Select Employee</option>
                                </select>
                                <small class="text-muted" id="employee_assignments_info"></small>
                            </div>
                            <div class="col-md-3">
                                <label class="small mb-1">Description</label>
                                <input type="text" name="description" id="description" class="form-control" placeholder="Enter Description" value="<?php echo e(old('description')); ?>">
                            </div>
                            <div class="col-md-1 d-flex align-items-end">
                                <input type="submit" class="btn btn-primary w-100" id="save-btn" value="Save">
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            
            <div class="card">
                <div class="card-body">
                    <?php if(session('success')): ?>
                        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
                    <?php endif; ?>

                    <div class="table-responsive">
                        <table id="assignmentTable" class="table table-bordered table-hover text-center align-middle" style="width:100%">
                            <thead class="table-light">
                                <tr>
                                    <th>Group</th>
                                    <th>Post</th>
                                    <th>Location</th>
                                    <th>Wing</th>
                                    <th>Department</th>
                                    <th>Employee</th>
                                    <th>Description</th>
                                    <th>Created Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $assignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr id="row_<?php echo e($assignment->id); ?>">
                                <td><span id="group_<?php echo e($assignment->id); ?>"><?php echo e($assignment->group->name ?? 'N/A'); ?></span></td>
                                <td><span id="post_<?php echo e($assignment->id); ?>"><?php echo e($assignment->post->user ?? 'N/A'); ?></span></td>
                                <td><span id="location_<?php echo e($assignment->id); ?>"><?php echo e($assignment->location->name ?? 'N/A'); ?></span></td>
                                <td><span id="wing_<?php echo e($assignment->id); ?>"><?php echo e($assignment->post->wing->name ?? 'N/A'); ?></span></td>
                                <td><span id="department_<?php echo e($assignment->id); ?>"><?php echo e($assignment->post->department->name ?? 'N/A'); ?></span></td>
                                <td>
                                    <span id="employee_<?php echo e($assignment->id); ?>"><?php echo e($assignment->employee->name ?? 'N/A'); ?> (<?php echo e($assignment->employee->employee->employee_id ?? 'N/A'); ?>)</span>
                                    <?php
                                        $activeAssignmentsCount = $assignment->employee ? $assignment->employee->assignments()->whereNull('unassigned_at')->count() : 0;
                                    ?>
                                    <?php if($activeAssignmentsCount > 1): ?>
                                        <br><small class="badge bg-info"><?php echo e($activeAssignmentsCount); ?> Active Assignments</small>
                                    <?php endif; ?>
                                </td>
                                <td><span id="description_<?php echo e($assignment->id); ?>"><?php echo e($assignment->description); ?></span></td>
                                <td><?php echo e($assignment->created_at->format('Y-m-d')); ?></td>
                                <td class="text-nowrap">
                                    <button class="btn btn-sm btn-outline-primary edit-btn mb-1" data-id="<?php echo e($assignment->id); ?>" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="<?php echo e(route('assignment.specific-edit-history', $assignment->id)); ?>" 
                                       class="btn btn-sm btn-outline-info mb-1" 
                                       title="View Edit History">
                                        <i class="fas fa-history"></i>
                                    </a>
                                    <button class="btn btn-sm btn-outline-warning unassign-btn mb-1" 
                                            data-employee-id="<?php echo e($assignment->employee_id); ?>" 
                                            data-employee="<?php echo e($assignment->employee->name); ?>" 
                                            title="Unassign">
                                        <i class="fas fa-user-times"></i>
                                    </button>
                                    <a href="<?php echo e(route('assignment.destroy', $assignment->id)); ?>"
                                        class="btn btn-sm btn-outline-danger mb-1"
                                        title="Delete"
                                        onclick="return confirm('Are you sure you want to permanently delete this assignment? This action cannot be undone.')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="9">No assignments found.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    </div>
                </div>
            </div>

            
            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <h5 class="card-title">
                                <i class="fas fa-history text-primary me-2"></i>View Assignment History
                            </h5>
                            <p class="card-text text-muted">Access detailed historical data of all unassigned employees with advanced filtering options.</p>
                            <a href="<?php echo e(route('assignment.history')); ?>" class="btn btn-outline-primary">
                                <i class="fas fa-history me-2"></i>View Historical Assignments
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <h5 class="card-title">
                                <i class="fas fa-edit text-info me-2"></i>View Edit History
                            </h5>
                            <p class="card-text text-muted">Track all changes and modifications made to assignments with detailed audit trail.</p>
                            <a href="<?php echo e(route('assignment.edit-history')); ?>" class="btn btn-outline-info">
                                <i class="fas fa-file-alt me-2"></i>View Edit History
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Unassign Modal - Multi-Select -->
<div class="modal fade" id="unassignModal" tabindex="-1" aria-labelledby="unassignModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="unassignModalLabel">Unassign Employee from Posts</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="unassignForm" method="POST" action="<?php echo e(route('assignment.unassign-multiple')); ?>">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> <strong id="employeeNameHeader"></strong> has multiple assignments. Select which post(s) to unassign:
                    </div>
                    
                    <!-- Active Assignments List with Checkboxes -->
                    <div id="assignmentsList" class="mb-3">
                        <!-- Will be populated dynamically -->
                    </div>

                    <div class="mb-3">
                        <label for="unassign_reason" class="form-label">Reason for unassigning (optional)</label>
                        <textarea class="form-control" id="unassign_reason" name="unassign_reason" rows="3" placeholder="Enter reason for unassigning..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning" id="unassignSubmitBtn" disabled>
                        <i class="fas fa-user-times"></i> Unassign Selected
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Reason Modal -->
<div class="modal fade" id="editReasonModal" tabindex="-1" aria-labelledby="editReasonModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editReasonModalLabel">Edit Assignment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>You are about to update this assignment. Please provide a reason for this change (optional).</p>
                <div class="mb-3">
                    <label for="edit_reason" class="form-label">Reason for editing (optional)</label>
                    <textarea class="form-control" id="edit_reason" name="edit_reason" rows="3" placeholder="Enter reason for editing..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="performUpdate($('#edit_reason').val())">Update Assignment</button>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<style>
    /* Disabled/read-only field styling */
    select:disabled, input:disabled {
        background-color: #e9ecef !important;
        cursor: not-allowed !important;
        opacity: 0.7;
    }
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    .table td {
        vertical-align: middle;
    }
    .text-nowrap {
        white-space: nowrap;
    }
    /* DataTable Custom Styles */
    #assignmentTable_wrapper .dataTables_filter input {
        border: 1px solid #ced4da;
        border-radius: 0.375rem;
        padding: 0.375rem 0.75rem;
        margin-left: 0.5rem;
    }
    #assignmentTable_wrapper .dataTables_length select {
        border: 1px solid #ced4da;
        border-radius: 0.375rem;
        padding: 0.375rem 2rem 0.375rem 0.75rem;
        margin: 0 0.5rem;
    }
    #assignmentTable_wrapper .dataTables_info {
        padding-top: 0.85rem;
    }
    table.dataTable thead th {
        font-weight: 600;
    }
    table.dataTable tbody tr:hover {
        background-color: #f8f9fa;
    }
</style>
<script>
    let currentId = null;

    // Load posts when BOTH group AND location are selected
    function loadPostsIfReady() {
        var groupId = $('#group_id').val();
        var locationId = $('#location_id').val();
        var postSelect = $('#post_id');
        var isEditMode = currentId !== null;
        
        // Reset posts dropdown
        postSelect.empty().append('<option value="">Select Post</option>');
        
        // Both group AND location must be selected to load posts
        if (groupId && locationId) {
            postSelect.prop('disabled', false);
            
            // Load available posts filtered by group AND location
            // Posts assigned to THIS location will be excluded
            // Posts assigned to OTHER locations will be available
            $.ajax({
                url: '/assignment/get-posts-by-group',
                type: 'POST',
                data: {
                    _token: '<?php echo e(csrf_token()); ?>',
                    group_id: groupId,
                    location_id: locationId, // NEW: Send location for filtering
                    current_assignment_id: isEditMode ? currentId : null // In edit mode, allow current post
                },
                success: function(posts) {
                    if (posts.length === 0) {
                        postSelect.append('<option value="">No available posts for this location</option>');
                        postSelect.prop('disabled', true);
                    } else {
                        $.each(posts, function(index, post) {
                            postSelect.append('<option value="' + post.id + '">' + post.user + '</option>');
                        });
                    }
                }
            });
        } else {
            // If either group or location is not selected, disable posts dropdown
            postSelect.prop('disabled', true);
        }
    }

    // Trigger post loading when group changes
    $('#group_id').change(loadPostsIfReady);
    
    // Trigger post loading when location changes
    $('#location_id').change(loadPostsIfReady);

    // Store employee data globally for easy access
    let employeesData = {};

    // Load all employees (employees can now have multiple assignments)
    function loadAvailableEmployees(callback) {
        var employeeSelect = $('#employee_id');
        
        employeeSelect.empty().append('<option value="">Select Employee</option>');
        employeeSelect.prop('disabled', false);
        
        // Load all employees (they can now have multiple assignments)
        $.ajax({
            url: '/assignment/get-available-employees',
            type: 'POST',
            data: {
                _token: '<?php echo e(csrf_token()); ?>'
            },
            success: function(employees) {
                // Store employee data for later use
                employeesData = {};
                
                $.each(employees, function(index, employee) {
                    // Store employee data in global object
                    employeesData[employee.id] = {
                        name: employee.name,
                        employee_id: employee.employee ? employee.employee.employee_id : 'N/A',
                        active_assignments_count: employee.active_assignments_count || 0
                    };
                    
                    // Show active assignments count in the dropdown
                    let assignmentText = '';
                    if (employee.active_assignments_count > 0) {
                        assignmentText = ' [' + employee.active_assignments_count + ' active]';
                    }
                    
                    employeeSelect.append(
                        '<option value="' + employee.id + '">' + 
                        employee.name + ' (' + (employee.employee ? employee.employee.employee_id : 'N/A') + ')' + 
                        assignmentText + 
                        '</option>'
                    );
                });
                
                console.log('Loaded employees data:', employeesData); // Debug
                
                // Call callback if provided
                if (callback && typeof callback === 'function') {
                    callback();
                }
            }
        });
    }

    // Show employee's current assignments when selected
    $('#employee_id').on('change', function() {
        let employeeId = $(this).val();
        let infoDiv = $('#employee_assignments_info');
        
        console.log('Employee selected:', employeeId); // Debug
        
        if (employeeId && employeesData[employeeId]) {
            let assignmentsCount = employeesData[employeeId].active_assignments_count;
            console.log('Assignments count:', assignmentsCount); // Debug
            
            if (assignmentsCount > 0) {
                infoDiv.html('<i class="fas fa-info-circle text-primary"></i> This employee has ' + assignmentsCount + ' active assignment(s)');
            } else {
                infoDiv.html('<i class="fas fa-check-circle text-success"></i> No existing assignments');
            }
        } else if (employeeId) {
            infoDiv.html('<i class="fas fa-check-circle text-success"></i> No existing assignments');
        } else {
            infoDiv.html('');
        }
    });

    // Load employees on page load
    $(document).ready(function() {
        loadAvailableEmployees();
    });

    function updatetodatabase(e) {
        e.preventDefault();
        
        console.log('=== UPDATE BUTTON CLICKED ===');
        console.log('Current ID:', currentId);

        // Temporarily enable disabled fields to get their values
        let groupWasDisabled = $('#group_id').prop('disabled');
        let postWasDisabled = $('#post_id').prop('disabled');
        let employeeWasDisabled = $('#employee_id').prop('disabled');
        
        $('#group_id').prop('disabled', false);
        $('#post_id').prop('disabled', false);
        $('#employee_id').prop('disabled', false);
        
        let group_id_ = $('#group_id').val();
        let post_id_ = $('#post_id').val();
        let location_id_ = $('#location_id').val();
        let employee_id_ = $('#employee_id').val();
        let description_ = $('#description').val();
        
        console.log('All form data being sent:', {
            group_id: group_id_,
            post_id: post_id_,
            location_id: location_id_,
            employee_id: employee_id_,
            description: description_
        });
        
        // Re-disable the fields that were disabled
        if (groupWasDisabled) $('#group_id').prop('disabled', true);
        if (postWasDisabled) $('#post_id').prop('disabled', true);
        if (employeeWasDisabled) $('#employee_id').prop('disabled', true);

        // Show edit reason modal
        $('#editReasonModal').modal('show');
        
        // Store the update data for later use
        window.updateData = {
            group_id: group_id_,
            post_id: post_id_,
            location_id: location_id_,
            employee_id: employee_id_,
            description: description_
        };
    }

    // Function to actually perform the update with reason
    function performUpdate(editReason) {
        $.ajax({
            url: '/assignment/update/' + currentId,
            type: 'POST',
            data: {
                _token: '<?php echo e(csrf_token()); ?>',
                group_id: window.updateData.group_id,
                post_id: window.updateData.post_id,
                location_id: window.updateData.location_id,
                employee_id: window.updateData.employee_id,
                description: window.updateData.description,
                edit_reason: editReason
            },
            success: function (response) {
                if (response === true || response.success) {
                    // Reload page to show updated data
                    location.reload();
                } else if (response.success === false) {
                    // Handle validation error from backend
                    alert(response.message || 'Update failed');
                    $('#editReasonModal').modal('hide');
                }
            },
            error: function(xhr, status, error) {
                console.error('=== UPDATE FAILED ===');
                console.error('Status:', xhr.status);
                console.error('Error:', error);
                console.error('Response:', xhr.responseText);
                
                // Try to parse error response
                try {
                    let response = JSON.parse(xhr.responseText);
                    
                    // Check for custom message (post already assigned)
                    if (response.message) {
                        alert(response.message);
                    } else if (response.errors) {
                        // Handle validation errors
                        let errorMessages = [];
                        for (let field in response.errors) {
                            errorMessages.push(field + ': ' + response.errors[field].join(', '));
                        }
                        alert('Update failed:\n' + errorMessages.join('\n'));
                    } else {
                        alert('Update failed: ' + (response.error || error));
                    }
                } catch(e) {
                    alert('Update failed: ' + error);
                }
                
                // Close the edit reason modal
                $('#editReasonModal').modal('hide');
            }
        });
    }

    $(document).ready(function () {
        $('.edit-btn').click(function () {
            let id = $(this).data('id');
            currentId = id;

            console.log('=== Edit button clicked for assignment ID:', id, '===');

            // Get assignment data from server using AJAX
            $.ajax({
                url: '/assignment/get-assignment-data/' + id,
                type: 'GET',
                success: function(response) {
                    console.log('Server response:', response);
                    
                    if (response && response.success) {
                        let data = response.data;
                        console.log('Assignment data received:', data);
                        
                        // Set basic form values
                        $('#group_id').val(data.group_id);
                        $('#location_id').val(data.location_id);
                        $('#description').val(data.description);
                        
                        console.log('Set group_id:', data.group_id);
                        console.log('Set location_id:', data.location_id);
                        
                        // Disable group field in edit mode (cannot change group)
                        $('#group_id').prop('disabled', true);
                        $('#group_id').closest('.col-md-2').find('label').append(' <small class="text-muted">(Read-only)</small>');
                        
                        // Reload employees in edit mode (this will include assigned employees)
                        loadAvailableEmployees(function() {
                            console.log('Employees loaded in edit mode');
                            
                            // Set employee value after employees are loaded and DISABLE it (cannot change employee)
                            $('#employee_id').val(data.employee_id);
                            $('#employee_id').prop('disabled', true);
                            $('#employee_id').closest('.col-md-2').find('label').append(' <small class="text-muted">(Read-only)</small>');
                            console.log('Set employee_id:', data.employee_id, 'Selected value:', $('#employee_id').val());
                        });
                        
                        // Trigger loadPostsIfReady to load posts (requires both group and location)
                        loadPostsIfReady();
                        
                        // Function to check if posts are loaded and set the value
                        let checkPostsLoaded = function(attempt) {
                            attempt = attempt || 0;
                            console.log('Checking if posts loaded, attempt:', attempt);
                            
                            let postOptions = $('#post_id option').length;
                            console.log('Post options count:', postOptions);
                            
                            if (postOptions > 1 || attempt > 10) { // More than just "Select Post" option, or max attempts
                                console.log('Posts loaded, proceeding...');
                                setTimeout(function() {
                                    // Temporarily enable to set value, then disable (cannot change post in edit mode)
                                    $('#post_id').prop('disabled', false);
                                    
                                    console.log('Trying to set post_id to:', data.post_id);
                                    $('#post_id').val(data.post_id);
                                    console.log('Post dropdown value after setting:', $('#post_id').val());
                                    
                                    // If post is not set, try with string conversion
                                    if (!$('#post_id').val()) {
                                        console.log('Post not set, trying with string conversion');
                                        $('#post_id').val(String(data.post_id));
                                    }
                                    
                                    // Disable post field (cannot change post in edit mode)
                                    $('#post_id').prop('disabled', true);
                                    $('#post_id').closest('.col-md-2').find('label').append(' <small class="text-muted">(Read-only)</small>');
                                    
                                    console.log('=== Edit form populated successfully ===');
                                }, 100); // Small delay after posts load
                            } else {
                                // Posts not loaded yet, retry
                                console.log('Posts not loaded, retrying in 200ms...');
                                setTimeout(function() {
                                    checkPostsLoaded(attempt + 1);
                                }, 200);
                            }
                        };
                        
                        // Start checking for posts
                        checkPostsLoaded(0);
                        
                    } else {
                        console.error('Invalid response from server:', response);
                        alert('Error loading assignment data');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error:', status, error);
                    console.error('Response:', xhr.responseText);
                    alert('Error loading assignment data: ' + error);
                }
            });

            // Set edit mode
            $('#save-btn').val("Update").off('click').on('click', updatetodatabase);
            $('#assignment_form').attr('action', '');
            $('html, body').animate({ scrollTop: 0 }, 'fast');
        });

        // Initialize DataTable for Assignment Table
        $('#assignmentTable').DataTable({
            responsive: true,
            pageLength: 10,
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
            order: [[7, 'desc']], // Sort by Created Date column (descending)
            columnDefs: [
                { orderable: false, targets: [8] }, // Disable sorting on Actions column
                { responsivePriority: 1, targets: 0 }, // Group column priority
                { responsivePriority: 2, targets: 5 }, // Employee column priority
                { responsivePriority: 3, targets: 8 }  // Actions column priority
            ],
            language: {
                search: "Search:",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ assignments",
                infoEmpty: "Showing 0 to 0 of 0 assignments",
                infoFiltered: "(filtered from _MAX_ total assignments)",
                zeroRecords: "No matching assignments found",
                emptyTable: "No assignments available"
            },
            dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        });

        // Handle unassign button click - Load all active assignments
        $(document).on('click', '.unassign-btn', function() {
            let employeeId = $(this).data('employee-id');
            let employeeName = $(this).data('employee');
            
            console.log('Unassign button clicked for employee:', employeeId, employeeName);
            
            // Set employee name in header
            $('#employeeNameHeader').text(employeeName);
            
            // Fetch all active assignments for this employee
            $.ajax({
                url: '<?php echo e(route("assignment.get-employee-assignments")); ?>',
                type: 'GET',
                data: { employee_id: employeeId },
                success: function(response) {
                    console.log('Employee assignments:', response);
                    
                    if (response.assignments && response.assignments.length > 0) {
                        let html = '';
                        
                        response.assignments.forEach(function(assignment) {
                            html += `
                                <div class="card mb-2">
                                    <div class="card-body">
                                        <div class="form-check">
                                            <input class="form-check-input assignment-checkbox" 
                                                   type="checkbox" 
                                                   name="assignment_ids[]" 
                                                   value="${assignment.id}" 
                                                   id="assignment_${assignment.id}">
                                            <label class="form-check-label" for="assignment_${assignment.id}">
                                                <strong>${assignment.post_name}</strong>
                                                <span class="badge bg-primary ms-2">${assignment.group_name}</span>
                                                <br>
                                                <small class="text-muted">
                                                    <i class="fas fa-building"></i> ${assignment.location_name} | 
                                                    <i class="fas fa-layer-group"></i> ${assignment.wing_name} | 
                                                    <i class="fas fa-sitemap"></i> ${assignment.department_name}
                                                </small>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            `;
                        });
                        
                        $('#assignmentsList').html(html);
                        
                        // Enable/disable submit button based on checkbox selection
                        $('.assignment-checkbox').on('change', function() {
                            let checkedCount = $('.assignment-checkbox:checked').length;
                            $('#unassignSubmitBtn').prop('disabled', checkedCount === 0);
                            
                            // Update button text
                            if (checkedCount > 0) {
                                $('#unassignSubmitBtn').html(`<i class="fas fa-user-times"></i> Unassign ${checkedCount} Post${checkedCount > 1 ? 's' : ''}`);
                            } else {
                                $('#unassignSubmitBtn').html('<i class="fas fa-user-times"></i> Unassign Selected');
                            }
                        });
                        
                        $('#unassignModal').modal('show');
                    } else {
                        alert('No active assignments found for this employee.');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching assignments:', error);
                    alert('Error loading employee assignments. Please try again.');
                }
            });
        });

        // Handle form submission
        $('#unassignForm').on('submit', function(e) {
            console.log('Form submitted', $(this).attr('action')); // Debug log
            console.log('Form data:', $(this).serialize()); // Debug log
            // Don't prevent default - let it submit normally
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/dd_menu/assignment.blade.php ENDPATH**/ ?>