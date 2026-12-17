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
            return;
        }

        const interval = window.setInterval(() => {
            setRemainingSeconds((current) => Math.max(0, current - 1));
        }, 1000);

        return () => window.clearInterval(interval);
    }, [remainingSeconds]);

    const isCountingDown = remainingSeconds > 0;

    useEffect(() => {
        if (!isCountingDown) {
            return undefined;
        }

        const timer = window.setInterval(() => {
            setRemainingSeconds((prev) => (prev > 0 ? prev - 1 : 0));
        }, 1000);

        return () => window.clearInterval(timer);
    }, [isCountingDown]);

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
                        router.reload({
                            onFinish: () => setRetrying(false),
                        });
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
