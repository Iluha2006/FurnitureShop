<?php

namespace App\Http\Controllers\Account;

use App\Command\AddToFavoriteCommand;
use App\Data\FavoriteData;
use App\Http\Controllers\Controller;
use App\Interfaces\CommandBusInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class FavoriteController extends Controller
{
    public function __construct(
        private readonly CommandBusInterface $commandBus,
    ) {
        //
    }

    public function index(): Response
    {
        return Inertia::render('account/favorites');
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
}
