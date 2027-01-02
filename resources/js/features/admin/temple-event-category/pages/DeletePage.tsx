import { List } from '@mantine/core';

import type {
    EventCategory,
    EventCategoryUrls,
    RelatedEventSummary,
} from '@/features/admin/temple-event-category/types';
import { useTranslation } from '@/shared/i18n';
import AdminResourceDeletePage from '@/shared/ui/crud/AdminResourceDeletePage';
import AppText from '@/shared/ui/typography/AppText';

interface EventCategoryDeleteProps {
    item: EventCategory;
    events: RelatedEventSummary[];
    urls: EventCategoryUrls & { delete: string };
}

export default function DeletePage({
    item,
    events,
    urls,
}: EventCategoryDeleteProps) {
    const { t } = useTranslation();

    return (
        <AdminResourceDeletePage
            headTitle={t('pageHeader.templeEventCategoryTitle', {
                name: item.event_category_name,
            })}
            pageTitle={t('pageHeader.templeEventCategoryDeleteTitle', {
                name: item.event_category_name,
            })}
            pageDescription={t('pageHeader.templeEventCategoryDeleteDescription', {
                name: item.event_category_name,
            })}
            moduleLabel={t('pageHeader.breadcrumbs.eventCategories')}
            itemLabel={item.event_category_name}
            alertTitle={t('pageHeader.templeEventCategoryDeleteTitle', {
                name: item.event_category_name,
            })}
            alertMessage={t('pageHeader.templeEventCategoryDeleteDescription', {
                name: item.event_category_name,
            })}
            confirmTitle={t('overlay.modal.deleteTitle')}
            confirmMessage={t('overlay.modal.deleteMessage', {
                name: item.event_category_name,
            })}
            details={
                <div>
                    <AppText fw={600} mb="xs">
                        {t('templeEventCategory.templeEventCategoryDeleteEvents', {
                            name: item.event_category_name,
                        })}{' '}
                        ({events.length})
                    </AppText>
                    {events.length > 0 ? (
                        <List withPadding>
                            {events.map((event) => (
                                <List.Item key={event.id}>{event.title}</List.Item>
                            ))}
                        </List>
                    ) : (
                        <AppText size="sm" c="dimmed">
                            {t('templeEventCategory.templeEventCategoryDeleteEmpty', {
                                name: item.event_category_name,
                            })}
                        </AppText>
                    )}
                </div>
            }
            urls={{
                index: urls.index,
                delete: urls.delete,
            }}
        />
    );
}
