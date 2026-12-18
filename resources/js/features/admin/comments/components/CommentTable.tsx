import { Link } from '@inertiajs/react';
import { ActionIcon, Badge, Group } from '@mantine/core';
import type { DataTableColumn } from 'mantine-datatable';

import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import AdminResourceTable, {
    type ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';
import { Icon } from '@/shared/ui/icons/Icon';

import type { CommentItem } from '../types';

const QUERY_TO_ACCESSOR: Record<string, string> = {
    updatedAt: 'updated_at',
    updated_at: 'updated_at',
    is_approved: 'is_approved',
    is_spam: 'is_spam',
};

const ACCESSOR_TO_QUERY: Record<string, string> = {
    updated_at: 'updatedAt',
    is_approved: 'is_approved',
    is_spam: 'is_spam',
};

interface CommentTableProps {
    items: ResourcePaginatedData<CommentItem>;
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

export default function CommentTable({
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
}: CommentTableProps) {
    const columns: DataTableColumn<CommentItem>[] = [
        {
            accessor: 'content',
            title: 'Nội dung',
            sortable: false,
            render: (record) => (
                <Link
                    href={record.urls.show}
                    style={{ fontWeight: 600, color: 'var(--mantine-color-blue-6)', textDecoration: 'none' }}
                >
                    {String(record.content ?? record.content ?? '#' + record.id)}
                </Link>
            ),
        },
        {
            accessor: 'user_name',
            title: 'Người bình luận',
            sortable: false,
            render: (record) => String(record.user_name ?? '-'),
        },
        {
            accessor: 'commentable_type',
            title: 'Đối tượng',
            sortable: false,
            render: (record) => String(record.commentable_type ?? '-'),
        },
        {
            accessor: 'is_approved',
            title: 'Đã duyệt',
            sortable: true,
            render: (record) => (
                <Badge color={record.is_approved ? 'green' : 'gray'} variant="light">
                    {record.is_approved ? 'Hoạt động' : 'Tạm ẩn'}
                </Badge>
            ),
        },
        {
            accessor: 'is_spam',
            title: 'Spam',
            sortable: true,
            render: (record) => (
                <Badge color={record.is_spam ? 'blue' : 'gray'} variant="light">
                    {record.is_spam ? 'Có' : 'Không'}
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
        <AdminResourceTable<CommentItem>
            storeColumnsKey="comments-table"
            items={items}
            filters={filters}
            columns={columns}
            queryToAccessor={QUERY_TO_ACCESSOR}
            accessorToQuery={ACCESSOR_TO_QUERY}
            emptyTitle="Chưa có dữ liệu"
            emptyDescription="Không tìm thấy bản ghi nào phù hợp."
            searchLabel="Tìm kiếm"
            searchPlaceholder="Tìm theo nội dung bình luận hoặc lý do spam..."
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
