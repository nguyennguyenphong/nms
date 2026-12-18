import { Stack } from '@mantine/core';

import PageForm from '@/features/admin/pages/components/PageForm/PageForm';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface PageCreateProps {
    urls: {
        index: string;
        store: string;
    };
}

export default function PageCreate({ urls }: PageCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.pagesCreateTitle')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.pagesCreateTitle')}
                    description={t('pageHeader.pagesCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.pages'),
                            href: urls.index,
                        },
                        { label: t('actions.create') },
                    ]}
                />

                <PageForm
                    actionUrl={urls.store}
                    cancelUrl={urls.index}
                />
            </Stack>
        </AdminLayout>
    );
}
