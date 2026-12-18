import { Link } from '@inertiajs/react';
import { Badge } from '@mantine/core';
import type { DataTableColumn } from 'mantine-datatable';

import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import AdminResourceTable, {
    type ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';

import type { VolunteerAssignmentItem } from '@/features/admin/volunteer-assignments/types';

const QUERY_TO_ACCESSOR: Record<string, string> = {
    updatedAt: 'updated_at',
    updated_at: 'updated_at',
    status: 'status',
};

const ACCESSOR_TO_QUERY: Record<string, string> = {
    updated_at: 'updatedAt',
    status: 'status',
};

interface VolunteerAssignmentTableProps {
    items: ResourcePaginatedData<VolunteerAssignmentItem>;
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

export default function VolunteerAssignmentTable({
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
}: VolunteerAssignmentTableProps) {
    const columns: DataTableColumn<VolunteerAssignmentItem>[] = [
        {
            accessor: 'task_description',
            title: 'Nhiệm vụ',
            sortable: false,
            render: (record) => (
                <Link
                    href={record.urls.show}
                    style={{ fontWeight: 600, color: 'var(--mantine-color-blue-6)', textDecoration: 'none' }}
                >
                    {String(record.task_description ?? record.task_description ?? '#' + record.id)}
                </Link>
            ),
        },
        {
            accessor: 'team_name',
            title: 'Đội',
            sortable: false,
            render: (record) => String(record.team_name ?? '-'),
        },
        {
            accessor: 'buddhist_name',
            title: 'Phật tử',
            sortable: false,
            render: (record) => String(record.buddhist_name ?? '-'),
        },
        {
            accessor: 'event_title',
            title: 'Sự kiện',
            sortable: false,
            render: (record) => String(record.event_title ?? '-'),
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
    ];

    return (
        <AdminResourceTable<VolunteerAssignmentItem>
            storeColumnsKey="volunteer-assignments-table"
            items={items}
            filters={filters}
            columns={columns}
            queryToAccessor={QUERY_TO_ACCESSOR}
            accessorToQuery={ACCESSOR_TO_QUERY}
            emptyTitle="Chưa có dữ liệu"
            emptyDescription="Không tìm thấy bản ghi nào phù hợp."
            searchLabel="Tìm kiếm"
            searchPlaceholder="Tìm theo công việc, đội, sự kiện..."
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
