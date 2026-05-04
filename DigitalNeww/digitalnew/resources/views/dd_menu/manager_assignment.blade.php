@extends('layouts.app')

@section('content')
<div class="container-xl px-4 mt-4">
    <hr class="mt-0 mb-4" />

    <!-- Header with History Link -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-user-tie me-2"></i>Manager Assignment
            </h1>
            <p class="text-muted">Assign managers to employee posts (Post-centric assignment)</p>
        </div>
        <a href="{{ route('manager_assignment.history') }}" class="btn btn-outline-primary">
            <i class="fas fa-history me-2"></i>View History
        </a>
    </div>

    <div class="row">
        <div class="col-xl-12">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-user-tie me-2"></i>Assign Manager to Employee Post
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Validation Errors:</strong>
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    
                    <form action="{{ route('manager_assignment.store') }}" method="POST" id="manager_assignment_form">
                        @csrf
                        <div class="row gx-3 mb-3">
                            <div class="col-md-2">
                                <label class="small mb-1">Employee Group</label>
                                <select name="group_id" id="group_id" class="form-control" required>
                                    <option value="">Select Group</option>
                                    @foreach($groups as $group)
                                        <option value="{{ $group->group_id }}" {{ old('group_id') == $group->group_id ? 'selected' : '' }}>
                                            {{ $group->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="small mb-1">Select Employee Post</label>
                                <select name="employee_id" id="employee_id" class="form-control" required disabled>
                                    <option value="">Select Employee Post</option>
                                </select>
                                <input type="hidden" id="old_employee_id" value="{{ old('employee_id') }}">
                                <input type="hidden" name="employee_post_id" id="employee_post_id" value="{{ old('employee_post_id') }}">
                                <input type="hidden" name="employee_assignment_id" id="employee_assignment_id" value="{{ old('employee_assignment_id') }}">
                            </div>
                            <div class="col-md-2">
                                <label class="small mb-1">Manager Group</label>
                                <select name="manager_group_id" id="manager_group_id" class="form-control" required>
                                    <option value="">Select Manager Group</option>
                                    @foreach($groups as $group)
                                        <option value="{{ $group->group_id }}" {{ old('manager_group_id') == $group->group_id ? 'selected' : '' }}>
                                            {{ $group->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="small mb-1">Select Manager Post</label>
                                <select name="manager_id" id="manager_id" class="form-control" required disabled>
                                    <option value="">Select Manager Post</option>
                                </select>
                                <input type="hidden" id="old_manager_id" value="{{ old('manager_id') }}">
                                <input type="hidden" id="old_manager_group_id" value="{{ old('manager_group_id') }}">
                                <input type="hidden" name="manager_post_id" id="manager_post_id" value="{{ old('manager_post_id') }}">
                                <input type="hidden" name="manager_assignment_id" id="manager_assignment_id" value="{{ old('manager_assignment_id') }}">
                            </div>
                            <div class="col-md-3">
                                <label class="small mb-1">Description</label>
                                <input type="text" name="description" id="description" class="form-control" placeholder="Enter Description" value="{{ old('description') }}">
                            </div>
                            <div class="col-md-1 d-flex align-items-end">
                                <input type="submit" class="btn btn-primary w-100" id="save-btn" value="Assign">
                            </div>
                        </div>
                        
                        <!-- Display selected employee and manager post information -->
                        <div class="row mt-3" id="selectedPostsInfo" style="display: none;">
                            <div class="col-md-6">
                                <div class="alert alert-info mb-0">
                                    <h6 class="alert-heading mb-2">
                                        <i class="fas fa-briefcase me-2"></i>Selected Employee Post
                                    </h6>
                                    <p class="mb-1"><strong>Post:</strong> <span id="displayEmployeePost" class="badge bg-primary">-</span></p>
                                    <p class="mb-1"><strong>Wing:</strong> <span id="displayEmployeeWing" class="badge bg-info">-</span></p>
                                    <p class="mb-1"><strong>Department:</strong> <span id="displayEmployeeDept" class="badge bg-secondary">-</span></p>
                                    <p class="mb-0"><strong>Currently held by:</strong> <span id="displayEmployeeName" class="text-muted">-</span></p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="alert alert-warning mb-0">
                                    <h6 class="alert-heading mb-2">
                                        <i class="fas fa-user-tie me-2"></i>Selected Manager Post
                                    </h6>
                                    <p class="mb-1"><strong>Post:</strong> <span id="displayManagerPost" class="badge bg-dark">-</span></p>
                                    <p class="mb-1"><strong>Wing:</strong> <span id="displayManagerWing" class="badge bg-warning">-</span></p>
                                    <p class="mb-1"><strong>Department:</strong> <span id="displayManagerDept" class="badge bg-secondary">-</span></p>
                                    <p class="mb-0"><strong>Currently held by:</strong> <span id="displayManagerName" class="text-muted">-</span></p>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Manager Assignment List --}}
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-list me-2"></i>Active Manager Assignments
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered text-center">
                            <thead class="table-dark">
                                <tr>
                                    <th>Employee Group</th>
                                    <th>Employee Post</th>
                                    <th>Employee Wing</th>
                                    <th>Employee Dept</th>
                                    <th>Employee Location</th>
                                    <th>Current Holder</th>
                                    <th>Manager Group</th>
                                    <th>Manager Post</th>
                                    <th>Manager Wing</th>
                                    <th>Manager Dept</th>
                                    <th>Manager Location</th>
                                    <th>Current Holder</th>
                                    <th>Description</th>
                                    <th>Created By</th>
                                    <th>Created Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($managerAssignments as $assignment)
                                <tr id="row_{{ $assignment->id }}">
                                    <td><span id="group_{{ $assignment->id }}">{{ $assignment->group->name ?? 'N/A' }}</span></td>
                                    <td>
                                        <span id="employee_post_{{ $assignment->id }}" class="badge bg-info">
                                            {{ $assignment->employeePost->user ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span id="employee_wing_{{ $assignment->id }}" class="badge bg-primary">
                                            {{ $assignment->employeeWing->name ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span id="employee_dept_{{ $assignment->id }}" class="badge bg-secondary">
                                            {{ $assignment->employeeDepartment->name ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td>
                                        @php
                                            $empLocation = null;
                                            // Use assignment_id if available (location-specific)
                                            if ($assignment->employee_assignment_id) {
                                                $empAssignment = \App\Models\Assignment::where('id', $assignment->employee_assignment_id)
                                                    ->whereNull('unassigned_at')
                                                    ->with('location')
                                                    ->first();
                                                $empLocation = $empAssignment->location ?? null;
                                            } elseif ($assignment->currentEmployeeHolder) {
                                                // Fallback: Find location from current post holder
                                                $empAssignment = \App\Models\Assignment::where('post_id', $assignment->employee_post_id)
                                                    ->whereNull('unassigned_at')
                                                    ->with('location')
                                                    ->first();
                                                $empLocation = $empAssignment->location ?? null;
                                            }
                                        @endphp
                                        <span class="badge bg-success">
                                            {{ $empLocation->name ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div>
                                            @php
                                                // Show CURRENT holder of the post (or "Post Vacant" if none)
                                                $currentHolder = $assignment->currentEmployeeHolder;
                                            @endphp
                                            @if($currentHolder)
                                                <small class="text-muted"><span id="employee_{{ $assignment->id }}">{{ $currentHolder->name }}</span></small>
                                                <br>
                                                <small class="text-muted">({{ $currentHolder->employee->employee_id ?? 'N/A' }})</small>
                                                @if($currentHolder->id != $assignment->employee_id)
                                                    <br>
                                                    <span class="badge bg-success" style="font-size: 0.65rem;">Updated Holder</span>
                                                @endif
                                            @else
                                                <small class="text-warning">
                                                    <i class="fas fa-exclamation-triangle"></i>
                                                    <strong>Post Vacant</strong>
                                                </small>
                                                <br>
                                                <small class="text-muted">No one holds this post</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td><span id="manager_group_{{ $assignment->id }}">{{ $assignment->managerGroup->name ?? 'N/A' }}</span></td>
                                    <td>
                                        <span id="manager_post_{{ $assignment->id }}" class="badge bg-warning">
                                            {{ $assignment->managerPost->user ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span id="manager_wing_{{ $assignment->id }}" class="badge bg-warning">
                                            {{ $assignment->managerWing->name ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span id="manager_dept_{{ $assignment->id }}" class="badge bg-secondary">
                                            {{ $assignment->managerDepartment->name ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td>
                                        @php
                                            $mgrLocation = null;
                                            // Use assignment_id if available (location-specific)
                                            if ($assignment->manager_assignment_id) {
                                                $mgrAssignment = \App\Models\Assignment::where('id', $assignment->manager_assignment_id)
                                                    ->whereNull('unassigned_at')
                                                    ->with('location')
                                                    ->first();
                                                $mgrLocation = $mgrAssignment->location ?? null;
                                            } elseif ($assignment->currentManagerHolder) {
                                                // Fallback: Find location from current post holder
                                                $mgrAssignment = \App\Models\Assignment::where('post_id', $assignment->manager_post_id)
                                                    ->whereNull('unassigned_at')
                                                    ->with('location')
                                                    ->first();
                                                $mgrLocation = $mgrAssignment->location ?? null;
                                            }
                                        @endphp
                                        <span class="badge bg-success">
                                            {{ $mgrLocation->name ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div>
                                            @php
                                                // Show CURRENT holder of the post (or "Post Vacant" if none)
                                                $currentManagerHolder = $assignment->currentManagerHolder;
                                            @endphp
                                            @if($currentManagerHolder)
                                                <small class="text-muted"><span id="manager_{{ $assignment->id }}">{{ $currentManagerHolder->name }}</span></small>
                                                <br>
                                                <small class="text-muted">({{ $currentManagerHolder->employee->employee_id ?? 'N/A' }})</small>
                                                @if($currentManagerHolder->id != $assignment->manager_id)
                                                    <br>
                                                    <span class="badge bg-success" style="font-size: 0.65rem;">Updated Holder</span>
                                                @endif
                                            @else
                                                <small class="text-warning">
                                                    <i class="fas fa-exclamation-triangle"></i>
                                                    <strong>Post Vacant</strong>
                                                </small>
                                                <br>
                                                <small class="text-muted">No one holds this post</small>
                                            @endif
                                        </div>
                                    </td>
                                    <td><span id="description_{{ $assignment->id }}">{{ $assignment->description }}</span></td>
                                    <td>{{ $assignment->creator->name ?? 'N/A' }}</td>
                                    <td>{{ $assignment->created_at->format('Y-m-d') }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-outline-primary edit-btn" data-id="{{ $assignment->id }}" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-warning unassign-manager-btn" 
                                                    data-id="{{ $assignment->id }}"
                                                    data-employee-post="{{ $assignment->employeePost->user ?? 'N/A' }}"
                                                    data-manager-post="{{ $assignment->managerPost->user ?? 'N/A' }}"
                                                    title="Unassign Manager">
                                                <i class="fas fa-user-times"></i>
                                            </button>
                                            <a href="{{ route('manager_assignment.destroy', $assignment->id) }}"
                                                class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Are you sure you want to delete this manager assignment?')"
                                                title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="16">No manager assignments found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Link to Historical Manager Assignments --}}
            <div class="card mt-4">
                <div class="card-body text-center">
                    <h5 class="card-title">View Manager Assignment History</h5>
                    <p class="card-text text-muted">Access detailed historical data of all unassigned manager assignments with advanced filtering options.</p>
                    <a href="{{ route('manager_assignment.history') }}" class="btn btn-outline-primary">
                        <i class="fas fa-history me-2"></i>View Historical Manager Assignments
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Unassign Manager Modal -->
<div class="modal fade" id="unassignManagerModal" tabindex="-1" aria-labelledby="unassignManagerModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title" id="unassignManagerModalLabel">
                    <i class="fas fa-user-times me-2"></i>Unassign Manager
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="unassignManagerForm" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info">
                        <h6 class="alert-heading">Manager Assignment Details:</h6>
                        <p class="mb-1"><strong>Employee Post:</strong> <span id="unassign_employee_post">-</span></p>
                        <p class="mb-0"><strong>Manager Post:</strong> <span id="unassign_manager_post">-</span></p>
                    </div>
                    
                    <div class="mb-3">
                        <label for="unassign_reason" class="form-label">Reason for Unassigning Manager <span class="text-muted">(Optional)</span></label>
                        <textarea class="form-control" id="unassign_reason" name="unassign_reason" rows="3" 
                                  placeholder="Enter reason for unassigning manager (e.g., Manager changed, Restructuring, etc.)"></textarea>
                    </div>
                    
                    <div class="alert alert-warning">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Note:</strong> This will unassign the manager. The employee post relationship will remain, and you can assign a new manager later.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-user-times me-2"></i>Unassign Manager
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let currentId = null;

    // Load employees when employee group is selected
    $('#group_id').change(function() {
        var groupId = $(this).val();
        var employeeSelect = $('#employee_id');
        
        employeeSelect.empty().append('<option value="">Select Employee Post</option>').prop('disabled', true);
        
        if (groupId) {
            employeeSelect.prop('disabled', false);
            
            $.ajax({
                url: '/manager_assignment/get-employees-by-group',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    group_id: groupId
                },
                success: function(employees) {
                    $.each(employees, function(index, employee) {
                        // Show POST first with Wing / Department / Location, then who holds it
                        // Format: "Post (Wing / Department / Location) - Currently held by: Employee Name (ID)"
                        var employeeText = employee.post_name + ' (' + employee.wing_name + ' / ' + employee.department_name + 
                                          ' / ' + employee.location_name + ') - Currently held by: ' + employee.name + ' (' + employee.employee_id + ')';
                        var optionElement = $('<option></option>')
                            .attr('value', employee.id)
                            .attr('data-post-id', employee.post_id)
                            .attr('data-post-name', employee.post_name)
                            .attr('data-wing-name', employee.wing_name)
                            .attr('data-department-name', employee.department_name)
                            .attr('data-location-name', employee.location_name)
                            .attr('data-assignment-id', employee.assignment_id)
                            .attr('data-employee-name', employee.name)
                            .attr('data-employee-id', employee.employee_id)
                            .text(employeeText);
                        employeeSelect.append(optionElement);
                    });
                }
            });

            // Load parent groups for manager group dropdown
            $.ajax({
                url: '/manager_assignment/get-parent-group',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    employee_group_id: groupId
                },
                success: function(parentGroups) {
                    var managerGroupSelect = $('#manager_group_id');
                    managerGroupSelect.empty().append('<option value="">Select Manager Group</option>');
                    
                    $.each(parentGroups, function(index, group) {
                        managerGroupSelect.append('<option value="' + group.group_id + '">' + group.name + '</option>');
                    });
                    
                    // Clear manager dropdown when manager group changes
                    $('#manager_id').empty().append('<option value="">Select Manager</option>').prop('disabled', true);
                }
            });
        }
    });

    // Load managers when manager group is selected
    $('#manager_group_id').change(function() {
        var groupId = $(this).val();
        var managerSelect = $('#manager_id');
        
        managerSelect.empty().append('<option value="">Select Manager Post</option>').prop('disabled', true);
        
        if (groupId) {
            managerSelect.prop('disabled', false);
            
            $.ajax({
                url: '/manager_assignment/get-managers-by-group',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    group_id: groupId
                },
                success: function(managers) {
                    $.each(managers, function(index, manager) {
                        // Show POST first with Wing / Department / Location, then who holds it
                        // Format: "Post (Wing / Department / Location) - Currently held by: Manager Name (ID)"
                        var managerText = manager.post_name + ' (' + manager.wing_name + ' / ' + manager.department_name + 
                                         ' / ' + manager.location_name + ') - Currently held by: ' + manager.name + ' (' + manager.employee_id + ')';
                        var optionElement = $('<option></option>')
                            .attr('value', manager.id)
                            .attr('data-post-id', manager.post_id)
                            .attr('data-post-name', manager.post_name)
                            .attr('data-wing-name', manager.wing_name)
                            .attr('data-department-name', manager.department_name)
                            .attr('data-location-name', manager.location_name)
                            .attr('data-assignment-id', manager.assignment_id)
                            .attr('data-manager-name', manager.name)
                            .attr('data-manager-id', manager.employee_id)
                            .text(managerText);
                        managerSelect.append(optionElement);
                    });
                }
            });
        }
    });

    // Show selected employee post information
    $('#employee_id').change(function() {
        var selectedOption = $(this).find('option:selected');
        var postId = selectedOption.data('post-id');
        var postName = selectedOption.data('post-name');
        var wingName = selectedOption.data('wing-name');
        var deptName = selectedOption.data('department-name');
        var assignmentId = selectedOption.data('assignment-id');
        var employeeName = selectedOption.data('employee-name');
        var employeeId = selectedOption.data('employee-id');
        
        // Set hidden employee_post_id and employee_assignment_id fields
        $('#employee_post_id').val(postId);
        $('#employee_assignment_id').val(assignmentId);
        
        if (postName) {
            $('#displayEmployeePost').text(postName);
            $('#displayEmployeeWing').text(wingName || 'N/A');
            $('#displayEmployeeDept').text(deptName || 'N/A');
            $('#displayEmployeeName').text(employeeName + ' (' + employeeId + ')');
            
            // Show info if manager is also selected
            if ($('#manager_id').val()) {
                $('#selectedPostsInfo').slideDown();
            }
        }
    });

    // Show selected manager post information
    $('#manager_id').change(function() {
        var selectedOption = $(this).find('option:selected');
        var postId = selectedOption.data('post-id');
        var postName = selectedOption.data('post-name');
        var wingName = selectedOption.data('wing-name');
        var deptName = selectedOption.data('department-name');
        var assignmentId = selectedOption.data('assignment-id');
        var managerName = selectedOption.data('manager-name');
        var managerId = selectedOption.data('manager-id');
        
        // Set hidden manager_post_id and manager_assignment_id fields
        $('#manager_post_id').val(postId);
        $('#manager_assignment_id').val(assignmentId);
        
        if (postName) {
            $('#displayManagerPost').text(postName);
            $('#displayManagerWing').text(wingName || 'N/A');
            $('#displayManagerDept').text(deptName || 'N/A');
            $('#displayManagerName').text(managerName + ' (' + managerId + ')');
            
            // Show info if employee is also selected
            if ($('#employee_id').val()) {
                $('#selectedPostsInfo').slideDown();
            }
        }
    });

    function updatetodatabase(e) {
        e.preventDefault();

        let group_id_ = $('#group_id').val();
        let employee_id_ = $('#employee_id').val();
        let manager_group_id_ = $('#manager_group_id').val();
        let manager_id_ = $('#manager_id').val();
        let description_ = $('#description').val();

        $.ajax({
            url: '/manager_assignment/update/' + currentId,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                group_id: group_id_,
                employee_id: employee_id_,
                manager_group_id: manager_group_id_,
                manager_id: manager_id_,
                description: description_
            },
            success: function (response) {
                if (response === true || response.success) {
                    // Update display values
                    let groupName = $('#group_id option:selected').text();
                    let employeeOption = $('#employee_id option:selected');
                    let employeeText = employeeOption.text().split(' - ')[0]; // Get name part only
                    let employeePostName = employeeOption.data('post-name') || 'N/A';
                    
                    let managerGroupName = $('#manager_group_id option:selected').text();
                    let managerOption = $('#manager_id option:selected');
                    let managerText = managerOption.text().split(' - ')[0]; // Get name part only
                    let managerPostName = managerOption.data('post-name') || 'N/A';
                    
                    let employeeWingName = employeeOption.data('wing-name') || 'N/A';
                    let employeeDeptName = employeeOption.data('department-name') || 'N/A';
                    let managerWingName = managerOption.data('wing-name') || 'N/A';
                    let managerDeptName = managerOption.data('department-name') || 'N/A';
                    
                    $(`#group_${currentId}`).html(groupName);
                    $(`#employee_${currentId}`).html(employeeText);
                    $(`#employee_post_${currentId}`).html(employeePostName);
                    $(`#employee_wing_${currentId}`).html(employeeWingName);
                    $(`#employee_dept_${currentId}`).html(employeeDeptName);
                    $(`#manager_group_${currentId}`).html(managerGroupName);
                    $(`#manager_${currentId}`).html(managerText);
                    $(`#manager_post_${currentId}`).html(managerPostName);
                    $(`#manager_wing_${currentId}`).html(managerWingName);
                    $(`#manager_dept_${currentId}`).html(managerDeptName);
                    $(`#description_${currentId}`).html(description_);

                    // Clear form
                    $('#group_id').val("");
                    $('#employee_id').val("").prop('disabled', true);
                    $('#manager_group_id').val("");
                    $('#manager_id').val("").prop('disabled', true);
                    $('#description').val("");
                    
                    // Hide and clear post info display
                    $('#selectedPostsInfo').slideUp();
                    $('#displayEmployeeName').text('-');
                    $('#displayEmployeePost').text('-');
                    $('#displayEmployeeWing').text('-');
                    $('#displayEmployeeDept').text('-');
                    $('#displayManagerName').text('-');
                    $('#displayManagerPost').text('-');
                    $('#displayManagerWing').text('-');
                    $('#displayManagerDept').text('-');

                    $('#save-btn').val("Assign").off('click');
                    $('#manager_assignment_form').attr('action', '{{ route("manager_assignment.store") }}');
                    currentId = null; // Reset edit mode
                    
                    // Show success message
                    alert('Manager assignment updated successfully!');
                }
            },
            error: function(xhr) {
                if (xhr.status === 400 && xhr.responseJSON && xhr.responseJSON.error) {
                    alert(xhr.responseJSON.error);
                } else if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    // Validation errors
                    let errorMsg = 'Validation errors:\n';
                    $.each(xhr.responseJSON.errors, function(key, value) {
                        errorMsg += '- ' + value[0] + '\n';
                    });
                    alert(errorMsg);
                } else {
                    alert('Error updating manager assignment: ' + (xhr.responseText || 'Unknown error'));
                }
            }
        });
    }

    $(document).ready(function () {
        // Restore old values on page load (after validation error)
        @if(old('group_id'))
            $('#group_id').val('{{ old('group_id') }}').trigger('change');
            
            // Wait for employee dropdown to load, then select old value
            setTimeout(function() {
                let oldEmployeeId = $('#old_employee_id').val();
                if (oldEmployeeId) {
                    $('#employee_id').val(oldEmployeeId).trigger('change');
                }
            }, 500);
        @endif
        
        @if(old('manager_group_id'))
            $('#manager_group_id').val('{{ old('manager_group_id') }}').trigger('change');
            
            // Wait for manager dropdown to load, then select old value
            setTimeout(function() {
                let oldManagerId = $('#old_manager_id').val();
                if (oldManagerId) {
                    $('#manager_id').val(oldManagerId).trigger('change');
                }
            }, 500);
        @endif
        
        // Unassign Manager Button Click
        $('.unassign-manager-btn').click(function() {
            let id = $(this).data('id');
            let employeePost = $(this).data('employee-post');
            let managerPost = $(this).data('manager-post');
            
            // Set modal content
            $('#unassign_employee_post').text(employeePost);
            $('#unassign_manager_post').text(managerPost);
            
            // Set form action
            $('#unassignManagerForm').attr('action', '/manager_assignment/unassign/' + id);
            
            // Show modal
            $('#unassignManagerModal').modal('show');
        });
        
        $('.edit-btn').click(function () {
            let id = $(this).data('id');
            currentId = id;

            // Get current values from the row
            let groupName = $(`#group_${id}`).text();
            let employeeName = $(`#employee_${id}`).text();
            let managerGroupName = $(`#manager_group_${id}`).text();
            let managerName = $(`#manager_${id}`).text();
            let description = $(`#description_${id}`).text();

            // Set form values
            $('#group_id').val($('#group_id option:contains("' + groupName + '")').val());
            $('#manager_group_id').val($('#manager_group_id option:contains("' + managerGroupName + '")').val());
            $('#description').val(description);

            // Trigger group changes to load employees and managers
            $('#group_id').trigger('change');
            $('#manager_group_id').trigger('change');
            
            // Set employee and manager after they are loaded
            setTimeout(function() {
                $('#employee_id').val($('#employee_id option:contains("' + employeeName + '")').val());
                $('#manager_id').val($('#manager_id option:contains("' + managerName + '")').val());
            }, 500);

            $('#save-btn').val("Update").off('click').on('click', updatetodatabase);
            $('#manager_assignment_form').attr('action', '');
            $('html, body').animate({ scrollTop: 0 }, 'fast');
        });
    });
</script>
@endsection
