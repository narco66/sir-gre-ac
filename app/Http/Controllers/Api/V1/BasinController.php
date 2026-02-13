<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\BasinResource;
use App\Models\Basin;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class BasinController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Basin::with(['countries'])
            ->withCount('stations');

        if ($request->filled('search')) {
            $query->where('name', 'ilike', "%{$request->search}%");
        }

        if ($request->filled('country_id')) {
            $query->whereHas('countries', fn($q) => $q->where('countries.id', $request->country_id));
        }

        $basins = $query->orderBy('name')->get();

        return BasinResource::collection($basins);
    }

    public function show(Basin $basin): BasinResource
    {
        $basin->load(['countries']);
        $basin->loadCount(['stations']);

        return new BasinResource($basin);
    }
}
