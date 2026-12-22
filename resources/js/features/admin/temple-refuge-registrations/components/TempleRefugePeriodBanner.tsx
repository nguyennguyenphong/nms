import { router } from '@inertiajs/react';

import type { TempleRefugePeriodItem } from '@/features/admin/temple-refuge-registrations/types';
import { useTranslation } from '@/shared/i18n';
import {
    AppBadge,
    AppButton,
    AppGroup,
    FeedbackAlert,
    SectionCard,
} from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';

interface TempleRefugePeriodBannerProps {
    activePeriod: TempleRefugePeriodItem | null;
    publicRegisterUrl: string;
    savePeriodUrl: string;
    periodIndexUrl: string;
    periodCreateUrl: string;
    periodShowUrl?: string | null;
}

function isWithinPeriodWindow(period: TempleRefugePeriodItem | null): boolean {
    if (!period || !period.is_active) {
        return false;
    }

    const now = new Date();
    const todayIso = now.toISOString().slice(0, 10);

    if (period.ceremony_date && period.ceremony_date < todayIso) {
        return false;
    }

    if (
        period.registration_start_at &&
        new Date(period.registration_start_at.replace(' ', 'T')) > now
    ) {
        return false;
    }

    if (
        period.registration_end_at &&
        new Date(period.registration_end_at.replace(' ', 'T')) < now
    ) {
        return false;
    }

    if (period.remaining_slots !== null && period.remaining_slots <= 0) {
        return false;
    }

    return true;
}

export default function TempleRefugePeriodBanner({
    activePeriod,
    publicRegisterUrl,
    savePeriodUrl,
    periodCreateUrl,
}: TempleRefugePeriodBannerProps) {
    const { t } = useTranslation();

    const isCurrentlyOpen =
        Boolean(activePeriod?.is_open) && isWithinPeriodWindow(activePeriod);

    const handleAction = () => {
        if (!activePeriod || !isWithinPeriodWindow(activePeriod)) {
            router.visit(periodCreateUrl);
            return;
        }

        const baseUrl = savePeriodUrl.replace(/\/periods$/, '');
        router.patch(
            `${baseUrl}/periods/${activePeriod.id}/toggle`,
            { is_open: !isCurrentlyOpen },
            { preserveScroll: true },
        );
    };

    return (
        <SectionCard
            title={t('templeRefugeRegistrations.periodBannerTitle')}
            description={
                activePeriod
                    ? `${activePeriod.title} — ${activePeriod.ceremony_date_formatted ?? activePeriod.ceremony_date ?? ''}`
                    : t('templeRefugeRegistrations.periodNotConfigured')
            }
            actions={
                <AppGroup gap="xs">
                    {activePeriod && (
                        <AppBadge
                            color={isCurrentlyOpen ? 'green' : 'gray'}
                            variant="light"
                        >
                            {isCurrentlyOpen
                                ? t('templeRefugeRegistrations.periodOpenBadge')
                                : t('templeRefugeRegistrations.periodClosedBadge')}
                        </AppBadge>
                    )}
                    <AppButton
                        color={isCurrentlyOpen ? 'orange' : 'green'}
                        leftSection={
                            <Icon
                                name={isCurrentlyOpen ? 'eyeOff' : 'check'}
                                size={16}
                            />
                        }
                        onClick={handleAction}
                    >
                        {isCurrentlyOpen
                            ? t('templeRefugeRegistrations.periodCloseAction')
                            : t('templeRefugeRegistrations.periodOpenAction')}
                    </AppButton>
                </AppGroup>
            }
        >
            <FeedbackAlert
                color={isCurrentlyOpen ? 'green' : 'gray'}
                variant="light"
            >
                <AppGroup justify="space-between" align="center" wrap="wrap">
                    <span>
                        {isCurrentlyOpen
                            ? t('templeRefugeRegistrations.periodOpenDescription')
                            : t('templeRefugeRegistrations.periodClosedDescription')}
                    </span>
                    <a
                        href={publicRegisterUrl}
                        target="_blank"
                        rel="noreferrer"
                        style={{
                            fontWeight: 600,
                            color: 'var(--mantine-color-blue-6)',
                            textDecoration: 'none',
                        }}
                    >
                        {t('templeRefugeRegistrations.openPublicPage')} →
                    </a>
                </AppGroup>
            </FeedbackAlert>
        </SectionCard>
    );
}
