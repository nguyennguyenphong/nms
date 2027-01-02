import { lazy } from 'react';

import type { TempleRefugePeriodShowProps } from '@/features/admin/temple-refuge-periods/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

const TempleRefugePeriodForm = lazy(
    () =>
        import(
            '@/features/admin/temple-refuge-periods/components/TempleRefugePeriodForm/TempleRefugePeriodForm'
        ),
);

export default function TempleRefugePeriodShowPage({
    item,
    urls,
}: TempleRefugePeriodShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.templeRefugePeriodsDetailTitle')}>
            <AppStack>
                <PageHeader
                    title={
                        item.title ||
                        t('pageHeader.templeRefugePeriodsDetailTitle')
                    }
                    description={t(
                        'pageHeader.templeRefugePeriodsDetailDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.templeRefugePeriods',
                            ),
                            href: urls.index,
                        },
                        { label: item.title || `#${item.id}` },
                    ]}
                />

                <LazySection height={360}>
                    <TempleRefugePeriodForm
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
