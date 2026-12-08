import { Link } from '@inertiajs/react';
import { Anchor, Badge, Group } from '@mantine/core';
import { useMemo } from 'react';

import type { DharmaVoice } from '@/features/admin/dharma-voice/types';
import { useTranslation } from '@/shared/i18n';
import AppActionIcon from '@/shared/ui/actions/AppActionIcon';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';
import { Icon } from '@/shared/ui/icons/Icon';
import AppTooltip from '@/shared/ui/overlays/Tooltip';

interface UseDharmaVoiceAdditionalColumnsProps {
    onEdit: (voice: DharmaVoice) => void;
    onDelete: (voice: DharmaVoice) => void;
}

const STATUS_BADGE_COLORS: Record<string, string> = {
    published: 'green',
    draft: 'yellow',
    archived: 'red',
};

export default function useDharmaVoiceAdditionalColumns({
    onEdit,
    onDelete,
}: UseDharmaVoiceAdditionalColumnsProps): DataTableColumn<DharmaVoice>[] {
    const { t } = useTranslation();

    return useMemo(
        () => [
            {
                accessor: 'category_name',
                title: t('dharmaVoice.category'),
                sortable: false,
                toggleable: true,
                render: (voice) =>
                    voice.category_name && voice.category_url ? (
                        <Anchor
                            component={Link}
                            href={voice.category_url}
                            size="sm"
                            fw={500}
                            onClick={(e) => e.stopPropagation()}
                        >
                            {voice.category_name}
                        </Anchor>
                    ) : (
                        voice.category_name || '—'
                    ),
            },
            {
                accessor: 'monastic_name',
                title: t('dharmaVoice.monastic'),
                sortable: false,
                toggleable: true,
                render: (voice) => voice.monastic_name || '—',
            },
            {
                accessor: 'type',
                title: t('dharmaVoice.type'),
                sortable: true,
                toggleable: true,
                render: (voice) => voice.type_label || voice.type,
            },
            {
                accessor: 'duration',
                title: t('dharmaVoice.duration'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (voice) => voice.duration_formatted || '—',
            },
            {
                accessor: 'view_count',
                title: t('dharmaVoice.viewCount'),
                textAlign: 'center',
                sortable: true,
                toggleable: true,
            },
            {
                accessor: 'is_featured',
                title: t('dharmaVoice.isFeatured'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                render: (voice) => (
                    <Badge
                        variant="light"
                        color={voice.is_featured ? 'blue' : 'gray'}
                    >
                        {voice.is_featured
                            ? t('dharmaVoice.featured')
                            : t('dharmaVoice.normal')}
                    </Badge>
                ),
            },
            {
                accessor: 'status',
                title: t('dharmaVoice.status'),
                sortable: true,
                toggleable: true,
                render: (voice) => (
                    <Badge
                        variant="light"
                        color={STATUS_BADGE_COLORS[voice.status] ?? 'gray'}
                    >
                        {voice.status_label || voice.status}
                    </Badge>
                ),
            },
            {
                accessor: 'created_at',
                title: t('dharmaVoice.createdAt'),
                sortable: true,
                toggleable: true,
                defaultToggle: false,
                render: (voice) => voice.created_at || '—',
            },
            {
                accessor: 'creator_name',
                title: t('dharmaVoice.createdBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (voice) => voice.creator_name || '—',
            },
            {
                accessor: 'updated_at',
                title: t('dharmaVoice.updatedAt'),
                sortable: true,
                toggleable: true,
                render: (voice) => voice.updated_at || '—',
            },
            {
                accessor: 'updater_name',
                title: t('dharmaVoice.updatedBy'),
                sortable: false,
                toggleable: true,
                defaultToggle: false,
                render: (voice) => voice.updater_name || '—',
            },
            {
                accessor: 'actions',
                title: t('dharmaVoice.actions'),
                textAlign: 'right',
                toggleable: false,
                render: (voice) => (
                    <Group justify="flex-end" gap="xs" wrap="nowrap">
                        <AppTooltip
                            label={t('overlay.tooltip.edit')}
                            position="top"
                            withArrow
                        >
                            <AppActionIcon
                                variant="light"
                                title={t('actions.edit')}
                                onClick={() => onEdit(voice)}
                                aria-label={`${t('actions.edit')}: ${voice.title}`}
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
                                onClick={() => onDelete(voice)}
                                color="red"
                                aria-label={`${t('actions.delete')}: ${voice.title}`}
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
