import { lazy } from 'react';

import type {
    EventStatusOption,
    EventTypeOption,
    TempleContact,
    TempleEventCategoryOption,
    TempleEventUrls,
    TempleTagOption,
} from '@/features/admin/temple-event/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack, LazySection, PageHeader } from '@/shared/ui';

export interface TempleEventCreateProps {
    categories: TempleEventCategoryOption[];
    eventTypes: EventTypeOption[];
    eventStatuses: EventStatusOption[];
    availableTags?: TempleTagOption[];
    defaultContact?: TempleContact;
    contactRequired?: boolean;
    urls: TempleEventUrls & { store: string };
}

const TempleEventForm = lazy(
    () =>
        import(
            '@/features/admin/temple-event/components/TempleEventForm/TempleEventForm'
        ),
);

export default function TempleEventCreatePage({
    categories,
    eventTypes,
    eventStatuses,
    availableTags,
    defaultContact,
    contactRequired,
    urls,
}: TempleEventCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('layout.sidebar.eventsCreate')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.templeEventCreateTitle')}
                    description={t('pageHeader.templeEventCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.templeEvent'),
                            href: urls.index,
                        },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.createTempleEvent',
                            ),
                        },
                    ]}
                />
                <LazySection height={360}>
                    <TempleEventForm
                        categories={categories}
                        eventTypes={eventTypes}
                        eventStatuses={eventStatuses}
                        availableTags={availableTags}
                        defaultContact={defaultContact}
                        contactRequired={contactRequired}
                        indexUrl={urls.index}
                        actionUrl={urls.store}
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
