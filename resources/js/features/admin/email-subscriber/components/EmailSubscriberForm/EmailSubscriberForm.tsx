import { router } from '@inertiajs/react';
import { Stack } from '@mantine/core';
import { useState } from 'react';

import {
    EmailSubscriberInformationSection,
    EmailSubscriberSettingsSection,
} from '@/features/admin/email-subscriber/components/EmailSubscriberForm/components';
import { useEmailSubscriberForm } from '@/features/admin/email-subscriber/components/EmailSubscriberForm/hooks';
import type { EmailSubscriberFormProps } from '@/features/admin/email-subscriber/components/EmailSubscriberForm/types';
import { useTranslation } from '@/shared/i18n';
import AppActions from '@/shared/ui/actions/AppActions';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';

export default function EmailSubscriberForm({
    item,
    users,
    buddhists,
    subscriptionTypes,
    subscriptionFrequencies,
    statuses,
    actionUrl,
    cancelUrl,
    sendDigestUrl,
    deleteConfirmationUrl,
    searchUsersUrl,
    searchBuddhistsUrl,
}: EmailSubscriberFormProps) {
    const { t } = useTranslation();
    const { form, submit } = useEmailSubscriberForm({ item, actionUrl });
    const [sendingDigest, setSendingDigest] = useState(false);

    const handleSendDigest = () => {
        if (!sendDigestUrl || sendingDigest) {
            return;
        }
        router.post(
            sendDigestUrl,
            {},
            {
                preserveScroll: true,
                onStart: () => setSendingDigest(true),
                onFinish: () => setSendingDigest(false),
            },
        );
    };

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
                    onBatchChange={(patch) =>
                        form.setData((prev) => ({
                            ...prev,
                            ...patch,
                        }))
                    }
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
                    extraRightActions={
                        sendDigestUrl ? (
                            <AppButton
                                type="button"
                                variant="light"
                                color="teal"
                                leftSection={<Icon name="mail" size={16} />}
                                loading={sendingDigest}
                                disabled={item?.status === 'unsubscribed'}
                                onClick={handleSendDigest}
                            >
                                {t('emailSubscriber.sendDigest')}
                            </AppButton>
                        ) : undefined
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
