<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Traits\HasLocalizedTranslations;
class CategoryResource extends JsonResource
{
    use HasLocalizedTranslations;
    public function toArray(Request $request): array
    {
        return array_merge([
            'id' => $this->id,
            'section_id' => $this->section_id,
            'photo' => $this->photo,
        ], $this->localizeFields(['name'], CategoryTranslationResource::class));
    }
}
