import { Group, Pagination, Text, type PaginationProps } from '@mantine/core';

interface PaginationControlProps extends PaginationProps {
    totalItems?: number;
    itemLabel?: string;
}

export default function PaginationControl({
    totalItems,
    itemLabel = 'kết quả',
    ...props
}: PaginationControlProps) {
    return (
        <Group justify="space-between" gap="sm" wrap="wrap">
            {totalItems !== undefined && (
                <Text size="sm" c="dimmed">
                    {totalItems.toLocaleString('vi-VN')} {itemLabel}
                </Text>
            )}
            <Pagination size="sm" radius="md" {...props} />
        </Group>
    );
}
