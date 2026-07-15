<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Traits\HasLocalizedTranslations;
class CriterionResource extends JsonResource
{
    use HasLocalizedTranslations;
    public function toArray(Request $request): array
    {
        return array_merge([
            'code' => $this->code,
        ], $this->localizeFields(['name'], CriterionTranslationResource::class));
    }
}
