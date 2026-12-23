import { Badge, type BadgeProps } from '@mantine/core';

interface StatusBadgeProps extends Omit<BadgeProps, 'color' | 'children'> {
    status: string;
    labels?: Record<string, string>;
}

const statusColors: Record<string, string> = {
    active: 'green',
    approved: 'green',
    archived: 'gray',
    assigned: 'cyan',
    cancelled: 'gray',
    clicked: 'teal',
    completed: 'green',
    confirmed: 'teal',
    delivered: 'green',
    draft: 'gray',
    error: 'red',
    failed: 'red',
    in_progress: 'blue',
    inactive: 'gray',
    ongoing: 'blue',
    opened: 'indigo',
    pending: 'yellow',
    planned: 'yellow',
    published: 'blue',
    refunded: 'gray',
    rejected: 'red',
    scheduled: 'cyan',
    sending: 'blue',
    sent: 'cyan',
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
