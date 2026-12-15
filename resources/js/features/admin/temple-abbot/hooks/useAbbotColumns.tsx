import { Avatar, Group, Stack } from '@mantine/core';
import { useMemo } from 'react';

import type { TempleAbbotItem } from '@/features/admin/temple-abbot/types';
import { useTranslation } from '@/shared/i18n';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import AppText from '@/shared/ui/typography/AppText';

interface UseAbbotColumnsOptions {
    page: number;
    perPage: number;
}

function resolveAvatarUrl(path: string | null): string | undefined {
    if (!path) {
        return undefined;
    }

    if (path.startsWith('http://') || path.startsWith('https://') || path.startsWith('/')) {
        return path;
    }

    return `/${path}`;
}

export function useAbbotColumns({
    page,
    perPage,
}: UseAbbotColumnsOptions): DataTableColumn<TempleAbbotItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'index',
                title: t('templeAbbot.table.index'),
                width: 68,
                textAlign: 'center',
                toggleable: false,
                render: (_row, index) => (page - 1) * perPage + index + 1,
            },
            {
                accessor: 'dharma_name',
                title: t('templeAbbot.table.dharmaName'),
                sortable: true,
                toggleable: false,
                render: (row) => (
                    <Group gap="sm" wrap="nowrap">
                        <Avatar
                            src={resolveAvatarUrl(row.avatar_abbot ?? row.avatar)}
                            alt={row.dharma_name}
                            radius="xl"
                            size="md"
                        >
                            {row.dharma_name.slice(0, 2).toUpperCase()}
                        </Avatar>
                        <Stack gap={2} miw={0}>
                            <AppText fw={600} size="sm" truncate>
                                {row.dharma_name}
                            </AppText>
                            {row.full_name && (
                                <AppText size="xs" c="dimmed" truncate>
                                    {row.full_name}
                                </AppText>
                            )}
                        </Stack>
                    </Group>
                ),
            },
        ],
        [page, perPage, t],
    );
}
