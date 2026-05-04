@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Holidays Master List</h1>
            <p class="text-muted mb-0">Manage holiday names and descriptions</p>
        </div>
        <div>
            <a href="{{ route('hr.holidays.calendar.index') }}" class="btn btn-info me-2">
                <i class="fas fa-calendar-alt me-1"></i> Holiday Calendar
            </a>
            <a href="{{ route('hr.holidays.employee.index') }}" class="btn btn-secondary me-2">
                <i class="fas fa-user-check me-1"></i> Employee Holidays
            </a>
            <a href="{{ route('hr.holidays.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Add Holiday
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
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
                <i class="fas fa-calendar me-2"></i>Holidays List
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('hr.holidays.index') }}" class="mb-3">
                <div class="row g-3">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Search by holiday name or description..." 
                               value="{{ $search }}">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search me-1"></i> Search
                        </button>
                    </div>
                    @if($search)
                    <div class="col-md-2">
                        <a href="{{ route('hr.holidays.index') }}" class="btn btn-secondary w-100">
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
                            <th>Holiday Name</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($holidays as $holiday)
                            <tr>
                                <td><strong>{{ $holiday->holiday_name }}</strong></td>
                                <td>
                                    @if($holiday->description)
                                        {{ $holiday->description }}
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('hr.holidays.edit', $holiday) }}" class="btn btn-sm btn-primary" title="Edit Holiday">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('hr.holidays.destroy', $holiday) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this holiday? This will also delete all calendar entries and employee assignments for this holiday.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Delete Holiday">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">
                                    @if($search)
                                        No holidays found matching "{{ $search }}".
                                    @else
                                        No holidays found. <a href="{{ route('hr.holidays.create') }}">Add your first holiday</a>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($holidays->hasPages())
                <div class="mt-3">
                    {{ $holidays->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
