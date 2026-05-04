@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">
                <i class="fas fa-list-alt text-primary me-2"></i>My Purchase Requests
            </h1>
            <p class="text-muted mb-0">All purchase requests submitted by you</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('purchase-request.create') }}" class="btn btn-primary shadow-sm">
                <i class="fas fa-plus me-1"></i>New Request
            </a>
            <a href="{{ route('employee.portal.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Back to Portal
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Stats --}}
    <div class="row mb-4">
        @php
            $allMyReqs = \App\Models\PurchaseRequest::where('employee_id', $employee->id);
            $totalCount    = (clone $allMyReqs)->count();
            $pendingCount  = (clone $allMyReqs)->where('status', 'pending')->count();
            $approvedCount = (clone $allMyReqs)->where('status', 'approved')->count();
            $rejectedCount = (clone $allMyReqs)->where('status', 'rejected')->count();
        @endphp
        <div class="col-md-3 mb-3">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total</div>
                    <div class="h4 font-weight-bold text-gray-800">{{ $totalCount }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pending</div>
                    <div class="h4 font-weight-bold text-gray-800">{{ $pendingCount }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Approved</div>
                    <div class="h4 font-weight-bold text-gray-800">{{ $approvedCount }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Rejected</div>
                    <div class="h4 font-weight-bold text-gray-800">{{ $rejectedCount }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4 border-0">
        <div class="card-body p-0">
            @if($requests->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th class="ps-4">#</th>
                                <th>Date</th>
                                <th>Location</th>
                                <th>Project</th>
                                <th>Client</th>
                                <th>Amount</th>
                                <th>GST Type</th>
                                <th>Status</th>
                                <th>Attachment</th>
                                <th class="text-center">Edit Count</th>
                                <th class="pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($requests as $req)
                                <tr>
                                    <td class="ps-4 text-muted small">{{ $req->id }}</td>
                                    <td>{{ $req->request_date->format('d M Y') }}</td>
                                    <td>{{ $req->location->name ?? '—' }}</td>
                                    <td>
                                        <div class="fw-bold">{{ $req->project_name }}</div>
                                        <small class="text-muted">{{ Str::limit($req->description, 50) }}</small>
                                    </td>
                                    <td>{{ $req->client_name }}</td>
                                    <td class="fw-bold text-success">₹{{ number_format($req->amount, 2) }}</td>
                                    <td>
                                        <span class="badge border border-{{ $req->gst_type == 'GST' ? 'primary text-primary' : 'secondary text-secondary' }} px-2 py-1">
                                            {{ $req->gst_type ?: '—' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $req->getStatusBadgeClass() }} px-3 py-2">
                                            {{ ucfirst($req->status) }}
                                        </span>
                                        @if($req->reviewed_at)
                                            <br><small class="text-muted">{{ $req->reviewed_at->format('d M Y') }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($req->attachment)
                                            @if($req->attachment_type === 'pdf')
                                                <a href="{{ asset('storage/' . $req->attachment) }}" target="_blank"
                                                   class="btn btn-sm btn-outline-danger">
                                                    <i class="fas fa-file-pdf me-1"></i>PDF
                                                </a>
                                            @else
                                                <a href="{{ asset('storage/' . $req->attachment) }}" target="_blank"
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-image me-1"></i>View
                                                </a>
                                            @endif
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($req->edit_count > 0)
                                            <span class="badge bg-warning text-dark px-2 py-1">
                                                <i class="fas fa-edit me-1"></i>{{ $req->edit_count }}
                                            </span>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td class="pe-4">
                                        @if($req->status == 'pending' || $req->status == 'approved')
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-primary edit-btn" 
                                                    data-request-id="{{ $req->id }}"
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#editInvoiceModal">
                                                <i class="fas fa-edit me-1"></i>Edit Invoice
                                            </button>
                                        @elseif($req->status == 'rejected' && $req->is_editable)
                                            <a href="{{ route('purchase-request.edit-rejected', $req->id) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit me-1"></i>Edit & Resubmit
                                            </a>
                                        @elseif($req->status == 'rejected')
                                            <span class="text-muted small">Rejected - Cannot Edit</span>
                                        @else
                                            <span class="text-muted small">Cannot edit</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-center py-3">
                    {{ $requests->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No purchase requests yet</h5>
                    <a href="{{ route('purchase-request.create') }}" class="btn btn-primary mt-2">
                        <i class="fas fa-plus me-1"></i>Create First Request
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Edit Invoice Modal -->
<div class="modal fade" id="editInvoiceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-edit me-2"></i>Edit Invoice
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('purchase-request.edit-invoice') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <input type="hidden" name="purchase_request_id" id="editPurchaseRequestId">
                    <input type="hidden" name="is_rejected_resubmit" id="isRejectedResubmit" value="0">
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Note:</strong> You can only update the invoice. Other fields cannot be edited.
                        <div id="rejectedWarning" style="display:none;" class="mt-2">
                            <strong class="text-warning"><i class="fas fa-exclamation-triangle me-1"></i>This request was rejected. Updating will reset all previous approvals and resubmit for fresh approval.</strong>
                        </div>
                        <div id="rejectionReasonDisplay" style="display:none;" class="mt-2">
                            <strong class="text-danger"><i class="fas fa-comment-alt me-1"></i>Rejection Reason:</strong>
                            <p class="mb-0 mt-1" id="rejectionReasonText"></p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-file-invoice text-danger me-1"></i>Current Invoice
                        </label>
                        <div id="currentInvoiceDisplay">
                            <!-- Will be populated by JavaScript -->
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold required">
                            <i class="fas fa-upload text-primary me-1"></i>Upload New Invoice
                        </label>
                        <input type="file" 
                               name="attachment" 
                               class="form-control @error('attachment') is-invalid @enderror" 
                               required
                               accept="image/*,application/pdf,.pdf,.jpg,.jpeg,.png,.gif,.webp">
                        <small class="text-muted">Allowed: PDF, JPG, PNG (Max 10MB)</small>
                        @error('attachment')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-comment-alt text-secondary me-1"></i>Edit Notes (Optional)
                        </label>
                        <textarea name="edit_notes" 
                                  class="form-control @error('edit_notes') is-invalid @enderror" 
                                  rows="3"
                                  placeholder="Reason for editing..."></textarea>
                        @error('edit_notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>Update Invoice
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Handle edit button click
document.addEventListener('DOMContentLoaded', function() {
    const editButtons = document.querySelectorAll('.edit-btn');
    const purchaseRequestIdInput = document.getElementById('editPurchaseRequestId');
    const currentInvoiceDisplay = document.getElementById('currentInvoiceDisplay');
    const rejectedWarning = document.getElementById('rejectedWarning');
    const isRejectedResubmit = document.getElementById('isRejectedResubmit');
    const rejectionReasonDisplay = document.getElementById('rejectionReasonDisplay');
    const rejectionReasonText = document.getElementById('rejectionReasonText');
    
    editButtons.forEach(button => {
        button.addEventListener('click', function() {
            const requestId = this.dataset.requestId;
            purchaseRequestIdInput.value = requestId;
            
            // Check if this is a rejected resubmit
            if (this.classList.contains('btn-warning')) {
                rejectedWarning.style.display = 'block';
                isRejectedResubmit.value = '1';
                
                // Get rejection reason from the row
                const row = this.closest('tr');
                const statusCell = row.querySelector('td:nth-child(8)'); // Status column
                const reasonElement = statusCell?.querySelector('.text-muted em, .text-danger small');
                
                if (reasonElement) {
                    const reasonText = reasonElement.textContent.trim();
                    if (reasonText) {
                        rejectionReasonText.textContent = reasonText;
                        rejectionReasonDisplay.style.display = 'block';
                    } else {
                        rejectionReasonDisplay.style.display = 'none';
                    }
                } else {
                    rejectionReasonDisplay.style.display = 'none';
                }
            } else {
                rejectedWarning.style.display = 'none';
                isRejectedResubmit.value = '0';
                rejectionReasonDisplay.style.display = 'none';
            }
            
            // Find the row and get attachment info
            const row = this.closest('tr');
            const attachmentLink = row.querySelector('td:nth-child(9) a');
            
            if (attachmentLink) {
                const href = attachmentLink.getAttribute('href');
                const text = attachmentLink.textContent.trim();
                currentInvoiceDisplay.innerHTML = `
                    <a href="${href}" target="_blank" class="btn btn-sm btn-outline-${text.includes('PDF') ? 'danger' : 'primary'}">
                        <i class="fas fa-${text.includes('PDF') ? 'file-pdf' : 'image'} me-1"></i>${text}
                    </a>
                `;
            } else {
                currentInvoiceDisplay.innerHTML = '<span class="text-muted">No invoice uploaded</span>';
            }
        });
    });
});
</script>
@endpush
@endsection
