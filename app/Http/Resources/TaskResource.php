<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'user_id' => $this->user_id,
            'created_by' => $this->created_by,

            'company_id' => $this->company_id,
            'contact_id' => $this->contact_id,
            'deal_id' => $this->deal_id,

            'title' => $this->title,
            'description' => $this->description,

            'status' => $this->status,
            'priority' => $this->priority,

            'due_date' => $this->due_date?->toISOString(),
            'completed_at' => $this->completed_at?->toISOString(),

            'company' => $this->whenLoaded('company', function () {
                return $this->company ? [
                    'id' => $this->company->id,
                    'name' => $this->company->name,
                ] : null;
            }),

            'contact' => $this->whenLoaded('contact', function () {
                return $this->contact ? [
                    'id' => $this->contact->id,
                    'name' => $this->contact->name,
                ] : null;
            }),

            'deal' => $this->whenLoaded('deal', function () {
                return $this->deal ? [
                    'id' => $this->deal->id,
                    'name' => $this->deal->name,
                ] : null;
            }),

            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'deleted_at' => $this->deleted_at?->toISOString(),
        ];
    }
}
