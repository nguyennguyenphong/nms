import { lazy } from 'react';

import type {
    EventStatusOption,
    EventTypeOption,
    TempleEvent,
    TempleEventCategoryOption,
    TempleEventUrls,
    TempleTagOption,
} from '@/features/admin/temple-event/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

export interface TempleEventShowProps {
    item: TempleEvent;
    categories: TempleEventCategoryOption[];
    eventTypes: EventTypeOption[];
    eventStatuses: EventStatusOption[];
    availableTags?: TempleTagOption[];
    urls: TempleEventUrls & { update: string; deleteConfirmation: string };
}

const TempleEventForm = lazy(
    () =>
        import(
            '@/features/admin/temple-event/components/TempleEventForm/TempleEventForm'
        ),
);

export default function TempleEventShowPage({
    item,
    categories,
    eventTypes,
    eventStatuses,
    availableTags,
    urls,
}: TempleEventShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout
            title={t('layout.sidebar.showEventTitle', { name: item.title })}
        >
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeEventTitle', {
                        name: item.title,
                    })}
                    description={t('pageHeader.templeEventDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.templeEvent'),
                            href: urls.index,
                        },
                        { label: item.title },
                    ]}
                />
                <LazySection height={360}>
                    <TempleEventForm
                        item={item}
                        categories={categories}
                        eventTypes={eventTypes}
                        eventStatuses={eventStatuses}
                        availableTags={availableTags}
                        indexUrl={urls.index}
                        actionUrl={urls.update}
                        deleteUrl={urls.deleteConfirmation}
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
