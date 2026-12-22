import { usePage } from '@inertiajs/react';
import { useMemo } from 'react';

export function useFavorites() {
    const { favoriteIds } = usePage().props;

    return useMemo(
        () => ({
            favoriteIds: favoriteIds ?? [],
            isFavorite: (furnitureId: number): boolean =>
                (favoriteIds ?? []).includes(furnitureId),
            count: (favoriteIds ?? []).length,
        }),
        [favoriteIds],
    );
}
