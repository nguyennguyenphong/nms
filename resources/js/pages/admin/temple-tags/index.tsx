import { router } from '@inertiajs/react';
import { lazy } from 'react';

import { useTempleTag } from '@/features/admin/temple-tags/hooks';
import type { TempleTagIndexProps } from '@/features/admin/temple-tags/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppButton, AppStack, LazySection, PageHeader, SectionCard } from '@/shared/ui';
import { Icon } from '@/shared/ui/icons/Icon';

const TempleTagStats = lazy(
    () => import('@/features/admin/temple-tags/components/TempleTagStats'),
);

const TempleTagTable = lazy(
    () => import('@/features/admin/temple-tags/components/TempleTagTable'),
);

export default function TempleTagIndex({
    items,
    filters,
    stats,
    urls,
}: TempleTagIndexProps) {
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
    } = useTempleTag({
        indexUrl: urls.index,
        filters,
    });

    return (
        <AdminLayout title={t('pageHeader.templeTagsTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeTagsTitle')}
                    description={t('pageHeader.templeTagsDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.templeTags') },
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
                    <TempleTagStats stats={stats} />
                </LazySection>

                <SectionCard>
                    <LazySection height={320}>
                        <TempleTagTable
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
