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
        <h2>Professional Hierarchy Management</h2>
        <div>
            <a href="{{ route('new-departments.index') }}" class="btn btn-info">
                <i class="fas fa-building"></i> Manage Departments
            </a>
            <a href="{{ route('hierarchy.debug') }}" class="btn btn-warning ms-2">
                <i class="fas fa-bug"></i> Debug Hierarchy
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>User</th>
                            <th>Location</th>
                            <th>Department</th>
                            <th>Position Level</th>
                            <th>Manager</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($hierarchies as $hierarchy)
                            <tr>
                                <td>
                                    <strong>{{ $hierarchy->user->name }}</strong><br>
                                    <small class="text-muted">{{ $hierarchy->user->email }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $hierarchy->location->name }}</span>
                                </td>
                                <td>
                                    {{ $hierarchy->newDepartment ? $hierarchy->newDepartment->name : 'N/A' }}
                                </td>
                                <td>
                                    @php
                                        $levelColors = [
                                            'administrator' => 'dark',
                                            'project_manager' => 'danger',
                                            'assistant_manager' => 'warning',
                                            'engineering_manager' => 'success',
                                            'hr_manager' => 'primary',
                                            'employee' => 'secondary'
                                        ];
                                    @endphp
                                    <span class="badge bg-{{ $levelColors[$hierarchy->position_level] ?? 'secondary' }}">
                                        {{ ucwords(str_replace('_', ' ', $hierarchy->position_level)) }}
                                    </span>
                                </td>
                                <td>
                                    {{ $hierarchy->manager ? $hierarchy->manager->name : 'No Manager' }}
                                </td>
                                <td>
                                    <span class="badge bg-{{ $hierarchy->is_active ? 'success' : 'danger' }}">
                                        {{ $hierarchy->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('hierarchy.show', $hierarchy->id) }}" 
                                           class="btn btn-sm btn-info" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('hierarchy.edit', $hierarchy->id) }}" 
                                           class="btn btn-sm btn-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="{{ route('hierarchy.destroy', $hierarchy->id) }}" 
                                              style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this hierarchy record?')">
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
                                <td colspan="7" class="text-center">No hierarchy records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Professional Hierarchy Tree View -->
    @if($hierarchies->count() > 0)
        <div class="card mt-4">
            <div class="card-header">
                <h5><i class="fas fa-sitemap"></i> Professional Hierarchy Overview</h5>
                <small class="text-muted">Company-wide hierarchy structure</small>
            </div>
            <div class="card-body">
                <!-- Company Administrator (Global) -->
                @php
                    $administrators = $hierarchies->where('position_level', 'administrator');
                @endphp
                
                @if($administrators->count() > 0)
                    <div class="mb-4 border rounded p-3 bg-light">
                        <h6 class="text-dark mb-3">
                            <i class="fas fa-building"></i> Company Head Quarter
                        </h6>
                        
                        @foreach($administrators as $admin)
                            <div class="mb-3">
                                <div class="card border-dark">
                                    <div class="card-header bg-dark text-white">
                                        <strong><i class="fas fa-crown"></i> {{ $admin->user->name }}</strong> 
                                        <span class="badge bg-warning text-dark">Company Administrator</span>
                                        <small class="float-end">Global Access</small>
                                    </div>
                                    <div class="card-body">
                                        <p class="mb-2"><strong>Email:</strong> {{ $admin->user->email }}</p>
                                        <p class="mb-2"><strong>Scope:</strong> All Locations & Departments</p>
                                        <p class="mb-0"><strong>Department:</strong> No Department (Company Head)</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
                
                <!-- Location-wise Hierarchy -->
                @foreach($hierarchyByLocation as $locationId => $locationData)
                    <div class="mb-4 border rounded p-3">
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-map-marker-alt"></i> {{ $locationData['location']->name }}
                        </h6>
                        
                        <!-- Project Managers (Location Heads) -->
                        @foreach($locationData['project_managers'] as $pm)
                            <div class="mb-3">
                                <div class="card border-danger">
                                    <div class="card-header bg-danger text-white">
                                        <strong><i class="fas fa-crown"></i> {{ $pm->user->name }}</strong> 
                                        <span class="badge bg-light text-dark">Project Manager (Location Head)</span>
                                        <small class="float-end">No Department - Direct Location Head</small>
                                    </div>
                                    <div class="card-body">
                                        <p class="mb-2"><strong>Email:</strong> {{ $pm->user->email }}</p>
                                        <p class="mb-2"><strong>Location:</strong> {{ $pm->location->name }}</p>
                                        
                                        @php
                                            // Group employees by department (same as dashboard)
                                            $employees = $locationData['employees']->groupBy(function($emp) {
                                                return $emp->newDepartment ? $emp->newDepartment->name : 'No Department';
                                            });
                                        @endphp
                                        
                                        @if($employees->count() > 0)
                                            <hr>
                                            <h6 class="text-success">Team Members Under This Project Manager:</h6>
                                            <div class="row">
                                                @foreach($employees as $departmentName => $deptEmployees)
                                                    <div class="col-md-6 mb-3">
                                                        <div class="card border-success">
                                                            <div class="card-header bg-success text-white py-2">
                                                                <strong>{{ $departmentName }}</strong>
                                                                <span class="badge bg-light text-dark">{{ $deptEmployees->count() }} members</span>
                                                            </div>
                                                            <div class="card-body py-2">
                                                                @foreach($deptEmployees as $employee)
                                                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                                                        <span>
                                                                            <strong>{{ $employee->user->name }}</strong>
                                                                            <small class="text-muted">({{ ucwords(str_replace('_', ' ', $employee->position_level)) }})</small>
                                                                            @if($employee->manager_id == $pm->user_id)
                                                                                <span class="badge bg-success ms-1">Direct Report</span>
                                                                            @elseif($employee->manager_id === null)
                                                                                <span class="badge bg-warning ms-1">Auto-assigned</span>
                                                                            @endif
                                                                        </span>
                                                                        <span class="badge bg-info">{{ $employee->user->email }}</span>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <p class="text-muted mb-0">No team members assigned yet.</p>
                                            <small class="text-info">
                                                <i class="fas fa-info-circle"></i> 
                                                Employees without managers will be automatically assigned to this Project Manager.
                                            </small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        
                        <!-- HR Managers (if any) -->
                        @foreach($locationData['hr_managers'] as $hr)
                            <div class="mb-3">
                                <div class="card border-primary">
                                    <div class="card-header bg-primary text-white">
                                        <strong><i class="fas fa-users"></i> {{ $hr->user->name }}</strong> 
                                        <span class="badge bg-light text-dark">HR Manager</span>
                                        <small class="float-end">Access to All Locations</small>
                                    </div>
                                    <div class="card-body">
                                        <p class="mb-2"><strong>Email:</strong> {{ $hr->user->email }}</p>
                                        <p class="mb-0"><strong>Department:</strong> {{ $hr->newDepartment ? $hr->newDepartment->name : 'HR Department' }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        
                        <!-- Other Management Positions -->
                        @php
                            $otherPositions = $locationData['assistant_managers']->merge($locationData['engineering_managers']);
                        @endphp
                        
                        @if($otherPositions->count() > 0)
                            <div class="mb-3">
                                <h6 class="text-warning">
                                    <i class="fas fa-user-tie"></i> Other Management Positions
                                </h6>
                                @foreach($otherPositions as $member)
                                    <div class="alert alert-warning mb-2">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong>{{ $member->user->name }}</strong>
                                                <span class="badge bg-warning text-dark">{{ ucwords(str_replace('_', ' ', $member->position_level)) }}</span>
                                            </div>
                                            <small>{{ $member->user->email }}</small>
                                        </div>
                                        <small class="text-muted">
                                            Department: {{ $member->newDepartment ? $member->newDepartment->name : 'No Department' }}
                                        </small>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                        
                        @if($locationData['project_managers']->count() == 0 && $locationData['hr_managers']->count() == 0 && $otherPositions->count() == 0)
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i>
                                No Project Manager or HR Manager assigned to this location yet.
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
