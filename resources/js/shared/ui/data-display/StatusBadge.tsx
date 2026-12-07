import { Badge, type BadgeProps } from '@mantine/core';

interface StatusBadgeProps extends Omit<BadgeProps, 'color' | 'children'> {
    status: string;
    labels?: Record<string, string>;
}

const statusColors: Record<string, string> = {
    active: 'green',
    approved: 'green',
    archived: 'gray',
    draft: 'gray',
    error: 'red',
    inactive: 'gray',
    pending: 'yellow',
    published: 'blue',
    rejected: 'red',
    scheduled: 'cyan',
};

const defaultLabels: Record<string, string> = {
    active: 'Đang hoạt động',
    approved: 'Đã duyệt',
    archived: 'Đã lưu trữ',
    draft: 'Bản nháp',
    inactive: 'Ngừng hoạt động',
    pending: 'Chờ xử lý',
    published: 'Đã xuất bản',
    rejected: 'Từ chối',
    scheduled: 'Đã lên lịch',
};

export default function StatusBadge({
    status,
    labels = defaultLabels,
    ...props
}: StatusBadgeProps) {
    const key = status.toLocaleLowerCase('en-US');

    return (
        <Badge
            color={statusColors[key] ?? 'gray'}
            variant="light"
            {...props}
        >
            {labels[key] ?? status}
        </Badge>
    );
}
