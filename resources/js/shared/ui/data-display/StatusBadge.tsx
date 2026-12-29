import { Badge, type BadgeProps } from '@mantine/core';

import { useTranslation } from '@/shared/i18n';

interface StatusBadgeProps extends Omit<BadgeProps, 'color' | 'children'> {
    status: string;
    labels?: Record<string, string>;
}

const statusColors: Record<string, string> = {
    active: 'green',
    approved: 'green',
    archived: 'gray',
    assigned: 'cyan',
    cancelled: 'gray',
    clicked: 'teal',
    completed: 'green',
    confirmed: 'teal',
    delivered: 'green',
    draft: 'gray',
    error: 'red',
    failed: 'red',
    in_progress: 'blue',
    inactive: 'gray',
    ongoing: 'blue',
    opened: 'indigo',
    pending: 'yellow',
    planned: 'yellow',
    published: 'blue',
    refunded: 'gray',
    rejected: 'red',
    scheduled: 'cyan',
    sending: 'blue',
    sent: 'cyan',
};

export default function StatusBadge({
    status,
    labels,
    ...props
}: StatusBadgeProps) {
    const { t } = useTranslation();
    const key = status.toLocaleLowerCase('en-US');

    const defaultLabels: Record<string, string> = {
        active: t('stats.active'),
        approved: t('stats.approved'),
        archived: t('stats.archived'),
        draft: t('stats.draft'),
        inactive: t('stats.inactive'),
        pending: t('stats.pending'),
        published: t('stats.published'),
        rejected: t('stats.rejected'),
        scheduled: t('stats.scheduled'),
    };

    const resolvedLabels = labels ?? defaultLabels;

    return (
        <Badge
            color={statusColors[key] ?? 'gray'}
            variant="light"
            {...props}
        >
            {resolvedLabels[key] ?? status}
        </Badge>
    );
}
