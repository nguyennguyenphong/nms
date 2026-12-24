import { useState } from 'react';

import {
    ClientBadge,
    ClientButton,
} from '@/features/user/components/ui/ClientPrimitives';
import { MOCK_HEROES } from '@/features/user/data/mockPortalData';
import type { ClientRouteKey } from '@/features/user/types';
import { OptimizedImage } from '@/shared/ui';

export default function HomeHeroSection({
    onNavigate,
    onOpenDonation,
}: {
    onNavigate: (route: ClientRouteKey) => void;
    onOpenDonation: () => void;
}) {
    const [heroIndex, setHeroIndex] = useState(0);
    const activeHero =
        MOCK_HEROES[heroIndex % MOCK_HEROES.length] ?? MOCK_HEROES[0]!;

    return (
        <section className="relative overflow-hidden rounded-3xl border border-amber-200/80 bg-stone-900 text-white shadow-lg">
            <div className="absolute inset-0">
                <OptimizedImage
                    src={activeHero.imageUrl}
                    alt={activeHero.title}
                    width={1400}
                    height={700}
                    priority
                    className="h-full w-full object-cover opacity-40"
                />
                <div className="absolute inset-0 bg-gradient-to-r from-stone-950/90 via-stone-900/75 to-amber-950/45" />
            </div>

            <div className="relative z-10 px-6 py-12 sm:px-10 sm:py-16 lg:px-14 lg:py-20">
                <div className="max-w-3xl">
                    <ClientBadge tone="amber" variant="filled" className="mb-4">
                        {activeHero.badge}
                    </ClientBadge>

                    <h1 className="text-2xl leading-tight font-bold text-white sm:text-4xl lg:text-5xl">
                        {activeHero.title}
                    </h1>

                    <p className="mt-4 max-w-2xl text-base leading-relaxed text-stone-200 sm:text-lg">
                        {activeHero.subtitle}
                    </p>

                    <div className="mt-7 flex flex-wrap items-center gap-3">
                        <ClientButton
                            size="md"
                            variant="primary"
                            onClick={() => onNavigate(activeHero.primaryRoute)}
                        >
                            {activeHero.primaryCtaLabel}
                        </ClientButton>
                        {activeHero.secondaryCtaLabel &&
                            activeHero.secondaryRoute && (
                                <ClientButton
                                    size="md"
                                    variant="white"
                                    onClick={() =>
                                        onNavigate(activeHero.secondaryRoute!)
                                    }
                                >
                                    {activeHero.secondaryCtaLabel}
                                </ClientButton>
                            )}
                        <ClientButton
                            size="md"
                            variant="outline"
                            className="border-amber-300/70 bg-transparent text-amber-100 hover:bg-amber-900/40 hover:text-white"
                            onClick={onOpenDonation}
                        >
                            Phát tâm Cúng dường
                        </ClientButton>
                    </div>
                </div>

                {MOCK_HEROES.length > 1 && (
                    <div className="mt-8 flex items-center gap-2">
                        {MOCK_HEROES.map((hero, idx) => (
                            <button
                                key={hero.id}
                                type="button"
                                onClick={() => setHeroIndex(idx)}
                                aria-label={`Xem banner ${idx + 1}`}
                                className={`h-2 rounded-full transition-all ${
                                    idx === heroIndex
                                        ? 'w-8 bg-amber-400'
                                        : 'w-2.5 bg-white/40 hover:bg-white/70'
                                }`}
                            />
                        ))}
                    </div>
                )}
            </div>
        </section>
    );
}
