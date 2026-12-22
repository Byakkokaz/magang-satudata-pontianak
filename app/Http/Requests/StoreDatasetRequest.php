<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDatasetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'theme_id' => ['required', 'exists:themes,id'],
            'opd_id' => ['required', 'exists:opds,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'unit' => ['required', 'string', 'max:100'],
            'data_custodian' => ['nullable', 'string', 'max:255'],
            'update_frequency' => ['nullable', 'string', 'max:100'],
            'coverage' => ['nullable', 'string', 'max:100'],
            'release_year' => ['required', 'integer', 'digits:4'],
            'values' => ['required_without:file', 'array', 'min:1'],
            'values.*.label' => ['required_with:values', 'string', 'max:255'],
            'values.*.year' => ['required_with:values', 'integer', 'digits:4'],
            'values.*.value' => ['required_with:values', 'numeric'],
            'file' => ['required_without:values', 'file', 'mimes:csv,txt', 'max:2048'],
        ];
    }
}

