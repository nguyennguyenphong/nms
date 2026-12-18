import { lazy } from 'react';
import { AppStack } from '@/shared/ui';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface PageCreateProps {
    urls: {
        index: string;
        store: string;
    };
}

const PageForm = lazy(
    () => import('@/features/admin/pages/components/PageForm/PageForm'),
);

export default function PageCreate({ urls }: PageCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.pagesCreateTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.pagesCreateTitle')}
                    description={t('pageHeader.pagesCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.pages'),
                            href: urls.index,
                        },
                        { label: t('actions.create') },
                    ]}
                />

                <LazySection height={360}>
                    <PageForm
                    actionUrl={urls.store}
                    cancelUrl={urls.index}
                />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
