<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ParameterResource;
use App\Models\Parameter;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ParameterController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Parameter::with(['unit']);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'ilike', "%{$request->search}%")
                  ->orWhere('code', 'ilike', "%{$request->search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $parameters = $query->orderBy('name')->get();

        return ParameterResource::collection($parameters);
    }

    public function show(Parameter $parameter): ParameterResource
    {
        $parameter->load(['unit']);

        return new ParameterResource($parameter);
    }
}
