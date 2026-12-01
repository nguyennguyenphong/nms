import { Head } from '@inertiajs/react';
import {
    Badge,
    Group,
    Paper,
    Stack,
    Text,
    ThemeIcon,
    Title,
} from '@mantine/core';
import { IconShieldCheck } from '@tabler/icons-react';
import type { ReactNode } from 'react';

import FlashNotifications from '@/shared/ui/feedback/FlashNotifications';

interface AuthPageLayoutProps {
    eyebrow: string;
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

            <main className="min-h-screen bg-slate-50">
                <div className="mx-auto grid min-h-screen max-w-7xl grid-cols-1 lg:grid-cols-[minmax(0,1fr)_minmax(24rem,0.9fr)]">
                    <section className="flex items-center justify-center px-5 py-10 sm:px-8 lg:py-14">
                        <div className="w-full max-w-lg">
                            <Group gap="sm" mb="xl">
                                <ThemeIcon size={46} radius="lg" color="blue" variant="light">
                                    <IconShieldCheck size={26} stroke={1.8} />
                                </ThemeIcon>
                                <div>
                                    <Text fw={700} size="lg">NMS</Text>
                                    <Text c="dimmed" size="sm">Hệ thống quản trị</Text>
                                </div>
                            </Group>

                            <Paper withBorder radius="xl" p={{ base: 'lg', sm: 'xl' }} shadow="sm">
                                <Stack gap="lg">
                                    <Badge color="blue" variant="light" w="fit-content">
                                        {eyebrow}
                                    </Badge>

                                    <div>
                                        <Title order={1} size="h2">{title}</Title>
                                        <Text c="dimmed" mt={6}>{description}</Text>
                                    </div>

                                    {children}
                                </Stack>
                            </Paper>

                            <Text c="dimmed" ta="center" size="xs" mt="lg">
                                © {new Date().getFullYear()} NMS. Hệ thống quản trị Chùa Long Khánh.
                            </Text>
                        </div>
                    </section>
                </div>
            </main>
        </>
    );
}
