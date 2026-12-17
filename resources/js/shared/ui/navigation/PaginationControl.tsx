import { Group, Pagination, Text, type PaginationProps } from '@mantine/core';

import { useSystemFormat } from '@/shared/utils/systemFormat';

interface PaginationControlProps extends PaginationProps {
    totalItems?: number;
    itemLabel?: string;
    locale?: string;
}

export default function PaginationControl({
    totalItems,
    itemLabel = 'kết quả',
    locale: _locale = 'vi-VN',
    ...props
}: PaginationControlProps) {
    const { formatNumber } = useSystemFormat();

    return (
        <Group justify="space-between" gap="sm" wrap="wrap">
            {totalItems !== undefined && (
                <Text size="sm" c="dimmed">
                    {formatNumber(totalItems)} {itemLabel}
                </Text>
            )}
            <Pagination size="sm" radius="md" {...props} />
        </Group>
    );
}
