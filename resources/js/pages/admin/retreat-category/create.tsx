import { Stack } from '@mantine/core';

import CategoryForm from '@/features/admin/retreat-category/components/CategoryForm';
import type { RetreatCategoryUrls } from '@/features/admin/retreat-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface RetreatCategoryCreateProps {
    urls: RetreatCategoryUrls & { store: string };
}

export default function RetreatCategoryCreate({ urls }: RetreatCategoryCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('layout.sidebar.createRetreatCategories')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.retreatCategoryCreateTitle')}
                    description={t('pageHeader.retreatCategoryCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.retreatCategories'), href: urls.index },
                        { label: t('pageHeader.breadcrumbs.createRetreatCategory') },
                    ]}
                />

                <CategoryForm indexUrl={urls.index} actionUrl={urls.store} />
            </Stack>
        </AdminLayout>
    );
}
