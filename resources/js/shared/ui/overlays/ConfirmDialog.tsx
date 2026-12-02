import { Group, Modal, Stack, Text } from '@mantine/core';
import type { ReactNode } from 'react';

import AppButton from '@/shared/ui/actions/AppButton';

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
    confirmLabel = 'Xác nhận',
    cancelLabel = 'Hủy',
    loading = false,
    onConfirm,
    onClose,
}: ConfirmDialogProps) {
    return (
        <Modal opened={opened} onClose={onClose} title={title} centered size="sm">
            <Stack gap="md">
                <Text size="sm" c="dimmed">{message}</Text>
                <Group justify="flex-end">
                    <AppButton variant="default" onClick={onClose} disabled={loading}>
                        {cancelLabel}
                    </AppButton>
                    <AppButton color="red" onClick={onConfirm} loading={loading}>
                        {confirmLabel}
                    </AppButton>
                </Group>
            </Stack>
        </Modal>
    );
}
