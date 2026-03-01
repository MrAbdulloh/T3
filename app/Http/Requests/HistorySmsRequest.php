<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HistorySmsRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'api_key'   => ['required', 'string'],
            'status'    => ['nullable', 'in:pending,sent,delivered,failed'],
            'phone'     => ['nullable', 'regex:/^\+998[0-9]{9}$/'],
            'date_from' => ['nullable', 'date'],
            'date_to'   => ['nullable', 'date', 'after_or_equal:date_from'],
            'per_page'  => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }
}
