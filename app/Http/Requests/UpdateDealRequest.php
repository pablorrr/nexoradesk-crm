<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\PreparesNullableFields;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDealRequest extends FormRequest
{
    use PreparesNullableFields;

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return list<string>
     */
    protected function nullableFields(): array
    {
        return [
            'contact_id',
            'company_id',
            'expected_close_date',
            'actual_close_date',
            'description',
            'notes',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'contact_id' => ['sometimes', 'nullable', 'integer', 'exists:contacts,id'],
            'company_id' => ['sometimes', 'nullable', 'integer', 'exists:companies,id'],
            'deal_stage_id' => ['sometimes', 'nullable', 'integer', 'exists:deal_stages,id'],
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'value' => ['sometimes', 'required', 'numeric', 'min:0', 'max:999999999999.99'],
            'currency' => ['sometimes', 'nullable', 'string', 'size:3', Rule::in(['USD', 'EUR', 'PLN', 'GBP'])],
            'probability' => ['sometimes', 'nullable', 'integer', 'min:0', 'max:100'],
            'expected_close_date' => ['sometimes', 'nullable', 'date'],
            'actual_close_date' => ['sometimes', 'nullable', 'date'],
            'description' => ['sometimes', 'nullable', 'string', 'max:65535'],
            'notes' => ['sometimes', 'nullable', 'string', 'max:65535'],
            'is_won' => ['sometimes', 'boolean'],
            'is_lost' => ['sometimes', 'boolean'],
        ];
    }
}
