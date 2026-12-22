<?php

namespace App\Repositories;

use App\Models\Favorite;
use App\Repositories\Contracts\FavoriteRepositoryContract;
use Illuminate\Database\Eloquent\Collection;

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

    public function forUser(int $userId): Collection
    {
        return $this->query()
            ->where('user_id', $userId)
            ->with(['furniture.images', 'furniture.manufacturer'])
            ->latest()
            ->get();
    }

    public function remove(int $userId, int $furnitureId): bool
    {
        return (bool) $this->query()
            ->where('user_id', $userId)
            ->where('furniture_id', $furnitureId)
            ->delete();
    }

    public function isFavorite(int $userId, int $furnitureId): bool
    {
        return $this->query()
            ->where('user_id', $userId)
            ->where('furniture_id', $furnitureId)
            ->exists();
    }

    public function favoriteIdsForUser(int $userId): array
    {
        return $this->query()
            ->where('user_id', $userId)
            ->pluck('furniture_id')
            ->map(fn (mixed $id): int => (int) $id)
            ->all();
    }
}
