import { Head, router } from '@inertiajs/react';
import { Group, Stack, Text, Title } from '@mantine/core';
import {
    IconArrowLeft,
    IconHome,
    IconLayoutDashboard,
    IconLogin,
} from '@tabler/icons-react';
import { type ReactNode, useState } from 'react';

import BuddhistErrorArtwork from '@/features/errors/components/BuddhistErrorArtwork';
import { useTranslation } from '@/shared/i18n';
import { sanitizeUrl } from '@/shared/security/safeUrl';
import AppButton from '@/shared/ui/actions/AppButton';
import SkipToContent from '@/shared/ui/navigation/SkipToContent';

export interface BaseErrorPageProps {
    status: 401 | 403 | 404 | 405 | 429 | 500;
    homeUrl: string;
    dashboardUrl: string;
    loginUrl: string;
    isAdmin: boolean;
    isAuthenticated: boolean;
    requestId?: string | null;
}

interface ErrorPageLayoutProps extends BaseErrorPageProps {
    headTitle: string;
    title: string;
    description: string;
    color: string;
    icon?: ReactNode;
    meta?: ReactNode;
    primaryAction?: ReactNode;
}

export default function ErrorPageLayout({
    status,
    homeUrl,
    dashboardUrl,
    loginUrl,
    isAdmin,
    isAuthenticated,
    requestId,
    headTitle,
    title,
    description,
    meta,
    primaryAction,
}: ErrorPageLayoutProps) {
    const { t } = useTranslation();
    const [navigatingKey, setNavigatingKey] = useState<
        'back' | 'primary' | 'secondary' | null
    >(null);

    const safeHomeUrl = sanitizeUrl(homeUrl, '/');
    const safeDashboardUrl = sanitizeUrl(dashboardUrl, '/');
    const safeLoginUrl = sanitizeUrl(loginUrl, '/');

    const canUseDashboard = isAdmin || isAuthenticated;
    const fallbackUrl = canUseDashboard ? safeDashboardUrl : safeHomeUrl;
    const primaryHref = status === 401 ? safeLoginUrl : fallbackUrl;
    const primaryLabel =
        status === 401
            ? t('errors.actions.login')
            : canUseDashboard
              ? t('errors.actions.goDashboard')
              : t('errors.actions.goHome');
    const primaryIcon =
        status === 401 ? (
            <IconLogin size={17} />
        ) : canUseDashboard ? (
            <IconLayoutDashboard size={17} />
        ) : (
            <IconHome size={17} />
        );

    const handleGoBack = () => {
        setNavigatingKey('back');
        if (typeof window !== 'undefined' && window.history.length > 1) {
            window.history.back();
            return;
        }

        router.visit(fallbackUrl);
    };

    const handleNavigate = (url: string, key: 'primary' | 'secondary') => {
        const target = sanitizeUrl(url, '/');
        setNavigatingKey(key);
        if (status === 401 || !isAdmin) {
            window.location.assign(target);
            return;
        }

        router.visit(target);
    };

    return (
        <>
            <Head title={headTitle} />
            <SkipToContent targetId="error-main-content" />

            <main
                id="error-main-content"
                tabIndex={-1}
                className="relative flex min-h-screen items-center justify-center overflow-hidden bg-[#FAF6EE] px-4 py-12 focus:outline-none sm:px-8 dark:bg-[#14110E]"
            >
                <div
                    className="animate-halo-breathe pointer-events-none absolute top-1/2 left-1/2 h-[38rem] w-[38rem] -translate-x-1/2 -translate-y-1/2 rounded-full bg-[#C69C53]/12 blur-3xl dark:bg-[#C69C53]/8"
                    aria-hidden="true"
                />

                <div className="relative z-10 w-full max-w-3xl">
                    <div className="relative rounded-2xl border border-[#D8C39E]/75 bg-[#FFFDF8]/95 p-2 shadow-[0_20px_50px_-15px_rgba(92,64,34,0.12)] backdrop-blur-sm dark:border-[#C69C53]/25 dark:bg-[#1C1814]/95 dark:shadow-black/50">
                        <div className="relative rounded-xl border border-[#E7D8BC]/80 px-6 py-10 sm:px-14 sm:py-12 dark:border-[#C69C53]/15">
                            <CornerOrnament position="top-left" />
                            <CornerOrnament position="top-right" />
                            <CornerOrnament position="bottom-left" />
                            <CornerOrnament position="bottom-right" />

                            <Stack align="center" gap="lg" ta="center">
                                <div className="relative flex w-full flex-col items-center">
                                    <span
                                        className="pointer-events-none absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 font-serif text-8xl font-semibold tracking-wider text-[#8B5E34]/[0.06] select-none sm:text-[8.5rem] dark:text-[#D4A85E]/[0.06]"
                                        aria-hidden="true"
                                    >
                                        {status}
                                    </span>

                                    <BuddhistErrorArtwork status={status} />

                                    <span className="mt-1 inline-flex items-center rounded-full border border-[#C69C53]/45 bg-[#F6EBD8]/80 px-4 py-1 text-xs font-semibold tracking-widest whitespace-nowrap text-[#7C5229] uppercase dark:border-[#C69C53]/30 dark:bg-[#2A2218] dark:text-[#DFB978]">
                                        {t('errors.labels.errorCode', {
                                            code: status,
                                        })}
                                    </span>
                                </div>

                                <div
                                    className="flex w-48 items-center justify-center gap-3 text-[#C69C53]/70"
                                    aria-hidden="true"
                                >
                                    <span className="h-px flex-1 bg-gradient-to-r from-transparent to-[#C69C53]/60" />
                                    <span className="text-xs">☸</span>
                                    <span className="h-px flex-1 bg-gradient-to-l from-transparent to-[#C69C53]/60" />
                                </div>

                                <div className="w-full max-w-2xl space-y-3">
                                    <Title
                                        order={1}
                                        className="font-serif text-xl font-semibold tracking-tight text-[#3B2818] sm:text-2xl sm:whitespace-nowrap md:text-[1.75rem] dark:text-[#F4EAD8]"
                                    >
                                        {title}
                                    </Title>
                                    <Text
                                        size="md"
                                        className="mx-auto max-w-xl leading-relaxed text-[#6E5A47] dark:text-[#B9AA96]"
                                    >
                                        {description}
                                    </Text>
                                </div>

                                {(meta || requestId) && (
                                    <div className="w-full max-w-lg rounded-xl border border-[#E7D8BC]/70 bg-[#FAF4E8]/70 px-4 py-2.5 dark:border-[#C69C53]/20 dark:bg-[#241E18]/70">
                                        <Stack gap="xs" align="center">
                                            {meta}
                                            {requestId && (
                                                <Group
                                                    gap="xs"
                                                    justify="center"
                                                    wrap="nowrap"
                                                >
                                                    <Text
                                                        size="xs"
                                                        className="whitespace-nowrap text-[#7C6752] dark:text-[#B5A590]"
                                                    >
                                                        {t(
                                                            'errors.labels.requestId',
                                                        )}
                                                        :
                                                    </Text>
                                                    <code className="rounded bg-[#EFE2CB] px-2 py-0.5 font-mono text-xs whitespace-nowrap text-[#5C3D1E] dark:bg-[#32291F] dark:text-[#E2BE78]">
                                                        {requestId}
                                                    </code>
                                                </Group>
                                            )}
                                        </Stack>
                                    </div>
                                )}

                                <Group
                                    justify="center"
                                    gap="md"
                                    wrap="wrap"
                                    mt="xs"
                                >
                                    <AppButton
                                        variant="default"
                                        leftSection={
                                            <IconArrowLeft size={17} />
                                        }
                                        loading={navigatingKey === 'back'}
                                        onClick={handleGoBack}
                                        className="border-[#D8C39E] bg-[#FAF4E8] whitespace-nowrap text-[#5A3D22] hover:bg-[#F2E5CF] dark:border-[#4A3B2B] dark:bg-[#262019] dark:text-[#E8D8BE]"
                                    >
                                        {t('errors.actions.goBack')}
                                    </AppButton>

                                    {primaryAction ?? (
                                        <AppButton
                                            color="yellow"
                                            leftSection={primaryIcon}
                                            loading={
                                                navigatingKey === 'primary'
                                            }
                                            onClick={() =>
                                                handleNavigate(
                                                    primaryHref,
                                                    'primary',
                                                )
                                            }
                                            className="bg-[#8B5E34] whitespace-nowrap text-white hover:bg-[#744C28] dark:bg-[#B0834F] dark:text-[#14110E] dark:hover:bg-[#C69C53]"
                                        >
                                            {primaryLabel}
                                        </AppButton>
                                    )}

                                    {status === 401 && (
                                        <AppButton
                                            variant="light"
                                            leftSection={<IconHome size={17} />}
                                            loading={
                                                navigatingKey === 'secondary'
                                            }
                                            onClick={() =>
                                                handleNavigate(
                                                    safeHomeUrl,
                                                    'secondary',
                                                )
                                            }
                                            className="whitespace-nowrap text-[#7C5229] hover:bg-[#F4E9D6] dark:text-[#DFB978]"
                                        >
                                            {t('errors.actions.goHome')}
                                        </AppButton>
                                    )}
                                </Group>
                            </Stack>
                        </div>
                    </div>
                </div>
            </main>
        </>
    );
}

function CornerOrnament({
    position,
}: {
    position: 'top-left' | 'top-right' | 'bottom-left' | 'bottom-right';
}) {
    const positionClasses = {
        'top-left': 'top-2.5 left-2.5',
        'top-right': 'top-2.5 right-2.5 rotate-90',
        'bottom-right': 'bottom-2.5 right-2.5 rotate-180',
        'bottom-left': 'bottom-2.5 left-2.5 -rotate-90',
    }[position];

    return (
        <svg
            viewBox="0 0 24 24"
            className={`pointer-events-none absolute h-5 w-5 text-[#C69C53]/65 ${positionClasses}`}
            fill="none"
            aria-hidden="true"
        >
            <path
                d="M2 14 V2 H14"
                stroke="currentColor"
                strokeWidth="1.5"
                strokeLinecap="round"
            />
            <path
                d="M6 10 V6 H10"
                stroke="currentColor"
                strokeWidth="1"
                strokeLinecap="round"
            />
        </svg>
    );
}
