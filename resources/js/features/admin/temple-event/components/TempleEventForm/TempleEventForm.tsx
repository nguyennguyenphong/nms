import { Stack } from '@mantine/core';

import AppActions from '@/shared/ui/actions/AppActions';
import type { TempleEventFormProps } from '@/features/admin/temple-event/components/TempleEventForm/types';
import {
    EventConfigurationSection,
    EventContactSection,
    EventInformationSection,
    EventMediaSection,
    EventScheduleSection,
    EventSeoSection
} from '@/features/admin/temple-event/components/TempleEventForm/components';
import { useTempleEventForm } from '@/features/admin/temple-event/components/TempleEventForm/hooks';
import { useTranslation } from "@/shared/i18n";

export default function TempleEventForm({
    item,
    categories,
    eventTypes,
    eventStatuses,
    availableTags,
    defaultContact,
    contactRequired,
    indexUrl,
    actionUrl,
    deleteUrl,
}: TempleEventFormProps) {
    const { t } = useTranslation();
    const isContactRequired =
        contactRequired ??
        (!item &&
            !defaultContact?.contact_person?.trim() &&
            !defaultContact?.contact_phone?.trim() &&
            !defaultContact?.contact_email?.trim());
    const { form, submit } = useTempleEventForm({
        item,
        defaultContact,
        actionUrl,
    });

    return (
        <form onSubmit={submit} noValidate>
            <Stack gap="md">
                <EventInformationSection
                    value={form.data}
                    errors={form.errors}
                    categories={categories}
                    eventTypes={eventTypes}
                    availableTags={availableTags}
                    onChange={form.setData}
                />

                <EventScheduleSection
                    value={form.data}
                    errors={form.errors}
                    onChange={form.setData}
                />

                <EventContactSection
                    value={form.data}
                    errors={form.errors}
                    required={isContactRequired}
                    onChange={form.setData}
                />

                <EventConfigurationSection
                    value={form.data}
                    errors={form.errors}
                    eventStatuses={eventStatuses}
                    onChange={form.setData}
                />

                <EventMediaSection
                    value={form.data}
                    errors={form.errors}
                    onChange={form.setData}
                />

                <EventSeoSection
                    value={{
                        meta_title: form.data.meta_title,
                        meta_slug: form.data.meta_slug,
                        meta_description: form.data.meta_description,
                        meta_keywords: form.data.meta_keywords,
                        canonical_url: form.data.canonical_url,
                    }}
                    onChange={(value) => {
                        form.setData((current) => ({
                            ...current,
                            ...value,
                        }));
                    }}
                    errors={form.errors}
                />

                <AppActions
                    back={{ href: indexUrl, label: t("actions.backToList") }}
                    save={{ loading: form.processing, label: t("actions.save") }}
                    delete={
                        item && deleteUrl
                            ? { show: true, href: deleteUrl, label: t("actions.delete") }
                            : false
                    }
                    scrollTopLabel={t("actions.scrollToTop")}
                />
            </Stack>
        </form>
    );
}
