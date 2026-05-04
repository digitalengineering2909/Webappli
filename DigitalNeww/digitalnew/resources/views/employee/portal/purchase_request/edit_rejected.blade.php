@extends('layouts.app')

@section('content')
<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">
                <i class="fas fa-edit text-warning me-2"></i>Edit & Resubmit Request
            </h1>
            <p class="text-muted mb-0">Update your rejected request and resubmit for fresh approval</p>
        </div>
        <a href="{{ route('purchase-request.my') }}" class="btn btn-outline-primary">
            <i class="fas fa-list me-1"></i>My Requests
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow border-0">
                <div class="card-header bg-warning text-dark py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-file-alt me-2"></i>Edit Request #{{ $purchaseRequest->id }}
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="alert alert-info d-flex align-items-center">
                        <i class="fas fa-info-circle me-2 fs-4"></i>
                        <div>
                            <strong>Note:</strong> This request was rejected. All fields can be edited. After submission, all previous approvals will be reset and the request will go through fresh approval cycle.
                        </div>
                    </div>

                    <form action="{{ route('purchase-request.update-rejected', $purchaseRequest) }}" method="POST"
                          enctype="multipart/form-data" id="editRejectedForm">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">

                            {{-- Date --}}
                            <div class="col-md-6">
                                <label for="request_date" class="form-label fw-semibold">
                                    <i class="fas fa-calendar-alt text-primary me-1"></i>Date
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="date"
                                       class="form-control @error('request_date') is-invalid @enderror"
                                       id="request_date" name="request_date"
                                       value="{{ old('request_date', $purchaseRequest->request_date->format('Y-m-d')) }}" required>
                                @error('request_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Location (Read-only) --}}
                            <div class="col-md-6">
                                <label for="location_id" class="form-label fw-semibold">
                                    <i class="fas fa-map-marker-alt text-success me-1"></i>Location
                                    <span class="text-danger">*</span>
                                </label>
                                <select name="location_id" id="location_id"
                                        class="form-select @error('location_id') is-invalid @enderror" disabled>
                                    <option value="{{ $employee->location_id }}" selected>
                                        {{ $employee->location->name ?? 'N/A' }}
                                    </option>
                                </select>
                                <input type="hidden" name="location_id" value="{{ $employee->location_id }}">
                                @error('location_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Client Name --}}
                            <div class="col-md-6">
                                <label for="client_name" class="form-label fw-semibold">
                                    <i class="fas fa-user-tie text-info me-1"></i>Client Name
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       class="form-control @error('client_name') is-invalid @enderror"
                                       id="client_name" name="client_name"
                                       value="{{ old('client_name', $purchaseRequest->client_name) }}" required>
                                @error('client_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Project Name --}}
                            <div class="col-md-6">
                                <label for="project_name" class="form-label fw-semibold">
                                    <i class="fas fa-project-diagram text-warning me-1"></i>Project Name
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       class="form-control @error('project_name') is-invalid @enderror"
                                       id="project_name" name="project_name"
                                       value="{{ old('project_name', $purchaseRequest->project_name) }}" required>
                                @error('project_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Description --}}
                            <div class="col-12">
                                <label for="description" class="form-label fw-semibold">
                                    <i class="fas fa-align-left text-secondary me-1"></i>Description / Purpose
                                    <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control @error('description') is-invalid @enderror"
                                          id="description" name="description" rows="4" required>{{ old('description', $purchaseRequest->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Amount --}}
                            <div class="col-md-6">
                                <label for="amount" class="form-label fw-semibold">
                                    <i class="fas fa-rupee-sign text-success me-1"></i>Amount (₹)
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="number" step="0.01" min="0" max="99999999.99"
                                       class="form-control @error('amount') is-invalid @enderror"
                                       id="amount" name="amount"
                                       value="{{ old('amount', $purchaseRequest->amount) }}" required>
                                @error('amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- GST Type (Read-only) --}}
                            <div class="col-md-6">
                                <label for="gst_type" class="form-label fw-semibold">
                                    <i class="fas fa-percent text-danger me-1"></i>GST Type
                                </label>
                                <input type="text" class="form-control" id="gst_type" 
                                       value="{{ $purchaseRequest->gst_type }}" disabled>
                                <input type="hidden" name="gst_type" value="{{ $purchaseRequest->gst_type }}">
                                <small class="text-muted">Cannot be changed</small>
                            </div>

                            {{-- Attachment --}}
                            <div class="col-12">
                                <label for="attachment" class="form-label fw-semibold required">
                                    <i class="fas fa-file-invoice text-danger me-1"></i>Upload Invoice
                                    <span class="text-danger">*</span>
                                </label>
                                
                                @if($purchaseRequest->attachment)
                                    <div class="mb-3">
                                        <label class="form-label text-muted">Current Invoice:</label><br>
                                        @if($purchaseRequest->attachment_type === 'pdf')
                                            <a href="{{ asset('storage/' . $purchaseRequest->attachment) }}" target="_blank" 
                                               class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-file-pdf me-1"></i>View Current PDF
                                            </a>
                                        @else
                                            <a href="{{ asset('storage/' . $purchaseRequest->attachment) }}" target="_blank" 
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-image me-1"></i>View Current Image
                                            </a>
                                        @endif
                                    </div>
                                @endif
                                
                                <input type="file" 
                                       name="attachment" 
                                       class="form-control @error('attachment') is-invalid @enderror" 
                                       id="attachment"
                                       accept="image/*,application/pdf,.pdf,.jpg,.jpeg,.png,.gif,.webp" required>
                                <small class="text-muted">Allowed: PDF, JPG, PNG (Max 10MB)</small>
                                @error('attachment')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Edit Notes --}}
                            <div class="col-12">
                                <label for="edit_notes" class="form-label fw-semibold">
                                    <i class="fas fa-comment-alt text-secondary me-1"></i>Edit Notes
                                </label>
                                <textarea class="form-control @error('edit_notes') is-invalid @enderror"
                                          id="edit_notes" name="edit_notes" rows="3"
                                          placeholder="Explain what changes you made...">{{ old('edit_notes') }}</textarea>
                                @error('edit_notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <div class="mt-4 d-flex gap-2">
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save me-1"></i>Update & Resubmit
                            </button>
                            <a href="{{ route('purchase-request.my') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i>Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Auto-submit location change if needed
document.getElementById('location_id').addEventListener('change', function() {
    const hiddenInput = document.querySelector('input[name="location_id"]');
    hiddenInput.value = this.value;
});
</script>
@endpush
