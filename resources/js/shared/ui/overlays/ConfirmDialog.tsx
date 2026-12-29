import { Group, Modal, Stack, Text } from '@mantine/core';
import type { ReactNode } from 'react';

import { useTranslation } from '@/shared/i18n';
import AppButton from '@/shared/ui/actions/AppButton';
import { Icon } from '@/shared/ui/icons/Icon';

interface ConfirmDialogProps {
    opened: boolean;
    title: string;
    message: ReactNode;
    confirmLabel?: string;
    cancelLabel?: string;
    loading?: boolean;
    onConfirm: () => void;
    onClose: () => void;
}

export default function ConfirmDialog({
    opened,
    title,
    message,
    confirmLabel,
    cancelLabel,
    loading = false,
    onConfirm,
    onClose,
}: ConfirmDialogProps) {
    const { t } = useTranslation();

    return (
        <Modal opened={opened} onClose={onClose} title={title} centered size="sm">
            <Stack gap="md">
                <Text size="sm" c="dimmed">{message}</Text>
                <Group justify="flex-end">
                    <AppButton variant="default" onClick={onClose} disabled={loading} leftSection={<Icon name="circleX" size={16} />}>
                        {cancelLabel ?? t('actions.cancel')}
                    </AppButton>
                    <AppButton color="red" onClick={onConfirm} loading={loading} leftSection={<Icon name="trash" size={16} />}>
                        {confirmLabel ?? t('actions.confirm')}
                    </AppButton>
                </Group>
            </Stack>
        </Modal>
    );
}
