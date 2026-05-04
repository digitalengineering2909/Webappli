@extends('layouts.app')

@section('content')
<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">
                <i class="fas fa-shopping-cart text-primary me-2"></i>Purchase Request
            </h1>
            <p class="text-muted mb-0">Fill in the details below and submit your request</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('purchase-request.my') }}" class="btn btn-outline-primary">
                <i class="fas fa-list me-1"></i>My Requests
            </a>
            <a href="{{ route('employee.portal.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Back to Portal
            </a>
        </div>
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
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-file-alt me-2"></i>New Purchase Request
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('purchase-request.store') }}" method="POST"
                          enctype="multipart/form-data" id="purchaseRequestForm">
                        @csrf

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
                                       value="{{ old('request_date', date('Y-m-d')) }}" required>
                                @error('request_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Location --}}
                            <div class="col-md-6">
                                <label for="location_id" class="form-label fw-semibold">
                                    <i class="fas fa-map-marker-alt text-success me-1"></i>Location
                                    <span class="text-danger">*</span>
                                </label>
                                <select name="location_id" id="location_id"
                                        class="form-select @error('location_id') is-invalid @enderror" required>
                                    <option value="">Select location…</option>
                                    @foreach($locations as $loc)
                                        <option value="{{ $loc->id }}"
                                            {{ (old('location_id', $employee->location_id) == $loc->id) ? 'selected' : '' }}>
                                            {{ $loc->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @if($employee->location)
                                    <small class="text-success">
                                        <i class="fas fa-info-circle me-1"></i>Auto-filled: <strong>{{ $employee->location->name }}</strong>
                                    </small>
                                @endif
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
                                       placeholder="Enter client name"
                                       value="{{ old('client_name') }}" required>
                                @error('client_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Project Name --}}
                            <div class="col-md-6">
                                <label for="project_name" class="form-label fw-semibold">
                                    <i class="fas fa-briefcase text-warning me-1"></i>Project Name
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       class="form-control @error('project_name') is-invalid @enderror"
                                       id="project_name" name="project_name"
                                       placeholder="Enter project name"
                                       value="{{ old('project_name') }}" required>
                                @error('project_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Description --}}
                            <div class="col-12">
                                <label for="description" class="form-label fw-semibold">
                                    <i class="fas fa-align-left text-secondary me-1"></i>Description
                                    <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control @error('description') is-invalid @enderror"
                                          id="description" name="description" rows="4"
                                          placeholder="Describe what you need to purchase and the purpose…"
                                          required>{{ old('description') }}</textarea>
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
                                <div class="input-group">
                                    <span class="input-group-text">₹</span>
                                    <input type="number" step="0.01" min="0"
                                           class="form-control @error('amount') is-invalid @enderror"
                                           id="amount" name="amount"
                                           placeholder="0.00"
                                           value="{{ old('amount') }}" required>
                                    @error('amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- GST Type --}}
                            <div class="col-md-6">
                                <label for="gst_type" class="form-label fw-semibold">
                                    <i class="fas fa-percentage text-danger me-1"></i>GST Type
                                    <span class="text-danger">*</span>
                                </label>
                                <select name="gst_type" id="gst_type"
                                        class="form-select @error('gst_type') is-invalid @enderror" required>
                                    <option value="GST" {{ old('gst_type') == 'GST' ? 'selected' : '' }}>GST</option>
                                    <option value="NON GST" {{ old('gst_type') == 'NON GST' ? 'selected' : '' }}>NON GST</option>
                                </select>
                                @error('gst_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Upload Invoice --}}
                            <div class="col-md-6">
                                <label for="attachment" class="form-label fw-semibold">
                                    <i class="fas fa-file-invoice text-purple me-1" style="color:#6f42c1"></i>Upload Invoice
                                    <span class="text-muted small fw-normal">(optional)</span>
                                </label>
                                <input type="file"
                                       class="form-control @error('attachment') is-invalid @enderror"
                                       id="attachment" name="attachment"
                                       accept="image/*,application/pdf,.pdf,.jpg,.jpeg,.png,.gif,.webp">
                                <small class="text-muted">PDF or Image, max 10 MB</small>
                                @error('attachment')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Upload QR --}}
                            <div class="col-md-6">
                                <label for="qr_image" class="form-label fw-semibold">
                                    <i class="fas fa-qrcode text-primary me-1"></i>Upload QR
                                    <span class="text-muted small fw-normal">(optional)</span>
                                </label>
                                <input type="file"
                                       class="form-control @error('qr_image') is-invalid @enderror"
                                       id="qr_image" name="qr_image"
                                       accept="image/*,.jpg,.jpeg,.png,.gif,.webp">
                                <small class="text-muted">Image only (JPG, PNG, GIF), max 10 MB</small>
                                @error('qr_image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- File Preview --}}
                            <div class="col-12" id="filePreview" style="display:none;">
                                <div class="d-flex align-items-center gap-3 p-3 rounded border border-primary bg-light">
                                    <i class="fa-2x text-primary" id="fileIcon"></i>
                                    <div class="flex-grow-1">
                                        <div class="fw-bold" id="fileName"></div>
                                        <small class="text-muted" id="fileSize"></small>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-danger" id="clearFile">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                <img id="imagePreviewEl" src="" alt="Preview"
                                     class="img-fluid rounded mt-2 shadow-sm" style="max-height:180px;display:none;">
                            </div>

                        </div>{{-- end .row --}}

                        <hr class="my-4">

                        <div class="d-flex gap-3">
                            <button type="submit" class="btn btn-primary px-5 fw-bold" id="submitBtn">
                                <i class="fas fa-paper-plane me-2"></i>Save Request
                            </button>
                            <a href="{{ route('employee.portal.index') }}" class="btn btn-outline-secondary px-4">
                                Cancel
                            </a>
                        </div>

                    </form>
                </div>
            </div>
        </div>

        {{-- Sidebar: Recent Requests --}}
        <div class="col-lg-4">
            <div class="card shadow border-0">
                <div class="card-header bg-secondary text-white">
                    <h6 class="mb-0"><i class="fas fa-history me-2"></i>My Recent Requests</h6>
                </div>
                <div class="card-body p-0">
                    @if($myRequests->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($myRequests as $req)
                                <div class="list-group-item py-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <div class="fw-bold text-truncate" style="max-width:160px;"
                                                 title="{{ $req->project_name }}">
                                                {{ $req->project_name }}
                                            </div>
                                            <small class="text-muted">{{ $req->client_name }}</small><br>
                                            <small class="text-muted">{{ $req->request_date->format('d M Y') }}</small>
                                        </div>
                                        <div class="text-end">
                                            <span class="badge bg-{{ $req->getStatusBadgeClass() }} mb-1">
                                                {{ ucfirst($req->status) }}
                                            </span><br>
                                            <small class="fw-bold text-success">₹{{ number_format($req->amount, 2) }}</small>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="card-footer text-center bg-white">
                            <a href="{{ route('purchase-request.my') }}" class="btn btn-sm btn-outline-secondary">
                                View All <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    @else
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                            No requests yet.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const fileInput   = document.getElementById('attachment');
    const filePreview = document.getElementById('filePreview');
    const fileIcon    = document.getElementById('fileIcon');
    const fileNameEl  = document.getElementById('fileName');
    const fileSizeEl  = document.getElementById('fileSize');
    const imgPreview  = document.getElementById('imagePreviewEl');
    const clearBtn    = document.getElementById('clearFile');

    fileInput.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) { filePreview.style.display = 'none'; return; }

        fileNameEl.textContent = file.name;
        fileSizeEl.textContent = (file.size / 1024).toFixed(1) + ' KB';
        filePreview.style.display = 'block';

        const isPdf = file.type === 'application/pdf';
        fileIcon.className = isPdf ? 'fas fa-file-pdf fa-2x text-danger' : 'fas fa-file-image fa-2x text-primary';

        if (!isPdf) {
            const reader = new FileReader();
            reader.onload = e => { imgPreview.src = e.target.result; imgPreview.style.display = 'block'; };
            reader.readAsDataURL(file);
        } else {
            imgPreview.style.display = 'none';
        }
    });

    clearBtn.addEventListener('click', function () {
        fileInput.value = '';
        filePreview.style.display = 'none';
        imgPreview.style.display  = 'none';
    });

    document.getElementById('purchaseRequestForm').addEventListener('submit', function () {
        const btn = document.getElementById('submitBtn');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Submitting…';
    });
});
</script>
@endpush
@endsection
