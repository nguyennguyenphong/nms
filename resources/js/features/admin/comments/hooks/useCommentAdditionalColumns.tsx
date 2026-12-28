import { Badge } from '@mantine/core';
import type { DataTableColumn } from 'mantine-datatable';

import type { CommentItem } from '@/features/admin/comments/types';
import { useTranslation } from '@/shared/i18n';

export default function useCommentAdditionalColumns(): DataTableColumn<CommentItem>[] {
    const { t } = useTranslation();

    const targetLabels: Record<string, string> = {
        temple_news: t('comments.targetTypes.temple_news'),
        temple_event: t('comments.targetTypes.temple_event'),
        retreat: t('comments.targetTypes.retreat'),
        dharma_voice: t('comments.targetTypes.dharma_voice'),
        temple_scripture: t('comments.targetTypes.temple_scripture'),
        temple_gallery: t('comments.targetTypes.temple_gallery'),
        charity_activity: t('comments.targetTypes.charity_activity'),
    };

    return [
        {
            accessor: 'user_name',
            title: t('comments.user'),
            toggleable: true,
            render: (record) => String(record.user_name ?? '-'),
        },
        {
            accessor: 'commentable_type',
            title: t('comments.targetType'),
            sortable: true,
            toggleable: true,
            render: (record) => {
                const key = String(record.commentable_type ?? '');
                return (
                    <Badge variant="light" color="indigo">
                        {targetLabels[key] ?? key}
                    </Badge>
                );
            },
        },
        {
            accessor: 'commentable_id',
            title: t('comments.targetId'),
            toggleable: true,
            defaultToggle: false,
            render: (record) => String(record.commentable_id ?? '-'),
        },
        {
            accessor: 'is_pinned',
            title: t('comments.isPinned'),
            sortable: true,
            toggleable: true,
            defaultToggle: false,
            render: (record) => (
                <Badge
                    color={record.is_pinned ? 'blue' : 'gray'}
                    variant="light"
                >
                    {record.is_pinned
                        ? t('comments.pinnedYes')
                        : t('comments.pinnedNo')}
                </Badge>
            ),
        },
        {
            accessor: 'like_count',
            title: t('comments.likeCount'),
            sortable: true,
            toggleable: true,
            defaultToggle: false,
            render: (record) => String(record.like_count ?? 0),
        },
        {
            accessor: 'spam_reason',
            title: t('comments.spamReason'),
            toggleable: true,
            defaultToggle: false,
            render: (record) => String(record.spam_reason ?? '-'),
        },
        {
            accessor: 'approved_by_name',
            title: t('comments.approvedBy'),
            toggleable: true,
            defaultToggle: false,
            render: (record) => String(record.approved_by_name ?? '-'),
        },
        {
            accessor: 'approved_at',
            title: t('comments.approvedAt'),
            toggleable: true,
            defaultToggle: false,
            render: (record) => String(record.approved_at ?? '-'),
        },
    ];
}
