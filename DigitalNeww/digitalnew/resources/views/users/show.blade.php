@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">User Details: {{ $user->name }}</h5>
                    <div>
                        @if(auth()->user()->canAccessMenu('manage_users'))
                            <a href="{{ route('users.edit', $user) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Edit User
                            </a>
                        @endif
                        <a href="{{ route('users.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Basic Information</h6>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Name:</strong></td>
                                    <td>{{ $user->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Email:</strong></td>
                                    <td>{{ $user->email }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Created:</strong></td>
                                    <td>{{ $user->created_at->format('d M Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Last Updated:</strong></td>
                                    <td>{{ $user->updated_at->format('d M Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6>Active Assignments & Roles</h6>
                            @php
                                $activeAssignments = $user->getActiveAssignments();
                            @endphp
                            @if($activeAssignments && $activeAssignments->count() > 0)
                                @foreach($activeAssignments as $assignment)
                                    @php
                                        $role = \App\Models\Role::where('group_manager_id', $assignment->group_id)->first();
                                    @endphp
                                    <div class="card mb-2">
                                        <div class="card-body">
                                            <h6 class="card-title">
                                                <span class="badge bg-primary">{{ $role ? $role->display_name : 'No Role' }}</span>
                                                @if($activeAssignments->count() > 1)
                                                    <span class="badge bg-info">Assignment #{{ $loop->iteration }}</span>
                                                @endif
                                            </h6>
                                            <p class="card-text mb-1">
                                                <strong>Group:</strong> {{ $assignment->group->name ?? 'N/A' }}<br>
                                                <strong>Post:</strong> {{ $assignment->post->user ?? 'N/A' }}<br>
                                                <strong>Location:</strong> {{ $assignment->location->name ?? 'N/A' }}<br>
                                                <strong>Wing:</strong> {{ $assignment->post->wing->name ?? 'N/A' }}<br>
                                                <strong>Department:</strong> {{ $assignment->post->department->name ?? 'N/A' }}<br>
                                                <small class="text-muted">Assigned on: {{ $assignment->created_at->format('d M Y') }}</small>
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                                @if($activeAssignments->count() > 1)
                                    <div class="alert alert-info mt-2">
                                        <i class="fas fa-info-circle"></i> This employee has <strong>{{ $activeAssignments->count() }} active assignments</strong> with combined permissions from all roles.
                                    </div>
                                @endif
                            @else
                                @foreach($user->roles as $role)
                                    <div class="card mb-2">
                                        <div class="card-body">
                                            <h6 class="card-title">
                                                <span class="badge bg-primary">{{ $role->display_name }}</span>
                                            </h6>
                                            <p class="card-text">{{ $role->description }}</p>
                                        </div>
                                    </div>
                                @endforeach
                                @if($user->roles->count() == 0)
                                    <p class="text-muted">No active assignments or roles</p>
                                @endif
                            @endif
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-12">
                            <h6>User Permissions</h6>
                            <div class="row">
                                @php
                                    $permissions = $user->getAllPermissions();
                                    $groupedPermissions = $permissions->groupBy(function($permission) {
                                        $parts = explode('_', $permission->name);
                                        return $parts[0];
                                    });
                                @endphp
                                
                                @foreach($groupedPermissions as $group => $groupPermissions)
                                    <div class="col-md-4 mb-3">
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="mb-0 text-capitalize">{{ $group }}</h6>
                                            </div>
                                            <div class="card-body">
                                                @foreach($groupPermissions as $permission)
                                                    <span class="badge bg-success me-1 mb-1">{{ $permission->display_name }}</span>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
