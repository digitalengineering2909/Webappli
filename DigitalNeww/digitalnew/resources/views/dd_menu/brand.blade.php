@extends('layouts.app')
@section('content')
<div class="container-xl px-4 mt-4">
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">New Brand</div>
        <div class="card-body">
            <form action="{{ route('brand.store') }}" method="POST" id="brand_form" enctype="multipart/form-data">
                @csrf
                <div class="row gx-3 mb-3">
                    <div class="col-md-3">
                        <label class="small mb-1">Brand Name</label>
                        <input class="form-control" name="brand_name" id="brand_name" type="text" placeholder="Brand name" value="{{ old('brand_name') }}" required oninput="this.value = this.value.toUpperCase()">
                    </div>
                    <div class="col-md-3">
                        <label class="small mb-1">Description</label>
                        <input class="form-control" name="description" id="description" type="text" placeholder="Description" value="{{ old('description') }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="small mb-1">Photo</label>
                        <input class="form-control" name="photo" id="photoInput" type="file" accept="image/*" required>
                        <img id="imagePreview" class="mt-2" style="display:none; object-fit:cover; width:170px; height:140px;" />
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <input type="submit" class="btn btn-primary w-100" id="save-btn" value="Save Brand">
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <table class="table table-bordered text-center">
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Brand Name</th>
                        <th>Description</th>
                        <th>Created Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($brands as $brand)
                    <tr id="row_{{ $brand->id }}">
                        <td><img src="{{ asset('storage/' . $brand->file_name) }}" id="image_{{ $brand->id }}" width="150" height="120" style="object-fit:cover"></td>
                        <td><span id="brand_{{ $brand->id }}">{{ $brand->brand_name }}</span></td>
                        <td><span id="description_{{ $brand->id }}">{{ $brand->description }}</span></td>
                        <td>{{ date('Y-m-d', strtotime($brand->created_at)) }}</td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary edit-btn" data-id="{{ $brand->id }}"><i class="fas fa-edit"></i></button>
                            <a class="btn btn-sm btn-outline-danger" href="{{ route('brand.delete', $brand->id) }}" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    @endforeach
                    @if($brands->isEmpty())
                        <tr><td colspan="5">No brands found.</td></tr>
                    @endif
                </tbody>
            </table>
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
            };
            reader.readAsDataURL(file);
        }
    });

    let currentId = null;

    function updatetodatabase(e) {
        e.preventDefault();

        let name_ = $('#brand_name').val();
        let description_ = $('#description').val();
        let image_ = $('#photoInput')[0].files[0];

        let formData = new FormData();
        formData.append('brand_name', name_);
        formData.append('description', description_);
        formData.append('photo', image_);
        formData.append('_token', '{{ csrf_token() }}');

        $.ajax({
            url: '/brands/update/' + currentId,
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                if (response == true) {
                    $(`#brand_${currentId}`).html(name_);
                    $(`#description_${currentId}`).html(description_);
                    $(`#image_${currentId}`).attr('src', $('#imagePreview').attr('src'));

                    $('#brand_name').val("");
                    $('#description').val("");
                    $('#photoInput').val("");
                    $('#imagePreview').hide();

                    $('#save-btn').val("Save Brand");
                    $('#save-btn').unbind('click');
                    $('#brand_form').attr('action', '{{ route("brand.store") }}');
                }
            }
        });
    }

    $(document).ready(function () {
        $('.edit-btn').click(function () {
            let id = $(this).attr('data-id');
            currentId = id;

            let image = $(`#image_${id}`).attr('src');
            let name = $(`#brand_${id}`).text();
            let description = $(`#description_${id}`).text();

            $('#brand_name').val(name);
            $('#description').val(description);
            $('#imagePreview').attr('src', image).css({ width: '170px', height: '140px', display: 'block' });

            $('#save-btn').val("Update");
            $('#save-btn').unbind('click').click(updatetodatabase);
            $('#brand_form').attr('action', '');
            $('html, body').animate({ scrollTop: 0 }, 'fast');
        });
    });
</script>
@endsection
