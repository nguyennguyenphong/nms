import { router } from '@inertiajs/react';
import { Group } from '@mantine/core';
import { useMemo } from 'react';

import type { PageItem } from '@/features/admin/pages/types';
import { useTranslation } from '@/shared/i18n';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import { Icon } from '@/shared/ui/icons/Icon';
import AppTooltip from '@/shared/ui/overlays/Tooltip';

export function usePagesAdditionalColumns(): DataTableColumn<PageItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'meta_title',
                title: t('pages.table.metaTitle'),
                toggleable: true,
                defaultToggle: false,
                width: 220,
                render: (record) => record.meta_title || '—',
            },
            {
                accessor: 'created_at',
                title: t('pages.table.createdAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                width: 170,
                render: (record) => record.created_at || '—',
            },
            {
                accessor: 'created_by_name',
                title: t('pages.table.createdBy'),
                toggleable: true,
                defaultToggle: false,
                width: 150,
                render: (record) => record.created_by_name || '—',
            },
            {
                accessor: 'updated_at',
                title: t('pages.table.updatedAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: true,
                width: 170,
                render: (record) => record.updated_at || '—',
            },
            {
                accessor: 'updated_by_name',
                title: t('pages.table.updatedBy'),
                toggleable: true,
                defaultToggle: false,
                width: 150,
                render: (record) => record.updated_by_name || '—',
            },
            {
                accessor: 'actions',
                title: t('pages.table.actions'),
                width: 110,
                textAlign: 'center',
                toggleable: false,
                render: (record) => (
                    <Group gap="xs" justify="center" wrap="nowrap">
                        <AppTooltip label={t('actions.view')}>
                            <AppActionIcon
                                variant="light"
                                color="blue"
                                aria-label={t('actions.view')}
                                onClick={() => router.visit(record.urls.show)}
                            >
                                <Icon name="eye" size={16} />
                            </AppActionIcon>
                        </AppTooltip>
                        {record.urls.deleteConfirmation ? (
                            <AppTooltip label={t('actions.delete')}>
                                <AppActionIcon
                                    variant="light"
                                    color="red"
                                    aria-label={t('actions.delete')}
                                    onClick={() =>
                                        router.visit(
                                            record.urls.deleteConfirmation!,
                                        )
                                    }
                                >
                                    <Icon name="trash" size={16} />
                                </AppActionIcon>
                            </AppTooltip>
                        ) : null}
                    </Group>
                ),
            },
        ],
        [t],
    );
}
