

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-file-upload me-2"></i>Upload Documents
        </h1>
        <div class="d-flex gap-2">
            <a href="<?php echo e(route('employee.portal.index')); ?>" class="btn btn-secondary shadow-sm">
                <i class="fas fa-arrow-left fa-sm text-white-50 me-2"></i>Dashboard
            </a>
            <a href="<?php echo e(route('employee.documents.index')); ?>" class="btn btn-primary shadow-sm">
                <i class="fas fa-list fa-sm text-white-50 me-2"></i>My Documents
            </a>
            <a href="<?php echo e(route('employee.documents.upload')); ?>" class="btn btn-success shadow-sm">
                <i class="fas fa-plus fa-sm text-white-50 me-2"></i>Upload New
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

    
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card shadow mb-4 border-0">
                <div class="card-header bg-primary text-white py-3">
                    <h6 class="m-0 fw-bold">
                        <i class="fas fa-cloud-upload-alt me-2"></i>Upload New Document
                    </h6>
                </div>
                <div class="card-body p-4">
                    <form action="<?php echo e(route('employee.documents.store')); ?>" method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>

                        
                        <div class="mb-4">
                            <label for="document_category_id" class="form-label fw-bold">
                                <i class="fas fa-folder me-1 text-primary"></i>Document Category <span class="text-danger">*</span>
                            </label>
                            <select 
                                class="form-select <?php $__errorArgs = ['document_category_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                id="document_category_id" 
                                name="document_category_id" 
                                required
                            >
                                <option value="">Select Document Category</option>
                                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($category->id); ?>" <?php echo e(old('document_category_id') == $category->id ? 'selected' : ''); ?>>
                                        <?php echo e($category->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['document_category_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        
                        <div class="mb-4">
                            <label for="sub_document_category_id" class="form-label fw-bold">
                                <i class="fas fa-folder-open me-1 text-primary"></i>Sub Document Category <span class="text-danger">*</span>
                            </label>
                            <select 
                                class="form-select <?php $__errorArgs = ['sub_document_category_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                id="sub_document_category_id" 
                                name="sub_document_category_id" 
                                required
                                disabled
                            >
                                <option value="">Select Sub Document Category</option>
                            </select>
                            <?php $__errorArgs = ['sub_document_category_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        
                        <div class="mb-4">
                            <label for="sub_sub_document_category_id" class="form-label fw-bold">
                                <i class="fas fa-file me-1 text-primary"></i>Sub-Sub Document Category <span class="text-danger">*</span>
                            </label>
                            <select 
                                class="form-select <?php $__errorArgs = ['sub_sub_document_category_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                id="sub_sub_document_category_id" 
                                name="sub_sub_document_category_id" 
                                required
                                disabled
                            >
                                <option value="">Select Sub-Sub Document Category</option>
                            </select>
                            <?php $__errorArgs = ['sub_sub_document_category_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        
                        <div class="mb-4">
                            <label for="document_name" class="form-label fw-bold">
                                <i class="fas fa-tag me-1 text-primary"></i>Document Name <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control <?php $__errorArgs = ['document_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                id="document_name" 
                                name="document_name" 
                                value="<?php echo e(old('document_name')); ?>"
                                placeholder="e.g., Aadhar Card, Passport, Resume, Certificate"
                                required
                            >
                            <?php $__errorArgs = ['document_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <small class="text-muted">Enter a descriptive name for your document</small>
                        </div>

                        
                        <div class="mb-4">
                            <label for="file" class="form-label fw-bold">
                                <i class="fas fa-file me-1 text-primary"></i>Select File <span class="text-danger">*</span>
                            </label>
                            <div class="border border-2 border-dashed rounded p-4 text-center bg-light">
                                <input 
                                    type="file" 
                                    class="form-control <?php $__errorArgs = ['file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                    id="file" 
                                    name="file"
                                    accept=".pdf,.doc,.docx,.xls,.xlsx,.csv,.jpg,.jpeg,.png,.gif,.webp,.txt"
                                    required
                                    onchange="previewFile()"
                                >
                                <?php $__errorArgs = ['file'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                
                                
                                <div id="filePreview" class="mt-3" style="display: none;">
                                    <div class="alert alert-info mb-0">
                                        <i class="fas fa-info-circle me-2"></i>
                                        <strong>Selected:</strong> <span id="fileName"></span>
                                        <br>
                                        <small><strong>Size:</strong> <span id="fileSize"></span></small>
                                    </div>
                                    <img id="imagePreview" src="#" alt="Image Preview" style="max-width: 100%; max-height: 300px; display: none;" class="rounded shadow mt-2">
                                </div>

                                <div class="mt-3 text-start">
                                    <small class="text-muted">
                                        <i class="fas fa-info-circle me-1"></i>
                                        <strong>Allowed formats:</strong> PDF, DOC, DOCX, XLS, XLSX, CSV, JPG, JPEG, PNG, GIF, WEBP, TXT
                                        <br>
                                        <i class="fas fa-hard-drive me-1"></i>
                                        <strong>Max file size:</strong> 100 MB
                                    </small>
                                </div>
                            </div>
                        </div>

                        
                        <div class="mb-4">
                            <label for="remarks" class="form-label fw-bold">
                                <i class="fas fa-comment-dots me-1 text-primary"></i>Remarks (Optional)
                            </label>
                            <textarea 
                                class="form-control <?php $__errorArgs = ['remarks'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                id="remarks" 
                                name="remarks" 
                                rows="4"
                                placeholder="Add any additional notes or description about this document..."
                            ><?php echo e(old('remarks')); ?></textarea>
                            <?php $__errorArgs = ['remarks'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <small class="text-muted">Provide context or details about this document (max 1000 characters)</small>
                        </div>

                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                                <i class="fas fa-upload me-2"></i>Upload Document
                            </button>
                            <a href="<?php echo e(route('employee.documents.index')); ?>" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            
            <div class="card shadow-sm border-0 bg-light">
                <div class="card-body p-3">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-lightbulb text-warning fa-2x me-3"></i>
                        <div>
                            <h6 class="fw-bold mb-2">Quick Tips:</h6>
                            <ul class="mb-0 small">
                                <li>Ensure your document is clear and readable before uploading</li>
                                <li>Use descriptive names to easily identify documents later</li>
                                <li>PDF format is recommended for official documents</li>
                                <li>You can upload multiple documents one by one</li>
                                <li>Large files may take longer to upload depending on your internet speed</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Cascading dropdowns for categories
document.getElementById('document_category_id').addEventListener('change', function() {
    const categoryId = this.value;
    const subCategorySelect = document.getElementById('sub_document_category_id');
    const subSubCategorySelect = document.getElementById('sub_sub_document_category_id');
    
    // Reset sub-category and sub-sub-category
    subCategorySelect.innerHTML = '<option value="">Select Sub Document Category</option>';
    subSubCategorySelect.innerHTML = '<option value="">Select Sub-Sub Document Category</option>';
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
            })
            .catch(error => {
                console.error('Error fetching sub categories:', error);
            });
    } else {
        subCategorySelect.disabled = true;
    }
});

document.getElementById('sub_document_category_id').addEventListener('change', function() {
    const subCategoryId = this.value;
    const subSubCategorySelect = document.getElementById('sub_sub_document_category_id');
    
    // Reset sub-sub-category
    subSubCategorySelect.innerHTML = '<option value="">Select Sub-Sub Document Category</option>';
    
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
            })
            .catch(error => {
                console.error('Error fetching sub-sub categories:', error);
            });
    } else {
        subSubCategorySelect.disabled = true;
    }
});

function previewFile() {
    const fileInput = document.getElementById('file');
    const preview = document.getElementById('filePreview');
    const fileName = document.getElementById('fileName');
    const fileSize = document.getElementById('fileSize');
    const imagePreview = document.getElementById('imagePreview');
    
    if (fileInput.files && fileInput.files[0]) {
        const file = fileInput.files[0];
        
        // Display file name
        fileName.textContent = file.name;
        
        // Display file size
        const sizes = ['B', 'KB', 'MB', 'GB'];
        let size = file.size;
        let unitIndex = 0;
        while (size >= 1024 && unitIndex < sizes.length - 1) {
            size /= 1024;
            unitIndex++;
        }
        fileSize.textContent = size.toFixed(2) + ' ' + sizes[unitIndex];
        
        // Show preview section
        preview.style.display = 'block';
        
        // If image, show preview
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.src = e.target.result;
                imagePreview.style.display = 'block';
            }
            reader.readAsDataURL(file);
        } else {
            imagePreview.style.display = 'none';
            imagePreview.src = '#';
        }
    }
}
</script>

<style>
.border-dashed {
    border-style: dashed !important;
}
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/employee/documents/upload.blade.php ENDPATH**/ ?>