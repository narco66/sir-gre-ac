<?php

namespace App\Http\Requests;

use App\Enums\DataClassification;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Form Request pour la validation des Datasets
 */
class DatasetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // L'autorisation est gérée par le controller
    }

    public function rules(): array
    {
        $datasetId = $this->route('dataset')?->id;

        return [
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('datasets', 'code')->ignore($datasetId),
            ],
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'institution_id' => 'required|exists:institutions,id',
            'classification' => ['required', Rule::enum(DataClassification::class)],
            'license' => 'nullable|string|max:100',
            'access_constraints' => 'nullable|string|max:2000',
            'spatial_coverage' => 'nullable|array',
            'spatial_coverage.*' => 'string|max:10',
            'temporal_coverage_start' => 'nullable|date',
            'temporal_coverage_end' => 'nullable|date|after_or_equal:temporal_coverage_start',
            'update_frequency' => 'nullable|string|in:daily,weekly,monthly,quarterly,yearly,ad_hoc',

            // Métadonnées
            'metadata.producer' => 'nullable|string|max:255',
            'metadata.collection_method' => 'nullable|string|max:2000',
            'metadata.keywords' => 'nullable|array',
            'metadata.keywords.*' => 'string|max:100',
        ];
    }

    public function attributes(): array
    {
        return [
            'code' => 'code du dataset',
            'title' => 'titre',
            'description' => 'description',
            'institution_id' => 'institution',
            'classification' => 'classification',
            'license' => 'licence',
            'temporal_coverage_start' => 'date de début',
            'temporal_coverage_end' => 'date de fin',
            'update_frequency' => 'fréquence de mise à jour',
        ];
    }

    public function messages(): array
    {
        return [
            'code.unique' => 'Ce code est déjà utilisé par un autre dataset.',
            'temporal_coverage_end.after_or_equal' => 'La date de fin doit être postérieure ou égale à la date de début.',
        ];
    }
}
