

<?php $__env->startSection('styles'); ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <style>
        .filter-card { margin-bottom: 20px; }
        .table-container { margin-top: 20px; }
        .card-header { display: flex; flex-wrap: wrap; gap: 15px; align-items: center; }
        .card-header label { font-weight: 600; }
        .table-responsive { overflow-x: auto; }
        .badge { font-size: 0.75em; }
        .table td { padding: 0.5rem; vertical-align: middle; }
        .btn-group .btn { margin-right: 2px; }

        /* Select2 white theme inside blue header */
        .select2-container--default .select2-selection--single {
            height: 31px;
            border-radius: 4px;
            border: 1px solid #ced4da;
            font-size: 0.875rem;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 29px;
            color: #333;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 29px;
        }
        .select2-container {
            width: 100% !important;
        }
        .select2-dropdown {
            font-size: 0.875rem;
            z-index: 9999;
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid m-0 p-0">
    <div class="row m-0 p-0">
        <!-- Filter Section -->
        <div class="col-12 filter-card m-0 p-0">
    <div class="card shadow-sm m-0 p-0">
        <div class="card-body m-0 p-0">
            <div class="card-header bg-gradient bg-primary text-white">
                <form id="filterForm" method="GET" action="<?php echo e(route('quotations.show')); ?>" class="d-flex flex-wrap gap-2 w-100 align-items-end">

                    <!-- Financial Year -->
                    <div style="min-width:130px;flex:1">
                        <label class="form-label mb-1 text-white fw-semibold" style="font-size:0.78rem"><i class="fas fa-calendar-alt me-1"></i>Financial Year</label>
                        <select class="form-select form-select-sm" id="financial_year" name="financial_year" onchange="this.form.submit()">
                            <?php $__currentLoopData = $financialYears; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $year): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($year); ?>" <?php echo e(request('financial_year', $defaultFinancialYear) == $year ? 'selected' : ''); ?>>
                                    <?php echo e($year); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <!-- Company Name -->
                    <div style="min-width:160px;flex:2">
                        <label class="form-label mb-1 text-white fw-semibold" style="font-size:0.78rem"><i class="fas fa-building me-1"></i>Company</label>
                        <select id="filter_company" name="company" class="filter-select2">
                            <option value="">-- All Companies --</option>
                            <?php $__currentLoopData = $filterCompanies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $company): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($company); ?>" <?php echo e(request('company') == $company ? 'selected' : ''); ?>>
                                    <?php echo e($company); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <!-- Subject (project_name_no) -->
                    <div style="min-width:140px;flex:2">
                        <label class="form-label mb-1 text-white fw-semibold" style="font-size:0.78rem"><i class="fas fa-tag me-1"></i>Subject</label>
                        <input type="text" name="subject" class="form-control form-control-sm"
                               value="<?php echo e(request('subject')); ?>" placeholder="Search subject...">
                    </div>

                    <!-- Wing -->
                    <div style="min-width:120px;flex:1">
                        <label class="form-label mb-1 text-white fw-semibold" style="font-size:0.78rem"><i class="fas fa-layer-group me-1"></i>Wing</label>
                        <select id="filter_wing" name="wing" class="filter-select2">
                            <option value="">-- All Wings --</option>
                            <?php $__currentLoopData = $filterWings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $wing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($wing->id); ?>" <?php echo e(request('wing') == $wing->id ? 'selected' : ''); ?>>
                                    <?php echo e($wing->name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <!-- Department -->
                    <div style="min-width:140px;flex:1">
                        <label class="form-label mb-1 text-white fw-semibold" style="font-size:0.78rem"><i class="fas fa-sitemap me-1"></i>Department</label>
                        <select id="filter_department" name="department" class="filter-select2">
                            <option value="">-- All Departments --</option>
                            <?php $__currentLoopData = $filterDepartments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($dept->id); ?>" <?php echo e(request('department') == $dept->id ? 'selected' : ''); ?>>
                                    <?php echo e($dept->name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <!-- Post -->
                    <div style="min-width:140px;flex:1">
                        <label class="form-label mb-1 text-white fw-semibold" style="font-size:0.78rem"><i class="fas fa-briefcase me-1"></i>Post</label>
                        <select id="filter_post" name="post" class="filter-select2">
                            <option value="">-- All Posts --</option>
                            <?php $__currentLoopData = $filterPosts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($post->id); ?>" <?php echo e(request('post') == $post->id ? 'selected' : ''); ?>>
                                    <?php echo e($post->name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <!-- Created By -->
                    <div style="min-width:140px;flex:1">
                        <label class="form-label mb-1 text-white fw-semibold" style="font-size:0.78rem"><i class="fas fa-user me-1"></i>Created By</label>
                        <select id="filter_created_by" name="created_by" class="filter-select2">
                            <option value="">-- All Users --</option>
                            <?php $__currentLoopData = $filterUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($user->id); ?>" <?php echo e(request('created_by') == $user->id ? 'selected' : ''); ?>>
                                    <?php echo e($user->name); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex gap-1" style="min-width:120px">
                        <button type="submit" class="btn btn-light btn-sm px-3">
                            <i class="fas fa-search me-1"></i>Filter
                        </button>
                        <a href="<?php echo e(route('quotations.show')); ?>" class="btn btn-secondary btn-sm px-3">
                            <i class="fas fa-times me-1"></i>Clear
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
        
        <!-- Quotations Table -->
        <div class="col-12 table-container">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="datatable" class="table table-bordered table-hover table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>Quotation No</th>
                                <th>Company Name</th>
                                <th>Date</th>
                                <th>Subject</th>
                                <th>Wing</th>
                                <th>Department</th>
                                <th>Post</th>
                                <th>Created By</th>
                                <th>Total Amount</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $quotations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $quotation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td><?php echo e($quotation->quotation_no); ?></td>
                                    <td><?php echo e($quotation->company_name); ?></td>
                                    <td><?php echo e(\Carbon\Carbon::parse($quotation->quotation_date)->format('d-m-Y')); ?></td>
                                    <td><?php echo e($quotation->project_name_no); ?></td>
                                    <td>
                                        <?php if($quotation->project_data && $quotation->project_data->assignedWing): ?>
                                            <span class="badge bg-info"><?php echo e($quotation->project_data->assignedWing->name); ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">N/A</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($quotation->project_data && $quotation->project_data->assignedDepartment): ?>
                                            <span class="badge bg-secondary"><?php echo e($quotation->project_data->assignedDepartment->name); ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">N/A</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($quotation->project_data && $quotation->project_data->post): ?>
                                            <span class="badge bg-primary"><?php echo e($quotation->project_data->post->user); ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">N/A</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($quotation->creator): ?>
                                            <span class="text-success">
                                                <i class="fas fa-user"></i> <?php echo e($quotation->creator->name); ?>

                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted">N/A</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end"><?php echo e(number_format((float)$quotation->total_amount, 2)); ?></td>
                                    <td class="text-center">
                                        <?php if($quotation->work_end_date): ?>
                                            <span class="badge bg-primary">
                                                <i class="fas fa-check-double"></i> Completed
                                            </span>
                                        <?php elseif($quotation->work_start_date): ?>
                                            <span class="badge bg-info">
                                                <i class="fas fa-spinner fa-spin"></i> In Progress
                                            </span>
                                        <?php elseif($quotation->authorized == 1): ?>
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-circle"></i> Authorized
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">
                                                <i class="fas fa-clock"></i> Pending
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <?php if(auth()->user()->hasPermission('view_quotations')): ?>
                                                <a href="<?php echo e(route('quotations.print', $quotation->quotation_no)); ?>" 
                                                   class="btn btn-sm btn-primary" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            <?php endif; ?>
                                            
                                            <?php if(auth()->user()->hasPermission('view_quotations')): ?>
                                                <button onclick="showPercentageInput('<?php echo e($quotation->quotation_no); ?>')" 
                                                        class="btn btn-sm btn-info" title="View with Percentage">
                                                    <i class="fas fa-percentage"></i>
                                                </button>
                                            <?php endif; ?>
                                            
                                            <?php if(auth()->user()->hasPermission('view_quotations')): ?>
                                                <a href="<?php echo e(route('quotations.line-items', $quotation->quotation_no)); ?>" 
                                                   class="btn btn-sm btn-success" title="Manage Work & QC">
                                                    <i class="fas fa-tasks"></i>
                                                </a>
                                            <?php endif; ?>

                                            <?php if($quotation->authorized == 1): ?>
                                                <button type="button" 
                                                        class="btn btn-sm btn-dark" 
                                                        title="Work Timeline"
                                                        onclick="showWorkTimelineModal('<?php echo e($quotation->quotation_no); ?>', '<?php echo e($quotation->work_start_date ? $quotation->work_start_date->format('Y-m-d') : ''); ?>', '<?php echo e(addslashes($quotation->work_start_description)); ?>', '<?php echo e($quotation->work_end_date ? $quotation->work_end_date->format('Y-m-d') : ''); ?>', '<?php echo e(addslashes($quotation->work_end_description)); ?>')">
                                                    <i class="fas fa-history"></i>
                                                </button>
                                            <?php endif; ?>
                                            
                                            <?php if (! ($quotation->authorized == 1)): ?>
                                                <?php if(auth()->user()->hasPermission('edit_quotations')): ?>
                                                    <a href="<?php echo e(route('quotations.edit', $quotation->quotation_no)); ?>" 
                                                       class="btn btn-sm btn-warning" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                <?php endif; ?>
                                                
                                                <?php if(auth()->user()->hasPermission('delete_quotations')): ?>
                                                    <form action="<?php echo e(route('quotations.destroy', $quotation->quotation_no)); ?>" 
                                                          method="POST" style="display:inline;">
                                                        <?php echo csrf_field(); ?>
                                                        <?php echo method_field('DELETE'); ?>
                                                        <button type="submit" class="btn btn-sm btn-danger"
                                                                onclick="return confirm('Are you sure to delete this quotation?')"
                                                                title="Delete">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="mt-3">
                        <?php echo e($quotations->links()); ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Percentage Input Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="percentageForm" method="GET">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="exampleModalLabel">SUPPORTING QUOTATION</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    
                    <div class="mb-3">
                        <label for="percentage" class="form-label">Percentage</label>
                        <input type="number" class="form-control" name="percentage" id="percentage">
                    </div>
                    
                    <div class="mb-3">
                        <label for="company_option" class="form-label">Company Name</label>
                        <select id="company_option" class="form-select" name="option" required>
                            <option value="vishwakarma enterprises">Vishwakarma</option>
                            <option value="M & S">M & S</option>
                            <option value="ANB">ANB</option>
                            <option value="shreeyaan enterprises">Shreeyaan</option>
                            <option value="digital engineering enterprises">Digital</option>
                            <option value="bijyaantek pvt ltd">Bijyaantek</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="format" class="form-label">Quotation Format</label>
                        <select id="format" class="form-select" name="format" required>
                            <?php for($i = 1; $i <= 10; $i++): ?>
                                <option value="<?php echo e($i); ?>">Format <?php echo e($i); ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="format" class="form-label">Inquiry Number</label>
                        <input type="number" class="form-control" name="inquiry_no" id="inquiry_no">
                    </div>
                    <div class="mb-3">
                        <label for="format" class="form-label">Inquiry Data</label>
                        <input type="date" class="form-control" name="inquiry_date" id="inquiry_date">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">View Quotation</button>
                </div>
            </div>
        </form>
    </div>
</div>
<!-- Work Timeline Modal -->
<div class="modal fade" id="workTimelineModal" tabindex="-1" aria-labelledby="workTimelineModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title" id="workTimelineModalLabel">WORK TIMELINE - <span id="modalQuotationNo"></span></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="workTimelineForm">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="quotation_no" id="timelineQuotationNo">
                <div class="modal-body">
                    <div class="row">
                        <!-- Start Work Section -->
                        <div class="col-md-6 border-end">
                            <h6 class="fw-bold text-primary mb-3"><i class="fas fa-play-circle me-2"></i>Work Initialization</h6>
                            <div class="mb-3">
                                <label for="work_start_date" class="form-label">Work Start Date</label>
                                <input type="date" class="form-control" name="work_start_date" id="work_start_date">
                            </div>
                            <div class="mb-3">
                                <label for="work_start_description" class="form-label">Start Description</label>
                                <textarea class="form-control" name="work_start_description" id="work_start_description" rows="4" placeholder="Mention work start details..."></textarea>
                            </div>
                        </div>

                        <!-- End Work Section -->
                        <div class="col-md-6" id="workEndSection" style="display:none;">
                            <h6 class="fw-bold text-success mb-3"><i class="fas fa-check-double me-2"></i>Work Completion</h6>
                            <div class="mb-3">
                                <label for="work_end_date" class="form-label">Work End Date</label>
                                <input type="date" class="form-control" name="work_end_date" id="work_end_date">
                            </div>
                            <div class="mb-3">
                                <label for="work_end_description" class="form-label">End Description</label>
                                <textarea class="form-control" name="work_end_description" id="work_end_description" rows="4" placeholder="Mention work completion details..."></textarea>
                            </div>
                        </div>
                        <div class="col-md-6 text-center py-5" id="workEndPlaceholder">
                            <div class="mt-4">
                                <i class="fas fa-lock text-muted fa-3x mb-3"></i>
                                <p class="text-muted">Start date must be set first to enable end date.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update Timeline</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>

<script>
$(document).ready(function() {
    $('#datatable').DataTable({
        dom: 'Bfrtip',
        buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
        responsive: true,
        pageLength: 25,
        lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
        order: []
    });

    // Initialize Select2 for all filter dropdowns
    $('.filter-select2').select2({
        placeholder: 'Search...',
        allowClear: true,
        width: '100%',
        dropdownAutoWidth: false
    });
});

// Show percentage modal
function showPercentageInput(quotationNo) {
    let url = "<?php echo e(url('/quotations/print-with-percentage')); ?>/" + quotationNo;
    $('#percentageForm').attr('action', url);
    $('#exampleModal').modal('show');
}
function showWorkTimelineModal(quotationNo, startDate, startDesc, endDate, endDesc) {
    $('#modalQuotationNo').text(quotationNo);
    $('#timelineQuotationNo').val(quotationNo);
    $('#work_start_date').val(startDate);
    $('#work_start_description').val(startDesc);
    $('#work_end_date').val(endDate);
    $('#work_end_description').val(endDesc);

    if (startDate) {
        $('#workEndSection').show();
        $('#workEndPlaceholder').hide();
    } else {
        $('#workEndSection').hide();
        $('#workEndPlaceholder').show();
    }

    $('#workTimelineModal').modal('show');
}

$('#workTimelineForm').on('submit', function(e) {
    e.preventDefault();
    $.ajax({
        url: "<?php echo e(route('quotations.update-work-timeline')); ?>",
        method: "POST",
        data: $(this).serialize(),
        success: function(response) {
            if (response.success) {
                alert(response.message);
                location.reload();
            }
        },
        error: function(xhr) {
            alert('Something went wrong. Please try again.');
        }
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/quotations/quotation_show.blade.php ENDPATH**/ ?>