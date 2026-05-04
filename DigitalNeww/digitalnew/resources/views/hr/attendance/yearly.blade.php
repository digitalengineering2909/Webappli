@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Yearly Attendance Report</h1>
            <p class="text-muted mb-0">View employee attendance for the entire year</p>
        </div>
        <a href="{{ route('hr.attendance.view') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Daily View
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
            <form class="row g-3 mb-3" method="GET" action="{{ route('hr.attendance.yearly') }}">
                <div class="col-auto">
                    <label class="form-label mb-0 fw-semibold">Select Year</label>
                    <input type="number" name="year" class="form-control" value="{{ $year }}" min="2020" max="2099" step="1">
                </div>
                <div class="col-auto d-flex align-items-end">
                    <button class="btn btn-primary"><i class="fas fa-filter me-1"></i> Filter</button>
                </div>
                <div class="col-auto d-flex align-items-end">
                    <a href="{{ route('hr.attendance.yearly', ['year' => \Carbon\Carbon::now('Asia/Kolkata')->format('Y')]) }}" class="btn btn-outline-secondary">
                        <i class="fas fa-calendar-day me-1"></i> Current Year
                    </a>
                </div>
                <div class="col-auto d-flex align-items-end">
                    <a href="{{ route('hr.attendance.view') }}" class="btn btn-outline-primary">
                        <i class="fas fa-calendar-day me-1"></i> Daily View
                    </a>
                </div>
                <div class="col-auto d-flex align-items-end">
                    <a href="{{ route('hr.attendance.monthly') }}" class="btn btn-outline-info">
                        <i class="fas fa-calendar-alt me-1"></i> Monthly View
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Attendance for Year {{ $year }}</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive" style="max-height: 80vh; overflow-x: auto;">
                <table class="table table-bordered table-striped align-middle mb-0" style="min-width: max-content;">
                    <thead class="table-light sticky-top">
                        <tr>
                            <th class="align-middle text-center" style="min-width: 80px; position: sticky; left: 0; background-color: #f8f9fa; z-index: 10;">Employee ID</th>
                            <th class="align-middle text-center" style="min-width: 150px; position: sticky; left: 80px; background-color: #f8f9fa; z-index: 10;">Employee Name</th>
                            <th class="align-middle text-center" style="min-width: 120px; position: sticky; left: 230px; background-color: #f8f9fa; z-index: 10;">Department</th>
                            <th class="align-middle text-center" style="min-width: 120px; position: sticky; left: 350px; background-color: #f8f9fa; z-index: 10;">Location</th>
                            @foreach($months as $monthNum => $month)
                                <th class="text-center" style="min-width: 120px; font-size: 0.85rem; padding: 8px 4px;">
                                    <div class="fw-bold">{{ $month->format('M') }}</div>
                                    <div style="font-size: 0.7rem; color: #6c757d;">{{ $month->daysInMonth }} days</div>
                                </th>
                            @endforeach
                            <th class="text-center align-middle fw-bold" style="min-width: 120px; background-color: #e9ecef;">
                                Total Present
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employees as $employee)
                            @php
                                $employeeTotalPresent = 0;
                                $employeeTotalDays = 0;
                            @endphp
                            <tr>
                                <td class="text-center fw-bold" style="position: sticky; left: 0; background-color: white; z-index: 5;">
                                    {{ $employee->employee_id }}
                                </td>
                                <td class="fw-semibold" style="position: sticky; left: 80px; background-color: white; z-index: 5;">
                                    {{ $employee->name }}
                                </td>
                                <td style="position: sticky; left: 230px; background-color: white; z-index: 5;">
                                    {{ $employee->department->name ?? '—' }}
                                </td>
                                <td style="position: sticky; left: 350px; background-color: white; z-index: 5;">
                                    {{ $employee->location->name ?? '—' }}
                                </td>
                                @foreach($months as $monthNum => $month)
                                    @php
                                        $monthData = $attendanceData[$employee->id][$monthNum] ?? ['present' => 0, 'leave' => 0, 'absent' => 0, 'total' => $month->daysInMonth];
                                        $employeeTotalPresent += $monthData['present'];
                                        $employeeTotalDays += $monthData['total'];
                                    @endphp
                                    <td class="text-center align-middle" style="padding: 8px 4px;">
                                        <div class="d-flex flex-column gap-1">
                                            <div>
                                                <span class="badge bg-success" title="Present: {{ $monthData['present'] }}">{{ $monthData['present'] }}</span>
                                            </div>
                                            <div class="small">
                                                <span class="text-warning" title="Leave: {{ $monthData['leave'] }}">L: {{ $monthData['leave'] }}</span> | 
                                                <span class="text-danger" title="Absent: {{ $monthData['absent'] }}">A: {{ $monthData['absent'] }}</span>
                                            </div>
                                        </div>
                                    </td>
                                @endforeach
                                <td class="text-center align-middle fw-bold" style="background-color: #e9ecef; padding: 8px 4px;">
                                    {{ $employeeTotalPresent }}
                                    <div class="small text-muted">of {{ $employeeTotalDays }}</div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ 5 + 12 }}" class="text-center py-4">
                                    <p class="text-muted mb-0">No employees found.</p>
                                </td>
                            </tr>
                        @endforelse
                        {{-- Total row for each month column --}}
                        @if(count($employees) > 0)
                            <tr style="background-color: #f8f9fa;">
                                <td class="text-center fw-bold" colspan="4" style="position: sticky; left: 0; background-color: #f8f9fa; z-index: 5;">
                                    <strong>Total Present</strong>
                                </td>
                                @foreach($months as $monthNum => $month)
                                    @php
                                        $monthTotalPresent = 0;
                                        foreach($employees as $emp) {
                                            $monthData = $attendanceData[$emp->id][$monthNum] ?? ['present' => 0];
                                            $monthTotalPresent += $monthData['present'];
                                        }
                                    @endphp
                                    <td class="text-center align-middle fw-bold" style="background-color: #f8f9fa; padding: 8px 4px;">
                                        {{ $monthTotalPresent }}
                                    </td>
                                @endforeach
                                <td class="text-center align-middle fw-bold" style="background-color: #e9ecef; padding: 8px 4px;">
                                    {{-- Grand total --}}
                                    @php
                                        $grandTotal = 0;
                                        foreach($employees as $emp) {
                                            $empTotal = 0;
                                            foreach($months as $monthNum => $month) {
                                                $monthData = $attendanceData[$emp->id][$monthNum] ?? ['present' => 0];
                                                $empTotal += $monthData['present'];
                                            }
                                            $grandTotal += $empTotal;
                                        }
                                    @endphp
                                    {{ $grandTotal }}
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card shadow mt-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <h6 class="mb-3">Legend:</h6>
                    <div class="d-flex flex-wrap gap-3">
                        <div>
                            <span class="badge bg-success p-2">
                                Present Days
                            </span>
                            <small class="text-muted ms-2">- Number of present days in the month</small>
                        </div>
                        <div>
                            <span class="text-warning">
                                L: Leave Days
                            </span>
                            <small class="text-muted ms-2">- Number of leave days in the month</small>
                        </div>
                        <div>
                            <span class="text-danger">
                                A: Absent Days
                            </span>
                            <small class="text-muted ms-2">- Number of absent days in the month</small>
                        </div>
                    </div>
                    <div class="mt-3">
                        <small class="text-muted">
                            <strong>Note:</strong> Sundays are counted as present days. The "Total Present" column shows the sum of all present days for the year.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .table-responsive {
        scrollbar-width: thin;
    }
    
    .table-responsive::-webkit-scrollbar {
        height: 8px;
        width: 8px;
    }
    
    .table-responsive::-webkit-scrollbar-track {
        background: #f1f1f1;
    }
    
    .table-responsive::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 4px;
    }
    
    .table-responsive::-webkit-scrollbar-thumb:hover {
        background: #555;
    }

    thead th {
        border-bottom: 2px solid #dee2e6;
    }

    tbody td {
        border: 1px solid #dee2e6;
    }

    .sticky-top {
        position: sticky;
        top: 0;
        z-index: 10;
    }
</style>
@endsection

