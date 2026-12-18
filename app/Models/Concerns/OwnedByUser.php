<?php

namespace App\Models\Concerns;

trait OwnedByUser
{
    /** Rows with no creator (seeded content) belong to nobody, so nobody can change them. */
    public function isOwnedBy(?int $userId): bool
    {
        return $userId !== null && $this->created_by !== null && (int) $this->created_by === $userId;
    }
}
