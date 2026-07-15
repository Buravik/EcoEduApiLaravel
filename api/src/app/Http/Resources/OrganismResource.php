<?php

namespace App\Http\Resources;

use App\Http\Resources\Traits\HasLocalizedTranslations;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
class OrganismResource extends JsonResource
{
    use HasLocalizedTranslations;
    public function toArray(Request $request): array
    {
        return array_merge([
            'category_id' => $this->category_id,
            'photo' => $this->photo,
            'criterion_id' => $this->criterion_id,
        ], $this->localizeFields(['name','text'], OrganismTranslationResource::class));
    }
}
