@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Leave Assignments</h1>
        <a href="{{ route('hr.leave-assignments.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Assign Leave
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>There were some problems with your input.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-calendar-check me-2"></i>Leave Assignments Management
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('hr.leave-assignments.index') }}" class="mb-3">
                <div class="row">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Search by employee name, ID, or leave type..." 
                               value="{{ $search }}">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-1"></i> Search
                        </button>
                    </div>
                    @if($search)
                    <div class="col-md-2">
                        <a href="{{ route('hr.leave-assignments.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-1"></i> Clear
                        </a>
                    </div>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Leave Type</th>
                            <th>Days</th>
                            <th>Created By</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($assignments as $assignment)
                            <tr>
                                <td>
                                    <strong>{{ $assignment->employee->name }}</strong><br>
                                    <small class="text-muted">{{ $assignment->employee->employee_id }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $assignment->leaveType->short_name }}</span><br>
                                    <small class="text-muted">{{ $assignment->leaveType->full_name }}</small>
                                </td>
                                <td>
                                    <strong class="text-primary">{{ $assignment->days }}</strong> days
                                </td>
                                <td>
                                    {{ $assignment->createdBy->name ?? 'System' }}
                                </td>
                                <td>
                                    <small>{{ $assignment->created_at->format('d M Y, h:i A') }}</small>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('hr.leave-assignments.edit', $assignment) }}" class="btn btn-sm btn-primary" title="Edit Assignment">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('hr.leave-assignments.destroy', $assignment) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this leave assignment?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Delete Assignment">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    @if($search)
                                        No leave assignments found for "{{ $search }}".
                                    @else
                                        No leave assignments found. <a href="{{ route('hr.leave-assignments.create') }}">Create one now</a>.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($assignments->hasPages())
                <div class="mt-3">
                    {{ $assignments->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

