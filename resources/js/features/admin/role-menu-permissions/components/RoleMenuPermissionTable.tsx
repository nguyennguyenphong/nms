import { Link } from '@inertiajs/react';
import { Badge } from '@mantine/core';
import type { DataTableColumn } from 'mantine-datatable';

import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import AdminResourceTable, {
    type ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';

import type { RoleMenuPermissionItem } from '@/features/admin/role-menu-permissions/types';

const QUERY_TO_ACCESSOR: Record<string, string> = {
    updatedAt: 'updated_at',
    updated_at: 'updated_at',
    is_active: 'is_active',
};

const ACCESSOR_TO_QUERY: Record<string, string> = {
    updated_at: 'updatedAt',
    is_active: 'is_active',
};

interface RoleMenuPermissionTableProps {
    items: ResourcePaginatedData<RoleMenuPermissionItem>;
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

export default function RoleMenuPermissionTable({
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
}: RoleMenuPermissionTableProps) {
    const columns: DataTableColumn<RoleMenuPermissionItem>[] = [
        {
            accessor: 'role_name',
            title: 'Vai trò',
            sortable: false,
            render: (record) => (
                <Badge variant="light">
                    {String(record.role_name ?? '-')}
                </Badge>
            ),
        },
        {
            accessor: 'menu_title',
            title: 'Menu',
            sortable: false,
            render: (record) => (
                <Link
                    href={record.urls.show}
                    style={{ fontWeight: 600, color: 'var(--mantine-color-blue-6)', textDecoration: 'none' }}
                >
                    {String(record.menu_title ?? record.menu_title ?? '#' + record.id)}
                </Link>
            ),
        },
        {
            accessor: 'can_view',
            title: 'Được xem',
            sortable: false,
            render: (record) => (
                <Badge color={record.can_view ? 'blue' : 'gray'} variant="light">
                    {record.can_view ? 'Có' : 'Không'}
                </Badge>
            ),
        },
        {
            accessor: 'is_active',
            title: 'Trạng thái',
            sortable: true,
            render: (record) => (
                <Badge color={record.is_active ? 'green' : 'gray'} variant="light">
                    {record.is_active ? 'Hoạt động' : 'Tạm ẩn'}
                </Badge>
            ),
        },
    ];

    return (
        <AdminResourceTable<RoleMenuPermissionItem>
            storeColumnsKey="role-menu-permissions-table"
            items={items}
            filters={filters}
            columns={columns}
            queryToAccessor={QUERY_TO_ACCESSOR}
            accessorToQuery={ACCESSOR_TO_QUERY}
            emptyTitle="Chưa có dữ liệu"
            emptyDescription="Không tìm thấy bản ghi nào phù hợp."
            searchLabel="Tìm kiếm"
            searchPlaceholder="Tìm theo vai trò hoặc menu..."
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
