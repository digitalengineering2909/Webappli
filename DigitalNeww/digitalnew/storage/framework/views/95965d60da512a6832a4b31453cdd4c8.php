

<?php $__env->startSection('styles'); ?>
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<!-- DataTables CSS -->
<link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet" />
<link href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap5.min.css" rel="stylesheet" />
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-4 mt-4">
    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
    <?php endif; ?>
    
    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <?php echo e(isset($companyGst) ? 'Edit Company GST' : 'Add New Company GST'); ?>

        </div>
        <div class="card-body">
            <form action="<?php echo e(isset($companyGst) ? route('company-gst.update', $companyGst->id) : route('company-gst.store')); ?>" 
                  method="POST" id="gst_form" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <?php if(isset($companyGst)): ?>
                    <?php echo method_field('PUT'); ?>
                <?php endif; ?>

                <div class="row gx-3 mb-3">
                    <div class="col-md-4">
                        <label class="small mb-1">GST State Code</label>
                        <select class="form-control" name="gst_state_code" id="gst_state_code" required>
                            <option value="">Select GST code</option>
                            <?php $__currentLoopData = $states; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $state): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($state->state_gst); ?>" 
                                        data-state="<?php echo e($state->state_name); ?>"
                                        <?php if(isset($companyGst) && $companyGst->gst_state_code == $state->state_gst): echo 'selected'; endif; ?>>
                                    <?php echo e($state->state_gst); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="small mb-1">GST Number</label>
                        <input class="form-control" id="gst_number" type="text" 
                               name="gst_number" value="<?php echo e($companyGst->gst_number ?? old('gst_number')); ?>" 
                               placeholder="GST number" required>
                        <p id="gstNumber" class="text-danger d-none">Invalid GST number</p>
                    </div>
                    <div class="col-md-4">
                        <label class="small mb-1">Company Name</label>
                        <input class="form-control" id="company_name" type="text" 
                               name="company_name" value="<?php echo e($companyGst->company_name ?? old('company_name')); ?>" 
                               placeholder="Company name" required>
                    </div>
                </div>

                <div class="row gx-3 mb-3">
                    <div class="col-md-4">
                        <label class="small mb-1">PAN Number</label>
                        <input class="form-control" id="pan_no" type="text" 
                               name="pan_no" value="<?php echo e($companyGst->pan_no ?? old('pan_no')); ?>" 
                               placeholder="PAN number">
                        <p id="panNumber" class="text-danger d-none">Invalid PAN number</p>
                    </div>
                    <div class="col-md-4">
                        <label class="small mb-1">TAN Number</label>
                        <input class="form-control" id="tan_no" type="text" 
                               name="tan_no" value="<?php echo e($companyGst->tan_no ?? old('tan_no')); ?>" 
                               placeholder="TAN number">
                    </div>
                    <div class="col-md-4">
                        <label class="small mb-1">Mobile Number</label>
                        <input class="form-control" id="mobile_no" type="text" 
                               name="mobile_no" value="<?php echo e($companyGst->mobile_no ?? old('mobile_no')); ?>" 
                               placeholder="Mobile number" required>
                        <p id="mobileNumber" class="text-danger d-none">Invalid mobile number</p>
                    </div>
                </div>

                <div class="row gx-3 mb-3">
                    <div class="col-md-4">
                        <label class="small mb-1">State Name</label>
                        <input class="form-control" id="state_name" type="text" 
                               name="state_name" value="<?php echo e($companyGst->state_name ?? old('state_name')); ?>" 
                               placeholder="State name" readonly>
                    </div>
                    <div class="col-md-4">
                        <label class="small mb-1">Email</label>
                        <input class="form-control" id="email" type="email" 
                               name="email_id" value="<?php echo e($companyGst->email_id ?? old('email_id')); ?>" 
                               placeholder="Email" required>
                        <p id="emailError" class="text-danger d-none">Invalid email</p>
                    </div>
                    <div class="col-md-4">
                        <label class="small mb-1">Pin Code</label>
                        <input class="form-control" id="pin_code" type="text" 
                               name="pin_code" value="<?php echo e($companyGst->pin_code ?? old('pin_code')); ?>" 
                               placeholder="Pin code" required>
                    </div>
                </div>

                <div class="row gx-3 mb-3">
                    <div class="col-md-6">
                        <label class="small mb-1">Company Address</label>
                        <textarea class="form-control" id="address" name="company_address" 
                                  placeholder="Company address" required><?php echo e($companyGst->address ?? old('company_address')); ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="small mb-1">Remarks</label>
                        <textarea class="form-control" id="remarks" name="remarks" 
                                  placeholder="Remarks"><?php echo e($companyGst->remarks ?? old('remarks')); ?></textarea>
                    </div>
                </div>

                <div class="row gx-3 mb-3">
                    <div class="col-md-4">
                        <label class="small mb-1">Company Established</label>
                        <input class="form-control" id="company_established" type="date" 
                               name="company_established" value="<?php echo e($companyGst->company_established ?? old('company_established')); ?>" 
                               required>
                    </div>
                    <div class="col-md-4">
                        <label class="small mb-1">City</label>
                        <select class="form-control" id="city_id" name="city" required
                                <?php if(isset($companyGst) && $companyGst->city): ?> data-selected-city="<?php echo e($companyGst->city); ?>" <?php endif; ?>>
                            <option value="">Select City</option>
                        </select>
                        <!-- Hidden field for designation (auto-filled with city name for backward compatibility) -->
                        <input type="hidden" id="designation" name="designation" value="<?php echo e(isset($companyGst) ? ($companyGst->designation ?? $companyGst->city ?? '') : old('designation')); ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="small mb-1">GST Type</label>
                        <select class="form-control" id="company_gst_type" name="company_gst_type" required>
                            <option value="GST" <?php if(isset($companyGst) && $companyGst->company_gst_type == 'GST'): echo 'selected'; endif; ?>>GST</option>
                            <option value="NON GST" <?php if(isset($companyGst) && $companyGst->company_gst_type == 'NON GST'): echo 'selected'; endif; ?>>NON GST</option>
                        </select>
                    </div>
                </div>

                <div class="row gx-3 mb-3">
                    <div class="col-md-4">
                        <label class="small mb-1">Deals in</label>
                        <input class="form-control" id="deals_in" type="text" 
                               name="deals_in" value="<?php echo e($companyGst->deals_in ?? old('deals_in')); ?>" 
                               placeholder="Deals in">
                    </div>
                </div>

                <div class="form-group text-end mt-4">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#additionalModal">
                        Open Additional Info
                    </button>
                    <button type="submit" class="btn btn-primary" id="save-btn">
                        <?php echo e(isset($companyGst) ? 'Update' : 'Save'); ?>

                    </button>
                    <?php if(isset($companyGst)): ?>
                        <a href="<?php echo e(route('company-gst.index')); ?>" class="btn btn-secondary">Cancel</a>
                    <?php endif; ?>
                </div>

                <!-- Additional Info Modal -->
                <div class="modal fade" id="additionalModal" tabindex="-1" aria-labelledby="additionalModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title" id="additionalModalLabel">Additional Info</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="mobileNo">Secondary Mobile No:</label>
                                    <input type="text" class="form-control" id="mobileNo" name="modal_mobile_no"
                                           value="<?php echo e($companyGst->companyMain->mobile_no2 ?? old('modal_mobile_no')); ?>">
                                </div>
                                <div class="form-group">
                                    <label for="color">Color:</label>
                                    <input type="text" class="form-control" id="color" name="modal_color"
                                           value="<?php echo e($companyGst->companyMain->color ?? old('modal_color')); ?>">
                                </div>
                                <div class="form-group">
                                    <label for="logo">Logo:</label>
                                    <input type="file" class="form-control" id="logo" name="logo">
                                    <?php if(isset($companyGst) && $companyGst->companyMain && $companyGst->companyMain->logo): ?>
                                        <small>Current: <?php echo e(basename($companyGst->companyMain->logo)); ?></small>
                                    <?php endif; ?>
                                </div>
                                <div class="form-group">
                                    <label for="header">Header:</label>
                                    <input type="file" class="form-control" id="header" name="header">
                                    <?php if(isset($companyGst) && $companyGst->companyMain && $companyGst->companyMain->header): ?>
                                        <small>Current: <?php echo e(basename($companyGst->companyMain->header)); ?></small>
                                    <?php endif; ?>
                                </div>
                                <div class="form-group">
                                    <label for="footer">Footer:</label>
                                    <input type="file" class="form-control" id="footer" name="footer">
                                    <?php if(isset($companyGst) && $companyGst->companyMain && $companyGst->companyMain->footer): ?>
                                        <small>Current: <?php echo e(basename($companyGst->companyMain->footer)); ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- View Company Details Modal -->
                <div class="modal fade" id="viewCompanyModal" tabindex="-1" aria-labelledby="viewCompanyModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header bg-info text-white">
                                <h5 class="modal-title" id="viewCompanyModalLabel">Company GST Details</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body" id="companyDetailsContent">
                                <div class="text-center">
                                    <div class="spinner-border text-primary" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                    <p>Loading company details...</p>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <?php if(count($companyGsts) > 0): ?>
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped" id="datatablesSimple">
                <thead>
                    <tr>
                        <th>GST No</th>
                        <th>Company Name</th>
                        <th>State</th>
                        <th>Mobile</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $companyGsts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $company): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($company->gst_number); ?></td>
                        <td><?php echo e($company->company_name); ?></td>
                        <td><?php echo e($company->state_name); ?></td>
                        <td><?php echo e($company->mobile_no); ?></td>
                        <td><?php echo e($company->email_id); ?></td>
                        <td>
                            <button type="button" class="btn btn-sm btn-info me-1" onclick="viewCompanyDetails(<?php echo e($company->id); ?>)">
                                <i class="fas fa-eye"></i> View
                            </button>
                            <a href="<?php echo e(route('company-gst.edit', $company->id)); ?>" class="btn btn-sm btn-warning me-1">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="<?php echo e(route('company-gst.destroy', $company->id)); ?>" method="POST" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<!-- Select2 JS - Load after jQuery (which is in layout) -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.4.1/js/responsive.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        console.log('Document ready - initializing city dropdown');
        
        // Add click handler to submit button for debugging
        $('#save-btn').on('click', function(e) {
            console.log('Save button clicked');
            console.log('Form element:', $('#gst_form')[0]);
        });
        
        // Store saved city info for edit mode
        var savedCityName = null;
        <?php if(isset($companyGst) && $companyGst->city): ?>
            savedCityName = "<?php echo e($companyGst->city); ?>";
            console.log('Saved city name:', savedCityName);
        <?php endif; ?>

        // Initialize Select2 on city dropdown
        $('#city_id').select2({
            placeholder: 'Select City',
            allowClear: true,
            width: '100%'
        });


        // Function to load cities for a state
        function loadCitiesForState(stateCode) {

            // Clear and disable city dropdown
            $('#city_id').empty().append('<option value="">Select City</option>');
            $('#city_id').val('').trigger('change');
            $('#city_id').prop('disabled', true);

            if (stateCode) {
                $.ajax({
                    url: '/company-gst/cities-by-state',
                    method: 'GET',
                    data: { gst_state_code: stateCode },
                    dataType: 'json',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    success: function(cities) {

                        $('#city_id').empty().append('<option value="">Select City</option>');

                        if (cities && cities.length > 0) {
                            $.each(cities, function(index, city) {
                                $('#city_id').append(
                                    $('<option></option>')
                                        .attr('value', city.id)
                                        .text(city.city_name)
                                );
                            });
                            $('#city_id').prop('disabled', false);

                            // Trigger change to update Select2 display
                            $('#city_id').trigger('change.select2');

                            // In edit mode, try to select the saved city
                            if (isEditMode && savedCityName) {
                                setTimeout(function() {
                                    $('#city_id option').each(function() {
                                        if ($(this).text() === savedCityName) {
                                            $('#city_id').val($(this).val()).trigger('change').trigger('change.select2');
                                            return false;
                                        }
                                    });
                                }, 100);
                            }
                        } else {
                            $('#city_id').append('<option value="">No cities found</option>');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error loading cities for state:', stateCode, '- Status:', xhr.status);
                        $('#city_id').empty().append('<option value="">Error loading cities</option>');
                    }
                });
            }
        }

        // Debug: Log available state codes
        console.log('Available state codes:');
        $('#gst_state_code option').each(function() {
            console.log('State:', $(this).text(), 'Value:', $(this).val());
        });

        // Check if in edit mode and load cities
        var isEditMode = <?php echo e(isset($companyGst) ? 'true' : 'false'); ?>;

        if (isEditMode) {
            var currentStateCode = $('#gst_state_code').val();
            if (currentStateCode) {
                loadCitiesForState(currentStateCode);
            }
        } else {
            // In create mode, disable city dropdown until state is selected
            $('#city_id').prop('disabled', true);
        }

        // State code change handler
        $('#gst_state_code').on('change', function() {
            const selectedOption = $(this).find('option:selected');
            const stateName = selectedOption.attr('data-state') || selectedOption.data('state');
            const gstStateCode = $(this).val();

            // Set state name
            if (stateName) {
                $('#state_name').val(stateName);
            }

            // Load cities for the selected state
            if (gstStateCode && gstStateCode !== '') {
                loadCitiesForState(gstStateCode);
            }
        });
        
        // Auto-fill designation field when city is selected (for backward compatibility)
        // This ensures the required 'designation' field is populated with city name
        $(document).on('change', '#city_id', function() {
            const selectedOption = $(this).find('option:selected');
            const cityName = selectedOption.text();
            const cityValue = $(this).val();
            
            // Update designation hidden field with city name when valid city is selected
            if (cityValue && cityValue !== '' && cityName && 
                cityName !== 'Select City' && 
                cityName !== 'No cities found' && 
                cityName !== 'Error loading cities') {
                $('#designation').val(cityName);
                console.log('Designation auto-filled with city name:', cityName);
            } else if (cityValue === '' || !cityValue) {
                $('#designation').val('');
            }
        });
        
        // Also trigger on page load if value exists (for edit mode)
        if ($('#gst_state_code').val()) {
        }

        // Form validation and submission
        $('#gst_form').on('submit', function(e) {
            console.log('=== FORM SUBMIT EVENT TRIGGERED ===');
            
            // Ensure city dropdown is enabled before submission (Select2 requires this)
            // Disabled fields don't submit their values
            const citySelect = $('#city_id');
            
            // Always enable the city select before submission
            citySelect.prop('disabled', false);
            
            // Force Select2 to sync value to underlying select element
            citySelect.trigger('change.select2');
            
            // Get city value (use both Select2 and native select to be sure)
            const cityValue = citySelect.val();
            const cityValueNative = citySelect[0] ? citySelect[0].value : null;
            console.log('City value (Select2):', cityValue);
            console.log('City value (Native):', cityValueNative);
            
            // Use the value that exists
            const finalCityValue = cityValue || cityValueNative;
            
            // Validate city is selected
            if (!finalCityValue || finalCityValue === '' || finalCityValue === null) {
                alert('Please select a city');
                e.preventDefault();
                citySelect.focus();
                return false;
            }
            
            // Ensure the value is set in the select element
            if (!citySelect.val()) {
                citySelect.val(finalCityValue).trigger('change');
            }
            
            // Validate state name is filled
            const stateName = $('#state_name').val();
            if (!stateName) {
                alert('Please select a state');
                e.preventDefault();
                $('#gst_state_code').focus();
                return false;
            }
            
            let isValid = true;
            
            // GST number validation
            const gstRegex = /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}[Z]{1}[0-9A-Z]{1}$/;
            if (!gstRegex.test($('#gst_number').val())) {
                $('#gstNumber').removeClass('d-none');
                isValid = false;
            } else {
                $('#gstNumber').addClass('d-none');
            }

            // PAN validation
            const panRegex = /^[A-Z]{5}[0-9]{4}[A-Z]{1}$/;
            if ($('#pan_no').val() && !panRegex.test($('#pan_no').val())) {
                $('#panNumber').removeClass('d-none');
                isValid = false;
            } else {
                $('#panNumber').addClass('d-none');
            }

            // Mobile validation
            const mobileRegex = /^[6-9]\d{9}$/;
            if (!mobileRegex.test($('#mobile_no').val())) {
                $('#mobileNumber').removeClass('d-none');
                isValid = false;
            } else {
                $('#mobileNumber').addClass('d-none');
            }

            // Email validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test($('#email').val())) {
                $('#emailError').removeClass('d-none');
                isValid = false;
            } else {
                $('#emailError').addClass('d-none');
            }

            if (!isValid) {
                console.log('Form validation failed');
                e.preventDefault();
                return false;
            }
            
            console.log('Form validation passed, submitting...');
            
            // Log all form data before submission
            const formData = new FormData(this);
            console.log('=== FORM DATA BEING SUBMITTED ===');
            for (let [key, value] of formData.entries()) {
                console.log(key + ':', value);
            }
            console.log('City value:', $('#city_id').val());
            console.log('State name:', $('#state_name').val());
            console.log('GST State Code:', $('#gst_state_code').val());
            console.log('=== END FORM DATA ===');
            
            // Let the form submit normally
            return true;
        });

        // Initialize DataTable
        $('#datatablesSimple').DataTable({
            responsive: true,
            pageLength: 10,
            lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
            order: [], // Disable automatic sorting to preserve server-side ordering
            language: {
                search: "Search companies:",
                lengthMenu: "Show _MENU_ companies per page",
                info: "Showing _START_ to _END_ of _TOTAL_ companies",
                infoEmpty: "No companies found",
                infoFiltered: "(filtered from _MAX_ total companies)",
                paginate: {
                    first: "First",
                    last: "Last",
                    next: "Next",
                    previous: "Previous"
                }
            },
            columnDefs: [
                {
                    targets: -1, // Last column (Actions)
                    orderable: false,
                    searchable: false
                }
            ]
        });
    });

    // Function to view company details
    function viewCompanyDetails(companyId) {
        console.log('View button clicked for company ID:', companyId);

        // Show loading in modal
        $('#companyDetailsContent').html(`
            <div class="text-center">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p>Loading company details...</p>
            </div>
        `);

        // Show modal
        $('#viewCompanyModal').modal('show');

        // Fetch company details
        $.ajax({
            url: '/company-gst/' + companyId,
            method: 'GET',
            dataType: 'json',
            success: function(response) {
                console.log('Company details response:', response);
                console.log('Response success:', response.success);
                console.log('Response company:', response.company);

                if (response.success && response.company) {
                    const company = response.company;

                    // Debug: Log company data
                    console.log('Company data:', company);
                    console.log('Company name:', company.company_name);
                    console.log('Address:', company.address);

                    // Format company details
                    let html = `
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="text-primary mb-3"><i class="fas fa-building me-2"></i>Company Information</h6>
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <td class="fw-bold">GST Number:</td>
                                        <td>${company.gst_number || 'N/A'}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Company Name:</td>
                                        <td>${company.company_name || 'N/A'}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">PAN Number:</td>
                                        <td>${company.pan_no || 'N/A'}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">TAN Number:</td>
                                        <td>${company.tan_no || 'N/A'}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">GST Type:</td>
                                        <td>${company.company_gst_type || 'N/A'}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Deals In:</td>
                                        <td>${company.deals_in || 'N/A'}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Established:</td>
                                        <td>${company.company_established ? company.company_established : 'N/A'}</td>
                                    </tr>
                                </table>
                            </div>

                            <div class="col-md-6">
                                <h6 class="text-primary mb-3"><i class="fas fa-map-marker-alt me-2"></i>Address & Contact</h6>
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <td class="fw-bold">State Code:</td>
                                        <td>${company.gst_state_code || 'N/A'}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">State:</td>
                                        <td>${company.state_name || 'N/A'}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">City:</td>
                                        <td>${company.city || 'N/A'}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Pin Code:</td>
                                        <td>${company.pin_code || 'N/A'}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Mobile:</td>
                                        <td>${company.mobile_no || 'N/A'}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold">Email:</td>
                                        <td>${company.email_id || 'N/A'}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-12">
                                <h6 class="text-primary mb-3"><i class="fas fa-address-card me-2"></i>Full Address</h6>
                                <div class="border p-3 bg-light rounded">
                                    ${company.address || 'N/A'}
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-12">
                                <h6 class="text-primary mb-3"><i class="fas fa-sticky-note me-2"></i>Remarks</h6>
                                <div class="border p-3 bg-light rounded">
                                    ${company.remarks || 'No remarks available'}
                                </div>
                            </div>
                        </div>
                    `;

                    // Add additional info if available
                    if (company.companyMain) {
                        html += `
                            <div class="row mt-3">
                                <div class="col-12">
                                    <h6 class="text-primary mb-3"><i class="fas fa-info-circle me-2"></i>Additional Information</h6>
                                    <table class="table table-sm table-borderless">
                                        <tr>
                                            <td class="fw-bold">Secondary Mobile:</td>
                                            <td>${company.companyMain.mobile_no2 || 'N/A'}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Color:</td>
                                            <td>${company.companyMain.color || 'N/A'}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Logo:</td>
                                            <td>${company.companyMain.logo ? '<a href="' + company.companyMain.logo + '" target="_blank">View Logo</a>' : 'N/A'}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Header:</td>
                                            <td>${company.companyMain.header ? '<a href="' + company.companyMain.header + '" target="_blank">View Header</a>' : 'N/A'}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold">Footer:</td>
                                            <td>${company.companyMain.footer ? '<a href="' + company.companyMain.footer + '" target="_blank">View Footer</a>' : 'N/A'}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        `;
                    }

                    $('#companyDetailsContent').html(html);
                } else {
                    $('#companyDetailsContent').html(`
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Error loading company details: ${response.message || 'Unknown error'}
                        </div>
                    `);
                }
            },
            error: function(xhr, status, error) {
                console.error('Error fetching company details:', error);
                $('#companyDetailsContent').html(`
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Error loading company details. Please try again.
                    </div>
                `);
            }
        });
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/company/company_gst.blade.php ENDPATH**/ ?>