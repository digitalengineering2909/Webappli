

<?php $__env->startSection('styles'); ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    <style>
        .line-item-card {
            margin-bottom: 20px;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            overflow: hidden;
        }
        .line-item-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            font-weight: 600;
        }
        .line-item-body {
            padding: 15px;
            background: #f8f9fa;
        }
        .work-item-table {
            margin-top: 15px;
            background: white;
            border-radius: 6px;
            overflow: hidden;
        }
        .work-item-table table {
            margin-bottom: 0;
        }
        .btn-action {
            margin-right: 5px;
        }
        .quotation-info {
            background: #e3f2fd;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        /* Select2 Custom Styles */
        .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__rendered {
            max-height: 120px;
            overflow-y: auto;
        }
        
        .select2-dropdown {
            z-index: 9999 !important;
        }
        
        .select2-results__option {
            padding: 6px 12px;
        }
        
        .select2-results__option--highlighted {
            background-color: #0dcaf0 !important;
        }
        
        .employee-option {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .employee-option input[type="checkbox"] {
            margin: 0;
        }
        
        /* Modal backdrop blur */
        .modal-backdrop.show {
            backdrop-filter: blur(3px);
        }
        
        /* When assignment modal is open, blur the work items modal */
        #assignmentModal.show ~ #workItemsViewModal .modal-dialog,
        body:has(#assignmentModal.show) #workItemsViewModal .modal-dialog {
            filter: blur(4px);
            transition: filter 0.3s ease;
        }
        
        .modal-stack-blur {
            filter: blur(4px) !important;
            transition: filter 0.3s ease;
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid m-0 p-0">
    <div class="row m-0 p-0">
        <div class="col-12">
            <!-- Quotation Info -->
            <div class="quotation-info">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="mb-3">
                            <i class="fas fa-file-invoice"></i> 
                            Quotation: <strong><?php echo e($quotation->quotation_no); ?></strong>
                        </h4>
                        <p class="mb-1"><strong>Company:</strong> <?php echo e($quotation->company_name); ?></p>
                        <p class="mb-1"><strong>Project:</strong> <?php echo e($quotation->project_name_no); ?></p>
                    </div>
                    <div class="col-md-6 text-end">
                        <p class="mb-1"><strong>Date:</strong> <?php echo e(\Carbon\Carbon::parse($quotation->quotation_date)->format('d-m-Y')); ?></p>
                        <p class="mb-1"><strong>Total Amount:</strong> ₹<?php echo e(number_format((float)$quotation->total_amount, 2)); ?></p>
                        <a href="<?php echo e(route('quotations.show')); ?>" class="btn btn-secondary mt-2">
                            <i class="fas fa-arrow-left"></i> Back to Quotations
                        </a>
                    </div>
                </div>
            </div>

            <!-- Line Items -->
            <h5 class="mb-3">
                <i class="fas fa-list"></i> 
                Line Items (<?php echo e($items->count()); ?>)
            </h5>

            <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="line-item-card" data-item-id="<?php echo e($item->id); ?>">
                    <div class="line-item-header">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <span class="badge bg-light text-dark me-2">#<?php echo e($index + 1); ?></span>
                                <strong><?php echo e($item->description); ?></strong>
                            </div>
                            <div class="col-md-4 text-end">
                                <span class="badge bg-light text-dark me-2">Qty: <?php echo e($item->quantity); ?></span>
                                <span class="badge bg-light text-dark">₹<?php echo e(number_format((float)$item->total_amount, 2)); ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="line-item-body">
                        <!-- Item Details -->
                        <div class="row mb-3">
                            <div class="col-md-3">
                                <small class="text-muted d-block">Category</small>
                                <strong><?php echo e($item->item_category ?? 'N/A'); ?></strong>
                            </div>
                            <div class="col-md-3">
                                <small class="text-muted d-block">Subcategory</small>
                                <strong><?php echo e($item->item_subcategory ?? 'N/A'); ?></strong>
                            </div>
                            <div class="col-md-3">
                                <small class="text-muted d-block">Brand</small>
                                <strong><?php echo e($item->brand ?? 'N/A'); ?></strong>
                            </div>
                            <div class="col-md-3">
                                <small class="text-muted d-block">HSN</small>
                                <strong><?php echo e($item->hsn ?? 'N/A'); ?></strong>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-2 mb-3">
                            <button class="btn btn-primary btn-action" onclick="openWorkManageModal(<?php echo e($item->id); ?>, '<?php echo e(addslashes($item->description)); ?>')">
                                <i class="fas fa-tools"></i> Work Manage
                            </button>
                            <button class="btn btn-info btn-action" onclick="openWorkItemsModal(<?php echo e($item->id); ?>, '<?php echo e(addslashes($item->description)); ?>')">
                                <i class="fas fa-list"></i> View Work Items (<?php echo e($item->workItems ? $item->workItems->count() : 0); ?>)
                            </button>
                            <button class="btn btn-warning btn-action" onclick="openQCModal(<?php echo e($item->id); ?>, '<?php echo e(addslashes($item->description)); ?>')">
                                <i class="fas fa-check-circle"></i> QC
                            </button>
                        </div>

                        <!-- Work Items Summary -->
                        <?php if($item->workItems && $item->workItems->count() > 0): ?>
                            <div class="alert alert-success mb-0">
                                <i class="fas fa-check-circle"></i> 
                                <strong><?php echo e($item->workItems->count()); ?></strong> work item(s) added. 
                                <a href="javascript:void(0)" onclick="openWorkItemsModal(<?php echo e($item->id); ?>, '<?php echo e(addslashes($item->description)); ?>')" class="alert-link">Click here to view</a>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info mb-0">
                                <i class="fas fa-info-circle"></i> No work items added yet. Click "Work Manage" to add materials or services.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i> No line items found for this quotation.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Work Manage Modal -->
<div class="modal fade" id="workManageModal" tabindex="-1" aria-labelledby="workManageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="workManageModalLabel">
                    <i class="fas fa-tools"></i> Work Manage
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="workManageForm">
                    <input type="hidden" id="work_quotation_item_id" name="quotation_item_id">
                    <input type="hidden" id="work_quotation_no" name="quotation_no" value="<?php echo e($quotation->quotation_no); ?>">
                    
                    <div class="mb-3">
                        <label class="text-muted d-block mb-1">Line Item</label>
                        <strong id="work_line_item_description" class="text-primary"></strong>
                    </div>

                    <!-- Type Selection: Materials or Services -->
                    <div class="mb-3">
                        <label class="form-label">Type <span class="text-danger">*</span></label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="work_type" id="work_type_materials" value="materials" checked>
                                <label class="form-check-label" for="work_type_materials">
                                    <i class="fas fa-boxes"></i> Materials
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="work_type" id="work_type_services" value="services">
                                <label class="form-check-label" for="work_type_services">
                                    <i class="fas fa-concierge-bell"></i> Services
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="work_item_description" class="form-label">Item Description <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="work_item_description" name="item_description" rows="2" required placeholder="Enter material/item description"></textarea>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="work_model_no" class="form-label">Model Number</label>
                            <input type="text" class="form-control" id="work_model_no" name="model_no" placeholder="Enter model number">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="work_qty" class="form-label">Quantity <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="work_qty" name="qty" step="0.01" min="0.01" value="1" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="work_denom" class="form-label">Denom</label>
                            <select class="form-select" id="work_denom" name="denom">
                                <option value="">Select Denom</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="work_remarks" class="form-label">Remarks</label>
                            <input type="text" class="form-control" id="work_remarks" name="remarks" placeholder="Any additional remarks">
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add Work Item
                        </button>
                    </div>
                </form>

                <!-- Recent Work Items for this line item -->
                <div id="work_items_list" class="mt-4" style="display: none;">
                    <h6 class="border-bottom pb-2">Recently Added Work Items</h6>
                    <div id="work_items_container"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- QC Modal (Placeholder for future implementation) -->
<div class="modal fade" id="qcModal" tabindex="-1" aria-labelledby="qcModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="qcModalLabel">
                    <i class="fas fa-check-circle"></i> Quality Check (QC)
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> 
                    <strong>Coming Soon!</strong><br>
                    
                </div>
                <div class="mb-3">
                    <label class="text-muted d-block mb-1">Line Item</label>
                    <strong id="qc_line_item_description" class="text-warning"></strong>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Work Items View Modal with Filters -->
<div class="modal fade" id="workItemsViewModal" tabindex="-1" aria-labelledby="workItemsViewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="workItemsViewModalLabel">
                    <i class="fas fa-list"></i> Work Items
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="text-muted d-block mb-1">Line Item</label>
                    <strong id="view_work_line_item_description" class="text-info"></strong>
                </div>

                <!-- Filters -->
                <div class="card mb-3">
                    <div class="card-body">
                        <h6 class="mb-3"><i class="fas fa-filter"></i> Filters</h6>
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label for="filter_type" class="form-label">Type</label>
                                <select class="form-select" id="filter_type" onchange="applyWorkItemsFilters()">
                                    <option value="all">All Types</option>
                                    <option value="materials">Materials</option>
                                    <option value="services">Services</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="filter_search" class="form-label">Search</label>
                                <input type="text" class="form-control" id="filter_search" placeholder="Search description, model, remarks..." onkeyup="applyWorkItemsFilters()">
                            </div>
                            <div class="col-md-2">
                                <label for="filter_date_from" class="form-label">From Date</label>
                                <input type="date" class="form-control" id="filter_date_from" onchange="applyWorkItemsFilters()">
                            </div>
                            <div class="col-md-2">
                                <label for="filter_date_to" class="form-label">To Date</label>
                                <input type="date" class="form-control" id="filter_date_to" onchange="applyWorkItemsFilters()">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">&nbsp;</label>
                                <button class="btn btn-secondary w-100" onclick="clearWorkItemsFilters()">
                                    <i class="fas fa-times"></i> Clear
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Work Items Table -->
                <div id="work_items_view_container">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>

                <!-- Summary Stats -->
                <div id="work_items_stats" class="mt-3" style="display: none;">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="alert alert-primary mb-0">
                                <i class="fas fa-boxes"></i> 
                                <strong>Materials:</strong> <span id="stats_materials_count">0</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="alert alert-info mb-0">
                                <i class="fas fa-concierge-bell"></i> 
                                <strong>Services:</strong> <span id="stats_services_count">0</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="alert alert-success mb-0">
                                <i class="fas fa-list"></i> 
                                <strong>Total:</strong> <span id="stats_total_count">0</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Close
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Assignment Modal -->
<div class="modal fade" id="assignmentModal" tabindex="-1" aria-labelledby="assignmentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="assignmentModalLabel">
                    <i class="fas fa-user-plus"></i> Assign Work Item
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="assignmentForm">
                    <input type="hidden" id="assign_work_item_id" name="work_item_id">
                    <input type="hidden" id="assign_quotation_item_id" name="quotation_item_id">
                    
                    <div class="mb-3">
                        <label class="text-muted d-block mb-1">Work Item</label>
                        <strong id="assign_work_item_description" class="text-info"></strong>
                    </div>

                    <div class="mb-3">
                        <label for="assign_date" class="form-label">Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="assign_date" name="assign_date" required>
                    </div>

                    <div class="mb-3">
                        <label for="assign_employees" class="form-label">Select Employees <span class="text-danger">*</span></label>
                        <select class="form-select" id="assign_employees" name="employee_ids[]" multiple required style="width: 100%;">
                            <option value="">Loading employees...</option>
                        </select>
                        <small class="text-muted">Type to search and select multiple employees</small>
                    </div>

                    <div class="mb-3">
                        <label for="assign_description" class="form-label">Description <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="assign_description" name="description" rows="3" required placeholder="Enter assignment description"></textarea>
                    </div>

                    <div class="text-end">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-info">
                            <i class="fas fa-save"></i> Save Assignment
                        </button>
                    </div>
                </form>

                <!-- Existing Assignments -->
                <div id="assignments_list" class="mt-4" style="display: none;">
                    <h6 class="border-bottom pb-2">
                        <i class="fas fa-list"></i> Existing Assignments
                    </h6>
                    <div id="assignments_container"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
let currentQuotationItemId = null;
let allWorkItems = [];

// Open Work Manage Modal
function openWorkManageModal(itemId, itemDescription) {
    currentQuotationItemId = itemId;
    $('#work_quotation_item_id').val(itemId);
    $('#work_line_item_description').text(itemDescription);
    
    // Reset form
    $('#workManageForm')[0].reset();
    $('#work_quotation_item_id').val(itemId);
    $('#work_quotation_no').val('<?php echo e($quotation->quotation_no); ?>');
    $('#work_qty').val(1);
    
    // Load denoms
    loadDenoms();
    
    // Load existing work items
    loadWorkItems(itemId);
    
    // Show modal
    $('#workManageModal').modal('show');
}

// Open Work Items View Modal
function openWorkItemsModal(itemId, itemDescription) {
    currentQuotationItemId = itemId;
    $('#view_work_line_item_description').text(itemDescription);
    
    // Reset filters
    $('#filter_type').val('all');
    $('#filter_search').val('');
    $('#filter_date_from').val('');
    $('#filter_date_to').val('');
    
    // Load work items
    loadWorkItemsForView(itemId);
    
    // Show modal
    $('#workItemsViewModal').modal('show');
}

// Load Work Items for View Modal
function loadWorkItemsForView(itemId) {
    $('#work_items_view_container').html('<div class="text-center py-4"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>');
    
    $.ajax({
        url: '<?php echo e(route("quotations.work-items.get", ":id")); ?>'.replace(':id', itemId),
        method: 'GET',
        success: function(response) {
            if (response.success) {
                allWorkItems = response.work_items;
                displayWorkItemsWithFilters(allWorkItems);
                updateWorkItemsStats(allWorkItems);
            } else {
                $('#work_items_view_container').html('<div class="alert alert-warning"><i class="fas fa-exclamation-triangle"></i> No work items found.</div>');
                $('#work_items_stats').hide();
            }
        },
        error: function() {
            $('#work_items_view_container').html('<div class="alert alert-danger"><i class="fas fa-times-circle"></i> Error loading work items.</div>');
            $('#work_items_stats').hide();
        }
    });
}

// Display Work Items with Filters
function displayWorkItemsWithFilters(items) {
    if (items.length === 0) {
        $('#work_items_view_container').html('<div class="alert alert-info"><i class="fas fa-info-circle"></i> No work items match your filters.</div>');
        return;
    }
    
    const isAdmin = <?php echo e(auth()->user()->isAdmin() ? 'true' : 'false'); ?>;
    const isHR = <?php echo e(auth()->user()->hasRole('HR') ? 'true' : 'false'); ?>;
    
    let html = '<div class="table-responsive"><table class="table table-bordered table-hover">';
    html += '<thead class="table-info">';
    html += '<tr><th>#</th><th>Type</th><th>Description</th><th>Model</th><th>Denom</th><th>Qty</th><th>Remarks</th><th>Added Date</th>';
    
    if (isAdmin || isHR) {
        html += '<th>Action</th>';
    }
    
    html += '</tr></thead>';
    html += '<tbody>';
    
    items.forEach(function(item, index) {
        html += '<tr>';
        html += '<td>' + (index + 1) + '</td>';
        
        const typeBadge = item.work_type === 'services' 
            ? '<span class="badge bg-info"><i class="fas fa-concierge-bell"></i> Services</span>' 
            : '<span class="badge bg-primary"><i class="fas fa-boxes"></i> Materials</span>';
        html += '<td>' + typeBadge + '</td>';
        
        html += '<td>' + item.item_description + '</td>';
        html += '<td>' + (item.model_no || '-') + '</td>';
        html += '<td>' + (item.denom_name || '-') + '</td>';
        html += '<td>' + item.qty + '</td>';
        html += '<td>' + (item.remarks || '-') + '</td>';
        html += '<td>' + formatDateTime(item.created_at) + '</td>';
        
        if (isAdmin || isHR) {
            html += '<td class="text-center">';
            html += '<button class="btn btn-sm btn-info me-1" onclick="openAssignmentModal(' + item.id + ', ' + currentQuotationItemId + ', \'' + item.item_description.replace(/'/g, "\\'") + '\')" title="Assign">';
            html += '<i class="fas fa-user-plus"></i>';
            html += '</button>';
            html += '<button class="btn btn-sm btn-danger" onclick="deleteWorkItem(' + item.id + ', ' + currentQuotationItemId + ')" title="Delete">';
            html += '<i class="fas fa-trash"></i>';
            html += '</button>';
            html += '</td>';
        }
        
        html += '</tr>';
    });
    
    html += '</tbody></table></div>';
    $('#work_items_view_container').html(html);
}

// Apply Filters
function applyWorkItemsFilters() {
    const typeFilter = $('#filter_type').val();
    const searchFilter = $('#filter_search').val().toLowerCase();
    const dateFromFilter = $('#filter_date_from').val();
    const dateToFilter = $('#filter_date_to').val();
    
    let filteredItems = allWorkItems.filter(function(item) {
        // Type filter
        if (typeFilter !== 'all' && item.work_type !== typeFilter) {
            return false;
        }
        
        // Search filter
        if (searchFilter) {
            const searchText = (item.item_description + ' ' + (item.model_no || '') + ' ' + (item.remarks || '')).toLowerCase();
            if (searchText.indexOf(searchFilter) === -1) {
                return false;
            }
        }
        
        // Date filters
        if (dateFromFilter || dateToFilter) {
            // Parse the created_at date from database format (YYYY-MM-DD HH:MM:SS)
            const itemDateStr = item.created_at;
            const itemDate = new Date(itemDateStr.replace(/-/g, '/').replace('T', ' '));
            
            // Check From Date
            if (dateFromFilter) {
                const filterFromDate = new Date(dateFromFilter.replace(/-/g, '/'));
                filterFromDate.setHours(0, 0, 0, 0);
                if (itemDate < filterFromDate) {
                    return false;
                }
            }
            
            // Check To Date
            if (dateToFilter) {
                const filterToDate = new Date(dateToFilter.replace(/-/g, '/'));
                filterToDate.setHours(23, 59, 59, 999);
                if (itemDate > filterToDate) {
                    return false;
                }
            }
        }
        
        return true;
    });
    
    displayWorkItemsWithFilters(filteredItems);
    updateWorkItemsStats(filteredItems);
}

// Clear Filters
function clearWorkItemsFilters() {
    $('#filter_type').val('all');
    $('#filter_search').val('');
    $('#filter_date_from').val('');
    $('#filter_date_to').val('');
    applyWorkItemsFilters();
}

// Update Work Items Stats
function updateWorkItemsStats(items) {
    const materialsCount = items.filter(item => item.work_type === 'materials').length;
    const servicesCount = items.filter(item => item.work_type === 'services').length;
    
    $('#stats_materials_count').text(materialsCount);
    $('#stats_services_count').text(servicesCount);
    $('#stats_total_count').text(items.length);
    $('#work_items_stats').show();
}

// Format DateTime
function formatDateTime(datetime) {
    const date = new Date(datetime);
    const day = String(date.getDate()).padStart(2, '0');
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const year = date.getFullYear();
    const hours = String(date.getHours()).padStart(2, '0');
    const minutes = String(date.getMinutes()).padStart(2, '0');
    return day + '-' + month + '-' + year + ' ' + hours + ':' + minutes;
}

// Open Assignment Modal
function openAssignmentModal(workItemId, quotationItemId, itemDescription) {
    $('#assign_work_item_id').val(workItemId);
    $('#assign_quotation_item_id').val(quotationItemId);
    $('#assign_work_item_description').text(itemDescription);
    
    // Reset form
    $('#assignmentForm')[0].reset();
    $('#assign_work_item_id').val(workItemId);
    $('#assign_quotation_item_id').val(quotationItemId);
    
    // Set today's date as default
    const today = new Date().toISOString().split('T')[0];
    $('#assign_date').val(today);
    
    // Load employees
    loadEmployees();
    
    // Load existing assignments
    loadAssignments(workItemId);
    
    // Show modal
    $('#assignmentModal').modal('show');
    
    // Blur the background modal
    $('#workItemsViewModal .modal-dialog').addClass('modal-stack-blur');
}

// When assignment modal is hidden, remove blur
$('#assignmentModal').on('hidden.bs.modal', function () {
    $('#workItemsViewModal .modal-dialog').removeClass('modal-stack-blur');
});

// Load Employees
function loadEmployees() {
    $.ajax({
        url: '<?php echo e(route("quotations.employees.get")); ?>',
        method: 'GET',
        success: function(response) {
            if (response.success && response.employees.length > 0) {
                // Destroy existing Select2 if exists
                if ($('#assign_employees').hasClass('select2-hidden-accessible')) {
                    $('#assign_employees').select2('destroy');
                }
                
                // Clear options
                $('#assign_employees').empty();
                
                // Add employees
                response.employees.forEach(function(emp) {
                    const option = new Option(emp.name + ' (' + emp.email + ')', emp.id, false, false);
                    $('#assign_employees').append(option);
                });
                
                // Initialize Select2
                $('#assign_employees').select2({
                    theme: 'bootstrap-5',
                    placeholder: 'Search and select employees',
                    allowClear: true,
                    closeOnSelect: false,
                    width: '100%',
                    dropdownParent: $('#assignmentModal'),
                    templateResult: formatEmployeeOption,
                    templateSelection: formatEmployeeSelection,
                    language: {
                        search: function() {
                            return 'Searching...';
                        },
                        noResults: function() {
                            return 'No employees found';
                        }
                    }
                });
            } else {
                $('#assign_employees').html('<option value="">No employees found</option>');
            }
        },
        error: function() {
            $('#assign_employees').html('<option value="">Error loading employees</option>');
        }
    });
}

// Format employee option in dropdown
function formatEmployeeOption(employee) {
    if (!employee.id) {
        return employee.text;
    }
    
    const $option = $(
        '<div class="employee-option">' +
        '<input type="checkbox" />' +
        '<span>' + employee.text + '</span>' +
        '</div>'
    );
    
    return $option;
}

// Format employee selection
function formatEmployeeSelection(employee) {
    if (!employee.id) {
        return employee.text;
    }
    
    return employee.text;
}

// Load Denoms
function loadDenoms() {
    $.ajax({
        url: '<?php echo e(route("quotations.denoms.get")); ?>',
        method: 'GET',
        success: function(response) {
            if (response.success && response.denoms.length > 0) {
                let html = '<option value="">Select Denom</option>';
                response.denoms.forEach(function(denom) {
                    html += '<option value="' + denom.id + '">' + denom.denom_name;
                    if (denom.denom_shortname) {
                        html += ' (' + denom.denom_shortname + ')';
                    }
                    html += '</option>';
                });
                $('#work_denom').html(html);
            } else {
                $('#work_denom').html('<option value="">No denoms found</option>');
            }
        },
        error: function() {
            $('#work_denom').html('<option value="">Error loading denoms</option>');
        }
    });
}

// Load Assignments
function loadAssignments(workItemId) {
    $.ajax({
        url: '<?php echo e(route("quotations.assignments.get", ":id")); ?>'.replace(':id', workItemId),
        method: 'GET',
        success: function(response) {
            if (response.success && response.assignments.length > 0) {
                let html = '<div class="table-responsive"><table class="table table-sm table-bordered">';
                html += '<thead class="table-light"><tr><th>#</th><th>Date</th><th>Employees</th><th>Description</th><th>Created At</th></tr>';
                html += '</thead><tbody>';
                
                response.assignments.forEach(function(assignment, index) {
                    html += '<tr>';
                    html += '<td>' + (index + 1) + '</td>';
                    html += '<td>' + formatDate(assignment.assign_date) + '</td>';
                    html += '<td>' + assignment.employees_names + '</td>';
                    html += '<td>' + assignment.description + '</td>';
                    html += '<td>' + formatDateTime(assignment.created_at) + '</td>';
                    html += '</tr>';
                });
                
                html += '</tbody></table></div>';
                $('#assignments_container').html(html);
                $('#assignments_list').show();
            } else {
                $('#assignments_list').hide();
            }
        },
        error: function() {
            console.error('Error loading assignments');
        }
    });
}

// Format Date
function formatDate(dateStr) {
    const date = new Date(dateStr);
    const day = String(date.getDate()).padStart(2, '0');
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const year = date.getFullYear();
    return day + '-' + month + '-' + year;
}

// Submit Assignment Form
$('#assignmentForm').on('submit', function(e) {
    e.preventDefault();
    
    const employeeIds = $('#assign_employees').val();
    
    if (!employeeIds || employeeIds.length === 0) {
        alert('Please select at least one employee');
        return;
    }
    
    const formData = {
        work_item_id: $('#assign_work_item_id').val(),
        quotation_item_id: $('#assign_quotation_item_id').val(),
        assign_date: $('#assign_date').val(),
        employee_ids: employeeIds,
        description: $('#assign_description').val()
    };
    
    $.ajax({
        url: '<?php echo e(route("quotations.assignments.store")); ?>',
        method: 'POST',
        data: formData,
        headers: {
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
        },
        success: function(response) {
            if (response.success) {
                alert('Assignment saved successfully!');
                
                // Reset form fields except hidden fields
                $('#assign_date').val(new Date().toISOString().split('T')[0]);
                $('#assign_employees').val(null).trigger('change');
                $('#assign_description').val('');
                
                // Reload assignments
                loadAssignments($('#assign_work_item_id').val());
            }
        },
        error: function(xhr) {
            alert('Error: ' + (xhr.responseJSON?.message || 'Failed to save assignment'));
        }
    });
});

// Open QC Modal
function openQCModal(itemId, itemDescription) {
    $('#qc_line_item_description').text(itemDescription);
    $('#qcModal').modal('show');
}

// Load Work Items
function loadWorkItems(itemId) {
    $.ajax({
        url: '<?php echo e(route("quotations.work-items.get", ":id")); ?>'.replace(':id', itemId),
        method: 'GET',
        success: function(response) {
            if (response.success && response.work_items.length > 0) {
                let html = '<div class="table-responsive"><table class="table table-sm table-bordered">';
                html += '<thead class="table-light"><tr><th>#</th><th>Type</th><th>Description</th><th>Model</th><th>Qty</th><th>Remarks</th>';
                
                // Check if user is Admin or HR
                const isAdmin = <?php echo e(auth()->user()->isAdmin() ? 'true' : 'false'); ?>;
                const isHR = <?php echo e(auth()->user()->hasRole('HR') ? 'true' : 'false'); ?>;
                
                if (isAdmin || isHR) {
                    html += '<th>Action</th>';
                }
                
                html += '</tr></thead>';
                html += '<tbody>';
                
                response.work_items.forEach(function(item, index) {
                    html += '<tr>';
                    html += '<td>' + (index + 1) + '</td>';
                    
                    // Add Type column with badge
                    const typeBadge = item.work_type === 'services' 
                        ? '<span class="badge bg-info"><i class="fas fa-concierge-bell"></i> Services</span>' 
                        : '<span class="badge bg-primary"><i class="fas fa-boxes"></i> Materials</span>';
                    html += '<td>' + typeBadge + '</td>';
                    
                    html += '<td>' + item.item_description + '</td>';
                    html += '<td>' + (item.model_no || '-') + '</td>';
                    html += '<td>' + item.qty + '</td>';
                    html += '<td>' + (item.remarks || '-') + '</td>';
                    
                    if (isAdmin || isHR) {
                        html += '<td class="text-center">';
                        html += '<button class="btn btn-sm btn-danger" onclick="deleteWorkItem(' + item.id + ', ' + itemId + ')" title="Delete">';
                        html += '<i class="fas fa-trash"></i>';
                        html += '</button>';
                        html += '</td>';
                    }
                    
                    html += '</tr>';
                });
                
                html += '</tbody></table></div>';
                $('#work_items_container').html(html);
                $('#work_items_list').show();
            } else {
                $('#work_items_list').hide();
            }
        },
        error: function() {
            console.error('Error loading work items');
        }
    });
}

// Submit Work Manage Form
$('#workManageForm').on('submit', function(e) {
    e.preventDefault();
    
    const formData = {
        quotation_item_id: $('#work_quotation_item_id').val(),
        quotation_no: $('#work_quotation_no').val(),
        work_type: $('input[name="work_type"]:checked').val(),
        item_description: $('#work_item_description').val(),
        model_no: $('#work_model_no').val(),
        qty: $('#work_qty').val(),
        denom: $('#work_denom').val(),
        remarks: $('#work_remarks').val()
    };
    
    $.ajax({
        url: '<?php echo e(route("quotations.work-items.store")); ?>',
        method: 'POST',
        data: formData,
        headers: {
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
        },
        success: function(response) {
            if (response.success) {
                // Show success message
                alert('Work item added successfully!');
                
                // Reset form fields except hidden fields
                $('#work_item_description').val('');
                $('#work_model_no').val('');
                $('#work_qty').val(1);
                $('#work_remarks').val('');
                
                // Reload work items
                loadWorkItems(currentQuotationItemId);
                
                // Also reload the page to update the main table
                setTimeout(function() {
                    location.reload();
                }, 500);
            }
        },
        error: function(xhr) {
            alert('Error: ' + (xhr.responseJSON?.message || 'Failed to add work item'));
        }
    });
});

// Delete Work Item
function deleteWorkItem(workItemId, quotationItemId) {
    if (!confirm('Are you sure you want to delete this work item?')) {
        return;
    }
    
    $.ajax({
        url: '<?php echo e(route("quotations.work-items.delete", ":id")); ?>'.replace(':id', workItemId),
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
        },
        success: function(response) {
            if (response.success) {
                alert('Work item deleted successfully!');
                
                // Reload work items in modal
                if (currentQuotationItemId) {
                    loadWorkItems(currentQuotationItemId);
                    loadWorkItemsForView(currentQuotationItemId);
                }
                
                // Reload the page to update the main table
                setTimeout(function() {
                    location.reload();
                }, 500);
            }
        },
        error: function(xhr) {
            alert('Error: ' + (xhr.responseJSON?.message || 'Failed to delete work item'));
        }
    });
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/quotations/line-items.blade.php ENDPATH**/ ?>