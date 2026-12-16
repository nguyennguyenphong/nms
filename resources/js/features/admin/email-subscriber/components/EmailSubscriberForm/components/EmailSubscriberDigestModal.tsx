import {
    Badge,
    Box,
    Center,
    Divider,
    Group,
    Loader,
    Modal,
    Paper,
    Stack,
    Text,
} from '@mantine/core';
import { useEffect, useState } from 'react';

import { useTranslation } from '@/shared/i18n';
import AppButton from '@/shared/ui/actions/AppButton';
import FeedbackAlert from '@/shared/ui/feedback/FeedbackAlert';
import { Icon } from '@/shared/ui/icons/Icon';

interface DigestPreviewSectionItem {
    title: string;
    summary?: string | null;
    meta?: string | null;
    url?: string | null;
}

interface DigestPreviewSection {
    type: string;
    title: string;
    items: DigestPreviewSectionItem[];
}

export interface DigestPreviewData {
    recipient_email: string;
    recipient_name: string;
    frequency_label: string;
    subscription_type_labels: string[];
    subject: string;
    sections: DigestPreviewSection[];
    total_items: number;
    html: string;
}

interface EmailSubscriberDigestModalProps {
    opened: boolean;
    previewUrl?: string;
    sending: boolean;
    onClose: () => void;
    onConfirmSend: () => void;
}

export default function EmailSubscriberDigestModal({
    opened,
    previewUrl,
    sending,
    onClose,
    onConfirmSend,
}: EmailSubscriberDigestModalProps) {
    const { t } = useTranslation();
    const [loading, setLoading] = useState(false);
    const [errorKey, setErrorKey] = useState<string | null>(null);
    const [preview, setPreview] = useState<DigestPreviewData | null>(null);

    useEffect(() => {
        if (!opened || !previewUrl) {
            return;
        }

        const controller = new AbortController();

        const loadPreview = async () => {
            setLoading(true);
            setErrorKey(null);

            try {
                const response = await fetch(previewUrl, {
                    headers: { Accept: 'application/json' },
                    signal: controller.signal,
                });

                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}`);
                }

                const payload = (await response.json()) as {
                    data?: DigestPreviewData;
                };
                setPreview(payload.data ?? null);
            } catch (err) {
                if ((err as { name?: string }).name !== 'AbortError') {
                    setErrorKey('messages.error');
                }
            } finally {
                if (!controller.signal.aborted) {
                    setLoading(false);
                }
            }
        };

        void loadPreview();

        return () => {
            controller.abort();
        };
    }, [opened, previewUrl]);

    return (
        <Modal
            opened={opened}
            onClose={sending ? () => {} : onClose}
            title={t('emailSubscriber.digestModalTitle')}
            size="xl"
            centered
        >
            {loading ? (
                <Center py="xl">
                    <Loader size="md" />
                </Center>
            ) : errorKey ? (
                <Stack gap="md">
                    <FeedbackAlert
                        color="red"
                        icon={<Icon name="alertTriangle" size={18} />}
                    >
                        {t(errorKey as 'messages.error')}
                    </FeedbackAlert>
                    <Group justify="flex-end">
                        <AppButton variant="default" onClick={onClose}>
                            {t('actions.cancel')}
                        </AppButton>
                    </Group>
                </Stack>
            ) : preview ? (
                <Stack gap="md">
                    <Paper withBorder p="md" radius="md">
                        <Stack gap="xs">
                            <Group justify="space-between" align="flex-start" wrap="wrap">
                                <Text size="sm" fw={600} c="dimmed">
                                    {t('emailSubscriber.digestRecipient')}
                                </Text>
                                <Text size="sm" fw={600}>
                                    {preview.recipient_name} ({preview.recipient_email})
                                </Text>
                            </Group>

                            <Group justify="space-between" align="flex-start" wrap="wrap">
                                <Text size="sm" fw={600} c="dimmed">
                                    {t('emailSubscriber.digestSubject')}
                                </Text>
                                <Text size="sm" fw={600}>
                                    {preview.subject}
                                </Text>
                            </Group>

                            <Group justify="space-between" align="center" wrap="wrap">
                                <Text size="sm" fw={600} c="dimmed">
                                    {t('emailSubscriber.digestFrequency')}
                                </Text>
                                <Badge variant="light" color="blue" size="sm">
                                    {preview.frequency_label}
                                </Badge>
                            </Group>

                            <Group justify="space-between" align="flex-start" wrap="wrap">
                                <Text size="sm" fw={600} c="dimmed">
                                    {t('emailSubscriber.digestCategories')}
                                </Text>
                                <Group gap={6} justify="flex-end" wrap="wrap">
                                    {preview.subscription_type_labels.map((label) => (
                                        <Badge key={label} variant="dot" color="teal" size="sm">
                                            {label}
                                        </Badge>
                                    ))}
                                </Group>
                            </Group>

                            <Group justify="space-between" align="center" wrap="wrap">
                                <Text size="sm" fw={600} c="dimmed">
                                    {t('emailSubscriber.digestContentSummary')}
                                </Text>
                                <Badge variant="light" color="orange" size="sm">
                                    {preview.sections.length > 0
                                        ? `${preview.sections.map((s) => `${s.title} (${s.items.length})`).join(', ')}`
                                        : '0'}
                                </Badge>
                            </Group>
                        </Stack>
                    </Paper>

                    {preview.total_items === 0 && (
                        <FeedbackAlert
                            color="yellow"
                            icon={<Icon name="infoCircle" size={18} />}
                        >
                            {t('emailSubscriber.digestEmptyNotice')}
                        </FeedbackAlert>
                    )}

                    <Box>
                        <Text size="sm" fw={600} mb="xs">
                            {t('emailSubscriber.digestHtmlPreview')}
                        </Text>
                        <iframe
                            title={t('emailSubscriber.digestHtmlPreview')}
                            srcDoc={preview.html}
                            sandbox=""
                            style={{
                                width: '100%',
                                height: 380,
                                border: '1px solid var(--mantine-color-gray-3)',
                                borderRadius: 8,
                                backgroundColor: '#f5efe4',
                            }}
                        />
                    </Box>

                    <Divider />

                    <Group justify="flex-end">
                        <AppButton
                            variant="default"
                            disabled={sending}
                            onClick={onClose}
                        >
                            {t('actions.cancel')}
                        </AppButton>
                        <AppButton
                            color="teal"
                            leftSection={<Icon name="mail" size={16} />}
                            loading={sending}
                            onClick={onConfirmSend}
                        >
                            {t('emailSubscriber.digestConfirmSend')}
                        </AppButton>
                    </Group>
                </Stack>
            ) : null}
        </Modal>
    );
}
