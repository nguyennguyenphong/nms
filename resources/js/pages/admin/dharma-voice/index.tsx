import { router, usePage } from '@inertiajs/react';
import { Stack } from '@mantine/core';

import {
    DharmaVoiceStats,
    DharmaVoiceTable,
} from '@/features/admin/dharma-voice/components';
import { useDharmaVoice } from '@/features/admin/dharma-voice/hooks';
import type {
    DharmaVoice,
    DharmaVoiceFilters,
    DharmaVoiceUrls,
    PaginatedData,
} from '@/features/admin/dharma-voice/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface DharmaVoiceIndexProps {
    voices: PaginatedData<DharmaVoice>;
    totalVoices: number;
    totalActive: number;
    totalHidden: number;
    totalDeletedData: number;
    filters: DharmaVoiceFilters;
    urls: DharmaVoiceUrls & { create: string };
}

export default function DharmaVoiceIndex({
    voices,
    totalVoices,
    totalActive,
    totalHidden,
    totalDeletedData,
    filters,
    urls,
}: DharmaVoiceIndexProps) {
    const { t } = useTranslation();
    const { locale } = usePage().props;
    const index = useDharmaVoice({
        filters,
        indexUrl: urls.index,
        currentPage: voices.current_page,
    });

    return (
        <AdminLayout title={t('layout.sidebar.dharmaVoicesList')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.dharmaVoiceTitle')}
                    description={t('pageHeader.dharmaVoiceDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.dharmaVoice') },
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

                <DharmaVoiceStats
                    locale={locale}
                    totalVoices={totalVoices}
                    totalActive={totalActive}
                    totalHidden={totalHidden}
                    totalDeleted={totalDeletedData}
                />

                <SectionCard padding="md">
                    <DharmaVoiceTable
                        voices={voices}
                        filters={filters}
                        locale={locale}
                        search={index.search}
                        fetching={index.fetching}
                        hasActiveFilters={index.hasActiveFilters}
                        onSearchChange={index.setSearch}
                        onSearch={index.searchVoices}
                        onClearFilters={index.resetFilters}
                        onSortChange={index.changeSort}
                        onPageChange={index.changePage}
                        onRecordsPerPageChange={index.changeRecordsPerPage}
                        onEdit={index.navigateToDetail}
                        onDelete={index.navigateToDelete}
                    />
                </SectionCard>
            </Stack>
        </AdminLayout>
    );
}
