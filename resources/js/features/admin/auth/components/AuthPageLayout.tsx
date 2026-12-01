
import { Head } from '@inertiajs/react';
import {
    Center,
    Container,
    Group,
    Stack,
    Text,
    ThemeIcon,
    Title,
} from '@mantine/core';
import { IconShieldCheck } from '@tabler/icons-react';
import type { ReactNode } from 'react';

import FlashNotifications from '@/shared/ui/feedback/FlashNotifications';
import SectionCard from '@/shared/ui/layout/SectionCard';

interface AuthPageLayoutProps {
    eyebrow?: string;
    title: string;
    description: string;
    children: ReactNode;
}

export default function AuthPageLayout({
    eyebrow,
    title,
    description,
    children,
}: AuthPageLayoutProps) {
    return (
        <>
            <Head title={title} />
            <FlashNotifications />

            <Center mih="100vh" p="md">
                <Container size="xs" w="100%" p={0}>
                    <SectionCard>
                        <Stack gap="lg">
                            <Group gap="sm">
                                <ThemeIcon
                                    size={46}
                                    radius="lg"
                                    color="blue"
                                    variant="light"
                                >
                                    <IconShieldCheck size={26} stroke={1.8} />
                                </ThemeIcon>

                                <div>
                                    <Text fw={700} size="lg">
                                        NMS
                                    </Text>
                                    <Text c="dimmed" size="sm">
                                        Hệ thống quản trị
                                    </Text>
                                </div>
                            </Group>

                            <Stack gap={6}>
                                {eyebrow && (
                                    <Text c="blue" size="xs" fw={700} tt="uppercase">
                                        {eyebrow}
                                    </Text>
                                )}
                                <Title order={1} size="h2">
                                    {title}
                                </Title>

                                <Text c="dimmed" size="sm">
                                    {description}
                                </Text>
                            </Stack>

                            {children}
                        </Stack>
                    </SectionCard>

                    <Text c="dimmed" ta="center" size="xs" mt="lg">
                        © {new Date().getFullYear()} NMS. Hệ thống quản trị Chùa Long Khánh.
                    </Text>
                </Container>
            </Center>
        </>
    );
}
