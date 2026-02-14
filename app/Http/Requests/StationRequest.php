<?php

namespace App\Http\Requests;

use App\Enums\StationType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Form Request pour la validation des Stations
 */
class StationRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $isActive = $this->boolean('is_active', true);

        $this->merge([
            // Compat with legacy create/edit form.
            'status' => $this->input('status', $isActive ? 'active' : 'inactive'),
            'start_date' => $this->input('start_date', $this->input('installation_date')),
            'institution_id' => $this->input('institution_id', auth()->user()?->institution_id),
        ]);
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $stationId = $this->route('station')?->id;

        return [
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('stations', 'code')->ignore($stationId),
            ],
            'name' => 'required|string|max:255',
            'name_local' => 'nullable|string|max:255',
            'type' => ['required', Rule::enum(StationType::class)],
            'country_id' => 'required|exists:countries,id',
            'admin_unit_id' => 'nullable|exists:admin_units,id',
            'basin_id' => 'nullable|exists:basins,id',
            'sub_basin_id' => 'nullable|exists:sub_basins,id',
            'river_segment_id' => 'nullable|exists:river_segments,id',
            'institution_id' => 'required|exists:institutions,id',
            'longitude' => 'required|numeric|between:-180,180',
            'latitude' => 'required|numeric|between:-90,90',
            'altitude' => 'nullable|numeric|between:-500,9000',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|string|in:active,inactive,abandoned,unknown',
            'description' => 'nullable|string|max:5000',
            'metadata' => 'nullable|array',
        ];
    }

    public function attributes(): array
    {
        return [
            'code' => 'code station',
            'name' => 'nom',
            'type' => 'type de station',
            'country_id' => 'pays',
            'institution_id' => 'institution',
            'longitude' => 'longitude',
            'latitude' => 'latitude',
            'altitude' => 'altitude',
        ];
    }

    public function messages(): array
    {
        return [
            'code.unique' => 'Ce code est déjà utilisé par une autre station.',
            'longitude.between' => 'La longitude doit être entre -180 et 180.',
            'latitude.between' => 'La latitude doit être entre -90 et 90.',
        ];
    }
}
