@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">
                <i class="fas fa-history text-info me-2"></i>All Edited Purchases
            </h1>
            <p class="text-muted mb-0">Track all invoice edits made by employees</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('purchase-request.manage') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Back to Manage
            </a>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card shadow-sm mb-4 border-0">
        <div class="card-body">
            <form method="GET" action="{{ route('purchase-request.edited') }}" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Filter by Date</label>
                    <input type="date" name="date" class="form-control" value="{{ request('date') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Filter by Employee</label>
                    <select name="employee_id" class="form-control">
                        <option value="">All Employees</option>
                        @foreach(\App\Models\Employee::orderBy('name')->get() as $emp)
                            <option value="{{ $emp->id }}" {{ request('employee_id') == $emp->id ? 'selected' : '' }}>
                                {{ $emp->name }} ({{ $emp->employee_id }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter me-1"></i>Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if($edits->count() > 0)
        <div class="card shadow border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-info text-white">
                            <tr>
                                <th class="ps-4">#</th>
                                <th>Edit Count</th>
                                <th>Edit Date & Time</th>
                                <th>Request ID</th>
                                <th>Request Date</th>
                                <th>Employee</th>
                                <th>Location</th>
                                <th>Project Name</th>
                                <th>Client Name</th>
                                <th>Amount</th>
                                <th>GST Type</th>
                                <th>Status</th>
                                <th>Edited By</th>
                                <th>New Invoice</th>
                                <th>Edit Notes</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($edits as $edit)
                                <tr>
                                    <td class="ps-4 text-muted small">{{ $edit->id }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-warning text-dark px-2 py-1">
                                            <i class="fas fa-edit me-1"></i>{{ $edit->purchaseRequest->edit_count }}
                                        </span>
                                    </td>
                                    <td>{{ $edit->edited_at->format('d M Y, h:i A') }}</td>
                                    <td>
                                        <span class="badge bg-primary">#{{ $edit->purchaseRequest->id }}</span>
                                    </td>
                                    <td>{{ $edit->purchaseRequest->request_date->format('d M Y') }}</td>
                                    <td>
                                        <div class="fw-bold">{{ $edit->purchaseRequest->employee->name ?? '—' }}</div>
                                        <small class="text-muted">{{ $edit->purchaseRequest->employee->employee_id ?? '' }}</small>
                                    </td>
                                    <td>{{ $edit->purchaseRequest->location->name ?? '—' }}</td>
                                    <td>
                                        <div class="fw-bold">{{ Str::limit($edit->purchaseRequest->project_name, 30) }}</div>
                                        <small class="text-muted">{{ Str::limit($edit->purchaseRequest->description, 40) }}</small>
                                    </td>
                                    <td>{{ $edit->purchaseRequest->client_name ?? '—' }}</td>
                                    <td class="fw-bold text-success">₹{{ number_format($edit->purchaseRequest->amount, 2) }}</td>
                                    <td>
                                        <span class="badge border border-{{ $edit->purchaseRequest->gst_type == 'GST' ? 'primary text-primary' : 'secondary text-secondary' }} px-2 py-1">
                                            {{ $edit->purchaseRequest->gst_type ?: '—' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $edit->purchaseRequest->getStatusBadgeClass() }} px-3 py-2">
                                            {{ ucfirst($edit->purchaseRequest->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="fw-bold">{{ $edit->editor->name ?? '—' }}</div>
                                        <small class="text-muted">{{ $edit->editor->email ?? '' }}</small>
                                    </td>
                                    <td>
                                        @if($edit->new_attachment)
                                            @if($edit->new_attachment_type === 'pdf')
                                                <a href="{{ asset('storage/' . $edit->new_attachment) }}" target="_blank" 
                                                   class="btn btn-sm btn-outline-danger">
                                                    <i class="fas fa-file-pdf me-1"></i>PDF
                                                </a>
                                            @else
                                                <a href="{{ asset('storage/' . $edit->new_attachment) }}" target="_blank" 
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-image me-1"></i>View
                                                </a>
                                            @endif
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td class="small text-muted" style="max-width: 200px;">
                                        {{ Str::limit($edit->edit_notes, 50) ?: '—' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Pagination --}}
        <div class="d-flex justify-content-center py-3">
            {{ $edits->links() }}
        </div>
    @else
        <div class="card shadow border-0">
            <div class="card-body text-center py-5">
                <i class="fas fa-history fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No edit history found</h5>
                <p class="text-muted small">No purchase requests have been edited yet.</p>
            </div>
        </div>
    @endif
</div>
@endsection
