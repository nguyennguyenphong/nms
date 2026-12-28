import { Link } from '@inertiajs/react';
import { Badge } from '@mantine/core';
import type { DataTableColumn } from 'mantine-datatable';

import type { FaqItem } from '@/features/admin/faqs/types';
import { useTranslation } from '@/shared/i18n';

export default function useFaqColumns(): DataTableColumn<FaqItem>[] {
    const { t } = useTranslation();

    return [
        {
            accessor: 'question',
            title: t('faqs.question'),
            sortable: true,
            toggleable: false,
            render: (record) => (
                <Link
                    href={record.urls.show}
                    style={{
                        fontWeight: 600,
                        color: 'var(--mantine-color-blue-6)',
                        textDecoration: 'none',
                    }}
                >
                    {String(record.question ?? '#' + record.id)}
                </Link>
            ),
        },
        {
            accessor: 'answer_status',
            title: t('faqs.answerStatus'),
            toggleable: true,
            render: (record) => {
                const hasAnswer =
                    typeof record.answer === 'string' &&
                    record.answer.trim() !== '';
                return (
                    <Badge
                        color={hasAnswer ? 'green' : 'orange'}
                        variant="light"
                    >
                        {hasAnswer
                            ? t('faqs.answeredStatus')
                            : t('faqs.pendingAnswer')}
                    </Badge>
                );
            },
        },
        {
            accessor: 'show_on_website',
            title: t('faqs.showOnWebsite'),
            sortable: true,
            toggleable: true,
            render: (record) => (
                <Badge
                    color={record.show_on_website ? 'teal' : 'yellow'}
                    variant="light"
                >
                    {record.show_on_website
                        ? t('faqs.websiteVisible')
                        : t('faqs.websiteHidden')}
                </Badge>
            ),
        },
        {
            accessor: 'is_active',
            title: t('faqs.status'),
            sortable: true,
            toggleable: true,
            render: (record) => (
                <Badge
                    color={record.is_active ? 'green' : 'gray'}
                    variant="light"
                >
                    {record.is_active
                        ? t('faqs.statusActive')
                        : t('faqs.statusInactive')}
                </Badge>
            ),
        },
    ];
}
