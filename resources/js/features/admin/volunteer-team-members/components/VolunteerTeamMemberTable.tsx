import { Link } from '@inertiajs/react';
import { ActionIcon, Badge, Group } from '@mantine/core';
import type { DataTableColumn } from 'mantine-datatable';

import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import AdminResourceTable, {
    type ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';
import { Icon } from '@/shared/ui/icons/Icon';

import type { VolunteerTeamMemberItem } from '../types';

const QUERY_TO_ACCESSOR: Record<string, string> = {
    updatedAt: 'updated_at',
    updated_at: 'updated_at',
    joined_at_formatted: 'joined_at_formatted',
    is_active: 'is_active',
};

const ACCESSOR_TO_QUERY: Record<string, string> = {
    updated_at: 'updatedAt',
    joined_at_formatted: 'joined_at_formatted',
    is_active: 'is_active',
};

interface VolunteerTeamMemberTableProps {
    items: ResourcePaginatedData<VolunteerTeamMemberItem>;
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

export default function VolunteerTeamMemberTable({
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
}: VolunteerTeamMemberTableProps) {
    const columns: DataTableColumn<VolunteerTeamMemberItem>[] = [
        {
            accessor: 'buddhist_name',
            title: 'Thành viên',
            sortable: false,
            render: (record) => (
                <Link
                    href={record.urls.show}
                    style={{ fontWeight: 600, color: 'var(--mantine-color-blue-6)', textDecoration: 'none' }}
                >
                    {String(record.buddhist_name ?? record.buddhist_name ?? '#' + record.id)}
                </Link>
            ),
        },
        {
            accessor: 'team_name',
            title: 'Đội tình nguyện',
            sortable: false,
            render: (record) => String(record.team_name ?? '-'),
        },
        {
            accessor: 'joined_at_formatted',
            title: 'Ngày tham gia',
            sortable: true,
            render: (record) => String(record.joined_at_formatted ?? '-'),
        },
        {
            accessor: 'left_at_formatted',
            title: 'Ngày rời đội',
            sortable: false,
            render: (record) => String(record.left_at_formatted ?? '-'),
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
        <AdminResourceTable<VolunteerTeamMemberItem>
            storeColumnsKey="volunteer-team-members-table"
            items={items}
            filters={filters}
            columns={columns}
            queryToAccessor={QUERY_TO_ACCESSOR}
            accessorToQuery={ACCESSOR_TO_QUERY}
            emptyTitle="Chưa có dữ liệu"
            emptyDescription="Không tìm thấy bản ghi nào phù hợp."
            searchLabel="Tìm kiếm"
            searchPlaceholder="Tìm theo tên thành viên hoặc đội..."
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
