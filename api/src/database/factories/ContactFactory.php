<?php

namespace Database\Factories;

use App\Models\Contact;
use App\Models\ContactTranslation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Contact>
 */
class ContactFactory extends Factory
{
    protected  $model = Contact::class;
    public function definition(): array
    {
        return [
            'phone'         => [fake()->phoneNumber(),fake()->phoneNumber()],
            'postindex'     => fake()->numberBetween(100000, 199999),
            'email'         => fake()->unique()->email(),
            'latitude'      => fake()->latitude(),
            'longitude'      => fake()->longitude(),
            'socials'      => [fake()->url(),fake()->url(),fake()->url()],
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Contact $contact) {
            foreach (['uz', 'ru',  'en'] as $locale) {
                ContactTranslation::factory()->create([
                    'contact_id' => $contact->id,
                    'locale'     => $locale,
                ]);
            }
        });
    }
}
