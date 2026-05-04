@extends('layouts.app')

@section('content')
<div class="container-xl px-4 mt-4">
    <nav class="nav nav-borders">
        <a class="nav-link active ms-0" href="#">Sub Categories</a>
    </nav>
    <hr class="mt-0 mb-4" />

    <div class="row">
        <div class="col-xl-12">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">New Sub Category</div>
                <div class="card-body">
                    <form action="{{ route('sub_category.store') }}" method="POST" id="subcat_form" enctype="multipart/form-data">
                        @csrf
                        <div class="row gx-3 mb-3">
                            <div class="col-md-3">
                                <label class="small mb-1">Category Name</label>
                                <select class="form-control" name="category_name" id="category_select" required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $name)
                                        <option value="{{ $name }}">{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label class="small mb-1">Sub Category</label>
                                <input class="form-control" name="sub_category" id="sub_category" type="text" placeholder="Sub Category" required />
                            </div>

                            <div class="col-md-3">
                                <label class="small mb-1">Description</label>
                                <input class="form-control" name="description" id="description" type="text" placeholder="Description" required />
                            </div>

                            <div class="col-md-3">
                                <label class="small mb-1">Photo</label>
                                <input class="form-control" name="photo" id="photoInput" type="file" accept="image/*" required />
                                <img id="imagePreview" class="mt-2" style="display:none; object-fit:cover;" />
                            </div>
                        </div>

                        <div class="text-end">
                            <input type="submit" class="btn btn-success" id="save-btn" value="Save Sub Category">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Table Section --}}
    <div class="card mt-4">
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <table class="table table-bordered text-center">
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Category</th>
                        <th>Sub Category</th>
                        <th>Description</th>
                        <th>Created Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($subCategories as $sub)
                        <tr id="row_{{ $sub->id }}">
                            <td>
                                <img src="{{ asset('storage/' . $sub->photo) }}" id="image_{{ $sub->id }}" width="150" height="120" />
                            </td>
                            <td><span id="cat_{{ $sub->id }}">{{ $sub->category_name }}</span></td>
                            <td><span id="subcat_{{ $sub->id }}">{{ $sub->sub_category }}</span></td>
                            <td><span id="desc_{{ $sub->id }}">{{ $sub->description }}</span></td>
                            <td>{{ $sub->created_at->format('Y-m-d') }}</td>
                            <td>
                                <button class="btn btn-sm btn-warning edit-btn" data-id="{{ $sub->id }}">Edit</button>
                                <a href="{{ route('sub_category.delete', $sub->id) }}" class="btn btn-sm btn-danger"
                                   onclick="return confirm('Are you sure you want to delete this item?')">Delete</a>
                            </td>
                        </tr>
                    @endforeach
                    @if($subCategories->isEmpty())
                        <tr><td colspan="6">No records found.</td></tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    let currentId = null;

    // Preview image
    $('#photoInput').change(function () {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                $('#imagePreview').attr('src', e.target.result).css({
                    display: 'block',
                    width: '170px',
                    height: '140px'
                });
            };
            reader.readAsDataURL(file);
        }
    });

    function updatetodatabase(e) {
        e.preventDefault();

        let formData = new FormData();
        formData.append('id', currentId);
        formData.append('category_name', $('#category_select').val());
        formData.append('sub_category', $('#sub_category').val());
        formData.append('description', $('#description').val());
        formData.append('photo', $('#photoInput')[0].files[0]);
        formData.append('_token', '{{ csrf_token() }}');

        $.ajax({
            url: '/sub_category/update/' + currentId,
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                if (response === true) {
                    $('#cat_' + currentId).html($('#category_select').val());
                    $('#subcat_' + currentId).html($('#sub_category').val());
                    $('#desc_' + currentId).html($('#description').val());
                    $('#image_' + currentId).attr('src', $('#imagePreview').attr('src'));

                    $('#sub_category').val('');
                    $('#description').val('');
                    $('#category_select').val('');
                    $('#photoInput').val('');
                    $('#imagePreview').attr('src', '').css({ display: 'none', width: 0, height: 0 });

                    $('#save-btn').val('Save Sub Category');
                    $('#save-btn').unbind('click');
                    $('#subcat_form').attr('action', '{{ route("sub_category.store") }}');
                }
            }
        });
    }

    $('.edit-btn').click(function () {
        currentId = $(this).data('id');

        $('#category_select').val($('#cat_' + currentId).text());
        $('#sub_category').val($('#subcat_' + currentId).text());
        $('#description').val($('#desc_' + currentId).text());
        $('#imagePreview').attr('src', $('#image_' + currentId).attr('src')).css({
            width: '170px',
            height: '140px',
            display: 'block'
        });

        $('#save-btn').val("Update").unbind('click').click(updatetodatabase);
        $('#subcat_form').attr('action', ''); // Prevent default form submit
        $('html, body').animate({ scrollTop: 0 }, 'fast');
    });
</script>
@endsection
