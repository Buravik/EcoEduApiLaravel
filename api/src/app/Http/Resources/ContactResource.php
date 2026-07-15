<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
class ContactResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        $baseData = [
            'phone' => $this->phone,
            'postindex' => $this->postindex,
            'email' => $this->email,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'socials' => $this->socials,
        ];
        if ($request->has('lang') && $request->query('lang') !== '') {
            $lang = $request->query('lang');
            $conditionalData = [
                'address' => $this->translations->firstWhere('locale', $lang)?->address ?? null
            ];
        }
        else {
            $conditionalData = [
                'translations' => ContactTranslationResource::collection($this->translations)
            ];
        }
        return array_merge($baseData, $conditionalData);
    }
}
