
@extends('layouts.gate')

@section('title', 'Gate Entry Register | PNB Kitchenmate')

@section('content')

<div class="gate-page">

    {{-- Page Header --}}
    <div class="gate-page-header mb-4">

        <div>
            <div class="page-eyebrow">
                <span class="live-dot"></span>
                PNB KITCHENMATE / OPERATIONS
            </div>

            <h1 class="page-title">
                Gate Entry Register
            </h1>

            <p class="page-subtitle mb-0">
                Monitor material movement, vehicle entries and gate operations.
            </p>
        </div>

        <a href="{{ route('gate-entries.create') }}"
           class="btn-new-entry">
            <i class="bi bi-plus-lg"></i>
            New Gate Entry
        </a>

    </div>


    {{-- Statistics --}}
    <div class="row g-3 mb-4">

        @php
            $statCards = [
                [
                    'label' => 'Total Entries',
                    'value' => $stats['total'],
                    'icon' => 'bi-journal-text',
                    'color' => 'red',
                    'description' => 'All registered entries'
                ],
                [
                    'label' => 'Material Inward',
                    'value' => $stats['inward'],
                    'icon' => 'bi-box-arrow-in-down',
                    'color' => 'green',
                    'description' => 'Incoming material'
                ],
                [
                    'label' => 'Material Outward',
                    'value' => $stats['outward'],
                    'icon' => 'bi-box-arrow-up',
                    'color' => 'blue',
                    'description' => 'Outgoing material'
                ],
                [
                    'label' => 'Pending Exit',
                    'value' => $stats['inside'],
                    'icon' => 'bi-truck',
                    'color' => 'orange',
                    'description' => 'Vehicles inside premises'
                ],
            ];
        @endphp

        @foreach($statCards as $stat)
            <div class="col-6 col-xl-3">

                <div class="stat-box stat-{{ $stat['color'] }}">

                    <div class="stat-top">
                        <div class="stat-icon">
                            <i class="bi {{ $stat['icon'] }}"></i>
                        </div>

                        <span class="stat-label">
                            {{ $stat['label'] }}
                        </span>
                    </div>

                    <div class="stat-value">
                        {{ number_format($stat['value']) }}
                    </div>

                    <div class="stat-description">
                        {{ $stat['description'] }}
                    </div>

                </div>

            </div>
        @endforeach

    </div>


    {{-- Register Panel --}}
    <div class="register-panel">

        {{-- Panel Heading --}}
        <div class="register-heading">

            <div class="d-flex align-items-center gap-3">

                <div class="register-heading-icon">
                    <i class="bi bi-list-check"></i>
                </div>

                <div>
                    <h5 class="mb-1">Gate Entry Records</h5>
                    <p class="mb-0">
                        Search, filter and manage registered gate entries.
                    </p>
                </div>

            </div>

            <div class="record-label">
                <i class="bi bi-shield-check"></i>
                GATE REGISTER
            </div>

        </div>


        {{-- Search & Filters --}}
        <div class="filter-section">

            <form method="GET"
                  action="{{ route('gate-entries.index') }}"
                  class="row g-3 align-items-end">

                <div class="col-12 col-lg-5">

                    <label class="filter-label">
                        Search Records
                    </label>

                    <div class="search-field">
                        <i class="bi bi-search"></i>

                        <input type="search"
                               name="search"
                               class="form-control"
                               placeholder="Entry number, vehicle or party..."
                               value="{{ request('search') }}">
                    </div>

                </div>


                <div class="col-6 col-lg-2">

                    <label class="filter-label">
                        Movement Type
                    </label>

                    <select name="movement_type"
                            class="form-select">

                        <option value="">All Movements</option>

                        <option value="IN"
                            @selected(request('movement_type') === 'IN')>
                            Inward
                        </option>

                        <option value="OUT"
                            @selected(request('movement_type') === 'OUT')>
                            Outward
                        </option>

                    </select>

                </div>


                <div class="col-6 col-lg-2">

                    <label class="filter-label">
                        Entry Status
                    </label>

                    <select name="status" class="form-select">

                        <option value="">All Statuses</option>

                        @foreach(['Draft', 'Submitted', 'Approved', 'Rejected', 'Exited'] as $status)
                            <option value="{{ $status }}"
                                @selected(request('status') === $status)>
                                {{ $status }}
                            </option>
                        @endforeach

                    </select>

                </div>


                <div class="col-12 col-lg-3">

                    <div class="d-flex gap-2">

                        <button type="submit" class="btn-filter">
                            <i class="bi bi-search"></i>
                            Search
                        </button>

                        <a href="{{ route('gate-entries.index') }}"
                           class="btn-reset">
                            <i class="bi bi-arrow-counterclockwise"></i>
                            Reset
                        </a>

                    </div>

                </div>

            </form>

        </div>


        {{-- Desktop Table --}}
        <div class="table-responsive d-none d-md-block">

            <table class="table gate-table align-middle mb-0">

                <thead>
                    <tr>
                        <th>ENTRY DETAILS</th>
                        <th>GATE NO.</th>
                        <th>DATE / TIME</th>
                        <th>MOVEMENT</th>
                        <th>PARTY NAME</th>
                        <th>VEHICLE NO.</th>
                        <th>STATUS</th>
                        <th class="text-end">ACTION</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($entries as $entry)

                        <tr>

                            <td>
                                <div class="entry-number">
                                    {{ $entry->gate_entry_no }}
                                </div>
                                <small class="entry-caption">
                                    Gate Entry
                                </small>
                            </td>

                            <td>
                                <span class="gate-number">
                                    {{ $entry->gate_no ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <div class="date-main">
                                    {{ $entry->entry_date->format('d M Y') }}
                                </div>
                                <small class="date-time">
                                    {{ $entry->entry_date->format('h:i A') }}
                                </small>
                            </td>

                            <td>
                                @if($entry->movement_type === 'IN')
                                    <span class="movement-badge inward-badge">
                                        <i class="bi bi-arrow-down-left"></i>
                                        Inward
                                    </span>
                                @else
                                    <span class="movement-badge outward-badge">
                                        <i class="bi bi-arrow-up-right"></i>
                                        Outward
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="party-name">
                                    {{ $entry->party_name }}
                                </div>
                            </td>

                            <td>
                                <span class="vehicle-number">
                                    <i class="bi bi-truck"></i>
                                    {{ $entry->vehicle_number }}
                                </span>
                            </td>

                            <td>
                                @php
                                    $statusClass = match($entry->status) {
                                        'Draft' => 'status-draft',
                                        'Submitted' => 'status-submitted',
                                        'Approved' => 'status-approved',
                                        'Rejected' => 'status-rejected',
                                        'Exited' => 'status-exited',
                                        default => 'status-default',
                                    };
                                @endphp

                                <span class="status-badge {{ $statusClass }}">
                                    {{ $entry->status }}
                                </span>
                            </td>

                            <td class="text-end">

                                <a href="{{ route('gate-entries.show', $entry) }}"
                                   class="btn-view">
                                    View
                                    <i class="bi bi-arrow-right"></i>
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8">

                                <div class="empty-state">

                                    <div class="empty-icon">
                                        <i class="bi bi-inbox"></i>
                                    </div>

                                    <h6>No Gate Entries Found</h6>

                                    <p>
                                        No records match your current search.
                                        Try changing your filters.
                                    </p>

                                    <a href="{{ route('gate-entries.index') }}"
                                       class="btn-reset">
                                        Clear Filters
                                    </a>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- Mobile Cards --}}
        <div class="mobile-records d-md-none">

            @forelse($entries as $entry)

                <div class="mobile-entry-card">

                    <div class="d-flex justify-content-between gap-2">

                        <div>
                            <small class="mobile-entry-label">
                                ENTRY NUMBER
                            </small>

                            <h6 class="mobile-entry-number">
                                {{ $entry->gate_entry_no }}
                            </h6>
                        </div>

                        @if($entry->movement_type === 'IN')
                            <span class="movement-badge inward-badge">
                                Inward
                            </span>
                        @else
                            <span class="movement-badge outward-badge">
                                Outward
                            </span>
                        @endif

                    </div>

                    <div class="mobile-date">
                        <i class="bi bi-calendar3"></i>
                        {{ $entry->entry_date->format('d M Y, h:i A') }}
                    </div>

                    <div class="mobile-detail">
                        <span>Party Name</span>
                        <strong>{{ $entry->party_name }}</strong>
                    </div>

                    <div class="mobile-detail">
                        <span>Vehicle Number</span>
                        <strong>{{ $entry->vehicle_number }}</strong>
                    </div>

                    <div class="mobile-detail">
                        <span>Gate Number</span>
                        <strong>{{ $entry->gate_no ?? '-' }}</strong>
                    </div>

                    <div class="mobile-card-footer">

                        <span class="status-badge
                            @switch($entry->status)
                                @case('Draft') status-draft @break
                                @case('Submitted') status-submitted @break
                                @case('Approved') status-approved @break
                                @case('Rejected') status-rejected @break
                                @case('Exited') status-exited @break
                                @default status-default
                            @endswitch">
                            {{ $entry->status }}
                        </span>

                        <a href="{{ route('gate-entries.show', $entry) }}"
                           class="btn-view">
                            View Details
                            <i class="bi bi-arrow-right"></i>
                        </a>

                    </div>

                </div>

            @empty

                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="bi bi-inbox"></i>
                    </div>
                    <h6>No Gate Entries Found</h6>
                    <p>No records match your current search.</p>
                </div>

            @endforelse

        </div>


        {{-- Pagination --}}
        @if($entries->hasPages() || $entries->total() > 0)

            <div class="pagination-section">

                <div class="pagination-info">
                    Showing
                    <strong>{{ $entries->firstItem() ?? 0 }}</strong>
                    to
                    <strong>{{ $entries->lastItem() ?? 0 }}</strong>
                    of
                    <strong>{{ $entries->total() }}</strong>
                    records
                </div>

                <div>
                    {{ $entries->withQueryString()->links() }}
                </div>

            </div>

        @endif

    </div>


    {{-- Bottom Note --}}
    <div class="register-footer">
        <span>
            <i class="bi bi-shield-check"></i>
            PNB Kitchenmate - Gate Management System
        </span>

        <span>
            © {{ date('Y') }} All Rights Reserved
        </span>
    </div>

</div>


<style>

    :root {
        --pnb-red: #c51f32;
        --pnb-red-dark: #a91829;
        --pnb-navy: #173c65;
        --pnb-text: #26384d;
        --pnb-muted: #8190a0;
        --pnb-border: #e9edf2;
    }

    .gate-page {
        color: var(--pnb-text);
    }

    /* Page Header */

    .gate-page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
    }

    .page-eyebrow {
        color: var(--pnb-red);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.4px;
        margin-bottom: 9px;
    }

    .live-dot {
        display: inline-block;
        height: 7px;
        width: 7px;
        background: #20a66b;
        border-radius: 50%;
        margin-right: 5px;
    }

    .page-title {
        font-size: 26px;
        font-weight: 750;
        color: var(--pnb-navy);
        margin-bottom: 6px;
    }

    .page-subtitle {
        font-size: 12px;
        color: var(--pnb-muted);
    }

    .btn-new-entry {
        background: var(--pnb-red);
        color: #fff;
        text-decoration: none;
        padding: 12px 18px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: .2s;
        white-space: nowrap;
    }

    .btn-new-entry:hover {
        background: var(--pnb-red-dark);
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(197,31,50,.18);
    }

    /* Statistics */

    .stat-box {
        height: 100%;
        min-height: 145px;
        background: #fff;
        border: 1px solid var(--pnb-border);
        border-radius: 11px;
        padding: 17px;
        box-shadow: 0 3px 12px rgba(20,40,70,.025);
        transition: .2s;
        position: relative;
        overflow: hidden;
    }

    .stat-box:hover {
        transform: translateY(-3px);
        box-shadow: 0 9px 20px rgba(20,40,70,.07);
    }

    .stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 5px;
    }

    .stat-icon {
        width: 39px;
        height: 39px;
        border-radius: 9px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 19px;
    }

    .stat-label {
        color: var(--pnb-muted);
        font-size: 11px;
        font-weight: 600;
    }

    .stat-value {
        font-size: 28px;
        font-weight: 800;
        margin-top: 10px;
        line-height: 1.2;
        color: var(--pnb-text);
    }

    .stat-description {
        color: #9aa5b1;
        font-size: 10px;
        margin-top: 5px;
    }

    .stat-red .stat-icon {
        background: #fcebed;
        color: var(--pnb-red);
    }

    .stat-green .stat-icon {
        background: #e5f5eb;
        color: #1d9255;
    }

    .stat-blue .stat-icon {
        background: #e8f0fa;
        color: #2869a5;
    }

    .stat-orange .stat-icon {
        background: #fff1e3;
        color: #d77c24;
    }

    /* Main Register */

    .register-panel {
        background: #fff;
        border: 1px solid var(--pnb-border);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(20,40,70,.03);
    }

    .register-heading {
        padding: 20px 22px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        border-bottom: 1px solid var(--pnb-border);
    }

    .register-heading h5 {
        font-size: 15px;
        font-weight: 750;
        color: var(--pnb-navy);
    }

    .register-heading p {
        font-size: 11px;
        color: var(--pnb-muted);
    }

    .register-heading-icon {
        height: 42px;
        width: 42px;
        background: #fcebed;
        color: var(--pnb-red);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .record-label {
        color: var(--pnb-navy);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .5px;
        background: #f0f4f8;
        padding: 8px 11px;
        border-radius: 6px;
        white-space: nowrap;
    }

    /* Filters */

    .filter-section {
        background: #fafbfd;
        padding: 20px 22px;
        border-bottom: 1px solid var(--pnb-border);
    }

    .filter-label {
        display: block;
        color: #526176;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .search-field {
        position: relative;
    }

    .search-field > i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #929eac;
        z-index: 2;
    }

    .search-field .form-control {
        padding-left: 36px;
    }

    .filter-section .form-control,
    .filter-section .form-select {
        min-height: 42px;
        border: 1px solid #e2e7ee;
        border-radius: 7px;
        font-size: 11px;
        box-shadow: none;
    }

    .filter-section .form-control:focus,
    .filter-section .form-select:focus {
        border-color: var(--pnb-navy);
        box-shadow: 0 0 0 3px rgba(23,60,101,.07);
    }

    .btn-filter,
    .btn-reset {
        min-height: 42px;
        border-radius: 7px;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 6px;
        padding: 0 12px;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
    }

    .btn-filter {
        flex: 1;
        border: 1px solid var(--pnb-navy);
        color: white;
        background: var(--pnb-navy);
    }

    .btn-filter:hover {
        background: #102d4c;
        color: white;
    }

    .btn-reset {
        border: 1px solid #dce2e9;
        color: #657386;
        background: white;
    }

    .btn-reset:hover {
        background: #f1f4f7;
        color: var(--pnb-navy);
    }

    /* Table */

    .gate-table {
        min-width: 1000px;
    }

    .gate-table thead th {
        background: #f5f7fa;
        color: #738196;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .45px;
        padding: 15px 13px;
        border-bottom: 1px solid #e9edf2;
        white-space: nowrap;
    }

    .gate-table tbody td {
        padding: 15px 13px;
        border-color: #f0f2f5;
        font-size: 11px;
        color: var(--pnb-text);
    }

    .gate-table tbody tr:hover {
        background: #fafbfd;
    }

    .entry-number {
        color: var(--pnb-navy);
        font-weight: 750;
        font-size: 12px;
    }

    .entry-caption {
        color: #a0aab6;
        font-size: 10px;
    }

    .gate-number {
        font-weight: 650;
        color: #526176;
    }

    .date-main {
        font-weight: 650;
    }

    .date-time {
        color: #98a3b0;
        font-size: 10px;
    }

    .party-name {
        font-weight: 650;
        max-width: 175px;
    }

    .vehicle-number {
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
        color: #526176;
    }

    .vehicle-number i {
        color: var(--pnb-muted);
        margin-right: 4px;
    }

    /* Movement and status */

    .movement-badge,
    .status-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 6px 9px;
        border-radius: 5px;
        font-size: 10px;
        font-weight: 750;
        white-space: nowrap;
    }

    .inward-badge {
        background: #e7f6ed;
        color: #18834b;
    }

    .outward-badge {
        background: #eaf1fb;
        color: #2865a2;
    }

    .status-approved,
    .status-exited {
        background: #e7f6ed;
        color: #18834b;
    }

    .status-draft {
        background: #f0f1f4;
        color: #687588;
    }

    .status-submitted {
        background: #fff3dc;
        color: #aa7015;
    }

    .status-rejected {
        background: #fce9eb;
        color: #bc293c;
    }

    .status-default {
        background: #edf1f5;
        color: #637184;
    }

    .btn-view {
        background: #f0f4f9;
        color: var(--pnb-navy);
        text-decoration: none;
        padding: 8px 11px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 750;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        white-space: nowrap;
        transition: .2s;
    }

    .btn-view:hover {
        background: var(--pnb-navy);
        color: white;
    }

    /* Empty state */

    .empty-state {
        padding: 45px 15px;
        text-align: center;
    }

    .empty-icon {
        font-size: 35px;
        color: #b2bdc9;
        margin-bottom: 12px;
    }

    .empty-state h6 {
        font-size: 14px;
        color: var(--pnb-navy);
        font-weight: 750;
    }

    .empty-state p {
        font-size: 11px;
        color: var(--pnb-muted);
    }

    /* Mobile */

    .mobile-records {
        padding: 13px;
    }

    .mobile-entry-card {
        padding: 16px;
        border: 1px solid var(--pnb-border);
        border-radius: 10px;
        margin-bottom: 13px;
        background: #fff;
    }

    .mobile-entry-label {
        color: #929eac;
        font-size: 9px;
        font-weight: 750;
        letter-spacing: .7px;
    }

    .mobile-entry-number {
        font-size: 14px;
        font-weight: 800;
        color: var(--pnb-navy);
        margin: 5px 0 0;
    }

    .mobile-date {
        color: #8793a1;
        font-size: 10px;
        margin: 13px 0;
        padding-bottom: 12px;
        border-bottom: 1px solid #edf0f4;
    }

    .mobile-detail {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 6px 0;
        font-size: 11px;
    }

    .mobile-detail span {
        color: #929eac;
    }

    .mobile-detail strong {
        text-align: right;
        color: var(--pnb-text);
        font-weight: 650;
    }

    .mobile-card-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        border-top: 1px solid #edf0f4;
        padding-top: 13px;
        margin-top: 9px;
    }

    /* Pagination */

    .pagination-section {
        padding: 17px 20px;
        border-top: 1px solid var(--pnb-border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
    }

    .pagination-info {
        font-size: 11px;
        color: var(--pnb-muted);
    }

    .pagination-info strong {
        color: var(--pnb-navy);
    }

    .pagination-section .pagination {
        margin-bottom: 0;
    }

    .pagination-section .page-link {
        color: var(--pnb-navy);
        font-size: 11px;
        box-shadow: none;
    }

    .pagination-section .page-item.active .page-link {
        background: var(--pnb-navy);
        border-color: var(--pnb-navy);
        color: #fff;
    }

    /* Footer */

    .register-footer {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        padding: 18px 3px;
        font-size: 10px;
        color: #929eac;
    }

    .register-footer i {
        color: #29945e;
        margin-right: 4px;
    }

    /* Responsive */

    @media(max-width: 767px) {

        .gate-page-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .btn-new-entry {
            width: 100%;
        }

        .page-title {
            font-size: 22px;
        }

        .stat-box {
            min-height: 130px;
            padding: 13px;
        }

        .stat-label {
            font-size: 10px;
        }

        .stat-value {
            font-size: 24px;
        }

        .register-heading {
            padding: 16px;
        }

        .register-heading p {
            max-width: 220px;
            line-height: 1.5;
        }

        .record-label {
            display: none;
        }

        .filter-section {
            padding: 16px;
        }

        .pagination-section {
            justify-content: center;
            text-align: center;
        }

        .register-footer {
            flex-direction: column;
            text-align: center;
        }
    }

</style>

@endsection
