<?php

namespace App\Models;

use App\IdeaStatus;
use Database\Factories\IdeaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Idea extends Model
{
    /** @use HasFactory<IdeaFactory> */
    use HasFactory;

    /**
     * Allow mass assignment on our attributes.
     */
    protected $guarded = [];

    /**
     * Default attribute values when creating a new Idea in PHP.
     */
    protected $attributes = [
        'status' => IdeaStatus::Pending->value,
        'links' => '[]',
    ];

    /**
     * Automatically convert database columns into helpful PHP types.
     */
    protected function casts(): array
    {
        return [
            'links' => 'array',
            'status' => IdeaStatus::class,
        ];
    }

    /**
     * Each idea belongs to one User.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Each idea can have many Steps (to-do tasks).
     */
    public function steps(): HasMany
    {
        return $this->hasMany(Step::class);
    }

    /**
     * Calculate how many ideas the user has in each status.
     * Returned as a Collection so we can call $statusCounts->get('pending') in Blade.
     */
    public static function statusCounts(User $user): Collection
    {
        return collect([
            'all' => $user->ideas()->count(),
            'pending' => $user->ideas()->where('status', IdeaStatus::Pending->value)->count(),
            'in_progress' => $user->ideas()->where('status', IdeaStatus::InProgress->value)->count(),
            'completed' => $user->ideas()->where('status', IdeaStatus::Completed->value)->count(),
        ]);
    }
}
