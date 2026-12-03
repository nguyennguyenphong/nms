import { router, useForm } from '@inertiajs/react';
import { List, Stack } from '@mantine/core';
import { useState } from 'react';

import type {
    EventCategory,
    EventCategoryLabels,
    EventCategoryUrls,
} from '@/features/admin/temple-event-category/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppButton from '@/shared/ui/actions/AppButton';
import ConfirmDialog from '@/shared/ui/overlays/ConfirmDialog';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import SectionCard from '@/shared/ui/layout/SectionCard';
import { Icon } from '@/shared/ui/icons/Icon';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import AppText from '@/shared/ui/typography/AppText';

interface EventCategoryDeleteProps {
    item: EventCategory;
    events: Array<{ id: number; title: string }>;
    urls: EventCategoryUrls & { delete: string };
    labels: EventCategoryLabels;
}

export default function EventCategoryDelete({
    item,
    events,
    urls,
    labels,
}: EventCategoryDeleteProps) {
    const [confirmOpened, setConfirmOpened] = useState(false);
    const form = useForm({});

    function removeCategory() {
        form.delete(urls.delete);
    }

    return (
        <AdminLayout title={labels.delete_title}>
            <Stack gap="md">
                <PageHeader
                    title={labels.delete_title}
                    description={labels.delete_description}
                    breadcrumbs={[
                        { label: labels.admin_area },
                        { label: labels.title, href: urls.index },
                        { label: labels.delete_title },
                    ]}
                />

                <SectionCard>
                    <Stack gap="md">
                        <FeedbackAlert
                            color="red"
                            icon={<Icon name="alertTriangle" size={18} />}
                            title={item.event_category_name}
                        >
                            {labels.delete_warning}
                        </FeedbackAlert>
                        <div>
                            <AppText fw={600} mb="xs">{labels.delete_events} ({events.length})</AppText>
                            {events.length > 0 ? (
                                <List withPadding>
                                    {events.map((event) => (
                                        <List.Item key={event.id}>{event.title}</List.Item>
                                    ))}
                                </List>
                            ) : (
                                <AppText size="sm" c="dimmed">{labels.delete_empty}</AppText>
                            )}
                        </div>
                        <div className="flex flex-wrap justify-end gap-3">
                            <AppButton
                                onClick={() => router.visit(urls.index)}
                                aria-label={labels.delete_cancel}
                                variant="default"
                                leftSection={<Icon name="arrowLeft" size={16} />}
                            >
                                {labels.delete_cancel}
                            </AppButton>
                            <AppButton
                                color="red"
                                loading={form.processing}
                                onClick={() => setConfirmOpened(true)}
                                leftSection={<Icon name="trash" size={16} />}
                            >
                                {labels.delete_confirm}
                            </AppButton>
                        </div>
                    </Stack>
                </SectionCard>
            </Stack>
            <ConfirmDialog
                opened={confirmOpened}
                title={labels.delete_title}
                message={labels.delete_warning}
                confirmLabel={labels.delete_confirm}
                cancelLabel={labels.delete_cancel}
                loading={form.processing}
                onClose={() => setConfirmOpened(false)}
                onConfirm={removeCategory}
            />
        </AdminLayout>
    );
}
