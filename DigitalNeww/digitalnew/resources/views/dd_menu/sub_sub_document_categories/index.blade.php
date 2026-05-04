@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 mt-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-folder me-2"></i>Sub-Sub Document Categories
        </h1>
        <a href="{{ route('sub-sub-document-categories.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Add New Sub-Sub Category
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">All Sub-Sub Document Categories</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">#</th>
                            <th width="15%">Category</th>
                            <th width="15%">Sub Category</th>
                            <th width="15%">Sub-Sub Category Name</th>
                            <th width="20%">Description</th>
                            <th width="10%">Status</th>
                            <th width="10%">Created At</th>
                            <th width="10%" class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($subSubCategories as $index => $subSubCategory)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><span class="badge bg-info">{{ $subSubCategory->category->name }}</span></td>
                                <td><span class="badge bg-warning">{{ $subSubCategory->subCategory->name }}</span></td>
                                <td><strong>{{ $subSubCategory->name }}</strong></td>
                                <td>{{ $subSubCategory->description ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge bg-{{ $subSubCategory->is_active ? 'success' : 'danger' }}">
                                        {{ $subSubCategory->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>{{ $subSubCategory->created_at->format('d-m-Y') }}</td>
                                <td class="text-center">
                                    <a href="{{ route('sub-sub-document-categories.edit', $subSubCategory->id) }}" 
                                       class="btn btn-sm btn-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('sub-sub-document-categories.destroy', $subSubCategory->id) }}" 
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Are you sure?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">No sub-sub document categories found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
