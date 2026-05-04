@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Employee Holidays</h1>
            <p class="text-muted mb-0">View and manage holiday assignments for employees</p>
        </div>
        <div>
            <a href="{{ route('hr.holidays.index') }}" class="btn btn-secondary me-2">
                <i class="fas fa-list me-1"></i> Holiday List
            </a>
            <a href="{{ route('hr.holidays.calendar.index') }}" class="btn btn-info me-2">
                <i class="fas fa-calendar-alt me-1"></i> Holiday Calendar
            </a>
            <a href="{{ route('hr.holidays.employee.create', ['year' => $year]) }}" class="btn btn-primary">
                <i class="fas fa-user-plus me-1"></i> Assign Holidays
            </a>
        </div>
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
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-user-check me-2"></i>Employee Holiday Assignments for Year {{ $year }}
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('hr.holidays.employee.index') }}" class="mb-3">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Select Year</label>
                        <select name="year" class="form-control" onchange="this.form.submit()">
                            @for($y = date('Y') - 2; $y <= date('Y') + 5; $y++)
                                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Filter by Employee</label>
                        <select name="employee_id" class="form-control" onchange="this.form.submit()">
                            <option value="">All Employees</option>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}" {{ $employeeId == $employee->id ? 'selected' : '' }}>
                                    {{ $employee->employee_id }} - {{ $employee->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @if($employeeId)
                    <div class="col-md-2">
                        <a href="{{ route('hr.holidays.employee.index', ['year' => $year]) }}" class="btn btn-secondary mt-4">
                            Clear Filter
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
                            <th>Holiday Name</th>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Assigned By</th>
                            <th>Assigned At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employeeHolidays as $employeeHoliday)
                            <tr>
                                <td>
                                    <strong>{{ $employeeHoliday->employee->name }}</strong><br>
                                    <small class="text-muted">{{ $employeeHoliday->employee->employee_id }}</small>
                                </td>
                                <td>{{ $employeeHoliday->holidayCalendar->holiday->holiday_name }}</td>
                                <td>{{ $employeeHoliday->holidayCalendar->holiday_date->format('d M Y') }}</td>
                                <td>
                                    @if($employeeHoliday->is_mandatory)
                                        <span class="badge bg-danger">Mandatory</span>
                                    @else
                                        <span class="badge bg-info">Optional</span>
                                    @endif
                                </td>
                                <td>
                                    <small>{{ $employeeHoliday->assignedBy->name ?? 'System' }}</small>
                                </td>
                                <td>
                                    <small>{{ $employeeHoliday->created_at->format('d M Y') }}</small>
                                </td>
                                <td>
                                    @if(!$employeeHoliday->is_mandatory)
                                        <form action="{{ route('hr.holidays.employee.destroy', $employeeHoliday) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to remove this holiday assignment?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Remove">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted small">Cannot remove mandatory</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    No holiday assignments found for year {{ $year }}.
                                    @if($employeeId)
                                        <a href="{{ route('hr.holidays.employee.create', ['year' => $year]) }}">Assign holidays to employees</a>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($employeeHolidays->hasPages())
                <div class="mt-3">
                    {{ $employeeHolidays->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

