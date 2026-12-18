import { Link } from '@inertiajs/react';
import { ActionIcon, Group } from '@mantine/core';
import type { DataTableColumn } from 'mantine-datatable';

import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import AdminResourceTable, {
    type ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';
import { Icon } from '@/shared/ui/icons/Icon';

import type { TempleTagItem } from '../types';

const QUERY_TO_ACCESSOR: Record<string, string> = {
    updatedAt: 'updated_at',
    updated_at: 'updated_at',
    name: 'name',
    slug: 'slug',
};

const ACCESSOR_TO_QUERY: Record<string, string> = {
    updated_at: 'updatedAt',
    name: 'name',
    slug: 'slug',
};

interface TempleTagTableProps {
    items: ResourcePaginatedData<TempleTagItem>;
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

export default function TempleTagTable({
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
}: TempleTagTableProps) {
    const columns: DataTableColumn<TempleTagItem>[] = [
        {
            accessor: 'name',
            title: 'Tên thẻ',
            sortable: true,
            render: (record) => (
                <Link
                    href={record.urls.show}
                    style={{ fontWeight: 600, color: 'var(--mantine-color-blue-6)', textDecoration: 'none' }}
                >
                    {String(record.name ?? record.name ?? '#' + record.id)}
                </Link>
            ),
        },
        {
            accessor: 'slug',
            title: 'Mã định danh',
            sortable: true,
            render: (record) => String(record.slug ?? '-'),
        },
        {
            accessor: 'created_by_name',
            title: 'Người tạo',
            sortable: false,
            render: (record) => String(record.created_by_name ?? '-'),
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
        <AdminResourceTable<TempleTagItem>
            storeColumnsKey="temple-tags-table"
            items={items}
            filters={filters}
            columns={columns}
            queryToAccessor={QUERY_TO_ACCESSOR}
            accessorToQuery={ACCESSOR_TO_QUERY}
            emptyTitle="Chưa có dữ liệu"
            emptyDescription="Không tìm thấy bản ghi nào phù hợp."
            searchLabel="Tìm kiếm"
            searchPlaceholder="Tìm theo tên thẻ hoặc mã định danh..."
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
