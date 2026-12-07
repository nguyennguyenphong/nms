import { Stack } from '@mantine/core';

import CategoryForm from '@/features/admin/retreat-category/components/CategoryForm';
import type {
    RetreatCategory,
    RetreatCategoryUrls,
} from '@/features/admin/retreat-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface RetreatCategoryShowProps {
    item: RetreatCategory;
    urls: RetreatCategoryUrls & { update: string; deleteConfirmation: string };
}

export default function RetreatCategoryShow({ item, urls }: RetreatCategoryShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={item.retreat_category_name}>
            <Stack gap="md">
                <PageHeader
                    title={item.retreat_category_name}
                    description={t('retreatCategory.formDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('layout.sidebar.retreatsCategories'), href: urls.index },
                        { label: item.retreat_category_name },
                    ]}
                />

                <CategoryForm
                    item={item}
                    indexUrl={urls.index}
                    actionUrl={urls.update}
                    deleteUrl={urls.deleteConfirmation}
                />
            </Stack>
        </AdminLayout>
    );
}
