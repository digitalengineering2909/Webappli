@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>Wings Management</h4>
                </div>
                <div class="card-body text-center">
                    <div class="mb-4">
                        <i class="fas fa-building fa-3x text-primary mb-3"></i>
                        <h5>Welcome to Wings Management</h5>
                        <p class="text-muted">Manage your organization's wings and departments</p>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                        <a href="{{ route('wings.index') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-list"></i> View All Wings
                        </a>
                        <a href="{{ route('wings.create') }}" class="btn btn-success btn-lg">
                            <i class="fas fa-plus"></i> Create New Wing
                        </a>
                    </div>
                    
                    <div class="mt-4">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6 class="card-title">Quick Stats</h6>
                                        <p class="card-text">
                                            <strong>Total Wings:</strong> {{ \App\Models\Wing::count() }}<br>
                                            <strong>Active Wings:</strong> {{ \App\Models\Wing::where('is_active', true)->count() }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6 class="card-title">Recent Activity</h6>
                                        <p class="card-text">
                                            <strong>Latest Wing:</strong> 
                                            @if(\App\Models\Wing::latest()->first())
                                                {{ \App\Models\Wing::latest()->first()->name }}
                                            @else
                                                No wings created yet
                                            @endif
                                        </p>
                                    </div>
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
