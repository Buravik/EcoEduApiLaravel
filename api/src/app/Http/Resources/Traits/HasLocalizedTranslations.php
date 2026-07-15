<?php

namespace App\Http\Resources\Traits;

trait HasLocalizedTranslations
{
    public function localize($field)   // ← вот тут $field появляется
    {
        // внутри метода $field уже доступен
        return $this->translations->firstWhere('locale', request()->query('lang'))?->getAttribute($field) ?? null;
    }

    public function localizeFields(array $fields, string $translationResource): array
    {
        $lang = request()->query('lang');
        if ($lang !== null && $lang !== '') {
            $translation =  $this->translations->firstWhere('locale', $lang);
            $result = [];
            foreach ($fields as $field) {
                $result[$field] = $translation?->getAttribute($field) ?? null;
            }
            return $result;
        }

        return [
            'translations' => $translationResource::collection($this->translations),
        ];
    }
}
