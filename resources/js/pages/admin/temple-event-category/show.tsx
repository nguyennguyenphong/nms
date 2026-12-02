import { Link } from '@inertiajs/react';
import { Stack } from '@mantine/core';

import CategoryForm from '@/features/admin/temple-event-category/components/CategoryForm';
import type {
    EventCategory,
    EventCategoryLabels,
    EventCategoryUrls,
} from '@/features/admin/temple-event-category/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface EventCategoryShowProps {
    item: EventCategory;
    urls: EventCategoryUrls & { update: string; deleteConfirmation: string };
    labels: EventCategoryLabels;
}

export default function EventCategoryShow({
    item,
    urls,
    labels,
}: EventCategoryShowProps) {
    return (
        <AdminLayout title={labels.edit_title}>
            <Stack gap="lg">
                <PageHeader
                    title={labels.edit_title}
                    description={labels.form_description}
                    breadcrumbs={[
                        { label: labels.admin_area },
                        { label: labels.title, href: urls.index },
                        { label: item.event_category_name },
                    ]}
                    actions={
                        <Link
                            href={urls.deleteConfirmation}
                            className="inline-flex h-9 items-center rounded-md bg-red-50 px-4 text-sm font-medium text-red-700 transition hover:bg-red-100"
                        >
                            {labels.delete}
                        </Link>
                    }
                />
                <CategoryForm
                    item={item}
                    labels={labels}
                    indexUrl={urls.index}
                    actionUrl={urls.update}
                />
            </Stack>
        </AdminLayout>
    );
}
