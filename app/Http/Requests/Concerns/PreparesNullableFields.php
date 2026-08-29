<?php

namespace App\Http\Requests\Concerns;

/**
 * Converts empty strings to NULL for selected nullable fields
 * before Laravel performs request validation.
 *
 * This is useful for optional form fields. For example, an empty
 * value such as "" for "company_id" will be converted to null,
 * allowing validation rules such as "nullable|integer" to work
 * with a proper NULL value.
 *
 * Only fields returned by nullableFields() are affected.
 */
trait PreparesNullableFields
{
    protected function prepareForValidation(): void
    {
        $merge = [];

        foreach ($this->nullableFields() as $field) {
            if ($this->has($field) && $this->input($field) === '') {
                $merge[$field] = null;
            }
        }

        if ($merge !== []) {
            $this->merge($merge);
        }
    }

    /**
     * Returns the list of fields for which an empty string
     * should be converted to NULL before validation.
     *
     * @return list<string>
     */
    protected function nullableFields(): array
    {
        return [];
    }
}
