import { router, usePage } from '@inertiajs/react';
import { Stack } from '@mantine/core';

import EventTable from '@/features/admin/temple-event/components/EventTable';
import TempleEventStats from '@/features/admin/temple-event/components/TempleEventStats';
import useTempleEvent from '@/features/admin/temple-event/hooks/useTempleEvent';
import type {
    PaginatedData,
    TempleEvent,
    TempleEventFilters,
    TempleEventUrls,
} from '@/features/admin/temple-event/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';
import SectionCard from '@/shared/ui/layout/SectionCard';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import { useTranslation } from '@/shared/i18n';

interface TempleEventIndexProps {
    events: PaginatedData<TempleEvent>;
    totalEvents: number;
    totalActive: number;
    totalHidden: number;
    totalDeleted: number;
    filters: TempleEventFilters;
    urls: TempleEventUrls & { create: string };
}

export default function TempleEventIndex({
    events,
    totalEvents,
    totalActive,
    totalHidden,
    totalDeleted,
    filters,
    urls,
}: TempleEventIndexProps) {
    const { locale } = usePage().props;
    const { t } = useTranslation();

    const {
        search,
        setSearch,
        fetching,
        hasActiveFilters,
        searchEvents,
        resetFilters,
        changeSort,
        changeRecordsPerPage,
        visitIndex,
    } = useTempleEvent({
        filters,
        indexUrl: urls.index,
        currentPage: events.current_page,
    });

    return (
        <AdminLayout title="Quản lý sự kiện">
            <Stack gap="md">
                <PageHeader
                    title="Quản lý sự kiện"
                    description="Quản lý toàn bộ thông tin sự kiện trên hệ thống, bao gồm việc tạo mới, cập nhật, theo dõi và kiểm soát nội dung sự kiện. Hỗ trợ tổ chức, phân loại, quản lý thời gian, địa điểm, hình ảnh và trạng thái hiển thị của sự kiện, đảm bảo thông tin được quản lý tập trung, chính xác và nhất quán trên website."
                    breadcrumbs={[
                        { label: 'Quản trị' },
                        { label: 'Sự kiện' },
                    ]}
                    actions={
                        <AppButton
                            onClick={() => router.visit(urls.create)}
                            leftSection={<Icon name="plus" size={17} />}
                        >
                            {t('actions.add')}
                        </AppButton>
                    }
                />

                <TempleEventStats
                    totalEvents={totalEvents}
                    totalActive={totalActive}
                    totalHidden={totalHidden}
                    totalDeleted={totalDeleted}
                />

                <SectionCard padding="md">
                    <EventTable
                        events={events}
                        filters={filters}
                        locale={locale}
                        search={search}
                        fetching={fetching}
                        hasActiveFilters={hasActiveFilters}
                        onSearchChange={setSearch}
                        onSearch={searchEvents}
                        onClearFilters={resetFilters}
                        onSortChange={changeSort}
                        onPageChange={(page) => visitIndex({ page })}
                        onRecordsPerPageChange={changeRecordsPerPage}
                    />
                </SectionCard>
            </Stack>
        </AdminLayout>
    );
}
