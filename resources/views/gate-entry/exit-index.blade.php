
@extends('layouts.gate')

@section('title', 'Vehicle Exit | PNB Kitchenmate')

@section('content')
<div class="container-fluid px-2 px-md-3">

    {{-- Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <span class="text-danger fw-bold small">PNB KITCHENMATE / OPERATIONS</span>
            <h3 class="fw-bold mb-1 mt-1" style="color:#173c65;">
                Vehicle Exit Management
            </h3>
            <p class="text-muted mb-0">
                Vehicles currently inside the premises and awaiting exit.
            </p>
        </div>

        <a href="{{ route('gate-entries.index') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Gate Register
        </a>
    </div>

    {{-- Statistics --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Vehicles Inside</div>
                    <div class="fs-2 fw-bold text-dark">
                        {{ number_format($stats['total']) }}
                    </div>
                    <small class="text-muted">Awaiting exit verification</small>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small">Today's Entries Inside</div>
                    <div class="fs-2 fw-bold text-primary">
                        {{ number_format($stats['today']) }}
                    </div>
                    <small class="text-muted">Entered today and not exited</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Listing --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5 class="fw-bold mb-1" style="color:#173c65;">
                        <i class="bi bi-truck me-2"></i>Vehicles Awaiting Exit
                    </h5>
                    <small class="text-muted">
                        Select View Details to verify and record vehicle exit.
                    </small>
                </div>

                <span class="badge bg-warning text-dark">
                    {{ $entries->total() }} Pending
                </span>
            </div>
        </div>

        {{-- Search --}}
        <div class="card-body border-bottom">
            <form method="GET" action="{{ route('gate-entries.exit.index') }}"
                  class="row g-2 align-items-end">

                <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold">
                        Search Vehicle
                    </label>
                    <input type="search"
                           name="search"
                           class="form-control"
                           placeholder="Entry number, vehicle number or party name..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-6 col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Search
                    </button>
                </div>

                <div class="col-6 col-md-2">
                    <a href="{{ route('gate-entries.exit.index') }}"
                       class="btn btn-outline-secondary w-100">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        {{-- Desktop Table --}}
        <div class="table-responsive d-none d-md-block">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Entry Number</th>
                        <th>Gate No.</th>
                        <th>Entry Date</th>
                        <th>Party Name</th>
                        <th>Vehicle Number</th>
                        <th>Driver</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($entries as $entry)
                        <tr>
                            <td class="fw-bold text-primary">
                                {{ $entry->gate_entry_no }}
                            </td>

                            <td>{{ $entry->gate_no ?? '-' }}</td>

                            <td>
                                {{ \Carbon\Carbon::parse($entry->entry_date)->timezone('Asia/Kolkata')->format('d-m-Y h:i A') }}
                            </td>

                            <td>{{ $entry->party_name }}</td>

                            <td class="fw-bold">
                                <i class="bi bi-truck text-muted me-1"></i>
                                {{ $entry->vehicle_number }}
                            </td>

                            <td>{{ $entry->driver_name ?: '-' }}</td>

                            <td>
                                <span class="badge bg-warning text-dark">
                                    Inside Premises
                                </span>
                            </td>

                            <td class="text-end">
                                <a href="{{ route('gate-entries.show', $entry) }}"
                                   class="btn btn-sm btn-primary">
                                    View Details
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="bi bi-truck fs-1 text-muted"></i>
                                <h6 class="fw-bold mt-3">No Vehicles Awaiting Exit</h6>
                                <p class="text-muted mb-0">
                                    All inward vehicles have exited or no inward entries are available.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile Cards --}}
        <div class="d-md-none p-3">
            @forelse($entries as $entry)
                <div class="border rounded-3 p-3 mb-3">
                    <div class="d-flex justify-content-between gap-2">
                        <div>
                            <small class="text-muted">ENTRY NUMBER</small>
                            <div class="fw-bold text-primary">
                                {{ $entry->gate_entry_no }}
                            </div>
                        </div>

                        <span class="badge bg-warning text-dark align-self-start">
                            Inside
                        </span>
                    </div>

                    <hr>

                    <div class="small mb-2">
                        <span class="text-muted">Vehicle:</span>
                        <strong>{{ $entry->vehicle_number }}</strong>
                    </div>

                    <div class="small mb-2">
                        <span class="text-muted">Party:</span>
                        <strong>{{ $entry->party_name }}</strong>
                    </div>

                    <div class="small mb-2">
                        <span class="text-muted">Gate:</span>
                        <strong>{{ $entry->gate_no ?? '-' }}</strong>
                    </div>

                    <div class="small mb-3">
                        <span class="text-muted">Entry Date:</span>
                        <strong>
                            {{ \Carbon\Carbon::parse($entry->entry_date)->timezone('Asia/Kolkata')->format('d-m-Y h:i A') }}
                        </strong>
                    </div>

                    <a href="{{ route('gate-entries.show', $entry) }}"
                       class="btn btn-primary btn-sm w-100">
                        View Details & Record Exit
                    </a>
                </div>
            @empty
                <div class="text-center py-5">
                    <i class="bi bi-truck fs-1 text-muted"></i>
                    <h6 class="fw-bold mt-3">No Vehicles Awaiting Exit</h6>
                    <p class="text-muted">No pending inward vehicles found.</p>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($entries->hasPages() || $entries->total() > 0)
            <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                <small class="text-muted">
                    Showing {{ $entries->firstItem() ?? 0 }}
                    to {{ $entries->lastItem() ?? 0 }}
                    of {{ $entries->total() }} vehicles
                </small>

                {{ $entries->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
