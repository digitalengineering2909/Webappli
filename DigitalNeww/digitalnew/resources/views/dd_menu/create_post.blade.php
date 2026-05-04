@extends('layouts.app')

@section('content')
<div class="container-xl px-4 mt-4">
    <hr class="mt-0 mb-4" />

    <div class="row">
        <div class="col-xl-12">
            <div class="card mb-4">
                <div class="card-header">Create New Post</div>
                <div class="card-body">
                    <form action="{{ route('create_post.store') }}" method="POST" id="post_form">
                        @csrf
                        <div class="row gx-3 mb-3">
                            <div class="col-md-2">
                                <label class="small mb-1">Select Group <span class="text-danger">*</span></label>
                                <select name="group_id" id="group_id" class="form-control" required>
                                    <option value="">Select Group</option>
                                    @foreach($groups as $group)
                                        <option value="{{ $group->group_id }}" {{ old('group_id') == $group->group_id ? 'selected' : '' }}>
                                            {{ $group->name }} ({{ $group->group_id }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="small mb-1">Select Wing <span class="text-danger">*</span></label>
                                <select name="wing_id" id="wing_id" class="form-control" required>
                                    <option value="">Select Wing</option>
                                    @foreach($wings as $wing)
                                        <option value="{{ $wing->id }}" {{ old('wing_id') == $wing->id ? 'selected' : '' }}>
                                            {{ $wing->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="small mb-1">Select Department <span class="text-danger">*</span></label>
                                <select name="department_id" id="department_id" class="form-control" required>
                                    <option value="">Select Department</option>
                                    @foreach($departments as $department)
                                        <option value="{{ $department->id }}" {{ old('department_id') == $department->id ? 'selected' : '' }}>
                                            {{ $department->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="small mb-1">Post Title <span class="text-danger">*</span></label>
                                <input type="text" name="user" id="user" class="form-control" placeholder="Enter Post Title" required value="{{ old('user') }}">
                            </div>
                            <div class="col-md-2">
                                <label class="small mb-1">Description</label>
                                <input type="text" name="description" id="description" class="form-control" placeholder="Enter Description" value="{{ old('description') }}">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <input type="submit" class="btn btn-primary w-100" id="save-btn" value="Save Post">
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Post List --}}
            <div class="card">
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <table class="table table-bordered text-center">
                        <thead>
                            <tr>
                                <th>Group ID</th>
                                <th>Group Name</th>
                                <th>Wing</th>
                                <th>Department</th>
                                <th>Post Title</th>
                                <th>Description</th>
                                <th>Created Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($posts as $post)
                            <tr id="row_{{ $post->id }}">
                                <td><span id="group_id_{{ $post->id }}">{{ $post->group_id }}</span></td>
                                <td><span id="group_name_{{ $post->id }}">{{ $post->group->name ?? 'N/A' }}</span></td>
                                <td>
                                    <span id="wing_id_{{ $post->id }}" style="display:none;">{{ $post->wing_id }}</span>
                                    <span id="wing_name_{{ $post->id }}">{{ $post->wing->name ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    <span id="department_id_{{ $post->id }}" style="display:none;">{{ $post->department_id }}</span>
                                    <span id="department_name_{{ $post->id }}">{{ $post->department->name ?? 'N/A' }}</span>
                                </td>
                                <td><span id="user_{{ $post->id }}">{{ $post->user }}</span></td>
                                <td><span id="description_{{ $post->id }}">{{ $post->description }}</span></td>
                                <td>{{ $post->created_at->format('Y-m-d') }}</td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary edit-btn" data-id="{{ $post->id }}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="{{ route('create_post.destroy', $post->id) }}"
                                        class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Are you sure you want to delete this post?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8">No posts found.</td>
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
        let wing_id_ = $('#wing_id').val();
        let department_id_ = $('#department_id').val();
        let user_ = $('#user').val();
        let description_ = $('#description').val();

        $.ajax({
            url: '/create_post/update/' + currentId,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                group_id: group_id_,
                wing_id: wing_id_,
                department_id: department_id_,
                user: user_,
                description: description_
            },
            success: function (response) {
                if (response === true || response.success) {
                    $(`#group_id_${currentId}`).html(group_id_);
                    $(`#wing_id_${currentId}`).html(wing_id_);
                    $(`#department_id_${currentId}`).html(department_id_);
                    $(`#user_${currentId}`).html(user_);
                    $(`#description_${currentId}`).html(description_);
                    
                    // Update group name display
                    let selectedGroupName = $('#group_id option:selected').text().split(' (')[0];
                    $(`#group_name_${currentId}`).html(selectedGroupName);
                    
                    // Update wing name display
                    let selectedWingName = $('#wing_id option:selected').text();
                    $(`#wing_name_${currentId}`).html(selectedWingName);
                    
                    // Update department name display
                    let selectedDepartmentName = $('#department_id option:selected').text();
                    $(`#department_name_${currentId}`).html(selectedDepartmentName);

                    $('#group_id').val("");
                    $('#wing_id').val("");
                    $('#department_id').val("");
                    $('#user').val("");
                    $('#description').val("");

                    $('#save-btn').val("Save Post").off('click');
                    $('#post_form').attr('action', '{{ route("create_post.store") }}');
                }
            }
        });
    }

    $(document).ready(function () {
        $('.edit-btn').click(function () {
            let id = $(this).data('id');
            currentId = id;

            let group_id = $(`#group_id_${id}`).text();
            let wing_id = $(`#wing_id_${id}`).text();
            let department_id = $(`#department_id_${id}`).text();
            let user = $(`#user_${id}`).text();
            let description = $(`#description_${id}`).text();

            $('#group_id').val(group_id);
            $('#wing_id').val(wing_id);
            $('#department_id').val(department_id);
            $('#user').val(user);
            $('#description').val(description);

            $('#save-btn').val("Update").off('click').on('click', updatetodatabase);
            $('#post_form').attr('action', ''); // cancel normal form submission
            $('html, body').animate({ scrollTop: 0 }, 'fast');
        });
    });
</script>
@endsection
