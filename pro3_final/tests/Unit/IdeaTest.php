<?php

use App\IdeaStatus;
use App\Models\Idea;
use App\Models\User;

test('an idea belongs to a user', function () {
    $idea = Idea::factory()->create();

    expect($idea->user)->toBeInstanceOf(User::class);
});

test('an idea defaults to pending status', function () {
    $idea = new Idea;

    expect($idea->status)->toBe(IdeaStatus::Pending);
    expect($idea->status->label())->toBe('Pending');
});

test('an idea can have steps', function () {
    $idea = Idea::factory()->create();

    expect($idea->steps)->toBeEmpty();

    $idea->steps()->create([
        'description' => 'Do the thing',
    ]);

    expect($idea->fresh()->steps)->toHaveCount(1);
    expect($idea->fresh()->steps->first()->completed)->toBeFalse();
});
