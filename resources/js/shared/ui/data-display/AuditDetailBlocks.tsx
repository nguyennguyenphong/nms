import { Code, Text } from '@mantine/core';
import type { ReactNode } from 'react';

export function InfoField({
    label,
    value,
}: {
    label: string;
    value: ReactNode;
}) {
    return (
        <div>
            <Text size="xs" c="dimmed">
                {label}
            </Text>
            <Text size="sm" fw={500} style={{ wordBreak: 'break-word' }}>
                {value ?? '—'}
            </Text>
        </div>
    );
}

export function JsonBlock({ label, data }: { label: string; data: unknown }) {
    if (
        data === null ||
        data === undefined ||
        (Array.isArray(data) && data.length === 0) ||
        (typeof data === 'object' && Object.keys(data as object).length === 0)
    ) {
        return null;
    }

    return (
        <div>
            <Text size="xs" c="dimmed" mb={4}>
                {label}
            </Text>
            <Code block style={{ maxHeight: 320, overflow: 'auto' }}>
                {JSON.stringify(data, null, 2)}
            </Code>
        </div>
    );
}
