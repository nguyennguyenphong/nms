
import { Head, usePage } from '@inertiajs/react';
import {
    Center,
    Container,
    Group,
    Stack,
    ThemeIcon,
} from '@mantine/core';
import type { ReactNode } from 'react';

import FlashNotifications from '@/shared/ui/feedback/FlashNotifications';
import SectionCard from '@/shared/ui/layout/SectionCard';
import LanguageSwitcher from '@/shared/ui/navigation/LanguageSwitcher';
import { useTranslation } from '@/shared/i18n';
import { Icon } from '@/shared/ui/icons/Icon';
import AppText from '@/shared/ui/typography/AppText';
import AppTitle from '@/shared/ui/typography/AppTitle';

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
    const { admin, locale, localeOptions } = usePage().props;;
    const { t } = useTranslation();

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
                                label={t("layout.header.language")}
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
                                        <Icon name="shieldCheck" size={26} stroke={1.8} />
                                    </ThemeIcon>

                                    <div>
                                        <AppText fw={700} size="lg">
                                            NMS
                                        </AppText>
                                        <AppText c="dimmed" size="sm">
                                            {t("layout.header.system")}
                                        </AppText>
                                    </div>
                                </Group>

                                <Stack gap={6}>
                                    {eyebrow && (
                                        <AppText c="blue" size="xs" fw={700} tt="uppercase">
                                            {eyebrow}
                                        </AppText>
                                    )}
                                    <AppTitle order={1} size="h2">
                                        {title}
                                    </AppTitle>

                                    <AppText c="dimmed" size="sm">
                                        {description}
                                    </AppText>
                                </Stack>

                                {children}
                            </Stack>
                        </SectionCard>

                        <AppText c="dimmed" ta="center" size="xs">
                            &copy; {new Date().getFullYear()} NMS. All rights reserved.
                        </AppText>
                    </Stack>
                </Container>
            </Center>
        </>
    );
}
