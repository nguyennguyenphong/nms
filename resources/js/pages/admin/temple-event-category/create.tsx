import { router } from '@inertiajs/react';
import { Stack } from '@mantine/core';

import CategoryForm from '@/features/admin/temple-event-category/components/CategoryForm';
import type { EventCategoryLabels, EventCategoryUrls } from '@/features/admin/temple-event-category/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import { Icon } from '@/shared/ui/icons/Icon';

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
                    actions={
                        <AppButton
                            onClick={() => router.visit(urls.create ?? urls.index)}
                            aria-label={labels.create}
                            leftSection={<Icon name="arrowLeft" size={17} />}
                        >
                            {labels.back_to_list}
                        </AppButton>
                    }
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
