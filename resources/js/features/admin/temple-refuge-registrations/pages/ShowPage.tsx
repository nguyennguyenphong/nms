import { lazy } from 'react';

import type { TempleRefugeRegistrationShowProps } from '@/features/admin/temple-refuge-registrations/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

const TempleRefugeRegistrationForm = lazy(
    () =>
        import(
            '@/features/admin/temple-refuge-registrations/components/TempleRefugeRegistrationForm/TempleRefugeRegistrationForm'
        ),
);

export default function TempleRefugeRegistrationShowPage({
    item,
    buddhistOptions,
    periodOptions,
    genderOptions,
    statusOptions,
    urls,
}: TempleRefugeRegistrationShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout
            title={t('pageHeader.templeRefugeRegistrationsDetailTitle')}
        >
            <AppStack>
                <PageHeader
                    title={
                        item.full_name ||
                        t('pageHeader.templeRefugeRegistrationsDetailTitle')
                    }
                    description={t(
                        'pageHeader.templeRefugeRegistrationsDetailDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.templeRefugeRegistrations',
                            ),
                            href: urls.index,
                        },
                        { label: item.full_name || `#${item.id}` },
                    ]}
                />

                <LazySection height={360}>
                    <TempleRefugeRegistrationForm
                        item={item}
                        buddhistOptions={buddhistOptions}
                        periodOptions={periodOptions}
                        genderOptions={genderOptions}
                        statusOptions={statusOptions}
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
