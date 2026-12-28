import { Link } from '@inertiajs/react';
import { Badge } from '@mantine/core';
import type { DataTableColumn } from 'mantine-datatable';

import type { CommentItem } from '@/features/admin/comments/types';
import { useTranslation } from '@/shared/i18n';

export default function useCommentColumns(): DataTableColumn<CommentItem>[] {
    const { t } = useTranslation();

    return [
        {
            accessor: 'content',
            title: t('comments.content'),
            sortable: true,
            toggleable: false,
            render: (record) => {
                const text = String(record.content ?? '#' + record.id);
                const truncated =
                    text.length > 90 ? `${text.slice(0, 90)}...` : text;

                return (
                    <Link
                        href={record.urls.show}
                        style={{
                            fontWeight: 600,
                            color: 'var(--mantine-color-blue-6)',
                            textDecoration: 'none',
                        }}
                    >
                        {truncated}
                    </Link>
                );
            },
        },
        {
            accessor: 'is_approved',
            title: t('comments.status'),
            sortable: true,
            toggleable: true,
            render: (record) => (
                <Badge
                    color={record.is_approved ? 'green' : 'orange'}
                    variant="light"
                >
                    {record.is_approved
                        ? t('comments.statusApproved')
                        : t('comments.statusPending')}
                </Badge>
            ),
        },
        {
            accessor: 'is_spam',
            title: t('comments.spamStatus'),
            sortable: true,
            toggleable: true,
            render: (record) => (
                <Badge
                    color={record.is_spam ? 'red' : 'gray'}
                    variant="light"
                >
                    {record.is_spam
                        ? t('comments.spamFlag')
                        : t('comments.cleanFlag')}
                </Badge>
            ),
        },
    ];
}
