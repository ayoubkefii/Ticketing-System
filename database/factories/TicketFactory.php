<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketFactory extends Factory
{
	protected $model = Ticket::class;

	public function definition(): array
	{
		return [
			'title' => fake()->sentence(6),
			'description' => fake()->paragraph(),
			'status' => 'pending',
			'user_id' => User::factory(),
			'article_id' => rand(0,1) ? Article::factory() : null,
		];
	}
} 