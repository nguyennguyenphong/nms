import { lazy } from 'react';

import type { FaqShowProps } from '@/features/admin/faqs/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection } from '@/shared/ui';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const FaqForm = lazy(
    () => import('@/features/admin/faqs/components/FaqForm/FaqForm'),
);

export default function ShowPage({
    item,
    categoryOptions,
    urls,
}: FaqShowProps) {
    const { t } = useTranslation();
    const displayTitle = String(item.question ?? t('pageHeader.faqsTitle'));

    return (
        <AdminLayout title={displayTitle}>
            <AppStack>
                <PageHeader
                    title={displayTitle}
                    description={t('pageHeader.faqsShowDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.faqs'),
                            href: urls.index,
                        },
                        { label: String(item.question ?? `#${item.id}`) },
                    ]}
                />

                <LazySection height={360}>
                    <FaqForm
                        item={item}
                        categoryOptions={categoryOptions}
                        actionUrl={urls.update}
                        cancelUrl={urls.index}
                        deleteConfirmationUrl={urls.deleteConfirmation}
                        method="put"
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
