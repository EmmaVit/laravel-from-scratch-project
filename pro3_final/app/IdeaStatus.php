<?php

namespace App;

/**
 * IdeaStatus Enum
 *
 * Keeps all valid idea statuses in one place so we don't hardcode
 * strings like 'in_progress' all over our application.
 */
enum IdeaStatus: string
{
    case Pending = 'pending';
    case InProgress = 'in_progress';
    case Completed = 'completed';

    /**
     * Get a human-friendly label for the UI.
     */
    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::InProgress => 'In Progress',
            self::Completed => 'Completed',
        };
    }

    /**
     * Return a simple array of all status string values:
     * ['pending', 'in_progress', 'completed']
     */
    public static function values(): array
    {
        return array_map(
            fn (self $status) => $status->value,
            self::cases()
        );
    }
}
