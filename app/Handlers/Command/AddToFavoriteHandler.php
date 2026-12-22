<?php

namespace App\Handlers\Command;

use App\Command\AddToFavoriteCommand;
use App\Interfaces\CommandHandlerInterface;
use App\Interfaces\CommandInterface;
use App\Repositories\Contracts\FavoriteRepositoryContract;

final class AddToFavoriteHandler implements CommandHandlerInterface
{
    public function __construct(
        private readonly FavoriteRepositoryContract $favorites,
    ) {
        //
    }

    public function handle(CommandInterface $command): void
    {
        if (! $command instanceof AddToFavoriteCommand) {
            throw new \InvalidArgumentException('Unsupported command: '.$command::class);
        }

        $this->favorites->add($command->userId, $command->furnitureId);
    }
}
