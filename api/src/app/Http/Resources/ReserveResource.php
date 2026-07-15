<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Traits\HasLocalizedTranslations;
class ReserveResource extends JsonResource
{
    use HasLocalizedTranslations;
    public function toArray(Request $request): array
    {
        return array_merge([
            'id' => $this->id,
            'photo' => $this->photo,
            'founded_year' => $this->founded_year,
            'total_area' => $this->total_area,
            'plants' => $this->plants,
            'plants_redbook' => $this->plants_redbook,
            'animals' => $this->animals,
            'animals_redbook' => $this->animals_redbook,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'type' => $this->type
        ], $this->localizeFields(['name'], ReserveTranslationResource::class));
    }
}
