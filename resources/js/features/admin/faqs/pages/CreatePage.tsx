import { lazy } from 'react';

import type { FaqCreateProps } from '@/features/admin/faqs/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection } from '@/shared/ui';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const FaqForm = lazy(
    () => import('@/features/admin/faqs/components/FaqForm/FaqForm'),
);

export default function CreatePage({ categoryOptions, urls }: FaqCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.faqsCreateTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.faqsCreateTitle')}
                    description={t('pageHeader.faqsCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.faqs'),
                            href: urls.index,
                        },
                        { label: t('pageHeader.breadcrumbs.createFaq') },
                    ]}
                />

                <LazySection height={360}>
                    <FaqForm
                        categoryOptions={categoryOptions}
                        actionUrl={urls.store}
                        cancelUrl={urls.index}
                        method="post"
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
