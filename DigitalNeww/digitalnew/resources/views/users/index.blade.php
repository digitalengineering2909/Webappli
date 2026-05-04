@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">User Management</h5>
                    <small class="text-muted">Users are created through HR Employee Management</small>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Current Role</th>
                                    <th>Location</th>
                                    <th>Position Level</th>
                                    <th>Department</th>
                                    <th>Wings</th>
                                    <th>Manager</th>
                                    <th>Permissions</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $user)
                                <tr>
                                    <td>
                                        <strong>{{ $user->name }}</strong>
                                        @if($user->id === auth()->id())
                                            <span class="badge bg-info ms-2">You</span>
                                        @endif
                                    </td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        @php
                                            // Get ALL roles from ALL active assignments
                                            $allRoles = $user->getAllAssignmentRoles();
                                        @endphp
                                        @if($allRoles && $allRoles->count() > 0)
                                            @foreach($allRoles as $role)
                                                <span class="badge bg-primary me-1 mb-1">{{ $role->display_name }}</span>
                                            @endforeach
                                            @if($allRoles->count() > 1)
                                                <br><small class="text-muted">{{ $allRoles->count() }} Active Roles</small>
                                            @endif
                                        @else
                                            @php
                                                $primaryRole = $user->getPrimaryRoleObject();
                                            @endphp
                                            @if($primaryRole)
                                                <span class="badge bg-primary">{{ $primaryRole->display_name }}</span>
                                            @else
                                                <span class="text-muted">No Role</span>
                                            @endif
                                        @endif
                                    </td>
                                    <td>
                                        @if($user->getAssignmentLocation())
                                            <span class="badge bg-info">{{ $user->getAssignmentLocation()->name }}</span>
                                        @elseif($user->location)
                                            <span class="badge bg-info">{{ $user->location->name }}</span>
                                        @else
                                            <span class="text-muted">No Location</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $activeAssignments = $user->getActiveAssignments();
                                        @endphp
                                        @if($activeAssignments && $activeAssignments->count() > 0)
                                            @foreach($activeAssignments as $assignment)
                                                @if($assignment->post)
                                                    <span class="badge bg-info me-1 mb-1">{{ $assignment->post->user }}</span>
                                                @endif
                                            @endforeach
                                            @if($activeAssignments->count() > 1)
                                                <br><small class="text-muted">{{ $activeAssignments->count() }} Posts</small>
                                            @endif
                                        @elseif($user->hierarchy)
                                            @php
                                                $levelColors = [
                                                    'project_manager' => 'danger',
                                                    'assistant_manager' => 'warning',
                                                    'engineering_manager' => 'success',
                                                    'hr_manager' => 'primary',
                                                    'employee' => 'secondary'
                                                ];
                                            @endphp
                                            <span class="badge bg-{{ $levelColors[$user->hierarchy->position_level] ?? 'secondary' }}">
                                                {{ ucwords(str_replace('_', ' ', $user->hierarchy->position_level)) }}
                                            </span>
                                        @else
                                            <span class="text-muted">No Position</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $assignmentDepartments = $user->getAssignmentDepartments();
                                        @endphp
                                        @if($assignmentDepartments && $assignmentDepartments->count() > 0)
                                            @foreach($assignmentDepartments as $department)
                                                <span class="badge bg-secondary me-1">{{ $department->name }}</span>
                                            @endforeach
                                        @elseif($user->hierarchy && $user->hierarchy->newDepartment)
                                            <span class="badge bg-secondary">{{ $user->hierarchy->newDepartment->name }}</span>
                                        @else
                                            <span class="text-muted">No Department</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $assignmentWings = $user->getAssignmentWings();
                                        @endphp
                                        @if($assignmentWings && $assignmentWings->count() > 0)
                                            @foreach($assignmentWings as $wing)
                                                <span class="badge bg-warning me-1">{{ $wing->name }}</span>
                                            @endforeach
                                        @else
                                            <span class="text-muted">No Wings</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $assignmentManagers = $user->getAssignmentManagers();
                                        @endphp
                                        @if($assignmentManagers && $assignmentManagers->count() > 0)
                                            @foreach($assignmentManagers as $manager)
                                                <span class="badge bg-success me-1">{{ $manager->name }}</span>
                                            @endforeach
                                        @elseif($user->hierarchy && $user->hierarchy->manager)
                                            <span class="badge bg-success">{{ $user->hierarchy->manager->name }}</span>
                                        @else
                                            <span class="text-muted">No Manager</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $permissions = $user->getAllPermissions();
                                        @endphp
                                        <span class="badge bg-success">{{ $permissions->count() }} permissions</span>
                                    </td>
                                    <td>{{ $user->created_at->format('d M Y') }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('users.show', $user) }}" class="btn btn-sm btn-outline-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if(auth()->user()->canAccessMenu('manage_users'))
                                                <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-warning">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                @if($user->id !== 1)
                                                    <small class="text-muted">Delete via HR Employee Management</small>
                                                @endif
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
