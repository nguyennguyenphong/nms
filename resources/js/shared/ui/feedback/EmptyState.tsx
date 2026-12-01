import { Center, Stack, Text, ThemeIcon, Title } from '@mantine/core';
import { IconInbox } from '@tabler/icons-react';
import type { ReactNode } from 'react';

interface EmptyStateProps {
    title: string;
    description?: string;
    icon?: ReactNode;
}

export default function EmptyState({
    title,
    description,
    icon = <IconInbox size={22} />,
}: EmptyStateProps) {
    return (
        <Center py="xl" px="md">
            <Stack align="center" gap="xs" maw={360}>
                <ThemeIcon size={48} radius="xl" variant="light" color="gray">
                    {icon}
                </ThemeIcon>
                <Title order={5} ta="center">{title}</Title>
                {description && (
                    <Text size="sm" c="dimmed" ta="center">
                        {description}
                    </Text>
                )}
            </Stack>
        </Center>
    );
}
