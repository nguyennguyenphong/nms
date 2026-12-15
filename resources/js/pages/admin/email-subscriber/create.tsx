import { Stack } from '@mantine/core';

import EmailSubscriberForm from '@/features/admin/email-subscriber/components/EmailSubscriberForm/EmailSubscriberForm';
import type {
    EmailSubscriberUrls,
    SelectOption,
} from '@/features/admin/email-subscriber/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface EmailSubscriberCreateProps {
    users: SelectOption[];
    buddhists: SelectOption[];
    subscriptionTypes: SelectOption[];
    contentSubscriptionTypes: SelectOption[];
    subscriptionFrequencies: SelectOption[];
    statuses: SelectOption[];
    locales: SelectOption[];
    urls: EmailSubscriberUrls & { store: string };
}

export default function EmailSubscriberCreate({
    users,
    buddhists,
    subscriptionTypes,
    contentSubscriptionTypes,
    subscriptionFrequencies,
    statuses,
    locales,
    urls,
}: EmailSubscriberCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.emailSubscriberCreateTitle')}>
            <Stack gap="md">
                <PageHeader
                    title={t('pageHeader.emailSubscriberCreateTitle')}
                    description={t('pageHeader.emailSubscriberCreateDescription')}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t('pageHeader.breadcrumbs.emailSubscribers'),
                            href: urls.index,
                        },
                        { label: t('pageHeader.breadcrumbs.createEmailSubscriber') },
                    ]}
                />

                <EmailSubscriberForm
                    users={users}
                    buddhists={buddhists}
                    subscriptionTypes={subscriptionTypes}
                    contentSubscriptionTypes={contentSubscriptionTypes}
                    subscriptionFrequencies={subscriptionFrequencies}
                    statuses={statuses}
                    locales={locales}
                    actionUrl={urls.store}
                    cancelUrl={urls.index}
                    searchUsersUrl={urls.searchUsers}
                    searchBuddhistsUrl={urls.searchBuddhists}
                />
            </Stack>
        </AdminLayout>
    );
}
