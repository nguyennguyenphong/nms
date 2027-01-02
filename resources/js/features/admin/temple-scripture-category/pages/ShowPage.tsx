import { lazy } from 'react';

import type {
    ParentCategoryOption,
    ScriptureCategory,
    ScriptureCategoryUrls,
} from '@/features/admin/temple-scripture-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack } from '@/shared/ui';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface TempleScriptureCategoryShowProps {
    item: ScriptureCategory;
    parentCategories: ParentCategoryOption[];
    urls: ScriptureCategoryUrls & { update: string; deleteConfirmation: string };
}

const CategoryForm = lazy(
    () =>
        import(
            '@/features/admin/temple-scripture-category/components/CategoryForm'
        ),
);

export default function ShowPage({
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
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeScriptureCategoryTitle', {
                        name: item.scripture_category_name,
                    })}
                    description={t(
                        'pageHeader.templeScriptureCategoryDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.templeScriptureCategories',
                            ),
                            href: urls.index,
                        },
                        { label: item.scripture_category_name },
                    ]}
                />
                <LazySection height={360}>
                    <CategoryForm
                        item={item}
                        parentCategories={parentCategories}
                        indexUrl={urls.index}
                        actionUrl={urls.update}
                        deleteUrl={urls.deleteConfirmation}
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
