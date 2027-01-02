import { IconFileUnknown } from '@tabler/icons-react';

import ErrorPageLayout, {
    type BaseErrorPageProps,
} from '@/features/errors/components/ErrorPageLayout';
import { useTranslation } from '@/shared/i18n';

export default function NotFoundPage(props: BaseErrorPageProps) {
    const { t } = useTranslation();

    return (
        <ErrorPageLayout
            {...props}
            status={404}
            color="blue"
            icon={<IconFileUnknown size={32} />}
            headTitle={t('errors.404.headTitle')}
            title={t('errors.404.title')}
            description={t('errors.404.description')}
        />
    );
}
