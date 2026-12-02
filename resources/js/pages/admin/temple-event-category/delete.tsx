import { Link, useForm } from '@inertiajs/react';
import { Alert, List, Stack, Text } from '@mantine/core';
import { IconAlertTriangle } from '@tabler/icons-react';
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
            <Stack gap="lg">
                <PageHeader
                    title={labels.delete_title}
                    breadcrumbs={[
                        { label: labels.admin_area },
                        { label: labels.title, href: urls.index },
                        { label: labels.delete_title },
                    ]}
                />

                <SectionCard>
                    <Stack gap="md">
                        <Alert
                            color="red"
                            icon={<IconAlertTriangle size={18} />}
                            title={item.event_category_name}
                        >
                            {labels.delete_warning}
                        </Alert>
                        <div>
                            <Text fw={600} mb="xs">{labels.delete_events} ({events.length})</Text>
                            {events.length > 0 ? (
                                <List withPadding>
                                    {events.map((event) => (
                                        <List.Item key={event.id}>{event.title}</List.Item>
                                    ))}
                                </List>
                            ) : (
                                <Text size="sm" c="dimmed">{labels.delete_empty}</Text>
                            )}
                        </div>
                        <div className="flex flex-wrap justify-end gap-3">
                            <Link
                                href={urls.index}
                                className="inline-flex h-9 items-center rounded-md border border-slate-300 px-4 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
                            >
                                {labels.delete_cancel}
                            </Link>
                            <AppButton
                                color="red"
                                loading={form.processing}
                                onClick={() => setConfirmOpened(true)}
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
