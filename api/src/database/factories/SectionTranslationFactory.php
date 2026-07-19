<?php

namespace Database\Factories;

use App\Models\Section;
use App\Models\SectionTranslation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SectionTranslation>
 */
class SectionTranslationFactory extends Factory
{
    protected $model = SectionTranslation::class;
    public function definition(): array
    {
        return [
            'section_id' => Section::factory(),
            'locale'     => fake()->randomElement(['ru', 'uz', 'en']),
            'title'      => fake()->sentence(3),
            'text'       => fake()->paragraphs(3, true),
        ];
    }
}
