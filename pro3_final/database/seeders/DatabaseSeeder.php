<?php

namespace Database\Seeders;

use App\IdeaStatus;
use App\Models\Idea;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with a demo user and sample ideas.
     */
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
        ]);

        // 1. In Progress Idea
        $idea1 = Idea::factory()->create([
            'user_id' => $user->id,
            'title' => 'Build the Idea Tracker App from Scratch',
            'description' => 'Create a clean, beginner-friendly Laravel application with authentication, status filtering, actionable steps, external links, and Alpine.js modals.',
            'status' => IdeaStatus::InProgress,
            'links' => [
                'https://laravel.com/docs',
                'https://laracasts.com',
            ],
        ]);

        $idea1->steps()->createMany([
            ['description' => 'Set up database migrations for ideas and steps', 'completed' => true],
            ['description' => 'Build authentication (Register, Login, Logout)', 'completed' => true],
            ['description' => 'Add status filter pills and card grid', 'completed' => false],
            ['description' => 'Create Alpine.js modal for adding and editing ideas', 'completed' => false],
        ]);

        // 2. Pending Idea
        $idea2 = Idea::factory()->create([
            'user_id' => $user->id,
            'title' => 'Learn Pest Testing in Laravel',
            'description' => 'Write expressive unit and feature tests for models, relationships, and authentication flows.',
            'status' => IdeaStatus::Pending,
            'links' => [
                'https://pestphp.com',
            ],
        ]);

        $idea2->steps()->createMany([
            ['description' => 'Test Idea belongs to User relationship', 'completed' => false],
            ['description' => 'Test Idea has many Steps relationship', 'completed' => false],
        ]);

        // 3. Completed Idea
        $idea3 = Idea::factory()->create([
            'user_id' => $user->id,
            'title' => 'Configure Tailwind CSS v4 Dark Theme',
            'description' => 'Set up custom CSS theme variables for background, card, border, and emerald primary accents.',
            'status' => IdeaStatus::Completed,
            'links' => [
                'https://tailwindcss.com',
            ],
        ]);

        $idea3->steps()->createMany([
            ['description' => 'Define @theme color variables in app.css', 'completed' => true],
            ['description' => 'Create reusable button and form component styles', 'completed' => true],
        ]);
    }
}
