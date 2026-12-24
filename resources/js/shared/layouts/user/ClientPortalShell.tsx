import { lazy, Suspense, type ReactNode } from 'react';

import {
    ClientNavigationProvider,
    useClientNavigation,
} from '@/features/user/context/ClientNavigationContext';
import type { ClientRouteKey } from '@/features/user/types';
import BuddhistPortalLayout from '@/shared/layouts/user/BuddhistPortalLayout';
import LoadingOverlay from '@/shared/ui/feedback/LoadingOverley';

const LazyHomeView = lazy(() =>
    import('@/pages/user/home/index').then((m) => ({ default: m.HomeView })),
);
const LazyIntroductionView = lazy(() =>
    import('@/pages/user/introduction/index').then((m) => ({
        default: m.IntroductionView,
    })),
);
const LazyNewsIndexView = lazy(() =>
    import('@/pages/user/news/index').then((m) => ({
        default: m.NewsIndexView,
    })),
);
const LazyNewsDetailView = lazy(() =>
    import('@/pages/user/news/show').then((m) => ({
        default: m.NewsDetailView,
    })),
);
const LazyDharmaVoiceView = lazy(() =>
    import('@/pages/user/dharma-voice/index').then((m) => ({
        default: m.DharmaVoiceView,
    })),
);
const LazyRitualRetreatView = lazy(() =>
    import('@/pages/user/ritual-retreat/index').then((m) => ({
        default: m.RitualRetreatView,
    })),
);
const LazyMonasticView = lazy(() =>
    import('@/pages/user/monastic/index').then((m) => ({
        default: m.MonasticView,
    })),
);
const LazyGalleryView = lazy(() =>
    import('@/pages/user/gallery/index').then((m) => ({
        default: m.GalleryView,
    })),
);
const LazyDonationView = lazy(() =>
    import('@/pages/user/donation/index').then((m) => ({
        default: m.DonationView,
    })),
);
const LazyFaqView = lazy(() =>
    import('@/pages/user/faq/index').then((m) => ({ default: m.FaqView })),
);
const LazySearchView = lazy(() =>
    import('@/pages/user/search/index').then((m) => ({
        default: m.SearchView,
    })),
);
const LazyRefugeRegistrationView = lazy(() =>
    import('@/pages/user/refuge-registration/index').then((m) => ({
        default: m.RefugeRegistrationView,
    })),
);
const LazyVolunteerRegistrationView = lazy(() =>
    import('@/pages/user/volunteer-registration/index').then((m) => ({
        default: m.VolunteerRegistrationView,
    })),
);
const LazyAccountView = lazy(() =>
    import('@/pages/user/account/index').then((m) => ({
        default: m.AccountView,
    })),
);
const LazyLoginView = lazy(() =>
    import('@/pages/user/auth/AuthPages').then((m) => ({
        default: m.LoginView,
    })),
);
const LazyRegisterView = lazy(() =>
    import('@/pages/user/auth/AuthPages').then((m) => ({
        default: m.RegisterView,
    })),
);
const LazyForgotPasswordView = lazy(() =>
    import('@/pages/user/auth/AuthPages').then((m) => ({
        default: m.ForgotPasswordView,
    })),
);
const LazyVerifyOtpView = lazy(() =>
    import('@/pages/user/auth/AuthPages').then((m) => ({
        default: m.VerifyOtpView,
    })),
);
const LazyResetPasswordView = lazy(() =>
    import('@/pages/user/auth/AuthPages').then((m) => ({
        default: m.ResetPasswordView,
    })),
);
const LazyPrivacyView = lazy(() =>
    import('@/pages/user/legal/privacy').then((m) => ({
        default: m.PrivacyView,
    })),
);
const LazyTermsView = lazy(() =>
    import('@/pages/user/legal/terms').then((m) => ({
        default: m.TermsView,
    })),
);
const LazyError404View = lazy(() =>
    import('@/pages/user/errors/ClientErrorViews').then((m) => ({
        default: m.ClientNotFoundErrorView,
    })),
);
const LazyError403View = lazy(() =>
    import('@/pages/user/errors/ClientErrorViews').then((m) => ({
        default: m.ClientForbiddenErrorView,
    })),
);
const LazyError500View = lazy(() =>
    import('@/pages/user/errors/ClientErrorViews').then((m) => ({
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
    children,
}: {
    initialRoute: ClientRouteKey;
    children: ReactNode;
}) {
    return (
        <ClientNavigationProvider initialRoute={initialRoute}>
            <BuddhistPortalLayout>
                <ActiveRouteOutlet initialRoute={initialRoute}>
                    {children}
                </ActiveRouteOutlet>
            </BuddhistPortalLayout>
        </ClientNavigationProvider>
    );
}
