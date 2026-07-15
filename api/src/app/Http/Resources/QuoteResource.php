<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Traits\HasLocalizedTranslations;
use App\Models\Scientist;
class QuoteResource extends JsonResource
{
    use HasLocalizedTranslations;
    public function toArray(Request $request): array
    {
        return array_merge([
            'scientist' => $this->whenLoaded('scientist', function () {
                return (new ScientistResource($this->scientist))->withoutAbout
                ();
            })
        ], $this->localizeFields(['quote'], QuoteTranslationResource::class));
    }
}
