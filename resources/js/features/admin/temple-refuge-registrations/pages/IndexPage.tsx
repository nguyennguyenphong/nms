import { lazy } from 'react';

import { useTempleRefugeRegistration } from '@/features/admin/temple-refuge-registrations/hooks';
import type { TempleRefugeRegistrationIndexProps } from '@/features/admin/temple-refuge-registrations/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import {
    AdminCreateButton,
    AppStack,
    LazySection,
    PageHeader,
    SectionCard,
} from '@/shared/ui';

const TempleRefugePeriodBanner = lazy(
    () =>
        import(
            '@/features/admin/temple-refuge-registrations/components/TempleRefugePeriodBanner'
        ),
);

const TempleRefugeRegistrationStats = lazy(
    () =>
        import(
            '@/features/admin/temple-refuge-registrations/components/TempleRefugeRegistrationStats'
        ),
);

const TempleRefugeRegistrationTable = lazy(
    () =>
        import(
            '@/features/admin/temple-refuge-registrations/components/TempleRefugeRegistrationTable'
        ),
);

export default function TempleRefugeRegistrationIndexPage({
    items,
    filters,
    stats,
    activePeriod,
    publicRegisterUrl,
    urls,
}: TempleRefugeRegistrationIndexProps) {
    const { t } = useTranslation();
    const {
        search,
        setSearch,
        fetching,
        hasActiveFilters,
        handleSearchSubmit,
        handleResetFilters,
        handleSortChange,
        handleRecordsPerPageChange,
        handlePageChange,
    } = useTempleRefugeRegistration({
        indexUrl: urls.index,
        createUrl: urls.create,
        filters,
    });

    return (
        <AdminLayout title={t('pageHeader.templeRefugeRegistrationsTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeRefugeRegistrationsTitle')}
                    description={t(
                        'pageHeader.templeRefugeRegistrationsDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.templeRefugeRegistrations',
                            ),
                        },
                    ]}
                    actions={<AdminCreateButton href={urls.create} />}
                />

                <LazySection height={150}>
                    <TempleRefugePeriodBanner
                        activePeriod={activePeriod}
                        publicRegisterUrl={publicRegisterUrl}
                        savePeriodUrl={urls.savePeriod}
                        periodIndexUrl={urls.periodIndex}
                        periodCreateUrl={urls.periodCreate}
                        periodShowUrl={urls.periodShow}
                    />
                </LazySection>

                <LazySection height={104}>
                    <TempleRefugeRegistrationStats stats={stats} />
                </LazySection>

                <SectionCard>
                    <LazySection height={320}>
                        <TempleRefugeRegistrationTable
                            items={items}
                            filters={filters}
                            search={search}
                            fetching={fetching}
                            hasActiveFilters={hasActiveFilters}
                            onSearchChange={setSearch}
                            onSearchSubmit={handleSearchSubmit}
                            onResetFilters={handleResetFilters}
                            onSortChange={handleSortChange}
                            onRecordsPerPageChange={handleRecordsPerPageChange}
                            onPageChange={handlePageChange}
                        />
                    </LazySection>
                </SectionCard>
            </AppStack>
        </AdminLayout>
    );
}
