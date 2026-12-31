import { Deferred } from '@inertiajs/react';
import { Skeleton } from '@mantine/core';
import { lazy } from 'react';

import { useComment } from '@/features/admin/comments/hooks';
import type { CommentIndexProps } from '@/features/admin/comments/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack } from '@/shared/ui';
import AdminCreateButton from '@/shared/ui/crud/AdminCreateButton';
import LazySection from '@/shared/ui/feedback/LazySection';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

const CommentStats = lazy(
    () => import('@/features/admin/comments/components/CommentStats'),
);

const CommentTable = lazy(
    () => import('@/features/admin/comments/components/CommentTable'),
);

export default function IndexPage({
    items,
    filters,
    stats,
    urls,
}: CommentIndexProps) {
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
    } = useComment({
        indexUrl: urls.index,
        filters,
    });

    return (
        <AdminLayout title={t('pageHeader.commentsTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.commentsTitle')}
                    description={t('pageHeader.commentsDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.comments') },
                    ]}
                    actions={<AdminCreateButton href={urls.create} />}
                />

                <LazySection height={104}>
                    <Deferred
                        data="stats"
                        fallback={<Skeleton height={104} radius="md" animate />}
                    >
                        <CommentStats
                            stats={
                                stats ?? {
                                    total: 0,
                                    approved: 0,
                                    pending: 0,
                                    spam: 0,
                                    deleted: 0,
                                }
                            }
                        />
                    </Deferred>
                </LazySection>

                <SectionCard padding="md">
                    <LazySection height={360}>
                        <CommentTable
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
