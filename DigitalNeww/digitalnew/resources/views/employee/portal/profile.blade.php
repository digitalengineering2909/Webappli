@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">My Profile</h1>
        <a href="{{ route('employee.portal.index') }}" class="btn btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50 me-2"></i>Back to Dashboard
        </a>
    </div>

    @if($pendingRequest)
        <div class="alert alert-info shadow-sm mb-4">
            <div class="d-flex align-items-center">
                <i class="fas fa-clock fa-2x me-3"></i>
                <div>
                    <h5 class="alert-heading mb-1">Profile Update Pending Approval</h5>
                    <p class="mb-0">You submitted a profile update request on <strong>{{ $pendingRequest->created_at->format('M d, Y') }}</strong>. Please wait for HR to approve your changes before submitting another request.</p>
                </div>
            </div>
            <hr>
            <div class="small">
                <strong>Proposed Changes:</strong>
                <ul class="mb-0 mt-1">
                    @foreach($pendingRequest->requested_data as $field => $value)
                        <li>{{ ucwords(str_replace('_', ' ', $field)) }}: <span class="text-secondary">{{ $pendingRequest->current_data[$field] ?: '(Empty)' }}</span> <i class="fas fa-arrow-right mx-2"></i> <span class="text-primary">{{ $value ?: '(Empty)' }}</span></li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    @if($rejectedRequest && !$pendingRequest)
        <div class="alert alert-danger shadow-sm mb-4">
            <div class="d-flex align-items-center">
                <i class="fas fa-exclamation-circle fa-2x me-3"></i>
                <div>
                    <h5 class="alert-heading mb-1">Last Profile Update Rejected</h5>
                    <p class="mb-0">Your update request from <strong>{{ $rejectedRequest->created_at->format('M d, Y') }}</strong> was rejected.</p>
                </div>
            </div>
            <hr>
            <div class="mb-0">
                <strong class="text-danger"><i class="fas fa-comment-alt me-2"></i>Reason for Rejection:</strong>
                <p class="mt-1 mb-0 font-italic">{{ $rejectedRequest->rejection_reason }}</p>
            </div>
            <div class="mt-2 small text-muted">
                You can correct the details below and submit a new request.
            </div>
        </div>
    @endif

    <div class="row">
        <!-- Profile Overview Card -->
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Overview</h6>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        @if($employee->passport_photo)
                            <img class="img-profile rounded-circle img-thumbnail" src="{{ asset('storage/' . $employee->passport_photo) }}" style="width: 150px; height: 150px; object-fit: cover;">
                        @else
                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto shadow-sm" style="width: 150px; height: 150px;">
                                <i class="fas fa-user fa-5x text-gray-300"></i>
                            </div>
                        @endif
                    </div>
                    <h4 class="font-weight-bold text-gray-800 mb-1">{{ $employee->name }}</h4>
                    <p class="text-primary mb-3">{{ $employee->designation }}</p>
                    <div class="badge bg-light text-dark p-2 mb-3 shadow-sm">
                        <i class="fas fa-id-badge me-1"></i> {{ $employee->employee_id }}
                    </div>
                    <hr>
                    <div class="text-start">
                        <div class="mb-2"><small class="text-muted text-uppercase">Email</small><br>{{ $employee->email }}</div>
                        <div class="mb-2"><small class="text-muted text-uppercase">Joining Date</small><br>{{ $employee->date_of_joining?->format('d M, Y') }}</div>
                        <div class="mb-2"><small class="text-muted text-uppercase">Department</small><br>{{ $employee->department?->name }}</div>
                        <div class="mb-0"><small class="text-muted text-uppercase">Location</small><br>{{ $employee->location?->name }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Profile Form -->
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Edit Personal & Professional Details</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('employee.portal.update-profile') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <h6 class="heading-small text-muted mb-4">Profile Picture</h6>
                        <div class="row align-items-center mb-4">
                            <div class="col-auto">
                                @if($employee->passport_photo)
                                    <img id="photo-preview" class="img-profile rounded-circle img-thumbnail" src="{{ asset('storage/' . $employee->passport_photo) }}" style="width: 100px; height: 100px; object-fit: cover;">
                                @else
                                    <div id="photo-placeholder" class="rounded-circle bg-light d-flex align-items-center justify-content-center shadow-sm" style="width: 100px; height: 100px;">
                                        <i class="fas fa-user fa-3x text-gray-300"></i>
                                    </div>
                                    <img id="photo-preview" class="img-profile rounded-circle img-thumbnail d-none" src="#" style="width: 100px; height: 100px; object-fit: cover;">
                                @endif
                            </div>
                            <div class="col">
                                <label class="form-label" for="passport_photo">Upload New Photo</label>
                                <input type="file" name="passport_photo" id="passport_photo" class="form-control" accept="image/*" onchange="previewImage(this)" {{ $pendingRequest ? 'disabled' : '' }}>
                                <small class="text-muted">Allowed: JPG, JPEG, PNG. Max size: 2MB.</small>
                            </div>
                        </div>

                        <script>
                            function previewImage(input) {
                                if (input.files && input.files[0]) {
                                    var reader = new FileReader();
                                    reader.onload = function(e) {
                                        var preview = document.getElementById('photo-preview');
                                        var placeholder = document.getElementById('photo-placeholder');
                                        preview.src = e.target.result;
                                        preview.classList.remove('d-none');
                                        if (placeholder) placeholder.classList.add('d-none');
                                    }
                                    reader.readAsDataURL(input.files[0]);
                                }
                            }
                        </script>

                        <hr class="my-4">
                        <h6 class="heading-small text-muted mb-4">Contact Information</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="phone">Phone Number</label>
                                <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $employee->phone) }}" {{ $pendingRequest ? 'readonly' : '' }}>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="emergency_phone">Emergency Phone</label>
                                <input type="text" name="emergency_phone" id="emergency_phone" class="form-control" value="{{ old('emergency_phone', $employee->emergency_phone) }}" {{ $pendingRequest ? 'readonly' : '' }}>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label" for="present_address">Present Address</label>
                                <textarea name="present_address" id="present_address" rows="2" class="form-control" {{ $pendingRequest ? 'readonly' : '' }}>{{ old('present_address', $employee->present_address) }}</textarea>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label" for="permanent_address">Permanent Address</label>
                                <textarea name="permanent_address" id="permanent_address" rows="2" class="form-control" {{ $pendingRequest ? 'readonly' : '' }}>{{ old('permanent_address', $employee->permanent_address) }}</textarea>
                            </div>
                        </div>

                        <hr class="my-4">
                        <h6 class="heading-small text-muted mb-4">Identity & Government Documents</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="aadhar_number">Aadhar Card Number</label>
                                <input type="text" name="aadhar_number" id="aadhar_number" class="form-control" value="{{ old('aadhar_number', $employee->aadhar_number) }}" {{ $pendingRequest ? 'readonly' : '' }}>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="pan_number">PAN Card Number</label>
                                <input type="text" name="pan_number" id="pan_number" class="form-control" value="{{ old('pan_number', $employee->pan_number) }}" {{ $pendingRequest ? 'readonly' : '' }}>
                            </div>
                        </div>

                        <hr class="my-4">
                        <h6 class="heading-small text-muted mb-4">Bank Details</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="bank_name">Bank Name</label>
                                <input type="text" name="bank_name" id="bank_name" class="form-control" value="{{ old('bank_name', $employee->bank_name) }}" {{ $pendingRequest ? 'readonly' : '' }}>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="bank_account_number">Account Number</label>
                                <input type="text" name="bank_account_number" id="bank_account_number" class="form-control" value="{{ old('bank_account_number', $employee->bank_account_number) }}" {{ $pendingRequest ? 'readonly' : '' }}>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="ifsc_code">IFSC Code</label>
                                <input type="text" name="ifsc_code" id="ifsc_code" class="form-control" value="{{ old('ifsc_code', $employee->ifsc_code) }}" {{ $pendingRequest ? 'readonly' : '' }}>
                            </div>
                        </div>

                        <hr class="my-4">
                        <h6 class="heading-small text-muted mb-4">Family & Nominee Information</h6>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="father_name">Father's Name</label>
                                <input type="text" name="father_name" id="father_name" class="form-control" value="{{ old('father_name', $employee->father_name) }}" {{ $pendingRequest ? 'readonly' : '' }}>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="nominee_name">Nominee Name</label>
                                <input type="text" name="nominee_name" id="nominee_name" class="form-control" value="{{ old('nominee_name', $employee->nominee_name) }}" {{ $pendingRequest ? 'readonly' : '' }}>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="nominee_relation">Nominee Relation</label>
                                <input type="text" name="nominee_relation" id="nominee_relation" class="form-control" value="{{ old('nominee_relation', $employee->nominee_relation) }}" {{ $pendingRequest ? 'readonly' : '' }}>
                            </div>
                        </div>

                        @if(!$pendingRequest)
                            <div class="mt-4 text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Request Profile Update
                                </button>
                            </div>
                        @else
                            <div class="mt-4">
                                <div class="alert alert-warning py-2 mb-0">
                                    <i class="fas fa-exclamation-triangle me-2"></i>Editing is disabled while a request is pending approval.
                                </div>
                            </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
