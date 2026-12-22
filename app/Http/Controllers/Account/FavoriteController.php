<?php

namespace App\Http\Controllers\Account;

use App\Command\AddToFavoriteCommand;
use App\Data\FavoriteData;
use App\Data\FurnitureCardData;
use App\Http\Controllers\Controller;
use App\Interfaces\CommandBusInterface;
use App\Repositories\Contracts\FavoriteRepositoryContract;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class FavoriteController extends Controller
{
    public function __construct(
        private readonly CommandBusInterface $commandBus,
        private readonly FavoriteRepositoryContract $favorites,
    ) {
        //
    }

    public function index(Request $request): Response
    {
        $favorites = $this->favorites->forUser($request->user()->id)
            ->map(fn ($favorite) => FurnitureCardData::fromModel($favorite->furniture))
            ->values();

        return Inertia::render('account/favorites', [
            'favorites' => $favorites,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $favorite = FavoriteData::validateAndCreate([
            'user_id' => $request->user()->id,
            'furniture_id' => $request->input('furniture_id'),
        ]);

        $this->commandBus->dispatch(new AddToFavoriteCommand(
            userId: $favorite->user_id,
            furnitureId: $favorite->furniture_id,
        ));

        return back()->with('status', 'Товар добавлен в избранное.');
    }

    public function destroy(Request $request, int $furniture): RedirectResponse
    {
        $this->favorites->remove($request->user()->id, $furniture);

        return back()->with('status', 'Товар убран из избранного.');
    }
}
