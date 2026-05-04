@extends('layouts.app')
@section('content')

<div class="container-fluid px-4">
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <!-- Use project_no instead of project_name -->
            <!-- <h5>Create Invoice for Project: <strong>{{ $project_no }}</strong></h5> -->

            <form method="post" id="searchForm" action="{{ route('invoice.create') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="project_no" value="{{ $project_no }}">
                
                <input class="rounded border border-1 border-solid border-dark" id="company_name_gst" list="company_list" type="text" name="company_name_gst" placeholder="Client Name" value="{{ old('company_name_gst', request('company_name_gst')) }}"/>
                <datalist id="company_list"></datalist>

                <input class="rounded border border-1 border-solid border-dark" id="quotation_no" list="quotation_list" type="text" name="quotation_no" placeholder="Quotation No" value="{{ old('quotation_no', request('quotation_no')) }}"/>
                <datalist id="quotation_list"></datalist>

                <select class="rounded border border-1 border-solid border-dark p-1" name="item_type" aria-label="Default select example">
                    <option value="">Select Item Type</option>
                    <option value="additional" {{ request('item_type') == 'additional' ? 'selected' : '' }}>Additional</option>
                    <option value="include" {{ request('item_type') == 'include' ? 'selected' : '' }}>Include</option>
                </select>
            
                <input style="margin-left:15px; margin-top:15px; width: 75px;" class="bg-success text-white border-0" type="submit" value="SEARCH">
            </form>
        </div>
        
        <div class="card-body">
            <div style="display:flex;justify-content:right">
                <label for="all-check" class="me-3">All check</label>
                <input type="checkbox" id="all-check">
            </div>
            
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>S NO</th>
                            <th>Company Name</th>
                            <th>Project Name</th>
                            <th>Item</th>
                            <th>hsn</th>
                            <th>Rate</th>
                            <th>Quantity</th>
                            <th>Created Invoice QTY</th>
                            <th>Consumed type</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="tbody">
                        @if($items && count($items) > 0)
                            @php $serial_no = 1; @endphp
                            @foreach($items as $row)
                                <tr>
                                    <td>{{ $serial_no++ }}</td>
                                    <td>{{ $row->company_name }}</td>
                                    <td>{{ $row->project_no }}</td>
                                    <td>{{ $row->description }}</td>
                                    <td>{{ $row->hsn_code }}</td>
                                    <td>{{ $row->rate }}</td>
                                    <td>{{ $row->quantity }}</td>
                                    <td>{{ $row->created_invoice_qty }}</td>
                                    <td>{{ $row->project_expense }}</td>
                                    <td>
                                        @php
                                            $max_quantity = $row->quantity - $row->created_invoice_qty;
                                        @endphp
                                        <input type="checkbox" class="form-check-input checkbox_row" id="checkbox_{{ $row->id }}" 
                                            {{ $row->quantity == $row->created_invoice_qty || $row->project_expense != 'additional' ? 'disabled' : '' }} 
                                            data-max-quantity="{{ $max_quantity }}" style="border-width: 2px; border-color: black;">
                                        <label class="form-check-label" for="checkbox_{{ $row->id }}"></label>
                                    
                                        
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr><td colspan="10">No data found for project: {{ $project_no }}</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
            
            <button class="btn btn-primary" id="addSelectedRowsBtn" disabled>View Draft Invoice</button>
        </div>
    </div>
</div>

@endsection


@push('scripts')
<script>
(function () {
    function qs(sel, ctx) { return (ctx || document).querySelector(sel); }
    function qsa(sel, ctx) { return Array.from((ctx || document).querySelectorAll(sel)); }

    function getRowIdFromCheckbox(cb) {
        return cb.id.replace('checkbox_', '');
    }
    function getMaxQty(cb) {
        return parseInt(cb.getAttribute('data-max-quantity') || '0', 10);
    }
    function promptForQty(rowID, maxQty, defaultVal) {
        var msg = "Enter quantity for row ID " + rowID + " (Max " + maxQty + "):";
        var val = window.prompt(msg, defaultVal != null ? defaultVal : '');
        if (val === null) return null; // user cancelled
        val = val.trim();
        if (val === '' || isNaN(val)) {
            alert("Please enter a valid number.");
            return promptForQty(rowID, maxQty, defaultVal);
        }
        var n = parseInt(val, 10);
        if (n < 1) {
            alert("Quantity must be at least 1.");
            return promptForQty(rowID, maxQty, defaultVal);
        }
        if (n > maxQty) {
            alert("Quantity cannot exceed " + maxQty + ".");
            return promptForQty(rowID, maxQty, defaultVal);
        }
        return String(n);
    }
    function updateDraftBtnState() {
        var anyChecked = qsa('.checkbox_row:checked').length > 0;
        qs('#addSelectedRowsBtn').disabled = !anyChecked;
    }

    // Handle single checkbox change (with prompt)
    function onRowCheckboxChange(e) {
        var cb = e.target;
        if (!cb.classList.contains('checkbox_row')) return;

        var rowID = getRowIdFromCheckbox(cb);
        var maxQty = getMaxQty(cb);

        if (cb.checked) {
            var existing = localStorage.getItem('quantity_' + rowID);
            var defaultVal = existing != null ? existing : maxQty;
            var qty = promptForQty(rowID, maxQty, defaultVal);
            if (qty === null) {
                cb.checked = false;
                localStorage.removeItem('quantity_' + rowID);
            } else {
                localStorage.setItem('quantity_' + rowID, qty);
            }
        } else {
            localStorage.removeItem('quantity_' + rowID);
        }

        updateDraftBtnState();
    }

    // Handle "All check" (no prompt, auto max)
    function onAllCheckChange(e) {
        var allChecked = e.target.checked;
        var checkboxes = qsa('.checkbox_row:not(:disabled)');

        if (allChecked) {
            checkboxes.forEach(function (cb) {
                cb.checked = true;
                var rowID = getRowIdFromCheckbox(cb);
                var maxQty = getMaxQty(cb);
                localStorage.setItem('quantity_' + rowID, maxQty); // auto set max
            });
        } else {
            checkboxes.forEach(function (cb) {
                cb.checked = false;
                var rowID = getRowIdFromCheckbox(cb);
                localStorage.removeItem('quantity_' + rowID);
            });
        }

        updateDraftBtnState();
    }

    // Draft button click
    function onDraftClick() {
        var selectedRows = [];
        qsa('.checkbox_row:checked').forEach(function (cb) {
            var rowID = getRowIdFromCheckbox(cb);
            var qty = localStorage.getItem('quantity_' + rowID);
            selectedRows.push({ id: rowID, quantity: qty });
        });

        if (selectedRows.length > 0) {
            var selectedRowsJSON = encodeURIComponent(JSON.stringify(selectedRows));
            window.location.href = "{{ route('invoice.draft') }}" + "?selectedRows=" + selectedRowsJSON;
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        var allCheck = qs('#all-check');
        var draftBtn = qs('#addSelectedRowsBtn');

        document.addEventListener('change', onRowCheckboxChange);
        if (allCheck) allCheck.addEventListener('change', onAllCheckChange);
        if (draftBtn) draftBtn.addEventListener('click', onDraftClick);

        updateDraftBtnState();
    });
})();
</script>
@endpush
