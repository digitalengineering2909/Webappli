@extends('layouts.app')

@section('content')
<div class="container mt-4">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card mb-4">
        <div class="card-header bg-primary text-white">City</div>
        <div class="card-body">
            <form method="POST" action="{{ route('cities.store') }}" id="city_form">
                @csrf
                <div class="row gx-3 mb-3">
                    <div class="col-md-4">
                        <label class="small mb-1" for="state_id">State</label>
                        <select class="form-select" id="state_id" name="state_id" required>
                            <option value="" selected disabled>Select State</option>
                            @foreach($states as $state)
                                <option value="{{ $state->id }}">{{ $state->state_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="small mb-1" for="city_name">City Name</label>
                        <input class="form-control" name="city_name" id="city_name" type="text" placeholder="City Name" required>
                    </div>
                    <div class="col-md-4">
                        <label class="small mb-1" for="description">Description</label>
                        <input class="form-control" name="description" id="description" type="text" placeholder="Description">
                    </div>
                    <div class="col-md-3 mt-3 ms-auto">
                        <input type="submit" class="btn btn-primary w-100" id="city-save-btn" value="Save">
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered" id="datatablesSimple">
                <thead>
                    <tr>
                        <th>State</th>
                        <th>City</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cities as $city)
                        <tr id="city_row_{{ $city->id }}">
                            <td id="city_state_{{ $city->id }}" data-state-id="{{ $city->state_id }}">{{ $city->state->state_name ?? 'N/A' }}</td>
                            <td id="city_name_{{ $city->id }}">{{ $city->city_name }}</td>
                            <td id="city_description_{{ $city->id }}">{{ $city->description }}</td>
                            <td>
                                <button type="button" class="btn btn-sm btn-info city-edit-btn" data-id="{{ $city->id }}">Edit</button>
                                <a href="{{ route('cities.destroy', $city->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure to delete this city?')">Delete</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    let currentCityId = null;

    function updateCity(event) {
        event.preventDefault();

        const stateId = $('#state_id').val();
        const cityName = $('#city_name').val();
        const description = $('#description').val();

        $.ajax({
            url: `/cities/${currentCityId}`,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                state_id: stateId,
                city_name: cityName,
                description: description
            },
            success: function (response) {
                if (response.success) {
                    const stateText = $('#state_id option:selected').text();
                    $(`#city_state_${currentCityId}`).text(stateText).attr('data-state-id', stateId);
                    $(`#city_name_${currentCityId}`).text(cityName);
                    $(`#city_description_${currentCityId}`).text(description);

                    resetCityForm();
                }
            }
        });
    }

    function resetCityForm() {
        currentCityId = null;
        $('#city_form')[0].reset();
        $('#city-save-btn').val('Save').off('click').on('click', function () {
            $('#city_form').submit();
        });
        $('#city_form').attr('action', '{{ route('cities.store') }}');
    }

    $(document).ready(function () {
        $('.city-edit-btn').on('click', function () {
            const id = $(this).data('id');
            currentCityId = id;

            const stateId = $(`#city_state_${id}`).data('state-id');
            const cityName = $(`#city_name_${id}`).text();
            const description = $(`#city_description_${id}`).text();

            $('#state_id').val(stateId);
            $('#city_name').val(cityName);
            $('#description').val(description);

            $('#city-save-btn').val('Update').off('click').on('click', updateCity);
            $('#city_form').attr('action', '');

            $('html, body').animate({ scrollTop: 0 }, 'fast');
        });
    });
</script>
@endsection

