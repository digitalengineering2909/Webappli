@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Salary Runs</h1>
        <a href="{{ route('hr.salary-runs.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> New Salary Run
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('info'))
        <div class="alert alert-info">{{ session('info') }}</div>
    @endif

    <div class="card shadow">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Month</th>
                            <th>Status</th>
                            <th>Employees</th>
                            <th>Total Gross</th>
                            <th>Total Net</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($runs as $run)
                            <tr>
                                <td>{{ $run->run_month->format('F Y') }}</td>
                                <td>
                                    <span class="badge bg-{{ $run->status === 'locked' ? 'success' : ($run->status === 'approved' ? 'info' : 'secondary') }}">
                                        {{ ucfirst($run->status) }}
                                    </span>
                                </td>
                                <td>{{ $run->processed_employees }}/{{ $run->total_employees }}</td>
                                <td>₹ {{ number_format($run->total_gross, 2) }}</td>
                                <td>₹ {{ number_format($run->total_net, 2) }}</td>
                                <td>{{ $run->created_at->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('hr.salary-runs.show', $run) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">No salary runs yet. Create the first one!</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">
            {{ $runs->links() }}
        </div>
    </div>
</div>
@endsection

