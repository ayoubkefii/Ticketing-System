<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
	public function run(): void
	{
		// Admin
		User::factory()->admin()->create([
			'name' => 'Admin',
			'email' => 'admin@example.com',
			'password' => 'password',
		]);

		// Agents
		User::factory()->agent()->create([
			'name' => 'Agent One',
			'email' => 'agent1@example.com',
			'password' => 'password',
		]);
		User::factory()->agent()->create([
			'name' => 'Agent Two',
			'email' => 'agent2@example.com',
			'password' => 'password',
		]);

		// Demandeurs
		User::factory()->create([
			'name' => 'Client One',
			'email' => 'client1@example.com',
			'password' => 'password',
		]);
		User::factory()->create([
			'name' => 'Client Two',
			'email' => 'client2@example.com',
			'password' => 'password',
		]);
		User::factory()->create([
			'name' => 'Client Three',
			'email' => 'client3@example.com',
			'password' => 'password',
		]);

		// Articles
		Article::factory()->count(5)->create();
	}
} 