import { Stack } from '@mantine/core';

import CategoryForm from '@/features/admin/temple-event-category/components/CategoryForm';
import type {
    EventCategory,
    EventCategoryUrls,
} from '@/features/admin/temple-event-category/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import { useTranslation } from "@/shared/i18n";

interface EventCategoryShowProps {
    item: EventCategory;
    urls: EventCategoryUrls & { update: string; deleteConfirmation: string };
}

export default function EventCategoryShow({
    item,
    urls,
}: EventCategoryShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t("layout.sidebar.showEventCategoryTitle", { name: item.event_category_name })}>
            <Stack gap="md">
                <PageHeader
                    title={t("pageHeader.templeEventCategoryTitle", { name: item.event_category_name })}
                    description={t("pageHeader.templeEventCategoryDescription")}
                    breadcrumbs={[
                        { label: t("pageHeader.breadcrumbs.dashboard") },
                        { label: t("pageHeader.breadcrumbs.eventCategories"), href: urls.index },
                        { label: item.event_category_name },
                    ]}
                />
                <CategoryForm
                    item={item}
                    indexUrl={urls.index}
                    actionUrl={urls.update}
                    deleteUrl={urls.deleteConfirmation}
                />
            </Stack>
        </AdminLayout>
    );
}
