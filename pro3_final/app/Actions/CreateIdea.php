<?php

namespace App\Actions;

use App\Models\Idea;
use App\Models\User;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

/**
 * CreateIdea Action Class
 *
 * Encapsulates all the steps required to create a new Idea:
 * 1. Storing the uploaded featured image (if provided)
 * 2. Creating the Idea record in the database
 * 3. Creating any associated actionable steps
 *
 * Wrapped in a database transaction so everything succeeds or rolls back together.
 */
class CreateIdea
{
    public function __construct(
        #[CurrentUser] protected User $user
    ) {}

    /**
     * Handle creating a new idea for the current user.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function handle(array $attributes): Idea
    {
        return DB::transaction(function () use ($attributes) {
            // 1. Prepare the core fields for the ideas table
            $data = collect($attributes)->only([
                'title',
                'description',
                'status',
                'links',
            ])->toArray();

            // Clean out any empty links if present
            $data['links'] = array_values(array_filter($data['links'] ?? []));

            // 2. If a featured image was uploaded, store it in storage/app/public/ideas
            if (($attributes['image'] ?? false) instanceof UploadedFile) {
                $data['image_path'] = $attributes['image']->store('ideas', 'public');
            }

            // 3. Create the Idea belonging to the authenticated user
            $idea = $this->user->ideas()->create($data);

            // 4. Format and insert any actionable steps into the steps table
            $steps = collect($attributes['steps'] ?? [])
                ->filter()
                ->map(fn (string $step) => ['description' => $step]);

            if ($steps->isNotEmpty()) {
                $idea->steps()->createMany($steps);
            }

            return $idea;
        });
    }
}
