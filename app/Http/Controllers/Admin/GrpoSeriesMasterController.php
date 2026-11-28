<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\GrpoSeriesMaster;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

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

    public function sync()
    {
        try {

            $url = config('services.sap.series_url');

            $response = Http::timeout(60)
                ->acceptJson()
                ->get($url);

            if (!$response->successful()) {
                throw new \Exception(
                    'Series API Error: ' . $response->body()
                );
            }

            $data = $response->json();

            // API response normalization
            $seriesData = $data['data']
                ?? $data['value']
                ?? $data;

            if (!is_array($seriesData)) {
                throw new \Exception('Invalid Series API response.');
            }

            DB::transaction(function () use ($seriesData) {

                foreach ($seriesData as $item) {

                    DB::table('grpo_series_masters')->updateOrInsert(
                        [
                            'branch_id' => $item['BPLId'],
                            'series' => $item['Series'],
                        ],
                        [
                            'SeriesName' => $item['SeriesName'] ?? null,
                            'status' => $item['status'] ?? 'Active',
                            'updated_at' => now(),
                            'created_at' => now(),
                        ]
                    );

                }

            });

            return redirect()
                ->route('admin.grpo-series.index')
                ->with('success', 'GRPO Series synced successfully.');

        } catch (\Throwable $e) {

            report($e);

            return redirect()
                ->route('admin.grpo-series.index')
                ->with('error', 'Series Sync Failed: ' . $e->getMessage());
        }
    }
}
