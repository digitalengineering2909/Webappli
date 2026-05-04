@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Review Profile Update</h1>
        <a href="{{ route('hr.profile-updates.index') }}" class="btn btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50 me-2"></i>Back to List
        </a>
    </div>

    <div class="row">
        <!-- Employee Info -->
        <div class="col-lg-12 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Employee Information</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $request->employee->name }} ({{ $request->employee->employee_id }})</div>
                            <div class="text-muted small">Requested At: {{ $request->created_at->format('M d, Y H:i') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Comparison Table -->
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Requested Changes Comparison</h6>
                    <span class="badge bg-warning text-dark">Pending Approval</span>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr class="bg-light">
                                    <th style="width: 25%;">Field</th>
                                    <th style="width: 37%;">Current Value</th>
                                    <th style="width: 37%;">Requested Value</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($request->requested_data as $field => $newValue)
                                    <tr>
                                        <td class="font-weight-bold">{{ ucwords(str_replace('_', ' ', $field)) }}</td>
                                        <td class="text-danger bg-light-danger">
                                            @if($field === 'passport_photo')
                                                @if($request->current_data[$field])
                                                    <img src="{{ asset('storage/' . $request->current_data[$field]) }}" style="width: 80px; height: 80px; object-fit: cover;" class="img-thumbnail">
                                                @else
                                                    (No Photo)
                                                @endif
                                            @else
                                                {{ $request->current_data[$field] ?: '(Empty)' }}
                                            @endif
                                        </td>
                                        <td class="text-success bg-light-success font-weight-bold">
                                            @if($field === 'passport_photo')
                                                <img src="{{ asset('storage/' . $newValue) }}" style="width: 80px; height: 80px; object-fit: cover; border: 2px solid #1cc88a;" class="img-thumbnail">
                                            @else
                                                {{ $newValue ?: '(Empty)' }}
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Approval/Rejection Actions -->
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Actions</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-3">
                        <form action="{{ route('hr.profile-updates.approve', $request) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success btn-block w-100" onclick="return confirm('Approve and apply these changes?')">
                                <i class="fas fa-check-circle me-2"></i>Approve & Apply
                            </button>
                        </form>

                        <hr>

                        <form action="{{ route('hr.profile-updates.reject', $request) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="rejection_reason" class="form-label font-weight-bold">Rejection Reason</label>
                                <textarea name="rejection_reason" id="rejection_reason" rows="3" class="form-control" placeholder="Explain why this update is being rejected..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-danger btn-block w-100">
                                <i class="fas fa-times-circle me-2"></i>Reject Request
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Notes for HR -->
            <div class="card shadow mb-4">
                <div class="card-body small">
                    <h6 class="font-weight-bold">Note for HR:</h6>
                    <p class="mb-0 text-muted">Approving this request will immediately update the employee's official record with the values shown in the "Requested Value" column.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-light-danger { background-color: #fff5f5; }
    .bg-light-success { background-color: #f6fff6; }
</style>
@endsection
