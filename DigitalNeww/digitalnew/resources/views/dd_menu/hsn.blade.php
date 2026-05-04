@extends('layouts.app') {{-- use your layout file --}}
@section('content')

<div class="container mt-4">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card mb-4">
        <div class="card-header bg-primary text-white">New HSN Code</div>
        <div class="card-body">
            <form action="{{ route('hsn.store') }}" method="POST" id="hsn_form">
                @csrf
                <div class="row gx-3 mb-3">
                    <div class="col-md-3">
                        <label>HSN Code</label>
                        <input class="form-control" name="hsn_code" id="hsn_code" type="text" placeholder="HSN Code" required>
                    </div>
                    <div class="col-md-3">
                        <label>GST Percentage</label>
                        <select class="form-control" name="gst_percentage" id="gst_percentage" required>
                            <option value="">Select GST %</option>
                            @foreach($gstOptions as $gst)
                                <option value="{{ $gst }}">{{ $gst }}%</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Description</label>
                        <input class="form-control" name="description" id="description" type="text" placeholder="Description" required>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <input type="submit" class="btn btn-primary w-100" id="save-btn" value="Save HSN">
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- HSN Table -->
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered" id="hsnTable">
                <thead>
                    <tr>
                        <th>HSN Code</th>
                        <th>GST %</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($hsnData as $item)
                    <tr id="row_{{ $item->id }}">
                        <td><span id="hsn_{{ $item->id }}">{{ $item->hsn_code }}</span></td>
                        <td><span id="gst_{{ $item->id }}">{{ $item->gst_percentage }}</span></td>
                        <td><span id="desc_{{ $item->id }}">{{ $item->description }}</span></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary edit-btn" data-id="{{ $item->id }}"><i class="fas fa-edit"></i></button>
                            <a class="btn btn-sm btn-outline-danger" href="{{ route('hsn.destroy', $item->id) }}" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></a>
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
let currentId = null;

function updateToDatabase(e) {
    e.preventDefault();
    let hsn = $('#hsn_code').val();
    let gst = $('#gst_percentage').val();
    let desc = $('#description').val();

    $.post(`/hsn/update/${currentId}`, {
        _token: '{{ csrf_token() }}',
        hsn_code: hsn,
        gst_percentage: gst,
        description: desc
    }, function (response) {
        if (response.success) {
            $(`#hsn_${currentId}`).html(hsn);
            $(`#gst_${currentId}`).html(gst);
            $(`#desc_${currentId}`).html(desc);

            $('#hsn_code').val('');
            $('#gst_percentage').val('');
            $('#description').val('');
            $('#save-btn').val('Save HSN').off('click').on('click', () => $('#hsn_form').submit());
            $('#hsn_form').attr('action', '{{ route("hsn.store") }}');
        }
    });
}

$(document).ready(function () {
    $('.edit-btn').click(function () {
        currentId = $(this).data('id');
        $('#hsn_code').val($(`#hsn_${currentId}`).text());
        $('#gst_percentage').val($(`#gst_${currentId}`).text());
        $('#description').val($(`#desc_${currentId}`).text());

        $('#save-btn').val("Update").off('click').on('click', updateToDatabase);
        $('#hsn_form').attr('action', '#');
        $('html, body').animate({ scrollTop: 0 }, 'fast');
    });

    $('#hsn_code').on('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 8);
    });
});
</script>

@endsection
