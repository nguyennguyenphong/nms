import { lazy } from 'react';

import type {
    ParentCategoryOption,
    ScriptureCategoryUrls,
} from '@/features/admin/temple-scripture-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack } from '@/shared/ui';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface TempleScriptureCategoryCreateProps {
    parentCategories: ParentCategoryOption[];
    urls: ScriptureCategoryUrls & { store: string };
}

const CategoryForm = lazy(
    () =>
        import(
            '@/features/admin/temple-scripture-category/components/CategoryForm'
        ),
);

export default function CreatePage({
    parentCategories,
    urls,
}: TempleScriptureCategoryCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('layout.sidebar.createScriptureCategories')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeScriptureCategoryCreateTitle')}
                    description={t(
                        'pageHeader.templeScriptureCategoryCreateDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.templeScriptureCategories',
                            ),
                            href: urls.index,
                        },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.createTempleScriptureCategory',
                            ),
                        },
                    ]}
                />
                <LazySection height={360}>
                    <CategoryForm
                        parentCategories={parentCategories}
                        indexUrl={urls.index}
                        actionUrl={urls.store}
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
