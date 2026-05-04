<?php $__env->startSection('content'); ?>
<div class="container-fluid">

    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">
                <i class="fas fa-shopping-cart text-primary me-2"></i>Purchase Request
            </h1>
            <p class="text-muted mb-0">Fill in the details below and submit your request</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?php echo e(route('purchase-request.my')); ?>" class="btn btn-outline-primary">
                <i class="fas fa-list me-1"></i>My Requests
            </a>
            <a href="<?php echo e(route('employee.portal.index')); ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Back to Portal
            </a>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i><?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i><?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow border-0">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-file-alt me-2"></i>New Purchase Request
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="<?php echo e(route('purchase-request.store')); ?>" method="POST"
                          enctype="multipart/form-data" id="purchaseRequestForm">
                        <?php echo csrf_field(); ?>

                        <div class="row g-3">

                            
                            <div class="col-md-6">
                                <label for="request_date" class="form-label fw-semibold">
                                    <i class="fas fa-calendar-alt text-primary me-1"></i>Date
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="date"
                                       class="form-control <?php $__errorArgs = ['request_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       id="request_date" name="request_date"
                                       value="<?php echo e(old('request_date', date('Y-m-d'))); ?>" required>
                                <?php $__errorArgs = ['request_date'];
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

                            
                            <div class="col-md-6">
                                <label for="location_id" class="form-label fw-semibold">
                                    <i class="fas fa-map-marker-alt text-success me-1"></i>Location
                                    <span class="text-danger">*</span>
                                </label>
                                <select name="location_id" id="location_id"
                                        class="form-select <?php $__errorArgs = ['location_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                                    <option value="">Select location…</option>
                                    <?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($loc->id); ?>"
                                            <?php echo e((old('location_id', $employee->location_id) == $loc->id) ? 'selected' : ''); ?>>
                                            <?php echo e($loc->name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <?php if($employee->location): ?>
                                    <small class="text-success">
                                        <i class="fas fa-info-circle me-1"></i>Auto-filled: <strong><?php echo e($employee->location->name); ?></strong>
                                    </small>
                                <?php endif; ?>
                                <?php $__errorArgs = ['location_id'];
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

                            
                            <div class="col-md-6">
                                <label for="client_name" class="form-label fw-semibold">
                                    <i class="fas fa-user-tie text-info me-1"></i>Client Name
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       class="form-control <?php $__errorArgs = ['client_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       id="client_name" name="client_name"
                                       placeholder="Enter client name"
                                       value="<?php echo e(old('client_name')); ?>" required>
                                <?php $__errorArgs = ['client_name'];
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

                            
                            <div class="col-md-6">
                                <label for="project_name" class="form-label fw-semibold">
                                    <i class="fas fa-briefcase text-warning me-1"></i>Project Name
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       class="form-control <?php $__errorArgs = ['project_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       id="project_name" name="project_name"
                                       placeholder="Enter project name"
                                       value="<?php echo e(old('project_name')); ?>" required>
                                <?php $__errorArgs = ['project_name'];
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

                            
                            <div class="col-12">
                                <label for="description" class="form-label fw-semibold">
                                    <i class="fas fa-align-left text-secondary me-1"></i>Description
                                    <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                          id="description" name="description" rows="4"
                                          placeholder="Describe what you need to purchase and the purpose…"
                                          required><?php echo e(old('description')); ?></textarea>
                                <?php $__errorArgs = ['description'];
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

                            
                            <div class="col-md-6">
                                <label for="amount" class="form-label fw-semibold">
                                    <i class="fas fa-rupee-sign text-success me-1"></i>Amount (₹)
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">₹</span>
                                    <input type="number" step="0.01" min="0"
                                           class="form-control <?php $__errorArgs = ['amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                           id="amount" name="amount"
                                           placeholder="0.00"
                                           value="<?php echo e(old('amount')); ?>" required>
                                    <?php $__errorArgs = ['amount'];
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
                            </div>

                            
                            <div class="col-md-6">
                                <label for="gst_type" class="form-label fw-semibold">
                                    <i class="fas fa-percentage text-danger me-1"></i>GST Type
                                    <span class="text-danger">*</span>
                                </label>
                                <select name="gst_type" id="gst_type"
                                        class="form-select <?php $__errorArgs = ['gst_type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                                    <option value="GST" <?php echo e(old('gst_type') == 'GST' ? 'selected' : ''); ?>>GST</option>
                                    <option value="NON GST" <?php echo e(old('gst_type') == 'NON GST' ? 'selected' : ''); ?>>NON GST</option>
                                </select>
                                <?php $__errorArgs = ['gst_type'];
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

                            
                            <div class="col-md-6">
                                <label for="attachment" class="form-label fw-semibold">
                                    <i class="fas fa-file-invoice text-purple me-1" style="color:#6f42c1"></i>Upload Invoice
                                    <span class="text-muted small fw-normal">(optional)</span>
                                </label>
                                <input type="file"
                                       class="form-control <?php $__errorArgs = ['attachment'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       id="attachment" name="attachment"
                                       accept="image/*,application/pdf,.pdf,.jpg,.jpeg,.png,.gif,.webp">
                                <small class="text-muted">PDF or Image, max 10 MB</small>
                                <?php $__errorArgs = ['attachment'];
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

                            
                            <div class="col-md-6">
                                <label for="qr_image" class="form-label fw-semibold">
                                    <i class="fas fa-qrcode text-primary me-1"></i>Upload QR
                                    <span class="text-muted small fw-normal">(optional)</span>
                                </label>
                                <input type="file"
                                       class="form-control <?php $__errorArgs = ['qr_image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       id="qr_image" name="qr_image"
                                       accept="image/*,.jpg,.jpeg,.png,.gif,.webp">
                                <small class="text-muted">Image only (JPG, PNG, GIF), max 10 MB</small>
                                <?php $__errorArgs = ['qr_image'];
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

                            
                            <div class="col-12" id="filePreview" style="display:none;">
                                <div class="d-flex align-items-center gap-3 p-3 rounded border border-primary bg-light">
                                    <i class="fa-2x text-primary" id="fileIcon"></i>
                                    <div class="flex-grow-1">
                                        <div class="fw-bold" id="fileName"></div>
                                        <small class="text-muted" id="fileSize"></small>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-danger" id="clearFile">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                <img id="imagePreviewEl" src="" alt="Preview"
                                     class="img-fluid rounded mt-2 shadow-sm" style="max-height:180px;display:none;">
                            </div>

                        </div>

                        <hr class="my-4">

                        <div class="d-flex gap-3">
                            <button type="submit" class="btn btn-primary px-5 fw-bold" id="submitBtn">
                                <i class="fas fa-paper-plane me-2"></i>Save Request
                            </button>
                            <a href="<?php echo e(route('employee.portal.index')); ?>" class="btn btn-outline-secondary px-4">
                                Cancel
                            </a>
                        </div>

                    </form>
                </div>
            </div>
        </div>

        
        <div class="col-lg-4">
            <div class="card shadow border-0">
                <div class="card-header bg-secondary text-white">
                    <h6 class="mb-0"><i class="fas fa-history me-2"></i>My Recent Requests</h6>
                </div>
                <div class="card-body p-0">
                    <?php if($myRequests->count() > 0): ?>
                        <div class="list-group list-group-flush">
                            <?php $__currentLoopData = $myRequests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $req): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="list-group-item py-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <div class="fw-bold text-truncate" style="max-width:160px;"
                                                 title="<?php echo e($req->project_name); ?>">
                                                <?php echo e($req->project_name); ?>

                                            </div>
                                            <small class="text-muted"><?php echo e($req->client_name); ?></small><br>
                                            <small class="text-muted"><?php echo e($req->request_date->format('d M Y')); ?></small>
                                        </div>
                                        <div class="text-end">
                                            <span class="badge bg-<?php echo e($req->getStatusBadgeClass()); ?> mb-1">
                                                <?php echo e(ucfirst($req->status)); ?>

                                            </span><br>
                                            <small class="fw-bold text-success">₹<?php echo e(number_format($req->amount, 2)); ?></small>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <div class="card-footer text-center bg-white">
                            <a href="<?php echo e(route('purchase-request.my')); ?>" class="btn btn-sm btn-outline-secondary">
                                View All <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-inbox fa-3x mb-3 d-block"></i>
                            No requests yet.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const fileInput   = document.getElementById('attachment');
    const filePreview = document.getElementById('filePreview');
    const fileIcon    = document.getElementById('fileIcon');
    const fileNameEl  = document.getElementById('fileName');
    const fileSizeEl  = document.getElementById('fileSize');
    const imgPreview  = document.getElementById('imagePreviewEl');
    const clearBtn    = document.getElementById('clearFile');

    fileInput.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) { filePreview.style.display = 'none'; return; }

        fileNameEl.textContent = file.name;
        fileSizeEl.textContent = (file.size / 1024).toFixed(1) + ' KB';
        filePreview.style.display = 'block';

        const isPdf = file.type === 'application/pdf';
        fileIcon.className = isPdf ? 'fas fa-file-pdf fa-2x text-danger' : 'fas fa-file-image fa-2x text-primary';

        if (!isPdf) {
            const reader = new FileReader();
            reader.onload = e => { imgPreview.src = e.target.result; imgPreview.style.display = 'block'; };
            reader.readAsDataURL(file);
        } else {
            imgPreview.style.display = 'none';
        }
    });

    clearBtn.addEventListener('click', function () {
        fileInput.value = '';
        filePreview.style.display = 'none';
        imgPreview.style.display  = 'none';
    });

    document.getElementById('purchaseRequestForm').addEventListener('submit', function () {
        const btn = document.getElementById('submitBtn');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Submitting…';
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/employee/portal/purchase_request/create.blade.php ENDPATH**/ ?>