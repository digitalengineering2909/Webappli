@extends('layouts.app')

@section('content')
<div class="container mt-4">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card mb-4">
        <div class="card-header bg-primary text-white">State</div>
        <div class="card-body">
            <form method="POST" action="{{ route('states.store') }}" id="state_form">
                @csrf
                <div class="row gx-3 mb-3">
                    <div class="col-md-3">
                        <label class="small mb-1" for="state_name">State Name</label>
                        <input class="form-control" name="state_name" id="state_name" type="text" placeholder="State Name" required <input type="text" oninput="this.value = this.value.replace(/[^A-Z ]/g, '');">
                    
                    </div>
                    <div class="col-md-3">
                        <label class="small mb-1" for="state_gst">State GST Code</label>
                        <input class="form-control" name="state_gst" id="state_gst" type="text" placeholder="GST Code" required>
                        <div style="color:red;" id="gst_error"></div>
                    </div>
                    <div class="col-md-3">
                        <label class="small mb-1" for="location">Location</label>
                        <input class="form-control" name="location" id="location" type="text" placeholder="Location" required oninput="capitalizeFirstLetter(this)">
                    </div>
                    <div class="col-md-3">
                        <label class="small mb-1" for="remarks">Remarks</label>
                        <input class="form-control" name="remarks" id="remarks" type="text" placeholder="Remarks" required oninput="capitalizeFirstLetter(this)">
                    </div>
                    <div class="col-md-3 mt-3" style="margin-left: 77%;">
                        <input type="submit" class="btn btn-primary" id="save-btn" value="Save">
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- State Table --}}
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered" id="datatablesSimple">
                <thead>
                    <tr>
                        <th>State Name</th>
                        <th>State GST</th>
                        <th>Location</th>
                        <th>Remarks</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($states as $state)
                        <tr id="row_{{ $state->id }}">
                            <td id="name_{{ $state->id }}">{{ $state->state_name }}</td>
                            <td id="shortname_{{ $state->id }}">{{ $state->state_gst }}</td>
                            <td id="location_{{ $state->id }}">{{ $state->location }}</td>
                            <td id="description_{{ $state->id }}">{{ $state->remarks }}</td>
                            <td>
                                <button type="button" class="btn btn-sm btn-info edit-btn" data-id="{{ $state->id }}">Edit</button>
                                <a href="{{ route('states.destroy', $state->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure to delete this item?')">Delete</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Scripts --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    let currentId = null;

    function updatetodatabase(e) {
        e.preventDefault();
        let name_ = $('#state_name').val();
        let shortname_ = $('#state_gst').val();
        let description_ = $('#remarks').val();
        let location_ = $('#location').val();

        $.ajax({
            url: `/states/${currentId}`,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                state_name: name_,
                state_gst: shortname_,
                remarks: description_,
                location: location_
            },
            success: function(response) {
                if (response.success) {
                    $(`#name_${currentId}`).html(name_);
                    $(`#shortname_${currentId}`).html(shortname_);
                    $(`#description_${currentId}`).html(description_);
                    $(`#location_${currentId}`).html(location_);
                    $('#state_form')[0].reset();
                    $('#save-btn').val("Save").off('click').on('click', function() {
                        $('#state_form').submit();
                    });
                    $('#state_form').attr('action', "{{ route('states.store') }}");
                }
            }
        });
    }

    $(document).ready(function(){
        $('.edit-btn').click(function(){
            let id = $(this).data('id');
            currentId = id;
            let name = $(`#name_${id}`).html();
            let shortname = $(`#shortname_${id}`).html();
            let description = $(`#description_${id}`).html();
            let location = $(`#location_${id}`).html();

            $('#state_name').val(name);
            $('#state_gst').val(shortname);
            $('#remarks').val(description);
            $('#location').val(location);

            $('#save-btn').val("Update").off('click').on('click', updatetodatabase);
            $('#state_form').attr('action', ''); // Prevent default submit
            $('html, body').animate({scrollTop: 0}, 'fast');
        });

        $('#state_gst').on('input', function() {
            let input = $(this).val().trim();
            if (input === "") {
                $('#gst_error').text("");
                return;
            }
            if (/^\d{1,2}$/.test(input)) {
                $('#gst_error').text("");
            } else {
                $('#gst_error').text("Please enter a valid GST code.");
            }
        });
    });

    function capitalizeFirstLetterEachWord(input) {
        let value = input.value;
        let words = value.split(' ');
        for (let i = 0; i < words.length; i++) {
            if (words[i].length > 0) {
                words[i] = words[i][0].toUpperCase() + words[i].substr(1).toLowerCase();
            }
        }
        input.value = words.join(' ');
    }

    function capitalizeFirstLetter(input) {
        let value = input.value;
        if (value.length > 0) {
            input.value = value[0].toUpperCase() + value.slice(1).toLowerCase();
        }
    }
</script>
@endsection
