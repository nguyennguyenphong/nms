import { Stack } from '@mantine/core';

import type {
    EventStatusOption,
    EventTypeOption,
    TempleEvent,
    TempleEventCategoryOption,
    TempleEventUrls,
} from '@/features/admin/temple-event/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import TempleEventForm from '@/features/admin/temple-event/components/TempleEventForm/TempleEventForm';
import { useTranslation } from "@/shared/i18n";

interface TempleEventShowProps {
    item: TempleEvent;
    categories: TempleEventCategoryOption[];
    eventTypes: EventTypeOption[];
    eventStatuses: EventStatusOption[];
    urls: TempleEventUrls & { update: string; deleteConfirmation: string };
}

export default function TempleEventShow({
    item,
    categories,
    eventTypes,
    eventStatuses,
    urls,
}: TempleEventShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t("layout.sidebar.showEventTitle", { name: item.title })}>
            <Stack gap="md">
                <PageHeader
                    title={t("pageHeader.templeEventTitle", { name: item.title })}
                    description={t("pageHeader.templeEventDescription")}
                    breadcrumbs={[
                        { label: t("pageHeader.breadcrumbs.dashboard") },
                        { label: t("pageHeader.breadcrumbs.templeEvent"), href: urls.index },
                        { label: item.title },
                    ]}
                />
                <TempleEventForm
                    item={item}
                    categories={categories}
                    eventTypes={eventTypes}
                    eventStatuses={eventStatuses}
                    indexUrl={urls.index}
                    actionUrl={urls.update}
                    deleteUrl={urls.deleteConfirmation}
                />
            </Stack>
        </AdminLayout>
    );
}
