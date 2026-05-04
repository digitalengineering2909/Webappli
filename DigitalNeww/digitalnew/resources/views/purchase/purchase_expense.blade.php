@extends('layouts.app')

@section('content')
    <div class="mt-4">
        <!-- Search Form -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white py-2">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="mb-0">Purchase Expenses Filter</h6>
                    <small class="badge bg-light text-dark">
                        Showing: {{ $selectedFinancialYear }} 
                        @if($selectedFinancialYear == $currentFinancialYear)
                            <span class="text-success">(Current FY)</span>
                        @endif
                    </small>
                </div>
                <form method="GET" action="{{ route('purchase.expenses') }}">
                    <div class="d-flex flex-wrap align-items-center">
                        <select class="form-select me-2 mb-2" style="width: 140px;" name="financial_year">
                            <option value="">Financial Year</option>
                            @foreach($financialYears as $year)
                                <option value="{{ $year }}" {{ $selectedFinancialYear == $year ? 'selected' : '' }}>{{ $year }}</option>
                            @endforeach
                        </select>   

                        <select class="form-select me-2 mb-2" style="width: 120px;" name="invoice_month">
                            <option value="">Month</option>
                            @foreach(['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'] as $month)
                                <option value="{{ $month }}" {{ request('invoice_month') == $month ? 'selected' : '' }}>{{ $month }}</option>
                            @endforeach
                        </select>

                        <input class="form-control me-2 mb-2" style="width: 140px;" type="date" name="invoice_date1" value="{{ request('invoice_date1') }}" placeholder="From Date">
                        <span class="me-2 mb-2">To</span>
                        <input class="form-control me-2 mb-2" style="width: 140px;" type="date" name="invoice_date2" value="{{ request('invoice_date2') }}" placeholder="To Date">

                        <input class="form-control me-2 mb-2" style="width: 180px;" list="companyList" name="company_name_gst" value="{{ request('company_name_gst') }}" placeholder="Company Name">
                        <datalist id="companyList">
                            @foreach($companies as $company)
                                <option value="{{ $company }}">
                            @endforeach
                        </datalist>

                        <input class="form-control me-2 mb-2" style="width: 150px;" list="projectList" name="project" value="{{ request('project') }}" placeholder="Project Name">
                        <datalist id="projectList">
                            @foreach($projects as $project)
                                <option value="{{ $project }}">
                            @endforeach
                        </datalist>

                        <select class="form-select me-2 mb-2" style="width: 200px;" name="post_id" id="post_id_filter">
                            <option value="">Select Post / Designation</option>
                            @foreach($userAssignments as $assignment)
                                <option value="{{ $assignment->post_id }}" {{ $selectedPostId == $assignment->post_id ? 'selected' : '' }}>
                                    {{ $assignment->post->user }} 
                                    @if(auth()->user()->isAdmin() && isset($assignment->employee))
                                        ({{ $assignment->employee->name }})
                                    @endif
                                </option>
                            @endforeach
                        </select>

                        <button type="submit" class="btn btn-success mb-2">SEARCH</button>
                    </div>
                </form>
            </div>
        </div>

        @if(!auth()->user()->isAdmin() && $userAssignments->count() == 1)
            @php $uniqueAssignment = $userAssignments->first(); @endphp
            <div class="alert alert-info py-2 mb-3">
                <i class="fas fa-user-tie me-2"></i><strong>Viewing records as:</strong> {{ $uniqueAssignment->post->user }}
            </div>
        @endif

        <!-- Data Table -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="datatablesSimple" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Company Name</th>
                                <th>Invoice No</th>
                                <th>Item</th>
                                <th>Invoice date</th>
                                <th>HSN</th>
                                <th>Rate</th>
                                <th>Quantity</th>
                                <th>Consumption QTY</th>
                                <th>Balance QTY</th>
                                <th>Location</th>
                                <th>Address</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($purchaseInvoices as $invoice)
                            <tr>
                                <td>{{ $invoice->company_name_gst }}</td>
                                <td>{{ $invoice->quotation_no ?? $invoice->invoice_number }}</td>
                                <td>{{ $invoice->description }}</td>
                                <td>{{ optional($invoice->invoice_date)->format('Y-m-d') }}</td>
                                <td>{{ $invoice->hsn }}</td>
                                <td>{{ number_format($invoice->cost_price, 2) }}</td>
                                <td>{{ number_format($invoice->quantity, 2) }}</td>
                                <td>
                                    <button class="btn btn-outline-secondary btn-sm btn-consumption" 
                                            data-expense-id="{{ $invoice->id }}">
                                        {{ number_format($invoice->sell_quantity, 2) }}
                                    </button>
                                </td>
                                <td>{{ number_format($invoice->quantity - $invoice->sell_quantity, 2) }}</td>
                                <td>{{ $invoice->location }}</td>
                                <td>{{ Str::limit($invoice->address, 20) }}</td>
                                <td>
                                    @if($invoice->quantity - $invoice->sell_quantity > 0)
                                    <button class="btn btn-sm btn-transparent-dark me-2 edit-btn"
                                            data-bs-toggle="modal" data-bs-target="#expenseModal"
                                            data-id="{{ $invoice->id }}"
                                            data-hsn="{{ $invoice->hsn }}"
                                            data-quantity="{{ $invoice->quantity }}"
                                            data-rate="{{ $invoice->cost_price }}"
                                            data-description="{{ e($invoice->description) }}"
                                            data-denom="{{ $invoice->denom }}"
                                            data-sellquantity="{{ $invoice->sell_quantity }}"
                                            onclick="setInvoiceDataFromButton(this)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    @else
                                    <button class="btn btn-sm btn-transparent-dark me-2" disabled>
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="12" class="text-center">No purchase invoices found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Expense Modal -->
    <div class="modal fade" id="expenseModal" tabindex="-1" aria-labelledby="expenseModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="expenseModalLabel">Update Consumption Details</h5>
                    <table class="text-white ms-4">
                        <thead>
                            <tr>
                                <th class="px-3">Rate</th>
                                <th class="px-3">Qty purchase</th>
                                <th class="px-3">Qty balance</th>
                                <th class="px-3">HSN/GST%</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="px-3"><span id="available_rate" class="form-label">0.00</span></td>
                                <td class="px-3"><span id="available_quantity" class="form-label">0.00</span></td>
                                <td class="px-3"><span id="balance_quantity" class="form-label">0.00</span></td>
                                <td class="px-3"><span id="available_hsn" class="form-label">-</span></td>
                            </tr>
                        </tbody>
                    </table>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('project-expenses.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="purchase_invoice_id" id="item_id">
                        <input type="hidden" name="hsn_code" id="hsn_code">
                        <input type="hidden" name="new_description" id="new_description">
                        <input type="hidden" name="denom" id="denom">
                        <input type="hidden" name="company_gst_number" id="company_gst_number">
                        <input type="hidden" name="company_gst_state_code" id="company_gst_state_code">
                        
                        <div class="row g-3 mb-3">
                            <div class="col-md-3">
                                <label class="small mb-1">Company Name</label>
                                <input class="form-control" id="company_name" autocomplete="off" type="text" name="company_name" list="company1_list" required>
                                <datalist id="company1_list">
                                    @foreach($companies as $company)
                                        <option value="{{ $company }}">
                                    @endforeach
                                </datalist>
                            </div>
                            <div class="col-md-3">
                                <label class="small mb-1">Project Name</label>
                                <input class="form-control" id="project" list="project_list" autocomplete="off" type="text" required>
                                <datalist id="project_list"></datalist>

                                <!-- Hidden fields for actual values -->
                                <input type="hidden" name="project_name" id="project_name">
                                <input type="hidden" name="project_no" id="project_no">
                                <input type="hidden" name="gst" id="gst">
                            </div>

                            <div class="col-md-3">
                                <label class="small mb-1">Project Expense</label>
                                <select class="form-control" name="project_expense" id="project_expense" required>
                                    <option value="unknown">Unknown</option>
                                    <option value="include">Include</option>
                                    <option value="additional">Additional</option>
                                    <option value="general">General</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="small mb-1">Rate</label>
                                <input class="form-control" id="rate" type="number" step="0.01" onchange="calculateAmount()" name="rate" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-3">
                                <label class="small mb-1">Quantity</label>
                                <input class="form-control" id="quantity" type="number" step="0.01" onchange="calculateAmount(); validateQuantity();" name="quantity" required>
                                <div id="quantity_error" class="text-danger small" style="display: none;">Add valid Qty</div>
                            </div>
                            <div class="col-md-3">
                                <label class="small mb-1">CGST</label>
                                <input class="form-control" id="cgst" type="number" step="0.01" name="cgst" readonly>
                            </div>
                            <div class="col-md-3">
                                <label class="small mb-1">SGST</label>
                                <input class="form-control" id="sgst" type="number" step="0.01" name="sgst" readonly>
                            </div>
                            <div class="col-md-3">
                                <label class="small mb-1">IGST</label>
                                <input class="form-control" id="igst" type="number" step="0.01" name="igst" readonly>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-3">
                                <label class="small mb-1">Amount</label>
                                <input class="form-control" id="amount" type="number" step="0.01" name="amount" readonly>
                            </div>
                            <div class="col-md-3">
                                <label class="small mb-1">Total Amount</label>
                                <input class="form-control" id="total_amount" type="number" step="0.01" name="total_amount" readonly>
                            </div>
                            <div class="col-md-3">
                                <label class="small mb-1">Delivery Challan</label>
                                <input class="form-control" id="delivery_challan" type="file" name="delivery_challan" accept=".pdf,.jpg,.jpeg,.png,.webp,.gif">
                            </div>
                            <div class="col-md-3">
                                <label class="small mb-1">Date</label>
                                <input class="form-control" id="date" type="date" name="date" required>
                            </div>
                        </div>
                        
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary" id="saveBtn">Save changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Consumption History Modal -->
    <div class="modal fade" id="consumptionHistoryModal" tabindex="-1" aria-labelledby="consumptionHistoryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h1 class="modal-title fs-5">Item Consumption History</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Company Name</th>
                                <th>Project Name</th>
                                <th>QTY</th>
                                <th>Rate</th>
                                <th>Amount</th>
                                <th>Date</th>
                                <th>Download</th>
                                <th>Action</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody id="consumptionHistoryBody">
                            <!-- Content will be populated via JavaScript -->
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Consumption Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Item Consumed</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('project-expenses.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row gx-3 mb-3">
                            <div class="col-md-3">
                                <label class="small mb-1">Company Name</label>
                                <input class="form-control" id="edit_company_name" type="text" name="edit_company_name" readonly />
                            </div>
                            <div class="col-md-3">
                                <label class="small mb-1">HSN Code</label>
                                <input class="form-control" type="text" name="edit_hsn_code" id="edit_hsn_code">
                            </div>
                            <div class="col-md-3">
                                <label class="small mb-1">Rate</label>
                                <input class="form-control" id="edit_rate" type="text" onchange="editInputChange()" name="edit_rate"/>
                            </div>
                            <div class="col-md-3">
                                <label class="small mb-1">Quantity</label>
                                <input class="form-control" id="edit_quantity" onchange="editInputChange()" type="text" name="edit_quantity"/>
                            </div>
                            <input type="hidden" name="edit_igst" id="edit_igst">
                            <input type="hidden" name="edit_sgst" id="edit_sgst">
                            <input type="hidden" name="edit_cgst" id="edit_cgst">
                            <input type="hidden" name="real_qty" id="real_qty">
                            <input type="hidden" name="purchase_id" id="purchase_id">
                            <input type="hidden" name="real_id" id="real_id">
                            <input type="hidden" name="edit_company_gst_state_code" id="edit_company_gst_state_code">
                        </div>

                        <div class="row gx-3 mb-3">
                            <div class="col-md-3">
                                <label class="small mb-1">Amount</label>
                                <input class="form-control" id="edit_amount" type="text" name="edit_amount" readonly/>
                            </div>
                            <div class="col-md-3">
                                <label class="small mb-1">Total Amount</label>
                                <input class="form-control" id="edit_total_amount" type="text" name="edit_total_amount" readonly/>
                            </div>
                            <div class="col-md-3">
                                <label class="small mb-1">Delivery Challan</label>
                                <input class="form-control" id="edit_challan" type="file" name="edit_challan" accept=".pdf,.jpg,.jpeg,.png,.webp,.gif"/>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
    $(document).ready(function () {
        // Company name autocomplete and project fetching
        $('#company_name').on('input', function () {
            const company = $(this).val();

            // Dynamically fetch companies if 3+ characters are typed
            if (company.length >= 3) {
                fetch(`{{ route('autocomplete.company') }}?term=${encodeURIComponent(company)}`)
                    .then(res => res.json())
                    .then(data => {
                        const datalist = $('#company1_list');
                        let options = '';
                        data.forEach(item => {
                            options += `<option value="${item.value}">`;
                        });
                        datalist.html(options);
                    })
                    .catch(err => console.error('Error fetching companies:', err));
            }
            
            // Clear project details when company changes
            $('#project').val('');
            $('#project_name').val('');
            $('#project_no').val('');
            $('#gst').val('');
            $('#project_list').empty();

            if (!company) return;

            // Fetch projects
            fetch(`{{ route('projects.by_company') }}?company_name=${encodeURIComponent(company)}`)
                .then(res => res.json())
                .then(data => {
                    const datalist = $('#project_list');
                    datalist.empty();

                    if (Array.isArray(data)) {
                        data.forEach(p => {
                            $('#project_list').append(
                                `<option value="${p.project_name} - ${p.project_no}" 
                                        data-name="${p.project_name}" 
                                        data-no="${p.project_no}"
                                        data-gst="${p.gst}"></option>`
                            );
                        });
                    }
                })
                .catch(err => console.error('Error fetching projects:', err));

            // Fetch company GST data
            fetch(`{{ route('company.gst.data') }}?company_name=${encodeURIComponent(company)}`)
                .then(res => res.json())
                .then(data => {
                    if (data.gst_number) {
                        $('#company_gst_number').val(data.gst_number);
                        $('#company_gst_state_code').val(data.gst_state_code);
                    }
                })
                .catch(err => console.error('Error fetching GST data:', err));
        });

        // When user selects a project
                $('#project').on('input', function () {
                const value = $(this).val();
                const option = $(`#project_list option[value="${value}"]`);

                if (option.length) {
                    $('#project_name').val(option.data('name'));
                    $('#project_no').val(option.data('no'));
                    $('#gst').val(option.data('gst'));   // ✅ Set GST
                } else {
                    $('#project_name').val('');
                    $('#project_no').val('');
                    $('#gst').val('');
                }
            });

        // Consumption history button click
        $('.btn-consumption').on('click', function() {
            const expenseId = $(this).data('expense-id');
            const button = $(this);
            const originalText = button.html();
            
            // Disable button temporarily to prevent multiple clicks
            button.prop('disabled', true);
            button.html('<i class="fas fa-spinner fa-spin"></i> Loading...');
            
            showConsumptionHistory(expenseId);
            
            // Re-enable button after a short delay
            setTimeout(() => {
                button.prop('disabled', false);
                button.html(originalText);
            }, 1000);
        });
    });

    function setInvoiceDataFromButton(button) {
        const id = $(button).data('id');
        const hsn = $(button).data('hsn');
        const quantity = parseFloat($(button).data('quantity')) || 0;
        const rate = parseFloat($(button).data('rate')) || 0;
        const description = $(button).data('description') || '';
        const denom = $(button).data('denom') || '';
        const sellQuantity = parseFloat($(button).data('sellquantity')) || 0;

        $('#item_id').val(id);
        $('#hsn_code').val(hsn);
        $('#available_rate').text(rate.toFixed(2));
        $('#available_quantity').text(quantity.toFixed(2));
        $('#available_hsn').text(hsn);
        $('#rate').val(rate);
        $('#new_description').val(description);
        $('#denom').val(denom);

        const balanceQty = (quantity - sellQuantity);
        $('#balance_quantity').text(balanceQty.toFixed(2));
    }

    function calculateAmount() {
        const rate = parseFloat($('#rate').val()) || 0;
        const quantity = parseFloat($('#quantity').val()) || 0;
        const hsn = $('#hsn_code').val() || '';
        const companyGstStateCode = $('#company_gst_state_code').val() || '';
        
        if (rate && quantity && hsn) {
            const totalCost = rate * quantity;
            const gstMatch = hsn.match(/-(\d+)/);
            
            if (gstMatch) {
                const gstPercentage = parseFloat(gstMatch[1]);
                
                // Use company GST state code to determine CGST/SGST vs IGST
                if (companyGstStateCode === '37') {
                    // Tamil Nadu - Intra-state → CGST + SGST
                    const gstAmount = (gstPercentage / 100) * totalCost;
                    const cgst = gstAmount / 2;
                    const sgst = gstAmount / 2;
                    const igst = 0;
                    const totalAmount = totalCost + gstAmount;
                    
                    $('#cgst').val(cgst.toFixed(2));
                    $('#sgst').val(sgst.toFixed(2));
                    $('#igst').val(igst.toFixed(2));
                    $('#amount').val(totalCost.toFixed(2));
                    $('#total_amount').val(totalAmount.toFixed(2));
                } else {
                    // Other states - Inter-state → IGST
                    const igst = (gstPercentage / 100) * totalCost;
                    const totalAmount = totalCost + igst;
                    
                    $('#cgst').val(0);
                    $('#sgst').val(0);
                    $('#igst').val(igst.toFixed(2));
                    $('#amount').val(totalCost.toFixed(2));
                    $('#total_amount').val(totalAmount.toFixed(2));
                }
            }
        }
    }

    function validateQuantity() {
        const quantity = parseFloat($('#quantity').val()) || 0;
        const balanceQty = parseFloat($('#balance_quantity').text()) || 0;
        
        if (quantity <= 0 || quantity > balanceQty) {
            $('#quantity_error').show();
            $('#saveBtn').prop('disabled', true);
            return false;
        } else {
            $('#quantity_error').hide();
            $('#saveBtn').prop('disabled', false);
            return true;
        }
    }

    // Function to show consumption history
    let isLoadingConsumptionHistory = false;
    
    function showConsumptionHistory(expenseId) {
        // Prevent multiple simultaneous calls
        if (isLoadingConsumptionHistory) {
            return;
        }
        
        isLoadingConsumptionHistory = true;
        
        // Clear previous data and show loading state
        $('#consumptionHistoryBody').empty();
        $('#consumptionHistoryBody').append('<tr><td colspan="9" class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading consumption history...</td></tr>');
        
        // Show the modal immediately with loading state
        const modal = new bootstrap.Modal(document.getElementById('consumptionHistoryModal'));
        modal.show();
        
        // Fetch consumption history
        fetch(`/purchase-expenses/${expenseId}/consumption`)
            .then(response => response.json())
            .then(data => {
                // Clear loading state
                $('#consumptionHistoryBody').empty();
                
                if (data.length > 0) {
                    data.forEach(item => {
                        const row = `
                            <tr>
                                <td>${item.company_name || ''}</td>
                                <td>${item.project_name || ''}</td>
                                <td>${parseFloat(item.quantity || 0).toFixed(2)}</td>
                                <td>${parseFloat(item.rate || 0).toFixed(2)}</td>
                                <td>${parseFloat(item.total || 0).toFixed(2)}</td>
                                <td>${item.date || ''}</td>
                                <td>
                                    ${item.delivery_challan && item.delivery_challan !== 'default_image.jpg' ? 
                                        `<a href="/storage/${item.delivery_challan}" target="_blank">Delivery Challan</a>` : 
                                        'No file'
                                    }
                                </td>
                                <td>
                                    <button type="button" class="btn btn-primary btn-sm" 
                                        onclick="editConsumptionItem(
                                            '${item.company_name || ''}', 
                                            '${item.quantity || 0}', 
                                            '${item.rate || 0}', 
                                            '${item.hsn_code || ''}', 
                                            '${item.delivery_challan || ''}', 
                                            '${item.amount || 0}', 
                                            '${item.total || 0}', 
                                            '${item.purchase_invoice_id || ''}', 
                                            '${item.igst || 0}', 
                                            '${item.cgst || 0}', 
                                            '${item.sgst || 0}', 
                                            '${item.id || ''}'
                                        )">
                                        Edit
                                    </button>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-danger btn-sm" 
                                        onclick="deleteConsumptionItem('${item.id}', '${item.company_name || ''}', '${item.quantity || 0}')">
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        `;
                        $('#consumptionHistoryBody').append(row);
                    });
                } else {
                    $('#consumptionHistoryBody').append('<tr><td colspan="9" class="text-center">No consumption history found</td></tr>');
                }
            })
            .catch(error => {
                console.error('Error fetching consumption history:', error);
                $('#consumptionHistoryBody').empty();
                $('#consumptionHistoryBody').append('<tr><td colspan="9" class="text-center text-danger">Error loading data</td></tr>');
            })
            .finally(() => {
                // Reset loading state
                isLoadingConsumptionHistory = false;
            });
    }

    // Function to handle edit consumption item
    function editConsumptionItem(companyName, quantity, rate, hsnCode, deliveryChallan, amount, total, purchaseId, igst, cgst, sgst, realId) {
        // Populate the edit modal with data
        $('#edit_company_name').val(companyName);
        $('#edit_hsn_code').val(hsnCode);
        $('#edit_rate').val(rate);
        $('#edit_quantity').val(quantity);
        $('#edit_amount').val(amount);
        $('#edit_total_amount').val(total);
        $('#purchase_id').val(purchaseId);
        $('#real_qty').val(quantity);
        $('#edit_igst').val(igst);
        $('#edit_cgst').val(cgst);
        $('#edit_sgst').val(sgst);
        $('#real_id').val(realId);

        // Fetch company GST data for the edit modal
        fetch(`{{ route('company.gst.data') }}?company_name=${encodeURIComponent(companyName)}`)
            .then(res => res.json())
            .then(data => {
                if (data.gst_state_code) {
                    $('#edit_company_gst_state_code').val(data.gst_state_code);
                }
            })
            .catch(err => console.error('Error fetching GST data for edit:', err));

        // Hide the consumption history modal
        $('#consumptionHistoryModal').modal('hide');
        
        // Show the edit modal
        $('#editModal').modal('show');
    }

    function editInputChange() {
        let edit_rate = parseFloat(document.getElementById("edit_rate").value) || 0;
        let edit_quantity = parseFloat(document.getElementById("edit_quantity").value) || 0;
        let total_cost = edit_rate * edit_quantity;
        
        let edit_hsn = document.getElementById("edit_hsn_code").value || '';
        let edit_company_gst_state_code = document.getElementById("edit_company_gst_state_code").value || '';
        let gstMatch = edit_hsn.match(/-(\d+)/);
        
        if (gstMatch) {
            let gst = parseFloat(gstMatch[1]);
            
            // Use company GST state code to determine CGST/SGST vs IGST
            if (edit_company_gst_state_code === '37') {
                // Tamil Nadu - Intra-state → CGST + SGST
                let newCgstValue = (((gst / 100 * total_cost)) / 2);
                let newSgstValue = (((gst / 100 * total_cost)) / 2);
                let newAmount = total_cost;
                let currentActual_paid = total_cost + newCgstValue + newSgstValue;
                
                document.getElementById("edit_cgst").value = newCgstValue.toFixed(2);
                document.getElementById("edit_sgst").value = newSgstValue.toFixed(2);
                document.getElementById("edit_igst").value = '0';
                document.getElementById("edit_amount").value = newAmount.toFixed(2);
                document.getElementById("edit_total_amount").value = currentActual_paid.toFixed(2);
            } else {
                // Other states - Inter-state → IGST
                let newIgstValue = (gst / 100 * total_cost);
                let newAmount = total_cost;
                let currentActual_paid = total_cost + newIgstValue;
                
                document.getElementById("edit_igst").value = newIgstValue.toFixed(2);
                document.getElementById("edit_cgst").value = '0';
                document.getElementById("edit_sgst").value = '0';
                document.getElementById("edit_amount").value = newAmount.toFixed(2);
                document.getElementById("edit_total_amount").value = currentActual_paid.toFixed(2);
            }
        }
    }

    // Function to handle delete consumption item
    function deleteConsumptionItem(id, companyName, quantity) {
        if (confirm(`Are you sure you want to delete this consumption record for ${companyName} (Qty: ${quantity})?`)) {
            // Create a form and submit it
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/project-expenses/${id}`;
            
            // Add CSRF token
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            form.appendChild(csrfToken);
            
            // Add DELETE method
            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'DELETE';
            form.appendChild(methodInput);
            
            // Submit the form
            document.body.appendChild(form);
            form.submit();
        }
    }
    </script>
@endsection