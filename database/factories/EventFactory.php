<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\Venue;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    protected $model = Event::class;
    /**
     * Define the model's default state.
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startDate = fake()->dateTimeBetween('+1 week', '+3 month');
        $endDate = (clone $startDate)->modify('+'.fake()->numberBetween(2, 8).' hours');
        return [
            'venue_id' => Venue::factory(),
            'name' => fake()->sentence(3),
            'description' => fake()->paragraph(3, true),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'capacity' => fake()->numberBetween(50, 500),
            'price' => fake()->randomFloat(2, 0, 500),
            'image' => 'events/default.jpg',
            'status' => fake()->randomElement(['upcoming', 'ongoing', 'completed', 'cancelled']),
            'qr_code' => 'event_' . uniqid(),
        ];
    }
}
