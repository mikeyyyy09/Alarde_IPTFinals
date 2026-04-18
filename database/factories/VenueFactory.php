<?php

namespace Database\Factories;

use App\Models\Venue;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Venue>
 */
class VenueFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->company() . ' ' . fake()->randomElement(['Center', 'Hall', 'Convention Center', 'Auditorium']),
            'address' => fake()->streetAddress(),
            'city' => fake()->city(),
            'state' => fake()->state(),
            'zip_code' => fake()->postcode(),
            'capacity' => fake()->numberBetween(50, 1000),
            'facilities' => fake()->randomElement(['Wi-Fi, Parking, Catering', 'Wi-Fi, Parking', 'Parking, Catering', 'Wi-Fi, AV Equipment']),
            'image' => 'venues/default.jpg',
            'latitude' => fake()->latitude(-90, 90),
            'longitude' => fake()->longitude(-180, 180),
        ];
    }
}
