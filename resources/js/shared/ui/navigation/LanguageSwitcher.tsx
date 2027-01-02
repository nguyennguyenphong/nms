import { router } from '@inertiajs/react';
import { Menu, UnstyledButton } from '@mantine/core';
import { useEffect, useState } from 'react';

import type { LocaleOption, SupportedLocale } from '@/shared/types/admin';
import { Icon } from '@/shared/ui/icons/Icon';
import AppText from '@/shared/ui/typography/AppText';

interface LanguageSwitcherProps {
    locale: SupportedLocale;
    options: LocaleOption[];
    switchUrl: string;
    label: string;
}

const LOCALE_FLAGS: Record<SupportedLocale, string> = {
    vi: '/assets/images/vn.svg',
    zh: '/assets/images/cn.svg',
    en: '/assets/images/uk.svg',
};

function LocaleFlag({ locale }: { locale: SupportedLocale }) {
    return (
        <img
            src={LOCALE_FLAGS[locale]}
            alt={locale}
            className="h-5 w-5 shrink-0 rounded-full object-cover"
        />
    );
}

export default function LanguageSwitcher({
    locale,
    options,
    switchUrl,
    label,
}: LanguageSwitcherProps) {
    const [opened, setOpened] = useState(false);

    useEffect(() => {
        document.documentElement.lang = locale;
    }, [locale]);

    const currentOption = options.find((item) => item.value === locale);

    return (
        <Menu
            position="bottom-end"
            width={176}
            trigger="hover"
            openDelay={60}
            closeDelay={180}
            shadow="md"
            radius="md"
            withinPortal
            opened={opened}
            onChange={setOpened}
        >
            <Menu.Target>
                <UnstyledButton
                    aria-label={label}
                    className="inline-flex shrink-0 cursor-pointer items-center gap-2 whitespace-nowrap transition-colors hover:bg-[var(--mantine-color-default-hover)]"
                    style={{
                        height: 34,
                        padding: '0 12px',
                        borderRadius: 'var(--mantine-radius-default)',
                        border: '1px solid var(--mantine-color-default-border)',
                        backgroundColor: 'var(--mantine-color-default)',
                    }}
                >
                    <LocaleFlag locale={locale} />

                    {currentOption && (
                        <AppText
                            size="sm"
                            fw={500}
                            visibleFrom="sm"
                            className="whitespace-nowrap leading-none"
                        >
                            {currentOption.label}
                        </AppText>
                    )}

                    <span
                        className="inline-flex shrink-0 transition-transform duration-200"
                        style={{
                            transform: opened ? 'rotate(180deg)' : 'rotate(0deg)',
                        }}
                    >
                        <Icon name="chevronDown" size={14} />
                    </span>
                </UnstyledButton>
            </Menu.Target>

            <Menu.Dropdown p={6}>
                {options.map((option) => {
                    const isActive = option.value === locale;

                    return (
                        <Menu.Item
                            key={option.value}
                            px={12}
                            py={8}
                            leftSection={<LocaleFlag locale={option.value} />}
                            rightSection={isActive ? <Icon name="check" size={15} /> : null}
                            fw={isActive ? 600 : 400}
                            onClick={() => {
                                if (!isActive) {
                                    router.post(
                                        switchUrl,
                                        { locale: option.value },
                                        { preserveScroll: true },
                                    );
                                }
                            }}
                        >
                            {option.label}
                        </Menu.Item>
                    );
                })}
            </Menu.Dropdown>
        </Menu>
    );
}
