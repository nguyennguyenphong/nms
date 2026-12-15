import { router } from '@inertiajs/react';
import { Stack } from '@mantine/core';

import {
    EmailSubscriberInformationSection,
    EmailSubscriberSettingsSection,
} from '@/features/admin/email-subscriber/components/EmailSubscriberForm/components';
import { useEmailSubscriberForm } from '@/features/admin/email-subscriber/components/EmailSubscriberForm/hooks';
import type { EmailSubscriberFormProps } from '@/features/admin/email-subscriber/components/EmailSubscriberForm/types';
import { useTranslation } from '@/shared/i18n';
import AppActions from '@/shared/ui/actions/AppActions';

export default function EmailSubscriberForm({
    item,
    users,
    buddhists,
    subscriptionTypes,
    subscriptionFrequencies,
    statuses,
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
    searchUsersUrl,
    searchBuddhistsUrl,
}: EmailSubscriberFormProps) {
    const { t } = useTranslation();
    const { form, submit } = useEmailSubscriberForm({ item, actionUrl });

    return (
        <form onSubmit={submit}>
            <Stack gap="md">
                <EmailSubscriberInformationSection
                    value={form.data}
                    errors={form.errors}
                    users={users}
                    buddhists={buddhists}
                    searchUsersUrl={searchUsersUrl}
                    searchBuddhistsUrl={searchBuddhistsUrl}
                    onChange={form.setData}
                />

                <EmailSubscriberSettingsSection
                    value={form.data}
                    errors={form.errors}
                    subscriptionTypes={subscriptionTypes}
                    subscriptionFrequencies={subscriptionFrequencies}
                    statuses={statuses}
                    onChange={form.setData}
                />

                <AppActions
                    back={{
                        label: t('actions.cancel'),
                        onClick: () => router.visit(cancelUrl),
                    }}
                    delete={
                        deleteConfirmationUrl
                            ? {
                                  label: t('actions.delete'),
                                  onClick: () => router.visit(deleteConfirmationUrl),
                              }
                            : false
                    }
                    save={{
                        loading: form.processing,
                        label: t('actions.save'),
                    }}
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </Stack>
        </form>
    );
}
