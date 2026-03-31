<?php

namespace App\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Formation */
class FormationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'category' => new CategoryResource($this->whenLoaded('category')),
            'title_fr' => $this->title_fr,
            'title_en' => $this->title_en,
            'short_description_fr' => $this->short_description_fr,
            'short_description_en' => $this->short_description_en,
            'description_fr' => $this->description_fr,
            'description_en' => $this->description_en,
            'image_url' => $this->imageUrl(),
            'price' => $this->price,
            'duration' => $this->duration,
            'level' => $this->level,
            'status' => $this->status,
            'published_at' => $this->published_at?->toISOString(),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
