import { useTranslation } from '@/shared/i18n';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import AppGroup from '@/shared/ui/layout/AppGroup';
import AppPaper from '@/shared/ui/layout/AppPaper';
import AppStack from '@/shared/ui/layout/AppStack';
import AppText from '@/shared/ui/typography/AppText';

interface ErrorBoundaryFallbackProps {
    error: Error;
    onReset: () => void;
}

export default function ErrorBoundaryFallback({
    error,
    onReset,
}: ErrorBoundaryFallbackProps) {
    const { t } = useTranslation();

    const handleReload = () => {
        if (typeof window !== 'undefined') {
            window.location.reload();
        }
    };

    return (
        <AppPaper p="lg">
            <AppStack gap="sm">
                <AppGroup gap="xs">
                    <Icon name="alertTriangle" size={18} />
                    <AppText fw={600} size="sm">
                        {t('errors.boundaryTitle')}
                    </AppText>
                </AppGroup>

                {import.meta.env.DEV && error.message && (
                    <AppText size="xs" c="dimmed">
                        {error.message}
                    </AppText>
                )}

                <AppGroup gap="xs">
                    <AppButton
                        size="xs"
                        variant="light"
                        leftSection={<Icon name="refresh" size={14} />}
                        onClick={onReset}
                    >
                        {t('errors.actions.retry')}
                    </AppButton>
                    <AppButton
                        size="xs"
                        variant="default"
                        onClick={handleReload}
                    >
                        {t('errors.actions.reload')}
                    </AppButton>
                </AppGroup>
            </AppStack>
        </AppPaper>
    );
}
