@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Hierarchy Debug Information</h2>
        <a href="{{ route('hierarchy.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Hierarchy
        </a>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5><i class="fas fa-users"></i> All Users in Hierarchy</h5>
                </div>
                <div class="card-body">
                    @php
                        $allHierarchies = \App\Models\UserHierarchy::with(['user', 'location', 'newDepartment', 'manager'])
                            ->where('is_active', true)
                            ->orderBy('location_id')
                            ->orderBy('position_level')
                            ->get();
                    @endphp
                    
                    @foreach($allHierarchies as $hierarchy)
                        <div class="border p-2 mb-2">
                            <strong>{{ $hierarchy->user->name }}</strong> 
                            <span class="badge bg-{{ $hierarchy->position_level == 'project_manager' ? 'danger' : 'secondary' }}">
                                {{ ucwords(str_replace('_', ' ', $hierarchy->position_level)) }}
                            </span>
                            <br>
                            <small>
                                <strong>Location:</strong> {{ $hierarchy->location->name }}<br>
                                <strong>Department:</strong> {{ $hierarchy->newDepartment ? $hierarchy->newDepartment->name : 'N/A' }}<br>
                                <strong>Manager ID:</strong> {{ $hierarchy->manager_id ?? 'NULL' }}<br>
                                <strong>Manager:</strong> {{ $hierarchy->manager ? $hierarchy->manager->name : 'No Manager' }}<br>
                                <strong>User ID:</strong> {{ $hierarchy->user_id }}
                            </small>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5><i class="fas fa-search"></i> Manager-Employee Relationships</h5>
                </div>
                <div class="card-body">
                    @php
                        $projectManagers = \App\Models\UserHierarchy::with(['user', 'location'])
                            ->where('position_level', 'project_manager')
                            ->where('is_active', true)
                            ->get();
                    @endphp
                    
                    @foreach($projectManagers as $pm)
                        <div class="border p-2 mb-2">
                            <strong class="text-danger">{{ $pm->user->name }}</strong> 
                            <span class="badge bg-danger">Project Manager</span>
                            <br>
                            <small><strong>Location:</strong> {{ $pm->location->name }}</small>
                            <br>
                            <small><strong>User ID:</strong> {{ $pm->user_id }}</small>
                            
                            @php
                                $subordinates = \App\Models\UserHierarchy::with(['user', 'newDepartment'])
                                    ->where('manager_id', $pm->user_id)
                                    ->where('is_active', true)
                                    ->get();
                                    
                                $unassignedInLocation = \App\Models\UserHierarchy::with(['user', 'newDepartment'])
                                    ->where('location_id', $pm->location_id)
                                    ->where('manager_id', null)
                                    ->where('position_level', 'employee')
                                    ->where('is_active', true)
                                    ->get();
                            @endphp
                            
                            <div class="mt-2">
                                <strong class="text-success">Direct Reports ({{ $subordinates->count() }}):</strong>
                                @if($subordinates->count() > 0)
                                    <ul class="list-unstyled ms-3">
                                        @foreach($subordinates as $sub)
                                            <li>
                                                → {{ $sub->user->name }} 
                                                <small class="text-muted">({{ $sub->newDepartment ? $sub->newDepartment->name : 'No Dept' }})</small>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <small class="text-muted">None</small>
                                @endif
                                
                                <strong class="text-warning">Unassigned in Location ({{ $unassignedInLocation->count() }}):</strong>
                                @if($unassignedInLocation->count() > 0)
                                    <ul class="list-unstyled ms-3">
                                        @foreach($unassignedInLocation as $unassigned)
                                            <li>
                                                → {{ $unassigned->user->name }} 
                                                <small class="text-muted">({{ $unassigned->newDepartment ? $unassigned->newDepartment->name : 'No Dept' }})</small>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <small class="text-muted">None</small>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header bg-dark text-white">
            <h5><i class="fas fa-database"></i> Raw Database Query Results</h5>
        </div>
        <div class="card-body">
            <h6>SQL Query for Manager-Employee Relationships:</h6>
            <pre><code>
SELECT 
    h1.user_id as manager_user_id,
    u1.name as manager_name,
    h1.position_level as manager_level,
    h2.user_id as employee_user_id,
    u2.name as employee_name,
    h2.position_level as employee_level,
    h2.manager_id,
    l.name as location_name
FROM user_hierarchies h1
LEFT JOIN user_hierarchies h2 ON h1.user_id = h2.manager_id AND h2.is_active = 1
LEFT JOIN users u1 ON h1.user_id = u1.id
LEFT JOIN users u2 ON h2.user_id = u2.id
LEFT JOIN locations l ON h1.location_id = l.id
WHERE h1.position_level = 'project_manager' 
AND h1.is_active = 1
ORDER BY h1.location_id, h2.user_id;
            </code></pre>
            
            @php
                $rawResults = \DB::select("
                    SELECT 
                        h1.user_id as manager_user_id,
                        u1.name as manager_name,
                        h1.position_level as manager_level,
                        h2.user_id as employee_user_id,
                        u2.name as employee_name,
                        h2.position_level as employee_level,
                        h2.manager_id,
                        l.name as location_name
                    FROM user_hierarchies h1
                    LEFT JOIN user_hierarchies h2 ON h1.user_id = h2.manager_id AND h2.is_active = 1
                    LEFT JOIN users u1 ON h1.user_id = u1.id
                    LEFT JOIN users u2 ON h2.user_id = u2.id
                    LEFT JOIN locations l ON h1.location_id = l.id
                    WHERE h1.position_level = 'project_manager' 
                    AND h1.is_active = 1
                    ORDER BY h1.location_id, h2.user_id
                ");
            @endphp
            
            <div class="table-responsive">
                <table class="table table-sm table-bordered">
                    <thead>
                        <tr>
                            <th>Manager</th>
                            <th>Manager Level</th>
                            <th>Employee</th>
                            <th>Employee Level</th>
                            <th>Manager ID Match</th>
                            <th>Location</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rawResults as $result)
                            <tr>
                                <td>{{ $result->manager_name }}</td>
                                <td>{{ $result->manager_level }}</td>
                                <td>{{ $result->employee_name ?? 'No Employees' }}</td>
                                <td>{{ $result->employee_level ?? '-' }}</td>
                                <td>
                                    @if($result->manager_id)
                                        <span class="badge bg-success">{{ $result->manager_id }}</span>
                                    @else
                                        <span class="badge bg-warning">NULL</span>
                                    @endif
                                </td>
                                <td>{{ $result->location_name }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
