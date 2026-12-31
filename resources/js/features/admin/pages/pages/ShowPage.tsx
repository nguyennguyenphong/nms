import { lazy } from 'react';

import type { PageItem } from '@/features/admin/pages/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack } from '@/shared/ui';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface PageShowProps {
    item: PageItem;
    urls: {
        index: string;
        update: string;
        deleteConfirmation: string | null;
    };
}

const PageForm = lazy(
    () => import('@/features/admin/pages/components/PageForm/PageForm'),
);

export default function ShowPage({ item, urls }: PageShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.pagesDetailTitle')}>
            <AppStack>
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

                <LazySection height={360}>
                    <PageForm
                        item={item}
                        actionUrl={urls.update}
                        cancelUrl={urls.index}
                        deleteConfirmationUrl={urls.deleteConfirmation}
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
