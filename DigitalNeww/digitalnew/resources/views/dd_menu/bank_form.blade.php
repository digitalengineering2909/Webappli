@extends('layouts.app')

@section('content')
<div class="container-xl px-4 mt-4">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card mb-4">
        <div class="card-header bg-primary text-white">Bank Form</div>
        <div class="card-body">
            <form id="bank_form">
                @csrf
                <input type="hidden" id="edit_id" name="id">
                <div class="row gx-3 mb-3">
                    <div class="col-md-2">
                        <label>Employee ID</label>
                        <input type="text" name="employee_id" id="employee_id" class="form-control" readonly>
                    </div>

                    <div class="col-md-4" style="position: relative;">
                        <label>Company Name</label>
                        <input type="text" name="company_name" id="company_name" class="form-control" placeholder="Type to search company..." autocomplete="off">
                        <div id="company-suggestions" class="list-group" style="display: none; position: absolute; z-index: 1000; width: 100%; max-height: 300px; overflow-y: auto; background: white; border: 1px solid #ccc; border-radius: 4px; margin-top: 2px; box-shadow: 0 2px 8px rgba(0,0,0,0.15);"></div>
                    </div>

                    <div class="col-md-4">
                        <label>Bank Name</label>
                        <select name="bank_name" id="bank_name" class="form-control" required>
                            <option value="">Select Bank</option>
                            @foreach($banks as $bank)
                                <option value="{{ $bank }}">{{ $bank }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label>Account No</label>
                        <input type="text" name="account_no" id="account_no" class="form-control">
                    </div>

                    <div class="col-md-4 mt-3">
                        <label>IFSC Code</label>
                        <input type="text" name="ifsc_code" id="ifsc_code" class="form-control">
                    </div>

                    <div class="col-md-4 mt-3">
                        <label>Swift Code</label>
                        <input type="text" name="swift_code" id="swift_code" class="form-control">
                    </div>

                    <div class="col-md-4 mt-3">
                        <label>MICR Code</label>
                        <input type="text" name="micr_code" id="micr_code" class="form-control">
                    </div>

                    <div class="col-md-4 mt-3">
                        <label>Branch Name</label>
                        <input type="text" name="branch_name" id="branch_name" class="form-control">
                    </div>

                    <div class="col-md-4 mt-3">
                        <label>Account Holder</label>
                        <input type="text" name="account_holder" id="account_holder" class="form-control">
                    </div>

                    <div class="col-md-4 mt-3">
                        <label>Category</label>
                        <select name="category" id="category" class="form-control">
                            <option value="">Select Category</option>
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                        </select>
                    </div>
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-primary" id="submit-btn">Save</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Table Section -->
    <div class="card">
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Emp ID</th><th>Company</th><th>Bank</th><th>Acc No</th><th>IFSC</th><th>Swift</th>
                        <th>MICR</th><th>Branch</th><th>Holder</th><th>Cat</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $item)
                        <tr>
                            <td>{{ $item->employee_id }}</td>
                            <td>{{ $item->company_name }}</td>
                            <td>{{ $item->bank_name }}</td>
                            <td>{{ $item->account_no }}</td>
                            <td>{{ $item->ifsc_code }}</td>
                            <td>{{ $item->swift_code }}</td>
                            <td>{{ $item->micr_code }}</td>
                            <td>{{ $item->branch_name }}</td>
                            <td>{{ $item->account_holder }}</td>
                            <td>{{ $item->category }}</td>
                            <td>
                                <button class="btn btn-sm btn-warning edit-btn" data-item='@json($item)'>Edit</button>
                                <form method="POST" action="{{ route('bank-form.destroy', $item->id) }}" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {
    let searchTimeout;
    const companyInput = $('#company_name');
    const suggestionsDiv = $('#company-suggestions');

    // Company search autocomplete
    companyInput.on('input', function() {
        const query = $(this).val().trim();
        
        clearTimeout(searchTimeout);
        
        if (query.length >= 2) {
            searchTimeout = setTimeout(() => {
                searchCompanies(query);
            }, 300);
        } else {
            suggestionsDiv.hide().empty();
        }
    });

    function searchCompanies(query) {
        $.ajax({
            url: "{{ route('bank-form.search-companies') }}",
            data: { query: query },
            success: function(companies) {
                if (companies.length === 0) {
                    suggestionsDiv.hide().empty();
                    return;
                }
                
                suggestionsDiv.empty();
                
                companies.forEach(function(company) {
                    const suggestionItem = $('<div>')
                        .addClass('list-group-item list-group-item-action')
                        .css({
                            'cursor': 'pointer',
                            'padding': '10px 15px',
                            'border-bottom': '1px solid #dee2e6'
                        })
                        .html(
                            '<div class="fw-bold">' + company.company_name + '</div>' +
                            '<small class="text-muted">GST: ' + company.gst_number + 
                            (company.state_name ? ' | State: ' + company.state_name : '') + '</small>'
                        )
                        .on('click', function() {
                            companyInput.val(company.company_name);
                            suggestionsDiv.hide().empty();
                        });
                    
                    suggestionsDiv.append(suggestionItem);
                });
                
                suggestionsDiv.show();
            },
            error: function() {
                suggestionsDiv.hide().empty();
            }
        });
    }

    // Hide suggestions when clicking outside
    $(document).on('click', function(e) {
        if (!companyInput.is(e.target) && !suggestionsDiv.is(e.target) && suggestionsDiv.has(e.target).length === 0) {
            suggestionsDiv.hide();
        }
    });

    // Hide suggestions on escape key
    companyInput.on('keydown', function(e) {
        if (e.key === 'Escape') {
            suggestionsDiv.hide();
        }
    });

    $('.edit-btn').click(function () {
        let item = $(this).data('item');
        $('#edit_id').val(item.id);
        $('#employee_id').val(item.employee_id);
        $('#company_name').val(item.company_name);
        $('#bank_name').val(item.bank_name);
        $('#account_no').val(item.account_no);
        $('#ifsc_code').val(item.ifsc_code);
        $('#swift_code').val(item.swift_code);
        $('#micr_code').val(item.micr_code);
        $('#branch_name').val(item.branch_name);
        $('#account_holder').val(item.account_holder);
        $('#category').val(item.category);
        $('#submit-btn').text('Update');
        suggestionsDiv.hide().empty();
        window.scrollTo(0, 0);
    });

    $('#bank_form').submit(function(e){
        e.preventDefault();
        $.post("{{ route('bank-form.store') }}", $(this).serialize(), function(res){
            location.reload();
        });
    });
});
</script>
@endsection
