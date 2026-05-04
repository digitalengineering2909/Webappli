@extends('layouts.app')

@section('content')
<div class="container mt-4">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Wings Management</h2>
        <a href="{{ route('wings.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New Wing
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Wing Name</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Users Count</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($wings as $wing)
                            <tr>
                                <td>{{ $wing->id }}</td>
                                <td>
                                    <strong>{{ $wing->name }}</strong>
                                </td>
                                <td>
                                    {{ $wing->description ?? 'No description' }}
                                </td>
                                <td>
                                    <span class="badge bg-{{ $wing->is_active ? 'success' : 'danger' }}">
                                        {{ $wing->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $wing->users()->count() }} Users</span>
                                </td>
                                <td>{{ $wing->created_at->format('d/m/Y H:i A') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('wings.show', $wing->id) }}" 
                                           class="btn btn-sm btn-info" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('wings.edit', $wing->id) }}" 
                                           class="btn btn-sm btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="{{ route('wings.toggle-status', $wing->id) }}" 
                                              style="display: inline;">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-{{ $wing->is_active ? 'secondary' : 'success' }}" 
                                                    title="{{ $wing->is_active ? 'Deactivate' : 'Activate' }}">
                                                <i class="fas fa-{{ $wing->is_active ? 'pause' : 'play' }}"></i>
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('wings.destroy', $wing->id) }}" 
                                              style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this wing?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">No wings found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
