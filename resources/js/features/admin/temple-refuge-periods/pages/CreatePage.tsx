import { lazy } from 'react';

import type { TempleRefugePeriodCreateProps } from '@/features/admin/temple-refuge-periods/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

const TempleRefugePeriodForm = lazy(
    () =>
        import(
            '@/features/admin/temple-refuge-periods/components/TempleRefugePeriodForm/TempleRefugePeriodForm'
        ),
);

export default function TempleRefugePeriodCreatePage({
    urls,
}: TempleRefugePeriodCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.templeRefugePeriodsCreateTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeRefugePeriodsCreateTitle')}
                    description={t(
                        'pageHeader.templeRefugePeriodsCreateDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.templeRefugePeriods',
                            ),
                            href: urls.index,
                        },
                        { label: t('actions.create') },
                    ]}
                />

                <LazySection height={360}>
                    <TempleRefugePeriodForm
                        actionUrl={urls.store}
                        cancelUrl={urls.index}
                        method="post"
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
