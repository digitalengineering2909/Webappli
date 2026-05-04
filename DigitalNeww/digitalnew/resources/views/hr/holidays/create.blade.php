@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Add Holiday</h1>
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
                    <form method="POST" action="{{ route('hr.holidays.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="holiday_name" class="form-label">Holiday Name <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('holiday_name') is-invalid @enderror" 
                                   id="holiday_name" 
                                   name="holiday_name" 
                                   value="{{ old('holiday_name') }}" 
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
                                      placeholder="Additional details about the holiday (optional)">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-save me-1"></i> Create Holiday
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
                    <h6>How to add a holiday:</h6>
                    <ol>
                        <li>Enter a clear holiday name</li>
                        <li>Add optional description if needed</li>
                        <li>After creating, you can assign this holiday to specific years with dates in the Holiday Calendar page</li>
                    </ol>
                    <div class="alert alert-info mt-3">
                        <strong>Note:</strong> This is the master list of holidays. After creating holidays here, go to "Holiday Calendar" to assign dates for each year and mark them as mandatory.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
