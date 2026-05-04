@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Manage Salary</h1>
        <div class="d-flex gap-2">
            <a href="{{ route('hr.employees.show', $employee) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Profile
            </a>
            <a href="{{ route('hr.employees.index') }}" class="btn btn-info">
                <i class="fas fa-users me-1"></i> All Employees
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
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

    <div class="row">
        <div class="col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-rupee-sign me-2"></i>Update Basic Salary
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h5 class="mb-1">{{ $employee->name }}</h5>
                        <p class="text-muted mb-0">
                            {{ $employee->employee_id }} • {{ $employee->department->name ?? 'Department N/A' }}
                        </p>
                        <p class="text-muted">
                            {{ $employee->location->name ?? 'Location N/A' }}
                        </p>
                        <div class="alert alert-info mb-0">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <div class="fw-semibold text-uppercase small text-muted">Basic Salary</div>
                                    <div class="h5 mb-0">₹ {{ number_format(optional($currentSalary)->amount ?? 0, 2) }}</div>
                                </div>
                                <div class="text-end">
                                    <div class="fw-semibold text-uppercase small text-muted">Total Salary</div>
                                    <div class="h5 mb-0">₹ {{ number_format(optional($currentSalary)->total_amount ?? optional($currentSalary)->amount ?? 0, 2) }}</div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between mt-2">
                                <div>
                                    @if($currentSalary?->ot_applicable ?? false)
                                        <span class="badge bg-success">OT Applicable: Yes</span>
                                    @else
                                        <span class="badge bg-secondary">OT Applicable: No</span>
                                    @endif
                                </div>
                                <div>
                                    @if($currentSalary?->effective_from)
                                        <small class="text-muted">
                                            Effective since {{ $currentSalary->effective_from->format('d M Y') }}
                                        </small>
                                    @else
                                        <small class="text-muted">No active salary set</small>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('hr.employees.salary.store', $employee) }}">
                        @csrf
                        <div class="mb-3">
                            <label for="amount" class="form-label">Basic Salary Amount <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">₹</span>
                                <input type="number" step="0.01" class="form-control @error('amount') is-invalid @enderror"
                                       id="amount" name="amount" value="{{ old('amount', $currentSalary->amount ?? '') }}" required>
                                @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="total_amount" class="form-label">Total Salary <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">₹</span>
                                <input type="number" step="0.01" class="form-control @error('total_amount') is-invalid @enderror"
                                       id="total_amount" name="total_amount" value="{{ old('total_amount', $currentSalary->total_amount ?? $currentSalary->amount ?? '') }}" required>
                                @error('total_amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <small class="text-muted">Allowances, incentives, etc. use this total. PF stays on basic.</small>
                        </div>
                        <div class="mb-3">
                            <label for="ot_applicable" class="form-label">OT Applicable</label>
                            <select class="form-select @error('ot_applicable') is-invalid @enderror" id="ot_applicable" name="ot_applicable">
                                <option value="1" {{ old('ot_applicable', $currentSalary->ot_applicable ?? false) ? 'selected' : '' }}>Yes</option>
                                <option value="0" {{ old('ot_applicable', $currentSalary->ot_applicable ?? false) ? '' : 'selected' }}>No</option>
                            </select>
                            @error('ot_applicable')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Select whether overtime is applicable for this employee.</small>
                        </div>
                        <div class="mb-3">
                            <label for="effective_from" class="form-label">Effective From <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('effective_from') is-invalid @enderror"
                                   id="effective_from" name="effective_from"
                                   value="{{ old('effective_from', now()->format('Y-m-d')) }}" required>
                            @error('effective_from')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror"
                                      id="notes" name="notes" rows="3"
                                      placeholder="Add reason or remarks (optional)">{{ old('notes') }}</textarea>
                            @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-save me-1"></i> Save Salary
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-history me-2"></i>Salary History
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead>
                            <tr>
                                <th>Basic (₹)</th>
                                <th>Total (₹)</th>
                                <th>OT Applicable</th>
                                <th>Effective From</th>
                                <th>Effective To</th>
                                <th>Updated By</th>
                                <th>Notes</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($history as $entry)
                                <tr>
                                    <td>{{ number_format($entry->amount, 2) }}</td>
                                    <td>{{ number_format($entry->total_amount ?? $entry->amount, 2) }}</td>
                                    <td>
                                        @if($entry->ot_applicable ?? false)
                                            <span class="badge bg-success">Yes</span>
                                        @else
                                            <span class="badge bg-secondary">No</span>
                                        @endif
                                    </td>
                                    <td>{{ optional($entry->effective_from)->format('d M Y') ?? '—' }}</td>
                                    <td>{{ optional($entry->effective_to)->format('d M Y') ?? 'Active' }}</td>
                                    <td>{{ $entry->changedBy->name ?? 'System' }}</td>
                                    <td>{{ $entry->notes ?? '—' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">No salary history found.</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

