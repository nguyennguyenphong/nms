import { Link } from '@inertiajs/react';
import { ActionIcon, Badge, Group } from '@mantine/core';
import type { DataTableColumn } from 'mantine-datatable';

import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import AdminResourceTable, {
    type ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';
import { Icon } from '@/shared/ui/icons/Icon';

import type { TempleRefugeRegistrationItem } from '../types';

const QUERY_TO_ACCESSOR: Record<string, string> = {
    updatedAt: 'updated_at',
    updated_at: 'updated_at',
    full_name: 'full_name',
    status: 'status',
};

const ACCESSOR_TO_QUERY: Record<string, string> = {
    updated_at: 'updatedAt',
    full_name: 'full_name',
    status: 'status',
};

interface TempleRefugeRegistrationTableProps {
    items: ResourcePaginatedData<TempleRefugeRegistrationItem>;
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

export default function TempleRefugeRegistrationTable({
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
}: TempleRefugeRegistrationTableProps) {
    const columns: DataTableColumn<TempleRefugeRegistrationItem>[] = [
        {
            accessor: 'full_name',
            title: 'Họ và tên',
            sortable: true,
            render: (record) => (
                <Link
                    href={record.urls.show}
                    style={{ fontWeight: 600, color: 'var(--mantine-color-blue-6)', textDecoration: 'none' }}
                >
                    {String(record.full_name ?? record.full_name ?? '#' + record.id)}
                </Link>
            ),
        },
        {
            accessor: 'phone',
            title: 'Điện thoại',
            sortable: false,
            render: (record) => String(record.phone ?? '-'),
        },
        {
            accessor: 'desired_dharma_name',
            title: 'Pháp danh mong muốn',
            sortable: false,
            render: (record) => String(record.desired_dharma_name ?? '-'),
        },
        {
            accessor: 'assigned_dharma_name',
            title: 'Pháp danh chính thức',
            sortable: false,
            render: (record) => String(record.assigned_dharma_name ?? '-'),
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
        <AdminResourceTable<TempleRefugeRegistrationItem>
            storeColumnsKey="temple-refuge-registrations-table"
            items={items}
            filters={filters}
            columns={columns}
            queryToAccessor={QUERY_TO_ACCESSOR}
            accessorToQuery={ACCESSOR_TO_QUERY}
            emptyTitle="Chưa có dữ liệu"
            emptyDescription="Không tìm thấy bản ghi nào phù hợp."
            searchLabel="Tìm kiếm"
            searchPlaceholder="Tìm theo họ tên, pháp danh, số điện thoại..."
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
