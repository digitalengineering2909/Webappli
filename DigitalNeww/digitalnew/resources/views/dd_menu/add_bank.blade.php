@extends('layouts.app')

@section('content')
<div class="container-xl px-4 mt-4">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card mb-4">
        <div class="card-header bg-primary text-white">Add New Bank</div>
        <div class="card-body">
            <form action="{{ route('add_bank.store') }}" method="POST" id="bank_form">
                @csrf
                <div class="row gx-3 mb-3">
                    <div class="col-md-4">
                        <label class="small mb-1">Bank Name</label>
                        <input type="text" name="bank_name" id="bank_name" class="form-control" oninput="this.value = this.value.toUpperCase()" required>
                    </div>
                    <div class="col-md-4">
                        <label class="small mb-1">Description</label>
                        <input type="text" name="description" id="description" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="small mb-1 d-block">&nbsp;</label>
                        <input type="submit" class="btn btn-primary" id="save-btn" value="Save">
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if(count($banks) > 0)
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped" id="datatablesSimple">
                <thead>
                    <tr>
                        <th>Bank Name</th>
                        <th>Description</th>
                        <th>Created Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($banks as $bank)
                    <tr id="row_{{ $bank->id }}">
                        <td><span id="name_{{ $bank->id }}">{{ $bank->bank_name }}</span></td>
                        <td><span id="description_{{ $bank->id }}">{{ $bank->description }}</span></td>
                        <td><span id="created_date_{{ $bank->id }}">{{ $bank->created_date }}</span></td>
                        <td>
                            <button class="btn btn-sm btn-warning edit-btn" data-id="{{ $bank->id }}">Edit</button>
                            <a href="{{ route('add_bank.destroy', $bank->id) }}" onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    let currentId = null;

    function updateToDatabase(e) {
        e.preventDefault();

        let name = $('#bank_name').val();
        let description = $('#description').val();

        $.ajax({
            url: `/add-bank/${currentId}`,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                bank_name: name,
                description: description
            },
            success: function(response) {
                if (response.success) {
                    $(`#name_${currentId}`).html(name);
                    $(`#description_${currentId}`).html(description);
                    $('#bank_form')[0].reset();
                    $('#save-btn').val("Save").unbind('click');
                    $('#bank_form').attr('action', '{{ route("add_bank.store") }}');
                }
            }
        });
    }

    $(document).ready(function() {
        $('.edit-btn').click(function() {
            let id = $(this).data('id');
            currentId = id;

            let name = $(`#name_${id}`).text();
            let description = $(`#description_${id}`).text();

            $('#bank_name').val(name);
            $('#description').val(description);
            $('#save-btn').val("Update");
            $('#save-btn').unbind('click').click(updateToDatabase);
            $('html, body').animate({ scrollTop: 0 }, 'fast');
        });
    });
</script>
@endsection
