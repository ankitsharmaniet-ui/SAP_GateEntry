<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GrpoSeriesMaster;
use Illuminate\Validation\Rule;

class GrpoSeriesMasterController extends Controller
{
      public function index()
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $seriesMasters = GrpoSeriesMaster::latest()->paginate(10);

        return view('admin.grpo-series.index', compact('seriesMasters'));
    }

    public function create()
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        return view('admin.grpo-series.create');
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $validated = $request->validate([
            'branch_id' => ['required', 'integer', 'min:1'],
            'series' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('grpo_series_masters')
                    ->where('branch_id', $request->branch_id),
            ],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
        ]);

        GrpoSeriesMaster::create($validated);

        return redirect()
            ->route('admin.grpo-series.index')
            ->with('success', 'GRPO Series created successfully.');
    }

    public function edit(GrpoSeriesMaster $grpoSeries)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        return view('admin.grpo-series.edit', compact('grpoSeries'));
    }

    public function update(Request $request, GrpoSeriesMaster $grpoSeries)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $validated = $request->validate([
            'branch_id' => ['required', 'integer', 'min:1'],
            'series' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('grpo_series_masters')
                    ->where('branch_id', $request->branch_id)
                    ->ignore($grpoSeries->id),
            ],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
        ]);

        $grpoSeries->update($validated);

        return redirect()
            ->route('admin.grpo-series.index')
            ->with('success', 'GRPO Series updated successfully.');
    }

    public function destroy(GrpoSeriesMaster $grpoSeries)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        $grpoSeries->delete();

        return redirect()
            ->route('admin.grpo-series.index')
            ->with('success', 'GRPO Series deleted successfully.');
    }
}
