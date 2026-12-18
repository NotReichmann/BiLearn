<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait OwnedByUser
{
    /**
     * Seeded content (no creator) is shared with everyone. Anything a user creates
     * is private to them. The scope applies only while someone is logged in, so the
     * seeder and artisan commands still see everything.
     */
    protected static function bootOwnedByUser(): void
    {
        static::addGlobalScope('visible_to_creator', function (Builder $query) {
            if (! auth()->check()) {
                return;
            }

            $column = $query->getModel()->getTable().'.created_by';

            $query->where(fn (Builder $q) => $q->whereNull($column)->orWhere($column, auth()->id()));
        });
    }

    /** Rows with no creator (seeded content) belong to nobody, so nobody can change them. */
    public function isOwnedBy(?int $userId): bool
    {
        return $userId !== null && $this->created_by !== null && (int) $this->created_by === $userId;
    }
}
