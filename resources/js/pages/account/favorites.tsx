import { Head, Link } from '@inertiajs/react';
import { Heart } from 'lucide-react';
import { catalog } from '@/routes';
import FurnitureCard from '@/components/FurnitureCard';
import type { FurnitureCardData } from '@/types';

type Props = {
    favorites: FurnitureCardData[];
};

export default function AccountFavorites({ favorites }: Props) {
    if (favorites.length === 0) {
        return (
            <>
                <Head title="Избранное" />

                <section className="account__empty">
                    <span className="account__empty-icon">
                        <Heart size={28} aria-hidden="true" />
                    </span>

                    <h1 className="account__empty-title">В избранном пусто</h1>
                    <p className="account__empty-text">
                        Нажимайте на сердечко в карточке товара, чтобы отложить
                        мебель и вернуться к ней позже.
                    </p>

                    <Link href={catalog().url} className="btn btn--primary">
                        Перейти в каталог
                    </Link>
                </section>
            </>
        );
    }

    return (
        <>
            <Head title="Избранное" />

            <section className="category__head">
                <h1>Избранное</h1>
                <p className="category__desc">
                    Мебель, которую вы отложили и хотите вернуться к ней позже.
                </p>
                <div className="category__stats">
                    <span>Найдено: {favorites.length}</span>
                </div>
            </section>

            <div className="products-grid products-grid--catalog">
                {favorites.map((card) => (
                    <FurnitureCard
                        key={card.furniture.furniture_id}
                        card={card}
                    />
                ))}
            </div>
        </>
    );
}
