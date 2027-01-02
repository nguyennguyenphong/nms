import { lazy } from 'react';

import type {
    EmailSubscriberItem,
    EmailSubscriberUrls,
    SelectOption,
} from '@/features/admin/email-subscriber/types';
import { useTranslation } from '@/shared/i18n';
import AdminLayout from '@/shared/layouts/admin/AdminLayout';
import { AppStack } from '@/shared/ui';
import LazySection from '@/shared/ui/feedback/LazySection';
import PageHeader from '@/shared/ui/navigation/PageHeader';

interface EmailSubscriberShowProps {
    item: EmailSubscriberItem;
    users: SelectOption[];
    buddhists: SelectOption[];
    subscriptionTypes: SelectOption[];
    subscriptionFrequencies: SelectOption[];
    statuses: SelectOption[];
    urls: EmailSubscriberUrls & { update: string };
}

const EmailSubscriberForm = lazy(
    () =>
        import(
            '@/features/admin/email-subscriber/components/EmailSubscriberForm/EmailSubscriberForm'
        ),
);

export default function ShowPage({
    item,
    users,
    buddhists,
    subscriptionTypes,
    subscriptionFrequencies,
    statuses,
    urls,
}: EmailSubscriberShowProps) {
    const { t } = useTranslation();

    return (
        <AdminLayout title={t('pageHeader.emailSubscriberDetailTitle')}>
            <AppStack>
                <PageHeader
                    title={t('pageHeader.emailSubscriberDetailTitle')}
                    description={t(
                        'pageHeader.emailSubscriberDetailDescription',
                    )}
                    breadcrumbs={[
                        { label: t('pageHeader.breadcrumbs.dashboard') },
                        {
                            label: t(
                                'pageHeader.breadcrumbs.emailSubscribers',
                            ),
                            href: urls.index,
                        },
                        { label: item.email },
                    ]}
                />

                <LazySection height={360}>
                    <EmailSubscriberForm
                        item={item}
                        users={users}
                        buddhists={buddhists}
                        subscriptionTypes={subscriptionTypes}
                        subscriptionFrequencies={subscriptionFrequencies}
                        statuses={statuses}
                        actionUrl={urls.update}
                        cancelUrl={urls.index}
                        previewDigestUrl={urls.previewDigest}
                        sendDigestUrl={urls.sendDigest}
                        deleteConfirmationUrl={urls.deleteConfirmation}
                        searchUsersUrl={urls.searchUsers}
                        searchBuddhistsUrl={urls.searchBuddhists}
                    />
                </LazySection>
            </AppStack>
        </AdminLayout>
    );
}
