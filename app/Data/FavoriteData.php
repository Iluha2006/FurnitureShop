<?php

namespace App\Data;

use Spatie\LaravelData\Data;

/**
 * A validated user → furniture favourite link.
 *
 * Validation lives in the data layer so the command handler and repository
 * never touch the User/Furniture models just to check that the references
 * exist.
 */
class FavoriteData extends Data
{
    public function __construct(
        public readonly int $user_id,
        public readonly int $furniture_id,
    ) {
        //
    }

    /**
     * @return array<string, array<int, string>>
     */
    public static function rules(): array
    {
        return [
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'furniture_id' => ['required', 'integer', 'exists:furniture,furniture_id'],
        ];
    }
}
