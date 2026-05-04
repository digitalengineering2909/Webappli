@extends('layouts.app')

@section('content')
<div class="container-xl px-4 mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Assignment Edit History</h4>
            <p class="text-muted mb-0">Track all changes made to assignments</p>
        </div>
        <a href="{{ route('assignment.index') }}" class="btn btn-outline-primary">
            <i class="fas fa-arrow-left me-2"></i>Back to Assignments
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table id="editHistoryTable" class="table table-bordered table-hover text-center align-middle" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th>Assignment</th>
                            <th>Field Changed</th>
                            <th>Old Value</th>
                            <th>New Value</th>
                            <th>Edited By</th>
                            <th>Edited At</th>
                            <th>Reason</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($editHistory as $history)
                        <tr>
                            <td>
                                @if($history->assignment)
                                    <strong>{{ $history->assignment->group->name ?? 'N/A' }}</strong><br>
                                    <small class="text-muted">{{ $history->assignment->post->user ?? 'N/A' }}</small><br>
                                    <small class="text-muted">{{ $history->assignment->employee->name ?? 'N/A' }}</small>
                                @else
                                    <span class="text-muted">Deleted Assignment</span>
                                @endif
                            </td>
                            <td><span class="badge bg-info">{{ $history->field_name }}</span></td>
                            <td>
                                <span class="text-danger">{{ $history->old_value }}</span>
                            </td>
                            <td>
                                <span class="text-success">{{ $history->new_value }}</span>
                            </td>
                            <td>{{ $history->editor->name ?? 'N/A' }}</td>
                            <td>{{ $history->edited_at->format('Y-m-d H:i:s') }}</td>
                            <td>
                                @if($history->edit_reason)
                                    <small>{{ Str::limit($history->edit_reason, 50) }}</small>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($history->assignment)
                                    <a href="{{ route('assignment.specific-edit-history', $history->assignment_id) }}" 
                                       class="btn btn-sm btn-outline-primary" 
                                       title="View Full History">
                                        <i class="fas fa-history"></i>
                                    </a>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8">No edit history found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-3">
                {{ $editHistory->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<style>
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    .table td {
        vertical-align: middle;
    }
    /* DataTable Custom Styles */
    #editHistoryTable_wrapper .dataTables_filter input {
        border: 1px solid #ced4da;
        border-radius: 0.375rem;
        padding: 0.375rem 0.75rem;
        margin-left: 0.5rem;
    }
    #editHistoryTable_wrapper .dataTables_length select {
        border: 1px solid #ced4da;
        border-radius: 0.375rem;
        padding: 0.375rem 2rem 0.375rem 0.75rem;
        margin: 0 0.5rem;
    }
    table.dataTable thead th {
        font-weight: 600;
    }
    table.dataTable tbody tr:hover {
        background-color: #f8f9fa;
    }
</style>
<script>
    $(document).ready(function () {
        $('#editHistoryTable').DataTable({
            responsive: true,
            pageLength: 25,
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
            order: [[5, 'desc']], // Sort by Edited At column (descending)
            columnDefs: [
                { orderable: false, targets: [7] }, // Disable sorting on Actions column
            ],
            language: {
                search: "Search:",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ edits",
                infoEmpty: "Showing 0 to 0 of 0 edits",
                infoFiltered: "(filtered from _MAX_ total edits)",
                zeroRecords: "No matching edits found",
                emptyTable: "No edit history available"
            },
        });
    });
</script>
@endsection

