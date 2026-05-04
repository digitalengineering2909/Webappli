@extends('layouts.app')

@section('content')
<div class="container-xl px-4 mt-4">
    <!-- <nav class="nav nav-borders">
        <a class="nav-link active ms-0" href="#">Categories</a>
    </nav> -->
    <hr class="mt-0 mb-4" />

    <div class="row">
        <div class="col-xl-12">
            <div class="card mb-4">
                <div class="card-header">New Category</div>
                <div class="card-body">
                    <form action="{{ route('add_category.store') }}" method="POST" id="category_form" enctype="multipart/form-data">
                        @csrf
                        <div class="row gx-3 mb-3">
                            <div class="col-md-3">
                                <label class="small mb-1">Category Name</label>
                                <input type="text" name="category_name" id="category" class="form-control" placeholder="Category name" required value="{{ old('category_name') }}" oninput="this.value = this.value.toUpperCase()">
                            </div>
                            <div class="col-md-3">
                                <label class="small mb-1">Description</label>
                                <input type="text" name="description" id="description" class="form-control" placeholder="Description" required value="{{ old('description') }}">
                            </div>
                            <div class="col-md-3">
                                <label class="small mb-1">Photo</label>
                                <input type="file" name="photo" id="photoInput" class="form-control" accept="image/png,image/jpeg" />
                                <img id="imagePreview" class="mt-2" style="display:none; width: 170px; height: 140px; object-fit: cover;" />
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <input type="submit" class="btn btn-primary w-100" id="save-btn" value="Save Category">
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Category List --}}
            <div class="card">
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <table class="table table-bordered text-center">
                        <thead>
                            <tr>
                                <th>Photo</th>
                                <th>Category Name</th>
                                <th>Description</th>
                                <th>Created Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $category)
                            <tr id="row_{{ $category->id }}">
                                <td>
                                    <img src="{{ asset('storage/' . $category->photo) }}" id="image_{{ $category->id }}" width="150" height="120" />
                                </td>
                                <td><span id="category_{{ $category->id }}">{{ $category->category_name }}</span></td>
                                <td><span id="description_{{ $category->id }}">{{ $category->description }}</span></td>
                                <td>{{ $category->created_at->format('Y-m-d') }}</td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary edit-btn" data-id="{{ $category->id }}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="{{ route('add_category.delete', $category->id) }}"
                                        class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Are you sure you want to delete this category?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5">No categories found.</td>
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
    document.getElementById('photoInput').addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                const img = document.getElementById('imagePreview');
                img.src = e.target.result;
                img.style.display = 'block';
                img.style.width = '170px';
                img.style.height = '140px';
            };
            reader.readAsDataURL(file);
        }
    });

    let currentId = null;

    function updatetodatabase(e) {
        e.preventDefault();

        let name_ = $('#category').val();
        let description_ = $('#description').val();
        let image_ = $('#photoInput')[0].files[0];

        let formData = new FormData();
        formData.append('id', currentId);
        formData.append('category_name', name_);
        formData.append('description', description_);
        formData.append('photo', image_);
        formData.append('_token', '{{ csrf_token() }}');

        $.ajax({
            url: '/add_category/update/' + currentId,
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                if (response === true || response.success) {
                    $(`#category_${currentId}`).html(name_);
                    $(`#description_${currentId}`).html(description_);
                    $(`#image_${currentId}`).attr('src', $('#imagePreview').attr('src'));

                    $('#category').val("");
                    $('#description').val("");
                    $('#photoInput').val("");
                    $('#imagePreview').attr('src', '').hide();

                    $('#save-btn').val("Save Category").off('click');
                    $('#category_form').attr('action', '{{ route("add_category.store") }}');
                }
            }
        });
    }

    $(document).ready(function () {
        $('.edit-btn').click(function () {
            let id = $(this).data('id');
            currentId = id;

            let name = $(`#category_${id}`).text();
            let desc = $(`#description_${id}`).text();
            let imgSrc = $(`#image_${id}`).attr('src');

            $('#category').val(name);
            $('#description').val(desc);
            $('#imagePreview').attr('src', imgSrc).css({ width: '170px', height: '140px', display: 'block' });

            $('#save-btn').val("Update").off('click').on('click', updatetodatabase);
            $('#category_form').attr('action', ''); // cancel normal form submission
            $('html, body').animate({ scrollTop: 0 }, 'fast');
        });
    });
</script>
@endsection
