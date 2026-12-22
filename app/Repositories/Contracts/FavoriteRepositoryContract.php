<?php

namespace App\Repositories\Contracts;

use App\Models\Favorite;
use Illuminate\Database\Eloquent\Collection;

/**
 * @extends Repository<Favorite>
 */
interface FavoriteRepositoryContract extends Repository
{
    /**
     * Favourite the furniture for the user, doing nothing when the link
     * already exists.
     */
    public function add(int $userId, int $furnitureId): Favorite;

    /**
     * @return Collection<int, Favorite>
     */
    public function forUser(int $userId): Collection;

    public function remove(int $userId, int $furnitureId): bool;

    public function isFavorite(int $userId, int $furnitureId): bool;

    /**
     * @return array<int, int>
     */
    public function favoriteIdsForUser(int $userId): array;
}
