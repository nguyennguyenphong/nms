import { AppStack } from '@/shared/ui';
import { CategoryForm } from '@/features/admin/temple-scripture-category/components';
import type {
    ParentCategoryOption,
    ScriptureCategoryUrls,
} from '@/features/admin/temple-scripture-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface TempleScriptureCategoryCreateProps {
    parentCategories: ParentCategoryOption[];
    urls: ScriptureCategoryUrls & { store: string };
}

export default function TempleScriptureCategoryCreate({
    parentCategories,
    urls,
}: TempleScriptureCategoryCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('layout.sidebar.createScriptureCategories')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeScriptureCategoryCreateTitle')}
                    description={t('pageHeader.templeScriptureCategoryCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.templeScriptureCategories'),
                            href: urls.index,
                        },
                        { label: t('pageHeader.breadcrumbs.createTempleScriptureCategory') },
                    ]}
                />
                <CategoryForm
                    parentCategories={parentCategories}
                    indexUrl={urls.index}
                    actionUrl={urls.store}
                />
            </AppStack>
        </AdminLayout>
    );
}
