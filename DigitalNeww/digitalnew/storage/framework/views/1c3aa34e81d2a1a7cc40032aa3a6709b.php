

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-4 mt-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-folder me-2"></i>Sub-Sub Document Categories
        </h1>
        <a href="<?php echo e(route('sub-sub-document-categories.create')); ?>" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Add New Sub-Sub Category
        </a>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i><?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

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
                        <?php $__empty_1 = true; $__currentLoopData = $subSubCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $subSubCategory): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($index + 1); ?></td>
                                <td><span class="badge bg-info"><?php echo e($subSubCategory->category->name); ?></span></td>
                                <td><span class="badge bg-warning"><?php echo e($subSubCategory->subCategory->name); ?></span></td>
                                <td><strong><?php echo e($subSubCategory->name); ?></strong></td>
                                <td><?php echo e($subSubCategory->description ?? 'N/A'); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo e($subSubCategory->is_active ? 'success' : 'danger'); ?>">
                                        <?php echo e($subSubCategory->is_active ? 'Active' : 'Inactive'); ?>

                                    </span>
                                </td>
                                <td><?php echo e($subSubCategory->created_at->format('d-m-Y')); ?></td>
                                <td class="text-center">
                                    <a href="<?php echo e(route('sub-sub-document-categories.edit', $subSubCategory->id)); ?>" 
                                       class="btn btn-sm btn-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="<?php echo e(route('sub-sub-document-categories.destroy', $subSubCategory->id)); ?>" 
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Are you sure?');">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="8" class="text-center">No sub-sub document categories found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/dd_menu/sub_sub_document_categories/index.blade.php ENDPATH**/ ?>