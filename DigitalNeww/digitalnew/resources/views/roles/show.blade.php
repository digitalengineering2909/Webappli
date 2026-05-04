@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Role Details: {{ $role->display_name }}</h5>
                    <div>
                        @if(auth()->user()->canAccessMenu('manage_roles'))
                            <a href="{{ route('roles.edit', $role) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Edit Role
                            </a>
                        @endif
                        <a href="{{ route('roles.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Role Information</h6>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Name:</strong></td>
                                    <td><span class="badge bg-primary">{{ $role->name }}</span></td>
                                </tr>
                                <tr>
                                    <td><strong>Display Name:</strong></td>
                                    <td>{{ $role->display_name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Description:</strong></td>
                                    <td>{{ $role->description }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Created:</strong></td>
                                    <td>{{ $role->created_at->format('d M Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Last Updated:</strong></td>
                                    <td>{{ $role->updated_at->format('d M Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6>Users with this Role</h6>
                            @if($allUsers->count() > 0)
                                @foreach($allUsers as $user)
                                    <div class="card mb-2">
                                        <div class="card-body">
                                            <h6 class="card-title">{{ $user->name }}</h6>
                                            <p class="card-text">{{ $user->email }}</p>
                                            <small class="text-muted">Joined: {{ $user->created_at->format('d M Y') }}</small>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i> No users assigned to this role.
                                </div>
                            @endif
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-12">
                            <h6>Role Permissions</h6>
                            @if($role->group_manager_id && in_array($role->group_manager_id, ['1', '2']))
                                <div class="alert alert-danger">
                                    <h6><i class="fas fa-crown"></i> Super Admin Role</h6>
                                    <p class="mb-0">This role has <strong>ALL PERMISSIONS</strong> in the system.</p>
                                    <small>Total permissions: {{ \App\Models\Permission::count() }}</small>
                                </div>
                                
                                <div class="row">
                                    @php
                                        $allPermissions = \App\Models\Permission::all();
                                        $groupedPermissions = $allPermissions->groupBy(function($permission) {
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
                                                        <span class="badge bg-danger me-1 mb-1">{{ $permission->display_name }}</span>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="row">
                                    @php
                                        $groupedPermissions = $role->permissions->groupBy(function($permission) {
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
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
