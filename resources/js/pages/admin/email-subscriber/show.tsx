import { Stack } from '@mantine/core';

import EmailSubscriberForm from '@/features/admin/email-subscriber/components/EmailSubscriberForm/EmailSubscriberForm';
import type {
    EmailSubscriberItem,
    EmailSubscriberUrls,
    SelectOption,
} from '@/features/admin/email-subscriber/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface EmailSubscriberShowProps {
    item: EmailSubscriberItem;
    users: SelectOption[];
    buddhists: SelectOption[];
    subscriptionTypes: SelectOption[];
    contentSubscriptionTypes: SelectOption[];
    subscriptionFrequencies: SelectOption[];
    statuses: SelectOption[];
    locales: SelectOption[];
    urls: EmailSubscriberUrls & { update: string };
}

export default function EmailSubscriberShow({
    item,
    users,
    buddhists,
    subscriptionTypes,
    contentSubscriptionTypes,
    subscriptionFrequencies,
    statuses,
    locales,
    urls,
}: EmailSubscriberShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.emailSubscriberDetailTitle')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.emailSubscriberDetailTitle')}
                    description={t('pageHeader.emailSubscriberDetailDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.emailSubscribers'),
                            href: urls.index,
                        },
                        { label: item.email },
                    ]}
                />

                <EmailSubscriberForm
                    item={item}
                    users={users}
                    buddhists={buddhists}
                    subscriptionTypes={subscriptionTypes}
                    contentSubscriptionTypes={contentSubscriptionTypes}
                    subscriptionFrequencies={subscriptionFrequencies}
                    statuses={statuses}
                    locales={locales}
                    actionUrl={urls.update}
                    cancelUrl={urls.index}
                    sendDigestUrl={urls.sendDigest}
                    deleteConfirmationUrl={urls.deleteConfirmation}
                    searchUsersUrl={urls.searchUsers}
                    searchBuddhistsUrl={urls.searchBuddhists}
                />
            </Stack>
        </AdminLayout>
    );
}
