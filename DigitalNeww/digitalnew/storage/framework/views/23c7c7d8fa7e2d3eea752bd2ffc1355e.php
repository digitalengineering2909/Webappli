

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Add New Employee</h1>
        <div class="d-flex gap-2">
            <a href="<?php echo e(route('hr.employees.index')); ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Employees
            </a>
            <a href="<?php echo e(route('hr.dashboard')); ?>" class="btn btn-info">
                <i class="fas fa-tachometer-alt me-2"></i>HR Dashboard
            </a>
        </div>
    </div>

    <!-- Employee Form -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Employee Information</h6>
        </div>
        <div class="card-body">
            <form action="<?php echo e(route('hr.employees.store')); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                
                <!-- HR Information Section (Required by HR) -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="alert alert-primary">
                            <h5 class="alert-heading">
                                <i class="fas fa-user-tie me-2"></i>HR Information (Required)
                            </h5>
                            <p class="mb-0">This section contains information that HR must fill while creating the employee record.</p>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="name" class="form-label">
                                <i class="fas fa-user me-1"></i>Full Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="name" name="name" value="<?php echo e(old('name')); ?>" 
                                   placeholder="Enter employee's full name" required>
                            <?php $__errorArgs = ['name'];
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
                        <div class="form-group mb-3">
                            <label for="email" class="form-label">
                                <i class="fas fa-envelope me-1"></i>Official Email ID <span class="text-danger">*</span>
                            </label>
                            <input type="email" class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="email" name="email" value="<?php echo e(old('email')); ?>" 
                                   placeholder="employee@company.com" required>
                            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <small class="form-text text-muted">This will be used for login and official communications</small>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="date_of_joining" class="form-label">
                                <i class="fas fa-calendar-alt me-1"></i>Date of Joining <span class="text-danger">*</span>
                            </label>
                            <input type="date" class="form-control <?php $__errorArgs = ['date_of_joining'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="date_of_joining" name="date_of_joining" value="<?php echo e(old('date_of_joining')); ?>" required>
                            <?php $__errorArgs = ['date_of_joining'];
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
                        <div class="form-group mb-3">
                            <label for="core_qualification_id" class="form-label">
                                <i class="fas fa-graduation-cap me-1"></i>Core Qualification
                            </label>
                            <select class="form-control <?php $__errorArgs = ['core_qualification_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                    id="core_qualification_id" name="core_qualification_id">
                                <option value="">-- Select Core Qualification --</option>
                                <?php $__currentLoopData = $coreQualifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $qualification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($qualification->id); ?>" <?php echo e(old('core_qualification_id') == $qualification->id ? 'selected' : ''); ?>>
                                        <?php echo e($qualification->qualification_name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['core_qualification_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <small class="form-text text-muted">Select the employee's highest educational qualification</small>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="salary" class="form-label">
                                <i class="fas fa-rupee-sign me-1"></i>Salary (Annual)
                            </label>
                            <input type="number" step="0.01" class="form-control <?php $__errorArgs = ['salary'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="salary" name="salary" value="<?php echo e(old('salary')); ?>" 
                                   placeholder="Enter annual salary">
                            <?php $__errorArgs = ['salary'];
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
                        <div class="form-group mb-3">
                            <label for="remarks" class="form-label">
                                <i class="fas fa-comment-alt me-1"></i>Remarks
                            </label>
                            <textarea class="form-control <?php $__errorArgs = ['remarks'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                      id="remarks" name="remarks" rows="3" 
                                      placeholder="Enter any additional remarks or notes"><?php echo e(old('remarks')); ?></textarea>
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
                            <small class="form-text text-muted">Optional: Add any additional notes or remarks</small>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="password" class="form-label">
                                <i class="fas fa-key me-1"></i>Temporary Login Password <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="password" class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       id="password" name="password" value="<?php echo e(old('password', 'TempPass123!')); ?>" 
                                       placeholder="Enter temporary password" required>
                                <button class="btn btn-outline-secondary" type="button" id="generatePassword">
                                    <i class="fas fa-sync-alt"></i>
                                </button>
                            </div>
                            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <small class="form-text text-warning">
                                <i class="fas fa-exclamation-triangle me-1"></i>Employee must change this password on first login
                            </small>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="password_confirmation" class="form-label">
                                <i class="fas fa-key me-1"></i>Confirm Password <span class="text-danger">*</span>
                            </label>
                            <input type="password" class="form-control <?php $__errorArgs = ['password_confirmation'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="password_confirmation" name="password_confirmation" 
                                   placeholder="Confirm the password" required>
                            <?php $__errorArgs = ['password_confirmation'];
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
                </div>

                <!-- Employee Information Section (Will be filled by Employee later) -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="alert alert-info">
                            <h5 class="alert-heading">
                                <i class="fas fa-user-edit me-2"></i>Employee Information (To be completed by Employee)
                            </h5>
                            <p class="mb-2">The following information will be filled by the employee after they login for the first time:</p>
                            <ul class="mb-0">
                                <li><strong>Personal Details:</strong> Date of Birth, Gender, Marital Status, Blood Group, etc.</li>
                                <li><strong>Contact Information:</strong> Phone numbers, Addresses</li>
                                <li><strong>Government Documents:</strong> Aadhar, PAN, UAN, ESIC</li>
                                <li><strong>Bank Information:</strong> Bank account details</li>
                                <li><strong>Emergency Contacts:</strong> Emergency contact person details</li>
                                <li><strong>Family Information:</strong> Father name, Nominee details</li>
                            </ul>
                        </div>
                    </div>
                </div>


                <!-- Process Information -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="alert alert-success">
                            <h5 class="alert-heading">
                                <i class="fas fa-route me-2"></i>Employee Creation Workflow
                            </h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <h6><i class="fas fa-user-tie text-primary me-2"></i>HR Responsibilities:</h6>
                                    <ul class="mb-3">
                                        <li>Fill basic employee information</li>
                                        <li>Create temporary login credentials</li>
                                        <li>Submit for IT approval</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h6><i class="fas fa-laptop-code text-info me-2"></i>IT Responsibilities:</h6>
                                    <ul class="mb-3">
                                        <li>Review employee information</li>
                                        <li>Approve or reject the request</li>
                                        <li>Activate user account</li>
                                        <li>Send login credentials to employee</li>
                                    </ul>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-12">
                                    <h6><i class="fas fa-user text-success me-2"></i>Employee Responsibilities (After Approval):</h6>
                                    <ul class="mb-0">
                                        <li>Login with provided credentials</li>
                                        <li>Change temporary password</li>
                                        <li>Complete personal profile details</li>
                                        <li>Upload required documents</li>
                                        <li>Fill bank and emergency contact information</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="row">
                    <div class="col-12">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="<?php echo e(route('hr.employees.index')); ?>" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Create Employee & User Account
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Password generation function
    function generateSecurePassword() {
        const uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        const lowercase = 'abcdefghijklmnopqrstuvwxyz';
        const numbers = '0123456789';
        const symbols = '!@#$%^&*';
        
        let password = '';
        // Ensure at least one character from each category
        password += uppercase[Math.floor(Math.random() * uppercase.length)];
        password += lowercase[Math.floor(Math.random() * lowercase.length)];
        password += numbers[Math.floor(Math.random() * numbers.length)];
        password += symbols[Math.floor(Math.random() * symbols.length)];
        
        // Fill the rest randomly
        const allChars = uppercase + lowercase + numbers + symbols;
        for (let i = 4; i < 12; i++) {
            password += allChars[Math.floor(Math.random() * allChars.length)];
        }
        
        // Shuffle the password
        return password.split('').sort(() => Math.random() - 0.5).join('');
    }

    // Auto-generate secure password
    const passwordField = $('#password');
    const confirmPasswordField = $('#password_confirmation');
    const generatePasswordBtn = $('#generatePassword');
    
    if (passwordField.length && !passwordField.val()) {
        const generatedPassword = generateSecurePassword();
        passwordField.val(generatedPassword);
        confirmPasswordField.val(generatedPassword);
    }

    // Generate new password button functionality
    generatePasswordBtn.on('click', function() {
        const newPassword = generateSecurePassword();
        passwordField.val(newPassword);
        confirmPasswordField.val(newPassword);
        
        // Show success message
        showPasswordGeneratedMessage();
    });

    // Password validation
    function validatePassword() {
        const password = passwordField.val();
        const confirmPassword = confirmPasswordField.val();
        
        if (password !== confirmPassword) {
            confirmPasswordField[0].setCustomValidity('Passwords do not match');
        } else if (password.length < 8) {
            confirmPasswordField[0].setCustomValidity('Password must be at least 8 characters long');
        } else {
            confirmPasswordField[0].setCustomValidity('');
        }
    }

    passwordField.on('input', validatePassword);
    confirmPasswordField.on('input', validatePassword);

    // Form validation enhancement
    $('form').on('submit', function(e) {
        const requiredFields = $(this).find('[required]');
        let isValid = true;
        
        requiredFields.each(function() {
            if (!$(this).val().trim()) {
                $(this).addClass('is-invalid');
                isValid = false;
            } else {
                $(this).removeClass('is-invalid');
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            showErrorMessage('Please fill all required fields');
        }
    });

    // Helper functions
    function showPasswordGeneratedMessage() {
        const alertDiv = $('<div class="alert alert-success alert-dismissible fade show mt-2">' +
            '<i class="fas fa-check-circle me-2"></i>' +
            '<strong>Success!</strong> New secure password generated.' +
            '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
            '</div>');
        passwordField.parent().append(alertDiv);
        
        // Auto-remove after 3 seconds
        setTimeout(() => {
            alertDiv.remove();
        }, 3000);
    }

    function showErrorMessage(message) {
        const alertDiv = $('<div class="alert alert-danger alert-dismissible fade show">' +
            '<i class="fas fa-exclamation-triangle me-2"></i>' +
            '<strong>Error!</strong> ' + message +
            '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
            '</div>');
        
        $('form').prepend(alertDiv);
        
        // Auto-remove after 5 seconds
        setTimeout(() => {
            alertDiv.remove();
        }, 5000);
    }


    // Auto-focus on first input
    $('input[type="text"]:not([readonly])').first().focus();
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/hr/employees/create.blade.php ENDPATH**/ ?>