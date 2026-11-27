
@extends('layouts.gate')

@section('title', 'Gate Entry History')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Gate Entry History</h3>
            <p class="text-secondary mb-0">All vehicle entry and exit records</p>
        </div>
        <a href="{{ route('gate-entries.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    {{-- Statistics --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="text-secondary">Total Records</div>
                    <h3 class="fw-bold">{{ $stats['total'] }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="text-secondary">Today's Entries</div>
                    <h3 class="fw-bold">{{ $stats['today'] }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="text-secondary">Currently Inside</div>
                    <h3 class="fw-bold text-primary">{{ $stats['inside'] }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="text-secondary">Exited Vehicles</div>
                    <h3 class="fw-bold text-success">{{ $stats['exited'] }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('gate-entries.history') }}">
                <div class="row g-2">
                    <div class="col-md-5">
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Search entry no, vehicle, party..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3">
                        <select name="movement_type" class="form-select">
                            <option value="">All Movement Types</option>
                            <option value="IN" @selected(request('movement_type') == 'IN')>IN</option>
                            <option value="OUT" @selected(request('movement_type') == 'OUT')>OUT</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="Inside" @selected(request('status') == 'Inside')>Inside</option>
                            <option value="Exited" @selected(request('status') == 'Exited')>Exited</option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i> Search
                        </button>
                        <a href="{{ route('gate-entries.history') }}"
                           class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- History Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Entry No.</th>
                            <th>Entry Date</th>
                            <th>Party Name</th>
                            <th>Vehicle Number</th>
                            <th>Movement</th>
                            <th>Exit Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($entries as $entry)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $entry->gate_entry_no }}
                                </td>

                                <td>{{ $entry->entry_date }}</td>

                                <td>{{ $entry->party_name }}</td>

                                <td>{{ $entry->vehicle_number }}</td>

                                <td>
                                    <span class="badge bg-info">
                                        {{ $entry->movement_type }}
                                    </span>
                                </td>

                                <td>{{ $entry->exit_date ?? '-' }}</td>

                                <td>
                                    @if($entry->status === 'Exited')
                                        <span class="badge bg-success">Exited</span>
                                    @else
                                        <span class="badge bg-warning text-dark">
                                            {{ $entry->status ?? 'Pending' }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('gate-entries.show', $entry) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-secondary">
                                    No history records found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $entries->links() }}
            </div>
        </div>
    </div>

</div>
@endsection
