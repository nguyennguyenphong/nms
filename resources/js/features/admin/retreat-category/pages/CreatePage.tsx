import { lazy } from 'react';

import type { RetreatCategoryUrls } from '@/features/admin/retreat-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

export interface RetreatCategoryCreateProps {
    urls: RetreatCategoryUrls & { store: string };
}

const CategoryForm = lazy(
    () => import('@/features/admin/retreat-category/components/CategoryForm'),
);

export default function RetreatCategoryCreatePage({
    urls,
}: RetreatCategoryCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('layout.sidebar.createRetreatCategories')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.retreatCategoryCreateTitle')}
                    description={t(
                        'pageHeader.retreatCategoryCreateDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.retreatCategories',
                            ),
                            href: urls.index,
                        },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.createRetreatCategory',
                            ),
                        },
                    ]}
                />

                <LazySection height={360}>
                    <CategoryForm
                        indexUrl={urls.index}
                        actionUrl={urls.store}
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
