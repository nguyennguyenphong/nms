import { Group, Pagination, Text, type PaginationProps } from '@mantine/core';

import { useTranslation } from '@/shared/i18n';
import { useSystemFormat } from '@/shared/utils/systemFormat';

interface PaginationControlProps extends PaginationProps {
    totalItems?: number;
    itemLabel?: string;
    locale?: string;
}

export default function PaginationControl({
    totalItems,
    itemLabel,
    locale: _locale = 'vi-VN',
    ...props
}: PaginationControlProps) {
    const { t } = useTranslation();
    const { formatNumber } = useSystemFormat();

    return (
        <Group justify="space-between" gap="sm" wrap="wrap">
            {totalItems !== undefined && (
                <Text size="sm" c="dimmed">
                    {formatNumber(totalItems)} {itemLabel ?? t('table.resultsLabel')}
                </Text>
            )}
            <Pagination size="sm" radius="md" {...props} />
        </Group>
    );
}
