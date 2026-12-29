import { Breadcrumbs, Text } from '@mantine/core';
import { Link } from '@inertiajs/react';

import { useTranslation } from '@/shared/i18n';

export interface BreadcrumbItem {
    label: string;
    href?: string;
}

interface PageBreadcrumbsProps {
    items: BreadcrumbItem[];
}

export default function PageBreadcrumbs({ items }: PageBreadcrumbsProps) {
    const { t } = useTranslation();

    return (
        <Breadcrumbs separator="›" aria-label={t('table.breadcrumbLabel')}>
            {items.map((item, index) => (
                item.href && index < items.length - 1 ? (
                    <Link
                        key={`${item.label}-${index}`}
                        href={item.href}
                        className="text-sm text-slate-500 transition hover:text-blue-700"
                    >
                        {item.label}
                    </Link>
                ) : (
                    <Text
                        key={`${item.label}-${index}`}
                        size="sm"
                        c={index === items.length - 1 ? 'dark' : 'dimmed'}
                        fw={index === items.length - 1 ? 600 : 400}
                    >
                        {item.label}
                    </Text>
                )
            ))}
        </Breadcrumbs>
    );
}
