@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Employee Salary</h1>
        <a href="{{ route('hr.employees.create') }}" class="btn btn-primary">
            <i class="fas fa-user-plus me-1"></i> Add Employee
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-list me-2"></i>Employees
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Employee ID</th>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Location</th>
                            <th>Current Salary (₹)</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employees as $employee)
                            @php $latest = $latestSalaries->get($employee->id); @endphp
                            <tr>
                                <td>{{ $employee->employee_id }}</td>
                                <td>{{ $employee->name }}</td>
                                <td>{{ $employee->department->name ?? 'N/A' }}</td>
                                <td>{{ $employee->location->name ?? 'N/A' }}</td>
                                <td>{{ $latest ? number_format($latest->amount, 2) : '—' }}</td>
                                <td class="text-end">
                                    <a href="{{ route('hr.employees.salary.edit', $employee) }}" class="btn btn-sm btn-warning text-white">
                                        <i class="fas fa-edit me-1"></i>Manage Salary
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">No employees found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

