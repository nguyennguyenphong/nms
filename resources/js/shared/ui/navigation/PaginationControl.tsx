import { Group, Pagination, Text, type PaginationProps } from '@mantine/core';

interface PaginationControlProps extends PaginationProps {
    totalItems?: number;
    itemLabel?: string;
    locale?: string;
}

export default function PaginationControl({
    totalItems,
    itemLabel = 'kết quả',
    locale = 'vi-VN',
    ...props
}: PaginationControlProps) {
    return (
        <Group justify="space-between" gap="sm" wrap="wrap">
            {totalItems !== undefined && (
                <Text size="sm" c="dimmed">
                    {totalItems.toLocaleString(locale)} {itemLabel}
                </Text>
            )}
            <Pagination size="sm" radius="md" {...props} />
        </Group>
    );
}
