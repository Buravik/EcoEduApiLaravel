<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Traits\HasLocalizedTranslations;
class PhotoResource extends JsonResource
{
    use HasLocalizedTranslations;
    public function toArray(Request $request): array
    {
        return array_merge([
            'photo' => $this->photo,
            'author' => new AuthorResource($this->whenLoaded('author')),
        ], $this->localizeFields(['caption'], PhotoTranslationResource::class));
    }
}
