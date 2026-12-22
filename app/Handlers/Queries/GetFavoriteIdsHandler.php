<?php

namespace App\Handlers\Queries;

use App\Interfaces\QueryHandlerInterface;
use App\Interfaces\QueryInterface;
use App\Queries\GetFavoriteIdsQuery;
use App\Repositories\Contracts\FavoriteRepositoryContract;

final class GetFavoriteIdsHandler implements QueryHandlerInterface
{
    public function __construct(
        private readonly FavoriteRepositoryContract $favorites,
    ) {
        //
    }

    /**
     * @return array<int, int>
     */
    public function handle(QueryInterface $queryInterface): array
    {
        if (! $queryInterface instanceof GetFavoriteIdsQuery) {
            throw new \InvalidArgumentException('Unsupported query: '.$queryInterface::class);
        }

        return $this->favorites->favoriteIdsForUser($queryInterface->userId);
    }
}
