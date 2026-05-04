

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">My Profile Details</h1>
        <div class="d-flex gap-2">
            <a href="<?php echo e(route('employee.portal.index')); ?>" class="btn btn-secondary shadow-sm">
                <i class="fas fa-arrow-left fa-sm text-white-50 me-2"></i>Dashboard
            </a>
            <a href="<?php echo e(route('employee.portal.profile')); ?>" class="btn btn-primary shadow-sm">
                <i class="fas fa-user-edit fa-sm text-white-50 me-2"></i>Update Profile
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Sidebar: Profile Photo & Key Info -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4 border-bottom-primary">
                <div class="card-body text-center">
                    <div class="mb-4">
                        <?php if($employee->passport_photo): ?>
                            <img class="img-profile rounded-circle img-thumbnail shadow" src="<?php echo e(asset('storage/' . $employee->passport_photo)); ?>" style="width: 180px; height: 180px; object-fit: cover; border: 5px solid #fff;">
                        <?php else: ?>
                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto shadow-sm" style="width: 180px; height: 180px; border: 5px solid #fff;">
                                <i class="fas fa-user fa-6x text-gray-300"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <h3 class="font-weight-bold text-gray-900 mb-1"><?php echo e($employee->name); ?></h3>
                    <p class="text-primary font-weight-bold mb-3"><?php echo e($employee->designation); ?></p>
                    
                    <div class="row no-gutters mb-3">
                        <div class="col-6 text-start ps-3">
                            <small class="text-xs font-weight-bold text-uppercase text-muted">Employee ID</small>
                            <div class="h6 mb-0 font-weight-bold text-gray-800"><?php echo e($employee->employee_id); ?></div>
                        </div>
                        <div class="col-6 text-start ps-3 border-start">
                            <small class="text-xs font-weight-bold text-uppercase text-muted">Status</small>
                            <div>
                                <span class="badge <?php echo e($employee->status === 'active' ? 'bg-success' : 'bg-danger'); ?> px-2 py-1">
                                    <?php echo e(ucfirst($employee->status)); ?>

                                </span>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="text-start px-3">
                        <div class="mb-3">
                            <small class="text-xs font-weight-bold text-uppercase text-muted">Department</small>
                            <div class="text-gray-800"><i class="fas fa-building me-2 text-primary-50"></i><?php echo e($employee->department->name ?? 'N/A'); ?></div>
                        </div>
                        <div class="mb-3">
                            <small class="text-xs font-weight-bold text-uppercase text-muted">Location</small>
                            <div class="text-gray-800"><i class="fas fa-map-marker-alt me-2 text-primary-50"></i><?php echo e($employee->location->name ?? 'N/A'); ?></div>
                        </div>
                        <div class="mb-3">
                            <small class="text-xs font-weight-bold text-uppercase text-muted">Joining Date</small>
                            <div class="text-gray-800"><i class="fas fa-calendar-alt me-2 text-primary-50"></i><?php echo e($employee->date_of_joining?->format('d M, Y') ?? 'N/A'); ?></div>
                        </div>
                        <div class="mb-0">
                            <small class="text-xs font-weight-bold text-uppercase text-muted">Reporting Manager</small>
                            <div class="text-gray-800"><i class="fas fa-user-tie me-2 text-primary-50"></i><?php echo e($employee->manager->name ?? 'Company Admin'); ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Qualification & Role Card -->
            <div class="card shadow mb-4 border-left-info">
                <div class="card-header py-3 bg-white">
                    <h6 class="m-0 font-weight-bold text-info"><i class="fas fa-graduation-cap me-2"></i>Professional Info</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-xs font-weight-bold text-uppercase text-muted">Qualification</small>
                        <div class="text-gray-800"><?php echo e($employee->qualification ?: 'N/A'); ?></div>
                    </div>
                    <div class="mb-0">
                        <small class="text-xs font-weight-bold text-uppercase text-muted">Portal Role</small>
                        <div class="text-gray-800"><?php echo e($employee->role->name ?? 'Employee'); ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content: Detailed Information -->
        <div class="col-xl-8 col-lg-7">
            <!-- Personal Details -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-white">
                    <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-user-circle me-2"></i>Personal Details</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <small class="text-xs font-weight-bold text-uppercase text-muted">Gender</small>
                            <div class="text-gray-800 font-weight-bold"><?php echo e(ucfirst($employee->gender) ?: 'N/A'); ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <small class="text-xs font-weight-bold text-uppercase text-muted">Date of Birth</small>
                            <div class="text-gray-800 font-weight-bold"><?php echo e($employee->date_of_birth?->format('d M, Y') ?: 'N/A'); ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <small class="text-xs font-weight-bold text-uppercase text-muted">Blood Group</small>
                            <div class="text-gray-800 font-weight-bold"><?php echo e($employee->blood_group ?: 'N/A'); ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <small class="text-xs font-weight-bold text-uppercase text-muted">Father's Name</small>
                            <div class="text-gray-800 font-weight-bold"><?php echo e($employee->father_name ?: 'N/A'); ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <small class="text-xs font-weight-bold text-uppercase text-muted">Nationality</small>
                            <div class="text-gray-800 font-weight-bold"><?php echo e($employee->nationality ?: 'Indian'); ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <small class="text-xs font-weight-bold text-uppercase text-muted">Marital Status</small>
                            <div class="text-gray-800 font-weight-bold"><?php echo e(ucfirst($employee->marital_status) ?: 'N/A'); ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="card shadow mb-4 border-left-success">
                <div class="card-header py-3 bg-white">
                    <h6 class="m-0 font-weight-bold text-success"><i class="fas fa-address-book me-2"></i>Contact Information</h6>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <small class="text-xs font-weight-bold text-uppercase text-muted">Primary Email</small>
                            <div class="text-gray-800 font-weight-bold"><?php echo e($employee->email); ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <small class="text-xs font-weight-bold text-uppercase text-muted">Contact Phone</small>
                            <div class="text-gray-800 font-weight-bold"><?php echo e($employee->phone ?: 'N/A'); ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <small class="text-xs font-weight-bold text-uppercase text-muted">Regular Mobile</small>
                            <div class="text-gray-800 font-weight-bold"><?php echo e($employee->mobile_regular ?: 'N/A'); ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <small class="text-xs font-weight-bold text-uppercase text-muted">Emergency Mobile</small>
                            <div class="text-gray-800 font-weight-bold"><?php echo e($employee->mobile_emergency ?: 'N/A'); ?></div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <small class="text-xs font-weight-bold text-uppercase text-muted">Present Address (Current)</small>
                            <div class="text-gray-800 small"><?php echo e($employee->present_address ?: 'N/A'); ?></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <small class="text-xs font-weight-bold text-uppercase text-muted">Permanent Address</small>
                            <div class="text-gray-800 small"><?php echo e($employee->permanent_address ?: 'N/A'); ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Identifiers & Bank Details -->
            <div class="row">
                <div class="col-lg-6">
                    <div class="card shadow mb-4 border-left-warning">
                        <div class="card-header py-3 bg-white">
                            <h6 class="m-0 font-weight-bold text-warning"><i class="fas fa-id-card me-2"></i>Identification</h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <small class="text-xs font-weight-bold text-uppercase text-muted">Aadhar Number</small>
                                <div class="text-gray-800 font-weight-bold"><?php echo e($employee->aadhar_number ?: 'N/A'); ?></div>
                            </div>
                            <div class="mb-3">
                                <small class="text-xs font-weight-bold text-uppercase text-muted">PAN Card Number</small>
                                <div class="text-gray-800 font-weight-bold text-uppercase"><?php echo e($employee->pan_number ?: 'N/A'); ?></div>
                            </div>
                            <div class="mb-3">
                                <small class="text-xs font-weight-bold text-uppercase text-muted">UAN (Universal Account Number)</small>
                                <div class="text-gray-800 font-weight-bold"><?php echo e($employee->uan ?: 'N/A'); ?></div>
                            </div>
                            <div class="mb-0">
                                <small class="text-xs font-weight-bold text-uppercase text-muted">ESIC ID</small>
                                <div class="text-gray-800 font-weight-bold"><?php echo e($employee->esic ?: 'N/A'); ?></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card shadow mb-4 border-left-dark">
                        <div class="card-header py-3 bg-white">
                            <h6 class="m-0 font-weight-bold text-dark"><i class="fas fa-university me-2"></i>Bank Details</h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <small class="text-xs font-weight-bold text-uppercase text-muted">Bank Name</small>
                                <div class="text-gray-800 font-weight-bold"><?php echo e($employee->bank_name ?: 'N/A'); ?></div>
                            </div>
                            <div class="mb-3">
                                <small class="text-xs font-weight-bold text-uppercase text-muted">Account Number</small>
                                <div class="text-gray-800 font-weight-bold"><?php echo e($employee->bank_account_number ?: 'N/A'); ?></div>
                            </div>
                            <div class="mb-3">
                                <small class="text-xs font-weight-bold text-uppercase text-muted">IFSC Code</small>
                                <div class="text-gray-800 font-weight-bold text-uppercase"><?php echo e($employee->ifsc_code ?: 'N/A'); ?></div>
                            </div>
                            <div class="mb-0">
                                <small class="text-xs font-weight-bold text-uppercase text-muted">Branch</small>
                                <div class="text-gray-800 font-weight-bold"><?php echo e($employee->branch_name ?: 'N/A'); ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Nominee & Emergency -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-white">
                    <h6 class="m-0 font-weight-bold text-secondary"><i class="fas fa-users me-2"></i>Nominee & Emergency Contact</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <small class="text-xs font-weight-bold text-uppercase text-muted">Nominee Name</small>
                            <div class="text-gray-800 font-weight-bold"><?php echo e($employee->nominee_name ?: 'N/A'); ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <small class="text-xs font-weight-bold text-uppercase text-muted">Nominee Relation</small>
                            <div class="text-gray-800 font-weight-bold"><?php echo e($employee->nominee_relation ?: 'N/A'); ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <small class="text-xs font-weight-bold text-uppercase text-muted">Nominee Aadhar</small>
                            <div class="text-gray-800 font-weight-bold"><?php echo e($employee->nominee_aadhar ?: 'N/A'); ?></div>
                        </div>
                        <div class="col-md-6">
                            <hr class="d-md-none">
                            <small class="text-xs font-weight-bold text-uppercase text-muted">Emergency Contact Person</small>
                            <div class="text-gray-800 font-weight-bold"><?php echo e($employee->emergency_contact ?: 'N/A'); ?></div>
                        </div>
                        <div class="col-md-6">
                            <small class="text-xs font-weight-bold text-uppercase text-muted">Emergency Phone</small>
                            <div class="text-gray-800 font-weight-bold text-danger"><?php echo e($employee->emergency_phone ?: 'N/A'); ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .img-profile {
        transition: transform 0.3s ease;
    }
    .img-profile:hover {
        transform: scale(1.05);
    }
    .border-left-info { border-left: .25rem solid #36b9cc!important; }
    .border-left-success { border-left: .25rem solid #1cc88a!important; }
    .border-left-warning { border-left: .25rem solid #f6c23e!important; }
    .border-left-dark { border-left: .25rem solid #5a5c69!important; }
    .text-primary-50 { color: rgba(78, 115, 223, 0.5); }
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/employee/portal/show.blade.php ENDPATH**/ ?>