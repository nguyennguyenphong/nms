import { router } from '@inertiajs/react';
import { lazy } from 'react';

import { useTempleAchievement } from '@/features/admin/temple-achievements/hooks';
import type { TempleAchievementIndexProps } from '@/features/admin/temple-achievements/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import {
    AppButton,
    AppStack,
    LazySection,
    PageHeader,
    SectionCard,
} from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';

const TempleAchievementStats = lazy(
    () =>
        import(
            '@/features/admin/temple-achievements/components/TempleAchievementStats'
        ),
);

const TempleAchievementTable = lazy(
    () =>
        import(
            '@/features/admin/temple-achievements/components/TempleAchievementTable'
        ),
);

export default function TempleAchievementIndex({
    items,
    filters,
    stats,
    urls,
}: TempleAchievementIndexProps) {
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
    } = useTempleAchievement({
        indexUrl: urls.index,
        filters,
    });

    return (
        <AdminLayout title={t('pageHeader.templeAchievementsTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeAchievementsTitle')}
                    description={t('pageHeader.templeAchievementsDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.templeAchievements') },
                    ]}
                    actions={
                        urls.create ? (
                            <AppButton
                                leftSection={<Icon name="plus" size={17} />}
                                onClick={() => router.visit(urls.create!)}
                            >
                                {t('actions.create')}
                            </AppButton>
                        ) : null
                    }
                />

                <LazySection height={104}>
                    <TempleAchievementStats stats={stats} />
                </LazySection>

                <SectionCard>
                    <LazySection height={320}>
                        <TempleAchievementTable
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
