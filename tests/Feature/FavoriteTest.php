<?php

use App\Models\Favorite;
use App\Models\Furniture;
use App\Models\User;
use Illuminate\Database\QueryException;

test('creates a favorite linking a user to furniture', function () {
    $user = User::factory()->create();
    $furniture = Furniture::factory()->create();

    $favorite = Favorite::factory()->create([
        'user_id' => $user->id,
        'furniture_id' => $furniture->furniture_id,
    ]);

    expect($favorite->user_id)->toBe($user->id)
        ->and($favorite->furniture_id)->toBe($furniture->furniture_id)
        ->and($favorite->user->is($user))->toBeTrue()
        ->and($favorite->furniture->is($furniture))->toBeTrue();
});

test('furniture is exposed through the user favorites relation', function () {
    $user = User::factory()->create();
    $furniture = Furniture::factory()->create();

    Favorite::factory()->create([
        'user_id' => $user->id,
        'furniture_id' => $furniture->furniture_id,
    ]);

    expect($user->favorites)
        ->toHaveCount(1)
        ->first()->furniture_id->toBe($furniture->furniture_id);
});

test('rejects adding the same furniture twice for one user', function () {
    $user = User::factory()->create();
    $furniture = Furniture::factory()->create();

    Favorite::factory()->create([
        'user_id' => $user->id,
        'furniture_id' => $furniture->furniture_id,
    ]);

    expect(fn () => Favorite::factory()->create([
        'user_id' => $user->id,
        'furniture_id' => $furniture->furniture_id,
    ]))->toThrow(QueryException::class);
});

test('an authenticated user can add furniture to favorites', function () {
    $user = User::factory()->create();
    $furniture = Furniture::factory()->create();

    $this->actingAs($user)
        ->post(route('account.favorites.store'), [
            'furniture_id' => $furniture->furniture_id,
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('favorites', [
        'user_id' => $user->id,
        'furniture_id' => $furniture->furniture_id,
    ]);
});

test('adding the same furniture twice keeps a single favorite', function () {
    $user = User::factory()->create();
    $furniture = Furniture::factory()->create();

    $this->actingAs($user)->post(route('account.favorites.store'), [
        'furniture_id' => $furniture->furniture_id,
    ]);
    $this->actingAs($user)->post(route('account.favorites.store'), [
        'furniture_id' => $furniture->furniture_id,
    ]);

    expect(Favorite::count())->toBe(1);
});

test('rejects a furniture id that does not exist', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('account.favorites.store'), [
            'furniture_id' => 999999,
        ])
        ->assertSessionHasErrors('furniture_id');

    $this->assertDatabaseCount('favorites', 0);
});

test('guests cannot add furniture to favorites', function () {
    $furniture = Furniture::factory()->create();

    $this->post(route('account.favorites.store'), [
        'furniture_id' => $furniture->furniture_id,
    ])->assertRedirect(route('login'));

    $this->assertDatabaseCount('favorites', 0);
});
