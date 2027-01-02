import { lazy } from 'react';

import type { TempleRefugeRegistrationCreateProps } from '@/features/admin/temple-refuge-registrations/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

const TempleRefugeRegistrationForm = lazy(
    () =>
        import(
            '@/features/admin/temple-refuge-registrations/components/TempleRefugeRegistrationForm/TempleRefugeRegistrationForm'
        ),
);

export default function TempleRefugeRegistrationCreatePage({
    buddhistOptions,
    periodOptions,
    genderOptions,
    statusOptions,
    urls,
}: TempleRefugeRegistrationCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout
            title={t('pageHeader.templeRefugeRegistrationsCreateTitle')}
        >
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeRefugeRegistrationsCreateTitle')}
                    description={t(
                        'pageHeader.templeRefugeRegistrationsCreateDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.templeRefugeRegistrations',
                            ),
                            href: urls.index,
                        },
                        { label: t('actions.create') },
                    ]}
                />

                <LazySection height={360}>
                    <TempleRefugeRegistrationForm
                        buddhistOptions={buddhistOptions}
                        periodOptions={periodOptions}
                        genderOptions={genderOptions}
                        statusOptions={statusOptions}
                        actionUrl={urls.store}
                        cancelUrl={urls.index}
                        method="post"
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
