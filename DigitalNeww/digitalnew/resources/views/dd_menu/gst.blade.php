@extends('layouts.app') {{-- or your layout --}}
@section('content')
<div class="container mt-4">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card mb-4">
        <div class="card-header bg-primary text-white">GST</div>
        <div class="card-body">
            <form action="{{ route('gst.store') }}" method="POST" id="gst_form">
                @csrf
                <div class="row">
                    <div class="col-md-4">
                        <label>GST Percentage</label>
                        <input type="text" class="form-control" name="gst_percentage" id="gst_percentage" required>
                    </div>
                    <div class="col-md-4">
                        <label>Description</label>
                        <input type="text" class="form-control" name="description" id="description" required>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <input type="submit" class="btn btn-primary w-100" id="save-btn" value="Save GST">
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered" id="gstTable">
                <thead>
                    <tr>
                        <th>GST Percentage</th>
                        <th>Description</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($gstData as $item)
                    <tr id="row_{{ $item->id }}">
                        <td><span id="gst_{{ $item->id }}">{{ $item->gst_percentage }}</span></td>
                        <td><span id="desc_{{ $item->id }}">{{ $item->description }}</span></td>
                        <td>{{ $item->created_at->format('d-m-Y') }}</td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary edit-btn" data-id="{{ $item->id }}"><i class="fas fa-edit"></i></button>
                            <a class="btn btn-sm btn-outline-danger" href="{{ route('gst.destroy', $item->id) }}" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></a>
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

    let percentage = $('#gst_percentage').val();
    let desc = $('#description').val();

    $.ajax({
        url: `/gst/update/${currentId}`,
        method: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            gst_percentage: percentage,
            description: desc
        },
        success: function (response) {
            if (response.success) {
                $(`#gst_${currentId}`).html(percentage);
                $(`#desc_${currentId}`).html(desc);
                $('#gst_percentage').val("");
                $('#description').val("");
                $('#save-btn').val("Save GST");
                $('#gst_form').off('submit').attr('action', '{{ route("gst.store") }}').on('submit', function () {
                    return true; // Normal submit to store
                });
            }
        },
        error: function (xhr) {
            alert('Update failed');
            console.error(xhr.responseText);
        }
    });
}


$('.edit-btn').click(function () {
    // console.log('edit-btn clicked',"button clicked");
    currentId = $(this).data('id');
    let percentage = $(`#gst_${currentId}`).text();
    let desc = $(`#desc_${currentId}`).text();
    $('#gst_percentage').val(percentage);
    $('#description').val(desc);
    $('#save-btn').val("Update");

    $('#gst_form').off('submit').on('submit', updateToDatabase);
    $('#gst_form').attr('action', '#');

    $('html, body').animate({ scrollTop: 0 }, 'fast');



    // Allow only numbers in GST input
    $('#gst_percentage').on('input', function () {
        this.value = this.value.replace(/\D/g, '').slice(0, 3);
    });
});
</script>
@endsection
