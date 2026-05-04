@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">OT Approvals</h1>
            <p class="text-muted mb-0">Month: {{ $monthDate->format('F Y') }}</p>
        </div>
        <a href="{{ route('hr.overtime.index') }}" class="btn btn-secondary">
            <i class="fas fa-clock me-1"></i> OT Entry Page
        </a>
    </div>

    @foreach (['success' => 'success', 'info' => 'info', 'error' => 'danger'] as $flash => $type)
        @if(session($flash))
            <div class="alert alert-{{ $type }}">{{ session($flash) }}</div>
        @endif
    @endforeach

    <div class="card shadow mb-4">
        <div class="card-body">
            <form class="row g-3" method="GET" action="{{ route('hr.overtime.approvals.index') }}">
                <div class="col-auto">
                    <label class="form-label mb-0 fw-semibold">Select Month</label>
                    <input type="month" name="month" class="form-control" value="{{ $monthDate->format('Y-m') }}">
                </div>
                <div class="col-auto d-flex align-items-end">
                    <button class="btn btn-primary"><i class="fas fa-filter me-1"></i> Filter</button>
                </div>
            </form>
        </div>
    </div>

    @if(!$canManagerApprove && !$canHrApprove)
        <div class="alert alert-warning">You do not have permission to approve OT entries.</div>
    @endif

    @if($canManagerApprove)
        <div class="card shadow mb-4">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="m-0 fw-bold text-primary">
                        <i class="fas fa-user-check me-1"></i>Pending Manager Approval
                    </h6>
                    <small class="text-muted">Review hours, update if needed, then approve.</small>
                </div>
                <span class="badge bg-primary">{{ $pendingManagerEntries->count() }} entries</span>
            </div>
            <div class="card-body">
                @if($pendingManagerEntries->isEmpty())
                    <div class="text-center text-muted py-4">No entries waiting for manager approval.</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead>
                                <tr>
                                    <th style="width:35px;">
                                        <input type="checkbox" class="form-check-input" data-select-all=".manager-checkbox">
                                    </th>
                                    <th>Date</th>
                                    <th>Employee</th>
                                    <th>Hours / Amount</th>
                                    <th>Description</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pendingManagerEntries as $entry)
                                    @php
                                        $rate = $entry->rate ?: (($entry->hours > 0 && $entry->amount) ? $entry->amount / $entry->hours : 0);
                                    @endphp
                                    <tr>
                                        <td>
                                            <input type="checkbox"
                                                class="form-check-input manager-checkbox"
                                                name="entry_ids[]"
                                                value="{{ $entry->id }}"
                                                form="manager-approve-form">
                                        </td>
                                        <td>{{ $entry->ot_date->format('d M Y') }}</td>
                                        <td>
                                            <strong>{{ $entry->employee->name ?? 'N/A' }}</strong>
                                            <div class="text-muted small">{{ $entry->employee->employee_id ?? '' }}</div>
                                        </td>
                                        <td style="min-width:220px;">
                                            <form action="{{ route('hr.overtime.approvals.update-hours', $entry) }}" method="POST" class="d-flex flex-column gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <div class="input-group input-group-sm">
                                                    <input type="number"
                                                        step="0.01"
                                                        min="0.01"
                                                        name="hours"
                                                        value="{{ $entry->hours }}"
                                                        class="form-control ot-hours-input"
                                                        data-rate="{{ $rate }}"
                                                        data-target="#amount-display-{{ $entry->id }}">
                                                    <span class="input-group-text">hrs</span>
                                                    <button class="btn btn-outline-primary" type="submit">
                                                        <i class="fas fa-sync-alt"></i>
                                                    </button>
                                                </div>
                                                <small class="text-muted">
                                                    Amount: ₹<span id="amount-display-{{ $entry->id }}">{{ number_format($entry->amount ?? 0, 2) }}</span>
                                                    @if($rate)
                                                        (Rate: ₹{{ number_format($rate, 2) }}/hr)
                                                    @endif
                                                </small>
                                            </form>
                                        </td>
                                        <td>{{ $entry->description ?? '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <form id="manager-approve-form" method="POST" action="{{ route('hr.overtime.approvals.manager') }}">
                        @csrf
                        <div class="d-flex justify-content-between mt-3">
                            <small class="text-muted">Select entries and approve to move them to HR queue.</small>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-check me-1"></i>Approve Selected
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    @endif

    @if($canHrApprove)
        <div class="card shadow mb-4">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="m-0 fw-bold text-success">
                        <i class="fas fa-user-shield me-1"></i>Pending HR Approval
                    </h6>
                    <small class="text-muted">Manager approved entries waiting for final confirmation.</small>
                </div>
                <span class="badge bg-success">{{ $pendingHrEntries->count() }} entries</span>
            </div>
            <div class="card-body">
                @if($pendingHrEntries->isEmpty())
                    <div class="text-center text-muted py-4">No entries waiting for HR approval.</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead>
                                <tr>
                                    <th style="width:35px;">
                                        <input type="checkbox" class="form-check-input" data-select-all=".hr-checkbox">
                                    </th>
                                    <th>Date</th>
                                    <th>Employee</th>
                                    <th>Hours / Amount</th>
                                    <th>Manager</th>
                                    <th>Description</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pendingHrEntries as $entry)
                                    @php
                                        $rate = $entry->rate ?: (($entry->hours > 0 && $entry->amount) ? $entry->amount / $entry->hours : 0);
                                    @endphp
                                    <tr>
                                        <td>
                                            <input type="checkbox"
                                                class="form-check-input hr-checkbox"
                                                name="entry_ids[]"
                                                value="{{ $entry->id }}"
                                                form="hr-approve-form">
                                        </td>
                                        <td>{{ $entry->ot_date->format('d M Y') }}</td>
                                        <td>
                                            <strong>{{ $entry->employee->name ?? 'N/A' }}</strong>
                                            <div class="text-muted small">{{ $entry->employee->employee_id ?? '' }}</div>
                                        </td>
                                        <td style="min-width:220px;">
                                            <form action="{{ route('hr.overtime.approvals.update-hours', $entry) }}" method="POST" class="d-flex flex-column gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <div class="input-group input-group-sm">
                                                    <input type="number"
                                                        step="0.01"
                                                        min="0.01"
                                                        name="hours"
                                                        value="{{ $entry->hours }}"
                                                        class="form-control ot-hours-input"
                                                        data-rate="{{ $rate }}"
                                                        data-target="#amount-display-{{ $entry->id }}">
                                                    <span class="input-group-text">hrs</span>
                                                    <button class="btn btn-outline-primary" type="submit">
                                                        <i class="fas fa-sync-alt"></i>
                                                    </button>
                                                </div>
                                                <small class="text-muted">
                                                    Amount: ₹<span id="amount-display-{{ $entry->id }}">{{ number_format($entry->amount ?? 0, 2) }}</span>
                                                    @if($rate)
                                                        (Rate: ₹{{ number_format($rate, 2) }}/hr)
                                                    @endif
                                                </small>
                                            </form>
                                        </td>
                                        <td>
                                            <div class="small">
                                                <strong>{{ $entry->managerApprover->name ?? 'N/A' }}</strong>
                                                <div class="text-muted">
                                                    {{ optional($entry->manager_approved_at)->format('d M, h:i A') ?? 'Pending' }}
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $entry->description ?? '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <form id="hr-approve-form" method="POST" action="{{ route('hr.overtime.approvals.approve') }}">
                        @csrf
                        <div class="d-flex justify-content-between mt-3">
                            <small class="text-muted">Final approval locks the entry for salary calculation.</small>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-lock me-1"></i>Finalize Selected
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>

        <div class="card shadow">
            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="m-0 fw-bold text-secondary">
                        <i class="fas fa-list me-1"></i>HR Approved Entries
                    </h6>
                    <small class="text-muted">Entries already included in salary runs.</small>
                </div>
                <span class="badge bg-secondary">{{ $approvedEntries->count() }} entries</span>
            </div>
            <div class="card-body">
                @if($approvedEntries->isEmpty())
                    <div class="text-center text-muted py-4">No HR approved entries for this month.</div>
                @else
                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Employee</th>
                                    <th>Hours</th>
                                    <th>Amount (₹)</th>
                                    <th>Manager Approved</th>
                                    <th>HR Approved</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($approvedEntries as $entry)
                                    <tr>
                                        <td>{{ $entry->ot_date->format('d M Y') }}</td>
                                        <td>
                                            <strong>{{ $entry->employee->name ?? 'N/A' }}</strong>
                                            <div class="text-muted small">{{ $entry->employee->employee_id ?? '' }}</div>
                                        </td>
                                        <td>{{ number_format($entry->hours, 2) }}</td>
                                        <td>{{ $entry->amount ? number_format($entry->amount, 2) : '—' }}</td>
                                        <td>
                                            <div class="small">
                                                <strong>{{ $entry->managerApprover->name ?? 'N/A' }}</strong>
                                                <div class="text-muted">{{ optional($entry->manager_approved_at)->format('d M, h:i A') ?? '—' }}</div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="small">
                                                <strong>{{ $entry->approver->name ?? 'N/A' }}</strong>
                                                <div class="text-muted">{{ optional($entry->approved_at)->format('d M, h:i A') ?? '—' }}</div>
                                            </div>
                                        </td>
                                        <td>
                                            <form method="POST" action="{{ route('hr.overtime.approvals.revoke', $entry) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button class="btn btn-sm btn-outline-danger" type="submit">
                                                    <i class="fas fa-undo me-1"></i>Revoke
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script>
document.querySelectorAll('[data-select-all]').forEach(toggle => {
    const selector = toggle.getAttribute('data-select-all');
    toggle.addEventListener('change', function () {
        document.querySelectorAll(selector).forEach(cb => cb.checked = toggle.checked);
    });
});

document.querySelectorAll('.ot-hours-input').forEach(input => {
    input.addEventListener('input', function () {
        const rate = parseFloat(this.dataset.rate || '0');
        const targetSelector = this.dataset.target;
        if (!targetSelector) return;
        const target = document.querySelector(targetSelector);
        if (!target) return;
        const hours = parseFloat(this.value || '0');
        const amount = rate ? (hours * rate) : 0;
        target.textContent = amount.toFixed(2);
    });
});
</script>
@endpush
@endsection

