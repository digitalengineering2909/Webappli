@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Monthly Attendance</h1>
            <p class="text-muted mb-0">Used for salary proration</p>
        </div>
        <a href="{{ route('hr.salary-runs.index') }}" class="btn btn-secondary">
            <i class="fas fa-coins me-1"></i> Salary Runs
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow">
        <div class="card-body">
            <form class="row g-3 mb-3" method="GET" action="{{ route('hr.attendance.index') }}">
                <div class="col-auto">
                    <label class="form-label mb-0 fw-semibold">Select Month</label>
                    <input type="month" name="month" class="form-control" value="{{ $month->format('Y-m') }}">
                </div>
                <div class="col-auto d-flex align-items-end">
                    <button class="btn btn-primary"><i class="fas fa-filter me-1"></i> Filter</button>
                </div>
            </form>

            <form method="POST" action="{{ route('hr.attendance.store') }}">
                @csrf
                <input type="hidden" name="month" value="{{ $month->format('Y-m') }}">
                <div class="table-responsive" style="max-height: 70vh;">
                    <table class="table table-striped align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Employee</th>
                                <th>Department</th>
                                <th>Present Days</th>
                                <th>Total Days</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($employees as $employee)
                                @php
                                    $summary = $summaries->get($employee->id);
                                    // Use calculated present days from daily attendance (auto-updated) - for display only
                                    $calculatedDays = $calculatedPresentDays[$employee->id] ?? 0;
                                    // Priority: old input (from validation errors) > saved database value > calculated days (as suggestion)
                                    // Note: Use !== null check to handle 0 as valid value
                                    $oldValue = old('attendance.' . $employee->id . '.present_days');
                                    if ($oldValue !== null) {
                                        // Use old input if validation failed
                                        $displayPresentDays = $oldValue;
                                    } elseif ($summary && $summary->present_days !== null) {
                                        // Use saved database value (this is the actual saved value)
                                        $displayPresentDays = $summary->present_days;
                                    } else {
                                        // Fallback to calculated days if no saved value exists
                                        $displayPresentDays = $calculatedDays;
                                    }
                                @endphp
                                <tr>
                                    <td>
                                        <strong>{{ $employee->name }}</strong>
                                        <div class="text-muted small">{{ $employee->employee_id }}</div>
                                    </td>
                                    <td>{{ $employee->department->name ?? '—' }}</td>
                                    <td style="width:150px;">
                                        <input type="number" step="0.5" min="0"
                                            name="attendance[{{ $employee->id }}][present_days]"
                                            class="form-control"
                                            value="{{ $displayPresentDays }}"
                                            placeholder="Auto-calculated from daily attendance">
                                        @if($calculatedDays > 0)
                                            <small class="text-muted d-block mt-1">
                                                <i class="fas fa-info-circle"></i> Auto-calculated: {{ $calculatedDays }} day(s)
                                                @if($summary && $summary->present_days !== null && $summary->present_days != $calculatedDays)
                                                    <span class="text-info">(Saved: {{ $summary->present_days }})</span>
                                                @endif
                                            </small>
                                        @endif
                                    </td>
                                    <td style="width:150px;">
                                        <input type="number" step="0.5" min="1"
                                            name="attendance[{{ $employee->id }}][total_days]"
                                            class="form-control"
                                            value="{{ old('attendance.' . $employee->id . '.total_days', $summary->total_days ?? 30) }}">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control"
                                            name="attendance[{{ $employee->id }}][remarks]"
                                            value="{{ old('attendance.' . $employee->id . '.remarks', $summary->remarks ?? '') }}"
                                            placeholder="Optional notes">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="text-end mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Save Attendance
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

