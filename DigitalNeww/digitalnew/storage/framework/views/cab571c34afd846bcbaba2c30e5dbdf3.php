

<?php $__env->startSection('content'); ?>
<div class="container mt-4">
    <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('sub_gst.store')); ?>" id="subGstForm">
        <?php echo csrf_field(); ?>
        <div class="row mb-3">
            <div class="col-md-3">
                <label>Company Name</label>
                <input class="form-control" list="company_list" name="company_name" id="company_name" placeholder="Search Company" required>
                <input type="hidden" name="selected_gst_number" id="selected_gst_number">
                <datalist id="company_list"></datalist>
            </div>

            <div class="col-md-3">
                <label>Department</label>
                <select class="form-control" name="department" required>
                    <option value="">Select Department</option>
                    <?php $__currentLoopData = $departments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($dept->department_name); ?>"><?php echo e($dept->department_name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="col-md-3">
                <label>Officer Name</label>
                <input class="form-control" name="officer_name" placeholder="Officer Name" required>
            </div>

            <div class="col-md-3">
                <label>Mobile Number</label>
                <input class="form-control" name="mobile_no" placeholder="Mobile Number" required>
            </div>

            <div class="col-md-3">
                <label>Remarks</label>
                <input class="form-control" name="remarks" placeholder="Remarks" required>
            </div>

            <div class="col-md-3 mt-3">
                <button type="submit" class="btn btn-primary w-100">Save</button>
            </div>
        </div>
    </form>

    <hr>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Company</th>
                <th>Department</th>
                <th>Officer</th>
                <th>Mobile Number</th>
                <th>GST Number</th>
                <th>Remarks</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php $__currentLoopData = $subGsts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($item->company_name); ?></td>
                <td><?php echo e($item->department); ?></td>
                <td><?php echo e($item->officer_name); ?></td>
                <td><?php echo e($item->mobile_no); ?></td>
                <td><?php echo e($item->gst_number); ?></td>
                <td><?php echo e($item->remarks); ?></td>
                <td>
                    <input type="checkbox" class="status-toggle" data-id="<?php echo e($item->id); ?>" <?php echo e($item->status ? 'checked' : ''); ?>>
                </td>
                <td>
                    <form method="POST" action="<?php echo e(route('sub_gst.delete', $item->id)); ?>">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete?')">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
let companyInput = document.getElementById('company_name');
let companyList = document.getElementById('company_list');
let gstNumberMap = {}; // Store mapping of display text to GST number

let checkSelectionTimeout;
companyInput.addEventListener('input', function(event) {
    let inputValue = event.target.value.trim();
    let inputValueLower = inputValue.toLowerCase();
    
    // Clear any pending timeout
    if (checkSelectionTimeout) {
        clearTimeout(checkSelectionTimeout);
    }
    
    // Check if user selected a complete option (contains " - ")
    // Keep it displayed so user can see which one they selected
    if (inputValue.includes(' - ')) {
        // Use lastIndexOf to handle company names with multiple hyphens
        let lastSeparatorIndex = inputValue.lastIndexOf(' - ');
        let companyName = inputValue.substring(0, lastSeparatorIndex).trim();
        let gstNumber = inputValue.substring(lastSeparatorIndex + 3).trim(); // +3 for " - "
        
        // Keep "Company Name - GST Number" visible in input (don't change it)
        // Store GST number in hidden field
        document.getElementById('selected_gst_number').value = gstNumber;
        
        // Clear the datalist to hide suggestions
        companyList.innerHTML = '';
        return;
    }
    
    // Also check after a short delay in case browser fills value asynchronously
    checkSelectionTimeout = setTimeout(function() {
        let delayedValue = companyInput.value.trim();
        if (delayedValue.includes(' - ')) {
            // Use lastIndexOf to handle company names with multiple hyphens
            let lastSeparatorIndex = delayedValue.lastIndexOf(' - ');
            let gstNumber = delayedValue.substring(lastSeparatorIndex + 3).trim(); // +3 for " - "
            
            // Keep the full display text, just store GST number
            document.getElementById('selected_gst_number').value = gstNumber;
            companyList.innerHTML = '';
        }
    }, 100);
    
    // Don't show suggestions if input is empty
    if (!inputValue) {
        companyList.innerHTML = '';
        document.getElementById('selected_gst_number').value = ''; // Clear GST when input is cleared
        gstNumberMap = {}; // Clear the map
        return;
    }
    
    // Only clear GST number if user is typing a completely new search
    // Don't clear if input contains " - " (means user selected from dropdown)
    if (!inputValue.includes(' - ')) {
        document.getElementById('selected_gst_number').value = '';
    }
    
    companyList.innerHTML = '';
    // Rebuild the map with current search results
    gstNumberMap = {};

    fetch('<?php echo e(route("sub_gst.fetch_companies")); ?>')
    .then(res => res.json())
    .then(companies => {
        // Use Set to track unique company+GST combinations
        let seenCombinations = new Set();
        
        companies.forEach(company => {
            let companyName = company.company_name || '';
            let gstNumber = company.gst_number || '';
            let combination = companyName + '|' + gstNumber; // Unique key
            
            // Skip if we've already seen this combination
            if (seenCombinations.has(combination)) {
                return;
            }
            
            // Check if matches search
            if (companyName.toLowerCase().includes(inputValueLower) || gstNumber.toLowerCase().includes(inputValueLower)) {
                let displayText = companyName + (gstNumber ? ' - ' + gstNumber : '');
                let option = document.createElement('option');
                option.value = displayText; // Show company name with GST number in dropdown
                
                // Store GST number in map for this display text
                gstNumberMap[displayText] = gstNumber;
                
                companyList.appendChild(option);
                seenCombinations.add(combination);
            }
        });
    });
});

// Don't extract on change/blur - keep the display text visible
// Only extract when form is submitted
companyInput.addEventListener('change', function(event) {
    // Just clear suggestions, keep the display text
    companyList.innerHTML = '';
});

companyInput.addEventListener('blur', function(event) {
    // Just clear suggestions, keep the display text
    companyList.innerHTML = '';
});

// Extract company name and set GST number before form submission
document.getElementById('subGstForm').addEventListener('submit', function(event) {
    let companyValue = companyInput.value.trim();
    let hiddenGstField = document.getElementById('selected_gst_number');
    
    // If input contains " - ", extract company name and GST number
    if (companyValue.includes(' - ')) {
        // Use lastIndexOf to handle company names with multiple hyphens
        let lastSeparatorIndex = companyValue.lastIndexOf(' - ');
        let companyName = companyValue.substring(0, lastSeparatorIndex).trim();
        let gstNumber = companyValue.substring(lastSeparatorIndex + 3).trim(); // +3 for " - "
        
        // Set only company name in input field (for form submission)
        companyInput.value = companyName;
        
        // Ensure GST number is in hidden field
        hiddenGstField.value = gstNumber;
    } else if (gstNumberMap[companyValue]) {
        // If exact match found in map, use it
        hiddenGstField.value = gstNumberMap[companyValue];
    } else if (companyValue && !hiddenGstField.value) {
        // Try to find GST number from map by matching company name
        for (let displayText in gstNumberMap) {
            if (displayText.startsWith(companyValue + ' - ')) {
                hiddenGstField.value = gstNumberMap[displayText];
                break;
            }
        }
    }
});

// Toggle status
$(document).on('change', '.status-toggle', function() {
    let id = $(this).data('id');
    let status = $(this).prop('checked') ? 1 : 0;

    $.post('<?php echo e(route("sub_gst.toggle_status")); ?>', {
        _token: '<?php echo e(csrf_token()); ?>',
        id: id,
        status: status
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\DigitalNeww\digitalnew\resources\views/company/sub_gst.blade.php ENDPATH**/ ?>