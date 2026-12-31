import { lazy } from 'react';

import type { TempleTagShowProps } from '@/features/admin/temple-tags/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

const TempleTagForm = lazy(
    () =>
        import(
            '@/features/admin/temple-tags/components/TempleTagForm/TempleTagForm'
        ),
);

export default function TempleTagShowPage({ item, urls }: TempleTagShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.templeTagsDetailTitle')}>
            <AppStack>
                <PageHeader
                    title={item.name}
                    description={t('pageHeader.templeTagsDetailDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.templeTags'),
                            href: urls.index,
                        },
                        { label: item.name },
                    ]}
                />

                <LazySection height={260}>
                    <TempleTagForm
                        item={item}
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
