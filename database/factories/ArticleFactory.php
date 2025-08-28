<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ArticleFactory extends Factory
{
	public function definition(): array
	{
		return [
			'name' => fake()->words(2, true),
			'quantity' => fake()->numberBetween(1, 50),
			'price' => fake()->randomFloat(2, 5, 500),
		];
	}
} 