@extends('layouts.app')

@section('content')
<div class="container mt-4">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card mb-4">
        <div class="card-header bg-primary text-white">Add Payment Mode</div>
        <div class="card-body">
            <form method="POST" id="payment_mode_form" action="{{ route('payment_mode.store') }}">
                @csrf
                <div class="row gx-3 mb-3">
                    <div class="col-md-4">
                        <label class="small mb-1">Payment Mode</label>
                        <input class="form-control" name="payment_mode" id="payment_mode" required>
                    </div>
                    <div class="col-md-4">
                        <label class="small mb-1">Description</label>
                        <input class="form-control" name="description" id="description" required>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100" id="save-btn">Save</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Table Section -->
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered" id="datatablesSimple">
                <thead>
                    <tr>
                        <th>Payment Mode</th>
                        <th>Description</th>
                        <th>Created Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($paymentModes as $item)
                    <tr id="row_{{ $item->id }}">
                        <td><span id="payment_mode_{{ $item->id }}">{{ $item->payment_mode }}</span></td>
                        <td><span id="description_{{ $item->id }}">{{ $item->description }}</span></td>
                        <td>{{ $item->created_date }}</td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary edit-btn" data-id="{{ $item->id }}"><i class="fas fa-edit"></i></button>
                            <a class="btn btn-sm btn-outline-danger" href="{{ route('payment_mode.destroy', $item->id) }}" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></a>
                        </td>

                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<!-- Script for Edit Functionality -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    let currentId = null;

    function updateToDatabase(e) {
        e.preventDefault();
        let payment_mode = $('#payment_mode').val();
        let description = $('#description').val();

        $.post(`/payment-mode/update/${currentId}`, {
            _token: '{{ csrf_token() }}',
            payment_mode: payment_mode,
            description: description
        }, function (response) {
            if (response.success) {
                $(`#payment_mode_${currentId}`).text(payment_mode);
                $(`#description_${currentId}`).text(description);
                $('#payment_mode_form')[0].reset();
                $('#save-btn').text('Save').off('click').on('click', null);
                $('#payment_mode_form').attr('action', "{{ route('payment_mode.store') }}");
                currentId = null;
            }
        });
    }

    $(document).ready(function () {
        $('.edit-btn').click(function () {
            currentId = $(this).data('id');
            let mode = $(`#payment_mode_${currentId}`).text();
            let desc = $(`#description_${currentId}`).text();
            $('#payment_mode').val(mode);
            $('#description').val(desc);
            $('#save-btn').text('Update').off('click').on('click', updateToDatabase);
            $('#payment_mode_form').attr('action', '#');
            $('html, body').animate({ scrollTop: 0 }, 'fast');
        });
    });
</script>

@endsection
