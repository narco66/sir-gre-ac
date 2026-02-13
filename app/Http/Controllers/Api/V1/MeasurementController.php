<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\MeasurementResource;
use App\Models\Measurement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class MeasurementController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Measurement::class, 'measurement');
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Measurement::with(['station', 'dataset', 'parameter', 'unit']);

        if ($request->filled('station_id')) {
            $query->where('station_id', $request->station_id);
        }

        if ($request->filled('dataset_id')) {
            $query->where('dataset_id', $request->dataset_id);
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

        if ($request->filled('validation_status')) {
            $query->where('validation_status', $request->validation_status);
        }

        $measurements = $query->latest('measured_at')
            ->paginate($request->per_page ?? 100);

        return MeasurementResource::collection($measurements);
    }

    public function store(Request $request): MeasurementResource
    {
        $validated = $request->validate([
            'station_id' => 'required|exists:stations,id',
            'dataset_id' => 'required|exists:datasets,id',
            'parameter_id' => 'required|exists:parameters,id',
            'unit_id' => 'required|exists:units,id',
            'measured_at' => 'required|date',
            'value' => 'required|numeric',
            'quality_flag' => 'nullable|string|max:10',
            'remarks' => 'nullable|string|max:500',
        ]);

        $validated['validation_status'] = 'draft';

        $measurement = Measurement::create($validated);
        $measurement->load(['station', 'dataset', 'parameter', 'unit']);

        return new MeasurementResource($measurement);
    }

    public function show(Measurement $measurement): MeasurementResource
    {
        $measurement->load(['station', 'dataset', 'parameter', 'unit']);

        return new MeasurementResource($measurement);
    }

    public function update(Request $request, Measurement $measurement): MeasurementResource
    {
        $validated = $request->validate([
            'station_id' => 'sometimes|required|exists:stations,id',
            'dataset_id' => 'sometimes|required|exists:datasets,id',
            'parameter_id' => 'sometimes|required|exists:parameters,id',
            'unit_id' => 'sometimes|required|exists:units,id',
            'measured_at' => 'sometimes|required|date',
            'value' => 'sometimes|required|numeric',
            'quality_flag' => 'nullable|string|max:10',
            'remarks' => 'nullable|string|max:500',
        ]);

        $measurement->update($validated);
        $measurement->load(['station', 'dataset', 'parameter', 'unit']);

        return new MeasurementResource($measurement);
    }

    public function destroy(Measurement $measurement): JsonResponse
    {
        $measurement->delete();

        return response()->json(null, 204);
    }

    public function bulkStore(Request $request): JsonResponse
    {
        $this->authorize('create', Measurement::class);

        $request->validate([
            'measurements' => 'required|array|min:1|max:1000',
            'measurements.*.station_id' => 'required|exists:stations,id',
            'measurements.*.dataset_id' => 'required|exists:datasets,id',
            'measurements.*.parameter_id' => 'required|exists:parameters,id',
            'measurements.*.unit_id' => 'required|exists:units,id',
            'measurements.*.measured_at' => 'required|date',
            'measurements.*.value' => 'required|numeric',
            'measurements.*.quality_flag' => 'nullable|string|max:10',
        ]);

        $created = 0;
        $errors = [];

        DB::beginTransaction();

        try {
            foreach ($request->measurements as $index => $data) {
                try {
                    $data['validation_status'] = 'proposed';
                    Measurement::create($data);
                    $created++;
                } catch (\Exception $e) {
                    $errors[] = [
                        'index' => $index,
                        'message' => $e->getMessage(),
                    ];
                }
            }

            DB::commit();

            return response()->json([
                'created' => $created,
                'errors' => $errors,
            ], $errors ? 207 : 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Erreur lors de l\'insertion en masse.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function validateMeasurement(Request $request, Measurement $measurement): MeasurementResource
    {
        $this->authorize('validate', $measurement);

        $measurement->update([
            'validation_status' => 'validated',
            'validated_at' => now(),
            'validated_by' => auth()->id(),
        ]);

        $measurement->load(['station', 'dataset', 'parameter', 'unit']);

        return new MeasurementResource($measurement);
    }
}
