import { IconRefresh, IconServerOff } from '@tabler/icons-react';
import { useState } from 'react';

import ErrorPageLayout, {
    type BaseErrorPageProps,
} from '@/features/errors/components/ErrorPageLayout';
import { useTranslation } from '@/shared/i18n';
import AppButton from '@/shared/ui/actions/AppButton';

export default function ServerErrorPage(props: BaseErrorPageProps) {
    const { t } = useTranslation();
    const [reloading, setReloading] = useState(false);

    return (
        <ErrorPageLayout
            {...props}
            status={500}
            color="red"
            icon={<IconServerOff size={32} />}
            headTitle={t('errors.500.headTitle')}
            title={t('errors.500.title')}
            description={t('errors.500.description')}
            primaryAction={
                <AppButton
                    color="red"
                    leftSection={<IconRefresh size={17} />}
                    loading={reloading}
                    onClick={() => {
                        setReloading(true);
                        window.location.reload();
                    }}
                >
                    {t('errors.actions.reload')}
                </AppButton>
            }
        />
    );
}
