@extends('layouts.gate')

@section('title', 'New Gate Entry')

@section('content')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .select2-container {
            width: 100% !important;
        }

        .select2-container .select2-selection--single {
            height: 38px;
            border: 1px solid #ced4da;
            border-radius: 6px;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 36px;
            padding-left: 12px;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 36px;
        }

        /* Purchase Order Desktop Table */

        .po-table {
            font-size: 13px;
            min-width: 850px;
        }

        .po-table th {
            font-weight: 700;
            white-space: nowrap;
            background: #f5f7fa;
            padding: 12px;
        }

        .po-table td {
            padding: 12px;
            vertical-align: middle;
        }

        .po-table input {
            min-width: 90px;
            font-size: 13px;
        }


        /* PO Item Details */

        .po-item-name {
            font-weight: 700;
            color: #26374a;
            font-size: 13px;
            line-height: 1.5;
        }

        .po-item-code {
            color: #7b8794;
            font-size: 11px;
            margin-top: 4px;
        }

        .po-quantity {
            font-weight: 600;
            color: #334155;
            white-space: nowrap;
        }

        .po-status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #fff3cd;
            color: #946c00;
            font-size: 11px;
            font-weight: 700;
        }

        .po-status.complete {
            background: #d1e7dd;
            color: #146c43;
        }

        .po-status.partial {
            background: #cfe2ff;
            color: #084298;
        }


        /* Mobile Responsive Product Cards */

        @media (max-width: 767px) {

            .po-desktop-view {
                overflow: visible !important;
            }

            .po-table {
                min-width: 100%;
                border: 0;
            }

            .po-table thead {
                display: none;
            }

            .po-table,
            .po-table tbody {
                display: block;
                width: 100%;
            }

            .po-table tbody tr {
                display: block;
                background: #fff;
                border: 1px solid #e2e8f0;
                border-radius: 12px;
                margin-bottom: 14px;
                padding: 12px;
                box-shadow: 0 3px 10px rgba(0, 0, 0, .04);
            }

            .po-table tbody td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 12px;
                width: 100%;
                padding: 10px 2px;
                border: 0;
                border-bottom: 1px solid #f0f2f5;
                font-size: 12px;
                text-align: right;
            }

            .po-table tbody td:last-child {
                border-bottom: 0;
            }

            /* First cell = Product heading */

            .po-table tbody td:first-child {
                display: block;
                text-align: left;
                background: #f8fafc;
                padding: 12px;
                margin-bottom: 5px;
                border-radius: 8px;
                border-bottom: 0;
            }

            .po-table tbody td:not(:first-child)::before {
                content: attr(data-label);
                font-weight: 700;
                color: #475569;
                text-align: left;
                flex: 1;
                min-width: 100px;
            }

            .po-table tbody td input {
                width: 48%;
                min-width: 0;
                max-width: 160px;
                text-align: right;
                font-size: 13px;
            }

            .po-table tbody td .po-status {
                white-space: nowrap;
            }

            .po-item-name {
                font-size: 14px;
            }

            .po-item-code {
                font-size: 11px;
            }
        }
    </style>
    <div class="mb-4">
        <a href="{{ route('gate-entries.index') }}" class="text-decoration-none">&larr; Back to Register</a>
        <h1 class="page-title h3 fw-bold mt-2 mb-1">New Gate Entry</h1>
        <p class="text-secondary mb-0">
            Register incoming or outgoing material movement.
        </p>
    </div>

    <div class="page-card p-3 p-md-4 p-xl-5">
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Please correct the following:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('gate-entries.store') }}" enctype="multipart/form-data">
            @csrf

            <h2 class="h5 fw-bold mb-3">Movement Details</h2>

            <div class="row g-3">
                <div class="col-12 col-md-3">
                    <label for="movement_type" class="form-label">
                        Movement Type <span class="text-danger">*</span>
                    </label>
                    <select id="movement_type" name="movement_type" class="form-select" disabled required>
                        <option value="IN" @selected(old('movement_type', 'IN') === 'IN')>
                            Material Inward
                        </option>
                        <option value="OUT" @selected(old('movement_type') === 'OUT')>
                            Material Outward
                        </option>
                    </select>
                </div>

                {{-- <div class="col-12 col-md-3">
                    <label for="entry_type" class="form-label">
                        Entry Type <span class="text-danger">*</span>
                    </label>
                    <select id="entry_type" name="entry_type" class="form-select" required>
                    </select>
                </div> --}}
                <input type="hidden" name="entry_type" value="{{ old('entry_type', 'Purchase') }}">

                <div class="col-12 col-md-6">
                    <label for="gate_no" class="form-label">
                        Gate No. <span class="text-danger">*</span>
                    </label>

                    <select id="gate_no" name="gate_no" class="form-select" required>
                        <option value="">Select Gate</option>
                        <option value="Gate 1" @selected(old('gate_no') === 'Gate 1')>
                            Gate 1
                        </option>
                        <option value="Gate 2" @selected(old('gate_no') === 'Gate 2')>
                            Gate 2
                        </option>
                        <option value="Main Gate" @selected(old('gate_no') === 'Main Gate')>
                            Main Gate
                        </option>
                    </select>
                </div>


                {{-- <div class="col-12">
                <hr>
                <h2 class="h5 fw-bold">Party Details</h2>
            </div>

            <div class="col-12 col-md-6">
                <label for="party_name" class="form-label">
                    Supplier / Customer / Party
                    <span class="text-danger">*</span>
                </label>
                <input id="party_name" name="party_name"
                       class="form-control" maxlength="255"
                       value="{{ old('party_name') }}"
                       placeholder="Enter party name" required>
            </div>

            <div class="col-12 col-md-6">
                <label for="party_code" class="form-label">
                    SAP Business Partner Code
                </label>
                <input id="party_code" name="party_code"
                       class="form-control" maxlength="50"
                       value="{{ old('party_code') }}"
                       placeholder="Optional SAP code">
            </div> --}}

                {{-- Party Details --}}
                <div class="col-12">
                    <hr>
                    <h2 class="h5 fw-bold">Party Details</h2>
                </div>

                <div class="col-12">
                    <label for="party_select" class="form-label">
                        Search / Select Supplier, Customer or Party
                        <span class="text-danger">*</span>
                    </label>

                    <select id="party_select" class="form-select" required>
                        <option value="">Search party name or code...</option>

                        @foreach ($businessPartners as $partner)
                            <option value="{{ $partner['CardCode'] }}" data-name="{{ $partner['CardName'] }}"
                                @selected(old('party_code') == $partner['CardCode'])>
                                {{ $partner['CardName'] }} ({{ $partner['CardCode'] }})
                            </option>
                        @endforeach
                    </select>

                    @if (!empty($error))
                        <div class="text-danger small mt-2">
                            {{ $error }}
                        </div>
                    @endif
                </div>

                <div class="col-12 col-md-6">
                    <label for="party_name" class="form-label">Party Name</label>

                    <input type="text" id="party_name" name="party_name" class="form-control"
                        value="{{ old('party_name') }}" placeholder="Selected party name" readonly required>
                </div>

                <div class="col-12 col-md-6">
                    <label for="party_code" class="form-label">
                        SAP Business Partner Code
                    </label>

                    <input type="text" id="party_code" name="party_code" class="form-control"
                        value="{{ old('party_code') }}" placeholder="SAP party code" readonly>
                </div>

                {{-- Select2 CSS and JS --}}







                <div class="col-12">
                    <hr>
                    <h2 class="h5 fw-bold">Vehicle Details</h2>
                </div>

               <div class="col-12 col-md-6">
                    <label for="vehicle_number" class="form-label">
                        Vehicle Number <span class="text-danger">*</span>
                    </label>

                    <input
                        id="vehicle_number"
                        name="vehicle_number"
                        class="form-control text-uppercase"
                        maxlength="10"
                        minlength="9"
                        pattern="^[A-Z]{2}[0-9]{1,2}[A-Z]{1,3}[0-9]{4}$"
                        value="{{ old('vehicle_number') }}"
                        placeholder="e.g. UP14AB1234"
                        title="Enter valid vehicle number (e.g. UP14AB1234)"
                        oninput="this.value = this.value.toUpperCase().replace(/\s/g, '')"
                        required
                    >

                    <small class="text-muted">
                        Format: UP14AB1234
                    </small>
                </div>
                <div class="col-12 col-md-6">
                    <label for="driver_name" class="form-label">
                        Driver Name
                    </label>
                    <input id="driver_name" name="driver_name" class="form-control" maxlength="255"
                        value="{{ old('driver_name') }}" placeholder="Enter driver name">
                </div>

                <div class="col-12 col-md-6">
                    <label for="driver_mobile" class="form-label">
                        Driver Mobile
                    </label>
                    <input id="driver_mobile" name="driver_mobile" type="tel" class="form-control" maxlength="10"
                        value="{{ old('driver_mobile') }}" placeholder="Enter mobile number">
                </div>

                <div class="col-12">
                    <hr>
                    <h2 class="h5 fw-bold">Document Details</h2>
                </div>

                <div class="col-12 col-md-4">
                    <label for="document_type" class="form-label">
                        Document Type
                    </label>

                    <select id="document_type" name="document_type" class="form-select">

                        <option value="">Select document</option>

                        <option value="Purchase Order" @selected(old('document_type') === 'Purchase Order')>
                            Purchase Order
                        </option>

                        <option value="Delivery" @selected(old('document_type') === 'Delivery')>
                            Delivery
                        </option>

                        <option value="Invoice" @selected(old('document_type') === 'Invoice')>
                            Invoice
                        </option>

                        <option value="Challan" @selected(old('document_type') === 'Challan')>
                            Challan
                        </option>

                        <option value="Other" @selected(old('document_type') === 'Other')>
                            Other
                        </option>
                    </select>
                </div>


                <div class="col-12 col-md-4">
                    <label for="document_number" class="form-label">
                        Document Number
                    </label>

                    <input type="text" id="document_number" name="document_number" class="form-control"
                        maxlength="100" list="purchase_order_list" value="{{ old('document_number') }}"
                        placeholder="Enter / Select PO Number">

                    <datalist id="purchase_order_list"></datalist>

                    <input type="hidden" name="sap_doc_entry" id="sap_doc_entry" value="{{ old('sap_doc_entry') }}">
                </div>

                <div class="col-12 col-md-4">
                    <label for="card_name" class="form-label">Vendor Name</label>
                    <input type="text" id="card_name" name="card_name" class="form-control"
                        placeholder="Vendor Name" readonly>
                </div>


                <div class="col-12 col-md-4">
                    <label for="document_date" class="form-label">
                        Document Date
                    </label>

                    <input id="document_date" name="document_date" type="date" class="form-control"
                        value="{{ old('document_date') }}">
                </div>
                {{-- <div class="col-12" id="po_items_section" style="display: none;">

                    <hr>

                    <h2 class="h5 fw-bold mb-3">Purchase Order Items</h2>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Item Name</th>
                                    <th>Open Quantity</th>
                                    <th>PO Quantity</th>
                                    <th>Coming Quantity</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody id="po_items_body"></tbody>
                        </table>
                    </div>
                </div> --}}
                <div class="col-12" id="po_items_section" style="display: none;">

                    <hr>

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                        <div>
                            <h2 class="h5 fw-bold mb-1">Purchase Order Items</h2>
                            <p class="text-muted small mb-0">
                                Enter the quantity and price for each item.
                            </p>
                        </div>

                        <span class="badge bg-primary-subtle text-primary px-3 py-2" id="po_item_count">
                            0 Items
                        </span>
                    </div>

                    <div class="table-responsive po-desktop-view">
                        <table class="table table-bordered align-middle mb-0 po-table">

                            <thead class="table-light">
                                <tr>
                                    <th>Item Details</th>
                                    <th>Open Quantity</th>
                                    <th>PO Quantity</th>
                                    <th>Coming Quantity</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody id="po_items_body"></tbody>

                        </table>
                    </div>

                </div>

                <div class="col-12">
                    <hr>
                    <h2 class="h5 fw-bold">Remarks & Attachments</h2>
                </div>

                <div class="col-12">
                    <label for="remarks" class="form-label">Remarks</label>
                    <textarea id="remarks" name="remarks" class="form-control" maxlength="5000" placeholder="Enter any remarks">{{ old('remarks') }}</textarea>
                </div>

                {{-- <div class="col-12">
                <label for="attachments" class="form-label">
                    Photos / Documents
                </label>
                <input id="attachments" name="attachments[]"
                       type="file" class="form-control"
                       accept=".jpg,.jpeg,.png,.pdf"
                       multiple>
                <div class="form-text">
                    Maximum 5 files, up to 5 MB per file.
                    Supported: JPG, PNG and PDF.
                </div>
            </div> --}}

                <div class="col-12">
                    <div class="alert alert-light border small mb-0">
                        <strong>Security Guard:</strong>
                        {{ auth()->user()->name }}
                        <span class="text-secondary">
                            &mdash; Entry date and time will be generated automatically.
                        </span>
                    </div>
                </div>

                <div class="col-12">
                    <hr>
                    <div class="d-flex flex-column flex-sm-row gap-2
                            justify-content-end">
                        <a href="{{ route('gate-entries.index') }}" class="btn btn-outline-secondary">
                            Cancel
                        </a>
                        <button type="submit" class="btn btn-primary px-4">
                            Save Gate Entry
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

{{-- @push('scripts')
    <script>
        const movement = document.getElementById('movement_type');
        const entryType = document.getElementById('entry_type');

        const entryOptions = {
            IN: [
                'Purchase',
                'Sales Return',
                'Job Work Return',
                'Other'
            ],
            OUT: [
                'Sales Dispatch',
                'Purchase Return',
                'Job Work Issue',
                'Material Transfer',
                'Other'
            ]
        };

        const previousType = @json(old('entry_type'));

        function updateEntryTypes() {
            const options = entryOptions[movement.value] || [];
            const currentValue = entryType.value || previousType;

            entryType.replaceChildren();

            options.forEach(function(type) {
                const option = document.createElement('option');
                option.value = type;
                option.textContent = type;
                entryType.appendChild(option);
            });

            if (options.includes(currentValue)) {
                entryType.value = currentValue;
            }
        }

        movement.addEventListener('change', updateEntryTypes);
        updateEntryTypes();
    </script>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#party_select').select2({
                placeholder: 'Type party name or code to search...',
                allowClear: true,
                width: '100%'
            });

            function fillPartyDetails() {
                const selected = $('#party_select').find(':selected');

                $('#party_name').val(selected.data('name') || '');
                $('#party_code').val($('#party_select').val() || '');
            }

            $('#party_select').on('change', fillPartyDetails);

            const oldCode = @json(old('party_code'));

            if (oldCode) {
                $('#party_select').val(oldCode).trigger('change');
            } else {
                fillPartyDetails();
            }
        });


        document.addEventListener('DOMContentLoaded', function() {

            const documentType = document.getElementById('document_type');
            const documentNumber = document.getElementById('document_number');
            const purchaseOrderList = document.getElementById('purchase_order_list');
            const cardName = document.getElementById('card_name');
            const docEntry = document.getElementById('sap_doc_entry');
            const documentDate = document.getElementById('document_date');
            const poItemsSection = document.getElementById('po_items_section');
            const poItemsBody = document.getElementById('po_items_body');

            const itemsUrl = @json(
                route('sap.purchase-order-items', ['docEntry' => '__DOC_ENTRY__'])
            );

            let purchaseOrders = [];

            documentType.addEventListener('change', async function() {
                purchaseOrderList.innerHTML = '';
                purchaseOrders = [];

                documentNumber.value = '';
                cardName.value = '';
                docEntry.value = '';

                if (this.value !== 'Purchase Order') {
                    return;
                }

                documentNumber.placeholder = 'Loading Purchase Orders...';

                try {

                    const response = await fetch(
                        "{{ route('sap.purchase-orders') }}"
                    );

                    const result = await response.json();

                    if (!response.ok || !result.success) {
                        throw new Error(result.message || 'SAP API failed');
                    }

                    purchaseOrders = result.data;

                    purchaseOrders.forEach(function(order) {

                        const option = document.createElement('option');

                        option.value = order.DocNum;
                        option.label = order.CardName;

                        purchaseOrderList.appendChild(option);

                    });

                    documentNumber.placeholder = 'Select Purchase Order Number';

                } catch (error) {

                    console.error(error);

                    alert('Unable to load Purchase Orders from SAP.');

                    documentNumber.placeholder = 'Enter Purchase Order Number';

                }
            });


            documentNumber.addEventListener('input', function() {

                const selectedOrder = purchaseOrders.find(order =>
                    String(order.DocNum) === this.value.trim()
                );

                if (selectedOrder) {
                    loadPurchaseOrderItems(selectedOrder.DocEntry);
                    cardName.value = selectedOrder.CardName || '';
                    docEntry.value = selectedOrder.DocEntry || '';
                    documentDate.value = selectedOrder.DocDate? selectedOrder.DocDate.substring(0, 10): '';


                } else {

                    cardName.value = '';
                    docEntry.value = '';
                    documentDate.value = '';
                    poItemsBody.innerHTML = '';
                    poItemsSection.style.display = 'none';

                }

            });

            // Load suggestions again when validation fails
            if (documentType.value === 'Purchase Order') {
                documentType.dispatchEvent(new Event('change'));
            }

        });

        async function loadPurchaseOrderItems(docEntry) {

            poItemsBody.innerHTML = '';
            poItemsSection.style.display = 'block';

            try {
                const url = itemsUrl.replace(
                    '__DOC_ENTRY__',
                    encodeURIComponent(docEntry)
                );

                const response = await fetch(url);
                const result = await response.json();

                if (!response.ok || !result.success) {
                    throw new Error(result.message || 'Unable to load PO items');
                }

                const items = result.data || [];

                if (items.length === 0) {
                    poItemsBody.innerHTML = `
                        <tr>
                            <td colspan="4" class="text-center">
                                No items found in this Purchase Order.
                            </td>
                        </tr>
                    `;
                    return;
                }

                items.forEach(function(item, index) {

                    const quantity = Number(item.Quantity || 0);

                    const row = document.createElement('tr');

                    row.innerHTML = `
                        <td>
                            ${escapeHtml(item.ItemDescription || item.ItemCode || '')}
                            <div class="small text-muted">
                                ${escapeHtml(item.ItemCode || '')}
                            </div>

                            <input type="hidden"
                                name="items[${index}][line_num]"
                                value="${Number(item.LineNum || 0)}">

                            <input type="hidden"
                                name="items[${index}][item_code]"
                                value="${escapeHtml(item.ItemCode || '')}">

                            <input type="hidden"
                                name="items[${index}][item_name]"
                                value="${escapeHtml(item.ItemDescription || item.ItemCode || '')}">

                            <input type="hidden"
                                name="items[${index}][quantity]"
                                value="${quantity}">
                        </td>

                        <td>${quantity}</td>

                        <td>
                            <input type="number"
                                name="items[${index}][update_quantity]"
                                class="form-control coming-quantity"
                                min="0"
                                max="${quantity}"
                                step="0.0001"
                                value="0"
                                required>
                        </td>

                        <td class="item-status">Pending</td>
                    `;

                    poItemsBody.appendChild(row);
                });

            } catch (error) {
                console.error(error);
                poItemsSection.style.display = 'none';
                alert('Unable to load Purchase Order items from SAP.');
            }
        }

        function escapeHtml(value) {
            return String(value).replace(/[&<>"']/g, function(char) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[char];
            });
        }

    poItemsBody.addEventListener('input', function(event) {

        if (!event.target.classList.contains('coming-quantity')) {
            return;
        }

        const input = event.target;

        const max = Number(input.max);
        let value = Number(input.value);

        if (value > max) {
            input.value = max;
            value = max;
        }

        if (value < 0 || !Number.isFinite(value)) {
            input.value = 0;
            value = 0;
        }

        const row = input.closest('tr');
        const statusCell = row.querySelector('.item-status');

        if (value === 0) {
            statusCell.textContent = 'Pending';
        } else if (value >= max) {
            statusCell.textContent = 'Complete';
        } else {
            statusCell.textContent = 'Partial';
        }
    });
    </script>
@endpush --}}


@push('scripts')
    <!-- Movement Type and Entry Type -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const movement = document.getElementById('movement_type');
            const entryType = document.getElementById('entry_type');

            if (!movement || !entryType) return;

            const entryOptions = {
                IN: [
                    'Purchase',
                    'Sales Return',
                    'Job Work Return',
                    'Other'
                ],
                OUT: [
                    'Sales Dispatch',
                    'Purchase Return',
                    'Job Work Issue',
                    'Material Transfer',
                    'Other'
                ]
            };

            const previousType = @json(old('entry_type'));

            function updateEntryTypes() {
                const options = entryOptions[movement.value] || [];
                const currentValue = entryType.value || previousType;

                entryType.replaceChildren();

                options.forEach(function(type) {
                    const option = document.createElement('option');
                    option.value = type;
                    option.textContent = type;
                    entryType.appendChild(option);
                });

                if (options.includes(currentValue)) {
                    entryType.value = currentValue;
                }
            }

            movement.addEventListener('change', updateEntryTypes);
            updateEntryTypes();
        });
    </script>


    <!-- jQuery and Select2 -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


    <!-- Party Details -->
    <script>
        $(document).ready(function() {

            if (!$('#party_select').length) return;

            $('#party_select').select2({
                placeholder: 'Type party name or code to search...',
                allowClear: true,
                width: '100%'
            });

            function fillPartyDetails() {
                const selected = $('#party_select').find(':selected');

                $('#party_name').val(selected.data('name') || '');
                $('#party_code').val($('#party_select').val() || '');
            }

            $('#party_select').on('change', fillPartyDetails);

            const oldCode = @json(old('party_code'));

            if (oldCode) {
                $('#party_select').val(oldCode).trigger('change');
            } else {
                fillPartyDetails();
            }
        });
    </script>


    <!-- SAP Purchase Order and Items -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const documentType = document.getElementById('document_type');
            const documentNumber = document.getElementById('document_number');
            const purchaseOrderList = document.getElementById('purchase_order_list');
            const cardName = document.getElementById('card_name');
            const docEntry = document.getElementById('sap_doc_entry');
            const documentDate = document.getElementById('document_date');

            const poItemsSection = document.getElementById('po_items_section');
            const poItemsBody = document.getElementById('po_items_body');

            if (
                !documentType ||
                !documentNumber ||
                !purchaseOrderList ||
                !cardName ||
                !docEntry ||
                !documentDate ||
                !poItemsSection ||
                !poItemsBody
            ) {
                console.error('Purchase Order form elements not found. Check Blade IDs.');
                return;
            }

            // Important: Keep this placeholder exactly as written.
            const itemsUrl = @json(route('sap.purchase-order-items', ['docEntry' => '__DOC_ENTRY__']));

            const purchaseOrdersUrl = @json(route('sap.purchase-orders'));

            const oldDocumentNumber = @json(old('document_number'));

            let purchaseOrders = [];


            // Clear Purchase Order item table
            function clearPurchaseOrderItems() {
                poItemsBody.innerHTML = '';
                poItemsSection.style.display = 'none';
                document.getElementById('po_item_count').textContent = '0 Items';
            }


            // HTML escape function
            function escapeHtml(value) {
                return String(value ?? '').replace(/[&<>"']/g, function(char) {
                    return {
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#039;'
                    } [char];
                });
            }


            // Load Purchase Order Items from SAP
            async function loadPurchaseOrderItems(selectedDocEntry) {

                poItemsBody.innerHTML = '';
                poItemsSection.style.display = 'block';

                const loadingRow = document.createElement('tr');
                loadingRow.innerHTML = `
                    <td colspan="6" class="text-center">
                        Loading Purchase Order Items...
                    </td>
                `;
                poItemsBody.appendChild(loadingRow);

                try {

                    const url = itemsUrl.replace(
                        '__DOC_ENTRY__',
                        encodeURIComponent(selectedDocEntry)
                    );

                    const response = await fetch(url);

                    const result = await response.json();

                    if (!response.ok || !result.success) {
                        throw new Error(result.message || 'Unable to load PO items');
                    }

                    const items = result.data || [];

                    poItemsBody.innerHTML = '';

                    if (items.length === 0) {
                        poItemsBody.innerHTML = `
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    No items found in this Purchase Order.
                                </td>
                            </tr>
                        `;
                        return;
                    }

                    items.forEach(function(item, index) {

                        const quantity = Number(item.Quantity || 0);
                        const itemCode = item.ItemCode || '';
                        const openQuantity = Number(
                            item.BaseOpenQuantity ||
                            item.RemainingOpenQuantity ||
                            0
                        );

                        const itemName = item.ItemDescription || itemCode;
                        const lineNum = Number(item.LineNum || 0);

                        const row = document.createElement('tr');

                        row.innerHTML = `

        <!-- Item Details -->
        <td>

            <div class="po-item-name">
                ${escapeHtml(itemName)}
            </div>

            <div class="po-item-code">
                Code: ${escapeHtml(itemCode)}
            </div>

            <input type="hidden"
                name="items[${index}][line_num]"
                value="${lineNum}">

            <input type="hidden"
                name="items[${index}][item_code]"
                value="${escapeHtml(itemCode)}">

            <input type="hidden"
                name="items[${index}][item_name]"
                value="${escapeHtml(itemName)}">

            <input type="hidden"
                name="items[${index}][quantity]"
                value="${quantity}">

        </td>


        <!-- Open Quantity -->
        <td data-label="Open Quantity">
            <span class="po-quantity">
                ${openQuantity.toFixed(4)}
            </span>
        </td>


        <!-- PO Quantity -->
        <td data-label="PO Quantity">
            <span class="po-quantity">
                ${quantity.toFixed(4)}
            </span>
        </td>


        <!-- Coming Quantity -->
        <td data-label="Coming Quantity">

            <input type="number"
                name="items[${index}][update_quantity]"
                class="form-control coming-quantity"
                min="0"
                step="0.0001"
                value="0"
                required>

        </td>


        <!-- Price -->
        <td data-label="Price">

            <input type="number"
                name="items[${index}][price]"
                class="form-control"
                min="0"
                step="0.01"
                value="0"
                required>

        </td>


        <!-- Status -->
        <td data-label="Status">

            <span class="po-status item-status">
                Pending
            </span>

        </td>

    `;

                        poItemsBody.appendChild(row);

                    });


                    // Total PO items
                    document.getElementById('po_item_count').textContent =
                        items.length + (items.length === 1 ? ' Item' : ' Items');
                } catch (error) {

                    console.error('PO Items Error:', error);

                    poItemsBody.innerHTML = `
                        <tr>
                            <td colspan="4" class="text-center text-danger">
                                Unable to load Purchase Order items.
                            </td>
                        </tr>
                    `;

                    alert('Unable to load Purchase Order items from SAP.');
                }
            }


            // Update status when Coming Quantity changes
            poItemsBody.addEventListener('input', function(event) {

                if (!event.target.classList.contains('coming-quantity')) {
                    return;
                }

                const input = event.target;
                const max = Number(input.max);

                let value = Number(input.value);

                if (!Number.isFinite(value) || value < 0) {
                    input.value = 0;
                    value = 0;
                }

                // if (value > max) {
                //     input.value = max;
                //     value = max;
                // }

                const row = input.closest('tr');
                const statusCell = row.querySelector('.item-status');

                statusCell.className = 'po-status item-status';

                if (value === 0) {

                    statusCell.textContent = 'Pending';

                } else if (value >= max) {

                    statusCell.textContent = 'Complete';
                    statusCell.classList.add('complete');

                } else {

                    statusCell.textContent = 'Partial';
                    statusCell.classList.add('partial');

                }

            });


            // Fill selected Purchase Order details
            function fillPurchaseOrderDetails(selectedOrder) {

                if (!selectedOrder) {
                    cardName.value = '';
                    docEntry.value = '';
                    documentDate.value = '';
                    clearPurchaseOrderItems();
                    return;
                }

                cardName.value = selectedOrder.CardName || '';
                docEntry.value = selectedOrder.DocEntry || '';

                documentDate.value = selectedOrder.DocDate ?
                    selectedOrder.DocDate.substring(0, 10) :
                    '';

                if (selectedOrder.DocEntry) {
                    loadPurchaseOrderItems(selectedOrder.DocEntry);
                }
            }


            // Load Purchase Orders when Document Type changes
            documentType.addEventListener('change', async function() {

                purchaseOrderList.innerHTML = '';
                purchaseOrders = [];

                documentNumber.value = '';
                cardName.value = '';
                docEntry.value = '';
                documentDate.value = '';

                clearPurchaseOrderItems();

                if (this.value !== 'Purchase Order') {
                    documentNumber.placeholder = 'Enter Document Number';
                    return;
                }

                documentNumber.placeholder = 'Loading Purchase Orders...';

                try {

                    const response = await fetch(purchaseOrdersUrl);

                    const result = await response.json();

                    if (!response.ok || !result.success) {
                        throw new Error(result.message || 'SAP API failed');
                    }

                    purchaseOrders = result.data || [];

                    purchaseOrders.forEach(function(order) {

                        const option = document.createElement('option');

                        option.value = order.DocNum;
                        option.label = order.CardName || '';

                        purchaseOrderList.appendChild(option);
                    });

                    documentNumber.placeholder = 'Select Purchase Order Number';

                    // Restore old PO number after validation error
                    if (oldDocumentNumber) {
                        documentNumber.value = String(oldDocumentNumber);

                        const oldOrder = purchaseOrders.find(function(order) {
                            return String(order.DocNum) === String(oldDocumentNumber);
                        });

                        if (oldOrder) {
                            fillPurchaseOrderDetails(oldOrder);
                        }
                    }

                } catch (error) {

                    console.error('Purchase Order Error:', error);

                    alert('Unable to load Purchase Orders from SAP.');

                    documentNumber.placeholder = 'Enter Purchase Order Number';
                }
            });


            // Find selected Purchase Order
            documentNumber.addEventListener('input', function() {

                const enteredNumber = this.value.trim();

                const selectedOrder = purchaseOrders.find(function(order) {
                    return String(order.DocNum) === enteredNumber;
                });

                fillPurchaseOrderDetails(selectedOrder);
            });


            // Load Purchase Orders again if form validation fails
            if (documentType.value === 'Purchase Order') {
                documentType.dispatchEvent(new Event('change'));
            }

        });
    </script>
@endpush
