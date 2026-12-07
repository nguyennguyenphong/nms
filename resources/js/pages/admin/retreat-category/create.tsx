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
        <AdminLayout title={t('retreatCategory.createTitle')}>
            <Stack gap="md">
                <PageHeader
                    title={t('retreatCategory.createTitle')}
                    description={t('retreatCategory.createDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('layout.sidebar.retreatsCategories'), href: urls.index },
                        { label: t('retreatCategory.createTitle') },
                    ]}
                />

                <CategoryForm indexUrl={urls.index} actionUrl={urls.store} />
            </Stack>
        </AdminLayout>
    );
}
