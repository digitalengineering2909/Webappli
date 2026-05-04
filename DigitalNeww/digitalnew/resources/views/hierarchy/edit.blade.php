@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>Edit User Hierarchy</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('hierarchy.update', $hierarchy->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row g-3">
                            <!-- User Selection -->
                            <div class="col-md-6">
                                <label for="user_id" class="form-label">User <span class="text-danger">*</span></label>
                                <select name="user_id" id="user_id" class="form-select @error('user_id') is-invalid @enderror" required>
                                    <option value="">Select User</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" 
                                                {{ (old('user_id', $hierarchy->user_id) == $user->id) ? 'selected' : '' }}>
                                            {{ $user->name }} ({{ $user->email }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('user_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Location Selection -->
                            <div class="col-md-6">
                                <label for="location_id" class="form-label">Location <span class="text-danger">*</span></label>
                                <select name="location_id" id="location_id" class="form-select @error('location_id') is-invalid @enderror" required>
                                    <option value="">Select Location</option>
                                    @foreach($locations as $location)
                                        <option value="{{ $location->id }}" 
                                                {{ (old('location_id', $hierarchy->location_id) == $location->id) ? 'selected' : '' }}>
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
                                        <option value="{{ $department->id }}" 
                                                {{ (old('new_department_id', $hierarchy->new_department_id) == $department->id) ? 'selected' : '' }}>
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
                                        <option value="{{ $key }}" 
                                                {{ (old('position_level', $hierarchy->position_level) == $key) ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('position_level')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Manager Selection -->
                            <div class="col-md-6">
                                <label for="manager_id" class="form-label">Manager</label>
                                <select name="manager_id" id="manager_id" class="form-select @error('manager_id') is-invalid @enderror">
                                    <option value="">Select Manager (Optional)</option>
                                    <!-- Will be populated via AJAX based on location -->
                                </select>
                                @error('manager_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Active Status -->
                            <div class="col-md-6">
                                <label for="is_active" class="form-label">Status</label>
                                <select name="is_active" id="is_active" class="form-select @error('is_active') is-invalid @enderror">
                                    <option value="1" {{ (old('is_active', $hierarchy->is_active) == '1') ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ (old('is_active', $hierarchy->is_active) == '0') ? 'selected' : '' }}>Inactive</option>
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
                                        <i class="fas fa-save"></i> Update Hierarchy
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
    // Location change handler - filter managers by location
    $("#location_id").on('change', function () {
        var locationId = $(this).val();
        var managerSelect = $("#manager_id");
        var currentManagerId = {{ $hierarchy->manager_id ?? 'null' }};
        
        // Clear current options except first one
        managerSelect.find('option:not(:first)').remove();
        
        if (locationId) {
            // Fetch managers for this location
            $.ajax({
                url: "{{ route('hierarchy.users_by_location') }}",
                method: 'GET',
                data: { location_id: locationId },
                success: function(response) {
                    response.forEach(function(user) {
                        var selected = (user.id == currentManagerId) ? 'selected' : '';
                        managerSelect.append(
                            '<option value="' + user.id + '" ' + selected + '>' + 
                            user.name + ' (' + user.primary_role + ')' +
                            '</option>'
                        );
                    });
                },
                error: function() {
                    console.log('Error fetching managers for location');
                }
            });
        }
    });

    // Trigger location change on page load if location is already selected
    if ($("#location_id").val()) {
        $("#location_id").trigger('change');
    }
});
</script>
@endsection
