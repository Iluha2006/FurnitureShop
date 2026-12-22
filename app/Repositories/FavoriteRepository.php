<?php

namespace App\Repositories;

use App\Models\Favorite;
use App\Repositories\Contracts\FavoriteRepositoryContract;

/**
 * @extends BaseRepository<Favorite>
 */
class FavoriteRepository extends BaseRepository implements FavoriteRepositoryContract
{
    public function __construct(Favorite $favorite)
    {
        parent::__construct($favorite);
    }

    public function add(int $userId, int $furnitureId): Favorite
    {
        return $this->query()->firstOrCreate([
            'user_id' => $userId,
            'furniture_id' => $furnitureId,
        ]);
    }
}
