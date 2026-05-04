@extends('layouts.app')

@section('content')
<div class="container-xl px-4 mt-4">
    <hr class="mt-0 mb-4" />

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-map-marker-alt me-2"></i>Sub Location Management
            </h1>
            <p class="text-muted">Create and manage sub locations for each location</p>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-8">
            <!-- Add/Edit Sub Location Form -->
            <div class="card mb-4" style="width:150%;">
                <div class="card-header">
                    <i class="fas fa-plus-circle me-2"></i>Add Sub Location
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Validation Errors:</strong>
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form id="subLocationForm" method="POST" action="{{ route('sub-location.store') }}">
                        @csrf
                        <input type="hidden" name="id" id="edit_id">
                        <div class="row gx-3 mb-3">
                            <div class="col-md-4">
                                <label class="small mb-1" for="location_id">Select Location <span class="text-danger">*</span></label>
                                <select class="form-control" name="location_id" id="location_id" required>
                                    <option value="">Select Location</option>
                                    @foreach($locations as $location)
                                        <option value="{{ $location->id }}">{{ $location->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="small mb-1" for="name">Sub Location Name <span class="text-danger">*</span></label>
                                <input class="form-control" name="name" id="name" type="text" placeholder="Enter sub location name" required />
                            </div>
                            <div class="col-md-4">
                                <label class="small mb-1" for="description">Description</label>
                                <input class="form-control" name="description" id="description" type="text" placeholder="Enter description" />
                            </div>
                        </div>
                        <div class="row gx-3 mb-3">
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary" id="save-btn">
                                    <i class="fas fa-save me-1"></i>Add Sub Location
                                </button>
                                <button type="button" class="btn btn-secondary" id="cancel-btn" style="display:none;" onclick="resetForm()">
                                    <i class="fas fa-times me-1"></i>Cancel
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sub Location List -->
        <div class="container-fluid px-4">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-list me-2"></i>Sub Locations List
                </div>
                <div class="card-body">
                    @if($subLocations->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover" id="datatablesSimple">
                                <thead class="table-light">
                                    <tr>
                                        <th>Location</th>
                                        <th>Sub Location Name</th>
                                        <th>Description</th>
                                        <th>Created Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($subLocations as $subLocation)
                                    <tr id="row_{{ $subLocation->id }}">
                                        <td><strong>{{ $subLocation->location->name }}</strong></td>
                                        <td><span id="name_{{ $subLocation->id }}">{{ $subLocation->name }}</span></td>
                                        <td><span id="desc_{{ $subLocation->id }}">{{ $subLocation->description ?? 'N/A' }}</span></td>
                                        <td>{{ $subLocation->created_at->format('d-m-Y') }}</td>
                                        <td>
                                            <button class="btn btn-outline-primary btn-sm edit-btn" data-id="{{ $subLocation->id }}" data-location-id="{{ $subLocation->location_id }}">
                                                <i class="fas fa-edit me-1"></i>Edit
                                            </button>
                                            <form action="{{ route('sub-location.destroy', $subLocation->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this sub location?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                                    <i class="fas fa-trash me-1"></i>Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>No sub locations found. Please add a sub location.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for Edit and Form Prefill -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            let id = this.dataset.id;
            let locationId = this.dataset.locationId;
            let name = document.getElementById(`name_${id}`).innerText;
            let desc = document.getElementById(`desc_${id}`).innerText;

            document.getElementById('edit_id').value = id;
            document.getElementById('location_id').value = locationId;
            document.getElementById('name').value = name;
            document.getElementById('description').value = desc === 'N/A' ? '' : desc;
            document.getElementById('save-btn').innerHTML = '<i class="fas fa-save me-1"></i>Update Sub Location';
            document.getElementById('cancel-btn').style.display = 'inline-block';
            document.getElementById('subLocationForm').action = "{{ route('sub-location.update') }}";
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    });
});

function resetForm() {
    document.getElementById('edit_id').value = '';
    document.getElementById('location_id').value = '';
    document.getElementById('name').value = '';
    document.getElementById('description').value = '';
    document.getElementById('save-btn').innerHTML = '<i class="fas fa-save me-1"></i>Add Sub Location';
    document.getElementById('cancel-btn').style.display = 'none';
    document.getElementById('subLocationForm').action = "{{ route('sub-location.store') }}";
}
</script>
@endsection

