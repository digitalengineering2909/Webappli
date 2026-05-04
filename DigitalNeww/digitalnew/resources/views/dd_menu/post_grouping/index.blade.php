@extends('layouts.app')

@section('content')
<div class="container-xl px-4 mt-4">
    <hr class="mt-0 mb-4" />

    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h3><i class="fas fa-layer-group text-primary me-2"></i>Post Grouping Management</h3>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createGroupingModal">
                    <i class="fas fa-plus me-2"></i>Create New Grouping
                </button>
            </div>
            <p class="text-muted">Group multiple posts together so their employees can see each other's projects.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Groupings List --}}
    <div class="row">
        @forelse($groupings as $grouping)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-layer-group me-2"></i>{{ $grouping->name }}
                    </h5>
                    @if($grouping->is_active)
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-secondary">Inactive</span>
                    @endif
                </div>
                <div class="card-body">
                    @if($grouping->description)
                        <p class="text-muted small mb-3">{{ $grouping->description }}</p>
                    @endif

                    <div class="mb-3">
                        <strong><i class="fas fa-briefcase text-primary me-2"></i>Posts in Grouping:</strong>
                        <span class="badge bg-info ms-2">{{ $grouping->active_members_count }}</span>
                    </div>

                    {{-- Show posts --}}
                    <div class="posts-list mb-3" style="max-height: 200px; overflow-y: auto;">
                        @forelse($grouping->activeMembers as $member)
                            <div class="d-flex justify-content-between align-items-center mb-2 p-2 border rounded">
                                <div class="flex-grow-1">
                                    <strong>{{ $member->post->user ?? 'N/A' }}</strong>
                                    <br>
                                    <small class="text-muted">
                                        <i class="fas fa-building"></i> {{ $member->post->wing->name ?? 'N/A' }} / 
                                        {{ $member->post->department->name ?? 'N/A' }}
                                    </small>
                                </div>
                                <button class="btn btn-sm btn-outline-danger" 
                                        onclick="removePost({{ $grouping->id }}, {{ $member->post_id }}, '{{ $member->post->user ?? 'Post' }}')">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        @empty
                            <p class="text-muted small">No posts in this grouping yet.</p>
                        @endforelse
                    </div>

                    <div class="mb-2">
                        <small class="text-muted">
                            <i class="fas fa-user me-1"></i>Created by: {{ $grouping->creator->name ?? 'N/A' }}
                        </small>
                        <br>
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>{{ $grouping->created_at->format('d M Y') }}
                        </small>
                    </div>
                </div>
                <div class="card-footer bg-light">
                    <div class="d-flex justify-content-between">
                        <button class="btn btn-sm btn-outline-success" 
                                onclick="showAddPostsModal({{ $grouping->id }}, '{{ $grouping->name }}', {{ json_encode($grouping->active_post_ids ?? []) }})">
                            <i class="fas fa-plus"></i> Add Posts
                        </button>
                        <button class="btn btn-sm btn-outline-info" 
                                onclick="showEditModal({{ $grouping->id }}, '{{ $grouping->name }}', '{{ $grouping->description }}', {{ $grouping->is_active }})">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <a href="{{ route('post-grouping.history', $grouping->id) }}" 
                           class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-history"></i> History
                        </a>
                        <button class="btn btn-sm btn-outline-danger" 
                                onclick="deleteGrouping({{ $grouping->id }}, '{{ $grouping->name }}')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                No post groupings created yet. Click "Create New Grouping" to start.
            </div>
        </div>
        @endforelse
    </div>

    {{-- Link to Full History --}}
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">
                        <i class="fas fa-history text-info me-2"></i>View Complete Grouping History
                    </h5>
                    <p class="card-text text-muted">Access detailed historical data of all post groupings.</p>
                    <a href="{{ route('post-grouping.history') }}" class="btn btn-outline-info">
                        <i class="fas fa-history me-2"></i>View Full History
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Create Grouping Modal --}}
<div class="modal fade" id="createGroupingModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('post-grouping.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Create New Post Grouping</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="name" class="form-label">Grouping Name *</label>
                        <input type="text" class="form-control" id="name" name="name" required 
                               placeholder="e.g., IT & Development Team">
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description (Optional)</label>
                        <textarea class="form-control" id="description" name="description" rows="2" 
                                  placeholder="Brief description of this grouping..."></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Select Posts (Minimum 2) *</label>
                        <div class="alert alert-info small">
                            <i class="fas fa-info-circle me-2"></i>
                            Select at least 2 posts. Employees holding these posts will be able to see each other's projects.
                        </div>
                        
                        <div class="mb-2">
                            <input type="text" class="form-control" id="postSearch" placeholder="Search posts...">
                        </div>

                        <div id="postsList" style="max-height: 300px; overflow-y: auto; border: 1px solid #dee2e6; border-radius: 0.375rem; padding: 0.75rem;">
                            @foreach($allPosts as $post)
                                <div class="form-check post-item mb-2">
                                    <input class="form-check-input post-checkbox" type="checkbox" 
                                           name="post_ids[]" value="{{ $post->id }}" 
                                           id="post_{{ $post->id }}"
                                           data-post-name="{{ strtolower($post->user) }}"
                                           data-wing-name="{{ strtolower($post->wing->name ?? '') }}"
                                           data-dept-name="{{ strtolower($post->department->name ?? '') }}">
                                    <label class="form-check-label w-100" for="post_{{ $post->id }}">
                                        <strong>{{ $post->user }}</strong>
                                        <span class="badge bg-secondary ms-2">{{ $post->group->name ?? 'N/A' }}</span>
                                        <br>
                                        <small class="text-muted">
                                            <i class="fas fa-building"></i> {{ $post->wing->name ?? 'N/A' }} / 
                                            {{ $post->department->name ?? 'N/A' }}
                                        </small>
                                    </label>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-2">
                            <small class="text-muted">
                                <span id="selectedCount">0</span> posts selected
                            </small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="createGroupingBtn" disabled>
                        <i class="fas fa-save me-2"></i>Create Grouping
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Grouping Modal --}}
<div class="modal fade" id="editGroupingModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="editGroupingForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title"><i class="fas fa-edit me-2"></i>Edit Grouping</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_name" class="form-label">Grouping Name *</label>
                        <input type="text" class="form-control" id="edit_name" name="name" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_description" class="form-label">Description</label>
                        <textarea class="form-control" id="edit_description" name="description" rows="2"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="edit_is_active" class="form-label">Status</label>
                        <select class="form-select" id="edit_is_active" name="is_active" required>
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-info">
                        <i class="fas fa-save me-2"></i>Update Grouping
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Add Posts to Grouping Modal --}}
<div class="modal fade" id="addPostsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="addPostsForm" method="POST">
                @csrf
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="fas fa-plus me-2"></i>Add Posts to <span id="addPostsGroupingName"></span></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Select Posts to Add</label>
                        <div class="mb-2">
                            <input type="text" class="form-control" id="addPostSearch" placeholder="Search posts...">
                        </div>
                        <div id="addPostsList" style="max-height: 400px; overflow-y: auto; border: 1px solid #dee2e6; border-radius: 0.375rem; padding: 0.75rem;">
                            @foreach($allPosts as $post)
                                <div class="form-check add-post-item mb-2" data-post-id="{{ $post->id }}">
                                    <input class="form-check-input add-post-checkbox" type="checkbox" 
                                           name="post_ids[]" value="{{ $post->id }}" 
                                           id="add_post_{{ $post->id }}"
                                           data-post-name="{{ strtolower($post->user) }}">
                                    <label class="form-check-label w-100" for="add_post_{{ $post->id }}">
                                        <strong>{{ $post->user }}</strong>
                                        <span class="badge bg-secondary ms-2">{{ $post->group->name ?? 'N/A' }}</span>
                                        <span class="badge bg-success ms-1 already-in-grouping" style="display: none;">
                                            <i class="fas fa-check"></i> Already Added
                                        </span>
                                        <br>
                                        <small class="text-muted">
                                            {{ $post->wing->name ?? 'N/A' }} / {{ $post->department->name ?? 'N/A' }}
                                        </small>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        
                        <div class="mt-2">
                            <small class="text-muted">
                                <i class="fas fa-info-circle"></i> Posts with <span class="badge bg-success"><i class="fas fa-check"></i> Already Added</span> are currently in this grouping.
                            </small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-plus me-2"></i>Add Selected Posts
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Remove Post Confirmation Modal --}}
<div class="modal fade" id="removePostModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="removePostForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-header bg-warning">
                    <h5 class="modal-title"><i class="fas fa-exclamation-triangle me-2"></i>Remove Post from Grouping</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to remove <strong id="removePostName"></strong> from this grouping?</p>
                    <div class="mb-3">
                        <label for="removal_reason" class="form-label">Reason (Optional)</label>
                        <textarea class="form-control" id="removal_reason" name="removal_reason" rows="2" 
                                  placeholder="Enter reason for removal..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-times me-2"></i>Remove Post
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<style>
    /* Style for already added posts */
    .add-post-item.bg-light {
        background-color: #f8f9fa !important;
        border-left: 3px solid #28a745;
        padding-left: 8px;
    }
    
    .add-post-checkbox:disabled {
        cursor: not-allowed;
    }
</style>
<script>
    // Post search in create modal
    $('#postSearch').on('keyup', function() {
        let searchTerm = $(this).val().toLowerCase();
        $('.post-item').each(function() {
            let checkbox = $(this).find('.post-checkbox');
            let postName = checkbox.data('post-name');
            let wingName = checkbox.data('wing-name');
            let deptName = checkbox.data('dept-name');
            
            if (postName.includes(searchTerm) || wingName.includes(searchTerm) || deptName.includes(searchTerm)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });

    // Post search in add posts modal
    $('#addPostSearch').on('keyup', function() {
        let searchTerm = $(this).val().toLowerCase();
        $('.add-post-item').each(function() {
            let checkbox = $(this).find('.add-post-checkbox');
            let postName = checkbox.data('post-name');
            
            if (postName.includes(searchTerm)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    });

    // Update selected count and enable/disable button
    $('.post-checkbox').on('change', function() {
        let count = $('.post-checkbox:checked').length;
        $('#selectedCount').text(count);
        $('#createGroupingBtn').prop('disabled', count < 2);
    });

    // Show edit modal
    function showEditModal(id, name, description, isActive) {
        $('#editGroupingForm').attr('action', '/post-grouping/' + id);
        $('#edit_name').val(name);
        $('#edit_description').val(description);
        $('#edit_is_active').val(isActive ? '1' : '0');
        $('#editGroupingModal').modal('show');
    }

    // Show add posts modal
    function showAddPostsModal(groupingId, groupingName, activePostIds = []) {
        $('#addPostsForm').attr('action', '/post-grouping/' + groupingId + '/add-posts');
        $('#addPostsGroupingName').text(groupingName);
        
        // Reset all checkboxes and badges
        $('.add-post-checkbox').prop('checked', false).prop('disabled', false);
        $('.already-in-grouping').hide();
        $('.add-post-item').removeClass('bg-light');
        
        // Mark posts that are already in the grouping
        activePostIds.forEach(function(postId) {
            let checkbox = $('#add_post_' + postId);
            let item = $('.add-post-item[data-post-id="' + postId + '"]');
            
            // Check and disable the checkbox
            checkbox.prop('checked', true).prop('disabled', true);
            
            // Show "Already Added" badge
            item.find('.already-in-grouping').show();
            
            // Add light background to indicate it's already added
            item.addClass('bg-light');
        });
        
        $('#addPostsModal').modal('show');
    }

    // Remove post from grouping
    function removePost(groupingId, postId, postName) {
        $('#removePostForm').attr('action', '/post-grouping/' + groupingId + '/remove-post/' + postId);
        $('#removePostName').text(postName);
        $('#removePostModal').modal('show');
    }

    // Delete grouping
    function deleteGrouping(id, name) {
        if (confirm('Are you sure you want to delete the grouping "' + name + '"?\n\nAll posts will be removed from this grouping and moved to history.')) {
            let form = document.createElement('form');
            form.method = 'POST';
            form.action = '/post-grouping/' + id;
            
            let csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = '{{ csrf_token() }}';
            
            let methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'DELETE';
            
            form.appendChild(csrfInput);
            form.appendChild(methodInput);
            document.body.appendChild(form);
            form.submit();
        }
    }
</script>
@endsection

