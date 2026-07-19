<?php

namespace Database\Factories;

use App\Models\Section;
use App\Models\SectionTranslation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Section>
 */
class SectionFactory extends Factory
{
    protected $model = Section::class;
    public function definition(): array
    {
        return [
            'parent_id'  => null,
            'module'     => fake()->unique()->slug(2, false),
            'is_visible' => true,
            'sort_order' => fake()->numberBetween(0, 100),
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Section $section) {
            foreach (['uz', 'ru',  'en'] as $locale) {
                SectionTranslation::factory()->create([
                    'section_id' => $section->id,
                    'locale'     => $locale,
                ]);
            }
        });
    }

    public function withChildren(int $count = 2): static
    {
        return $this->has(Section::factory()->count($count), 'children');
    }
}
