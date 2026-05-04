@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Attendance View</h1>
            <p class="text-muted mb-0">View employee attendance - Present and Absent status</p>
        </div>
        <a href="{{ route('hr.dashboard') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to HR Dashboard
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-body">
            <form class="row g-3 mb-3" method="GET" action="{{ route('hr.attendance.view') }}">
                <div class="col-auto">
                    <label class="form-label mb-0 fw-semibold">Select Date</label>
                    <input type="date" name="date" class="form-control" value="{{ $date->format('Y-m-d') }}">
                </div>
                <div class="col-auto d-flex align-items-end">
                    <button class="btn btn-primary"><i class="fas fa-filter me-1"></i> Filter</button>
                </div>
                <div class="col-auto d-flex align-items-end">
                    <a href="{{ route('hr.attendance.view', ['date' => \Carbon\Carbon::today('Asia/Kolkata')->format('Y-m-d')]) }}" class="btn btn-outline-secondary">
                        <i class="fas fa-calendar-day me-1"></i> Today
                    </a>
                </div>
                <div class="col-auto d-flex align-items-end">
                    <a href="{{ route('hr.attendance.monthly') }}" class="btn btn-outline-primary">
                        <i class="fas fa-calendar-alt me-1"></i> Monthly
                    </a>
                </div>
                <div class="col-auto d-flex align-items-end">
                    <a href="{{ route('hr.attendance.yearly') }}" class="btn btn-outline-info">
                        <i class="fas fa-calendar me-1"></i> Yearly
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card shadow h-100 border-start border-success border-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs fw-bold text-success text-uppercase mb-1">
                                Present
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">
                                {{ $employees->filter(function($employee) use ($attendances, $approvedLeaves, $approvedEmergencyLeaves) {
                                    $attendance = $attendances->get($employee->id);
                                    $hasLeave = $approvedLeaves->has($employee->id) || $approvedEmergencyLeaves->has($employee->id);
                                    // Present: Has approved attendance, not a leave, has start_time, and no approved leave
                                    return $attendance && !$attendance->is_leave && $attendance->status === 'approved' && $attendance->start_time && !$hasLeave;
                                })->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow h-100 border-start border-danger border-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs fw-bold text-danger text-uppercase mb-1">
                                Absent
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">
                                {{ $employees->filter(function($employee) use ($attendances, $approvedLeaves, $approvedEmergencyLeaves) {
                                    $attendance = $attendances->get($employee->id);
                                    $hasLeave = $approvedLeaves->has($employee->id) || $approvedEmergencyLeaves->has($employee->id);
                                    // Absent: No attendance record, or attendance is not approved/present, and no leave
                                    return !$hasLeave && (!$attendance || $attendance->is_leave || $attendance->status !== 'approved' || !$attendance->start_time);
                                })->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-times-circle fa-2x text-danger"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow h-100 border-start border-warning border-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs fw-bold text-warning text-uppercase mb-1">
                                On Leave
                            </div>
                            <div class="h5 mb-0 fw-bold text-gray-800">
                                {{ $employees->filter(function($employee) use ($attendances, $approvedLeaves, $approvedEmergencyLeaves) {
                                    $attendance = $attendances->get($employee->id);
                                    $hasLeave = $approvedLeaves->has($employee->id) || $approvedEmergencyLeaves->has($employee->id);
                                    // On Leave: Has approved leave (regular or emergency) or attendance marked as leave
                                    return ($attendance && $attendance->is_leave) || $hasLeave;
                                })->count() }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-times fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Attendance for {{ $date->format('l, F d, Y') }}</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive" style="max-height: 70vh;">
                <table class="table table-striped align-middle mb-0">
                    <thead class="table-light sticky-top">
                        <tr>
                            <th>Employee ID</th>
                            <th>Employee Name</th>
                            <th>Department</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>Start Time</th>
                            <th>End Time</th>
                            <th>Duration</th>
                            <th>Leave Type</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employees as $employee)
                            @php
                                $attendance = $attendances->get($employee->id);
                                $hasLeave = $approvedLeaves->has($employee->id) || $approvedEmergencyLeaves->has($employee->id);
                                $regularLeave = $approvedLeaves->get($employee->id);
                                $emergencyLeave = $approvedEmergencyLeaves->get($employee->id);
                                
                                // Determine if present
                                $isPresent = $attendance && !$attendance->is_leave && $attendance->status === 'approved' && $attendance->start_time && !$hasLeave;
                                
                                // Determine if on leave
                                $isOnLeave = ($attendance && $attendance->is_leave) || $hasLeave;
                                
                                // Calculate duration if present
                                $duration = null;
                                if ($attendance && $attendance->start_time && $attendance->end_time) {
                                    $start = Carbon\Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->start_time, 'Asia/Kolkata');
                                    $end = Carbon\Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->end_time, 'Asia/Kolkata');
                                    $duration = $start->diff($end);
                                }
                            @endphp
                            <tr>
                                <td>
                                    <strong>{{ $employee->employee_id }}</strong>
                                </td>
                                <td>
                                    <strong>{{ $employee->name }}</strong>
                                </td>
                                <td>{{ $employee->department->name ?? '—' }}</td>
                                <td>{{ $employee->location->name ?? '—' }}</td>
                                <td>
                                    @if($isPresent)
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle me-1"></i> Present
                                        </span>
                                    @elseif($isOnLeave)
                                        <span class="badge bg-warning">
                                            <i class="fas fa-calendar-times me-1"></i> On Leave
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            <i class="fas fa-times-circle me-1"></i> Absent
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if($isPresent && $attendance->start_time)
                                        {{ Carbon\Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->start_time, 'Asia/Kolkata')->format('h:i A') }}
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($isPresent && $attendance->end_time)
                                        {{ Carbon\Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->end_time, 'Asia/Kolkata')->format('h:i A') }}
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($duration)
                                        {{ sprintf('%02d:%02d:%02d', $duration->h, $duration->i, $duration->s) }}
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($isOnLeave)
                                        @if($attendance && $attendance->is_leave && $attendance->leave_type)
                                            <span class="badge bg-secondary">
                                                {{ $leaveTypes[$attendance->leave_type] ?? ucfirst($attendance->leave_type) }}
                                            </span>
                                        @elseif($regularLeave)
                                            <span class="badge bg-secondary">
                                                {{ $leaveTypes[$regularLeave->leave_type] ?? ucfirst($regularLeave->leave_type ?? 'Regular Leave') }}
                                            </span>
                                        @elseif($emergencyLeave)
                                            <span class="badge bg-secondary">
                                                Emergency Leave
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($attendance && $attendance->remarks)
                                        <span class="text-muted small" title="{{ $attendance->remarks }}">
                                            {{ Str::limit($attendance->remarks, 30) }}
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-4">
                                    <p class="text-muted mb-0">No employees found.</p>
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

