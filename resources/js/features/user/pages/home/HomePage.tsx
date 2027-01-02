import { Head } from '@inertiajs/react';
import { lazy, useState } from 'react';

import ClientContainer from '@/features/user/components/ui/ClientContainer';
import { useClientNavigation } from '@/features/user/context/ClientNavigationContext';
import { MOCK_TEMPLE_INFO } from '@/features/user/data/mockPortalData';
import ClientPortalShell from '@/features/user/layouts/ClientPortalShell';
import HomeHeroSection from '@/features/user/pages/home/components/HomeHeroSection';
import HomePrayerModal from '@/features/user/pages/home/components/HomePrayerModal';
import HomeQuickActions from '@/features/user/pages/home/components/HomeQuickActions';
import LazySection from '@/shared/ui/feedback/LazySection';

const LazyHomeAbbotAndSchedule = lazy(
    () =>
        import(
            '@/features/user/pages/home/components/HomeAbbotAndScheduleSection'
        ),
);
const LazyHomeNewsSection = lazy(
    () => import('@/features/user/pages/home/components/HomeNewsSection'),
);
const LazyHomeRetreatsSection = lazy(
    () => import('@/features/user/pages/home/components/HomeRetreatsSection'),
);
const LazyHomeDharmaAndScriptures = lazy(
    () =>
        import(
            '@/features/user/pages/home/components/HomeDharmaAndScripturesSection'
        ),
);

export function HomeView() {
    const { navigate } = useClientNavigation();
    const [prayerModalOpen, setPrayerModalOpen] = useState(false);

    return (
        <>
            <Head title={`Trang chủ · ${MOCK_TEMPLE_INFO.name}`} />

            <ClientContainer>
                <div className="space-y-8 sm:space-y-10">
                    <HomeHeroSection
                        onNavigate={navigate}
                        onOpenPrayer={() => setPrayerModalOpen(true)}
                    />

                    <HomeQuickActions
                        onNavigate={navigate}
                        onOpenPrayer={() => setPrayerModalOpen(true)}
                    />

                    <LazySection height={280}>
                        <LazyHomeAbbotAndSchedule onNavigate={navigate} />
                    </LazySection>

                    <LazySection height={360}>
                        <LazyHomeNewsSection onNavigate={navigate} />
                    </LazySection>

                    <LazySection height={380}>
                        <LazyHomeRetreatsSection onNavigate={navigate} />
                    </LazySection>

                    <LazySection height={440}>
                        <LazyHomeDharmaAndScriptures onNavigate={navigate} />
                    </LazySection>
                </div>
            </ClientContainer>

            <HomePrayerModal
                opened={prayerModalOpen}
                onClose={() => setPrayerModalOpen(false)}
            />
        </>
    );
}

export default function HomePage() {
    return (
        <ClientPortalShell initialRoute="home">
            <HomeView />
        </ClientPortalShell>
    );
}
