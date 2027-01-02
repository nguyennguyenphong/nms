import { router } from '@inertiajs/react';
import { Stack } from '@mantine/core';
import { useState } from 'react';

import {
    EmailSubscriberInformationSection,
    EmailSubscriberSettingsSection,
} from '@/features/admin/email-subscriber/components/EmailSubscriberForm/components';
import EmailSubscriberDigestModal from '@/features/admin/email-subscriber/components/EmailSubscriberForm/components/EmailSubscriberDigestModal';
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
    previewDigestUrl,
    sendDigestUrl,
    deleteConfirmationUrl,
    searchUsersUrl,
    searchBuddhistsUrl,
}: EmailSubscriberFormProps) {
    const { t } = useTranslation();
    const { form, submit } = useEmailSubscriberForm({ item, actionUrl });
    const [digestModalOpen, setDigestModalOpen] = useState(false);
    const [sendingDigest, setSendingDigest] = useState(false);

    const handleConfirmSendDigest = () => {
        if (!sendDigestUrl || sendingDigest) {
            return;
        }
        router.post(
            sendDigestUrl,
            {},
            {
                preserveScroll: true,
                onStart: () => setSendingDigest(true),
                onFinish: () => {
                    setSendingDigest(false);
                    setDigestModalOpen(false);
                },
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
                    onChange={form.setField}
                    onBatchChange={(patch) => {
                        form.setData((prev) => ({
                            ...prev,
                            ...patch,
                        }));
                        const keys = Object.keys(patch) as Array<
                            keyof typeof form.data & string
                        >;
                        if (keys.length > 0) {
                            form.clearClientErrors(...keys);
                        }
                    }}
                />

                <EmailSubscriberSettingsSection
                    value={form.data}
                    errors={form.errors}
                    subscriptionTypes={subscriptionTypes}
                    subscriptionFrequencies={subscriptionFrequencies}
                    statuses={statuses}
                    onChange={form.setField}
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
                                onClick={() => setDigestModalOpen(true)}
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

            {sendDigestUrl && (
                <EmailSubscriberDigestModal
                    opened={digestModalOpen}
                    previewUrl={previewDigestUrl}
                    sending={sendingDigest}
                    onClose={() => setDigestModalOpen(false)}
                    onConfirmSend={handleConfirmSendDigest}
                />
            )}
        </form>
    );
}
