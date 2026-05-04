@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Employee</h1>
        <div class="d-flex gap-2">
            <a href="{{ route('hr.employees.show', $employee) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Employee
            </a>
            <a href="{{ route('hr.employees.index') }}" class="btn btn-info">
                <i class="fas fa-users me-2"></i>All Employees
            </a>
            <a href="{{ route('hr.dashboard') }}" class="btn btn-primary">
                <i class="fas fa-tachometer-alt me-2"></i>HR Dashboard
            </a>
        </div>
    </div>

    <!-- Employee Form -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-user-edit me-2"></i>Edit Employee Information
            </h6>
        </div>
        <div class="card-body">
            <form action="{{ route('hr.employees.update', $employee) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <!-- Basic Information Section -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="alert alert-primary">
                            <h5 class="alert-heading">
                                <i class="fas fa-user me-2"></i>Basic Information
                            </h5>
                            <p class="mb-0">Update the basic employee information.</p>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="name" class="form-label">
                                <i class="fas fa-user me-1"></i>Full Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', $employee->name) }}" 
                                   placeholder="Enter employee's full name" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="email" class="form-label">
                                <i class="fas fa-envelope me-1"></i>Email Address <span class="text-danger">*</span>
                            </label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email', $employee->email) }}" 
                                   placeholder="Enter email address" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="phone" class="form-label">
                                <i class="fas fa-phone me-1"></i>Phone Number
                            </label>
                            <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                   id="phone" name="phone" value="{{ old('phone', $employee->phone) }}" 
                                   placeholder="Enter phone number">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="mobile_regular" class="form-label">
                                <i class="fas fa-mobile-alt me-1"></i>Mobile Number
                            </label>
                            <input type="text" class="form-control @error('mobile_regular') is-invalid @enderror" 
                                   id="mobile_regular" name="mobile_regular" value="{{ old('mobile_regular', $employee->mobile_regular) }}" 
                                   placeholder="Enter mobile number">
                            @error('mobile_regular')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="date_of_birth" class="form-label">
                                <i class="fas fa-birthday-cake me-1"></i>Date of Birth
                            </label>
                            <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror" 
                                   id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', $employee->date_of_birth?->format('Y-m-d')) }}">
                            @error('date_of_birth')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="date_of_joining" class="form-label">
                                <i class="fas fa-calendar-plus me-1"></i>Date of Joining <span class="text-danger">*</span>
                            </label>
                            <input type="date" class="form-control @error('date_of_joining') is-invalid @enderror" 
                                   id="date_of_joining" name="date_of_joining" value="{{ old('date_of_joining', $employee->date_of_joining?->format('Y-m-d')) }}" required>
                            @error('date_of_joining')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Work Information Section -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="alert alert-info">
                            <h5 class="alert-heading">
                                <i class="fas fa-briefcase me-2"></i>Work Information
                            </h5>
                            <p class="mb-0">Update work-related information.</p>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="location_id" class="form-label">
                                <i class="fas fa-map-marker-alt me-1"></i>Work Location <span class="text-danger">*</span>
                            </label>
                            <select class="form-control @error('location_id') is-invalid @enderror" 
                                    id="location_id" name="location_id" required>
                                <option value="">Select Location</option>
                                @foreach($locations as $location)
                                    <option value="{{ $location->id }}" 
                                            {{ old('location_id', $employee->location_id) == $location->id ? 'selected' : '' }}>
                                        {{ $location->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('location_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="department_id" class="form-label">
                                <i class="fas fa-building me-1"></i>Department <span class="text-danger">*</span>
                            </label>
                            <select class="form-control @error('department_id') is-invalid @enderror" 
                                    id="department_id" name="department_id" required>
                                <option value="">Select Department</option>
                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}" 
                                            {{ old('department_id', $employee->department_id) == $department->id ? 'selected' : '' }}>
                                        {{ $department->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('department_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="role_id" class="form-label">
                                <i class="fas fa-user-tag me-1"></i>Role <span class="text-danger">*</span>
                            </label>
                            <select class="form-control @error('role_id') is-invalid @enderror" 
                                    id="role_id" name="role_id" required>
                                <option value="">Select Role</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}" 
                                            {{ old('role_id', $employee->role_id) == $role->id ? 'selected' : '' }}>
                                        {{ $role->display_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('role_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="manager_id" class="form-label">
                                <i class="fas fa-user-tie me-1"></i>Reporting Manager
                            </label>
                            <select class="form-control @error('manager_id') is-invalid @enderror" 
                                    id="manager_id" name="manager_id">
                                <option value="">Select Manager</option>
                                @foreach($managers as $manager)
                                    <option value="{{ $manager->id }}" 
                                            {{ old('manager_id', $employee->manager_id) == $manager->id ? 'selected' : '' }}>
                                        {{ $manager->name }} ({{ $manager->employee_id }})
                                    </option>
                                @endforeach
                            </select>
                            @error('manager_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="designation" class="form-label">
                                <i class="fas fa-id-card me-1"></i>Job Title/Designation
                            </label>
                            <input type="text" class="form-control @error('designation') is-invalid @enderror" 
                                   id="designation" name="designation" value="{{ old('designation', $employee->designation) }}" 
                                   placeholder="Enter job title">
                            @error('designation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="salary" class="form-label">
                                <i class="fas fa-rupee-sign me-1"></i>Annual Salary
                            </label>
                            <input type="number" class="form-control @error('salary') is-invalid @enderror" 
                                   id="salary" name="salary" value="{{ old('salary', $employee->salary) }}" 
                                   placeholder="Enter annual salary" step="0.01">
                            @error('salary')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Personal Information Section -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="alert alert-success">
                            <h5 class="alert-heading">
                                <i class="fas fa-user-circle me-2"></i>Personal Information
                            </h5>
                            <p class="mb-0">Update personal details.</p>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="gender" class="form-label">
                                <i class="fas fa-venus-mars me-1"></i>Gender
                            </label>
                            <select class="form-control @error('gender') is-invalid @enderror" 
                                    id="gender" name="gender">
                                <option value="">Select Gender</option>
                                <option value="Male" {{ old('gender', $employee->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ old('gender', $employee->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                                <option value="Other" {{ old('gender', $employee->gender) == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('gender')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="blood_group" class="form-label">
                                <i class="fas fa-tint me-1"></i>Blood Group
                            </label>
                            <select class="form-control @error('blood_group') is-invalid @enderror" 
                                    id="blood_group" name="blood_group">
                                <option value="">Select Blood Group</option>
                                <option value="A+" {{ old('blood_group', $employee->blood_group) == 'A+' ? 'selected' : '' }}>A+</option>
                                <option value="A-" {{ old('blood_group', $employee->blood_group) == 'A-' ? 'selected' : '' }}>A-</option>
                                <option value="B+" {{ old('blood_group', $employee->blood_group) == 'B+' ? 'selected' : '' }}>B+</option>
                                <option value="B-" {{ old('blood_group', $employee->blood_group) == 'B-' ? 'selected' : '' }}>B-</option>
                                <option value="AB+" {{ old('blood_group', $employee->blood_group) == 'AB+' ? 'selected' : '' }}>AB+</option>
                                <option value="AB-" {{ old('blood_group', $employee->blood_group) == 'AB-' ? 'selected' : '' }}>AB-</option>
                                <option value="O+" {{ old('blood_group', $employee->blood_group) == 'O+' ? 'selected' : '' }}>O+</option>
                                <option value="O-" {{ old('blood_group', $employee->blood_group) == 'O-' ? 'selected' : '' }}>O-</option>
                            </select>
                            @error('blood_group')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="marital_status" class="form-label">
                                <i class="fas fa-heart me-1"></i>Marital Status
                            </label>
                            <select class="form-control @error('marital_status') is-invalid @enderror" 
                                    id="marital_status" name="marital_status">
                                <option value="">Select Marital Status</option>
                                <option value="Single" {{ old('marital_status', $employee->marital_status) == 'Single' ? 'selected' : '' }}>Single</option>
                                <option value="Married" {{ old('marital_status', $employee->marital_status) == 'Married' ? 'selected' : '' }}>Married</option>
                                <option value="Divorced" {{ old('marital_status', $employee->marital_status) == 'Divorced' ? 'selected' : '' }}>Divorced</option>
                                <option value="Widowed" {{ old('marital_status', $employee->marital_status) == 'Widowed' ? 'selected' : '' }}>Widowed</option>
                            </select>
                            @error('marital_status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="nationality" class="form-label">
                                <i class="fas fa-flag me-1"></i>Nationality
                            </label>
                            <input type="text" class="form-control @error('nationality') is-invalid @enderror" 
                                   id="nationality" name="nationality" value="{{ old('nationality', $employee->nationality) }}" 
                                   placeholder="Enter nationality">
                            @error('nationality')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Address Information Section -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="alert alert-warning">
                            <h5 class="alert-heading">
                                <i class="fas fa-home me-2"></i>Address Information
                            </h5>
                            <p class="mb-0">Update address details.</p>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="present_address" class="form-label">
                                <i class="fas fa-map-marker-alt me-1"></i>Present Address
                            </label>
                            <textarea class="form-control @error('present_address') is-invalid @enderror" 
                                      id="present_address" name="present_address" rows="3" 
                                      placeholder="Enter present address">{{ old('present_address', $employee->present_address) }}</textarea>
                            @error('present_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="permanent_address" class="form-label">
                                <i class="fas fa-home me-1"></i>Permanent Address
                            </label>
                            <textarea class="form-control @error('permanent_address') is-invalid @enderror" 
                                      id="permanent_address" name="permanent_address" rows="3" 
                                      placeholder="Enter permanent address">{{ old('permanent_address', $employee->permanent_address) }}</textarea>
                            @error('permanent_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="emergency_contact" class="form-label">
                                <i class="fas fa-phone-alt me-1"></i>Emergency Contact Name
                            </label>
                            <input type="text" class="form-control @error('emergency_contact') is-invalid @enderror" 
                                   id="emergency_contact" name="emergency_contact" value="{{ old('emergency_contact', $employee->emergency_contact) }}" 
                                   placeholder="Enter emergency contact name">
                            @error('emergency_contact')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="emergency_phone" class="form-label">
                                <i class="fas fa-phone me-1"></i>Emergency Contact Phone
                            </label>
                            <input type="text" class="form-control @error('emergency_phone') is-invalid @enderror" 
                                   id="emergency_phone" name="emergency_phone" value="{{ old('emergency_phone', $employee->emergency_phone) }}" 
                                   placeholder="Enter emergency contact phone">
                            @error('emergency_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Document Information Section -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="alert alert-secondary">
                            <h5 class="alert-heading">
                                <i class="fas fa-file-alt me-2"></i>Document Information
                            </h5>
                            <p class="mb-0">Update document details.</p>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="pan_number" class="form-label">
                                <i class="fas fa-id-card me-1"></i>PAN Number
                            </label>
                            <input type="text" class="form-control @error('pan_number') is-invalid @enderror" 
                                   id="pan_number" name="pan_number" value="{{ old('pan_number', $employee->pan_number) }}" 
                                   placeholder="Enter PAN number">
                            @error('pan_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="aadhar_number" class="form-label">
                                <i class="fas fa-id-card me-1"></i>Aadhar Number
                            </label>
                            <input type="text" class="form-control @error('aadhar_number') is-invalid @enderror" 
                                   id="aadhar_number" name="aadhar_number" value="{{ old('aadhar_number', $employee->aadhar_number) }}" 
                                   placeholder="Enter Aadhar number">
                            @error('aadhar_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="bank_account_number" class="form-label">
                                <i class="fas fa-university me-1"></i>Bank Account Number
                            </label>
                            <input type="text" class="form-control @error('bank_account_number') is-invalid @enderror" 
                                   id="bank_account_number" name="bank_account_number" value="{{ old('bank_account_number', $employee->bank_account_number) }}" 
                                   placeholder="Enter bank account number">
                            @error('bank_account_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="bank_name" class="form-label">
                                <i class="fas fa-university me-1"></i>Bank Name
                            </label>
                            <input type="text" class="form-control @error('bank_name') is-invalid @enderror" 
                                   id="bank_name" name="bank_name" value="{{ old('bank_name', $employee->bank_name) }}" 
                                   placeholder="Enter bank name">
                            @error('bank_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="ifsc_code" class="form-label">
                                <i class="fas fa-code me-1"></i>IFSC Code
                            </label>
                            <input type="text" class="form-control @error('ifsc_code') is-invalid @enderror" 
                                   id="ifsc_code" name="ifsc_code" value="{{ old('ifsc_code', $employee->ifsc_code) }}" 
                                   placeholder="Enter IFSC code">
                            @error('ifsc_code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="uan" class="form-label">
                                <i class="fas fa-id-badge me-1"></i>UAN (Universal Account Number)
                            </label>
                            <input type="text" class="form-control @error('uan') is-invalid @enderror" 
                                   id="uan" name="uan" value="{{ old('uan', $employee->uan) }}" 
                                   placeholder="Enter UAN">
                            @error('uan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Additional Information Section -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="alert alert-light">
                            <h5 class="alert-heading">
                                <i class="fas fa-info-circle me-2"></i>Additional Information
                            </h5>
                            <p class="mb-0">Add any additional notes or remarks.</p>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="qualification" class="form-label">
                                <i class="fas fa-graduation-cap me-1"></i>Qualification
                            </label>
                            <input type="text" class="form-control @error('qualification') is-invalid @enderror" 
                                   id="qualification" name="qualification" value="{{ old('qualification', $employee->qualification) }}" 
                                   placeholder="Enter qualification">
                            @error('qualification')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="father_name" class="form-label">
                                <i class="fas fa-user me-1"></i>Father's Name
                            </label>
                            <input type="text" class="form-control @error('father_name') is-invalid @enderror" 
                                   id="father_name" name="father_name" value="{{ old('father_name', $employee->father_name) }}" 
                                   placeholder="Enter father's name">
                            @error('father_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-12">
                        <div class="form-group mb-3">
                            <label for="notes" class="form-label">
                                <i class="fas fa-sticky-note me-1"></i>Notes
                            </label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" name="notes" rows="3" 
                                      placeholder="Enter any additional notes">{{ old('notes', $employee->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="row">
                    <div class="col-12">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('hr.employees.show', $employee) }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Update Employee
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
