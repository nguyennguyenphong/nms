import { usePage } from '@inertiajs/react';
import { lazy } from 'react';

import { useDharmaVoice } from '@/features/admin/dharma-voice/hooks';
import type {
    DharmaVoice,
    DharmaVoiceFilters,
    DharmaVoiceUrls,
    PaginatedData,
} from '@/features/admin/dharma-voice/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack } from '@/shared/ui';
import AdminCreateButton from '@/shared/ui/crud/AdminCreateButton';
import LazySection from '@/shared/ui/feedback/LazySection';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface DharmaVoiceIndexProps {
    voices: PaginatedData<DharmaVoice>;
    totalVoices: number;
    totalActive: number;
    totalHidden: number;
    totalDeletedData: number;
    filters: DharmaVoiceFilters;
    urls: DharmaVoiceUrls;
}

const DharmaVoiceStats = lazy(
    () => import('@/features/admin/dharma-voice/components/DharmaVoiceStats'),
);

const DharmaVoiceTable = lazy(
    () => import('@/features/admin/dharma-voice/components/DharmaVoiceTable'),
);

export default function IndexPage({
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
            <AppStack>
                <PageHeader
                    title={t('pageHeader.dharmaVoiceTitle')}
                    description={t('pageHeader.dharmaVoiceDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        { label: t('pageHeader.breadcrumbs.dharmaVoice') },
                    ]}
                    actions={<AdminCreateButton href={urls.create} />}
                />

                <LazySection height={104}>
                    <DharmaVoiceStats
                        locale={locale}
                        totalVoices={totalVoices}
                        totalActive={totalActive}
                        totalHidden={totalHidden}
                        totalDeleted={totalDeletedData}
                    />
                </LazySection>

                <SectionCard padding="md">
                    <LazySection height={360}>
                        <DharmaVoiceTable
                            voices={voices}
                            filters={filters}
                            search={index.search}
                            fetching={index.fetching}
                            hasActiveFilters={index.hasActiveFilters}
                            onSearchChange={index.setSearch}
                            onSearchSubmit={index.handleSearchSubmit}
                            onResetFilters={index.handleResetFilters}
                            onSortChange={index.handleSortChange}
                            onPageChange={index.handlePageChange}
                            onRecordsPerPageChange={
                                index.handleRecordsPerPageChange
                            }
                            onEdit={index.navigateToDetail}
                            onDelete={index.navigateToDelete}
                        />
                    </LazySection>
                </SectionCard>
            </AppStack>
        </AdminLayout>
    );
}
