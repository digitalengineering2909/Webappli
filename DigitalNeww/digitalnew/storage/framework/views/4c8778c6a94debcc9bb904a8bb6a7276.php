

<?php $__env->startSection('content'); ?>
<div class="card mb-4">
    <div class="card-header">
        <div class="d-flex align-items-center justify-content-between">
            <h2 class="fs-5 m-0 bg-primary text-white p-2 rounded"><i class="fas fa-file-invoice-dollar me-2"></i>Create New Quotation</h2>
            <a href="<?php echo e(route('quotations.index')); ?>" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to List
            </a>
        </div>
    </div>
    <div class="card-body">
        <!-- Expense Type Selection -->
        <div class="expense-selector fade-in">
            <h5 class="section-title"><i class="fas fa-tags me-2"></i>Expense Type</h5>
            <form id="quotationForm">
                <?php echo csrf_field(); ?>
                <div class="row">
                    <div class="col-md-6">
                        <div class="expense-option" onclick="selectExpenseType('direct')">
                            <input type="radio" name="expense_type" id="direct-checked" value="direct">
                            <div class="flex-grow-1">
                                <strong>Direct Expenses (DE)</strong>
                                <div class="mt-2" id="direct-select" style="display: none;">
                                    <select class="form-select" name="sub_expense" id="direct">
                                        <option value="">Select Direct Expense</option>
                                        <?php $__currentLoopData = $directExpenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $expense): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($expense); ?>"><?php echo e($expense); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="expense-option" onclick="selectExpenseType('indirect')">
                            <input type="radio" name="expense_type" id="indirect-checked" value="indirect">
                            <div class="flex-grow-1">
                                <strong>Indirect Expenses (IDE)</strong>
                                <div class="mt-2" id="indirect-select" style="display: none;">
                                    <select class="form-select" name="sub_expense" id="indirect">
                                        <option value="">Select Indirect Expense</option>
                                        <?php $__currentLoopData = $indirectExpenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $expense): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($expense); ?>"><?php echo e($expense); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Main Form Section -->
        <div class="form-section fade-in">
            <h5 class="section-title mt-4"><i class="fas fa-info-circle me-2"></i>Quotation Details</h5>
            <div class="row">
            <div class="col-lg-3 col-md-6">
                <div class="floating-label">
                <input class="form-control" readonly 
               onchange="getCompanyGstType()" 
               id="company_name_gst" 
               type="text" 
               name="company_name_gst" 
               placeholder=" " 
               required/>
                <label>Company Name</label>
                </div>
                <!-- Hidden field for GST type -->
<!-- <input type="hidden" id="gst_type" name="gst_type"> -->
            </div>
                <div class="col-lg-3 col-md-6">
                    <div class="floating-label">
                        <input class="form-control" autocomplete="off" id="project_no" list="project_list" type="text" name="project_no_display" placeholder=" " required>
                        <label>Project Name</label>
                        <datalist id="project_list"></datalist>
                        <input type="hidden" id="project_name_hidden" name="project_name" value="">
                        <input type="hidden" id="project_no_hidden" name="project_no" value="">
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="floating-label">
                        <input class="form-control" disabled id="invoice_date" type="date" onchange="myDate()" name="invoice_date" placeholder=" " required>
                        <label>Invoice Date</label>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="floating-label">
                        <input class="form-control" disabled autocomplete="off" id="template" list="template_list" type="text" onchange="templateFunction()" name="template" placeholder=" ">
                        <label>BQ Template</label>
                        <datalist id="template_list"></datalist>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-lg-2 col-md-4">
                    <div class="floating-label">
                        <input class="form-control" autocomplete="off" id="validity" type="text" name="validity" placeholder=" " required>
                        <label>Validity Days</label>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4">
                    <div class="floating-label">
                        <input class="form-control" autocomplete="off" id="delivery_days" type="text" name="delivery" placeholder=" " required>
                        <label>Delivery Days</label>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4">
                    <div class="floating-label">
                        <input class="form-control" autocomplete="off" id="warranty" type="text" name="warranty" placeholder=" " >
                        <label>Warranty Days</label>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4">
                    <div class="floating-label">
                        <input class="form-control" autocomplete="off" id="inquiry_no" type="text" name="inquiry_no" placeholder=" ">
                        <label>Inquiry No</label>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4">
                    <div class="floating-label">
                        <input class="form-control" autocomplete="off" id="inquiry_date" type="date" name="inquiry_date" placeholder=" ">
                        <label>Inquiry Date</label>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4">
                    <div class="floating-label">
                        <textarea class="form-control" name="additional_remarks" id="remarks" placeholder=" " rows="1"></textarea>
                        <label>Remarks</label>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4">
                <div class="floating-label">
                    <input class="form-control" readonly id="gst_type" name="gst_type" 
                        type="text" placeholder=" " value="">
                    <label>GST Type</label>
                </div>
                </div>
                <!-- Hidden GST Number captured on project/template selection -->
                <input type="hidden" id="gst_number" name="gst_number" value="">
            </div>
            <input type="hidden" id="quotation_no" name="quotation_no" value="">
        </div>

        <div class="row">
            <!-- Item Form -->
            <div class="col-lg-4 mt-4">
                <div class="form-section fade-in">
                    <h5 class="section-title"><i class="fas fa-plus-circle me-2"></i>Add Item</h5>
                    <form id="itemForm">
                        <div class="floating-label">
                            <label>Category</label>
                            <select class="form-select" name="item_category" id="item_category" required>
                                <option value="">Select Category</option>
                                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($category->category_name); ?>"><?php echo e($category->category_name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div class="floating-label">
                            <label>Subcategory</label>
                            <select class="form-select" name="item_subcategory" id="item_subcategory" required>
                                <option value="">Select Subcategory</option>
                            </select>
                        </div>

                        <div class="floating-label">
                            <label>Brand</label>
                            <input class="form-control" id="brand" list="brand_list" type="text" name="brand" placeholder=" ">
                            <datalist id="brand_list"></datalist>
                        </div>

                        <div class="floating-label">
                            <label>Description</label>
                            <textarea class="form-control" name="item_and_description" id="description" placeholder=" " required data-bs-toggle="modal" data-bs-target="#ckeditorBox" rows="3"></textarea>
                        </div>

                        <div class="floating-label">
                            <label>Capacity</label>
                            <input class="form-control" name="item_capacity" type="text" placeholder=" " required>
                        </div>

                        <div class="floating-label">
                            <label>HSN Code</label>
                            <select class="form-select" name="hsn" id="hsn" required>
                                <option value="">Select HSN</option>
                                <?php $__currentLoopData = $hsns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hsn): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($hsn->hsn_code); ?> - <?php echo e($hsn->gst_percentage); ?>"><?php echo e($hsn->hsn_code); ?> - <?php echo e($hsn->gst_percentage); ?>%</option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div class="floating-label">
                            <label>Denomination</label>
                            <select class="form-select" name="denom" id="denom" required>
                                <option value="">Select Denomination</option>
                                <?php $__currentLoopData = $denom; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($d->denom_shortname); ?>"><?php echo e($d->denom_shortname); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-6">
                                <div class="floating-label">
                                    <label>Quantity</label>
                                    <input class="form-control" oninput="validateInput(event, /^\d+(\.\d{1,2})?$/)" name="quantity" id="quantity_id" type="text" placeholder=" " required>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="floating-label">
                                    <label>Price</label>
                                    <input class="form-control" oninput="validateInput(event, /^\d+(\.\d{1,2})?$/)" name="selling_price" id="price" type="text" placeholder=" " required>
                                </div>
                            </div>
                        </div>

                        <button type="submit" id="add_item_btn" class="btn btn-primary w-100 mt-3" disabled>
                            <i class="fas fa-plus me-2"></i>Add Item
                        </button>
                    </form>
                </div>
            </div>

            <!-- Items Table -->
            <div class="col-lg-8 mt-4">
                <div class="table-container fade-in">
                    <div class="table-header">
                        <h4 class="mb-0"><i class="fas fa-table me-2"></i>Quotation Items</h4>
                    </div>
                    <div style="max-height: 400px; overflow-y: auto;">
                        <table class="table table-hover mb-0" id="table">
                            <thead class="sticky-top">
                                <tr>
                                    <th>S.No</th>
                                    <th>Description</th>
                                    <th>Capacity</th>
                                    <th>HSN</th>
                                    <th>Denom</th>
                                    <th>Qty</th>
                                    <th>Price</th>
                                    <th>IGST</th>
                                    <th>CGST</th>
                                    <th>SGST</th>
                                    <th>Amount</th>
                                    <th>Total</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="table_body">
                                <!-- Table rows will be populated here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Summary Section -->
        <div class="form-section fade-in mt-4">
            <h5 class="section-title"><i class="fas fa-calculator me-2"></i>Quotation Summary</h5>
            <div class="row">
                <div class="col-lg-2 col-md-4">
                    <div class="summary-card">
                        <div><i class="fas fa-percent"></i> IGST</div>
                        <div class="summary-value" id="igst">0.00</div>
                        <input type="hidden" name="igst" value="0">
                    </div>
                </div>
                <div class="col-lg-2 col-md-4">
                    <div class="summary-card">
                        <div><i class="fas fa-percent"></i> CGST</div>
                        <div class="summary-value" id="cgst">0.00</div>
                        <input type="hidden" name="cgst" value="0">
                    </div>
                </div>
                <div class="col-lg-2 col-md-4">
                    <div class="summary-card">
                        <div><i class="fas fa-percent"></i> SGST</div>
                        <div class="summary-value" id="sgst">0.00</div>
                        <input type="hidden" name="sgst" value="0">
                    </div>
                </div>
                <div class="col-lg-2 col-md-4">
                    <div class="summary-card">
                        <div><i class="fas fa-money-bill"></i> Amount (Excl GST)</div>
                        <div class="summary-value" id="amount">0.00</div>
                        <input type="hidden" name="amount" value="0">
                    </div>
                </div>
                <div class="col-lg-2 col-md-4">
                    <div class="summary-card">
                        <div><i class="fas fa-coins"></i> Round Off</div>
                        <div class="summary-value" id="roundoff_amount">0.00</div>
                        <input type="hidden" name="roundoff_amount" value="">
                    </div>
                </div>
                <div class="col-lg-2 col-md-4">
                    <div class="summary-card" style="background: var(--success-gradient);">
                        <div><i class="fas fa-dollar-sign"></i> Total Amount</div>
                        <div class="summary-value" id="actual_paid">0.00</div>
                        <input type="hidden" name="actual_paid" value="0">
                    </div>
                </div>
            </div>

            <div class="text-center mt-4">
                <?php if(auth()->user()->hasPermission('create_quotations')): ?>
                    <button class="btn btn-success btn-lg px-5" onclick="saveData()" id="add_old_quote">
                        <i class="fas fa-file-contract me-2"></i>CREATE QUOTATION
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- CKEditor Modal -->
<div class="modal fade" id="ckeditorBox" tabindex="-1" aria-labelledby="ckeditorBoxLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="ckeditorBoxLabel"><i class="fas fa-edit me-2"></i>Item Description</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <textarea class="form-control" name="item_and_description" id="ckeditor" placeholder="Enter detailed item description..." required rows="10"></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Cancel
                </button>
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal" onclick="editorValue()">
                    <i class="fas fa-save me-2"></i>Save Changes
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel"><i class="fas fa-check-circle me-2"></i>Quotation Created Successfully</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                </div>
                <div class="mb-3">
                    <label for="companyName" class="form-label">Company Name</label>
                    <input type="text" class="form-control" id="companyName" readonly>
                </div>
                <div class="mb-3">
                    <label for="projectNo" class="form-label">Project Number</label>
                    <input type="text" class="form-control" id="projectNo" readonly>
                </div>
                <div class="mb-3">
                    <label for="quotationNo" class="form-label">Quotation Number</label>
                    <input type="text" class="form-control" id="quotationNo" readonly>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">
                    <i class="fas fa-arrow-right me-2"></i>Continue
                </button>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script src="https://cdn.ckeditor.com/4.16.0/standard/ckeditor.js"></script>
<script>

    
async function getCompanyGstType() {
    
    console.log("Fetching company GST type...");
    const companyInput = document.getElementById('company_name_gst');
    
    if (!companyInput) {
        console.error('company_name_gst element not found');
        return;
    }
    
    const companyName = companyInput.value.trim();
    if (!companyName) {
        console.log('Company name is empty');
        return;
    }

    try {
        console.log('Searching for company:', companyName);
        const response = await fetch(`/get-company-gst-type?company_name=${encodeURIComponent(companyName)}`, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            }
        });
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        console.log('Received response:', data);
        
        const gstTypeInput = document.getElementById('gst_type');
        if (gstTypeInput) {
            if (data.gst_type) {
                gstTypeInput.value = data.gst_type;
            } else {
                gstTypeInput.value = '';
                alert('Company not found in our records');
            }
        }
    } catch (error) {
        console.error('Error fetching GST type:', error);
        alert('Error fetching company data');
    }
}



    // Initialize CKEditor
    document.addEventListener('DOMContentLoaded', function() {
        CKEDITOR.replace('ckeditor', {
            height: 400
        });

        // Add animation delays for fade-in elements
        const fadeElements = document.querySelectorAll('.fade-in');
        fadeElements.forEach((el, index) => {
            el.style.animationDelay = `${index * 0.1}s`;
        });
    });

    // Expense type selection
    function selectExpenseType(type) {
        // Reset all options
        document.querySelectorAll('.expense-option').forEach(option => {
            option.classList.remove('active');
        });
        // Hide both selects
        const directWrap = document.getElementById('direct-select');
        const indirectWrap = document.getElementById('indirect-select');
        directWrap.style.display = 'none';
        indirectWrap.style.display = 'none';
        // Remove name from both selects to avoid duplicates
        const directSelect = directWrap.querySelector('select');
        const indirectSelect = indirectWrap.querySelector('select');
        if (directSelect) directSelect.removeAttribute('name');
        if (indirectSelect) indirectSelect.removeAttribute('name');

        if (type === 'direct') {
            document.getElementById('direct-checked').checked = true;
            directWrap.style.display = 'block';
            document.querySelector('.expense-option:first-child').classList.add('active');
            if (directSelect) directSelect.setAttribute('name', 'sub_expense');
        } else if (type === 'indirect') {
            document.getElementById('indirect-checked').checked = true;
            indirectWrap.style.display = 'block';
            document.querySelector('.expense-option:last-child').classList.add('active');
            if (indirectSelect) indirectSelect.setAttribute('name', 'sub_expense');
        }
    }

    // CKEditor functions
    function editorValue() {
        let editor = CKEDITOR.instances.ckeditor;
        if (editor) {
            let editor_value = editor.getData()
                .replace(/<\/p>\s*<p>/g, '</p>\n<p>')
                .replace(/(\r\n|\n|\r){2,}/g, '\n')
                .replace(/\s{2,}/g, ' ')
                .trim();
            
            document.getElementById("description").value = editor_value;
            editor.setData(editor_value);
        }
    }

    // Input validation
    function validateInput(event, regex) {
        var input = event.target.value;
        event.target.value = input.replace(new RegExp('[^' + regex.source + ']', 'g'), '');
    }

    // Wait for DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    const projectInput = document.getElementById('project_no');
    if (!projectInput) return;

    // Project search functionality
    projectInput.addEventListener('input', function() {
        var inputVal = this.value.trim();
        
        if (inputVal.length >= 2) {
            // Get CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || 
                             document.querySelector('input[name="_token"]')?.value;
            
            if (!csrfToken) {
                console.error('CSRF token not found');
                return;
            }

            fetch("<?php echo e(route('quotations.get-projects')); ?>", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ search: inputVal })
            })
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.json();
            })
            .then(data => {
                const datalist = document.getElementById('project_list');
                if (!datalist) return;
                
                datalist.innerHTML = '';
                data.forEach(project => {
                    const option = document.createElement('option');
                    option.value = `${project.project_name} - ${project.project_no}`;
                    option.dataset.projectName = project.project_name;
                    option.dataset.projectNo = project.project_no;
                    option.dataset.companyName = project.company_name;
                    option.dataset.gstNumber = project.gst_number;
                    datalist.appendChild(option);
                });
            })
            .catch(error => console.error('Error:', error));
        }
    });

    // Project selection handler
    projectInput.addEventListener('change', function() {
        const selectedOption = document.querySelector(`#project_list option[value="${this.value}"]`);
        
        if (selectedOption) {
            const companyName = selectedOption.dataset.companyName;
            const gstNumber = selectedOption.dataset.gstNumber;
            const projName = selectedOption.dataset.projectName;
            const projNo = selectedOption.dataset.projectNo;
            
            // Enable invoice date field
            document.getElementById("invoice_date").disabled = false;
            
            // Fill company details if available
            if (companyName) {
                document.getElementById("company_name_gst").value = `${companyName}`;
                getCompanyGstType();
            }

            // Store GST number and enable Add Item button once project selected
            if (gstNumber) {
                const gstNumberInput = document.getElementById('gst_number');
                if (gstNumberInput) gstNumberInput.value = gstNumber.trim();
                // Auto-set GST type for validation and UI
                const gstTypeInput = document.getElementById('gst_type');
                if (gstTypeInput) gstTypeInput.value = (gstNumber.trim().slice(0,2) === '37') ? 'GST' : 'IGST';
            }
            const addBtn = document.getElementById('add_item_btn');
            if (addBtn) addBtn.disabled = false;

            // Set hidden project name and number fields
            document.getElementById('project_name_hidden').value = projName || '';
            document.getElementById('project_no_hidden').value = projNo || '';
        }
    });
});





    function myDate() {
        document.getElementById("template").disabled = false;
        
        let invoiceDate = document.getElementById("invoice_date").value;
        
        // Generate quotation number
        fetch("<?php echo e(route('quotations.generate-quotation-number')); ?>", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ 
                invoice_date: invoiceDate 
            })
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById("quotation_no").value = data.quotation_no;
        });
    }

    // Template functionality
    document.getElementById('template').addEventListener('input', function() {
        var search_term = this.value.trim();
        
        if (search_term.length >= 2) {
            fetch("<?php echo e(route('quotations.get-templates')); ?>", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ search: search_term })
            })
            .then(response => response.json())
            .then(data => {
                const datalist = document.getElementById('template_list');
                datalist.innerHTML = '';
                data.forEach(template => {
                    const option = document.createElement('option');
                    // Keep a human-readable value so user can search by project or quotation
                    option.value = `${template.project_name_no} - ${template.project_no} - ${template.quotation_no} - ${template.company_name} - ${template.gst_number}`;
                    // Store reliable fields in data-* to avoid hyphen parsing later
                    option.dataset.quotationNo = template.quotation_no || '';
                    option.dataset.projectNameNo = template.project_name_no || '';
                    option.dataset.projectNo = template.project_no || '';
                    option.dataset.companyName = template.company_name || '';
                    option.dataset.gstNumber = template.gst_number || '';
                    datalist.appendChild(option);
                });
            });
        }
    });

    function templateFunction() {
        const input = document.getElementById('template').value;
        const datalist = document.getElementById('template_list');
        const options = Array.from(datalist ? datalist.options : []);
        const selectedOption = options.find(opt => opt.value === input);
        if (!selectedOption) return;

        const quotation_no = selectedOption.dataset.quotationNo || '';
        const project_name_no = selectedOption.dataset.projectNameNo || '';
        const project_no = selectedOption.dataset.projectNo || '';
        const company_name = selectedOption.dataset.companyName || '';
        const gst_number = selectedOption.dataset.gstNumber || '';

       

        // Get template data
        fetch("<?php echo e(route('quotations.get-template-data')); ?>", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ 
                quotation_no: quotation_no 
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.items && data.items.length > 0) {
                // Clear existing items
                window.quotationItems = [];
                document.getElementById("table_body").innerHTML = '';
                
                // Reset summary values
                document.getElementById("cgst").textContent = '0.00';
                document.getElementById("sgst").textContent = '0.00';
                document.getElementById("igst").textContent = '0.00';
                document.getElementById("amount").textContent = '0.00';
                document.getElementById("actual_paid").textContent = '0.00';
                
                // Add items from template
                data.items.forEach(item => {
                    const normalized = {
                        item_and_description: item.description,
                        item_capacity: item.capacity,
                        hsn: item.hsn,
                        denom: item.denom,
                        quantity: item.quantity,
                        selling_price: item.selling_price,
                        // Precomputed tax amounts
                        currentIgst: parseFloat(item.igst || 0),
                        currentCgst: parseFloat(item.cgst || 0),
                        currentSgst: parseFloat(item.sgst || 0),
                        currentAmount: parseFloat(item.amount || 0),
                        currentActual_paid: parseFloat(item.total_amount || 0),
                        item_category: item.item_category,
                        item_subcategory: item.item_subcategory,
                        brand: item.brand,
                        expense_type: item.expense_type,
                        sub_expense: item.sub_expense_type
                    };
                    addItemToTable(normalized);
                });
            }
        });
    }

    // Category change event
    document.getElementById('item_category').addEventListener('change', function() {
        var selectedCategory = this.value;
        
        // Update floating label for category
        updateFloatingLabel(this);
        
        fetch("<?php echo e(route('quotations.get-subcategories')); ?>", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ category: selectedCategory })
        })
        .then(response => response.json())
        .then(data => {
            const subcategorySelect = document.getElementById('item_subcategory');
            subcategorySelect.innerHTML = '<option value="">Select Subcategory</option>';
            
            data.forEach(subcategory => {
                const option = document.createElement('option');
                option.value = subcategory.subcategory_name;
                option.textContent = subcategory.subcategory_name;
                subcategorySelect.appendChild(option);
            });
            
            // Reset floating label for subcategory since it's been cleared
            updateFloatingLabel(subcategorySelect);
        });
    });

    // Brand search functionality
    document.getElementById('brand').addEventListener('input', function() {
        var inputVal = this.value.trim().toLowerCase();
        
        if (inputVal.length >= 2) {
            fetch("<?php echo e(route('quotations.get-brands')); ?>", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ search: inputVal })
            })
            .then(response => response.json())
            .then(data => {
                const datalist = document.getElementById('brand_list');
                datalist.innerHTML = '';
                data.forEach(brand => {
                    const option = document.createElement('option');
                    option.value = brand.brand_name;
                    datalist.appendChild(option);
                });
            });
        }
    });

    // Company search functionality
    document.getElementById('company_name_gst').addEventListener('input', function() {
        var inputVal = this.value.trim().toLowerCase();
        
        // This would be similar to other search functions, but you haven't provided a route for company search
        // You would need to implement this if needed
    });

    // Initialize window.quotationItems array
    if (!window.quotationItems) {
        window.quotationItems = [];
    }

    // Function to add item to table
    function addItemToTable(item) {
        // Create unique key for this item
        const currentTime = new Date().getTime();
        item.key = currentTime;
        
        // Add to items array
        window.quotationItems.push(item);
        
        // Add to table
        let serialNumber = document.getElementById("table_body").rows.length + 1;
        
        let newRow = document.createElement("tr");
        newRow.setAttribute('id', `${currentTime}_trId`);
        newRow.className = "fade-in";
        newRow.innerHTML = `
            <td>${serialNumber}</td>
            <td style="max-width: 200px; word-wrap: break-word;">${item.item_and_description || ''}</td>
            <td>${item.item_capacity || ''}</td>
            <td>${item.hsn || ''}</td>
            <td>${item.denom || ''}</td>
            <td>${item.quantity || ''}</td>
            <td>₹${parseFloat(item.selling_price || 0).toFixed(2)}</td>
            <td id="${currentTime}_igst">₹${item.currentIgst.toFixed(2)}</td>
            <td id="${currentTime}_cgst">₹${item.currentCgst.toFixed(2)}</td>
            <td id="${currentTime}_sgst">₹${item.currentSgst.toFixed(2)}</td>
            <td id="${currentTime}_amount">₹${item.currentAmount.toFixed(2)}</td>
            <td id="${currentTime}_actual_paid">₹${item.currentActual_paid.toFixed(2)}</td>
            <td>
                <button onclick="editItem('${currentTime}')" class="btn btn-sm btn-warning me-1">
                    <i class="fas fa-edit"></i>
                </button>
                <button onclick="deleteTr('${currentTime}')" class="btn btn-sm btn-danger">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        `;

        document.getElementById("table_body").appendChild(newRow);
        
        // Update summary values
        updateSummaryValues();
    }

    // Form submission for adding items
    document.getElementById('itemForm').addEventListener('submit', function(event) {
        event.preventDefault();
        
        // Block adding items until a project is selected
        const projectVal = (document.getElementById('project_no').value || '').trim();
        if (!projectVal) {
            alert('Please select a project first.');
            document.getElementById('project_no').focus();
            return;
        }

        // Get form data
        var formData = new FormData(this);
        var obj = {};
        formData.forEach(function(value, key) {
            obj[key] = value;
        });

        // Get additional fields from the main form
        obj.company_name_gst = document.getElementById('company_name_gst').value;
        obj.project_no = document.getElementById('project_no').value;
        obj.invoice_date = document.getElementById('invoice_date').value;
        obj.validity = document.getElementById('validity').value;
        obj.delivery_days = document.getElementById('delivery_days').value;
        obj.inquiry_no = document.getElementById('inquiry_no').value;
        obj.inquiry_date = document.getElementById('inquiry_date').value;
        obj.additional_remarks = document.getElementById('remarks').value;
        obj.gst_type = document.getElementById('gst_type').value;
        
        const expenseTypeRadio = document.querySelector('input[name="expense_type"]:checked');
        // Pick sub_expense from the visible select box (direct or indirect)
        let subExpenseSelect = null;
        if (document.getElementById('direct-select').style.display !== 'none') {
            subExpenseSelect = document.querySelector('#direct-select select');
        } else if (document.getElementById('indirect-select').style.display !== 'none') {
            subExpenseSelect = document.querySelector('#indirect-select select');
        } else {
            // fallback: any named sub_expense
            subExpenseSelect = document.querySelector('select[name="sub_expense"]');
        }
        
        if (expenseTypeRadio) {
            obj.expense_type = expenseTypeRadio.value;
        }
        if (subExpenseSelect && subExpenseSelect.value) {
            obj.sub_expense = subExpenseSelect.value;
            obj.sub_expense_type = subExpenseSelect.value; // ensure backend validation passes
        }
        // Enforce presence for validation
        if (!obj.expense_type || !obj.sub_expense_type) {
            alert('Please select Expense Type and Sub Expense');
            return;
        }

        // Calculate GST values based on first two digits of GST number from hidden field
        const gstNumberRaw = (document.getElementById('gst_number')?.value || '').trim();
        const gstStateCode = gstNumberRaw.substring(0, 2);
        const isCGST_SGST = gstStateCode === '37';
        let hsn = obj.hsn ? parseFloat(obj.hsn.split('-')[1].trim()) : 0;
        let selling_price = parseFloat(obj.selling_price) || 0;
        let quantity = parseFloat(obj.quantity) || 0;
        let total_cost = (selling_price * quantity);

        let cgst = parseFloat(document.getElementById("cgst").textContent) || 0;
        let sgst = parseFloat(document.getElementById("sgst").textContent) || 0;
        let igst = parseFloat(document.getElementById("igst").textContent) || 0;
        let amount = parseFloat(document.getElementById("amount").textContent) || 0;

        let currentCgst = 0;
        let currentSgst = 0;
        let currentIgst = 0;
        let currentAmount = total_cost;
        let newCgstValue, newSgstValue, newIgstValue, newAmount, newActual_paid;
        
        if (isCGST_SGST) {
            currentCgst = Math.floor((hsn / 100 * total_cost / 2) * 100) / 100;
            currentSgst = Math.floor((hsn / 100 * total_cost / 2) * 100) / 100;
            currentIgst = 0;
            
            newCgstValue = cgst + currentCgst;
            newSgstValue = sgst + currentSgst;
            newIgstValue = igst;
            newAmount = amount + total_cost;
            newActual_paid = newAmount + newCgstValue + newSgstValue;
        } else {
            currentIgst = Math.floor((hsn / 100 * total_cost) * 100) / 100;
            currentCgst = 0;
            currentSgst = 0;
            
            newIgstValue = igst + currentIgst;
            newCgstValue = cgst;
            newSgstValue = sgst;
            newAmount = amount + total_cost;
            newActual_paid = newAmount + newIgstValue;
        }

        // Update summary displays
        document.getElementById("cgst").textContent = newCgstValue.toFixed(2);
        document.getElementById("sgst").textContent = newSgstValue.toFixed(2);
        document.getElementById("igst").textContent = newIgstValue.toFixed(2);
        document.getElementById("amount").textContent = newAmount.toFixed(2);
        document.getElementById("actual_paid").textContent = newActual_paid.toFixed(2);

        // Set calculated values
        obj.currentIgst = currentIgst;
        obj.currentCgst = currentCgst;
        obj.currentSgst = currentSgst;
        obj.currentAmount = currentAmount;
        obj.currentActual_paid = currentAmount + currentIgst + currentCgst + currentSgst;
        
        // Add to table
        addItemToTable(obj);
        
        // Keep all form fields populated so user can add the same item multiple times
        // Only reset quantity and price if you want to allow changing them for next entry
        // All other fields (category, subcategory, brand, description, capacity, hsn, denom) remain populated
        
        // Optional: If you want to reset only quantity and price, uncomment the lines below:
        // document.getElementById('quantity_id').value = '';
        // document.getElementById('price').value = '';
        // updateFloatingLabel(document.getElementById('quantity_id'));
        // updateFloatingLabel(document.getElementById('price'));
        
        // All floating labels remain in focused state since values are preserved
    });

    function deleteTr(id) {
        let igst = parseFloat(document.getElementById(`${id}_igst`).textContent.replace('₹', '')) || 0;
        let cgst = parseFloat(document.getElementById(`${id}_cgst`).textContent.replace('₹', '')) || 0;
        let sgst = parseFloat(document.getElementById(`${id}_sgst`).textContent.replace('₹', '')) || 0;
        let amount = parseFloat(document.getElementById(`${id}_amount`).textContent.replace('₹', '')) || 0;
        let actual_paid = parseFloat(document.getElementById(`${id}_actual_paid`).textContent.replace('₹', '')) || 0;

        let newCgst = parseFloat(document.getElementById("cgst").textContent) || 0;
        let newSgst = parseFloat(document.getElementById("sgst").textContent) || 0;
        let newIgst = parseFloat(document.getElementById("igst").textContent) || 0;
        let newAmount = parseFloat(document.getElementById("amount").textContent) || 0;
        let newActual_paid = parseFloat(document.getElementById("actual_paid").textContent) || 0;

        // Update summary displays
        document.getElementById("cgst").textContent = (newCgst - cgst).toFixed(2);
        document.getElementById("sgst").textContent = (newSgst - sgst).toFixed(2);
        document.getElementById("igst").textContent = (newIgst - igst).toFixed(2);
        document.getElementById("amount").textContent = (newAmount - amount).toFixed(2);
        document.getElementById("actual_paid").textContent = (newActual_paid - actual_paid).toFixed(2);

        // Remove the row from the DOM with animation
        const row = document.getElementById(`${id}_trId`);
        row.style.opacity = '0';
        row.style.transform = 'translateX(-100%)';
        setTimeout(() => {
            row.remove();
            updateSerialNumbers();
        }, 300);
        
        // Remove from items array
        if (window.quotationItems) {
            window.quotationItems = window.quotationItems.filter(item => item.key != id);
        }
    }

    function editItem(id) {
        // Find the item in the array
        const item = window.quotationItems.find(item => item.key == id);
        if (item) {
            // Populate the form with item data
            document.getElementById('item_category').value = item.item_category || '';
            document.getElementById('brand').value = item.brand || '';
            document.getElementById('description').value = item.item_and_description || '';
            document.querySelector('input[name="item_capacity"]').value = item.item_capacity || '';
            document.getElementById('hsn').value = item.hsn || '';
            document.getElementById('denom').value = item.denom || '';
            document.getElementById('quantity_id').value = item.quantity || '';
            document.getElementById('price').value = item.selling_price || '';
            
            // Update floating labels
            updateFloatingLabel(document.getElementById('item_category'));
            updateFloatingLabel(document.getElementById('brand'));
            updateFloatingLabel(document.getElementById('description'));
            updateFloatingLabel(document.querySelector('input[name="item_capacity"]'));
            updateFloatingLabel(document.getElementById('hsn'));
            updateFloatingLabel(document.getElementById('denom'));
            updateFloatingLabel(document.getElementById('quantity_id'));
            updateFloatingLabel(document.getElementById('price'));
            
            // Load subcategories if category is set
            if (item.item_category) {
                const categorySelect = document.getElementById('item_category');
                categorySelect.dispatchEvent(new Event('change'));
                // Set subcategory after a short delay to allow subcategories to load
                setTimeout(() => {
                    if (item.item_subcategory) {
                        document.getElementById('item_subcategory').value = item.item_subcategory || '';
                        updateFloatingLabel(document.getElementById('item_subcategory'));
                    }
                }, 300);
            }
            
            // Delete the current item
            deleteTr(id);
            
            // Scroll to form
            document.getElementById('itemForm').scrollIntoView({ behavior: 'smooth' });
        }
    }

    function updateSerialNumbers() {
        const rows = document.querySelectorAll('#table_body tr');
        rows.forEach((row, index) => {
            row.cells[0].textContent = index + 1;
        });
    }

    function updateSummaryValues() {
        // Recalculate all summary values from items
        let totalIgst = 0;
        let totalCgst = 0;
        let totalSgst = 0;
        let totalAmount = 0;
        let totalActualPaid = 0;

        window.quotationItems.forEach(item => {
            totalIgst += item.currentIgst || 0;
            totalCgst += item.currentCgst || 0;
            totalSgst += item.currentSgst || 0;
            totalAmount += item.currentAmount || 0;
            totalActualPaid += item.currentActual_paid || 0;
        });

        document.getElementById("cgst").textContent = totalCgst.toFixed(2);
        document.getElementById("sgst").textContent = totalSgst.toFixed(2);
        document.getElementById("igst").textContent = totalIgst.toFixed(2);
        document.getElementById("amount").textContent = totalAmount.toFixed(2);
        document.getElementById("actual_paid").textContent = totalActualPaid.toFixed(2);
    }

    function saveData() {
        // Check if the table has any rows
        if (document.querySelectorAll('#table_body tr').length === 0) {
            alert("Table is empty. Please add items or select a template.");
            return;
        }

        // Check required top-level fields that backend requires
        const projectValForSave = (document.getElementById('project_no').value || '').trim();
        const invoiceDateForSave = (document.getElementById('invoice_date').value || '').trim();
        const validityForSave = (document.getElementById('validity').value || '').trim();
        const deliveryForSave = (document.getElementById('delivery_days').value || '').trim();
        const gstTypeForSave = (document.getElementById('gst_type').value || '').trim();

        if (!projectValForSave || !invoiceDateForSave || !validityForSave || !deliveryForSave || !gstTypeForSave) {
            alert("Please fill in all required fields: Project, Invoice Date, Validity, Delivery Days and GST Type.");
            return;
        }

        var tableData = [];
        let projectString = document.getElementById("project_no").value;
        let projectParts = projectString.split('-');
        let projectNo = projectParts.length >= 2 ? 
            projectParts[projectParts.length - 2].trim() + '-' + projectParts[projectParts.length - 1].trim() : 
            projectString;

        // Get global expense settings to use as fallback for items that don't have them (e.g. from templates)
        const globalExpenseType = document.querySelector('input[name="expense_type"]:checked')?.value || '';
        let globalSubExpense = '';
        if (document.getElementById('direct-select').style.display !== 'none') {
            globalSubExpense = document.getElementById('direct').value;
        } else if (document.getElementById('indirect-select').style.display !== 'none') {
            globalSubExpense = document.getElementById('indirect').value;
        }

        let anyMissingExpense = false;

        document.querySelectorAll('#table_body tr').forEach(function(tr, row) {
            const cells = tr.cells;
            if (cells.length > 0) {
                let itemExpenseType = window.quotationItems[row]?.expense_type || globalExpenseType || '';
                let itemSubExpenseType = window.quotationItems[row]?.sub_expense || window.quotationItems[row]?.sub_expense_type || globalSubExpense || '';
                
                if (!itemExpenseType || !itemSubExpenseType) {
                    anyMissingExpense = true;
                }

                tableData[row] = {
                    "description": cells[1].textContent,
                    "capacity": cells[2].textContent,
                    "hsn": cells[3].textContent,
                    "denom": cells[4].textContent,
                    "quantity": parseFloat(cells[5].textContent) || 0,
                    "selling_price": parseFloat(cells[6].textContent.replace('₹', '')) || 0,
                    "igst": parseFloat(cells[7].textContent.replace('₹', '')) || 0,
                    "cgst": parseFloat(cells[8].textContent.replace('₹', '')) || 0,
                    "sgst": parseFloat(cells[9].textContent.replace('₹', '')) || 0,
                    "amount": parseFloat(cells[10].textContent.replace('₹', '')) || 0,
                    "total_amount": parseFloat(cells[11].textContent.replace('₹', '')) || 0,
                    "item_category": window.quotationItems[row]?.item_category || '',
                    "item_subcategory": window.quotationItems[row]?.item_subcategory || '',
                    "brand": window.quotationItems[row]?.brand || '',
                    "company_name": document.getElementById('company_name_gst').value.split('-')[0]?.trim() || '',
                    "gst_number": document.getElementById('company_name_gst').value.split('-')[1]?.trim() || '',
                    "additional_remarks": document.getElementById('remarks').value,
                    "expense_type": itemExpenseType,
                    "sub_expense_type": itemSubExpenseType,
                    "project_name": document.getElementById('project_no').value.split('-')[0]?.trim() || '',
                    "project_number": projectNo
                };
            }
        });

        if (anyMissingExpense) {
            alert("Please select Expense Type and Sub Expense at the top of the page for items missing these details.");
            return;
        }

        // Prepare data for submission
        let submissionData = {
            project_no_display: document.getElementById("project_no").value,
            project_name: document.getElementById("project_name_hidden").value,
            project_no: document.getElementById("project_no_hidden").value,
            invoice_date: document.getElementById("invoice_date").value,
            validity: document.getElementById("validity").value,
            delivery_days: document.getElementById("delivery_days").value,
            warranty: document.getElementById("warranty").value,
            inquiry_no: document.getElementById("inquiry_no").value,
            inquiry_date: document.getElementById("inquiry_date").value,
            additional_remarks: document.getElementById("remarks").value,
            gst_type: document.getElementById("gst_type").value,
            gst_number: document.getElementById("gst_number")?.value || '',
            items: tableData
        };

        // Show loading state
        const submitBtn = document.getElementById('add_old_quote');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Creating Quotation...';
        submitBtn.disabled = true;

        // Submit via AJAX
        fetch("<?php echo e(route('quotations.store')); ?>", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(submissionData)
        })
        .then(response => response.json())
        .then(data => {
        //     console.log("Response object:", data);

        // // Pretty-print the response for easier reading
        // console.log("Formatted Response:", JSON.stringify(data, null, 2));

            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
            
            if (data.success) {
                document.getElementById("quotationNo").value = data.quotation_no;
                document.getElementById("projectNo").value = data.project_no;
                document.getElementById("companyName").value = data.company_name;
                
                const modal = new bootstrap.Modal(document.getElementById('exampleModal'));
                modal.show();
                
                document.getElementById('exampleModal').addEventListener('hidden.bs.modal', function () {
                    window.location.href = "<?php echo e(route('quotations.show')); ?>";
                });
            } else {
                alert('Error creating quotation: ' + data.message);
            }
        })
        .catch(error => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
            console.error('Error:', error);
            alert('An error occurred while creating the quotation.');
        });
    }

    // Add smooth scrolling for better UX
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });

    // Add floating label functionality
    function updateFloatingLabel(element) {
        const parent = element.parentElement;
        if (element.value && element.value.trim() !== '' && element.value !== 'Select Category' && element.value !== 'Select Subcategory' && element.value !== 'Select HSN' && element.value !== 'Select Denomination') {
            parent.classList.add('focused');
        } else {
            parent.classList.remove('focused');
        }
    }

    document.querySelectorAll('.floating-label input, .floating-label select, .floating-label textarea').forEach(element => {
        // Handle focus
        element.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });
        
        // Handle blur
        element.addEventListener('blur', function() {
            updateFloatingLabel(this);
        });
        
        // Handle change (especially for selects)
        element.addEventListener('change', function() {
            updateFloatingLabel(this);
        });
        
        // Handle input (for text inputs and datalist)
        element.addEventListener('input', function() {
            updateFloatingLabel(this);
        });
        
        // Check if field has value on page load
        updateFloatingLabel(element);
    });
</script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('styles'); ?>
<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        --dark-bg: #1a1a2e;
        --card-bg: #16213e;
        --text-light: #e94560;
        --border-color: #e3e6f0;
        --shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        --shadow-lg: 0 1rem 3rem rgba(0, 0, 0, 0.175);
    }

    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        min-height: 100vh;
    }

    .main-header {
        background: var(--primary-gradient);
        color: white;
        padding: 2rem 0;
        margin-bottom: 2rem;
        box-shadow: var(--shadow-lg);
    }

    .card {
        border: none;
        border-radius: 15px;
        box-shadow: var(--shadow);
        background: white;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
    }

    .card-header {
        background: var(--primary-gradient);
        color: white;
        border-radius: 15px 15px 0 0;
        padding: 1.5rem;
        border: none;
    }

    .form-control, .form-select {
        border-radius: 10px;
        border: 2px solid #e3e6f0;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
    }

    .floating-label .form-control:focus,
    .floating-label .form-select:focus {
        padding-top: 1.25rem;
        padding-bottom: 0.5rem;
    }

    .floating-label.focused .form-control:not(:focus),
    .floating-label.focused .form-select:not(:focus) {
        padding-top: 1.25rem;
        padding-bottom: 0.5rem;
    }

    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }

    .btn {
        border-radius: 10px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-primary {
        background: var(--primary-gradient);
        border: none;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }

    .btn-success {
        background: var(--success-gradient);
        border: none;
    }

    .btn-danger {
        background: var(--secondary-gradient);
        border: none;
    }

    .expense-selector {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: var(--shadow);
    }

    .expense-option {
        display: flex;
        align-items: center;
        padding: 1rem;
        border: 2px solid #e3e6f0;
        border-radius: 10px;
        margin: 0.5rem;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .expense-option:hover {
        border-color: #667eea;
        background: rgba(102, 126, 234, 0.05);
    }

    .expense-option.active {
        border-color: #667eea;
        background: rgba(102, 126, 234, 0.1);
    }

    .expense-option input[type="radio"] {
        margin-right: 1rem;
        transform: scale(1.2);
    }

    .table-container {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: var(--shadow);
    }

    .table-header {
        background: var(--primary-gradient);
        color: white;
        padding: 1.5rem;
        text-align: center;
    }

    .table {
        margin: 0;
    }

    .table thead th {
        background: rgba(102, 126, 234, 0.1);
        border: none;
        font-weight: 600;
        color: #495057;
        padding: 1rem 0.75rem;
    }

    .table tbody td {
        padding: 0.75rem;
        vertical-align: middle;
        border-color: #e3e6f0;
    }

    .summary-section {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        box-shadow: var(--shadow);
    }

    .summary-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 10px;
        padding: 1.5rem;
        text-align: center;
        margin-bottom: 1rem;
    }

    .summary-value {
        font-size: 1.5rem;
        font-weight: bold;
        margin-top: 0.5rem;
    }

    .form-section {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: var(--shadow);
    }

    .section-title {
        color: #495057;
        font-weight: 600;
        margin-bottom: 1.5rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #e3e6f0;
    }

    .floating-label {
        position: relative;
        margin-bottom: 1.5rem;
    }

    .floating-label label {
        position: absolute;
        top: 50%;
        left: 1rem;
        transform: translateY(-50%);
        background: white;
        padding: 0 0.5rem;
        color: #6c757d;
        transition: all 0.3s ease;
        pointer-events: none;
        z-index: 1;
    }

    /* Labels that come AFTER input/select */
    .floating-label input:focus + label,
    .floating-label input:not(:placeholder-shown) + label,
    .floating-label select:focus + label {
        top: 0;
        transform: translateY(-50%);
        font-size: 0.875rem;
        color: #667eea;
    }

    /* Labels that come BEFORE input/select - using focused class */
    .floating-label.focused label {
        top: 0;
        transform: translateY(-50%);
        font-size: 0.875rem;
        color: #667eea;
    }

    .modal-content {
        border-radius: 15px;
        border: none;
    }

    .modal-header {
        background: var(--primary-gradient);
        color: white;
        border-radius: 15px 15px 0 0;
    }

    .fade-in {
        animation: fadeIn 0.5s ease-in;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .gradient-text {
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    @media (max-width: 768px) {
        .table-container {
            overflow-x: auto;
        }
        
        .form-section {
            padding: 1rem;
        }
    }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/quotations/index.blade.php ENDPATH**/ ?>