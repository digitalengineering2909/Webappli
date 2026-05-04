@extends('layouts.app')

@section('content')
<div class="container mt-4">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <form method="POST" action="{{ route('expenses.store') }}" id="myForm">
                @csrf
                <label>
                    <input type="radio" name="type" value="direct" {{ $type == 'direct' ? 'checked' : '' }} onclick="showInput(this)"> Direct Expense
                </label>
                <label class="ms-3">
                    <input type="radio" name="type" value="indirect" {{ $type == 'indirect' ? 'checked' : '' }} onclick="showInput(this)"> Indirect Expense
                </label>
        </div>
        <div class="card-body">
            <div class="row gx-3 mb-3">
                <div class="col-md-4">
                    <label class="small mb-1" for="expense_type">Expense Name</label>
                    <input class="form-control" name="expense_type" id="expense_type" type="text" placeholder="Expense Name" required />
                </div>
                <div class="col-md-4">
                    <label class="small mb-1" for="description">Description</label>
                    <input class="form-control" name="description" id="description" type="text" placeholder="Description" required />
                </div>
                <div class="col-md-4 mt-4">
                    <input style="width: 80%;" type="submit" class="btn btn-primary" id="save-btn" value="Save">
                </div>
            </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table" id="datatablesSimple">
                <thead>
                    <tr>
                        <th>Expense Name</th>
                        <th>Description</th>
                        <th>Created Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($expenses as $expense)
                        <tr id="row_{{ $expense->id }}">
                            <td id="name_{{ $expense->id }}">{{ $expense->expense_type }}</td>
                            <td id="desc_{{ $expense->id }}">{{ $expense->description }}</td>
                            <td>{{ $expense->created_date }}</td>
                            <td>
                                <button type="button" class="btn btn-sm btn-info edit-btn" data-id="{{ $expense->id }}">Edit</button>
                                <a href="{{ route('expenses.destroy', $expense->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Delete this expense?')">Delete</a>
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

    function showInput(e) {
        window.location.href = `{{ url('/expenses') }}?type=${e.value}`;
    }

    function updatetodatabase(e) {
        e.preventDefault();

        let name = $('#expense_type').val();
        let description = $('#description').val();

        $.ajax({
            url: `/expenses/${currentId}`,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                expense_type: name,
                description: description,
            },
            success: function(response) {
                if (response.success) {
                    $(`#name_${currentId}`).text(name);
                    $(`#desc_${currentId}`).text(description);
                    $('#expense_type').val('');
                    $('#description').val('');
                    $('#save-btn').val('Save').off('click');
                    $('#myForm').attr('action', '{{ route("expenses.store") }}');
                }
            }
        });
    }

    $(document).ready(function(){
        $('.edit-btn').click(function(){
            let id = $(this).data('id');
            currentId = id;
            $('#expense_type').val($(`#name_${id}`).text());
            $('#description').val($(`#desc_${id}`).text());
            $('#save-btn').val('Update').off('click').on('click', updatetodatabase);
            $('#myForm').attr('action', '');
            $('html, body').animate({ scrollTop: 0 }, 'fast');
        });

        $('#myForm').on('submit', function(e) {
            if (!$("input[name='type']:checked").val()) {
                alert("Please select an expense type.");
                e.preventDefault();
            }
        });

        $('#expense_type').on('input', function () {
            let val = $(this).val();
            if (val) {
                $(this).val(val.charAt(0).toUpperCase() + val.slice(1));
            }
        });
    });
</script>
@endsection
