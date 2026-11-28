
@extends('layouts.gate')

@section('content')

<style>
    .grpo-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    .grpo-pagination .pagination {
        margin-bottom: 0;
        flex-wrap: wrap;
        gap: 4px;
    }

    .grpo-pagination .page-link {
        border-radius: 6px !important;
        min-width: 36px;
        text-align: center;
    }

    .grpo-header-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    @media (max-width: 576px) {
        .grpo-page-header {
            align-items: flex-start !important;
            flex-direction: column;
            gap: 15px;
        }

        .grpo-header-actions {
            width: 100%;
        }

        .grpo-header-actions form,
        .grpo-header-actions a {
            flex: 1;
        }
    }
</style>

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4 grpo-page-header">

        <div>
            <h4 class="fw-bold mb-1">GRPO Series Master</h4>
            <p class="text-muted mb-0">
                Manage branch-wise SAP GRPO series
            </p>
        </div>

        <div class="grpo-header-actions">

            <form action="{{ route('admin.grpo-series.sync') }}" method="POST">
                @csrf

                <button type="submit" class="btn btn-success">
                    <i class="bi bi-arrow-repeat"></i> Sync Series
                </button>
            </form>

            <a href="{{ route('admin.grpo-series.create') }}"
               class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Add New Series
            </a>

        </div>

    </div>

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

    <div class="card border-0 shadow-sm">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Branch ID</th>
                        <th>GRPO Series</th>
                        <th>Series Name</th>
                        <th>Status</th>
                        <th>Created Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($seriesMasters as $item)

                        <tr>
                            <td>{{ $seriesMasters->firstItem() + $loop->index }}</td>

                            <td>{{ $item->branch_id }}</td>

                            <td>{{ $item->series }}</td>

                            <td>{{ $item->SeriesName }}</td>

                            <td>
                                <span class="badge {{ $item->status === 'Active' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $item->status }}
                                </span>
                            </td>

                            <td>{{ $item->created_at->format('d M Y') }}</td>

                            <td>
                                <div class="d-flex gap-2">

                                    <a href="{{ route('admin.grpo-series.edit', $item->id) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('admin.grpo-series.destroy', $item->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this series?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                No GRPO Series found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="p-3 grpo-pagination">
            {{ $seriesMasters->onEachSide(1)->links() }}
        </div>

    </div>

</div>

@endsection
