import { Button, Group, Modal, Stack, Text } from '@mantine/core';
import type { ReactNode } from 'react';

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
            <Stack gap="lg">
                <Text size="sm" c="dimmed">{message}</Text>
                <Group justify="flex-end">
                    <Button variant="default" onClick={onClose} disabled={loading}>
                        {cancelLabel}
                    </Button>
                    <Button color="red" onClick={onConfirm} loading={loading}>
                        {confirmLabel}
                    </Button>
                </Group>
            </Stack>
        </Modal>
    );
}
