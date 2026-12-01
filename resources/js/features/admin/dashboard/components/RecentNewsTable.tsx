import { Badge, Paper, Stack, Text, Title } from '@mantine/core';

import DataTable, { type DataTableColumn } from '@/shared/ui/data-display/DataTable';
import type { NewsItem } from '@/features/admin/dashboard/types';
interface RecentNewsTableProps {
    items: NewsItem[];
}

const numberFormat = new Intl.NumberFormat('vi-VN');

function getStatus(status: string) {
    switch (status.toLowerCase()) {
        case 'published':
            return { label: 'Đã xuất bản', color: 'green' };
        case 'draft':
            return { label: 'Bản nháp', color: 'gray' };
        case 'pending':
            return { label: 'Chờ duyệt', color: 'yellow' };
        default:
            return { label: status, color: 'blue' };
    }
}

function formatDate(value: string | null) {
    return value ? new Date(value).toLocaleDateString('vi-VN') : '—';
}

const columns: DataTableColumn<NewsItem>[] = [
    {
        key: 'title',
        label: 'Tiêu đề',
        render: (item) => (
            <Stack gap={2}>
                <Text size="sm" fw={600} lineClamp={1}>{item.title}</Text>
                <Text size="xs" c="dimmed">{item.category}</Text>
            </Stack>
        ),
    },
    {
        key: 'author',
        label: 'Tác giả',
        render: (item) => <Text size="sm">{item.author}</Text>,
    },
    {
        key: 'status',
        label: 'Trạng thái',
        render: (item) => {
            const status = getStatus(item.status);

            return <Badge color={status.color} variant="light">{status.label}</Badge>;
        },
    },
    {
        key: 'views',
        label: 'Lượt xem',
        align: 'right',
        render: (item) => (
            <Text size="sm" className="tabular-nums">{numberFormat.format(item.views)}</Text>
        ),
    },
    {
        key: 'createdAt',
        label: 'Ngày tạo',
        render: (item) => <Text size="sm" c="dimmed">{formatDate(item.createdAt)}</Text>,
    },
];

export default function RecentNewsTable({ items }: RecentNewsTableProps) {
    return (
        <Paper withBorder radius="lg" className="overflow-hidden bg-white">
            <Stack gap={4} p="lg">
                <Title order={4}>Tin tức gần đây</Title>
                <Text size="sm" c="dimmed">Nội dung mới được cập nhật trong hệ thống</Text>
            </Stack>
            <DataTable
                columns={columns}
                rows={items}
                getRowKey={(item) => item.id}
                emptyTitle="Chưa có tin tức để hiển thị."
                minWidth={680}
            />
        </Paper>
    );
}
