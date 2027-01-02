import { lazy } from 'react';

import type { TempleMenuShowProps } from '@/features/admin/temple-menus/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

const TempleMenuForm = lazy(
    () =>
        import(
            '@/features/admin/temple-menus/components/TempleMenuForm/TempleMenuForm'
        ),
);

export default function TempleMenuShowPage({
    item,
    guardOptions,
    visibilityOptions,
    typeOptions,
    targetOptions,
    parentOptions,
    urls,
}: TempleMenuShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.templeMenusDetailTitle')}>
            <AppStack>
                <PageHeader
                    title={String(
                        item.title ?? t('pageHeader.templeMenusDetailTitle'),
                    )}
                    description={t('pageHeader.templeMenusDetailDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.templeMenus'),
                            href: urls.index,
                        },
                        { label: String(item.title ?? `#${item.id}`) },
                    ]}
                />

                <LazySection height={360}>
                    <TempleMenuForm
                        item={item}
                        guardOptions={guardOptions}
                        visibilityOptions={visibilityOptions}
                        typeOptions={typeOptions}
                        targetOptions={targetOptions}
                        parentOptions={parentOptions}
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
