@extends('layouts.app')

@section('content')
<div class="container-xl px-4 mt-4">
    <hr class="mt-0 mb-4" />

    <div class="row">
        <div class="col-xl-12">
            <div class="card mb-4">
                <div class="card-header">New Group</div>
                <div class="card-body">
                    <form action="{{ route('groups.store') }}" method="POST" id="group_form">
                        @csrf
                        <div class="row gx-3 mb-3">
                            <div class="col-md-3">
                                <label class="small mb-1">Group ID</label>
                                <input type="text" name="group_id" id="group_id" class="form-control" placeholder="Enter Group ID" required value="{{ old('group_id') }}" oninput="this.value = this.value.toUpperCase()">
                            </div>
                            <div class="col-md-3">
                                <label class="small mb-1">Name</label>
                                <input type="text" name="name" id="name" class="form-control" placeholder="Enter Name" required value="{{ old('name') }}">
                            </div>
                            <div class="col-md-4">
                                <label class="small mb-1">Description</label>
                                <input type="text" name="description" id="description" class="form-control" placeholder="Enter Description" value="{{ old('description') }}">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <input type="submit" class="btn btn-primary w-100" id="save-btn" value="Save Group">
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Group List --}}
            <div class="card">
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <table class="table table-bordered text-center">
                        <thead>
                            <tr>
                                <th>Group ID</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Created Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($groups as $group)
                            <tr id="row_{{ $group->id }}">
                                <td><span id="group_id_{{ $group->id }}">{{ $group->group_id }}</span></td>
                                <td><span id="name_{{ $group->id }}">{{ $group->name }}</span></td>
                                <td><span id="description_{{ $group->id }}">{{ $group->description }}</span></td>
                                <td>{{ $group->created_at->format('Y-m-d') }}</td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary edit-btn" data-id="{{ $group->id }}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="{{ route('groups.destroy', $group->id) }}"
                                        class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Are you sure you want to delete this group?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5">No groups found.</td>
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

        let group_id_ = $('#group_id').val();
        let name_ = $('#name').val();
        let description_ = $('#description').val();

        $.ajax({
            url: '/groups/update/' + currentId,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                group_id: group_id_,
                name: name_,
                description: description_
            },
            success: function (response) {
                if (response === true || response.success) {
                    $(`#group_id_${currentId}`).html(group_id_);
                    $(`#name_${currentId}`).html(name_);
                    $(`#description_${currentId}`).html(description_);

                    $('#group_id').val("");
                    $('#name').val("");
                    $('#description').val("");

                    $('#save-btn').val("Save Group").off('click');
                    $('#group_form').attr('action', '{{ route("groups.store") }}');
                }
            }
        });
    }

    $(document).ready(function () {
        $('.edit-btn').click(function () {
            let id = $(this).data('id');
            currentId = id;

            let group_id = $(`#group_id_${id}`).text();
            let name = $(`#name_${id}`).text();
            let description = $(`#description_${id}`).text();

            $('#group_id').val(group_id);
            $('#name').val(name);
            $('#description').val(description);

            $('#save-btn').val("Update").off('click').on('click', updatetodatabase);
            $('#group_form').attr('action', ''); // cancel normal form submission
            $('html, body').animate({ scrollTop: 0 }, 'fast');
        });
    });
</script>
@endsection