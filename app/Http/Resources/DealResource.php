<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DealResource extends JsonResource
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
            'contact_id' => $this->contact_id,
            'company_id' => $this->company_id,
            'deal_stage_id' => $this->deal_stage_id,
            'name' => $this->name,
            'value' => (float) $this->value,
            'currency' => $this->currency,
            'probability' => $this->probability,
            'expected_close_date' => $this->expected_close_date,
            'actual_close_date' => $this->actual_close_date,
            'description' => $this->description,
            'notes' => $this->notes,
            'is_won' => $this->is_won,
            'is_lost' => $this->is_lost,
            'contact' => ContactResource::make($this->whenLoaded('contact')),
            'company' => CompanyResource::make($this->whenLoaded('company')),
            'stage' => DealStageResource::make($this->whenLoaded('stage')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'deleted_at' => $this->deleted_at,
        ];
    }
}
