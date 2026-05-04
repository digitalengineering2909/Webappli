@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Wing Details</h4>
                    <div>
                        <a href="{{ route('wings.edit', $wing->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('wings.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Wing Information</h6>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>ID:</strong></td>
                                    <td>{{ $wing->id }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Name:</strong></td>
                                    <td>{{ $wing->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Description:</strong></td>
                                    <td>{{ $wing->description ?? 'No description' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        <span class="badge bg-{{ $wing->is_active ? 'success' : 'danger' }}">
                                            {{ $wing->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Created At:</strong></td>
                                    <td>{{ $wing->created_at->format('d/m/Y H:i A') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Updated At:</strong></td>
                                    <td>{{ $wing->updated_at->format('d/m/Y H:i A') }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6>Statistics</h6>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Total Users:</strong></td>
                                    <td>
                                        <span class="badge bg-info">{{ $wing->users()->count() }} Users</span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5>Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <form method="POST" action="{{ route('wings.toggle-status', $wing->id) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-{{ $wing->is_active ? 'warning' : 'success' }} w-100">
                                <i class="fas fa-{{ $wing->is_active ? 'pause' : 'play' }}"></i>
                                {{ $wing->is_active ? 'Deactivate' : 'Activate' }} Wing
                            </button>
                        </form>
                        <form method="POST" action="{{ route('wings.destroy', $wing->id) }}" 
                              onsubmit="return confirm('Are you sure you want to delete this wing?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="fas fa-trash"></i> Delete Wing
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($wing->users()->count() > 0)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5>Assigned Users</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>User ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Assigned At</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($wing->users() as $user)
                                    <tr>
                                        <td>{{ $user->id }}</td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->created_at->format('d/m/Y H:i A') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5>Assigned Users</h5>
                </div>
                <div class="card-body text-center">
                    <p class="text-muted">No users assigned to this wing yet.</p>
                    <small class="text-muted">User assignment functionality will be implemented based on your business requirements.</small>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
