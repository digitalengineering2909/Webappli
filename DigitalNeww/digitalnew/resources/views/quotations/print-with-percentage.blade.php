
@if($format == 1)
    {{-- Format 1 - Standard Quotation --}}
    @include('quotations.formats.format1')
@elseif($format == 2)
    {{-- Format 2 - Provisional Estimate --}}
    @include('quotations.formats.format2')
@elseif($format == 3)
    {{-- Format 3 - Simple Quotation --}}
    @include('quotations.formats.format3')
@elseif($format == 4)
    {{-- Format 4 - Budgetary Quotation --}}
    @include('quotations.formats.format4')
@elseif($format == 5)
    {{-- Format 5 - Invoice Style --}}
    @include('quotations.formats.format5')
@else
    {{-- Default format --}}
    <div class="container mt-5">
        <h1>Quotation Clauses</h1>
        <p>Validity = 60 Days ; Delivery = 45 Days; Payment = 45 Days; Jusrisdiction = Visakhapatnam</p>
        <p>We are always available for your queries......</p>
    </div>
@endif