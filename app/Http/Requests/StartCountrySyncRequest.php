<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StartCountrySyncRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('sync.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'confirm' => ['nullable', 'boolean'],
        ];
    }
}
