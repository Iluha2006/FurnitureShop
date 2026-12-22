<?php

namespace App\Repositories\Contracts;

use App\Models\Favorite;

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
}
