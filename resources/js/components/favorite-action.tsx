import { router } from '@inertiajs/react';
import { Heart } from 'lucide-react';
import { useState } from 'react';
import { useFavorites } from '@/hooks/use-favorites';
import { cn } from '@/lib/utils';
import { notify } from '@/lib/notify';
import favorites from '@/routes/account/favorites';

type Props = {
    furnitureId: number;
    furnitureName?: string;
    variant?: 'icon' | 'button';
    className?: string;
};

export default function FavoriteAction({
    furnitureId,
    furnitureName,
    variant = 'icon',
    className,
}: Props) {
    const { isFavorite } = useFavorites();
    const [pending, setPending] = useState(false);
    const active = isFavorite(furnitureId);
    const name = furnitureName ?? 'Товар';

    const toggle = (): void => {
        if (pending) {
            return;
        }

        setPending(true);

        const options = {
            preserveScroll: true,
            preserveState: true,
            onSuccess: () =>
                notify(
                    active
                        ? `${name} убран из избранного`
                        : `${name} добавлен в избранное`,
                    active ? 'info' : 'success',
                ),
            onError: () =>
                notify(
                    'Не удалось обновить избранное. Попробуйте ещё раз.',
                    'error',
                ),
            onFinish: () => setPending(false),
        };

        if (active) {
            router.delete(favorites.destroy(furnitureId).url, options);
        } else {
            router.post(
                favorites.store().url,
                { furniture_id: furnitureId },
                options,
            );
        }
    };

    if (variant === 'button') {
        return (
            <button
                type="button"
                onClick={toggle}
                disabled={pending}
                aria-pressed={active}
                className={cn(
                    'btn favorite-action favorite-action--button',
                    active && 'favorite-action--active',
                    className,
                )}
            >
                <Heart
                    size={15}
                    aria-hidden="true"
                    fill={active ? 'currentColor' : 'none'}
                />
                {active ? 'В избранном' : 'В избранное'}
            </button>
        );
    }

    return (
        <button
            type="button"
            onClick={toggle}
            disabled={pending}
            aria-pressed={active}
            aria-label={
                active
                    ? `Убрать ${name} из избранного`
                    : `Добавить ${name} в избранное`
            }
            title={active ? 'Убрать из избранного' : 'В избранное'}
            className={cn(
                'favorite-action',
                active && 'favorite-action--active',
                className,
            )}
        >
            <Heart
                size={18}
                aria-hidden="true"
                fill={active ? 'currentColor' : 'none'}
            />
        </button>
    );
}
