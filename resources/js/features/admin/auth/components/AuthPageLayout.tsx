
import { Head, usePage } from '@inertiajs/react';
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
import LanguageSwitcher from '@/shared/ui/navigation/LanguageSwitcher';
import type { AdminSharedProps } from '@/shared/types/admin';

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
    const { admin, locale, localeOptions, translations } = usePage<AdminSharedProps>().props;
    const { common, header } = translations.admin;

    return (
        <>
            <Head title={title} />
            <FlashNotifications />

            <Center mih="100vh" p="md">
                <Container size="xs" w="100%" p={0}>
                    <Stack w="100%" gap="md">
                        <Group justify="flex-end">
                            <LanguageSwitcher
                                locale={locale}
                                options={localeOptions}
                                switchUrl={admin.routes.localeSwitch}
                                label={header.language}
                            />
                        </Group>

                        <SectionCard>
                            <Stack gap="md">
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
                                            {common.system}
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

                        <Text c="dimmed" ta="center" size="xs">
                            {common.footer.replace(':year', String(new Date().getFullYear()))}
                        </Text>
                    </Stack>
                </Container>
            </Center>
        </>
    );
}
