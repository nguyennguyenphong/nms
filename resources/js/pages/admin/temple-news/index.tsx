import { router, usePage } from '@inertiajs/react';
import { Stack } from '@mantine/core';

import NewsTable from '@/features/admin/temple-news/components/NewsTable';
import TempleNewsStats from '@/features/admin/temple-news/components/TempleNewsStats';
import useTempleNews from '@/features/admin/temple-news/hooks/useTempleNews';
import type {
    PaginatedData,
    TempleNews,
    TempleNewsFilters,
    TempleNewsUrls,
} from '@/features/admin/temple-news/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface TempleNewsIndexProps {
    news: PaginatedData<TempleNews>;
    totalNews: number;
    totalActive: number;
    totalHidden: number;
    totalDeletedData: number;
    filters: TempleNewsFilters;
    urls: TempleNewsUrls & { create: string };
}

export default function TempleNewsIndex({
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
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.templeNewsTitle')}
                    description={t('pageHeader.templeNewsDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.templeNews') },
                    ]}
                    actions={
                        <AppButton
                            onClick={() => router.visit(urls.create)}
                            aria-label={t('actions.create')}
                            leftSection={<Icon name="plus" size={17} />}
                        >
                            {t('actions.create')}
                        </AppButton>
                    }
                />

                <TempleNewsStats
                    locale={locale}
                    totalNews={totalNews}
                    totalActive={totalActive}
                    totalHidden={totalHidden}
                    totalDeleted={totalDeletedData}
                />

                <SectionCard padding="md">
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
                        onPageChange={(page) => index.visitIndex({ page })}
                        onRecordsPerPageChange={index.changeRecordsPerPage}
                        onEdit={index.navigateToDetail}
                        onDelete={index.navigateToDelete}
                    />
                </SectionCard>
            </Stack>
        </AdminLayout>
    );
}
