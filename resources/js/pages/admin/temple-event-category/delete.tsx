import { useForm } from '@inertiajs/react';
import { List, Stack } from '@mantine/core';
import { useState } from 'react';

import type {
    EventCategory,
    EventCategoryUrls,
    RelatedEventSummary,
} from '@/features/admin/temple-event-category/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import AppActions from '@/shared/ui/actions/AppActions';
import ConfirmDialog from '@/shared/ui/overlays/ConfirmDialog';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import SectionCard from '@/shared/ui/layout/SectionCard';
import { Icon } from '@/shared/ui/icons/Icon';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import AppText from '@/shared/ui/typography/AppText';
import { useTranslation } from "@/shared/i18n";

interface EventCategoryDeleteProps {
    item: EventCategory;
    events: RelatedEventSummary[];
    urls: EventCategoryUrls & { delete: string };
}

export default function EventCategoryDelete({
    item,
    events,
    urls,
}: EventCategoryDeleteProps) {
    const { t } = useTranslation();
    const [confirmOpened, setConfirmOpened] = useState(false);
    const form = useForm({});

    function removeCategory() {
        form.delete(urls.delete);
    }

    return (
        <AdminLayout title={t("pageHeader.templeEventCategoryTitle", { name: item.event_category_name })}>
            <Stack gap="md">
                <PageHeader
                    title={t("pageHeader.templeEventCategoryDeleteTitle", { name: item.event_category_name })}
                    description={t("pageHeader.templeEventCategoryDeleteDescription", { name: item.event_category_name })}
                    breadcrumbs={[
                        { label: t("pageHeader.breadcrumbs.dashboard") },
                        { label: t("pageHeader.breadcrumbs.eventCategories"), href: urls.index },
                        { label: item.event_category_name },
                    ]}
                />

                <SectionCard>
                    <Stack gap="md">
                        <FeedbackAlert
                            color="red"
                            icon={<Icon name="alertTriangle" size={18} />}
                            title={t("pageHeader.templeEventCategoryDeleteTitle", { name: item.event_category_name })}
                        >
                            {t("pageHeader.templeEventCategoryDeleteDescription", { name: item.event_category_name })}
                        </FeedbackAlert>
                        <div>
                            <AppText fw={600} mb="xs">{t("templeEventCategory.templeEventCategoryDeleteEvents", { name: item.event_category_name })} ({events.length})</AppText>
                            {events.length > 0 ? (
                                <List withPadding>
                                    {events.map((event) => (
                                        <List.Item key={event.id}>{event.title}</List.Item>
                                    ))}
                                </List>
                            ) : (
                                <AppText size="sm" c="dimmed">{t("templeEventCategory.templeEventCategoryDeleteEmpty", { name: item.event_category_name })}</AppText>
                            )}
                        </div>
                    </Stack>
                </SectionCard>
                <AppActions
                    back={{ href: urls.index, label: t("actions.cancel") }}
                    save={false}
                    delete={{
                        show: true,
                        label: t("actions.delete"),
                        loading: form.processing,
                        variant: 'filled',
                        onClick: () => setConfirmOpened(true),
                    }}
                    scrollTopLabel={t("actions.scrollToTop")}
                />
            </Stack>
            <ConfirmDialog
                opened={confirmOpened}
                title={t("overlay.modal.deleteTitle")}
                message={t("overlay.modal.deleteMessage", { name: item.event_category_name })}
                confirmLabel={t("actions.delete")}
                cancelLabel={t("actions.cancel")}
                loading={form.processing}
                onClose={() => setConfirmOpened(false)}
                onConfirm={removeCategory}
            />
        </AdminLayout>
    );
}
