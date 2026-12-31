import { IconShieldOff } from '@tabler/icons-react';

import ErrorPageLayout, {
    type BaseErrorPageProps,
} from '@/features/errors/components/ErrorPageLayout';
import { useTranslation } from '@/shared/i18n';

export default function ForbiddenPage(props: BaseErrorPageProps) {
    const { t } = useTranslation();

    return (
        <ErrorPageLayout
            {...props}
            status={403}
            color="red"
            icon={<IconShieldOff size={32} />}
            headTitle={t('errors.403.headTitle')}
            title={t('errors.403.title')}
            description={t('errors.403.description')}
        />
    );
}
