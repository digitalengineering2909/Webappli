@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>User Hierarchy Details</h4>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <!-- User Information -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">User</label>
                            <p class="form-control-plaintext">
                                <strong>{{ $hierarchy->user->name }}</strong><br>
                                <small class="text-muted">{{ $hierarchy->user->email }}</small>
                            </p>
                        </div>

                        <!-- Location -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Location</label>
                            <p class="form-control-plaintext">
                                <span class="badge bg-info fs-6">{{ $hierarchy->location->name }}</span>
                            </p>
                        </div>

                        <!-- Department -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Department</label>
                            <p class="form-control-plaintext">
                                {{ $hierarchy->newDepartment ? $hierarchy->newDepartment->name : 'Not Assigned' }}
                            </p>
                        </div>

                        <!-- Position Level -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Position Level</label>
                            <p class="form-control-plaintext">
                                @php
                                    $levelColors = [
                                        'project_manager' => 'danger',
                                        'assistant_manager' => 'warning',
                                        'engineering_manager' => 'success',
                                        'hr_manager' => 'primary',
                                        'employee' => 'secondary'
                                    ];
                                @endphp
                                <span class="badge bg-{{ $levelColors[$hierarchy->position_level] ?? 'secondary' }} fs-6">
                                    {{ ucwords(str_replace('_', ' ', $hierarchy->position_level)) }}
                                </span>
                            </p>
                        </div>

                        <!-- Manager -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Manager</label>
                            <p class="form-control-plaintext">
                                @if($hierarchy->manager)
                                    <strong>{{ $hierarchy->manager->name }}</strong><br>
                                    <small class="text-muted">{{ $hierarchy->manager->email }}</small>
                                @else
                                    <span class="text-muted">No Manager Assigned</span>
                                @endif
                            </p>
                        </div>

                        <!-- Status -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Status</label>
                            <p class="form-control-plaintext">
                                <span class="badge bg-{{ $hierarchy->is_active ? 'success' : 'danger' }} fs-6">
                                    {{ $hierarchy->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </p>
                        </div>

                        <!-- Created At -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Created At</label>
                            <p class="form-control-plaintext">
                                {{ $hierarchy->created_at->format('d/m/Y H:i A') }}
                            </p>
                        </div>

                        <!-- Updated At -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Last Updated</label>
                            <p class="form-control-plaintext">
                                {{ $hierarchy->updated_at->format('d/m/Y H:i A') }}
                            </p>
                        </div>
                    </div>

                    <!-- Subordinates Section -->
                    @if($hierarchy->subordinates->count() > 0)
                        <hr>
                        <h5>Subordinates</h5>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Position Level</th>
                                        <th>Department</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($hierarchy->subordinates as $subordinate)
                                        <tr>
                                            <td>{{ $subordinate->user->name }}</td>
                                            <td>
                                                <span class="badge bg-secondary">
                                                    {{ ucwords(str_replace('_', ' ', $subordinate->position_level)) }}
                                                </span>
                                            </td>
                                            <td>{{ $subordinate->newDepartment ? $subordinate->newDepartment->name : 'N/A' }}</td>
                                            <td>
                                                <span class="badge bg-{{ $subordinate->is_active ? 'success' : 'danger' }}">
                                                    {{ $subordinate->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('hierarchy.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Back to Hierarchy
                                </a>
                                <div>
                                    <a href="{{ route('hierarchy.edit', $hierarchy->id) }}" class="btn btn-warning">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form method="POST" action="{{ route('hierarchy.destroy', $hierarchy->id) }}" 
                                          style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this hierarchy record?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
