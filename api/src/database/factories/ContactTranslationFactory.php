<?php

namespace Database\Factories;

use App\Models\Contact;
use App\Models\ContactTranslation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ContactTranslation>
 */
class ContactTranslationFactory extends Factory
{
    protected $model = ContactTranslation::class;
    public function definition(): array
    {
        return [
            'contact_id' => Contact::factory(),
            'locale'     => fake()->randomElement(['uz', 'ru', 'en']),
            'address'      => fake()->address(),
        ];
    }
}
