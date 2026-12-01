
@extends('layouts.gate')

@section('content')

<div class="container py-4">

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <h5 class="fw-bold mb-0">Edit GRPO Series</h5>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.grpo-series.update', $grpoSeries->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Branch ID</label>
                    <input type="number" name="branch_id"
                           class="form-control"
                           value="{{ old('branch_id', $grpoSeries->branch_id) }}"
                           required>
                    @error('branch_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">GRPO Series</label>
                    <input type="number" name="series"
                           class="form-control"
                           value="{{ old('series', $grpoSeries->series) }}"
                           required>
                    @error('series')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Series Name</label>
                    <input type="text" name="SeriesName"
                           class="form-control"
                           value="{{ old('SeriesName', $grpoSeries->SeriesName) }}"
                           placeholder="Enter Series Name"
                           required>
                    @error('SeriesName')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="Active" @selected(old('status', $grpoSeries->status) == 'Active')>
                            Active
                        </option>

                        <option value="Inactive" @selected(old('status', $grpoSeries->status) == 'Inactive')>
                            Inactive
                        </option>
                    </select>
                </div>

                <button class="btn btn-primary">Update Series</button>

                <a href="{{ route('admin.grpo-series.index') }}"
                   class="btn btn-light">Cancel</a>

            </form>

        </div>
    </div>

</div>

@endsection
