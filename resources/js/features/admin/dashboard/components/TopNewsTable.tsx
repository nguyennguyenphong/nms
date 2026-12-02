import { Badge, Stack, Text, Title } from '@mantine/core';
import { Link } from '@inertiajs/react';

import type { NewsItem } from '@/features/admin/dashboard/types';
import DataTable, { type DataTableColumn } from '@/shared/ui/data-display/DataTable';
import SectionCard from '@/shared/ui/layout/SectionCard';
import { Icon } from '@/shared/ui/icons/Icon';

interface TopNewsTableProps {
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
        accessor: 'id',
        title: 'MÃ BÀI VIẾT',
        render: (item) => (
            <Text size="sm" fw={600} c="dimmed">
                #{item.id}
            </Text>
        ),
    },
    {
        accessor: 'title',
        title: 'TIÊU ĐỀ',
        render: (item) => (
            <Link
                className="font-medium text-slate-800 no-underline hover:text-blue-700"
                href={item.detailUrl}
            >
                {item.title}
            </Link>
        ),
    },
    {
        accessor: 'status',
        title: 'TRẠNG THÁI',
        render: (item) => {
            const status = getStatus(item.status);

            return (
                <Badge color={status.color} variant="light" radius="xl">
                    {status.label}
                </Badge>
            );
        },
    },
    {
        accessor: 'publishedAt',
        title: 'NGÀY ĐĂNG',
        render: (item) => (
            <Text size="sm" c="dimmed">
                {formatDate(item.publishedAt ?? item.createdAt)}
            </Text>
        ),
    },
    {
        accessor: 'views',
        title: 'SỐ LƯỢT XEM',
        textAlign: 'right',
        render: (item) => (
            <span className="inline-flex items-center justify-end gap-1 font-semibold tabular-nums text-blue-700">
                <Icon name="eye" size={15} />
                {numberFormat.format(item.views)}
            </span>
        ),
    },
];

export default function TopNewsTable({ items }: TopNewsTableProps) {
    return (
        <SectionCard>
            <Stack gap={4} p="md" className="border-b border-slate-100">
                <Title order={4}>Top 10 bài viết có lượt xem cao nhất</Title>
                <Text size="sm" c="dimmed">
                    Xếp hạng theo tổng lượt đọc của độc giả
                </Text>
            </Stack>
            <DataTable
                columns={columns}
                records={items}
                idAccessor="id"
                emptyTitle="Chưa có bài viết nào."
                minWidth={720}
            />
        </SectionCard>
    );
}
