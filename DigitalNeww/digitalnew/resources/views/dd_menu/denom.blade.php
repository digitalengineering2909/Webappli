@extends('layouts.app') {{-- Adjust to your layout --}}

@section('content')
<div class="container-xl px-4 mt-4">
    <form action="{{ route('denoms.store') }}" method="POST" id="denom_form">
        @csrf
        <div class="row gx-3 mb-3">
            <div class="col-md-3">
                <label class="small mb-1" for="firstName">Denom name</label>
                <input class="form-control" oninput="this.value = this.value.toUpperCase()" name="denom_name" id="firstName" type="text" placeholder="Denom name" required />
            </div>
            <div class="col-md-3">
                <label class="small mb-1" for="shortName">Denom short name</label>
                <input class="form-control" oninput="this.value = this.value.toUpperCase()" name="denom_shortname" id="shortName" type="text" placeholder="Denom short name" required />
            </div>
            <div class="col-md-3">
                <label class="small mb-1" for="description">Denom Description</label>
                <input class="form-control" name="denom_description" id="description" oninput="capitalizeFirstLetter(this)" type="text" placeholder="Description" required />
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <input style="width: 80%;" type="submit" class="btn btn-primary" id="save-btn" value="Save Denom">
            </div>
        </div>
    </form>

    <div class="card">
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <table id="datatablesSimple" class="table">
                <thead>
                    <tr>
                        <th>Denom Name</th>
                        <th>Short Name</th>
                        <th>Description</th>
                        <th>Created Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($denoms as $denom)
                    <tr id="row_{{ $denom->id }}">
                        <td><span id="name_{{ $denom->id }}">{{ $denom->denom_name }}</span></td>
                        <td><span id="shortname_{{ $denom->id }}">{{ $denom->denom_shortname }}</span></td>
                        <td><span id="description_{{ $denom->id }}">{{ $denom->description }}</span></td>
                        <td>{{ $denom->created_date }}</td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary edit-btn" data-id="{{ $denom->id }}"><i class="fas fa-edit"></i></button>
                            <a class="btn btn-sm btn-outline-danger" href="{{ route('denoms.destroy', $denom->id) }}" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let currentId = null;

    function updatetodatabase(e) {
        e.preventDefault();
        let name_ = $('#firstName').val();
        let shortname_ = $('#shortName').val();
        let description_ = $('#description').val();

        $.ajax({
            url: "{{ route('denoms.update') }}",
            type: 'post',
            data: {
                _token: '{{ csrf_token() }}',
                id: currentId,
                name: name_,
                shortname: shortname_,
                description: description_
            },
            success: function() {
                $(`#name_${currentId}`).text(name_);
                $(`#shortname_${currentId}`).text(shortname_);
                $(`#description_${currentId}`).text(description_);
                $('#firstName, #shortName, #description').val('');
                $('#save-btn').val('Save Denom').off('click');
                $('#denom_form').attr('action', "{{ route('denoms.store') }}");
            }
        });
    }

    $(document).ready(function(){
        $('.edit-btn').click(function(){
            currentId = $(this).data('id');
            $('#firstName').val($(`#name_${currentId}`).text());
            $('#shortName').val($(`#shortname_${currentId}`).text());
            $('#description').val($(`#description_${currentId}`).text());
            $('#save-btn').val('Update').off('click').on('click', updatetodatabase);
            $('#denom_form').attr('action', '#');
            $('html, body').animate({ scrollTop: 0 }, 'fast');
        });
    });

    function capitalizeFirstLetter(input) {
        let value = input.value;
        if (value.length > 0) {
            value = value.charAt(0).toUpperCase() + value.slice(1).toLowerCase();
        }
        input.value = value;
    }
</script>
@endpush
