@extends('layouts.app')

@section('content')
<div class="container-xl px-4 mt-4">
    <hr class="mt-0 mb-4" />

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-map-marker-alt me-2"></i>Assign Location Head
            </h1>
            <p class="text-muted">Assign location head for each location (One head per location)</p>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-12">
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-user-tie me-2"></i>Assign Location Head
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
                    
                    <form action="{{ route('location-head.store') }}" method="POST" id="locationHeadForm">
                        @csrf
                        <div class="row gx-3 mb-3">
                            <div class="col-md-4">
                                <label class="small mb-1">Select Location <span class="text-danger">*</span></label>
                                <select name="location_id" id="location_id" class="form-control" required>
                                    <option value="">Select Location</option>
                                    @foreach($locations as $location)
                                        <option value="{{ $location->id }}" {{ old('location_id') == $location->id ? 'selected' : '' }}>
                                            {{ $location->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="small mb-1">Select Employee <span class="text-danger">*</span></label>
                                <select name="employee_id" id="employee_id" class="form-control" required disabled>
                                    <option value="">Select Location First</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="small mb-1">&nbsp;</label>
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-save me-1"></i>Assign
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Current Location Heads Table -->
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-list me-2"></i>Current Location Heads
                </div>
                <div class="card-body">
                    @if($locationHeads->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Location</th>
                                        <th>Employee Name</th>
                                        <th>Employee ID</th>
                                        <th>Assigned On</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($locationHeads as $head)
                                        <tr>
                                            <td><strong>{{ $head->location_name }}</strong></td>
                                            <td>{{ $head->employee_name }}</td>
                                            <td>{{ $head->employee_id }}</td>
                                            <td>{{ \Carbon\Carbon::parse($head->created_at)->format('M d, Y h:i A') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>No location heads assigned yet.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Script loaded');
    
    const locationSelect = document.getElementById('location_id');
    const employeeSelect = document.getElementById('employee_id');
    
    if (!locationSelect || !employeeSelect) {
        console.error('Elements not found');
        return;
    }
    
    console.log('Elements found');
    
    // When location changes, load employees
    locationSelect.addEventListener('change', function() {
        const locationId = this.value;
        console.log('Location changed:', locationId);
        
        if (locationId) {
            // Enable employee dropdown
            employeeSelect.disabled = false;
            employeeSelect.innerHTML = '<option value="">Loading employees...</option>';
            
            // Make AJAX request
            fetch('{{ route("location-head.get-employees") }}?location_id=' + locationId)
                .then(response => {
                    console.log('Response status:', response.status);
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(employees => {
                    console.log('Employees received:', employees);
                    employeeSelect.innerHTML = '<option value="">Select Employee</option>';
                    
                    if (employees.length === 0) {
                        employeeSelect.innerHTML += '<option value="" disabled>No employees found for this location</option>';
                    } else {
                        employees.forEach(function(employee) {
                            const option = document.createElement('option');
                            option.value = employee.id;
                            option.textContent = employee.name + ' (' + employee.employee_id + ')';
                            employeeSelect.appendChild(option);
                        });
                    }
                })
                .catch(error => {
                    console.error('Error loading employees:', error);
                    employeeSelect.innerHTML = '<option value="">Error loading employees</option>';
                });
        } else {
            // Disable employee dropdown
            employeeSelect.disabled = true;
            employeeSelect.innerHTML = '<option value="">Select Location First</option>';
        }
    });

    // Form submission
    document.getElementById('locationHeadForm').addEventListener('submit', function(e) {
        const locationId = locationSelect.value;
        const employeeId = employeeSelect.value;
        
        if (!locationId || !employeeId) {
            e.preventDefault();
            alert('Please select both location and employee.');
            return false;
        }
    });
});
</script>
@endsection

