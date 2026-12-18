import { lazy } from 'react';
import { AppStack } from '@/shared/ui';
import type { TempleMenuCreateProps } from '@/features/admin/temple-menus/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const TempleMenuForm = lazy(
    () => import('@/features/admin/temple-menus/components/TempleMenuForm/TempleMenuForm'),
);

export default function TempleMenuCreate({
    guardOptions,
    visibilityOptions,
    typeOptions,
    targetOptions,
    parentOptions,
    urls,
}: TempleMenuCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.templeMenusCreateTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeMenusCreateTitle')}
                    description={t('pageHeader.templeMenusCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.templeMenus'),
                            href: urls.index,
                        },
                        { label: t('actions.create') },
                    ]}
                />

                <LazySection height={360}>
                    <TempleMenuForm
                    guardOptions={guardOptions}
                    visibilityOptions={visibilityOptions}
                    typeOptions={typeOptions}
                    targetOptions={targetOptions}
                    parentOptions={parentOptions}
                    actionUrl={urls.store}
                    cancelUrl={urls.index}
                    method="post"
                />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
