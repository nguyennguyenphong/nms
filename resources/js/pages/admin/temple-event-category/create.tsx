import { Stack } from '@mantine/core';

import CategoryForm from '@/features/admin/temple-event-category/components/CategoryForm';
import type { EventCategoryLabels, EventCategoryUrls } from '@/features/admin/temple-event-category/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface EventCategoryCreateProps {
    urls: EventCategoryUrls & { store: string };
    labels: EventCategoryLabels;
}

export default function EventCategoryCreate({
    urls,
    labels,
}: EventCategoryCreateProps) {
    return (
        <AdminLayout title={labels.create_title}>
            <Stack gap="md">
                <PageHeader
                    title={labels.create_title}
                    description={labels.form_description}
                    breadcrumbs={[
                        { label: labels.admin_area },
                        { label: labels.title, href: urls.index },
                        { label: labels.create_title },
                    ]}
                />
                <CategoryForm
                    labels={labels}
                    indexUrl={urls.index}
                    actionUrl={urls.store}
                />
            </Stack>
        </AdminLayout>
    );
}
