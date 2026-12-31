import { IconLock } from '@tabler/icons-react';

import ErrorPageLayout, {
    type BaseErrorPageProps,
} from '@/features/errors/components/ErrorPageLayout';
import { useTranslation } from '@/shared/i18n';

export default function UnauthorizedPage(props: BaseErrorPageProps) {
    const { t } = useTranslation();

    return (
        <ErrorPageLayout
            {...props}
            status={401}
            color="yellow"
            icon={<IconLock size={32} />}
            headTitle={t('errors.401.headTitle')}
            title={t('errors.401.title')}
            description={t('errors.401.description')}
        />
    );
}
