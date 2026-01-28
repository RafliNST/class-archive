<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {        
        return [
            'nim' => $this->nim,
            'full_name' => $this->full_name,
            'birth_date' => $this->birth_date,
            'token' => $this->token,
        ];
    }
}
