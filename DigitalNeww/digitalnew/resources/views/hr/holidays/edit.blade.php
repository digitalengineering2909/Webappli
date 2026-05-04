@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Holiday</h1>
        <a href="{{ route('hr.holidays.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Holidays
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>There were some problems with your input.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-calendar me-2"></i>Holiday Details
                    </h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('hr.holidays.update', $holiday) }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="holiday_name" class="form-label">Holiday Name <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('holiday_name') is-invalid @enderror" 
                                   id="holiday_name" 
                                   name="holiday_name" 
                                   value="{{ old('holiday_name', $holiday->holiday_name) }}" 
                                   placeholder="e.g., New Year, Independence Day, Diwali"
                                   required>
                            @error('holiday_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" 
                                      name="description" 
                                      rows="4" 
                                      placeholder="Additional details about the holiday (optional)">{{ old('description', $holiday->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-save me-1"></i> Update Holiday
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info">
                        <i class="fas fa-info-circle me-2"></i>Information
                    </h6>
                </div>
                <div class="card-body">
                    <h6>Holiday Information:</h6>
                    <p><strong>Created At:</strong> {{ $holiday->created_at->format('d M Y, h:i A') }}</p>
                    <p><strong>Last Updated:</strong> {{ $holiday->updated_at->format('d M Y, h:i A') }}</p>
                    <div class="alert alert-info mt-3">
                        <strong>Note:</strong> Changing the holiday name here will update it in all calendar entries and employee assignments.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
