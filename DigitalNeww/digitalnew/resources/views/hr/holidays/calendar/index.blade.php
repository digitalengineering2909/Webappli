@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Holiday Calendar</h1>
            <p class="text-muted mb-0">Assign holidays to years with dates and mark as mandatory</p>
        </div>
        <div>
            <a href="{{ route('hr.holidays.index') }}" class="btn btn-secondary me-2">
                <i class="fas fa-list me-1"></i> Holiday List
            </a>
            <a href="{{ route('hr.holidays.employee.index') }}" class="btn btn-info me-2">
                <i class="fas fa-user-check me-1"></i> Employee Holidays
            </a>
            <a href="{{ route('hr.holidays.calendar.create', ['year' => $year]) }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Assign Holidays for {{ $year }}
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-calendar-alt me-2"></i>Holiday Calendar for Year {{ $year }}
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('hr.holidays.calendar.index') }}" class="mb-3">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Select Year</label>
                        <select name="year" class="form-control" onchange="this.form.submit()">
                            @for($y = date('Y') - 2; $y <= date('Y') + 5; $y++)
                                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Holiday Name</th>
                            <th>Date</th>
                            <th>Day</th>
                            <th>Mandatory</th>
                            <th>Holiday Limit</th>
                            <th>Created By</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($holidayCalendars as $calendar)
                            <tr>
                                <td><strong>{{ $calendar->holiday->holiday_name }}</strong></td>
                                <td>{{ $calendar->holiday_date->format('d M Y') }}</td>
                                <td>{{ $calendar->holiday_date->format('l') }}</td>
                                <td>
                                    @if($calendar->is_mandatory)
                                        <span class="badge bg-danger">Mandatory</span>
                                    @else
                                        <span class="badge bg-secondary">Optional</span>
                                    @endif
                                </td>
                                <td>
                                    @if($calendar->holiday_limit !== null)
                                        {{ $calendar->holiday_limit }} holidays max
                                    @else
                                        <span class="text-muted">Unlimited</span>
                                    @endif
                                </td>
                                <td>
                                    <small>{{ $calendar->createdBy->name ?? 'System' }}</small>
                                </td>
                                <td>
                                    <form action="{{ route('hr.holidays.calendar.destroy', $calendar) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this holiday calendar entry?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    No holidays assigned for year {{ $year }}. 
                                    <a href="{{ route('hr.holidays.calendar.create', ['year' => $year]) }}">Assign holidays for this year</a>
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

