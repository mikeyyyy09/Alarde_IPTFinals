<?php

namespace Database\Factories;

use App\Models\Registration;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class RegistrationFactory extends Factory
{
    protected $model = Registration::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'event_id' => Event::factory(),
            'status' => fake()->randomElement(['pending', 'confirmed', 'cancelled', 'checked_in', 'checked_out']),
            'check_in_time' => fake()->optional()->dateTimeBetween('-1 month', '+1 month'),
            'check_out_time' => fake()->optional()->dateTimeBetween('-1 month', '+1 month'),
            'payment_status' => fake()->randomElement(['unpaid', 'paid', 'refunded']),
            'payment_method' => fake()->randomElement(['credit_card', 'paypal', 'bank_transfer', null]),
        ];
    }
}
