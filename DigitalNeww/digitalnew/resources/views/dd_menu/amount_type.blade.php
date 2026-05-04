@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-plus-circle"></i> Add Amount Type</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('amount-types.store') }}">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="amount_type" class="form-label">Amount Type <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('amount_type') is-invalid @enderror" 
                                   id="amount_type" name="amount_type" value="{{ old('amount_type') }}" required>
                            @error('amount_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="3">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Amount Type
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Amount Types Table -->
    <div class="card">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0"><i class="fas fa-list"></i> Amount Types List</h5>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover" id="amountTypesTable">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Amount Type</th>
                            <th>Description</th>
                            <th>Created By</th>
                            <th>Created Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($amountTypes as $amountType)
                            <tr>
                                <td class="text-center">{{ $amountType->id }}</td>
                                <td>{{ $amountType->amount_type }}</td>
                                <td>{{ $amountType->description ?? '-' }}</td>
                                <td>{{ $amountType->created_by ?? 'Unknown' }}</td>
                                <td>{{ $amountType->created_at ? $amountType->created_at->format('d-m-Y H:i') : '-' }}</td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-primary me-2" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#editModal"
                                            data-id="{{ $amountType->id }}"
                                            data-amount-type="{{ $amountType->amount_type }}"
                                            data-description="{{ $amountType->description }}"
                                            onclick="editAmountType(this)">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <form method="POST" action="{{ route('amount-types.destroy', $amountType->id) }}" 
                                          style="display: inline;" 
                                          onsubmit="return confirm('Are you sure you want to delete this amount type?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No amount types found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="editModalLabel">Edit Amount Type</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" id="editForm">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_amount_type" class="form-label">Amount Type <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_amount_type" name="amount_type" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_description" class="form-label">Description</label>
                        <textarea class="form-control" id="edit_description" name="description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update Amount Type</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function editAmountType(button) {
        const id = $(button).data('id');
        const amountType = $(button).data('amount-type');
        const description = $(button).data('description');
        
        $('#editForm').attr('action', '{{ route("amount-types.update", ":id") }}'.replace(':id', id));
        $('#edit_amount_type').val(amountType);
        $('#edit_description').val(description);
    }
</script>
@endpush
