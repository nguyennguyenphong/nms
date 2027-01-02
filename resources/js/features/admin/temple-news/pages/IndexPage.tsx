import { usePage } from '@inertiajs/react';
import { lazy } from 'react';

import useTempleNews from '@/features/admin/temple-news/hooks/useTempleNews';
import type {
    PaginatedData,
    TempleNews,
    TempleNewsFilters,
    TempleNewsUrls,
} from '@/features/admin/temple-news/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import {
    AdminCreateButton,
    AppStack,
    LazySection,
    PageHeader,
    SectionCard,
} from '@/shared/ui';

export interface TempleNewsIndexProps {
    news: PaginatedData<TempleNews>;
    totalNews: number;
    totalActive: number;
    totalHidden: number;
    totalDeletedData: number;
    filters: TempleNewsFilters;
    urls: TempleNewsUrls & { create?: string };
}

const TempleNewsStats = lazy(
    () => import('@/features/admin/temple-news/components/TempleNewsStats'),
);

const NewsTable = lazy(
    () => import('@/features/admin/temple-news/components/NewsTable'),
);

export default function TempleNewsIndexPage({
    news,
    totalNews,
    totalActive,
    totalHidden,
    totalDeletedData,
    filters,
    urls,
}: TempleNewsIndexProps) {
    const { locale } = usePage().props;
    const { t } = useTranslation();

    const index = useTempleNews({
        filters,
        indexUrl: urls.index,
        currentPage: news.current_page,
    });

    return (
        <AdminLayout title={t('layout.sidebar.newsList')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeNewsTitle')}
                    description={t('pageHeader.templeNewsDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.templeNews') },
                    ]}
                    actions={<AdminCreateButton href={urls.create} />}
                />

                <LazySection height={104}>
                    <TempleNewsStats
                        locale={locale}
                        totalNews={totalNews}
                        totalActive={totalActive}
                        totalHidden={totalHidden}
                        totalDeleted={totalDeletedData}
                    />
                </LazySection>

                <SectionCard padding="md">
                    <LazySection height={360}>
                        <NewsTable
                            news={news}
                            filters={filters}
                            locale={locale}
                            search={index.search}
                            fetching={index.fetching}
                            hasActiveFilters={index.hasActiveFilters}
                            onSearchChange={index.setSearch}
                            onSearch={index.searchNews}
                            onClearFilters={index.resetFilters}
                            onSortChange={index.changeSort}
                            onPageChange={index.handlePageChange}
                            onRecordsPerPageChange={index.changeRecordsPerPage}
                            onEdit={index.navigateToDetail}
                            onDelete={index.navigateToDelete}
                        />
                    </LazySection>
                </SectionCard>
            </AppStack>
        </AdminLayout>
    );
}
