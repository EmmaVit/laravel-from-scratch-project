<?php

use App\IdeaStatus;
use App\Models\Idea;
use App\Models\Step;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('guests are redirected to login when visiting ideas', function () {
    $this->get('/ideas')->assertRedirect('/login');
});

test('authenticated users can view and filter their ideas', function () {
    $user = User::factory()->create();

    Idea::factory()->create([
        'user_id' => $user->id,
        'title' => 'Pending Course Idea',
        'status' => IdeaStatus::Pending,
    ]);

    Idea::factory()->create([
        'user_id' => $user->id,
        'title' => 'Completed Course Idea',
        'status' => IdeaStatus::Completed,
    ]);

    $this->actingAs($user)
        ->get('/ideas?status=completed')
        ->assertOk()
        ->assertSee('Completed Course Idea')
        ->assertDontSee('Pending Course Idea');
});

test('authenticated users can create an idea with steps, links, and a featured image', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $image = UploadedFile::fake()->image('thumbnail.jpg');

    $this->actingAs($user)
        ->post('/ideas', [
            'title' => 'Master Laravel From Scratch',
            'description' => 'Build the final Idea project.',
            'status' => 'in_progress',
            'image' => $image,
            'links' => ['https://laracasts.com', 'https://laravel.com'],
            'steps' => ['Set up migrations', 'Write Pest tests'],
        ])
        ->assertRedirect('/ideas');

    $idea = $user->ideas()->first();

    expect($idea)->not->toBeNull();
    expect($idea->title)->toBe('Master Laravel From Scratch');
    expect($idea->status)->toBe(IdeaStatus::InProgress);
    expect($idea->links)->toBe(['https://laracasts.com', 'https://laravel.com']);
    expect($idea->steps)->toHaveCount(2);
    expect($idea->image_path)->not->toBeNull();

    Storage::disk('public')->assertExists($idea->image_path);
});

test('authenticated users can toggle a step completion state', function () {
    $user = User::factory()->create();
    $idea = Idea::factory()->create(['user_id' => $user->id]);
    $step = Step::factory()->create([
        'idea_id' => $idea->id,
        'description' => 'Research options',
        'completed' => false,
    ]);

    $this->actingAs($user)
        ->patch(route('step.update', $step))
        ->assertRedirect();

    expect($step->fresh()->completed)->toBeTrue();

    $this->actingAs($user)
        ->patch(route('step.update', $step))
        ->assertRedirect();

    expect($step->fresh()->completed)->toBeFalse();
});
