@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Profile Update Requests</h1>
        <div class="d-flex gap-2">
            <a href="{{ route('hr.employees.index') }}" class="btn btn-secondary">
                <i class="fas fa-users me-2"></i>Back to Employees
            </a>
            <a href="{{ route('hr.dashboard') }}" class="btn btn-info">
                <i class="fas fa-tachometer-alt me-2"></i>HR Dashboard
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Pending Requests</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $requests->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Pending Profile Update Requests</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Employee ID</th>
                            <th>Name</th>
                            <th>Changed Fields</th>
                            <th>Requested At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $request)
                            <tr>
                                <td>
                                    <span class="badge bg-primary text-white">{{ $request->employee->employee_id }}</span>
                                </td>
                                <td>{{ $request->employee->name }}</td>
                                <td>
                                    @foreach(array_keys($request->requested_data) as $field)
                                        <span class="badge bg-light text-dark border me-1">
                                            {{ ucwords(str_replace('_', ' ', $field)) }}
                                        </span>
                                    @endforeach
                                </td>
                                <td>{{ $request->created_at->format('M d, Y H:i') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('hr.profile-updates.show', $request) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye me-1"></i> Review Changes
                                        </a>
                                        <form action="{{ route('hr.profile-updates.approve', $request) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success mx-1" onclick="return confirm('Are you sure you want to approve and apply these changes?')">
                                                <i class="fas fa-check me-1"></i> Approve
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    <h5 class="text-muted">No pending profile update requests found.</h5>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
