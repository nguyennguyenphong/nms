import { Stack } from '@mantine/core';

import CategoryForm from '@/features/admin/temple-event-category/components/CategoryForm';
import type { EventCategoryUrls } from '@/features/admin/temple-event-category/types';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';
import { useTranslation } from "@/shared/i18n";

interface EventCategoryCreateProps {
    urls: EventCategoryUrls & { store: string };
}

export default function EventCategoryCreate({
    urls,
}: EventCategoryCreateProps) {
    const { t } = useTranslation();
    return (
        <AdminLayout title={t("layout.sidebar.createEventCategories")}>
            <Stack gap="md">
                <PageHeader
                    title={t("pageHeader.templeEventCategoryCreateTitle")}
                    description={t("pageHeader.templeEventCategoryCreateDescription")}
                    breadcrumbs={[
                        { label: t("pageHeader.breadcrumbs.dashboard") },
                        { label: t("pageHeader.breadcrumbs.eventCategories"), href: urls.index },
                        { label: t("pageHeader.breadcrumbs.createEventCategory") },
                    ]}
                />
                <CategoryForm
                    indexUrl={urls.index}
                    actionUrl={urls.store}
                />
            </Stack>
        </AdminLayout>
    );
}
