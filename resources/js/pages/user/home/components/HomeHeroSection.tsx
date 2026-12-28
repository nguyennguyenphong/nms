import { useEffect, useState } from 'react';

import {
    ClientBadge,
    ClientButton,
    ClientLotusEmblem,
} from '@/features/user/components/ui/ClientPrimitives';
import {
    MOCK_HEROES,
    MOCK_TEMPLE_INFO,
} from '@/features/user/data/mockPortalData';
import type { ClientRouteKey } from '@/features/user/types';
import { OptimizedImage } from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';

const AUTOPLAY_INTERVAL_MS = 5000;

export default function HomeHeroSection({
    onNavigate,
    onOpenPrayer,
}: {
    onNavigate: (route: ClientRouteKey) => void;
    onOpenPrayer: () => void;
}) {
    const [heroIndex, setHeroIndex] = useState(0);
    const [isPaused, setIsPaused] = useState(false);

    const totalSlides = MOCK_HEROES.length;
    const activeHero =
        MOCK_HEROES[heroIndex % totalSlides] ?? MOCK_HEROES[0]!;

    useEffect(() => {
        if (totalSlides <= 1 || isPaused) {
            return;
        }

        const prefersReducedMotion =
            typeof window !== 'undefined' &&
            window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (prefersReducedMotion) {
            return;
        }

        const timer = window.setInterval(() => {
            setHeroIndex((prev) => (prev + 1) % totalSlides);
        }, AUTOPLAY_INTERVAL_MS);

        return () => window.clearInterval(timer);
    }, [totalSlides, isPaused]);

    const goPrev = () =>
        setHeroIndex((prev) => (prev - 1 + totalSlides) % totalSlides);
    const goNext = () => setHeroIndex((prev) => (prev + 1) % totalSlides);

    return (
        <section
            onMouseEnter={() => setIsPaused(true)}
            onMouseLeave={() => setIsPaused(false)}
            onFocus={() => setIsPaused(true)}
            onBlur={() => setIsPaused(false)}
            aria-roledescription="carousel"
            aria-label="Banner nổi bật Tự viện"
            className="relative overflow-hidden rounded-3xl border border-[#7c2d12]/25 bg-[#7c2d12] text-white shadow-lg"
        >
            <div className="absolute inset-0">
                <OptimizedImage
                    key={activeHero.id}
                    src={activeHero.imageUrl}
                    alt={activeHero.title}
                    width={1400}
                    height={700}
                    priority
                    className="h-full w-full object-cover opacity-30 transition-opacity duration-500"
                />
                <div className="absolute inset-0 bg-gradient-to-r from-[#451707]/95 via-[#7c2d12]/85 to-[#7c2d12]/50" />
            </div>

            <div className="pointer-events-none absolute -right-12 -bottom-12 opacity-10">
                <ClientLotusEmblem className="h-72 w-72 text-amber-200" />
            </div>

            <div className="relative z-10 px-6 py-12 sm:px-10 sm:py-16 lg:px-14 lg:py-20">
                <div className="max-w-3xl">
                    <ClientBadge
                        tone="amber"
                        variant="filled"
                        className="mb-4 bg-amber-500/20 text-amber-100 ring-1 ring-amber-300/40"
                    >
                        {activeHero.badge}
                    </ClientBadge>

                    <h1 className="text-2xl leading-tight font-bold text-white sm:text-4xl lg:text-5xl">
                        {activeHero.title}
                    </h1>

                    <p className="mt-4 max-w-2xl text-base leading-relaxed text-amber-50/90 sm:text-lg">
                        {activeHero.subtitle}
                    </p>

                    <p className="mt-3 text-xs font-medium tracking-wide text-amber-200/90 uppercase">
                        {MOCK_TEMPLE_INFO.sect} · Giờ mở cửa:{' '}
                        {MOCK_TEMPLE_INFO.open_hours} –{' '}
                        {MOCK_TEMPLE_INFO.close_hours}
                    </p>

                    <div className="mt-7 flex flex-wrap items-center gap-3">
                        <ClientButton
                            size="md"
                            variant="white"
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
                            variant="white"
                            onClick={onOpenPrayer}
                        >
                            Gửi Sớ Cầu An / Cầu Siêu
                        </ClientButton>
                    </div>
                </div>

                {totalSlides > 1 && (
                    <div className="mt-8 flex items-center justify-between gap-4">
                        <div className="flex items-center gap-2">
                            {MOCK_HEROES.map((hero, idx) => (
                                <button
                                    key={hero.id}
                                    type="button"
                                    onClick={() => setHeroIndex(idx)}
                                    aria-label={`Xem banner ${idx + 1}`}
                                    aria-current={idx === heroIndex}
                                    className={`h-2 rounded-full transition-all duration-300 ${
                                        idx === heroIndex
                                            ? 'w-8 bg-amber-300'
                                            : 'w-2.5 bg-white/35 hover:bg-white/65'
                                    }`}
                                />
                            ))}
                        </div>

                        <div className="flex items-center gap-1.5">
                            <button
                                type="button"
                                onClick={goPrev}
                                aria-label="Banner trước"
                                className="inline-flex h-8 w-8 items-center justify-center rounded-full border border-white/25 bg-white/10 text-white transition hover:bg-white/20"
                            >
                                <Icon name="arrowLeft" size={15} />
                            </button>
                            <button
                                type="button"
                                onClick={goNext}
                                aria-label="Banner tiếp theo"
                                className="inline-flex h-8 w-8 items-center justify-center rounded-full border border-white/25 bg-white/10 text-white transition hover:bg-white/20"
                            >
                                <Icon name="arrowRight" size={15} />
                            </button>
                        </div>
                    </div>
                )}
            </div>
        </section>
    );
}
