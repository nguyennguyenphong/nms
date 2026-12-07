import { Stack } from '@mantine/core';

import type {
    EventStatusOption,
    EventTypeOption,
    TempleContact,
    TempleEventCategoryOption,
    TempleEventUrls,
} from '@/features/admin/temple-event/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import TempleEventForm from '@/features/admin/temple-event/components/TempleEventForm/TempleEventForm';
import { useTranslation } from "@/shared/i18n";

interface TempleEventCreateProps {
    categories: TempleEventCategoryOption[];
    eventTypes: EventTypeOption[];
    eventStatuses: EventStatusOption[];
    defaultContact?: TempleContact;
    contactRequired?: boolean;
    urls: TempleEventUrls & { store: string };
}

export default function TempleEventCreate({
    categories,
    eventTypes,
    eventStatuses,
    defaultContact,
    contactRequired,
    urls,
}: TempleEventCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t("layout.sidebar.eventsCreate")}>
            <Stack gap="md">
                <PageHeader
                    title={t("pageHeader.templeEventCreateTitle")}
                    description={t("pageHeader.templeEventCreateDescription")}
                    breadcrumbs={[
                        { label: t("pageHeader.breadcrumbs.dashboard") },
                        { label: t("pageHeader.breadcrumbs.templeEvent"), href: urls.index },
                        { label: t("pageHeader.breadcrumbs.createTempleEvent") },
                    ]}
                />
                <TempleEventForm
                    categories={categories}
                    eventTypes={eventTypes}
                    eventStatuses={eventStatuses}
                    defaultContact={defaultContact}
                    contactRequired={contactRequired}
                    indexUrl={urls.index}
                    actionUrl={urls.store}
                />
            </Stack>
        </AdminLayout>
    );
}
