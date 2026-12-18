import { Stack } from '@mantine/core';

import PageForm from '@/features/admin/pages/components/PageForm/PageForm';
import type { PageItem } from '@/features/admin/pages/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface PageShowProps {
    item: PageItem;
    urls: {
        index: string;
        update: string;
        deleteConfirmation: string | null;
    };
}

export default function PageShow({ item, urls }: PageShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.pagesDetailTitle')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.pagesDetailTitle')}
                    description={t('pageHeader.pagesDetailDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.pages'),
                            href: urls.index,
                        },
                        { label: item.title },
                    ]}
                />

                <PageForm
                    item={item}
                    actionUrl={urls.update}
                    cancelUrl={urls.index}
                    deleteConfirmationUrl={urls.deleteConfirmation}
                />
            </Stack>
        </AdminLayout>
    );
}
