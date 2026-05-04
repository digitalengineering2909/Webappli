@extends('layouts.app')

@section('content')
<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">
                <i class="fas fa-check-double text-primary me-2"></i>Finalized Purchase Requests
            </h1>
            <p class="text-muted mb-0">List of all purchase requests that have been fully paid and finalized by Location Heads.</p>
        </div>
        <a href="{{ route('purchase-request.pay') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>Back to Payments
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Statistics & Summary Section --}}
    <div class="row g-4 mb-4">
        @foreach($stats as $stat)
        <div class="col-xl-4 col-md-6">
            <div class="card border-0 shadow-sm overflow-hidden h-100">
                <div class="card-header bg-primary text-white py-3">
                    <h6 class="mb-0 fw-bold"><i class="fas fa-map-marker-alt me-2"></i>{{ $stat['location_name'] }} Summary</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted small">Total Paid for Location:</span>
                        <span class="fw-bold h5 mb-0 text-success">₹{{ number_format($stat['total_paid'], 2) }}</span>
                    </div>
                    <hr class="my-2 opacity-10">
                    <div class="row text-center mt-3">
                        <div class="col-6 border-end">
                            <div class="text-primary fw-bold h4 mb-0">₹{{ number_format($stat['finalized_amount'], 2) }}</div>
                            <div class="text-muted small text-uppercase" style="font-size: 0.65rem;">Total Finalized</div>
                            <span class="badge bg-primary rounded-pill small">{{ $stat['finalized_count'] }} Items</span>
                        </div>
                        <div class="col-6">
                            <div class="text-warning fw-bold h4 mb-0">₹{{ number_format($stat['non_finalized_paid_amount'], 2) }}</div>
                            <div class="text-muted small text-uppercase" style="font-size: 0.65rem;">Remaining to Finalize</div>
                            <span class="badge bg-warning rounded-pill small text-dark">{{ $stat['non_finalized_paid_count'] }} Items</span>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        @php
                            $totalItemsPossible = $stat['finalized_count'] + $stat['non_finalized_paid_count'];
                            $finalizationPct = $totalItemsPossible > 0 ? ($stat['finalized_count'] / $totalItemsPossible) * 100 : 0;
                        @endphp
                        <div class="d-flex justify-content-between small text-muted mb-1">
                            <span>Finalization Progress</span>
                            <span>{{ number_format($finalizationPct, 1) }}%</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $finalizationPct }}%" aria-valuenow="{{ $finalizationPct }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Filters --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body py-3">
            <form action="{{ route('purchase-request.finalized') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Location Filter</label>
                    <select name="location_id" class="form-select form-select-sm">
                        <option value="">All Locations</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ request('location_id') == $loc->id ? 'selected' : '' }}>{{ $loc->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Month</label>
                    <input type="month" name="month" class="form-control form-control-sm" value="{{ request('month') }}">
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm flex-grow-1">
                        <i class="fas fa-search me-1"></i>Filter
                    </button>
                    <a href="{{ route('purchase-request.finalized') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-redo"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Data Table --}}
    <div class="card shadow border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="finalizedTable" class="table table-hover align-middle mb-0">
                    <thead class="bg-dark text-white">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Employee / Location</th>
                            <th>Project / Client</th>
                            <th>Request Date</th>
                            <th>Amount</th>
                            <th>Expense Type</th>
                            <th>Finalized By</th>
                            <th>Finalized Date</th>
                            <th>Status</th>
                            <th class="text-center">Invoice</th>
                            <th class="pe-4 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requestsData as $req)
                            @php $isReturned = $req->is_returned; @endphp
                            <tr class="{{ $isReturned ? 'bg-danger bg-opacity-10 text-danger-emphasis' : '' }}">
                                <td class="ps-4 text-muted small">{{ $req->id }}</td>
                                <td>
                                    <div class="fw-bold">{{ $req->employee->name ?? '—' }}</div>
                                    <small class="text-muted d-block">{{ $req->location->name ?? '—' }}</small>
                                </td>
                                <td>
                                    <div class="fw-bold">{{ $req->project_name }}</div>
                                    <small class="text-muted">{{ $req->client_name }}</small>
                                </td>
                                <td>{{ $req->request_date->format('d M Y') }}</td>
                                <td class="fw-bold {{ $isReturned ? 'text-danger' : 'text-success' }}">
                                    @if($isReturned)
                                        <span class="text-decoration-line-through text-muted small">₹{{ number_format($req->amount, 2) }}</span><br>
                                        ₹0.00
                                    @else
                                        ₹{{ number_format($req->amount, 2) }}
                                    @endif
                                </td>
                                <td>
                                    @if($req->expense_type)
                                        <div class="mb-1">
                                            <span class="badge border {{ $req->expense_type == 'Direct Expense' ? 'border-primary text-primary bg-primary bg-opacity-10' : 'border-info text-info bg-info bg-opacity-10' }} px-2 py-1" style="font-size: 0.7rem;">
                                                <i class="fas {{ $req->expense_type == 'Direct Expense' ? 'fa-tools' : 'fa-building' }} me-1"></i>
                                                {{ strtoupper($req->expense_type) }}
                                            </span>
                                        </div>
                                        <div class="fw-bold small text-dark">{{ $req->expense_name }}</div>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="small fw-bold">{{ $req->finalizedBy->name ?? '—' }}</div>
                                </td>
                                <td>
                                    <div class="small text-muted">{{ $req->finalized_at ? $req->finalized_at->format('d M Y') : '—' }}</div>
                                    <div class="small text-muted" style="font-size: 0.7rem;">{{ $req->finalized_at ? $req->finalized_at->format('H:i') : '' }}</div>
                                    @if($isReturned)
                                        <span class="badge bg-danger mt-1">RETURNED</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if(!$isReturned)
                                        @if($req->is_submitted)
                                            <span class="badge bg-primary px-2 py-1" style="font-size: 0.72rem;">
                                                <i class="fas fa-paper-plane me-1"></i>SUBMITTED
                                            </span>
                                        @else
                                            <button type="button"
                                                    class="btn btn-sm btn-info text-white fw-bold btn-submit-request"
                                                    data-id="{{ $req->id }}"
                                                    data-project="{{ $req->project_name }}"
                                                    data-submit-url="{{ route('purchase-request.submit', $req->id) }}">
                                                <i class="fas fa-check-circle me-1"></i>READY
                                            </button>
                                        @endif
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($req->attachment)
                                        <a href="{{ asset('storage/' . $req->attachment) }}" target="_blank"
                                           class="btn btn-sm btn-outline-{{ $req->attachment_type === 'pdf' ? 'danger' : 'primary' }}">
                                            <i class="fas fa-file{{ $req->attachment_type === 'pdf' ? '-pdf' : '-image' }}"></i>
                                        </a>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="pe-4 text-center">
                                    <div class="d-flex flex-column gap-1">
                                        <button type="button"
                                                class="btn btn-sm btn-outline-primary fw-bold btn-view-payments"
                                                data-id="{{ $req->id }}"
                                                data-project="{{ $req->project_name }}"
                                                data-total="{{ number_format($req->amount, 2) }}"
                                                data-payments-url="{{ route('purchase-request.payments.get', $req->id) }}">
                                            <i class="fas fa-eye me-1"></i>Payments
                                        </button>
                                        <button type="button"
                                                class="btn btn-sm btn-primary fw-bold btn-view-details"
                                                data-id="{{ $req->id }}"
                                                data-details-url="{{ route('purchase-request.details.get', $req->id) }}">
                                            <i class="fas fa-info-circle me-1"></i>Full Details
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-5">
                                    <i class="fas fa-history fa-3x text-muted mb-3 d-block"></i>
                                    <h5 class="text-muted">No finalized purchase requests yet.</h5>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Small Modal for Payment History Viewing (reusing functionality similar to pay page if scripts are included) --}}
<div class="modal fade" id="viewPaymentsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-primary text-white">
                <div>
                    <h5 class="modal-title fw-bold mb-0">Payment Details</h5>
                    <small id="viewPaymentsSubtitle" class="opacity-75"></small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4" id="viewPaymentsBody">
               {{-- Loaded via AJAX --}}
            </div>
        </div>
    </div>
</div>

{{-- Modal for Full Request Details --}}
<div class="modal fade" id="viewRequestDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-dark text-white">
                <div>
                    <h5 class="modal-title fw-bold mb-0">Full Request Details</h5>
                    <small id="viewDetailsSubtitle" class="opacity-75"></small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0" id="viewDetailsBody">
               {{-- Loaded via AJAX --}}
            </div>
        </div>
    </div>
</div>

{{-- Return Item Modal --}}
<div class="modal fade" id="returnModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-danger text-white">
                <div>
                    <h5 class="modal-title fw-bold mb-0">
                        <i class="fas fa-undo me-2"></i>Return Request
                    </h5>
                    <small id="returnModalSubtitle" class="opacity-75"></small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="returnForm" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="alert alert-warning small mb-4">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Marking this request as <strong>Returned</strong> will set its active amount to ₹0 for accounting. 
                    </div>
                    <div class="mb-3">
                        <label for="return_notes" class="form-label fw-bold">Return Reason / Notes <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="return_notes" id="return_notes" rows="4" required 
                                  placeholder="Why is this item being returned?"></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger px-4 fw-bold">Confirm Return</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<style>
    #finalizedTable { width: 100% !important; }
    .card-header.bg-primary { background: linear-gradient(135deg, #4e73df 0%, #224abe 100%) !important; }
</style>
@endpush

@push('scripts')
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
    $('#finalizedTable').DataTable({
        pageLength: 25,
        order: [[0, 'desc']],
        language: {
            search: "Search Requests:",
            lengthMenu: "Show _MENU_"
        }
    });

    $('.btn-view-payments').on('click', function() {
        const id = $(this).data('id');
        const project = $(this).data('project');
        const url = $(this).data('payments-url');
        
        $('#viewPaymentsSubtitle').text(project + ' (Purchase Request #' + id + ')');
        $('#viewPaymentsBody').html('<div class="text-center py-4"><div class="spinner-border text-primary"></div><p class="mt-2">Loading payments...</p></div>');
        $('#viewPaymentsModal').modal('show');

        $.get(url, function(data) {
            let html = '<div class="table-responsive"><table class="table table-sm table-bordered"><thead><tr class="bg-light"><th>#</th><th>Bank</th><th>Mode</th><th>Amount</th><th>Date</th></tr></thead><tbody>';
            let total = 0;
            if (data.payments && data.payments.length > 0) {
                data.payments.forEach((p, index) => {
                    total += parseFloat(p.amount);
                    html += `<tr>
                        <td>${index + 1}</td>
                        <td>${p.bank_name || '—'}</td>
                        <td>${p.payment_mode || '—'}</td>
                        <td class="fw-bold text-success">₹${parseFloat(p.amount).toLocaleString('en-IN', {minimumFractionDigits:2})}</td>
                        <td>${p.paid_at_formatted || p.paid_at}</td>
                    </tr>`;
                });
                html += `</tbody><tfoot><tr class="bg-light fw-bold">
                    <td colspan="3" class="text-end">Total Paid:</td>
                    <td class="text-success">₹${total.toLocaleString('en-IN', {minimumFractionDigits:2})}</td>
                    <td></td>
                </tr></tfoot></table></div>`;
            } else {
                html = '<div class="alert alert-info">No payments found for this request.</div>';
            }
            $('#viewPaymentsBody').html(html);
        }).fail(function() {
            $('#viewPaymentsBody').html('<div class="alert alert-danger">Error loading payment details.</div>');
        });
    });

    $('.btn-view-details').on('click', function() {
        const id = $(this).data('id');
        const url = $(this).data('details-url');
        
        $('#viewDetailsSubtitle').text('Purchase Request #' + id);
        $('#viewDetailsBody').html('<div class="text-center py-5"><div class="spinner-border text-dark"></div><p class="mt-2">Loading full details...</p></div>');
        $('#viewRequestDetailsModal').modal('show');

        $.get(url, function(data) {
            let html = `
                <div class="p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <h6 class="text-uppercase text-muted small fw-bold mb-3 border-bottom pb-1">Basic Information</h6>
                            <table class="table table-sm table-borderless">
                                <tr><th class="w-25 text-muted">Employee</th><td class="fw-bold">${data.employee}</td></tr>
                                <tr><th class="text-muted">Location</th><td>${data.location}</td></tr>
                                <tr><th class="text-muted">Date</th><td>${data.request_date}</td></tr>
                                <tr><th class="text-muted">Amount</th><td class="${data.is_returned ? 'text-danger' : 'text-success'} fw-bold h5">
                                    ${data.is_returned ? `<span class="text-decoration-line-through text-muted small">₹${data.amount.toLocaleString('en-IN')}</span><br>₹0.00` : `₹${data.amount.toLocaleString('en-IN', {minimumFractionDigits:2})}`}
                                </td></tr>
                                <tr><th class="text-muted">GST Type</th><td><span class="badge ${data.gst_type === 'GST' ? 'bg-info' : 'bg-secondary'}">${data.gst_type}</span></td></tr>
                                <tr><th class="text-muted">Exp Type</th><td><span class="badge border ${data.expense_type === 'Direct Expense' ? 'border-primary text-primary' : 'border-info text-info'}">${data.expense_type || '—'}</span></td></tr>
                                <tr><th class="text-muted">Exp Name</th><td class="fw-bold">${data.expense_name || '—'}</td></tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-uppercase text-muted small fw-bold mb-3 border-bottom pb-1">Project Details</h6>
                            <table class="table table-sm table-borderless">
                                <tr><th class="w-25 text-muted">Project</th><td>${data.project_name}</td></tr>
                                <tr><th class="text-muted">Client</th><td>${data.client_name}</td></tr>
                            </table>
                            <div class="mt-2">
                                <label class="small text-muted fw-bold">Description:</label>
                                <div class="bg-light p-2 rounded small border">${data.description}</div>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <h6 class="text-uppercase text-muted small fw-bold mb-3 border-bottom pb-1">Finalization Details</h6>
                            <table class="table table-sm table-borderless">
                                <tr><th class="w-40 text-muted">Finalized By</th><td>${data.finalized_by}</td></tr>
                                <tr><th class="text-muted">Finalized At</th><td>${data.finalized_at}</td></tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-uppercase text-muted small fw-bold mb-3 border-bottom pb-1">Attachments</h6>
                            <div class="d-flex gap-3">
                                ${data.attachment ? `
                                    <div class="text-center">
                                        <a href="${data.attachment}" target="_blank" class="btn btn-outline-dark btn-sm d-block mb-1">
                                            <i class="fas fa-file-invoice me-1"></i>Invoice
                                        </a>
                                        <span class="small text-muted" style="font-size:0.6rem;">Original Invoice</span>
                                    </div>
                                ` : '<span class="text-muted small italic">No invoice uploaded</span>'}
                                
                                ${data.qr_attachment ? `
                                    <div class="text-center">
                                        <a href="${data.qr_attachment}" target="_blank" class="btn btn-outline-secondary btn-sm d-block mb-1">
                                            <i class="fas fa-qrcode me-1"></i>QR Code
                                        </a>
                                        <span class="small text-muted" style="font-size:0.6rem;">Payment QR</span>
                                    </div>
                                ` : ''}
                            </div>
                        </div>
                    </div>
                    
                    ${(data.review_notes || data.location_head_notes || data.hr_notes || data.director_notes) ? `
                        <div class="mt-4">
                            <h6 class="text-uppercase text-muted small fw-bold mb-3 border-bottom pb-1">Approval Notes</h6>
                            <div class="row g-2">
                                ${data.location_head_notes ? `<div class="col-md-6"><small class="fw-bold">Loc Head:</small><div class="bg-light p-1 rounded x-small border">${data.location_head_notes}</div></div>` : ''}
                                ${data.hr_notes ? `<div class="col-md-6"><small class="fw-bold">HR:</small><div class="bg-light p-1 rounded x-small border">${data.hr_notes}</div></div>` : ''}
                                ${data.director_notes ? `<div class="col-md-12 mt-2"><small class="fw-bold">Director:</small><div class="bg-light p-1 rounded x-small border">${data.director_notes}</div></div>` : ''}
                            </div>
                        </div>
                    ` : ''}

                    ${data.is_returned ? `
                        <div class="mt-4 border-top pt-3">
                            <div class="alert alert-danger mb-0">
                                <h6 class="fw-bold"><i class="fas fa-undo me-2"></i>Return Information</h6>
                                <div class="row small g-3">
                                    <div class="col-md-4"><strong>Returned By:</strong> ${data.returned_by}</div>
                                    <div class="col-md-4"><strong>Date:</strong> ${data.returned_at}</div>
                                    <div class="col-md-12 mt-2"><strong>Reason:</strong> ${data.return_notes}</div>
                                </div>
                            </div>
                        </div>
                    ` : ''}
                </div>
            `;
            $('#viewDetailsBody').html(html);
        }).fail(function() {
            $('#viewDetailsBody').html('<div class="alert alert-danger m-4">Error loading request details.</div>');
        });
    });

    $('.btn-return-request').on('click', function() {
        const id = $(this).data('id');
        const project = $(this).data('project');
        const url = $(this).data('return-url');
        
        $('#returnModalSubtitle').text(project + ' (#' + id + ')');
        $('#returnForm').attr('action', url);
        $('#return_notes').val('');
        $('#returnModal').modal('show');
    });

    // Handle Submit (READY) button click
    $('.btn-submit-request').on('click', function() {
        const id = $(this).data('id');
        const project = $(this).data('project');
        const url = $(this).data('submit-url');
        const btn = $(this);
        
        if (confirm('Are you sure you want to submit this request? This action cannot be undone.')) {
            $.ajax({
                url: url,
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        // Change button to SUBMITTED badge
                        btn.replaceWith('<span class="badge bg-primary px-2 py-1" style="font-size: 0.72rem;"><i class="fas fa-paper-plane me-1"></i>SUBMITTED</span>');
                        alert('Request submitted successfully!');
                    } else {
                        alert('Failed to submit request: ' + (response.message || 'Unknown error'));
                    }
                },
                error: function(xhr) {
                    alert('Error submitting request. Please try again.');
                }
            });
        }
    });
});
</script>
@endpush
