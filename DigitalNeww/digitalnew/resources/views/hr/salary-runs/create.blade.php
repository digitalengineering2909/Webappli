@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Create Salary Run</h1>
        <a href="{{ route('hr.salary-runs.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to runs
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow">
                <div class="card-body">
                    <form method="POST" action="{{ route('hr.salary-runs.preview') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="run_month" class="form-label">Select Month <span class="text-danger">*</span></label>
                            <input type="month" class="form-control @error('run_month') is-invalid @enderror" id="run_month" name="run_month" value="{{ old('run_month', request('run_month', now()->format('Y-m'))) }}" required>
                            @error('run_month')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">You will be able to review and edit salary calculations before generating the final run.</small>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-eye me-1"></i> View Salary Draft
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

