@extends('layouts.gate')

@section('title', 'Gate Entry Details')

@section('content')
<style>

/* Desktop View */

.po-desktop-view {
    display: block;
}

.po-desktop-view table {
    font-size: 13px;
}

.po-desktop-view th {
    white-space: nowrap;
    font-weight: 700;
    padding: 12px;
}

.po-desktop-view td {
    padding: 12px;
}


/* Mobile View - Hidden by Default */

.po-mobile-view {
    display: none;
}


/* Mobile Product Cards */

.po-product-card {
    background: #fff;
    border: 1px solid #e5eaf0;
    border-radius: 12px;
    padding: 14px;
    margin-bottom: 14px;
    box-shadow: 0 3px 10px rgba(0,0,0,.04);
}

.po-product-header {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding-bottom: 13px;
    border-bottom: 1px solid #edf0f4;
}

.po-product-number {
    width: 30px;
    height: 30px;
    min-width: 30px;
    background: #eaf1f9;
    color: #173c65;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 700;
}

.po-product-info {
    flex: 1;
    min-width: 0;
}

.po-product-info h6 {
    font-size: 13px;
    font-weight: 700;
    color: #25364b;
    line-height: 1.5;
    margin-bottom: 4px;
    overflow-wrap: anywhere;
}

.po-product-info small {
    color: #7b8794;
    font-size: 11px;
}

.po-product-status {
    flex-shrink: 0;
}

.po-product-status .badge {
    font-size: 10px;
    padding: 6px 8px;
}


/* Product Details */

.po-product-details {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
    padding-top: 14px;
}

.po-detail-item {
    background: #f8fafc;
    border-radius: 8px;
    padding: 11px;
    min-width: 0;
}

.po-detail-item span {
    display: block;
    font-size: 11px;
    color: #788697;
    margin-bottom: 5px;
}

.po-detail-item strong {
    display: block;
    font-size: 13px;
    color: #25364b;
    overflow-wrap: anywhere;
}


/* Responsive */

@media(max-width: 767px) {

    .po-desktop-view {
        display: none !important;
    }

    .po-mobile-view {
        display: block;
    }

    .po-product-card:last-child {
        margin-bottom: 0;
    }

}

</style>
    <div class="container-fluid px-2 px-md-3">
        {{-- Header --}}
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
            <div>
                <h3 class="fw-bold mb-1">Gate Entry Details</h3>
                <p class="text-muted mb-0">
                    Entry No: {{ $entry->gate_entry_no }}
                </p>
            </div>

            <a href="{{ route('gate-entries.index') }}" class="btn btn-outline-secondary">
                Back to Dashboard
            </a>
        </div>


        {{-- Status --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <span class="text-muted">Current Status</span>
                    <div class="mt-1">
                        @php
                            $statusClass = match ($entry->status) {
                                'Approved' => 'success',
                                'Exited' => 'dark',
                                'Rejected' => 'danger',
                                'Draft' => 'secondary',
                                default => 'primary',
                            };
                        @endphp

                        <span class="badge bg-{{ $statusClass }} fs-6">
                            {{ $entry->status }}
                        </span>
                    </div>
                </div>

                <div>
                    <span class="text-muted">Movement Type</span>
                    <div class="fw-bold mt-1">
                        {{ $entry->movement_type }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Entry Information --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">Entry Information</h5>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-12 col-sm-6 col-lg-4">
                        <label class="text-muted small">Entry Number</label>
                        <div class="fw-semibold">{{ $entry->gate_entry_no }}</div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-4">
                        <label class="text-muted small">Gate No.</label>
                        <div class="fw-semibold">{{ $entry->gate_no ?? '-' }}</div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-4">
                        <label class="text-muted small">Entry Type</label>
                        <div class="fw-semibold">{{ $entry->entry_type }}</div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-4">
                        <label class="text-muted small">Entry Date & Time</label>
                        <div class="fw-semibold">
                            {{ \Carbon\Carbon::parse($entry->entry_date)->timezone('Asia/Kolkata')->format('d-m-Y h:i A') }}
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-4">
                        <label class="text-muted small">Party Name</label>
                        <div class="fw-semibold">{{ $entry->party_name }}</div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-4">
                        <label class="text-muted small">Party Code</label>
                        <div class="fw-semibold">{{ $entry->party_code ?: '-' }}</div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-4">
                        <label class="text-muted small">Vehicle Number</label>
                        <div class="fw-semibold">{{ $entry->vehicle_number }}</div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-4">
                        <label class="text-muted small">Driver Name</label>
                        <div class="fw-semibold">{{ $entry->driver_name ?: '-' }}</div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-4">
                        <label class="text-muted small">Driver Mobile</label>
                        <div class="fw-semibold">{{ $entry->driver_mobile ?: '-' }}</div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-4">
                        <label class="text-muted small">Document Type</label>
                        <div class="fw-semibold">{{ $entry->document_type ?: '-' }}</div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-4">
                        <label class="text-muted small">Document Number</label>
                        <div class="fw-semibold">{{ $entry->document_number ?: '-' }}</div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-4">
                        <label class="text-muted small">Document Date</label>
                        <div class="fw-semibold">
                            {{ $entry->document_date?->format('d-m-Y') ?? '-' }}
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="text-muted small">Remarks</label>
                        <div class="fw-semibold text-break">
                            {{ $entry->remarks ?: '-' }}
                        </div>
                    </div>

                    <div class="col-12 col-sm-6">
                        <label class="text-muted small">Created By</label>
                        <div class="fw-semibold">
                            {{ $entry->creator?->name ?? '-' }}
                        </div>
                    </div>

                    <div class="col-12 col-sm-6">
                        <label class="text-muted small">Created At</label>
                        <div class="fw-semibold">

                            {{ \Carbon\Carbon::parse($entry->created_at)->timezone('Asia/Kolkata')->format('d-m-Y h:i A') ?? '-' }}
                        </div>
                    </div>

                </div>
            </div>

            {{-- Purchase Order Item Details --}}
            {{-- Purchase Order Item Details --}}

            @if ($entry->items->count() > 0)

                <div class="card border-0 shadow-sm mt-4 mb-4">

                    <div class="card-header bg-white py-3">

                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                            <div>
                                <h5 class="mb-1 fw-bold">
                                    <i class="bi bi-box-seam text-primary me-2"></i>
                                    Purchase Order Item Details
                                </h5>

                                <small class="text-muted">
                                    Complete product and quantity information
                                </small>
                            </div>

                            <span class="badge bg-primary-subtle text-primary px-3 py-2">
                                {{ $entry->items->count() }} Items
                            </span>

                        </div>

                    </div>


                    <div class="card-body">

                        {{-- Desktop Table View --}}

                        <div class="table-responsive po-desktop-view">

                            <table class="table table-bordered table-hover align-middle mb-0">

                                <thead class="table-light">

                                    <tr>
                                        <th width="50">#</th>
                                        <th>Item Code</th>
                                        <th>Item Name</th>
                                        <th>Open Quantity</th>
                                        <th>PO Quantity</th>
                                        <th>Coming Quantity</th>
                                        <th>Price</th>
                                        <th>Status</th>
                                    </tr>

                                </thead>

                                <tbody>

                                    @foreach ($entry->items as $item)
                                        <tr>

                                            <td>{{ $loop->iteration }}</td>

                                            <td class="fw-semibold">
                                                {{ $item->item_code ?: '-' }}
                                            </td>

                                            <td>
                                                {{ $item->item_name ?: '-' }}
                                            </td>

                                            <td>
                                                {{ number_format((float) $item->open_quantity, 4) }}
                                            </td>

                                            <td>
                                                {{ number_format((float) $item->quantity, 4) }}
                                            </td>

                                            <td class="fw-semibold">
                                                {{ number_format((float) $item->update_quantity, 4) }}
                                            </td>

                                            <td>
                                                {{ number_format((float) $item->price, 2) }}
                                            </td>

                                            <td>
                                                @if ($item->status === 'Complete')
                                                    <span class="badge bg-success">
                                                        Complete
                                                    </span>
                                                @elseif($item->status === 'Partial')
                                                    <span class="badge bg-warning text-dark">
                                                        Partial
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary">
                                                        Pending
                                                    </span>
                                                @endif
                                            </td>

                                        </tr>
                                    @endforeach

                                </tbody>

                            </table>

                        </div>


                        {{-- Mobile Card View --}}

                        <div class="po-mobile-view">

                            @foreach ($entry->items as $item)
                                <div class="po-product-card">

                                    {{-- Product Heading --}}

                                    <div class="po-product-header">

                                        <div class="po-product-number">
                                            {{ $loop->iteration }}
                                        </div>

                                        <div class="po-product-info">

                                            <h6>
                                                {{ $item->item_name ?: 'Unnamed Item' }}
                                            </h6>

                                            <small>
                                                Item Code: {{ $item->item_code ?: '-' }}
                                            </small>

                                        </div>

                                        <div class="po-product-status">

                                            @if ($item->status === 'Complete')
                                                <span class="badge bg-success">
                                                    Complete
                                                </span>
                                            @elseif($item->status === 'Partial')
                                                <span class="badge bg-warning text-dark">
                                                    Partial
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">
                                                    Pending
                                                </span>
                                            @endif

                                        </div>

                                    </div>


                                    {{-- Product Quantities --}}

                                    <div class="po-product-details">

                                        <div class="po-detail-item">

                                            <span>Open Quantity</span>

                                            <strong>
                                                {{ number_format((float) $item->open_quantity, 4) }}
                                            </strong>

                                        </div>


                                        <div class="po-detail-item">

                                            <span>PO Quantity</span>

                                            <strong>
                                                {{ number_format((float) $item->quantity, 4) }}
                                            </strong>

                                        </div>


                                        <div class="po-detail-item">

                                            <span>Coming Quantity</span>

                                            <strong class="text-primary">
                                                {{ number_format((float) $item->update_quantity, 4) }}
                                            </strong>

                                        </div>


                                        <div class="po-detail-item">

                                            <span>Price</span>

                                            <strong>
                                                {{ number_format((float) $item->price, 2) }}
                                            </strong>

                                        </div>

                                    </div>

                                </div>
                            @endforeach

                        </div>

                    </div>

                </div>

            @endif

        </div>
        {{-- GRPO Generation --}}

        {{-- GRPO Generation --}}
@if($entry->document_type === 'Purchase Order')
        <div class="card border-0 shadow-sm mt-4 mb-4">

            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">

                <h5 class="mb-0 fw-bold">Goods Receipt PO (GRPO)</h5>

                <form method="POST" action="{{ route('gate-entries.generate-grpo', $gateEntry->id) }}"
                    onsubmit="return confirm('Are you sure you want to generate GRPO in SAP?')">

                    @csrf

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-file-earmark-check"></i>
                        Generate GRPO
                    </button>

                </form>

            </div>

            <div class="card-body">

                @forelse($gateEntry->grpos->where('status', 'Success') as $grpo)
                    <div class="alert alert-success mb-3">

                        <div class="fw-bold mb-2">
                            <i class="bi bi-check-circle-fill"></i>
                            GRPO Generated Successfully
                        </div>

                        <div>
                            <strong>SAP DocEntry:</strong>
                            {{ $grpo->sap_doc_entry ?? '-' }}
                        </div>

                        <div>
                            <strong>SAP DocNum:</strong>
                            {{ $grpo->sap_doc_num ?? '-' }}
                        </div>

                        <div>
                            <strong>Generated On:</strong>
                            {{ $grpo->created_at?->format('d-m-Y h:i A') ?? '-' }}
                        </div>

                    </div>

                @empty

                    <p class="text-muted mb-0">
                        No GRPO generated yet. Generate GRPO against this Purchase Order in SAP.
                    </p>
                @endforelse

            </div>

        </div>
@elseif($entry->document_type === 'Delivery')


<div class="card border-0 shadow-sm mt-4 mb-4">

    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">
            <i class="bi bi-truck"></i>
            Delivery Note Details
        </h5>
    </div>

    <div class="card-body">

        {{-- Success / Error Messages --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Fetch Delivery Note Form --}}
        <form method="POST"
              action="{{ route('gate-entries.delivery.fetch', $entry->id) }}">

            @csrf

            <div class="row align-items-end">

                <div class="col-md-5">
    <label class="form-label fw-bold">
        SAP Delivery Document Number
    </label>

    <input
        type="number"
        name="sap_doc_num"
        class="form-control"
        placeholder="Enter SAP Delivery DocNum (e.g. 50000098)"
        min="1"
        value="{{ old('sap_doc_num') }}"
        required
    >
</div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i>
                        Fetch Delivery
                    </button>
                </div>

            </div>
        </form>

        {{-- SAP Delivery Note Preview: Same Page --}}
        @if(!empty($deliveryPreview))

            <hr class="my-4">

            <h6 class="fw-bold mb-3">
                SAP Delivery Note Preview
            </h6>

            <div class="row mb-3">

                <div class="col-md-3 mb-3">
                    <label class="text-muted">SAP DocEntry</label>
                    <div class="fw-bold">
                        {{ $deliveryPreview['DocEntry'] ?? '-' }}
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="text-muted">Delivery Note Number</label>
                    <div class="fw-bold">
                        {{ $deliveryPreview['DocNum'] ?? '-' }}
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="text-muted">Customer Code</label>
                    <div class="fw-bold">
                        {{ $deliveryPreview['CardCode'] ?? '-' }}
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="text-muted">Customer Name</label>
                    <div class="fw-bold">
                        {{ $deliveryPreview['CardName'] ?? '-' }}
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="text-muted">Document Date</label>
                    <div class="fw-bold">
                        {{ $deliveryPreview['DocDate'] ?? '-' }}
                    </div>
                </div>

            </div>

            <h6 class="fw-bold mb-3">Item Details</h6>

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="table-light">
                        <tr>
                            <th>Sr.</th>
                            <th>Item Code</th>
                            <th>Item Description</th>
                            <th>Quantity</th>
                            <th>Unit</th>
                            <th>UOM Code</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($deliveryPreview['DocumentLines'] ?? [] as $index => $item)

                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    {{ $item['ItemCode'] ?? '-' }}
                                </td>

                                <td>
                                    {{ $item['ItemDescription'] ?? '-' }}
                                </td>

                                <td>
                                    {{ $item['Quantity'] ?? 0 }}
                                </td>

                                <td>
                                    {{ $item['MeasureUnit'] ?? '-' }}
                                </td>

                                <td>
                                    {{ $item['UoMCode'] ?? '-' }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center">
                                    No items found in SAP Delivery Note.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Confirm and Save --}}
            <form method="POST"
                  action="{{ route('gate-entries.delivery.save', $entry->id) }}">

                @csrf

                <input type="hidden"
                       name="sap_doc_entry"
                       value="{{ $deliveryPreview['DocEntry'] ?? '' }}">

                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-circle"></i>
                    Confirm & Save Locally
                </button>

            </form>

        @endif

        {{-- Previously Saved Delivery Notes --}}
        @if($entry->deliveryNotes->isNotEmpty())

            <hr class="my-4">

            <h6 class="fw-bold mb-3">
                Saved Delivery Notes
            </h6>

            <div class="table-responsive">

                <table class="table table-bordered table-sm">

                    <thead class="table-light">
                        <tr>
                            <th>Sr.</th>
                            <th>SAP DocEntry</th>
                            <th>Delivery Note No.</th>
                            <th>Customer</th>
                            <th>Status</th>
                            <th>Created Date</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($entry->deliveryNotes as $index => $note)

                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>{{ $note->sap_doc_entry }}</td>

                                <td>{{ $note->delivery_note_number }}</td>

                                <td>{{ $note->customer_name }}</td>

                                <td>
                                    <span class="badge bg-success">
                                        {{ $note->status }}
                                    </span>
                                </td>

                                <td>
                                    {{ $note->created_at?->format('d-m-Y h:i A') }}
                                </td>
                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @endif

    </div>
</div>

@elseif($entry->document_type === 'Invoice')

<div class="card border-0 shadow-sm mt-4 mb-4">

    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">
            <i class="bi bi-receipt"></i>
            Invoice Details
        </h5>
    </div>

    <div class="card-body">

        {{-- Success / Error Messages --}}

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Fetch Invoice Form --}}

        <form method="POST"
              action="{{ route('gate-entries.invoice.fetch', $entry->id) }}">

            @csrf

            <div class="row align-items-end">

                <div class="col-md-5">
                    <label class="form-label fw-bold">
                        SAP Invoice DocNum
                    </label>

                   <input
                        type="number"
                        name="sap_doc_num"
                        class="form-control"
                        placeholder="Enter SAP Invoice DocNum"
                        min="1"
                        value="{{ old('sap_doc_num') }}"
                        required
                    >
                </div>


                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i>
                        Fetch Invoice
                    </button>
                </div>

            </div>
        </form>

        {{-- Invoice Preview --}}

        @if(!empty($invoicePreview))

            <hr class="my-4">

            <h6 class="fw-bold mb-3">
                SAP Invoice Preview
            </h6>

            <div class="row mb-3">

                <div class="col-md-3 mb-3">
                    <label class="text-muted">SAP DocEntry</label>
                    <div class="fw-bold">
                        {{ $invoicePreview['DocEntry'] ?? '-' }}
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="text-muted">Invoice Number</label>
                    <div class="fw-bold">
                        {{ $invoicePreview['DocNum'] ?? '-' }}
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="text-muted">Customer Code</label>
                    <div class="fw-bold">
                        {{ $invoicePreview['CardCode'] ?? '-' }}
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="text-muted">Customer Name</label>
                    <div class="fw-bold">
                        {{ $invoicePreview['CardName'] ?? '-' }}
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="text-muted">Document Date</label>
                    <div class="fw-bold">
                        {{ $invoicePreview['DocDate'] ?? '-' }}
                    </div>
                </div>

            </div>

            <h6 class="fw-bold mb-3">Item Details</h6>

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead class="table-light">
                        <tr>
                            <th>Sr.</th>
                            <th>Item Code</th>
                            <th>Item Description</th>
                            <th>Quantity</th>
                            <th>Unit</th>
                            <th>UOM Code</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($invoicePreview['DocumentLines'] ?? [] as $index => $item)

                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    {{ $item['ItemCode'] ?? '-' }}
                                </td>

                                <td>
                                    {{ $item['ItemDescription'] ?? '-' }}
                                </td>

                                <td>
                                    {{ $item['Quantity'] ?? 0 }}
                                </td>

                                <td>
                                    {{ $item['MeasureUnit'] ?? '-' }}
                                </td>

                                <td>
                                    {{ $item['UoMCode'] ?? '-' }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center">
                                    No items found in SAP Invoice.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Confirm and Save Locally --}}

            <form method="POST"
                  action="{{ route('gate-entries.invoice.save', $entry->id) }}">

                @csrf

                <input
                    type="hidden"
                    name="sap_doc_entry"
                    value="{{ $invoicePreview['DocEntry'] ?? '' }}"
                >

                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-circle"></i>
                    Confirm & Save Locally
                </button>

            </form>

        @endif

        {{-- Previously Saved Invoices --}}

        @if($entry->invoices->isNotEmpty())

            <hr class="my-4">

            <h6 class="fw-bold mb-3">
                Saved Invoices
            </h6>

            <div class="table-responsive">

                <table class="table table-bordered table-sm">

                    <thead class="table-light">
                        <tr>
                            <th>Sr.</th>
                            <th>SAP DocEntry</th>
                            <th>Invoice Number</th>
                            <th>Customer</th>
                            <th>Status</th>
                            <th>Created Date</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($entry->invoices as $index => $invoice)

                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    {{ $invoice->sap_doc_entry }}
                                </td>

                                <td>
                                    {{ $invoice->invoice_number }}
                                </td>

                                <td>
                                    {{ $invoice->customer_name }}
                                </td>

                                <td>
                                    <span class="badge bg-success">
                                        {{ $invoice->status }}
                                    </span>
                                </td>

                                <td>
                                    {{ $invoice->created_at?->format('d-m-Y h:i A') }}
                                </td>
                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @endif

    </div>
</div>

@endif


        {{-- Attachments --}}
        {{-- <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Attachments</h5>
        </div>

        <div class="card-body">
            @forelse($entry->attachments as $attachment)
                <div class="d-flex flex-column flex-sm-row justify-content-between gap-2 border rounded p-3 mb-2">
                    <div class="text-break">
                        <i class="bi bi-paperclip"></i>
                        {{ $attachment->file_name ?: 'Attachment' }}
                    </div>
                    <span class="text-muted small">
                        {{ $attachment->file_type ?: 'File' }}
                    </span>
                </div>
            @empty
                <p class="text-muted mb-0">No attachments uploaded.</p>
            @endforelse
        </div>
    </div> --}}

        {{-- Exit Information --}}
        @if ($entry->status === 'Exited')
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Exit Information</h5>
                </div>

                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12 col-sm-6">
                            <label class="text-muted small">Exit Date & Time</label>
                            <div class="fw-semibold">
                                {{ \Carbon\Carbon::parse($entry->exit_date)->timezone('Asia/Kolkata')->format('d-m-Y h:i A') ?? '-' }}
                            </div>
                        </div>

                        <div class="col-12 col-sm-6">
                            <label class="text-muted small">Exit Verified By</label>
                            <div class="fw-semibold">
                                {{ $entry->exitVerifier?->name ?? '-' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            {{-- Record Exit --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">Record Vehicle Exit</h5>
                </div>

                <div class="card-body">
                    <p class="text-muted">
                        Vehicle exit tabhi record karein jab vehicle premises se bahar ja chuka ho.
                    </p>

                    <form method="POST" action="{{ route('gate-entries.exit', $entry->id) }}"
                        onsubmit="return confirm('Are you sure you want to record this vehicle exit?')">
                        @csrf

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="exit_confirmed" value="1"
                                id="exit_confirmed" required>

                            <label class="form-check-label" for="exit_confirmed">
                                I confirm that this vehicle has exited the premises.
                            </label>
                        </div>

                        <button type="submit" class="btn btn-dark w-100 w-sm-auto">
                            Confirm Vehicle Exit
                        </button>
                    </form>
                </div>
            </div>
        @endif

    </div>
@endsection
