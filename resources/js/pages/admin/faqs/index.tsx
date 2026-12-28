import { Deferred, router } from '@inertiajs/react';
import { Skeleton } from '@mantine/core';
import { lazy } from 'react';

import { useFaq } from '@/features/admin/faqs/hooks';
import type { FaqIndexProps } from '@/features/admin/faqs/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack } from '@/shared/ui';
import AppButton from '@/shared/ui/actions/AppButton';
import LazySection from '@/shared/ui/feedback/LazySection';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const FaqStats = lazy(
    () => import('@/features/admin/faqs/components/FaqStats'),
);

const FaqTable = lazy(
    () => import('@/features/admin/faqs/components/FaqTable'),
);

export default function FaqIndex({
    items,
    filters,
    stats,
    urls,
}: FaqIndexProps) {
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
    } = useFaq({
        indexUrl: urls.index,
        filters,
    });

    return (
        <AdminLayout title={t('pageHeader.faqsTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.faqsTitle')}
                    description={t('pageHeader.faqsDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.faqs') },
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
                    <Deferred
                        data="stats"
                        fallback={<Skeleton height={104} radius="md" animate />}
                    >
                        <FaqStats
                            stats={
                                stats ?? {
                                    total: 0,
                                    active: 0,
                                    inactive: 0,
                                    deleted: 0,
                                }
                            }
                        />
                    </Deferred>
                </LazySection>

                <SectionCard padding="md">
                    <LazySection height={360}>
                        <FaqTable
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
