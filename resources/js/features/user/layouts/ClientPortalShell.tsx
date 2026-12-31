import { lazy, Suspense, type ReactNode } from 'react';

import {
    ClientNavigationProvider,
    useClientNavigation,
} from '@/features/user/context/ClientNavigationContext';
import BuddhistPortalLayout from '@/features/user/layouts/BuddhistPortalLayout';
import type {
    ClientNavigationParams,
    ClientRouteKey,
} from '@/features/user/types';
import LoadingOverlay from '@/shared/ui/feedback/LoadingOverlay';

const LazyHomeView = lazy(() =>
    import('@/features/user/pages/home/HomePage').then((m) => ({
        default: m.HomeView,
    })),
);
const LazyIntroductionView = lazy(() =>
    import('@/features/user/pages/introduction/IntroductionPage').then((m) => ({
        default: m.IntroductionView,
    })),
);
const LazyNewsIndexView = lazy(() =>
    import('@/features/user/pages/news/NewsIndexPage').then((m) => ({
        default: m.NewsIndexView,
    })),
);
const LazyNewsDetailView = lazy(() =>
    import('@/features/user/pages/news/NewsDetailPage').then((m) => ({
        default: m.NewsDetailView,
    })),
);
const LazyDharmaVoiceView = lazy(() =>
    import('@/features/user/pages/dharma-voice/DharmaVoicePage').then((m) => ({
        default: m.DharmaVoiceView,
    })),
);
const LazyRitualRetreatView = lazy(() =>
    import('@/features/user/pages/ritual-retreat/RitualRetreatPage').then(
        (m) => ({
            default: m.RitualRetreatView,
        }),
    ),
);
const LazyMonasticView = lazy(() =>
    import('@/features/user/pages/monastic/MonasticPage').then((m) => ({
        default: m.MonasticView,
    })),
);
const LazyGalleryView = lazy(() =>
    import('@/features/user/pages/gallery/GalleryPage').then((m) => ({
        default: m.GalleryView,
    })),
);
const LazyDonationView = lazy(() =>
    import('@/features/user/pages/donation/DonationPage').then((m) => ({
        default: m.DonationView,
    })),
);
const LazyFaqView = lazy(() =>
    import('@/features/user/pages/faq/FaqPage').then((m) => ({
        default: m.FaqView,
    })),
);
const LazySearchView = lazy(() =>
    import('@/features/user/pages/search/SearchPage').then((m) => ({
        default: m.SearchView,
    })),
);
const LazyRefugeRegistrationView = lazy(() =>
    import(
        '@/features/user/pages/refuge-registration/RefugeRegistrationPage'
    ).then((m) => ({
        default: m.RefugeRegistrationView,
    })),
);
const LazyVolunteerRegistrationView = lazy(() =>
    import(
        '@/features/user/pages/volunteer-registration/VolunteerRegistrationPage'
    ).then((m) => ({
        default: m.VolunteerRegistrationView,
    })),
);
const LazyAccountView = lazy(() =>
    import('@/features/user/pages/account/AccountPage').then((m) => ({
        default: m.AccountView,
    })),
);
const LazyLoginView = lazy(() =>
    import('@/features/user/pages/auth/AuthViews').then((m) => ({
        default: m.LoginView,
    })),
);
const LazyRegisterView = lazy(() =>
    import('@/features/user/pages/auth/AuthViews').then((m) => ({
        default: m.RegisterView,
    })),
);
const LazyForgotPasswordView = lazy(() =>
    import('@/features/user/pages/auth/AuthViews').then((m) => ({
        default: m.ForgotPasswordView,
    })),
);
const LazyVerifyOtpView = lazy(() =>
    import('@/features/user/pages/auth/AuthViews').then((m) => ({
        default: m.VerifyOtpView,
    })),
);
const LazyResetPasswordView = lazy(() =>
    import('@/features/user/pages/auth/AuthViews').then((m) => ({
        default: m.ResetPasswordView,
    })),
);
const LazyPrivacyView = lazy(() =>
    import('@/features/user/pages/legal/PrivacyPage').then((m) => ({
        default: m.PrivacyView,
    })),
);
const LazyTermsView = lazy(() =>
    import('@/features/user/pages/legal/TermsPage').then((m) => ({
        default: m.TermsView,
    })),
);
const LazyError404View = lazy(() =>
    import('@/features/user/pages/errors/ClientErrorViews').then((m) => ({
        default: m.ClientNotFoundErrorView,
    })),
);
const LazyError403View = lazy(() =>
    import('@/features/user/pages/errors/ClientErrorViews').then((m) => ({
        default: m.ClientForbiddenErrorView,
    })),
);
const LazyError500View = lazy(() =>
    import('@/features/user/pages/errors/ClientErrorViews').then((m) => ({
        default: m.ClientServerErrorView,
    })),
);

function PortalLoadingFallback() {
    return <LoadingOverlay visible message="Đang tải trang Phật sự..." />;
}

function ActiveRouteOutlet({
    initialRoute,
    children,
}: {
    initialRoute: ClientRouteKey;
    children: ReactNode;
}) {
    const { activeRoute } = useClientNavigation();

    if (activeRoute === initialRoute) {
        return <>{children}</>;
    }

    const renderTarget = () => {
        switch (activeRoute) {
            case 'home':
                return <LazyHomeView />;
            case 'introduction':
                return <LazyIntroductionView />;
            case 'news':
                return <LazyNewsIndexView />;
            case 'news-detail':
                return <LazyNewsDetailView />;
            case 'dharma-voice':
                return <LazyDharmaVoiceView />;
            case 'ritual-retreat':
                return <LazyRitualRetreatView />;
            case 'monastic':
                return <LazyMonasticView />;
            case 'gallery':
                return <LazyGalleryView />;
            case 'donation':
                return <LazyDonationView />;
            case 'faq':
                return <LazyFaqView />;
            case 'search':
                return <LazySearchView />;
            case 'refuge-registration':
                return <LazyRefugeRegistrationView />;
            case 'volunteer-registration':
                return <LazyVolunteerRegistrationView />;
            case 'account':
                return <LazyAccountView />;
            case 'login':
                return <LazyLoginView />;
            case 'register':
                return <LazyRegisterView />;
            case 'forgot-password':
                return <LazyForgotPasswordView />;
            case 'verify-otp':
                return <LazyVerifyOtpView />;
            case 'reset-password':
                return <LazyResetPasswordView />;
            case 'privacy':
                return <LazyPrivacyView />;
            case 'terms':
                return <LazyTermsView />;
            case 'error-404':
                return <LazyError404View />;
            case 'error-403':
                return <LazyError403View />;
            case 'error-500':
                return <LazyError500View />;
            default:
                return <LazyHomeView />;
        }
    };

    return (
        <Suspense fallback={<PortalLoadingFallback />}>
            {renderTarget()}
        </Suspense>
    );
}

export default function ClientPortalShell({
    initialRoute,
    initialParams,
    children,
}: {
    initialRoute: ClientRouteKey;
    initialParams?: ClientNavigationParams;
    children: ReactNode;
}) {
    return (
        <ClientNavigationProvider
            initialRoute={initialRoute}
            initialParams={initialParams}
        >
            <BuddhistPortalLayout>
                <ActiveRouteOutlet initialRoute={initialRoute}>
                    {children}
                </ActiveRouteOutlet>
            </BuddhistPortalLayout>
        </ClientNavigationProvider>
    );
}
