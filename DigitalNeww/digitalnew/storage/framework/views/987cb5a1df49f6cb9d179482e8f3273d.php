<?php $__env->startSection('content'); ?>
<style>
    /* Custom Post Dropdown with Search */
    .post-select-wrapper {
        position: relative;
    }
    .post-search-input {
        width: 100%;
        padding: 4px 8px;
        border: 1px solid #dee2e6;
        border-radius: 0.375rem;
        cursor: pointer;
        font-size: 0.875rem;
    }
    .post-dropdown-list {
        display: none; /* Hidden by default */
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        max-height: 250px;
        overflow-y: auto;
        border: 1px solid #dee2e6;
        border-radius: 0.375rem;
        background: white;
        z-index: 1000;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        margin-top: 2px;
    }
    .post-dropdown-list.show {
        display: block;
    }
    .post-dropdown-item {
        padding: 8px 10px;
        cursor: pointer;
        border-bottom: 1px solid #f8f9fa;
        transition: background-color 0.2s;
        font-size: 0.875rem;
    }
    .post-dropdown-item:hover {
        background-color: #f8f9fa;
    }
    .post-dropdown-item.selected {
        background-color: #e3f2fd;
        border-left: 4px solid #2196f3;
    }
    .post-dropdown-item.hidden {
        display: none;
    }
    .post-dropdown-item:last-child {
        border-bottom: none;
    }
</style>
    <form action="<?php echo e(route('purchase.store')); ?>" method="post" id="myForm" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        
        <!-- Expense Type and Invoice Details Section -->
        <div class="card mb-3">
            <div class="card-header bg-primary text-white py-0">
                <!-- <h6 class="mb-0"><i class="fas fa-receipt me-2"></i>INVOICE & EXPENSE DETAILS</h6> -->
            </div>
            <div class="card-body p-2">
                <!-- Post Selection (Compact) -->
                <?php if($userAssignments->count() > 1): ?>
                    <div class="row g-2 mb-2">
                        <div class="col-md-3">
                            <label class="small mb-0 text-muted">Post/Designation <span class="text-danger">*</span></label>
                            <div class="post-select-wrapper">
                                <input type="text" id="postSearchInput" class="form-control form-control-sm post-search-input" placeholder="Search & select post..." autocomplete="off" required>
                                
                                <!-- Hidden select for form submission -->
                                <select name="post_id" id="post_id" style="display: none;" required>
                                    <option value="">-- Select Post --</option>
                                    <?php $__currentLoopData = $userAssignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($assignment->post_id); ?>" 
                                                data-post-name="<?php echo e($assignment->post->user); ?>"
                                                data-wing-id="<?php echo e($assignment->wing_id); ?>"
                                                data-wing-name="<?php echo e($assignment->post->wing->name ?? 'N/A'); ?>"
                                                data-department-id="<?php echo e($assignment->department_id); ?>"
                                                data-department-name="<?php echo e($assignment->post->department->name ?? 'N/A'); ?>">
                                             <?php echo e($assignment->post->user); ?> (<?php echo e($assignment->group->name); ?>) - <?php echo e($assignment->employee->name ?? 'N/A'); ?>

                                         </option>
                                     <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                 </select>
                                 
                                 <!-- Dropdown List -->
                                 <div class="post-dropdown-list">
                                     <?php $__currentLoopData = $userAssignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                         <div class="post-dropdown-item" 
                                              data-value="<?php echo e($assignment->post_id); ?>"
                                              data-post-name="<?php echo e($assignment->post->user); ?>"
                                              data-wing-id="<?php echo e($assignment->wing_id); ?>"
                                              data-wing-name="<?php echo e($assignment->post->wing->name ?? 'N/A'); ?>"
                                              data-department-id="<?php echo e($assignment->department_id); ?>"
                                              data-department-name="<?php echo e($assignment->post->department->name ?? 'N/A'); ?>"
                                              data-search-text="<?php echo e(strtolower($assignment->post->user . ' ' . $assignment->group->name . ' ' . ($assignment->employee->name ?? '') . ' ' . ($assignment->post->wing->name ?? '') . ' ' . ($assignment->post->department->name ?? ''))); ?>">
                                             <strong><?php echo e($assignment->post->user); ?></strong>
                                             <span class="badge bg-primary ms-2"><?php echo e($assignment->group->name); ?></span>
                                             <?php if(auth()->user()->isAdmin()): ?>
                                                <br><small class="text-muted"><i class="fas fa-user"></i> <?php echo e($assignment->employee->name ?? 'N/A'); ?></small>
                                             <?php endif; ?>
                                            <br>
                                            <small class="text-muted">
                                                <i class="fas fa-layer-group"></i> <?php echo e($assignment->post->wing->name ?? 'N/A'); ?> | 
                                                <i class="fas fa-sitemap"></i> <?php echo e($assignment->post->department->name ?? 'N/A'); ?>

                                            </small>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <div id="selectedPostDetails" class="small text-muted mt-3" style="display: none;">
                                <i class="fas fa-user-tie"></i> <span id="displayPostName"></span> | 
                                <i class="fas fa-layer-group"></i> <span id="displayWingName"></span> | 
                                <i class="fas fa-sitemap"></i> <span id="displayDepartmentName"></span>
                            </div>
                        </div>
                    </div>
                <?php elseif($userAssignments->count() == 1): ?>
                    <?php
                        $assignment = $userAssignments->first();
                    ?>
                    <!-- Hidden inputs for single post user -->
                    <input type="hidden" name="post_id" id="post_id" value="<?php echo e($assignment->post_id); ?>">
                    <input type="hidden" name="post_name" value="<?php echo e($assignment->post->user); ?>">
                    <input type="hidden" name="wing_id" value="<?php echo e($assignment->wing_id); ?>">
                    <input type="hidden" name="department_id" value="<?php echo e($assignment->department_id); ?>">

                    <div class="alert alert-info py-2 mb-3">
                        <i class="fas fa-user-tie me-2"></i><strong>Automatically selected:</strong> <?php echo e($assignment->post->user); ?> 
                        <small class="text-muted ms-2">(<?php echo e($assignment->post->wing->name ?? 'N/A'); ?> / <?php echo e($assignment->post->department->name ?? 'N/A'); ?>)</small>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>No active assignments found.
                    </div>
                <?php endif; ?>
                
                <div class="row g-2">
                    <div class="col-md-3">
                        <div class="d-flex align-items-center">
                            <label class="small me-2 mb-0">Expense Type:</label>
                            <div class="d-flex">
                                <div class="form-check me-3">
                                    <input class="form-check-input" type="radio" name="expense_type" id="direct-checked" value="direct" onclick="showInput(this)" />
                                    <label class="form-check-label small" for="direct-checked">DE</label>
                                </div>
                                <div class="form-check me-3">
                                    <input class="form-check-input" type="radio" name="expense_type" id="indirect-checked" value="indirect" onclick="showInput(this)" />
                                    <label class="form-check-label small" for="indirect-checked">IDE</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="expense_type" id="credit-checked" value="credit" onclick="showInput(this)" />
                                    <label class="form-check-label small" for="credit-checked">Credit</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <select class="form-select form-select-sm" name="sub_expense" id="direct" style="display:none">
                            <option value="">Select Direct Expense</option>
                            <?php $__currentLoopData = $directExpenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $expense): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($expense->expense_type); ?>"><?php echo e($expense->expense_type); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <select class="form-select form-select-sm" name="sub_expense" id="indirect" style="display: none;">
                            <option value="">Select Indirect Expense</option>
                            <?php $__currentLoopData = $indirectExpenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $expense): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($expense->expense_type); ?>"><?php echo e($expense->expense_type); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input class="form-control form-control-sm" id="company_name_gst" list="company_list" type="text" name="company_name_gst" placeholder="Company Name & GST" value="" required/>
                        <datalist id="company_list">
                            <?php $__currentLoopData = $companies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $company): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($company->company_name); ?>" data-gst="<?php echo e($company->gst_number); ?>">
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </datalist>
                    </div>
                    <div class="col-md-2">
                        <input class="form-control form-control-sm" id="invoice_no" type="text" name="invoice_no" placeholder="Invoice No" value="" required/>
                    </div>
                    <div class="col-md-2">
                        <input class="form-control form-control-sm" id="invoice_date" type="date" name="invoice_date" placeholder="Invoice Date" value="" required/>
                    </div>
                    <div class="col-md-2">
                        <input class="form-control form-control-sm" id="enter_name" type="text" name="name" placeholder="Enter Name" value="" required/>
                    </div>
                    <div class="col-md-2">
                        <input class="form-control form-control-sm" id="pan_card" type="text" name="pan_card" placeholder="Enter PAN Card" value="" required/>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 m-0 p-0">
                <div class="p-2">
                    <div class="row">
                        <div class="col-6"> 
                            <label class="small form-label m-0 p-0" for="firstName">Category:</label>
                        </div>
                        <div class="col-5"> 
                            <select class="rounded w-100" name="item_category" id="item_category" required>
                                <option value="">Select</option>
                                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($category->category_name); ?>"><?php echo e($category->category_name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>
                                                
                    <div class="row">
                        <div class="col-6">
                            <label class="small form-label m-0 p-0" for="shortName">Subcategory:</label>
                        </div>
                        <div class="col-5">
                            <select class="rounded w-100" name="item_subcategory" id="item_subcategory" required>
                                <option value="">Select</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <label class="small form-label  p-0 m-0" for="shortName">Brand :</label>
                        </div>
                        <div class="col-5">
                            <input class="rounded border border-1 border-solid border-dark w-100 p-1" style="font-size:9px;" id="brand" list="brand_list" type="text" name="brand" placeholder="Brand" value="" />
                            <datalist id="brand_list">
                                <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($brand->brand_name); ?>">
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </datalist>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-6">
                        <label class="small form-label p-0 m-0"  for="shortName">Description :</label>
                        </div>
                        <div class="col-5">
                            <button type="button" class="btn btn-outline-primary w-100 p-1" style="font-size:9px; height: 17px; line-height: 1;" onclick="openDescriptionEditor()">
                                <i class=""></i> Description
                            </button>
                            <input type="hidden" name="item_and_description" id="description" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                        <label class="small form-label m-0 p-0" for="shortName"> Capacity :</label>
                        </div>
                        <div class="col-5">
                        <input class="rounded border border-1 border-solid border-dark w-100 p-1" style="font-size:9px;" name="item_capacity" id="item_capacity" type="text" placeholder="item capacity" value="" required />
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                        <label class="small form-label m-0 p-0" for="shortName">HSN :</label>
                        </div>
                        <div class="col-5">
                        <select class="rounded px-3 w-100" name="hsn" id="hsn" required>
                            <option value="">Select</option>
                            <?php $__currentLoopData = $hsnCodes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hsn): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($hsn->hsn_code); ?>-<?php echo e($hsn->gst_percentage); ?>"><?php echo e($hsn->hsn_code); ?> - <?php echo e($hsn->gst_percentage); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-6">
                        <label class="small form-label m-0 p-0" for="shortName">Denom :</label>
                        </div>
                        <div class="col-5">
                        <select class="rounded px-3 w-100" name="denom" id="denom" required>
                            <option value="">Select</option>
                            <?php $__currentLoopData = $denoms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $denom): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($denom->denom_shortname); ?>"><?php echo e($denom->denom_shortname); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                        <label class="small" for="shortName">Quantity:</label>
                        </div>
                        <div class="col-5">
                        <input class="rounded border border-1 border-solid border-dark mt-1 w-100 p-1" oninput="validateInput(event, /^\d+(\.\d{1,2})?$/)" name="quantity" style="font-size:9px;" id="q" type="text" placeholder="quantity" value="" required />
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                        <label class="small" for="shortName">MRP :</label>
                        </div>
                        <div class="col-5">
                        <input class="rounded border border-1 border-solid border-dark mt-1 w-100 p-1" oninput="validateInput(event, /^\d+(\.\d{1,2})?$/)" name="mrp" style="font-size:9px;" id="mrp" type="text" placeholder="mrp" value="" required />
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                        <label class="small mb-1" for="shortName">Rate :</label>
                        </div>
                        <div class="col-5">
                        <input class="rounded border border-1 border-solid border-dark mt-1 w-100 p-1" oninput="validateInput(event, /^\d+(\.\d{1,2})?$/)" name="cost_price" style="font-size:9px;" id="cost_price" type="text" placeholder="cost price" value="" required />
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                        <label class="small mb-1" for="shortName">Selling price :</label>
                        </div>
                        <div class="col-5">
                        <input class="rounded border border-1 border-solid border-dark mt-1 w-100 p-1" oninput="validateInput(event, /^\d+(\.\d{1,2})?$/)" name="selling_price" style="font-size:9px;" id="selling_price" type="text" placeholder="selling price" value="" required />
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                        <label class="small" for="shortName">Expiry Date :</label>
                        </div>
                        <div class="col-5">
                        <input class="rounded border border-1 border-solid border-dark mt-1 w-100 p-1" name="expiry_date" style="font-size:9px;" id="expiry_date" type="date" placeholder="" value="" />
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                        <label class="small mb-1" for="shortName"> Serial No :</label>
                        </div>
                        <div class="col-5">
                        <input class="rounded border border-1 border-solid border-dark mt-1 w-100 p-1" name="item_serial_no" style="font-size:9px;" id="item_serial_no" type="text" placeholder="item serial no" value=""/>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                        <label class="small" for="shortName">Remarks :</label>
                        </div>
                        <div class="col-5">
                            <textarea class="rounded border border-1 border-solid border-dark w-100" style="height: 17px;" name="additional_remarks" id="additional_remarks" placeholder="Remarks"></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                        <label class="small" for="shortName">Location</label>
                        </div>
                        <div class="col-5">
                        <input class="rounded border border-1 border-solid border-dark mt-1 w-100 p-1" name="location" list="location_list" id="location" type="text" placeholder="" value="" />
                        </div>
                        <datalist id="location_list"></datalist>
                        <div class="col-6">
                        <label class="small" for="shortName">Address</label>
                        </div>
                        <div class="col-5">
                        <input class="rounded border border-1 border-solid border-dark mt-1 w-100 p-1" name="address" list="address_list" id="address" type="text" placeholder="" value="" />
                        </div>
                        <datalist id="address_list"></datalist>

                        <div class="col-6">
                        <label class="small" for="purchase_type">Purchase Type</label>
                        </div>
                        <div class="col-5 d-flex align-items-center">
                            <div class="form-check me-3">
                                <input class="form-check-input" type="radio" name="purchase_type" id="purchase_stock" value="stock" />
                                <label class="form-check-label small" for="purchase_stock">Stock</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="purchase_type" id="purchase_ecommerce" value="ecommerce" />
                                <label class="form-check-label small" for="purchase_ecommerce">Ecommerce</label>
                            </div>
                        </div>

                        <div class="col-5">
                        <input  type="submit" class="btn btn-primary px-4" style="margin-top: 30px;" id="save-btn" value="Add Item">
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-8 m-0 p-0">
                <div class="table-responsive bg-primary p-3" style="max-height:65vh; min-height:60vh; overflow-y:auto; overflow-x:auto; background-color:#007bff; margin-bottom:1.5rem;">  
                    <div class="text-center" id="table-container"><h2 class="text-white text-decoration-underline">PURCHASE INVOICES-GST TAX DETAILS OF EACH ITEM</h2>
                    <style>
                        /* prevent header/columns from wrapping so horizontal scrollbar appears */
                        .nowrap-table th, .nowrap-table td { white-space: nowrap; }
                    </style>
                    <table class='table table-bordered table-sm border-white text-white m-0 p-0 my-3 nowrap-table' id='table' style="min-width:2000px;"> 
                            <thead>
                                <tr>
                                    <th>Delete</th>
                                    <th>Edit</th>
                                    <th>S.NO</th>
                                    <th>Description</th>
                                    <th>Capacity</th>
                                    <th>HSN</th>   
                                    <th>Denom</th>
                                    <th>Quantity</th>
                                    <th>Cost Price</th>
                                    <th>IGST</th>
                                    <th>CGST</th>
                                    <th>SGST</th>
                                    <th>Amount</th>
                                    <th>Total Amount</th>
                                    <th>MRP</th>
                                    <th>Selling Price</th>
                                    <th>Item Category</th>
                                    <th>Item SubCategory</th>
                                    <th>Brand</th>
                                    <th>Company Name GST</th>
                                    <th>Expiry Date</th>
                                    <th>Item Serial No</th>
                                    <th>Additional Remarks</th>
                                    <th>Project Name</th>
                                    <th>Project Expense</th>
                                    <th>Purchase Type</th>
                                    <th>Expense Type</th>
                                    <th>Sub Expense</th>
                                    <th>Invoice Number</th>
                                    <th>Invoice date</th>
                                    <th>Name</th>
                                    <th>PAN Card</th>
                                    <th>location</th>
                                    <th>Address</th>
                                </tr>
                            </thead>
                            <tbody class='text-white' id="table_body">
                            </tbody>
                        </table>
                        </div>  
                </div>

                <div class="container mt-4 bg-primary w-100 pt-2" style="max-height:20vh; min-height:20vh;">
                    <div class="row gx-3 mb-3 text-white">
                            <div class="col-md-3">
                                <label class="small mb-1" for="inputLastName">IGST</label>
                                <input class="form-control p-2" id="igst" type="text" name="igst" readonly placeholder="0" value="0" />
                            </div>
                            
                            <div class="col-md-3">
                                <label class="small mb-1" for="inputFirstName">CGST</label>
                                <input class="form-control p-2" id="cgst" type="text" readonly name="cgst" placeholder="cgst" value="0" required/>
                            </div>

                            <div class="col-md-3">
                            <label class="small mb-1" for="inputEmailAddress">SGST</label>
                            <input class="form-control p-2" id="sgst" name="sgst" readonly type="text" placeholder="sgst" value="0" />
                            </div>
                            <div class="col-md-3">
                            <label class="small mb-1" for="inputEmailAddress">AMOUNT(exel gst)</label>
                            <input class="form-control p-2" id="amount" name="amount" readonly type="text" placeholder="" value="0" />
                            </div>
                        </div>

                        <div class="row gx-3 mb-3 text-white mt-0 pt-0">
                            <div class="col-md-3 mb-2">
                                <label class="small mb-1" for="inputLastName">Round Off Amount</label>
                                <input class="form-control p-2" id="roundoff_amount" type="text" readonly name="roundoff_amount" placeholder="Round Off Amount" value="" style="color: black;" />
                            </div>
                            <div class="col-md-3">
                                <label class="small mb-1" for="inputFirstName">Actual Paid(Incl GST)</label>
                                <input class="form-control p-2" id="actual_paid" type="text" readonly name="actual_paid" placeholder="" value="0" required/>
                            </div>
                            <div class="col-md-3">
                            <label class="small mb-1" for="inputEmailAddress">Upload Invoice</label>
                            <input class="form-control p-2" id="upload_invoice" name="upload_invoice" type="file" accept=".pdf,.jpg,.jpeg,.png,.webp,.gif" placeholder="upload_invoice" value="" />
                            </div>
                            <div class="col-md-3">
                                <br>
                            <button type="button" class="form-control p-2 btn btn-danger addInvoice" onclick="addInvoice()" id="add_invoice_stock" >ADD INVOICE IN STOCK</button>
                            </div>
                        </div>
                </div>
            </div>
        </div>
    </form>

    <!-- Description Editor Modal -->
    <div class="modal fade" id="descriptionModal" tabindex="-1" aria-labelledby="descriptionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="descriptionModalLabel">
                        <i class="fas fa-edit me-2"></i>Edit Item Description
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="modalDescription" class="form-label">Item Description:</label>
                        <textarea class="form-control" id="modalDescription" rows="8" placeholder="Enter detailed item description..."></textarea>
                        <div class="form-text">
                            <small class="text-muted">Character count: <span id="charCount">0</span></small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Cancel
                    </button>
                    <button type="button" class="btn btn-primary" onclick="saveDescription()">
                        <i class="fas fa-save me-1"></i>Save Description
                    </button>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    let arr = [];
    let serialNumber = 1;
    let editingKey = null;

    $(document).ready(function() {
        $('#myForm').submit(function(event) {
            // Prevent default form submission
            event.preventDefault();

            // Serialize form data
            var formData = $(this).serialize();
            var obj = {};
            formData.split('&').forEach(function(keyValue) {
                var index = keyValue.indexOf('=');
                if (index > -1) {
                    var key = decodeURIComponent(keyValue.substring(0, index));
                    var value = decodeURIComponent(keyValue.substring(index + 1).replace(/\+/g, ' '));
                    obj[key] = value;
                }
            });
            
            // Ensure sub_expense exists (will be empty for Credit type)
            if (!obj.sub_expense) {
                obj.sub_expense = '';
            }

            if (editingKey) {
                let oldItem = arr.find(e => String(e.key) === String(editingKey));
                if (oldItem) {
                    let s_cgst = parseFloat(document.getElementById("cgst").value) || 0;
                    let s_sgst = parseFloat(document.getElementById("sgst").value) || 0;
                    let s_igst = parseFloat(document.getElementById("igst").value) || 0;
                    let s_amount = parseFloat(document.getElementById("amount").value) || 0;
                    let s_actual = parseFloat(document.getElementById("actual_paid").value) || 0;

                    document.getElementById("cgst").value = (s_cgst - (oldItem.currentCgst || 0)).toFixed(2);
                    document.getElementById("sgst").value = (s_sgst - (oldItem.currentSgst || 0)).toFixed(2);
                    document.getElementById("igst").value = (s_igst - (oldItem.currentIgst || 0)).toFixed(2);
                    document.getElementById("amount").value = (s_amount - (oldItem.currentAmount || 0)).toFixed(2);
                    document.getElementById("actual_paid").value = (s_actual - (oldItem.currentActual_paid || 0)).toFixed(2);
                    
                    arr = arr.filter(e => String(e.key) !== String(editingKey));
                }
            }

            // Safe parsing with defaults to avoid runtime errors that prevent pushing to arr
            // Get GST number directly from the datalist option (avoid splitting company name)
            function getGstFromDatalist(displayValue) {
                const options = document.querySelectorAll('#company_list option');
                for (let i = 0; i < options.length; i++) {
                    if (options[i].value === displayValue) {
                        return options[i].dataset.gst || '';
                    }
                }
                return '';
            }

            const gstNumber = getGstFromDatalist(obj.company_name_gst || '');
            let isCompanyInState37 = gstNumber.slice(0, 2) === '37';

            const hsnRaw = obj.hsn || '';
            let hsn = parseFloat(((hsnRaw.split('-')[1] || '').trim())) || 0;

            let cost_price = parseFloat(obj.cost_price) || 0;
            let quantity = parseFloat(obj.quantity) || 0;
            let total_cost = (cost_price * quantity);

            let cgst = parseFloat(document.getElementById("cgst").value);
            let sgst = parseFloat(document.getElementById("sgst").value);
            let igst = parseFloat(document.getElementById("igst").value);  
            let amount = parseFloat(document.getElementById("amount").value);  
            let actual_paid = parseFloat(document.getElementById("actual_paid").value);  

            let currentCgst;
            let currentSgst;
            let currentIgst;
            let currentAmount = total_cost;
            let newCgstValue;
            let newSgstValue;
            let newIgstValue;
            let newAmount;
            let newActual_paid;
            let currentActual_paid;

            if (company_name_gst) {
                newCgstValue = (((hsn / 100 * total_cost)) / 2);
                currentCgst = Math.floor((hsn / 100 * total_cost / 2) * 100) / 100;
                newSgstValue = (((hsn / 100 * total_cost)) / 2);
                currentSgst = Math.floor((hsn / 100 * total_cost / 2) * 100) / 100;
                newIgstValue = 0;
                newAmount = total_cost;
                currentActual_paid = Math.floor((total_cost + newCgstValue + newSgstValue) * 100) / 100;

                if (!isNaN(cgst)) {
                    newCgstValue += cgst;
                }

                if (!isNaN(sgst)) {
                    newSgstValue += sgst;
                }

                if (!isNaN(amount)) {
                    newAmount = amount + total_cost;
                }
                newActual_paid = Math.floor((newAmount + newCgstValue + newSgstValue) * 100) / 100;

                document.getElementById("cgst").value = Math.floor(newCgstValue * 100) / 100;
                document.getElementById("sgst").value = Math.floor(newSgstValue * 100) / 100;
                document.getElementById("amount").value = Math.floor(newAmount * 100) / 100;
                document.getElementById("actual_paid").value = newActual_paid.toFixed(2);
            } else {
                newIgstValue = (hsn / 100 * total_cost);
                currentIgst = Math.floor((hsn / 100 * total_cost) * 100) / 100;
                newCgstValue = 0;
                newSgstValue = 0;
                newAmount = total_cost;
                currentActual_paid = Math.floor((total_cost + newIgstValue) * 100) / 100;

                if (!isNaN(igst)) {
                    newIgstValue += igst;
                }

                if (!isNaN(amount)) {
                    newAmount = amount + total_cost;
                }
                newActual_paid = Math.floor((newAmount + newIgstValue) * 100) / 100;

                document.getElementById("igst").value = Math.floor(newIgstValue * 100) / 100;
                document.getElementById("cgst").value = 0;
                document.getElementById("sgst").value = 0;
                document.getElementById("amount").value = Math.floor(newAmount * 100) / 100;
                document.getElementById("actual_paid").value = newActual_paid.toFixed(2);
            }

            obj.currentIgst = currentIgst;
            obj.currentCgst = currentCgst;
            obj.currentSgst = currentSgst;
            obj.currentAmount = currentAmount;
            obj.currentActual_paid = currentActual_paid;
            obj.newIgstValue = newIgstValue;
            obj.newSgstValue = newSgstValue;
            obj.newCgstValue = newCgstValue;
            obj.newAmount = newAmount;
            obj.newActual_paid = newActual_paid;
            const currentTime = new Date().getTime();
            obj.key = currentTime;
            arr.push(obj);

            let displaySerialNumber = editingKey ? $(`#${editingKey}_trId td:eq(2)`).text() : serialNumber;

            response = `
            <tr id="${currentTime}_trId">
                    <td><button type="button" onclick="deleteTr('${currentTime}')" class="delete-btn btn btn-danger p-1 m-0">Delete</button></td>
                    <td><button type="button" onclick="editTr('${currentTime}')" class="edit-btn btn text-warning p-1 m-0">Edit</button></td>
                    <td>${displaySerialNumber}</td>
                    <td>${obj.item_and_description}</td>
                    <td>${obj.item_capacity}</td>
                    <td>${obj.hsn}</td>
                    <td>${obj.denom}</td>
                    <td>${obj.quantity}</td>
                    <td>${parseFloat(obj.cost_price).toFixed(2)}</td>
                    <td id="${currentTime}_igst">${isNaN(parseFloat(currentIgst)) ? 0 : parseFloat(currentIgst).toFixed(2)}</td>
                    <td id="${currentTime}_cgst">${isNaN(parseFloat(currentCgst)) ? 0 : parseFloat(currentCgst).toFixed(2)}</td>
                    <td id="${currentTime}_sgst">${isNaN(parseFloat(currentSgst)) ? 0 : parseFloat(currentSgst).toFixed(2)}</td>
                    <td id="${currentTime}_amount">${parseFloat(currentAmount).toFixed(2)}</td>
                    <td id="${currentTime}_actual_paid">${parseFloat(currentActual_paid).toFixed(2) || 0}</td>
                    <td>${obj.mrp}</td>
                    <td>${obj.selling_price}</td>
                    <td>${obj.item_category}</td>
                    <td>${obj.item_subcategory}</td>
                    <td>${obj.brand}</td>
                    <td>${obj.company_name_gst}</td>                                                 
                    <td>${obj.expiry_date}</td>
                    <td>${obj.item_serial_no}</td>
                    <td>${obj.additional_remarks}</td>
                    <td>${obj.project}</td>
                    <td>${obj.project_expense}</td>
                    <td>${obj.purchase_type}</td>
                    <td>${obj.expense_type}</td>
                    <td>${obj.sub_expense}</td>
                    <td>${obj.invoice_no}</td>
                    <td>${obj.invoice_date}</td>
                    <td>${obj.name}</td>
                    <td>${obj.pan_card}</td>
                    <td>${obj.location}</td>
                    <td>${obj.address}</td>
                </tr>
            `;

            if (editingKey) {
                $(`#${editingKey}_trId`).replaceWith(response);
                editingKey = null;
                $('#save-btn').val('Add Item').removeClass('btn-success').addClass('btn-primary');
            } else {
                serialNumber++;
                $('#table_body').append(response);
            }
            recalculateSerialNumbers();
        });
    });

    function addInvoice() {
        console.log("inside the AddInvoice");
        if (arr.length != 0) {
            console.log("inside the if")
            var jsonData = JSON.stringify(arr);
            var fileInput = document.getElementById('upload_invoice');
            var file = fileInput.files[0];
            var hasFile = (file instanceof File);

            var formData = new FormData();
            formData.append('data', jsonData);
            if (hasFile) {
                formData.append('file', file);
            }
            formData.append('_token', '<?php echo e(csrf_token()); ?>');
            
            // Add post data to FormData
            // Check both select element (for multiple assignments) and hidden input (for single assignment)
            var postId = $('#post_id').val() || $('input[name="post_id"]').val();
            var postName = $('input[name="post_name"]').val();
            var wingId = $('input[name="wing_id"]').val();
            var departmentId = $('input[name="department_id"]').val();
            
            console.log('Adding post data to FormData:');
            console.log('post_id:', postId);
            console.log('post_name:', postName);
            console.log('wing_id:', wingId);
            console.log('department_id:', departmentId);
            
            if (postId) {
                formData.append('post_id', postId);
            }
            if (postName) {
                formData.append('post_name', postName);
            }
            if (wingId) {
                formData.append('wing_id', wingId);
            }
            if (departmentId) {
                formData.append('department_id', departmentId);
            }

            // Debug: print all FormData entries before sending
            console.log('=== COMPLETE FORMDATA DEBUG ===');
            (function debugFormData(fd){
                try {
                    var preview = {};
                    var allKeys = [];
                    
                    // Collect entries
                    if (typeof fd.entries === 'function') {
                        for (const pair of fd.entries()) {
                            var key = pair[0];
                            var val = pair[1];
                            allKeys.push(key);
                            
                            if (val instanceof File) {
                                preview[key] = { name: val.name, type: val.type, size: val.size };
                            } else {
                                // If this is the 'data' JSON string, try to parse and pretty-print
                                if (key === 'data' && typeof val === 'string') {
                                    try {
                                        var parsed = JSON.parse(val);
                                        preview[key] = parsed;
                                    } catch (e) {
                                        preview[key] = val;
                                    }
                                } else {
                                    preview[key] = val;
                                }
                            }
                        }
                    } else if (typeof fd.forEach === 'function') {
                        fd.forEach(function(v, k){
                            allKeys.push(k);
                            if (v instanceof File) {
                                preview[k] = { name: v.name, type: v.type, size: v.size };
                            } else {
                                if (k === 'data' && typeof v === 'string') {
                                    try { preview[k] = JSON.parse(v); } catch (e) { preview[k] = v; }
                                } else {
                                    preview[k] = v;
                                }
                            }
                        });
                    } else {
                        console.log('FormData preview not supported in this browser');
                        return;
                    }

                    console.log('FormData Keys:', allKeys);
                    console.log('FormData Contains post_id:', allKeys.includes('post_id'));
                    console.log('FormData Contains post_name:', allKeys.includes('post_name'));
                    console.log('FormData Contains wing_id:', allKeys.includes('wing_id'));
                    console.log('FormData Contains department_id:', allKeys.includes('department_id'));

                    // Pretty-print large JSON fields to console as separate logs for clarity
                    if (preview.data) {
                        console.log('FormData "data" parsed (pretty):', preview.data);
                        // Avoid duplicating heavy payload in the main preview
                        var shallow = Object.assign({}, preview);
                        shallow.data = '[parsed object]';
                        console.log('FormData shallow preview:', shallow);
                    } else {
                        console.log('FormData preview:', preview);
                    }
                } catch (e) {
                    console.log('Error previewing FormData:', e);
                }
            })(formData);

            console.log("prepared formData for submission", { items: arr.length, hasFile: hasFile, firstItemSample: arr[0] });
            

            $.ajax({
                type: "POST",
                url: "<?php echo e(route('purchase.store')); ?>",
                data: formData,
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                contentType: false,
                processData: false,
                beforeSend: function() {
                    console.log('sending AJAX with items', arr.length);
                    $('#add_invoice_stock').prop('disabled', true);
                },
                complete: function() {
                    $('#add_invoice_stock').prop('disabled', false);
                },
                success: function (response) {
                    console.log('AJAX success response:', response);
                    if (response && response.success) {
                        alert('created successfully');
                        location.reload();
                    } else {
                        alert('not created');
                        console.log('Server response:', response);
                    }
                },
                error: function(xhr, status, error) {
                    console.log('AJAX error status:', status, 'error:', error);
                    console.log('Response text:', xhr.responseText);
                    alert('Error: ' + (xhr.responseJSON?.error || error));
                }
            });
        }
    }

    function deleteTr(id){
        let igst = parseFloat(document.getElementById(`${id}_igst`)?.innerHTML) || 0;
        let cgst = parseFloat(document.getElementById(`${id}_cgst`)?.innerHTML) || 0;
        let sgst = parseFloat(document.getElementById(`${id}_sgst`)?.innerHTML) || 0;
        let amount = parseFloat(document.getElementById(`${id}_amount`)?.innerHTML) || 0;
        let actual_paid = parseFloat(document.getElementById(`${id}_actual_paid`)?.innerHTML) || 0;
    
        let newCgst = parseFloat(document.getElementById("cgst").value) || 0;
        let newSgst = parseFloat(document.getElementById("sgst").value) || 0;
        let newIgst = parseFloat(document.getElementById("igst").value) || 0;
        let newAmount = parseFloat(document.getElementById("amount").value) || 0;
        let newActual_paid = parseFloat(document.getElementById("actual_paid").value) || 0;

        document.getElementById("cgst").value = Math.max(0, newCgst - cgst).toFixed(2);
        document.getElementById("sgst").value = Math.max(0, newSgst - sgst).toFixed(2);
        document.getElementById("igst").value = Math.max(0, newIgst - igst).toFixed(2);
        document.getElementById("amount").value = Math.max(0, newAmount - amount).toFixed(2);
        document.getElementById("actual_paid").value = Math.max(0, newActual_paid - actual_paid).toFixed(2);
        
        if (editingKey == id) {
            editingKey = null;
            $('#save-btn').val('Add Item').removeClass('btn-success').addClass('btn-primary');
        }

        $(`#${id}_trId`).remove();
        arr = arr.filter(e => e.key != id); 
        recalculateSerialNumbers();
    }

    function editTr(id) {
        const item = arr.find(e => String(e.key) === String(id));
        if (!item) return;

        editingKey = id;
        $('#save-btn').val('Update Item').removeClass('btn-primary').addClass('btn-success');
        $('.table-warning').removeClass('table-warning');
        $(`#${id}_trId`).addClass('table-warning');

        // Fill common invoice fields
        $('#company_name_gst').val(item.company_name_gst);
        $('#invoice_no').val(item.invoice_no);
        $('#invoice_date').val(item.invoice_date);
        $('#enter_name').val(item.name || item.enter_name);
        $('#pan_card').val(item.pan_card);

        // Fill expense details and trigger visibility logic
        if (item.expense_type) {
            $(`input[name="expense_type"][value="${item.expense_type}"]`).prop('checked', true);
            showInput({ value: item.expense_type });
            if (item.sub_expense) {
                if (item.expense_type === 'direct') $('#direct').val(item.sub_expense);
                if (item.expense_type === 'indirect') $('#indirect').val(item.sub_expense);
            }
        }

        // Fill item details
        $('#item_category').val(item.item_category).trigger('change');
        $('#brand').val(item.brand);
        $('#description').val(item.item_and_description);
        $('#item_capacity').val(item.item_capacity);
        $('#hsn').val(item.hsn);
        $('#denom').val(item.denom);
        $('#q').val(item.quantity);
        $('#mrp').val(item.mrp);
        $('#cost_price').val(item.cost_price);
        $('#selling_price').val(item.selling_price);
        $('#expiry_date').val(item.expiry_date);
        $('#item_serial_no').val(item.item_serial_no);
        $('#additional_remarks').val(item.additional_remarks);
        $('#location').val(item.location);
        $('#address').val(item.address);
        
        if (item.purchase_type) {
            $(`input[name="purchase_type"][value="${item.purchase_type}"]`).prop('checked', true);
        }

        // Wait for subcategory to load via AJAX fetched in the trigger('change') above
        setTimeout(() => {
            $('#item_subcategory').val(item.item_subcategory);
        }, 1000);

        // Scroll to form top smoothly
        $('html, body').animate({
            scrollTop: $("#myForm").offset().top - 20
        }, 300);
    }

    function recalculateSerialNumbers() {
        $('#table_body tr').each(function(index) {
            $(this).find('td:eq(2)').text(index + 1);
        });
        serialNumber = $('#table_body tr').length + 1;
    }

    function showInput(e) {
        let type = e.value;
        const directSelect = document.getElementById('direct');
        const indirectSelect = document.getElementById('indirect');
        
        // Hide both dropdowns by default
        directSelect.style.display = "none";
        indirectSelect.style.display = "none";
        
        // Remove name attribute from both to prevent submission
        const subExpenseSelects = document.getElementsByName('sub_expense');
        for (let i = 0; i < subExpenseSelects.length; i++) {
            subExpenseSelects[i].removeAttribute('name');
        }
        
        // Show appropriate dropdown based on selection
        if (type === "direct") {
            directSelect.style.display = "block";
            directSelect.setAttribute('name', 'sub_expense');
        } else if (type === "indirect") {
            indirectSelect.style.display = "block";
            indirectSelect.setAttribute('name', 'sub_expense');
        }
        // For credit, both dropdowns remain hidden and no sub_expense is needed
    }

    function validateInput(event, regex) {
        var input = event.target.value;
        event.target.value = input.replace(new RegExp('[^' + regex.source + ']', 'g'), '');
    }

    // Subcategory AJAX
    document.addEventListener('DOMContentLoaded', function() {
        const categorySelect = document.getElementById('item_category');
        if (!categorySelect) return;

        categorySelect.addEventListener('change', function() {
            const selectedCategory = this.value;
            const subcategorySelect = document.getElementById('item_subcategory');
            if (!subcategorySelect) return;

            subcategorySelect.innerHTML = '<option value="">Select</option>';

            fetch("<?php echo e(route('purchase.subcategories')); ?>", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '<?php echo e(csrf_token()); ?>'
                },
                body: JSON.stringify({ category: selectedCategory })
            })
            .then(response => response.json())
            .then(data => {
                const list = data.subcategories || data || [];
                list.forEach(item => {
                    const option = document.createElement('option');
                    if (typeof item === 'string') {
                        option.value = item;
                        option.textContent = item;
                    } else if (item.subcategory_name) {
                        option.value = item.subcategory_name;
                        option.textContent = item.subcategory_name;
                    } else {
                        option.value = JSON.stringify(item);
                        option.textContent = JSON.stringify(item);
                    }
                    subcategorySelect.appendChild(option);
                });
            })
            .catch(err => console.error('Error fetching subcategories:', err));
        });
    });

    // Location and address AJAX
    // $(document).ready(function(){
    //     let company_name_gst = $('#company_name_gst');
    //     let selectedCompanyNameGST = company_name_gst.val();
        
    //     company_name_gst.on('change', function(){
    //         selectedCompanyNameGST = $(this).val();
    //         $.ajax({
    //             url: "<?php echo e(route('purchase.locations')); ?>",
    //             type: 'POST',
    //             data: {
    //                 _token: "<?php echo e(csrf_token()); ?>",
    //                 company_name_gst: selectedCompanyNameGST
    //             },
    //             success: function(data){
    //                 $('#location_list').html(data);
    //             }
    //         });
    //     });

    //     $('#location').on('change', function(){
    //         var selectedLocation = $(this).val();
    //         $.ajax({
    //             url: "<?php echo e(route('purchase.addresses')); ?>",
    //             type: 'POST',
    //             data: {
    //                 _token: "<?php echo e(csrf_token()); ?>",
    //                 location: selectedLocation, 
    //                 company_name_gst: selectedCompanyNameGST
    //             },
    //             success: function(data){
    //                 $('#address_list').html(data);
    //             }
    //         });
    //     });
    // });

    // Description Editor Modal Functions
    function openDescriptionEditor() {
        const currentDescription = document.getElementById('description').value;
        document.getElementById('modalDescription').value = currentDescription;
        updateCharCount();
        
        // Show the modal
        const modal = new bootstrap.Modal(document.getElementById('descriptionModal'));
        modal.show();
        
        // Focus on the textarea after modal is shown
        document.getElementById('descriptionModal').addEventListener('shown.bs.modal', function () {
            document.getElementById('modalDescription').focus();
        }, { once: true });
    }

    function saveDescription() {
        const modalDescription = document.getElementById('modalDescription').value;
        document.getElementById('description').value = modalDescription;
        
        // Hide the modal
        const modal = bootstrap.Modal.getInstance(document.getElementById('descriptionModal'));
        modal.hide();
    }

    function updateCharCount() {
        const textarea = document.getElementById('modalDescription');
        const charCount = document.getElementById('charCount');
        charCount.textContent = textarea.value.length;
    }

    // Add character count update on input
    document.addEventListener('DOMContentLoaded', function() {
        const modalDescription = document.getElementById('modalDescription');
        if (modalDescription) {
            modalDescription.addEventListener('input', updateCharCount);
        }
        
        // Debug: Add form submission debugging
        const form = document.getElementById('myForm');
        if (form) {
            form.addEventListener('submit', function(e) {
                console.log('=== FORM SUBMISSION DEBUG ===');
                // Check both select element and hidden input for post_id
                var postId = $('#post_id').val() || $('input[name="post_id"]').val();
                console.log('post_id:', postId);
                console.log('post_name:', $('input[name="post_name"]').val());
                console.log('wing_id:', $('input[name="wing_id"]').val());
                console.log('department_id:', $('input[name="department_id"]').val());
                
                // Check if post is selected (only for users with multiple assignments)
                const userAssignmentsCount = <?php echo e($userAssignments->count() ?? 0); ?>;
                if (userAssignmentsCount > 1 && !postId) {
                    e.preventDefault();
                    alert('Please select a post before submitting!');
                    return false;
                }
            });
        }
        
        // Advanced Post Selection with Search Functionality
        $(document).ready(function() {
            // Show dropdown when search input is clicked or focused
            $('#postSearchInput').on('click focus', function() {
                $('.post-dropdown-list').addClass('show');
                // Show all items when clicking (don't clear search text)
                $('.post-dropdown-item').removeClass('hidden');
            });

            // Hide dropdown when clicking outside
            $(document).on('click', function(e) {
                if (!$(e.target).closest('.post-select-wrapper').length) {
                    $('.post-dropdown-list').removeClass('show');
                }
            });

            // Search functionality - filter as user types
            $('#postSearchInput').on('input', function() {
                const searchText = $(this).val().toLowerCase();
                
                $('.post-dropdown-item').each(function() {
                    const itemText = $(this).data('search-text');
                    
                    if (itemText.includes(searchText)) {
                        $(this).removeClass('hidden');
                    } else {
                        $(this).addClass('hidden');
                    }
                });
                
                // Show dropdown when typing
                $('.post-dropdown-list').addClass('show');
            });

            // Handle post item click
            $('.post-dropdown-item').on('click', function() {
                const postId = $(this).data('value');
                const postName = $(this).data('post-name');
                const wingId = $(this).data('wing-id');
                const wingName = $(this).data('wing-name');
                const departmentId = $(this).data('department-id');
                const departmentName = $(this).data('department-name');
                
                // Update hidden select
                $('#post_id').val(postId);
                
                // Update search input to show selection
                $('#postSearchInput').val(postName);
                
                // Update visual selection
                $('.post-dropdown-item').removeClass('selected');
                $(this).addClass('selected');
                
                // Hide dropdown after selection
                $('.post-dropdown-list').removeClass('show');
                
                // Update display
                $('#displayPostName').text(postName);
                $('#displayWingName').text(wingName);
                $('#displayDepartmentName').text(departmentName);
                $('#selectedPostDetails').slideDown();
                
                // Debug: Log the values
                console.log('Post Selection Debug:');
                console.log('Post ID:', postId);
                console.log('Post Name:', postName);
                console.log('Wing ID:', wingId);
                console.log('Department ID:', departmentId);
                
                // Remove any existing hidden inputs
                $('input[name="wing_id"]').remove();
                $('input[name="department_id"]').remove();
                $('input[name="post_name"]').remove();
                
                // Add new hidden inputs
                $('<input>').attr({
                    type: 'hidden',
                    name: 'wing_id',
                    value: wingId
                }).appendTo('form');
                
                $('<input>').attr({
                    type: 'hidden',
                    name: 'department_id',
                    value: departmentId
                }).appendTo('form');
                
                $('<input>').attr({
                    type: 'hidden',
                    name: 'post_name',
                    value: postName
                }).appendTo('form');
                
                // Debug: Verify hidden inputs were added
                console.log('Hidden inputs after adding:');
                console.log('post_id value:', $('#post_id').val());
                console.log('wing_id value:', $('input[name="wing_id"]').val());
                console.log('department_id value:', $('input[name="department_id"]').val());
                console.log('post_name value:', $('input[name="post_name"]').val());
            });
        });
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/purchase/purchase.blade.php ENDPATH**/ ?>