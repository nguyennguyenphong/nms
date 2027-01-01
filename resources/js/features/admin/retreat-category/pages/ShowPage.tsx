import { lazy } from 'react';

import type {
    RetreatCategory,
    RetreatCategoryUrls,
} from '@/features/admin/retreat-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

export interface RetreatCategoryShowProps {
    item: RetreatCategory;
    urls: RetreatCategoryUrls & { update: string; deleteConfirmation: string };
}

const CategoryForm = lazy(
    () => import('@/features/admin/retreat-category/components/CategoryForm'),
);

export default function RetreatCategoryShowPage({
    item,
    urls,
}: RetreatCategoryShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout
            title={t('layout.sidebar.showRetreatCategoryTitle', {
                name: item.retreat_category_name,
            })}
        >
            <AppStack>
                <PageHeader
                    title={t('pageHeader.retreatCategoryTitle')}
                    description={t('pageHeader.retreatCategoryDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.retreatCategories',
                            ),
                            href: urls.index,
                        },
                        { label: item.retreat_category_name },
                    ]}
                />

                <LazySection height={360}>
                    <CategoryForm
                        item={item}
                        indexUrl={urls.index}
                        actionUrl={urls.update}
                        deleteUrl={urls.deleteConfirmation}
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
