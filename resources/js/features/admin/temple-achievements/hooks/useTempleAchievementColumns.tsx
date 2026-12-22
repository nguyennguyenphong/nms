import { Link } from '@inertiajs/react';
import { type ComponentProps, useMemo } from 'react';

import type { TempleAchievementItem } from '@/features/admin/temple-achievements/types';
import { useTranslation } from '@/shared/i18n';
import { AppGroup, StatusBadge } from '@/shared/ui';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import { Icon } from '@/shared/ui/icons/Icon';
import { iconMap } from '@/shared/ui/icons/mapping';

type IconName = ComponentProps<typeof Icon>['name'];

export function useTempleAchievementColumns(): DataTableColumn<TempleAchievementItem>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'achievement_name',
                title: t('templeAchievements.name'),
                sortable: true,
                toggleable: false,
                width: 240,
                render: (record) => (
                    <Link
                        href={record.urls.show}
                        style={{
                            fontWeight: 600,
                            color: 'var(--mantine-color-blue-6)',
                            textDecoration: 'none',
                        }}
                    >
                        {record.achievement_name}
                    </Link>
                ),
            },
            {
                accessor: 'achievement_icon',
                title: t('templeAchievements.icon'),
                sortable: false,
                toggleable: true,
                defaultToggle: true,
                width: 150,
                render: (record) => {
                    const iconName = record.achievement_icon ?? '';
                    const color = record.achievement_icon_color || '#228be6';
                    if (iconName && Object.hasOwn(iconMap, iconName)) {
                        return (
                            <AppGroup gap="xs" wrap="nowrap">
                                <span style={{ color, display: 'inline-flex' }}>
                                    <Icon name={iconName as IconName} size={18} />
                                </span>
                                <span>{iconName}</span>
                            </AppGroup>
                        );
                    }

                    return iconName || '—';
                },
            },
            {
                accessor: 'display_order',
                title: t('templeAchievements.displayOrder'),
                sortable: true,
                toggleable: true,
                defaultToggle: true,
                width: 130,
                textAlign: 'center',
                render: (record) => record.display_order ?? 0,
            },
            {
                accessor: 'is_active',
                title: t('templeAchievements.status'),
                sortable: true,
                toggleable: true,
                defaultToggle: true,
                width: 130,
                render: (record) => (
                    <StatusBadge
                        status={record.is_active ? 'active' : 'inactive'}
                        labels={{
                            active: t('templeAchievements.active'),
                            inactive: t('templeAchievements.inactive'),
                        }}
                    />
                ),
            },
        ],
        [t],
    );
}
