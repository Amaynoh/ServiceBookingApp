<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ServiceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => ucfirst($this->faker->words(3, true)), 
            'description' => $this->faker->paragraph(3),
            'duration' => $this->faker->numberBetween(30, 180), 
            'price' => $this->faker->randomFloat(2, 25, 500),  
            'image' => $this->faker->imageUrl(640, 480, 'services', true, 'Service'),
        ];
    }
}

