import { Stack } from '@mantine/core';

import { CategoryForm } from '@/features/admin/temple-scripture-category/components';
import type {
    ParentCategoryOption,
    ScriptureCategory,
    ScriptureCategoryUrls,
} from '@/features/admin/temple-scripture-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface TempleScriptureCategoryShowProps {
    item: ScriptureCategory;
    parentCategories: ParentCategoryOption[];
    urls: ScriptureCategoryUrls & { update: string; deleteConfirmation: string };
}

export default function TempleScriptureCategoryShow({
    item,
    parentCategories,
    urls,
}: TempleScriptureCategoryShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout
            title={t('layout.sidebar.showScriptureCategoryTitle', {
                name: item.scripture_category_name,
            })}
        >
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.templeScriptureCategoryTitle', {
                        name: item.scripture_category_name,
                    })}
                    description={t('pageHeader.templeScriptureCategoryDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.templeScriptureCategories'),
                            href: urls.index,
                        },
                        { label: item.scripture_category_name },
                    ]}
                />
                <CategoryForm
                    item={item}
                    parentCategories={parentCategories}
                    indexUrl={urls.index}
                    actionUrl={urls.update}
                    deleteUrl={urls.deleteConfirmation}
                />
            </Stack>
        </AdminLayout>
    );
}
