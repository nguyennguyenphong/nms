import { lazy } from 'react';

import type { TempleTagCreateProps } from '@/features/admin/temple-tags/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

const TempleTagForm = lazy(
    () =>
        import(
            '@/features/admin/temple-tags/components/TempleTagForm/TempleTagForm'
        ),
);

export default function TempleTagCreatePage({ urls }: TempleTagCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.templeTagsCreateTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeTagsCreateTitle')}
                    description={t('pageHeader.templeTagsCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.templeTags'),
                            href: urls.index,
                        },
                        { label: t('actions.create') },
                    ]}
                />

                <LazySection height={260}>
                    <TempleTagForm
                        actionUrl={urls.store}
                        cancelUrl={urls.index}
                        method="post"
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
