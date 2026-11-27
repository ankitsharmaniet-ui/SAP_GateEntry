@extends('layouts.gate')

@section('content')

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">GRPO Series Master</h4>
            <p class="text-muted mb-0">Manage branch-wise SAP GRPO series</p>
        </div>

        <a href="{{ route('admin.grpo-series.create') }}"
           class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Add New Series
        </a>
    </div>



    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Branch ID</th>
                        <th>GRPO Series</th>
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

                            <td>
                                <span class="badge {{ $item->status === 'Active' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $item->status }}
                                </span>
                            </td>

                            <td>{{ $item->created_at->format('d M Y') }}</td>

                            <td>
                                <a href="{{ route('admin.grpo-series.edit', $item->id) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('admin.grpo-series.destroy', $item->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this series?')">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                No GRPO Series found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3">
            {{ $seriesMasters->links() }}
        </div>
    </div>

</div>

@endsection
