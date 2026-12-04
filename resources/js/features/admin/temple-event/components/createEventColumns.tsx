import { Group } from '@mantine/core';
import { router } from '@inertiajs/react';

import type { TempleEvent } from '@/features/admin/temple-event/types';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import { Icon } from '@/shared/ui/icons/Icon';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import AppTooltip from '@/shared/ui/overlays/Tooltip';
import StatusBadge from '@/shared/ui/data-display/StatusBadge';

export default function createEventColumns(): DataTableColumn<TempleEvent>[] {
    return [
        {
            accessor: 'index',
            title: 'STT',
            sortable: false,
            toggleable: false,
            render: (_event, index) => index + 1,
        },
        {
            accessor: 'title',
            title: 'Tên sự kiện',
            sortable: true,
            toggleable: false,
            render: (event) => event.title,
        },
    ];
}

export function createEventAdditionalColumns(): DataTableColumn<TempleEvent>[] {
    return [
        {
            accessor: 'slug',
            title: 'Đường dẫn tĩnh',
            sortable: true,
            toggleable: true,
            render: (event) => event.slug || '—',
        },
        {
            accessor: 'event_type',
            title: 'Loại sự kiện',
            sortable: true,
            toggleable: true,
            defaultToggle: false,
            render: (event) => event.event_type || '—',
        },
        {
            accessor: 'description',
            title: 'Mô tả',
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (event) => event.description || '—',
        },
        {
            accessor: 'start_date',
            title: 'Ngày bắt đầu',
            sortable: false,
            toggleable: true,
            render: (event) => event.start_date || '—',
        },
        {
            accessor: 'end_date',
            title: 'Ngày kết thúc',
            sortable: false,
            toggleable: true,
            render: (event) => event.end_date || '—',
        },
        {
            accessor: 'max_participants',
            title: 'Số lượng người tham gia tối đa',
            sortable: false,
            toggleable: true,
            render: (event) => event.max_participants || '—',
        },
        {
            accessor: 'location',
            title: 'Địa điểm',
            sortable: false,
            toggleable: true,
            render: (event) => event.location || '—',
        },
        {
            accessor: 'status',
            title: 'Trạng thái',
            sortable: true,
            toggleable: true,
            render: (event) => (
                <StatusBadge
                    status={event.status === 'published' || event.status === 'active' ? 'active' : 'inactive'}
                    labels={{
                        active: 'Hiển thị',
                        inactive: 'Ẩn',
                    }}
                />
            ),
        },
        {
            accessor: 'created_at',
            title: 'Ngày tạo',
            sortable: true,
            toggleable: true,
            defaultToggle: false,
            render: (event) => event.created_at_formatted,
        },
        {
            accessor: 'created_name',
            title: 'Người tạo',
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (event) => event.created_name || '—',
        },
        {
            accessor: 'updated_at',
            title: 'Ngày cập nhật',
            sortable: true,
            toggleable: true,
            render: (event) => event.updated_at_formatted,
        },
        {
            accessor: 'updated_name',
            title: 'Người cập nhật',
            sortable: false,
            toggleable: true,
            defaultToggle: false,
            render: (event) => event.updated_name || '—',
        },
        {
            accessor: 'actions',
            title: 'Thao tác',
            textAlign: 'right',
            toggleable: false,
            render: (event) => (
                <Group justify="flex-end" gap="xs" wrap="nowrap">
                    <AppTooltip label="Chỉnh sửa" position="top" withArrow>
                        <AppActionIcon
                            variant="light"
                            title="Chỉnh sửa"
                            onClick={() => router.visit(event.detail_url)}
                            aria-label={`Chỉnh sửa: ${event.title}`}
                        >
                            <Icon name="pencil" size={17} />
                        </AppActionIcon>
                    </AppTooltip>

                    <AppTooltip label="Xóa" position="top" withArrow>
                        <AppActionIcon
                            variant="light"
                            color="red"
                            title="Xóa"
                            onClick={() => router.visit(event.delete_confirmation_url)}
                            aria-label={`Xóa: ${event.title}`}
                        >
                            <Icon name="trash" size={17} />
                        </AppActionIcon>
                    </AppTooltip>
                </Group>
            ),
        },
    ];
}
