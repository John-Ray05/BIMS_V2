<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStaffRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'full_name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'job_description' => 'required|string|max:255',
            'date_hired' => 'required|date',
        ];
    }

    public function messages()
    {
        return [
            'full_name.required' => 'The full name field is required.',
            'position.required' => 'The position field is required.',
            'job_description.required' => 'The description field is required',
            'date_hired.required' => 'The date field is required.',
        ];
    }
}
