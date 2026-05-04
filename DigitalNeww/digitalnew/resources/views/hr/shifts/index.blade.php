@extends('layouts.app')

@php
use Carbon\Carbon;
@endphp

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Manage Shifts</h1>
        <a href="{{ route('hr.shifts.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Assign Shift
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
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
                <i class="fas fa-clock me-2"></i>Shift Assignments
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('hr.shifts.index') }}" class="mb-3">
                <div class="row">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Search by employee name or ID..." 
                               value="{{ $search }}">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-1"></i> Search
                        </button>
                    </div>
                    @if($search)
                    <div class="col-md-2">
                        <a href="{{ route('hr.shifts.index') }}" class="btn btn-secondary">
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
                            <th>Shift Name</th>
                            <th>Start Time</th>
                            <th>Working Hours</th>
                            <th>Effective From</th>
                            <th>Effective To</th>
                            <th>Created By</th>
                            <th>Updated At</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($shifts as $shift)
                            <tr>
                                <td>
                                    <strong>{{ $shift->employee->name }}</strong><br>
                                    <small class="text-muted">{{ $shift->employee->employee_id }}</small>
                                </td>
                                <td>{{ $shift->shift_name }}</td>
                                <td>{{ Carbon::parse($shift->start_time)->format('h:i A') }}</td>
                                <td>{{ number_format($shift->total_working_hours, 2) }} hrs</td>
                                <td>{{ $shift->effective_from->format('d M Y') }}</td>
                                <td>{{ $shift->effective_to ? $shift->effective_to->format('d M Y') : 'Active' }}</td>
                                <td>{{ $shift->createdBy->name ?? 'System' }}</td>
                                <td>
                                    <small>{{ $shift->updated_at->format('d M Y, h:i A') }}</small>
                                </td>
                                <td>
                                    @if($shift->effective_to)
                                        <span class="badge bg-secondary">Ended</span>
                                    @else
                                        <span class="badge bg-success">Active</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('hr.shifts.edit', $shift) }}" class="btn btn-sm btn-primary" title="Edit Shift">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted">
                                    @if($search)
                                        No shifts found for "{{ $search }}".
                                    @else
                                        No shift assignments found.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($shifts->hasPages())
                <div class="mt-3">
                    {{ $shifts->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

