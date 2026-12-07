import { router } from '@inertiajs/react';
import { IconClockExclamation, IconRefresh } from '@tabler/icons-react';
import { useEffect, useState } from 'react';

import ErrorPageLayout, { type BaseErrorPageProps } from '@/features/errors/components/ErrorPageLayout';
import { useTranslation } from '@/shared/i18n';
import AppButton from '@/shared/ui/actions/AppButton';

interface TooManyRequestsPageProps extends BaseErrorPageProps {
    retryAfter: number;
}

export default function TooManyRequestsPage({
    retryAfter,
    ...props
}: TooManyRequestsPageProps) {
    const { t } = useTranslation();
    const [remainingSeconds, setRemainingSeconds] = useState(
        Math.max(0, Number.isFinite(retryAfter) ? retryAfter : 60),
    );
    const [retrying, setRetrying] = useState(false);

    useEffect(() => {
        if (remainingSeconds <= 0) {
            return undefined;
        }

        const timer = window.setInterval(() => {
            setRemainingSeconds((prev) => (prev > 0 ? prev - 1 : 0));
        }, 1000);

        return () => window.clearInterval(timer);
    }, [remainingSeconds]);

    return (
        <ErrorPageLayout
            {...props}
            status={429}
            color="orange"
            icon={<IconClockExclamation size={32} />}
            headTitle={t('errors.429.headTitle')}
            title={t('errors.429.title')}
            description={t('errors.429.description', { seconds: remainingSeconds })}
            primaryAction={
                <AppButton
                    color="orange"
                    leftSection={<IconRefresh size={17} />}
                    disabled={remainingSeconds > 0}
                    loading={retrying}
                    onClick={() => {
                        setRetrying(true);
                        router.reload();
                    }}
                >
                    {remainingSeconds > 0
                        ? t('errors.actions.retryIn', { seconds: remainingSeconds })
                        : t('errors.actions.retry')}
                </AppButton>
            }
        />
    );
}
