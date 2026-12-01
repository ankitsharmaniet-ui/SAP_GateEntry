
@extends('layouts.gate')

@section('content')

<div class="container py-4">

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Add GRPO Series</h5>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.grpo-series.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Branch ID</label>
                    <input type="number" name="branch_id"
                           class="form-control"
                           value="{{ old('branch_id') }}"
                           placeholder="Enter SAP Branch ID" required>
                    @error('branch_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">GRPO Series</label>
                    <input type="number" name="series"
                           class="form-control"
                           value="{{ old('series') }}"
                           placeholder="Enter SAP Series" required>
                    @error('series')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Series Name</label>
                    <input type="text" name="SeriesName"
                           class="form-control"
                           value="{{ old('SeriesName') }}"
                           placeholder="Enter Series Name" required>
                    @error('SeriesName')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="Active" {{ old('status') == 'Active' ? 'selected' : '' }}>Active</option>
                        <option value="Inactive" {{ old('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <button class="btn btn-primary">Save Series</button>

                <a href="{{ route('admin.grpo-series.index') }}"
                   class="btn btn-light">Cancel</a>

            </form>

        </div>
    </div>

</div>

@endsection
