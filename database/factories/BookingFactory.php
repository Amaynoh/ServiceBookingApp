<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;


class BookingFactory extends Factory
{
    public function definition(): array
    {
        $statuses = ['pending', 'confirmed', 'cancelled'];

        return [
            'service_id' => Service::factory(), 
            'date' => $this->faker->dateTimeBetween('now', '+1 month')->format('Y-m-d'),
            'time' => $this->faker->time('H:i'),
            'status' => $this->faker->randomElement($statuses),
        ];
    }
}
