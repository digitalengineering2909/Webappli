@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">

    <!-- Financial Year Dropdown -->
    <div class="card mb-3">
        <div class="card-header bg-primary text-white">
            <form method="GET" action="{{ route('total.item.consumption') }}">
                <label for="financial_year" class="me-2">Financial Year</label>
                <select name="financial_year" id="financial_year" class="form-control d-inline w-auto"
                        onchange="this.form.submit()">
                    <option value="">Select Financial Year</option>
                    @foreach($financialYears as $fy)
                        <option value="{{ $fy }}" {{ $financialYear == $fy ? 'selected' : '' }}>
                            {{ $fy }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="itemsTable" class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Company Name</th>
                        <th>Project Name</th>
                        <th>Wing</th>
                        <th>Department</th>
                        <th>Post</th>
                        <th>Total Amount</th>
                        <th>View</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($items as $item)
                    @php
                        // Get project data for this item
                        $project = \App\Models\AddProject::with(['assignedWing', 'assignedDepartment', 'post'])
                            ->where('project_no', $item->project_no)
                            ->first();
                    @endphp
                    <tr>
                        <td>{{ $item->company_name }}</td>
                        <td>{{ $item->project_name }}</td>
                        <td>
                            @if($project && $project->assignedWing)
                                <span class="badge bg-info">{{ $project->assignedWing->name }}</span>
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>
                        <td>
                            @if($project && $project->assignedDepartment)
                                <span class="badge bg-secondary">{{ $project->assignedDepartment->name }}</span>
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>
                        <td>
                            @if($project && $project->post)
                                <span class="badge bg-primary">{{ $project->post->user }}</span>
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>
                        <td>{{ number_format($item->total_amount, 2) }}</td>
                        <td>
                            <a href="{{ route('invoice.create', ['project_no' => $item->project_no]) }}" class="btn btn-sm btn-primary">
                                View
                            </a>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#studentModal">Edit</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8">No data found</td></tr>
                @endforelse
                </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<style>
/* Responsive table styles */
.table-responsive {
    overflow-x: auto;
}

/* Badge styles for new columns */
.badge {
    font-size: 0.75em;
}

/* Table cell padding adjustment */
.table td {
    padding: 0.5rem;
    vertical-align: middle;
}

/* Action buttons spacing */
.btn-group .btn {
    margin-right: 2px;
}
</style>
@endpush

@push('scripts')
<!-- jQuery and DataTables JS -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
$(document).ready(function() {
    $('#itemsTable').DataTable({
        "pageLength": 10,       // default rows per page
        "lengthMenu": [5, 10, 25, 50, 100],
        // Preserve server-side ordering (id desc). Disable client-side initial ordering.
        "order": [],
        "ordering": true,
    });
});
</script>
@endpush
