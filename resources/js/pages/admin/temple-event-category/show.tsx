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
            <Stack gap="md">
                <PageHeader
                    title={labels.edit_title}
                    description={labels.form_description}
                    breadcrumbs={[
                        { label: labels.admin_area },
                        { label: labels.title, href: urls.index },
                        { label: item.event_category_name },
                    ]}
                />
                <CategoryForm
                    item={item}
                    labels={labels}
                    indexUrl={urls.index}
                    actionUrl={urls.update}
                    deleteUrl={urls.deleteConfirmation}
                />
            </Stack>
        </AdminLayout>
    );
}
