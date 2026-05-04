@extends('layouts.app')

@section('content')
<div class="container-xl px-4 mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Edit History for Assignment</h4>
            <p class="text-muted mb-0">
                <strong>Group:</strong> {{ $assignment->group->name ?? 'N/A' }} | 
                <strong>Post:</strong> {{ $assignment->post->user ?? 'N/A' }} | 
                <strong>Employee:</strong> {{ $assignment->employee->name ?? 'N/A' }}
            </p>
        </div>
        <div>
            <a href="{{ route('assignment.edit-history') }}" class="btn btn-outline-secondary me-2">
                <i class="fas fa-list me-2"></i>All Edit History
            </a>
            <a href="{{ route('assignment.index') }}" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i>Back to Assignments
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Change History</h5>
        </div>
        <div class="card-body">
            @if($editHistory->isEmpty())
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>No changes have been made to this assignment yet.
                </div>
            @else
                <div class="timeline">
                    @foreach($editHistory as $history)
                    <div class="timeline-item mb-4">
                        <div class="row">
                            <div class="col-md-2 text-end">
                                <small class="text-muted">
                                    {{ $history->edited_at->format('M d, Y') }}<br>
                                    {{ $history->edited_at->format('h:i A') }}
                                </small>
                            </div>
                            <div class="col-md-1 text-center">
                                <div class="timeline-badge">
                                    <i class="fas fa-edit"></i>
                                </div>
                                @if(!$loop->last)
                                    <div class="timeline-line"></div>
                                @endif
                            </div>
                            <div class="col-md-9">
                                <div class="card shadow-sm">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div>
                                                <h6 class="mb-1">
                                                    <span class="badge bg-info">{{ $history->field_name }}</span> Changed
                                                </h6>
                                                <small class="text-muted">
                                                    <i class="fas fa-user me-1"></i>{{ $history->editor->name ?? 'Unknown' }}
                                                </small>
                                            </div>
                                        </div>
                                        
                                        <div class="row mt-3">
                                            <div class="col-md-6">
                                                <small class="text-muted d-block mb-1">Old Value:</small>
                                                <div class="p-2 bg-light rounded border border-danger">
                                                    <span class="text-danger">
                                                        <i class="fas fa-times-circle me-1"></i>{{ $history->old_value }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <small class="text-muted d-block mb-1">New Value:</small>
                                                <div class="p-2 bg-light rounded border border-success">
                                                    <span class="text-success">
                                                        <i class="fas fa-check-circle me-1"></i>{{ $history->new_value }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        @if($history->edit_reason)
                                        <div class="mt-3">
                                            <small class="text-muted d-block mb-1">Reason:</small>
                                            <div class="p-2 bg-warning bg-opacity-10 rounded">
                                                <i class="fas fa-comment-alt me-1"></i>{{ $history->edit_reason }}
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<style>
    .timeline-badge {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: #0d6efd;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
        position: relative;
        z-index: 2;
    }
    
    .timeline-line {
        width: 2px;
        height: 100%;
        background-color: #dee2e6;
        margin: 0 auto;
        margin-top: 10px;
        min-height: 50px;
    }
    
    .timeline-item:last-child .timeline-line {
        display: none;
    }
    
    .card.shadow-sm {
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075) !important;
    }
    
    .card.shadow-sm:hover {
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
        transition: box-shadow 0.3s ease-in-out;
    }
</style>
@endsection

