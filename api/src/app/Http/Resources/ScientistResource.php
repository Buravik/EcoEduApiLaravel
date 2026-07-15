<?php

namespace App\Http\Resources;

use App\Http\Resources\Traits\HasLocalizedTranslations;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ScientistResource extends JsonResource
{
    use HasLocalizedTranslations;

    public bool $withAbout = true;   // по умолчанию about показываем

    public function withoutAbout(): static
    {
        $this->withAbout = false;
        return $this;   // возвращаем себя, чтобы можно было цепочкой
    }
    
    public function toArray(Request $request): array
    {
        $fields = ['name', 'degree'];

        if ($this->withAbout) {
            $fields[] = 'about';
        }

        return array_merge([
            'photo' => $this->photo,
        ], $this->localizeFields($fields, ScientistTranslationResource::class));
    }
}
