<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\DatasetResource;
use App\Http\Resources\MeasurementResource;
use App\Http\Resources\StationResource;
use App\Http\Resources\QualityIssueResource;
use App\Models\Dataset;
use App\Services\WorkflowService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class DatasetController extends Controller
{
    public function __construct(
        protected WorkflowService $workflowService
    ) {
        $this->authorizeResource(Dataset::class, 'dataset');
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Dataset::with(['institution'])
            ->withCount(['measurements', 'stations']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'ilike', "%{$search}%")
                  ->orWhere('code', 'ilike', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('classification')) {
            $query->where('classification', $request->classification);
        }

        if ($request->filled('institution_id')) {
            $query->where('institution_id', $request->institution_id);
        }

        $datasets = $query->latest()->paginate($request->per_page ?? 20);

        return DatasetResource::collection($datasets);
    }

    public function store(Request $request): DatasetResource
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:datasets',
            'description' => 'nullable|string',
            'institution_id' => 'required|exists:institutions,id',
            'classification' => 'required|in:public,shared,sensitive,restricted',
            'license' => 'nullable|string|max:100',
            'access_constraints' => 'nullable|string',
            'temporal_coverage_start' => 'nullable|date',
            'temporal_coverage_end' => 'nullable|date|after_or_equal:temporal_coverage_start',
            'spatial_coverage' => 'nullable|array',
        ]);

        $validated['status'] = 'draft';

        $dataset = Dataset::create($validated);
        $dataset->load(['institution']);

        return new DatasetResource($dataset);
    }

    public function show(Dataset $dataset): DatasetResource
    {
        $dataset->load(['institution']);
        $dataset->loadCount(['measurements', 'stations']);

        return new DatasetResource($dataset);
    }

    public function update(Request $request, Dataset $dataset): DatasetResource
    {
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'code' => 'sometimes|required|string|max:50|unique:datasets,code,' . $dataset->id,
            'description' => 'nullable|string',
            'institution_id' => 'sometimes|required|exists:institutions,id',
            'classification' => 'sometimes|required|in:public,shared,sensitive,restricted',
            'license' => 'nullable|string|max:100',
            'access_constraints' => 'nullable|string',
            'temporal_coverage_start' => 'nullable|date',
            'temporal_coverage_end' => 'nullable|date|after_or_equal:temporal_coverage_start',
            'spatial_coverage' => 'nullable|array',
        ]);

        $dataset->update($validated);
        $dataset->load(['institution']);

        return new DatasetResource($dataset);
    }

    public function destroy(Dataset $dataset): JsonResponse
    {
        $dataset->delete();

        return response()->json(null, 204);
    }

    public function measurements(Dataset $dataset, Request $request): AnonymousResourceCollection
    {
        $this->authorize('view', $dataset);

        $query = $dataset->measurements()
            ->with(['station', 'parameter', 'unit']);

        if ($request->filled('station_id')) {
            $query->where('station_id', $request->station_id);
        }

        if ($request->filled('parameter_id')) {
            $query->where('parameter_id', $request->parameter_id);
        }

        if ($request->filled('from')) {
            $query->where('measured_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->where('measured_at', '<=', $request->to);
        }

        $measurements = $query->latest('measured_at')
            ->paginate($request->per_page ?? 100);

        return MeasurementResource::collection($measurements);
    }

    public function stations(Dataset $dataset): AnonymousResourceCollection
    {
        $this->authorize('view', $dataset);

        $stations = $dataset->stations()
            ->with(['country', 'basin'])
            ->withCount('measurements')
            ->get();

        return StationResource::collection($stations);
    }

    public function quality(Dataset $dataset): JsonResponse
    {
        $this->authorize('view', $dataset);

        $issues = $dataset->qualityIssues()
            ->with('rule')
            ->orderBy('severity')
            ->get();

        return response()->json([
            'score' => $dataset->quality_score,
            'checked_at' => $dataset->quality_assessed_at?->toIso8601String(),
            'issues' => QualityIssueResource::collection($issues),
        ]);
    }

    public function submit(Dataset $dataset): DatasetResource
    {
        $this->authorize('submit', $dataset);

        $this->workflowService->submit($dataset, auth()->user());
        $dataset->refresh();

        return new DatasetResource($dataset);
    }

    public function validateDataset(Request $request, Dataset $dataset): DatasetResource
    {
        $this->authorize('validate', $dataset);

        $request->validate([
            'comment' => 'nullable|string|max:1000',
        ]);

        $this->workflowService->validate($dataset, auth()->user(), $request->comment);
        $dataset->refresh();

        return new DatasetResource($dataset);
    }

    public function publish(Request $request, Dataset $dataset): DatasetResource
    {
        $this->authorize('publish', $dataset);

        $request->validate([
            'comment' => 'nullable|string|max:1000',
        ]);

        $this->workflowService->publish($dataset, auth()->user(), $request->comment);
        $dataset->refresh();

        return new DatasetResource($dataset);
    }
}
