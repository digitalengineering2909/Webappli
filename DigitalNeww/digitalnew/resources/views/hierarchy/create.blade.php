@extends('layouts.app')

@section('content')
<!-- jQuery CDN -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // Verify jQuery is loaded
    if (typeof jQuery === 'undefined') {
        console.error('jQuery failed to load!');
    } else {
        console.log('jQuery loaded successfully, version:', jQuery.fn.jquery);
    }
</script>

<style>
    .form-select option:disabled {
        color: #6c757d;
        background-color: #e9ecef;
        font-style: italic;
    }
    
    .alert-info {
        border-left: 4px solid #17a2b8;
        padding: 10px;
        margin: 5px 0;
    }
    
    .alert-warning {
        border-left: 4px solid #ffc107;
        padding: 10px;
        margin: 5px 0;
    }
    
    .alert-success {
        border-left: 4px solid #28a745;
        padding: 10px;
        margin: 5px 0;
    }
    
    .alert-danger {
        border-left: 4px solid #dc3545;
        padding: 10px;
        margin: 5px 0;
    }
</style>
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>Add User to Hierarchy</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('hierarchy.store') }}" method="POST">
                        @csrf
                        
                        <div class="row g-3">
                            <!-- User Selection -->
                            <div class="col-md-6">
                                <label for="user_id" class="form-label">User <span class="text-danger">*</span></label>
                                <select name="user_id" id="user_id" class="form-select @error('user_id') is-invalid @enderror" required>
                                    <option value="">Select User</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }} ({{ $user->email }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('user_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div id="multiple-location-info" class="form-text text-info"></div>
                            </div>

                            <!-- Location Selection -->
                            <div class="col-md-6">
                                <label for="location_id" class="form-label">Location <span class="text-danger">*</span></label>
                                <select name="location_id" id="location_id" class="form-select @error('location_id') is-invalid @enderror" required>
                                    <option value="">Select Location</option>
                                    @foreach($locations as $location)
                                        <option value="{{ $location->id }}" {{ old('location_id') == $location->id ? 'selected' : '' }}>
                                            {{ $location->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('location_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Department Selection -->
                            <div class="col-md-6">
                                <label for="new_department_id" class="form-label">Department</label>
                                <select name="new_department_id" id="new_department_id" class="form-select @error('new_department_id') is-invalid @enderror">
                                    <option value="">Select Department</option>
                                    @foreach($departments as $department)
                                        <option value="{{ $department->id }}" {{ old('new_department_id') == $department->id ? 'selected' : '' }}>
                                            {{ $department->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('new_department_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Position Level -->
                            <div class="col-md-6">
                                <label for="position_level" class="form-label">Position Level <span class="text-danger">*</span></label>
                                <select name="position_level" id="position_level" class="form-select @error('position_level') is-invalid @enderror" required>
                                    <option value="">Select Position Level</option>
                                    @foreach($positionLevels as $key => $label)
                                        <option value="{{ $key }}" {{ old('position_level') == $key ? 'selected' : '' }}
                                                data-description="{{ $key == 'project_manager' ? 'Location head, not under any department' : ($key == 'hr_manager' ? 'HR head with access to all locations' : 'Reports to Project Manager') }}">
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('position_level')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div id="position-description" class="form-text text-muted"></div>
                            </div>

                            <!-- Manager Selection -->
                            <div class="col-md-6">
                                <label for="manager_id" class="form-label">Manager</label>
                                <select name="manager_id" id="manager_id" class="form-select @error('manager_id') is-invalid @enderror">
                                    <option value="">Select Manager (Auto-assigned if not selected)</option>
                                    <!-- Will be populated via AJAX based on location -->
                                </select>
                                @error('manager_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div id="auto-assignment-info" class="form-text text-info"></div>
                            </div>

                            <!-- Active Status -->
                            <div class="col-md-6">
                                <label for="is_active" class="form-label">Status</label>
                                <select name="is_active" id="is_active" class="form-select @error('is_active') is-invalid @enderror">
                                    <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('is_active')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('hierarchy.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i> Back to Hierarchy
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Save Hierarchy
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    console.log('Document ready - jQuery version:', $.fn.jquery);
    
    // Location change handler - fetch Project Manager for that location
    $("#location_id").on('change', function () {
        var locationId = $(this).val();
        var managerSelect = $("#manager_id");
        var autoAssignmentInfo = $("#auto-assignment-info");
        var positionLevelSelect = $("#position_level");
        
        console.log('Location changed to:', locationId);
        
        // Clear previous options and info
        managerSelect.find('option:not(:first)').remove();
        autoAssignmentInfo.text('');
        
        // Reset position level options
        resetPositionLevelOptions();
        
        if (locationId) {
            // Show loading
            managerSelect.append('<option value="">Loading Project Manager...</option>');
            autoAssignmentInfo.html('<div class="alert alert-info">Loading Project Manager information...</div>');
            
            // First test simple route
            var simpleUrl = window.location.origin + '/test-simple';
            console.log('Testing simple URL:', simpleUrl);
            
            $.ajax({
                url: simpleUrl,
                method: 'GET',
                success: function(response) {
                    console.log('Simple route success:', response);
                    // Now test hierarchy route
                    testHierarchyRoute();
                },
                error: function(xhr, status, error) {
                    console.log('Simple route failed:', error);
                    autoAssignmentInfo.html('<div class="alert alert-danger">Simple route test failed. Status: ' + xhr.status + '</div>');
                }
            });
        }
        
        function testHierarchyRoute() {
            // Test hierarchy route
            var testUrl = window.location.origin + '/hierarchy/test-pm';
            console.log('Testing hierarchy URL:', testUrl);
            
            $.ajax({
                url: testUrl,
                method: 'GET',
                success: function(response) {
                    console.log('Direct URL test success:', response);
                    // Now try the actual PM check
                    checkProjectManager();
                },
                error: function(xhr, status, error) {
                    console.log('Direct URL test failed:', error);
                    console.log('Status:', xhr.status);
                    console.log('Response:', xhr.responseText);
                    
                    // Try with route helper as fallback
                    $.ajax({
                        url: "{{ route('hierarchy.test_pm') }}",
                        method: 'GET',
                        success: function(response) {
                            console.log('Route helper test success:', response);
                            checkProjectManager();
                        },
                        error: function(xhr2, status2, error2) {
                            console.log('Route helper test also failed:', error2);
                            autoAssignmentInfo.html('<div class="alert alert-danger">All route tests failed. Status: ' + xhr.status + ', ' + xhr2.status + '</div>');
                        }
                    });
                }
            });
        }
        
        function checkProjectManager() {
            // Check if location has Project Manager
            $.ajax({
                url: "{{ route('hierarchy.pm_status') }}",
                method: 'GET',
                data: { location_id: locationId },
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    console.log('AJAX Success Response:', response);
                    
                    // Remove loading option
                    managerSelect.find('option:contains("Loading")').remove();
                    
                    if (response.has_pm && response.pm_details) {
                        // Location has PM - auto-populate manager field and disable PM option
                        managerSelect.append('<option value="' + response.pm_details.id + '" selected>' + 
                            response.pm_details.name + ' (Project Manager)</option>');
                        
                        // Disable Project Manager option in position level
                        positionLevelSelect.find('option[value="project_manager"]').prop('disabled', true);
                        
                        // Show success info
                        autoAssignmentInfo.html('<div class="alert alert-success">' +
                            '<i class="fas fa-check-circle"></i> <strong>Project Manager already assigned:</strong> ' + 
                            response.pm_details.name + '<br><small>Project Manager option is disabled for this location.</small></div>');
                        
                    } else {
                        // Location has no PM - enable PM option
                        positionLevelSelect.find('option[value="project_manager"]').prop('disabled', false);
                        
                        // Show warning info
                        autoAssignmentInfo.html('<div class="alert alert-warning">' +
                            '<i class="fas fa-exclamation-triangle"></i> No Project Manager assigned to this location yet. ' +
                            'You can assign one by selecting "Project Manager" position.</div>');
                    }
                },
                error: function(xhr, status, error) {
                    console.log('AJAX Error Details:');
                    console.log('Status:', status);
                    console.log('Error:', error);
                    console.log('Response Text:', xhr.responseText);
                    console.log('Status Code:', xhr.status);
                    console.log('URL:', xhr.responseURL);
                    
                    managerSelect.find('option:contains("Loading")').remove();
                    managerSelect.append('<option value="">Error loading Project Manager</option>');
                    
                    var errorMessage = 'Error loading Project Manager information. ';
                    if (xhr.status === 404) {
                        errorMessage += 'Endpoint not found. Please check if the route is properly registered.';
                    } else if (xhr.status === 403) {
                        errorMessage += 'Access denied. Please make sure you are logged in.';
                    } else if (xhr.status === 500) {
                        errorMessage += 'Server error. Please try again later.';
                    } else {
                        errorMessage += 'Status: ' + xhr.status + ', Error: ' + error;
                    }
                    
                    autoAssignmentInfo.html('<div class="alert alert-danger">' + errorMessage + '</div>');
                }
            });
        }
    });
    
    // Function to reset position level options
    function resetPositionLevelOptions() {
        $("#position_level option").prop('disabled', false);
    }

    // Trigger location change on page load if location is already selected
    if ($("#location_id").val()) {
        $("#location_id").trigger('change');
    }

    // Position level change handler - show description and manage department field
    $("#position_level").on('change', function () {
        var selectedOption = $(this).find('option:selected');
        var description = selectedOption.data('description');
        var positionLevel = $(this).val();
        
        console.log('Position level changed to:', positionLevel);
        
        // Check if selected option is disabled
        if (selectedOption.prop('disabled')) {
            // Reset to first option if disabled option is selected
            $(this).val('');
            $("#position-description").text('');
            alert('This option is not available for the selected location.');
            return;
        }
        
        // Show description
        $("#position-description").text(description || '');
        
        // Manage department field visibility
        var departmentField = $("#new_department_id").closest('.col-md-6');
        var managerField = $("#manager_id").closest('.col-md-6');
        
        if (positionLevel === 'project_manager') {
            departmentField.hide();
            managerField.hide();
            $("#new_department_id").val('');
            $("#manager_id").val('');
        } else if (positionLevel === 'hr_manager') {
            departmentField.show();
            managerField.hide();
            $("#manager_id").val('');
        } else {
            departmentField.show();
            managerField.show();
            
            // If manager field is already populated (auto-assigned), keep it
            var currentManager = $("#manager_id").val();
            if (!currentManager) {
                // Trigger location change to auto-assign manager if needed
                var locationId = $("#location_id").val();
                if (locationId) {
                    $("#location_id").trigger('change');
                }
            }
        }
    });

    // Trigger position level change on page load
    if ($("#position_level").val()) {
        $("#position_level").trigger('change');
    }

    // User selection handler - check multiple location PM capability
    $("#user_id").on('change', function () {
        var userId = $(this).val();
        var locationId = $("#location_id").val();
        var multipleLocationInfo = $("#multiple-location-info");
        
        multipleLocationInfo.text('');
        
        if (userId && locationId) {
            // Check if user is already PM in other locations
            $.ajax({
                url: "{{ route('hierarchy.check_multiple_location_pm') }}",
                method: 'GET',
                data: { 
                    user_id: userId,
                    location_id: locationId
                },
                success: function(response) {
                    if (response.total_pm_locations > 0) {
                        var locations = response.existing_locations.map(function(loc) {
                            return loc.location_name;
                        }).join(', ');
                        
                        multipleLocationInfo.html('<i class="fas fa-info-circle"></i> ' +
                            'This user is already Project Manager at: <strong>' + locations + '</strong>. ' +
                            'Users can be Project Manager at multiple locations.');
                    }
                },
                error: function() {
                    console.log('Error checking multiple location PM');
                }
            });
        }
    });
});
</script>
@endsection
