import { Badge } from '@mantine/core';
import type { DataTableColumn } from 'mantine-datatable';

import type { FaqItem } from '@/features/admin/faqs/types';
import { useTranslation } from '@/shared/i18n';

export default function useFaqAdditionalColumns(): DataTableColumn<FaqItem>[] {
    const { t } = useTranslation();

    const categoryLabels: Record<string, string> = {
        general: t('faqs.categories.general'),
        visiting: t('faqs.categories.visiting'),
        retreat: t('faqs.categories.retreat'),
        refuge: t('faqs.categories.refuge'),
        dharma: t('faqs.categories.dharma'),
        volunteer: t('faqs.categories.volunteer'),
        donation: t('faqs.categories.donation'),
        memorial: t('faqs.categories.memorial'),
        other: t('faqs.categories.other'),
    };

    return [
        {
            accessor: 'category',
            title: t('faqs.category'),
            sortable: true,
            toggleable: true,
            render: (record) => {
                const key = String(record.category ?? 'general');
                return (
                    <Badge variant="light" color="indigo">
                        {categoryLabels[key] ?? key}
                    </Badge>
                );
            },
        },
        {
            accessor: 'asker_email',
            title: t('faqs.askerEmail'),
            toggleable: true,
            defaultToggle: false,
            render: (record) => String(record.asker_email ?? '-'),
        },
        {
            accessor: 'is_featured',
            title: t('faqs.isFeatured'),
            toggleable: true,
            defaultToggle: false,
            render: (record) => (
                <Badge
                    color={record.is_featured ? 'orange' : 'gray'}
                    variant="light"
                >
                    {record.is_featured
                        ? t('faqs.statusActive')
                        : t('faqs.statusInactive')}
                </Badge>
            ),
        },
        {
            accessor: 'email_sent_at',
            title: t('faqs.emailSentAt'),
            toggleable: true,
            defaultToggle: false,
            render: (record) =>
                record.email_sent_at
                    ? String(record.email_sent_at)
                    : t('faqs.notSent'),
        },
        {
            accessor: 'display_order',
            title: t('faqs.displayOrderShort'),
            sortable: true,
            toggleable: true,
            defaultToggle: false,
            render: (record) => String(record.display_order ?? 0),
        },
        {
            accessor: 'slug',
            title: t('faqs.slug'),
            toggleable: true,
            defaultToggle: false,
            render: (record) => String(record.slug ?? '-'),
        },
    ];
}
