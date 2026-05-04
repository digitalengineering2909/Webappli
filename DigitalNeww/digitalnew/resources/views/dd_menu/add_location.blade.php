@extends('layouts.app')

@section('content')
<div class="container-xl px-4 mt-4">
    <hr class="mt-0 mb-4" />

    <div class="row">
        <div class="col-xl-12">
            <div class="card mb-4">
                <div class="card-header">New Location</div>
                <div class="card-body">
                    <form action="{{ route('locations.store') }}" method="POST" id="location_form">
                        @csrf
                        <div class="row gx-3 mb-3">
                            <div class="col-md-6">
                                <label class="small mb-1">Location Name</label>
                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" 
                                       placeholder="Location name" required value="{{ old('name') }}">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="small mb-1">Description</label>
                                <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" 
                                          placeholder="Location description" rows="3">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="row gx-3 mb-3">
                            <div class="col-md-12">
                                <input type="submit" class="btn btn-primary" id="save-btn" value="Save Location">
                                <a href="{{ route('locations.index') }}" class="btn btn-secondary">Back to List</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Location List --}}
            <div class="card">
                <div class="card-header">Location List</div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <table class="table table-bordered text-center">
                        <thead>
                            <tr>
                                <th>Location Name</th>
                                <th>Description</th>
                                <th>Created Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($locations ?? [] as $location)
                            <tr id="row_{{ $location->id }}">
                                <td><span id="name_{{ $location->id }}">{{ $location->name }}</span></td>
                                <td><span id="description_{{ $location->id }}">{{ $location->description ?? 'N/A' }}</span></td>
                                <td>{{ $location->created_at->format('Y-m-d H:i:s') }}</td>
                                <td>
                                    <a href="{{ route('locations.edit', $location->id) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('locations.destroy', $location->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                onclick="return confirm('Are you sure you want to delete this location?')">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4">No locations found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let currentId = null;

    function updatetodatabase(e) {
        e.preventDefault();

        let name_ = $('#name').val();
        let description_ = $('#description').val();

        $.ajax({
            url: '/locations/' + currentId,
            type: 'POST',
            data: {
                _method: 'PUT',
                name: name_,
                description: description_,
                _token: '{{ csrf_token() }}'
            },
            success: function (response) {
                if (response === true || response.success) {
                    $(`#name_${currentId}`).html(name_);
                    $(`#description_${currentId}`).html(description_);

                    $('#name').val("");
                    $('#description').val("");

                    $('#save-btn').val("Save Location").off('click');
                    $('#location_form').attr('action', '{{ route("locations.store") }}');
                }
            }
        });
    }

    $(document).ready(function () {
        $('.edit-btn').click(function () {
            let id = $(this).data('id');
            currentId = id;

            let name = $(`#name_${id}`).text();
            let desc = $(`#description_${id}`).text();

            $('#name').val(name);
            $('#description').val(desc);

            $('#save-btn').val("Update").off('click').on('click', updatetodatabase);
            $('#location_form').attr('action', '');
            $('html, body').animate({ scrollTop: 0 }, 'fast');
        });
    });
</script>
@endsection
