import { Head } from '@inertiajs/react';
import {
    Badge,
    Group,
    List,
    Paper,
    Stack,
    Text,
    ThemeIcon,
    Title,
} from '@mantine/core';
import { IconCheck, IconShieldCheck } from '@tabler/icons-react';
import type { ReactNode } from 'react';

import FlashNotifications from '@/shared/ui/feedback/FlashNotifications';

interface AuthPageLayoutProps {
    eyebrow: string;
    title: string;
    description: string;
    children: ReactNode;
}

const securityPoints = [
    'Bảo vệ quyền truy cập vào hệ thống quản trị.',
    'Xác minh danh tính bằng mã OTP gửi qua email.',
    'Quản lý nội dung và hoạt động Phật sự tập trung.',
];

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

                    <aside className="relative hidden overflow-hidden bg-gradient-to-br from-slate-950 via-slate-900 to-blue-950 px-10 py-14 text-white lg:flex lg:items-center xl:px-16">
                        <div className="pointer-events-none absolute -right-24 -top-24 h-96 w-96 rounded-full border border-white/10" />
                        <div className="pointer-events-none absolute -bottom-36 -left-20 h-96 w-96 rounded-full border border-white/10" />

                        <Stack className="relative max-w-lg" gap="xl">
                            <ThemeIcon size={58} radius="xl" color="blue" variant="light">
                                <IconShieldCheck size={32} stroke={1.7} />
                            </ThemeIcon>

                            <div>
                                <Text c="blue.2" fw={600} size="sm" tt="uppercase">
                                    Không gian quản trị an toàn
                                </Text>
                                <Title order={2} mt="sm" c="white">
                                    Tiếp nối hành trình lan tỏa Phật pháp.
                                </Title>
                                <Text c="gray.4" mt="md" lh={1.7}>
                                    Bảo mật tài khoản và duy trì kết nối với các hoạt động của Chùa Long Khánh.
                                </Text>
                            </div>

                            <List
                                spacing="md"
                                icon={
                                    <ThemeIcon size={22} radius="xl" color="teal" variant="light">
                                        <IconCheck size={14} />
                                    </ThemeIcon>
                                }
                            >
                                {securityPoints.map((point) => (
                                    <List.Item key={point}>
                                        <Text c="gray.3" size="sm">{point}</Text>
                                    </List.Item>
                                ))}
                            </List>

                            <Group gap="sm">
                                <Badge color="blue" variant="light">Bảo mật</Badge>
                                <Badge color="teal" variant="light">Email OTP</Badge>
                                <Badge color="gray" variant="light">Quản trị</Badge>
                            </Group>
                        </Stack>
                    </aside>
                </div>
            </main>
        </>
    );
}
