<?php

namespace Database\Factories;

use App\Models\Attendee;
use App\Models\Registration;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Attendee>
 */
class AttendeeFactory extends Factory
{

    protected $model = Attendee::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'registration_id' => Registration::factory(),
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'company' => fake()->company(),
            'job_title' => fake()->jobTitle(),
            'notes' => fake()->optional()->sentence(),
            'badge_number' => 'BADGE-' . fake()->unique()->numberBetween(1000, 9999),
        ];
    }
}
