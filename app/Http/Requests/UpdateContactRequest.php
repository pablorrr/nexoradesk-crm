<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\PreparesNullableFields;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateContactRequest extends FormRequest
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
            'company_id',
            'phone',
            'mobile',
            'job_title',
            'address',
            'city',
            'state',
            'country',
            'postal_code',
            'notes',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $contactId = $this->route('contact');

        return [
            'company_id' => ['sometimes', 'nullable', 'integer', 'exists:companies,id'],
            'first_name' => ['sometimes', 'required', 'string', 'max:255'],
            'last_name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => [
                'sometimes',
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('contacts', 'email')->ignore($contactId),
            ],
            'phone' => ['sometimes', 'nullable', 'string', 'max:255'],
            'mobile' => ['sometimes', 'nullable', 'string', 'max:255'],
            'job_title' => ['sometimes', 'nullable', 'string', 'max:255'],
            'address' => ['sometimes', 'nullable', 'string', 'max:65535'],
            'city' => ['sometimes', 'nullable', 'string', 'max:255'],
            'state' => ['sometimes', 'nullable', 'string', 'max:255'],
            'country' => ['sometimes', 'nullable', 'string', 'max:255'],
            'postal_code' => ['sometimes', 'nullable', 'string', 'max:255'],
            'notes' => ['sometimes', 'nullable', 'string', 'max:65535'],
        ];
    }
}
