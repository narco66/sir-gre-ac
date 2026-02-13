<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\CountryResource;
use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CountryController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Country::withCount(['stations', 'basins']);

        if ($request->filled('search')) {
            $query->where('name', 'ilike', "%{$request->search}%");
        }

        if ($request->boolean('ceeac_only')) {
            $query->where('is_ceeac_member', true);
        }

        $countries = $query->orderBy('name')->get();

        return CountryResource::collection($countries);
    }

    public function show(Country $country): CountryResource
    {
        $country->loadCount(['stations', 'basins', 'institutions']);

        return new CountryResource($country);
    }
}
