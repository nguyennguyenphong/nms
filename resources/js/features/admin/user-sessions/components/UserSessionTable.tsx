import { Link, router } from '@inertiajs/react';
import { ActionIcon, Badge, Group, Text } from '@mantine/core';
import type { DataTableColumn } from 'mantine-datatable';
import { useState } from 'react';

import type { BaseResourceFilters } from '@/shared/hooks/useResourceFilters';
import AdminResourceTable, {
    type ResourcePaginatedData,
} from '@/shared/ui/crud/AdminResourceTable';
import { Icon } from '@/shared/ui/icons/Icon';
import ConfirmDialog from '@/shared/ui/overlays/ConfirmDialog';

import type { UserSessionItem } from '@/features/admin/user-sessions/types';

const QUERY_TO_ACCESSOR: Record<string, string> = {
    lastActivityAt: 'last_activity_at',
    last_activity_at: 'last_activity_at',
    ip_address: 'ip_address',
    is_suspicious: 'is_suspicious',
    created_at: 'created_at',
};

const ACCESSOR_TO_QUERY: Record<string, string> = {
    last_activity_at: 'lastActivityAt',
    ip_address: 'ip_address',
    is_suspicious: 'is_suspicious',
    created_at: 'created_at',
};

interface UserSessionTableProps {
    items: ResourcePaginatedData<UserSessionItem>;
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

export default function UserSessionTable({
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
}: UserSessionTableProps) {
    const [pendingAction, setPendingAction] = useState<{
        mode: 'revoke' | 'delete';
        record: UserSessionItem;
    } | null>(null);
    const [processing, setProcessing] = useState(false);

    const handleConfirm = () => {
        if (!pendingAction) {
            return;
        }

        const { mode, record } = pendingAction;
        if (mode === 'revoke' && record.urls.revoke) {
            setProcessing(true);
            router.post(record.urls.revoke, {}, {
                onFinish: () => {
                    setProcessing(false);
                    setPendingAction(null);
                },
            });
            return;
        }

        if (mode === 'delete' && record.urls.delete) {
            setProcessing(true);
            router.delete(record.urls.delete, {
                onFinish: () => {
                    setProcessing(false);
                    setPendingAction(null);
                },
            });
        }
    };

    const columns: DataTableColumn<UserSessionItem>[] = [
        {
            accessor: 'username',
            title: 'Tài khoản',
            render: (record) => (
                <Link
                    href={record.urls.show}
                    style={{
                        fontWeight: 600,
                        color: 'var(--mantine-color-blue-6)',
                        textDecoration: 'none',
                    }}
                >
                    {record.username ?? record.email ?? `#${record.id}`}
                </Link>
            ),
        },
        {
            accessor: 'ip_address',
            title: 'Địa chỉ IP',
            sortable: true,
            render: (record) => record.ip_address ?? '-',
        },
        {
            accessor: 'device',
            title: 'Thiết bị',
            render: (record) => (
                <Text size="sm" lineClamp={1}>
                    {record.device ?? '-'}
                </Text>
            ),
        },
        {
            accessor: 'is_suspicious',
            title: 'Bảo mật',
            sortable: true,
            render: (record) => (
                <Badge color={record.is_suspicious ? 'red' : 'green'} variant="light">
                    {record.is_suspicious ? 'Đáng ngờ' : 'Bình thường'}
                </Badge>
            ),
        },
        {
            accessor: 'is_active',
            title: 'Trạng thái',
            render: (record) => (
                <Badge color={record.is_active ? 'blue' : 'gray'} variant="light">
                    {record.is_active ? 'Đang hoạt động' : 'Đã thu hồi'}
                </Badge>
            ),
        },
        {
            accessor: 'last_activity_at',
            title: 'Hoạt động cuối',
            sortable: true,
            render: (record) => record.last_activity_at ?? '-',
        },
        {
            accessor: 'actions',
            title: 'Thao tác',
            textAlign: 'center',
            width: 140,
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
                    {record.is_active && record.urls.revoke && (
                        <ActionIcon
                            variant="subtle"
                            color="orange"
                            aria-label="Thu hồi & Đăng xuất"
                            onClick={() => setPendingAction({ mode: 'revoke', record })}
                        >
                            <Icon name="shield" size={16} />
                        </ActionIcon>
                    )}
                    {record.urls.delete && (
                        <ActionIcon
                            variant="subtle"
                            color="red"
                            aria-label="Xóa phiên"
                            onClick={() => setPendingAction({ mode: 'delete', record })}
                        >
                            <Icon name="trash" size={16} />
                        </ActionIcon>
                    )}
                </Group>
            ),
        },
    ];

    return (
        <>
            <AdminResourceTable<UserSessionItem>
                storeColumnsKey="user-sessions-table"
                items={items}
                filters={filters}
                columns={columns}
                queryToAccessor={QUERY_TO_ACCESSOR}
                accessorToQuery={ACCESSOR_TO_QUERY}
                defaultSortBy="lastActivityAt"
                hideDefaultActions
                emptyTitle="Chưa có phiên đăng nhập"
                emptyDescription="Không tìm thấy phiên đăng nhập nào phù hợp."
                searchLabel="Tìm kiếm"
                searchPlaceholder="Tìm theo IP, thiết bị, lý do đáng ngờ..."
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

            <ConfirmDialog
                opened={pendingAction !== null}
                title={
                    pendingAction?.mode === 'revoke'
                        ? 'Thu hồi phiên & Đăng xuất bắt buộc'
                        : 'Xóa bản ghi phiên'
                }
                message={
                    pendingAction?.mode === 'revoke'
                        ? `Bạn có chắc muốn đánh dấu đáng ngờ và buộc đăng xuất tài khoản "${pendingAction.record.username ?? pendingAction.record.ip_address}"?`
                        : `Bạn có chắc muốn xóa vĩnh viễn phiên đăng nhập này?`
                }
                confirmLabel={pendingAction?.mode === 'revoke' ? 'Thu hồi ngay' : 'Xóa'}
                loading={processing}
                onConfirm={handleConfirm}
                onClose={() => setPendingAction(null)}
            />
        </>
    );
}
