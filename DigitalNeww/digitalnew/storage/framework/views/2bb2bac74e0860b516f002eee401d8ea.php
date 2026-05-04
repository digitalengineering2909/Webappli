

<?php $__env->startSection('content'); ?>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container--default .select2-selection--single {
        height: 38px;
        border: 1px solid #d1d3e2;
        border-radius: 0.35rem;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 36px;
        padding-left: 12px;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px;
    }
    .select2-dropdown {
        border: 1px solid #d1d3e2;
    }
    .select2-search__field {
        border: 1px solid #d1d3e2 !important;
        border-radius: 4px !important;
        padding: 6px 10px !important;
    }
    .select2-results__option--highlighted[aria-selected] {
        background-color: #4e73df !important;
    }
</style>

<div class="container-fluid">
    
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-folder-open me-2"></i>My Documents
        </h1>
        <div class="d-flex gap-2">
            <a href="<?php echo e(route('employee.portal.index')); ?>" class="btn btn-secondary shadow-sm">
                <i class="fas fa-arrow-left fa-sm text-white-50 me-2"></i>Dashboard
            </a>
            <a href="<?php echo e(route('employee.documents.upload')); ?>" class="btn btn-primary shadow-sm">
                <i class="fas fa-plus fa-sm text-white-50 me-2"></i>Upload New Document
            </a>
        </div>
    </div>

    
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i><?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i><?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    
    <div class="card shadow mb-4 border-0">
        <div class="card-header bg-white py-3">
            <h6 class="m-0 fw-bold text-primary">
                <i class="fas fa-filter me-2"></i>Filter Documents
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('employee.documents.index')); ?>" id="filterForm">
                <div class="row g-3">
                    
                    <div class="col-md-4">
                        <label for="filter_category" class="form-label fw-semibold">
                            <i class="fas fa-folder me-1 text-primary"></i>Document Category
                        </label>
                        <select 
                            class="form-select select2-search" 
                            id="filter_category" 
                            name="document_category_id"
                            onchange="updateSubCategories()"
                        >
                            <option value="">All Categories</option>
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($category->id); ?>" <?php echo e($filters['document_category_id'] ?? '' == $category->id ? 'selected' : ''); ?>>
                                    <?php echo e($category->name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    
                    <div class="col-md-4">
                        <label for="filter_sub_category" class="form-label fw-semibold">
                            <i class="fas fa-folder-open me-1 text-primary"></i>Sub Document Category
                        </label>
                        <select 
                            class="form-select select2-search" 
                            id="filter_sub_category" 
                            name="sub_document_category_id"
                            onchange="updateSubSubCategories()"
                            disabled
                        >
                            <option value="">All Sub Categories</option>
                        </select>
                    </div>

                    
                    <div class="col-md-4">
                        <label for="filter_sub_sub_category" class="form-label fw-semibold">
                            <i class="fas fa-file me-1 text-primary"></i>Sub-Sub Document Category
                        </label>
                        <select 
                            class="form-select select2-search" 
                            id="filter_sub_sub_category" 
                            name="sub_sub_document_category_id"
                            disabled
                        >
                            <option value="">All Sub-Sub Categories</option>
                        </select>
                    </div>
                </div>

                <div class="row g-3 mt-3">
                    <div class="col-md-12">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-search me-2"></i>Apply Filter
                        </button>
                        <a href="<?php echo e(route('employee.documents.index')); ?>" class="btn btn-secondary">
                            <i class="fas fa-redo me-2"></i>Reset Filters
                        </a>
                        <?php if($documents->total() > 0): ?>
                            <span class="ms-3 text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Showing <?php echo e($documents->total()); ?> document(s)
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
        </div>
    </div>

    
    <div class="card shadow mb-4 border-0">
        <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
            <h6 class="m-0 fw-bold text-primary">
                <i class="fas fa-list me-2"></i>Uploaded Documents
            </h6>
            <span class="badge bg-primary"><?php echo e($documents->total()); ?> Documents</span>
        </div>
        <div class="card-body p-0">
            <?php if($documents->count() > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">#</th>
                                <th>Document Name</th>
                                <th>Category</th>
                                <th>Sub Category</th>
                                <th>Sub-Sub Category</th>
                                <th>File Type</th>
                                <th>File Size</th>
                                <th>Remarks</th>
                                <?php if(auth()->user()->isHR() || auth()->user()->isAdmin()): ?>
                                    <th>Employee</th>
                                <?php endif; ?>
                                <th>Uploaded By</th>
                                <th>Upload Date</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $document): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td class="ps-4"><?php echo e($documents->firstItem() + $index); ?></td>
                                    <td>
                                        <div class="fw-semibold">
                                            <i class="fas <?php echo e($document->isImage() ? 'fa-image' : ($document->isPdf() ? 'fa-file-pdf' : ($document->isWord() ? 'fa-file-word' : ($document->isExcel() ? 'fa-file-excel' : 'fa-file')))); ?> me-2 text-<?php echo e($document->isImage() ? 'success' : ($document->isPdf() ? 'danger' : 'primary')); ?>"></i>
                                            <?php echo e($document->document_name); ?>

                                        </div>
                                    </td>
                                    <td>
                                        <?php if($document->documentCategory): ?>
                                            <span class="badge bg-info"><?php echo e($document->documentCategory->name); ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($document->subDocumentCategory): ?>
                                            <span class="badge bg-warning"><?php echo e($document->subDocumentCategory->name); ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($document->subSubDocumentCategory): ?>
                                            <span class="badge bg-success"><?php echo e($document->subSubDocumentCategory->name); ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?php echo e($document->isImage() ? 'success' : ($document->isPdf() ? 'danger' : 'primary')); ?>">
                                            <?php echo e(strtoupper($document->file_type)); ?>

                                        </span>
                                    </td>
                                    <td><?php echo e($document->formatted_file_size); ?></td>
                                    <td>
                                        <?php if($document->remarks): ?>
                                            <small class="text-muted"><?php echo e(Str::limit($document->remarks, 50)); ?></small>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <?php if(auth()->user()->isHR() || auth()->user()->isAdmin()): ?>
                                        <td><?php echo e($document->employee->name ?? 'N/A'); ?></td>
                                    <?php endif; ?>
                                    <td><?php echo e($document->uploader->name ?? 'System'); ?></td>
                                    <td><?php echo e($document->created_at->format('d M, Y h:i A')); ?></td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            
                                            <a href="<?php echo e(route('employee.documents.view', $document->id)); ?>" 
                                               class="btn btn-outline-info" 
                                               target="_blank"
                                               title="View Document">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            
                                            <a href="<?php echo e(route('employee.documents.download', $document->id)); ?>" 
                                               class="btn btn-outline-primary" 
                                               title="Download">
                                                <i class="fas fa-download"></i>
                                            </a>
                                            <?php if(auth()->user()->isHR() || auth()->user()->isAdmin() || $document->employee_id === auth()->user()->employee->id): ?>
                                                <form action="<?php echo e(route('employee.documents.destroy', $document->id)); ?>" 
                                                      method="POST" 
                                                      class="d-inline"
                                                      onsubmit="return confirm('Are you sure you want to delete this document?');">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                    <button type="submit" class="btn btn-outline-danger" title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>

                
                <div class="p-3">
                    <?php echo e($documents->links()); ?>

                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-folder-open fa-3x text-muted mb-3 opacity-25"></i>
                    <p class="text-muted">No documents found.</p>
                    <a href="<?php echo e(route('employee.documents.upload')); ?>" class="btn btn-primary mt-2">
                        <i class="fas fa-plus me-2"></i>Upload Your First Document
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0 bg-light">
                <div class="card-body p-3">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-info-circle text-primary fa-2x me-3"></i>
                        <div>
                            <h6 class="fw-bold mb-2">Document Guidelines:</h6>
                            <ul class="mb-0 small">
                                <li>Only upload clear, readable copies of your documents</li>
                                <li>Ensure sensitive information is properly secured</li>
                                <li>Contact HR if you need assistance with document uploads</li>
                                <li>You can delete your own documents, but HR/Admin can manage all</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
// Wait for jQuery to load
function waitForjQuery() {
    if (typeof jQuery !== 'undefined') {
        jQuery(document).ready(function($) {
            console.log('Select2 initializing...');
            
            // Initialize Select2 on all filter dropdowns
            $('.select2-search').each(function() {
                $(this).select2({
                    placeholder: $(this).find('option:first').text(),
                    allowClear: true,
                    width: '100%'
                });
            });
            
            console.log('Select2 initialized successfully');
            
            // Handle category change
            $('#filter_category').on('change', function() {
                console.log('Category changed:', $(this).val());
                updateSubCategories();
            });
            
            // Handle sub-category change
            $('#filter_sub_category').on('change', function() {
                console.log('Sub-category changed:', $(this).val());
                updateSubSubCategories();
            });
        });
    } else {
        setTimeout(waitForjQuery, 100);
    }
}

waitForjQuery();

// Load sub-categories when category is selected
function updateSubCategories() {
    const categoryId = document.getElementById('filter_category').value;
    const subCategorySelect = document.getElementById('filter_sub_category');
    const subSubCategorySelect = document.getElementById('filter_sub_sub_category');
    
    // Destroy Select2 instances
    $(subCategorySelect).select2('destroy');
    $(subSubCategorySelect).select2('destroy');
    
    // Reset sub-category and sub-sub-category
    subCategorySelect.innerHTML = '<option value="">All Sub Categories</option>';
    subSubCategorySelect.innerHTML = '<option value="">All Sub-Sub Categories</option>';
    subSubCategorySelect.disabled = true;
    
    if (categoryId) {
        subCategorySelect.disabled = false;
        
        // Fetch sub categories
        fetch(`/employee/documents/sub-categories/${categoryId}`)
            .then(response => response.json())
            .then(data => {
                data.forEach(subCategory => {
                    const option = document.createElement('option');
                    option.value = subCategory.id;
                    option.textContent = subCategory.name;
                    subCategorySelect.appendChild(option);
                });
                
                // Reinitialize Select2
                $(subCategorySelect).select2({
                    placeholder: 'All Sub Categories',
                    allowClear: true,
                    width: '100%'
                });
                
                $(subSubCategorySelect).select2({
                    placeholder: 'All Sub-Sub Categories',
                    allowClear: true,
                    width: '100%'
                });
                
                // Check if there's a selected value from filters
                const selectedSubCategory = <?php echo json_encode($filters['sub_document_category_id'] ?? null, 15, 512) ?>;
                if (selectedSubCategory) {
                    subCategorySelect.value = selectedSubCategory;
                    $(subCategorySelect).trigger('change');
                    updateSubSubCategories();
                }
            })
            .catch(error => {
                console.error('Error fetching sub categories:', error);
            });
    } else {
        subCategorySelect.disabled = true;
        
        // Reinitialize Select2
        $(subCategorySelect).select2({
            placeholder: 'All Sub Categories',
            allowClear: true,
            width: '100%'
        });
        
        $(subSubCategorySelect).select2({
            placeholder: 'All Sub-Sub Categories',
            allowClear: true,
            width: '100%'
        });
    }
}

// Load sub-sub-categories when sub-category is selected
function updateSubSubCategories() {
    const subCategoryId = document.getElementById('filter_sub_category').value;
    const subSubCategorySelect = document.getElementById('filter_sub_sub_category');
    
    // Destroy Select2 instance
    $(subSubCategorySelect).select2('destroy');
    
    // Reset sub-sub-category
    subSubCategorySelect.innerHTML = '<option value="">All Sub-Sub Categories</option>';
    
    if (subCategoryId) {
        subSubCategorySelect.disabled = false;
        
        // Fetch sub-sub categories
        fetch(`/employee/documents/sub-sub-categories/${subCategoryId}`)
            .then(response => response.json())
            .then(data => {
                data.forEach(subSubCategory => {
                    const option = document.createElement('option');
                    option.value = subSubCategory.id;
                    option.textContent = subSubCategory.name;
                    subSubCategorySelect.appendChild(option);
                });
                
                // Reinitialize Select2
                $(subSubCategorySelect).select2({
                    placeholder: 'All Sub-Sub Categories',
                    allowClear: true,
                    width: '100%'
                });
                
                // Check if there's a selected value from filters
                const selectedSubSubCategory = <?php echo json_encode($filters['sub_sub_document_category_id'] ?? null, 15, 512) ?>;
                if (selectedSubSubCategory) {
                    subSubCategorySelect.value = selectedSubSubCategory;
                    $(subSubCategorySelect).trigger('change');
                }
            })
            .catch(error => {
                console.error('Error fetching sub-sub categories:', error);
            });
    } else {
        subSubCategorySelect.disabled = true;
        
        // Reinitialize Select2
        $(subSubCategorySelect).select2({
            placeholder: 'All Sub-Sub Categories',
            allowClear: true,
            width: '100%'
        });
    }
}

// Initialize on page load if filters are set
document.addEventListener('DOMContentLoaded', function() {
    const selectedCategory = <?php echo json_encode($filters['document_category_id'] ?? null, 15, 512) ?>;
    if (selectedCategory) {
        document.getElementById('filter_category').value = selectedCategory;
        // Trigger Select2 change after a small delay
        setTimeout(function() {
            updateSubCategories();
        }, 100);
    }
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/employee/documents/index.blade.php ENDPATH**/ ?>