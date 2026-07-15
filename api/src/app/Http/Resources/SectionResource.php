<?php

namespace App\Http\Resources;

use App\Http\Resources\Traits\HasLocalizedTranslations;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SectionResource extends JsonResource
{
    use HasLocalizedTranslations;
    public function toArray(Request $request): array
    {
        return array_merge([
            'photo' => $this->photo,
            'children' => SectionResource::collection($this->whenLoaded('children'))
        ], $this->localizeFields(['title'], SectionTranslationResource::class));
    }
}
