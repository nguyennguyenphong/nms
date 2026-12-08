import { Group } from '@mantine/core';
import { useMemo } from 'react';

import type { ScriptureCategory } from '@/features/admin/temple-scripture-category/types';
import { useTranslation } from '@/shared/i18n';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import StatusBadge from '@/shared/ui/data-display/StatusBadge';
import { Icon } from '@/shared/ui/icons/Icon';
import AppTooltip from '@/shared/ui/overlays/Tooltip';

interface UseScriptureCategoryAdditionalColumnsProps {
    onEdit: (category: ScriptureCategory) => void;
    onDelete: (category: ScriptureCategory) => void;
}

export default function useScriptureCategoryAdditionalColumns({
    onEdit,
    onDelete,
}: UseScriptureCategoryAdditionalColumnsProps): DataTableColumn<ScriptureCategory>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'parent_name',
                title: t('templeScriptureCategory.parentCategory'),
                sortable: false,
                toggleable: true,
                render: (category) => category.parent_name || '—',
            },
            {
                accessor: 'slug',
                title: t('templeScriptureCategory.slug'),
                sortable: true,
                toggleable: true,
                render: (category) => category.slug || '—',
            },
            {
                accessor: 'display_order',
                title: t('templeScriptureCategory.displayOrder'),
                textAlign: 'center',
                sortable: true,
                toggleable: true,
            },
            {
                accessor: 'is_active',
                title: t('templeScriptureCategory.active'),
                sortable: true,
                toggleable: true,
                render: (category) => (
                    <StatusBadge
                        status={category.is_active ? 'active' : 'inactive'}
                        labels={{
                            active: t('stats.active'),
                            inactive: t('stats.hidden'),
                        }}
                    />
                ),
            },
            {
                accessor: 'created_at',
                title: t('templeScriptureCategory.createdAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                render: (category) => category.created_at || '—',
            },
            {
                accessor: 'creator_name',
                title: t('templeScriptureCategory.createdBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (category) => category.creator_name || '—',
            },
            {
                accessor: 'updated_at',
                title: t('templeScriptureCategory.updatedAt'),
                sortable: true,
                toggleable: true,
                render: (category) => category.updated_at || '—',
            },
            {
                accessor: 'updater_name',
                title: t('templeScriptureCategory.updatedBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (category) => category.updater_name || '—',
            },
            {
                accessor: 'actions',
                title: t('templeScriptureCategory.actions'),
                textAlign: 'right',
                toggleable: false,
                render: (category) => (
                    <Group justify="flex-end" gap="xs" wrap="nowrap">
                        <AppTooltip
                            label={t('overlay.tooltip.edit')}
                            position="top"
                            withArrow
                        >
                            <AppActionIcon
                                variant="light"
                                title={t('actions.edit')}
                                onClick={() => onEdit(category)}
                                aria-label={`${t('actions.edit')}: ${category.scripture_category_name}`}
                            >
                                <Icon name="pencil" size={17} />
                            </AppActionIcon>
                        </AppTooltip>

                        <AppTooltip
                            label={t('overlay.tooltip.delete')}
                            position="top"
                            withArrow
                        >
                            <AppActionIcon
                                variant="light"
                                title={t('actions.delete')}
                                onClick={() => onDelete(category)}
                                color="red"
                                aria-label={`${t('actions.delete')}: ${category.scripture_category_name}`}
                            >
                                <Icon name="trash" size={17} />
                            </AppActionIcon>
                        </AppTooltip>
                    </Group>
                ),
            },
        ],
        [t, onEdit, onDelete],
    );
}
