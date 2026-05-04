@extends('layouts.app')

@section('content')
<div class="container-xl px-4 mt-4">
    <hr class="mt-0 mb-4" />

    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3><i class="fas fa-history text-info me-2"></i>Post Grouping History</h3>
                    @if($grouping)
                        <p class="text-muted mb-0">Showing history for: <strong>{{ $grouping->name }}</strong></p>
                    @else
                        <p class="text-muted mb-0">All grouping removal history</p>
                    @endif
                </div>
                <a href="{{ route('post-grouping.index') }}" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Groupings
                </a>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card mb-4">
        <div class="card-header bg-light">
            <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Filters</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ $grouping ? route('post-grouping.history', $grouping->id) : route('post-grouping.history') }}">
                <div class="row g-3">
                    @if(!$grouping)
                    <div class="col-md-3">
                        <label class="form-label">Grouping</label>
                        <select name="grouping_id" class="form-select">
                            <option value="">All Groupings</option>
                            @foreach($groupings as $g)
                                <option value="{{ $g->id }}" {{ request('grouping_id') == $g->id ? 'selected' : '' }}>
                                    {{ $g->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @endif

                    <div class="col-md-3">
                        <label class="form-label">Post</label>
                        <select name="post_id" class="form-select">
                            <option value="">All Posts</option>
                            @foreach($posts as $post)
                                <option value="{{ $post->id }}" {{ request('post_id') == $post->id ? 'selected' : '' }}>
                                    {{ $post->user }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Removed From</label>
                        <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Removed To</label>
                        <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-2"></i>Apply Filters
                        </button>
                        <a href="{{ $grouping ? route('post-grouping.history', $grouping->id) : route('post-grouping.history') }}" 
                           class="btn btn-secondary">
                            <i class="fas fa-times me-2"></i>Clear Filters
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Statistics Cards --}}
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-1">Total Records</h6>
                            <h3 class="mb-0">{{ $history->total() }}</h3>
                        </div>
                        <i class="fas fa-database fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-1">Current Page</h6>
                            <h3 class="mb-0">{{ $history->count() }}</h3>
                        </div>
                        <i class="fas fa-file-alt fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-1">Unique Groupings</h6>
                            <h3 class="mb-0">{{ $history->pluck('grouping_id')->unique()->count() }}</h3>
                        </div>
                        <i class="fas fa-layer-group fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- History Table --}}
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Grouping Name</th>
                            <th>Post Name</th>
                            <th>Wing / Department</th>
                            <th>Added Date</th>
                            <th>Removed Date</th>
                            <th>Duration (Days)</th>
                            <th>Added By</th>
                            <th>Removed By</th>
                            <th>Removal Reason</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($history as $record)
                        <tr>
                            <td>
                                <span class="badge bg-primary">{{ $record->grouping_name ?? $record->grouping->name ?? 'N/A' }}</span>
                            </td>
                            <td>
                                <strong>{{ $record->post->user ?? 'N/A' }}</strong>
                            </td>
                            <td>
                                <small class="text-muted">
                                    {{ $record->post->wing->name ?? 'N/A' }} / 
                                    {{ $record->post->department->name ?? 'N/A' }}
                                </small>
                            </td>
                            <td>
                                <small>{{ $record->added_at ? $record->added_at->format('d M Y H:i') : 'N/A' }}</small>
                            </td>
                            <td>
                                <small>{{ $record->removed_at ? $record->removed_at->format('d M Y H:i') : 'N/A' }}</small>
                            </td>
                            <td>
                                <span class="badge bg-warning">{{ $record->getDurationInDays() }} days</span>
                            </td>
                            <td>
                                <small>{{ $record->addedBy->name ?? 'N/A' }}</small>
                            </td>
                            <td>
                                <small>{{ $record->removedBy->name ?? 'N/A' }}</small>
                            </td>
                            <td>
                                <small>{{ $record->removal_reason ?? '-' }}</small>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted">
                                <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                                No history records found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($history->hasPages())
                <div class="mt-3">
                    {{ $history->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

