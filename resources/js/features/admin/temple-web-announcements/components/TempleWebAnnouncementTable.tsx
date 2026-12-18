import { Link } from '@inertiajs/react';
import { ActionIcon, Badge, Group } from '@mantine/core';
import type { DataTableColumn } from 'mantine-datatable';

import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import AdminResourceTable, {
    type ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';
import { Icon } from '@/shared/ui/icons/Icon';

import type { TempleWebAnnouncementItem } from '../types';

const QUERY_TO_ACCESSOR: Record<string, string> = {
    updatedAt: 'updated_at',
    updated_at: 'updated_at',
    title: 'title',
    priority: 'priority',
    status: 'status',
    view_count: 'view_count',
};

const ACCESSOR_TO_QUERY: Record<string, string> = {
    updated_at: 'updatedAt',
    title: 'title',
    priority: 'priority',
    status: 'status',
    view_count: 'view_count',
};

interface TempleWebAnnouncementTableProps {
    items: ResourcePaginatedData<TempleWebAnnouncementItem>;
    filters: BaseResourceFilters;
    search: string;
    fetching: boolean;
    hasActiveFilters: boolean;
    onSearchChange: (value: string) => void;
    onSearchSubmit: () => void;
    onResetFilters: () => void;
    onSortChange: (sortBy: string, sortDir: 'asc' | 'desc') => void;
    onRecordsPerPageChange: (perPage: number) => void;
    onPageChange: (page: number) => void;
}

export default function TempleWebAnnouncementTable({
    items,
    filters,
    search,
    fetching,
    hasActiveFilters,
    onSearchChange,
    onSearchSubmit,
    onResetFilters,
    onSortChange,
    onRecordsPerPageChange,
    onPageChange,
}: TempleWebAnnouncementTableProps) {
    const columns: DataTableColumn<TempleWebAnnouncementItem>[] = [
        {
            accessor: 'title',
            title: 'Tiêu đề',
            sortable: true,
            render: (record) => (
                <Link
                    href={record.urls.show}
                    style={{ fontWeight: 600, color: 'var(--mantine-color-blue-6)', textDecoration: 'none' }}
                >
                    {String(record.title ?? record.title ?? '#' + record.id)}
                </Link>
            ),
        },
        {
            accessor: 'priority',
            title: 'Mức ưu tiên',
            sortable: true,
            render: (record) => (
                <Badge variant="light">
                    {String(record.priority ?? '-')}
                </Badge>
            ),
        },
        {
            accessor: 'status',
            title: 'Trạng thái',
            sortable: true,
            render: (record) => (
                <Badge variant="light">
                    {String(record.status ?? '-')}
                </Badge>
            ),
        },
        {
            accessor: 'is_pinned',
            title: 'Ghim',
            sortable: false,
            render: (record) => (
                <Badge color={record.is_pinned ? 'blue' : 'gray'} variant="light">
                    {record.is_pinned ? 'Có' : 'Không'}
                </Badge>
            ),
        },
        {
            accessor: 'view_count',
            title: 'Lượt xem',
            sortable: true,
            render: (record) => String(record.view_count ?? '-'),
        },
        {
            accessor: 'updated_at',
            title: 'Cập nhật lúc',
            sortable: true,
            render: (record) => String(record.updated_at ?? '-'),
        },
        {
            accessor: 'actions',
            title: 'Thao tác',
            textAlign: 'center',
            width: 110,
            render: (record) => (
                <Group gap={6} justify="center" wrap="nowrap">
                    <ActionIcon
                        variant="subtle"
                        color="blue"
                        component={Link}
                        href={record.urls.show}
                        aria-label="Xem chi tiết"
                    >
                        <Icon name="eye" size={16} />
                    </ActionIcon>
                    {record.urls.deleteConfirmation && (
                        <ActionIcon
                            variant="subtle"
                            color="red"
                            component={Link}
                            href={record.urls.deleteConfirmation}
                            aria-label="Xóa"
                        >
                            <Icon name="trash" size={16} />
                        </ActionIcon>
                    )}
                </Group>
            ),
        },
    ];

    return (
        <AdminResourceTable<TempleWebAnnouncementItem>
            storeColumnsKey="temple-web-announcements-table"
            items={items}
            filters={filters}
            columns={columns}
            queryToAccessor={QUERY_TO_ACCESSOR}
            accessorToQuery={ACCESSOR_TO_QUERY}
            emptyTitle="Chưa có dữ liệu"
            emptyDescription="Không tìm thấy bản ghi nào phù hợp."
            searchLabel="Tìm kiếm"
            searchPlaceholder="Tìm theo tiêu đề, tóm tắt hoặc slug..."
            search={search}
            fetching={fetching}
            hasActiveFilters={hasActiveFilters}
            onSearchChange={onSearchChange}
            onSearchSubmit={onSearchSubmit}
            onResetFilters={onResetFilters}
            onSortChange={onSortChange}
            onRecordsPerPageChange={onRecordsPerPageChange}
            onPageChange={onPageChange}
        />
    );
}
