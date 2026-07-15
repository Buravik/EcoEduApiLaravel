<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
class LanguageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $baseData = [
            'code' => $this->code,
        ];
        if ($request->has('lang') && $request->query('lang') !== '') {
            $lang = $request->query('lang');
            $conditionalData = [
                'name' => $this->translations->firstWhere('locale', $lang)?->name ?? null
            ];
        }
        else {
            $conditionalData = [
                'translations' => LanguageTranslationResource::collection($this->translations)
            ];
        }
        return array_merge($baseData, $conditionalData);
    }
}
