import { lazy } from 'react';

import type {
    EmailSubscriberUrls,
    SelectOption,
} from '@/features/admin/email-subscriber/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack } from '@/shared/ui';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface EmailSubscriberCreateProps {
    users: SelectOption[];
    buddhists: SelectOption[];
    subscriptionTypes: SelectOption[];
    subscriptionFrequencies: SelectOption[];
    statuses: SelectOption[];
    urls: EmailSubscriberUrls & { store: string };
}

const EmailSubscriberForm = lazy(
    () =>
        import(
            '@/features/admin/email-subscriber/components/EmailSubscriberForm/EmailSubscriberForm'
        ),
);

export default function CreatePage({
    users,
    buddhists,
    subscriptionTypes,
    subscriptionFrequencies,
    statuses,
    urls,
}: EmailSubscriberCreateProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.emailSubscriberCreateTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.emailSubscriberCreateTitle')}
                    description={t(
                        'pageHeader.emailSubscriberCreateDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.emailSubscribers',
                            ),
                            href: urls.index,
                        },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.createEmailSubscriber',
                            ),
                        },
                    ]}
                />

                <LazySection height={360}>
                    <EmailSubscriberForm
                        users={users}
                        buddhists={buddhists}
                        subscriptionTypes={subscriptionTypes}
                        subscriptionFrequencies={subscriptionFrequencies}
                        statuses={statuses}
                        actionUrl={urls.store}
                        cancelUrl={urls.index}
                        searchUsersUrl={urls.searchUsers}
                        searchBuddhistsUrl={urls.searchBuddhists}
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
