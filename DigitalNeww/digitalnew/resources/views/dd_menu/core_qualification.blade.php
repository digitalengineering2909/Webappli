@extends('layouts.app')

@section('content')
<div class="container-xl px-4 mt-4">
    <hr class="mt-0 mb-4" />

    <div class="row">
        <div class="col-xl-12">
            <div class="card mb-4">
                <div class="card-header">
                    <h4><i class="fas fa-graduation-cap"></i> Core Qualification Management</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('core_qualification.store') }}" method="POST" id="qualification_form">
                        @csrf
                        <div class="row gx-3 mb-3">
                            <div class="col-md-4">
                                <label class="small mb-1">Qualification Name <span class="text-danger">*</span></label>
                                <input type="text" name="qualification_name" id="qualification_name" class="form-control" 
                                       placeholder="Enter qualification name" required value="{{ old('qualification_name') }}" 
                                       oninput="this.value = this.value.toUpperCase()">
                                @error('qualification_name')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="small mb-1">Description <span class="text-danger">*</span></label>
                                <textarea name="description" id="description" class="form-control" rows="2" 
                                          placeholder="Enter qualification description" required>{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <input type="submit" class="btn btn-primary w-100" id="save-btn" value="Save Qualification">
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Qualification List --}}
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-list"></i> Core Qualifications List</h5>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover text-center">
                            <thead class="table-dark">
                                <tr>
                                    <th width="5%">#</th>
                                    <th width="25%">Qualification Name</th>
                                    <th width="40%">Description</th>
                                    <th width="10%">Status</th>
                                    <th width="10%">Created Date</th>
                                    <th width="10%">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($qualifications as $index => $qualification)
                                <tr id="row_{{ $qualification->id }}">
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <span id="qualification_name_{{ $qualification->id }}" class="fw-bold">
                                            {{ $qualification->qualification_name }}
                                        </span>
                                    </td>
                                    <td class="text-start">
                                        <span id="description_{{ $qualification->id }}">
                                            {{ $qualification->description }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($qualification->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>
                                    <td>{{ $qualification->created_at->format('Y-m-d') }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-outline-primary edit-btn" 
                                                    data-id="{{ $qualification->id }}" 
                                                    title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <a href="{{ route('core_qualification.toggle-status', $qualification->id) }}" 
                                               class="btn btn-sm btn-outline-{{ $qualification->is_active ? 'warning' : 'success' }}" 
                                               title="{{ $qualification->is_active ? 'Deactivate' : 'Activate' }}"
                                               onclick="return confirm('Are you sure you want to {{ $qualification->is_active ? 'deactivate' : 'activate' }} this qualification?')">
                                                <i class="fas fa-{{ $qualification->is_active ? 'pause' : 'play' }}"></i>
                                            </a>
                                            <a href="{{ route('core_qualification.delete', $qualification->id) }}"
                                               class="btn btn-sm btn-outline-danger"
                                               title="Delete"
                                               onclick="return confirm('Are you sure you want to delete this qualification?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        <i class="fas fa-inbox fa-2x mb-2"></i><br>
                                        No core qualifications found. Add your first qualification above.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($qualifications->count() > 0)
                        <div class="mt-3">
                            <small class="text-muted">
                                <i class="fas fa-info-circle"></i> 
                                Total Qualifications: <strong>{{ $qualifications->count() }}</strong> | 
                                Active: <strong>{{ $qualifications->where('is_active', true)->count() }}</strong> | 
                                Inactive: <strong>{{ $qualifications->where('is_active', false)->count() }}</strong>
                            </small>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    let currentId = null;

    function updateToDatabase(e) {
        e.preventDefault();

        let qualification_name = $('#qualification_name').val();
        let description = $('#description').val();

        if (!qualification_name.trim() || !description.trim()) {
            alert('Please fill in all required fields.');
            return;
        }

        let formData = new FormData();
        formData.append('id', currentId);
        formData.append('qualification_name', qualification_name);
        formData.append('description', description);
        formData.append('_token', '{{ csrf_token() }}');

        $.ajax({
            url: '/core_qualification/update/' + currentId,
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                if (response === true || response.success) {
                    $(`#qualification_name_${currentId}`).html(qualification_name);
                    $(`#description_${currentId}`).html(description);

                    $('#qualification_name').val("");
                    $('#description').val("");

                    $('#save-btn').val("Save Qualification").off('click');
                    $('#qualification_form').attr('action', '{{ route("core_qualification.store") }}');
                    
                    // Show success message
                    showAlert('Qualification updated successfully!', 'success');
                    
                    // Scroll to top
                    $('html, body').animate({ scrollTop: 0 }, 'fast');
                } else {
                    showAlert('Failed to update qualification. Please try again.', 'danger');
                }
            },
            error: function() {
                showAlert('An error occurred while updating. Please try again.', 'danger');
            }
        });
    }

    function showAlert(message, type) {
        let alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        let iconClass = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
        
        let alertHtml = `
            <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                <i class="fas ${iconClass}"></i> ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        
        $('.card-body').first().prepend(alertHtml);
        
        // Auto-hide after 5 seconds
        setTimeout(function() {
            $('.alert').fadeOut();
        }, 5000);
    }

    $(document).ready(function () {
        $('.edit-btn').click(function () {
            let id = $(this).data('id');
            currentId = id;

            let qualification_name = $(`#qualification_name_${id}`).text().trim();
            let description = $(`#description_${id}`).text().trim();

            $('#qualification_name').val(qualification_name);
            $('#description').val(description);

            $('#save-btn').val("Update Qualification").off('click').on('click', updateToDatabase);
            $('#qualification_form').attr('action', ''); // Cancel normal form submission
            
            // Scroll to form
            $('html, body').animate({ scrollTop: 0 }, 'fast');
            
            // Focus on qualification name field
            $('#qualification_name').focus();
        });

        // Clear form when clicking outside edit mode
        $('#qualification_name, #description').on('focus', function() {
            if (currentId === null) {
                $('#save-btn').val("Save Qualification").off('click');
                $('#qualification_form').attr('action', '{{ route("core_qualification.store") }}');
            }
        });
    });
</script>
@endsection
