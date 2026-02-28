<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeResource extends JsonResource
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
            'employee_id' => $this->employee_id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'full_name' => $this->full_name,
            'email' => $this->email,
            'age' => $this->age,
            'address' => $this->address,
            'phone' => $this->phone,
            'hire_date' => $this->hire_date?->format('Y-m-d'),
            'position' => $this->position,
            'salary' => $this->salary ? (float) $this->salary : null,
            'status' => $this->status,
            'is_active' => $this->is_active,
            'notes' => $this->notes,
            'department' => DepartmentResource::make($this->whenLoaded('department')),
            'manager' => EmployeeResource::make($this->whenLoaded('manager')),
            'subordinates_count' => $this->whenLoaded('subordinates', fn () => $this->subordinates->count()),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'deleted_at' => $this->deleted_at?->toISOString(),
        ];
    }
}
