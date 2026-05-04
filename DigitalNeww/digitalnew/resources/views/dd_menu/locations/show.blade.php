@extends('layouts.app')

@section('content')
<div class="container-xl px-4 mt-4">
    <hr class="mt-0 mb-4" />

    <div class="row">
        <div class="col-xl-12">
            <div class="card mb-4">
                <div class="card-header">Location Details</div>
                <div class="card-body">
                    <div class="row gx-3 mb-3">
                        <div class="col-md-6">
                            <label class="small mb-1 fw-bold">Location Name:</label>
                            <p class="form-control-plaintext">{{ $location->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="small mb-1 fw-bold">Description:</label>
                            <p class="form-control-plaintext">{{ $location->description ?? 'N/A' }}</p>
                        </div>
                    </div>
                    <div class="row gx-3 mb-3">
                        <div class="col-md-6">
                            <label class="small mb-1 fw-bold">Created At:</label>
                            <p class="form-control-plaintext">{{ $location->created_at->format('Y-m-d H:i:s') }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="small mb-1 fw-bold">Last Updated:</label>
                            <p class="form-control-plaintext">{{ $location->updated_at->format('Y-m-d H:i:s') }}</p>
                        </div>
                    </div>
                    <div class="row gx-3 mb-3">
                        <div class="col-md-12">
                            <a href="{{ route('locations.edit', $location->id) }}" class="btn btn-primary">
                                <i class="fas fa-edit"></i> Edit Location
                            </a>
                            <a href="{{ route('locations.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back to List
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
