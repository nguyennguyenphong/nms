import { Head } from '@inertiajs/react';
import { lazy, useState } from 'react';

import ClientDonationModal from '@/features/user/components/ClientDonationModal';
import ClientContainer from '@/features/user/components/ui/ClientContainer';
import { useClientNavigation } from '@/features/user/context/ClientNavigationContext';
import { MOCK_TEMPLE_INFO } from '@/features/user/data/mockPortalData';
import HomeHeroSection from '@/pages/user/home/components/HomeHeroSection';
import HomeQuickActions from '@/pages/user/home/components/HomeQuickActions';
import ClientPortalShell from '@/shared/layouts/user/ClientPortalShell';
import LazySection from '@/shared/ui/feedback/LazySection';

const LazyHomeNewsSection = lazy(
    () => import('@/pages/user/home/components/HomeNewsSection'),
);
const LazyHomeRetreatsSection = lazy(
    () => import('@/pages/user/home/components/HomeRetreatsSection'),
);
const LazyHomeDharmaAndFundsSection = lazy(
    () => import('@/pages/user/home/components/HomeDharmaAndFundsSection'),
);

export function HomeView() {
    const { navigate } = useClientNavigation();
    const [donationModalOpen, setDonationModalOpen] = useState(false);

    return (
        <>
            <Head title={`Trang chủ · ${MOCK_TEMPLE_INFO.name}`} />

            <ClientContainer>
                <div className="space-y-8 sm:space-y-10">
                    <HomeHeroSection
                        onNavigate={navigate}
                        onOpenDonation={() => setDonationModalOpen(true)}
                    />

                    <HomeQuickActions onNavigate={navigate} />

                    <LazySection height={360}>
                        <LazyHomeNewsSection onNavigate={navigate} />
                    </LazySection>

                    <LazySection height={380}>
                        <LazyHomeRetreatsSection onNavigate={navigate} />
                    </LazySection>

                    <LazySection height={420}>
                        <LazyHomeDharmaAndFundsSection
                            onNavigate={navigate}
                            onOpenDonation={() => setDonationModalOpen(true)}
                        />
                    </LazySection>
                </div>
            </ClientContainer>

            <ClientDonationModal
                opened={donationModalOpen}
                onClose={() => setDonationModalOpen(false)}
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
