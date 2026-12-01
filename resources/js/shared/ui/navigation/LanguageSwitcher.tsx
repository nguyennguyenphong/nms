import { router } from '@inertiajs/react';
import { Group, Select, Text } from '@mantine/core';
import { IconLanguage } from '@tabler/icons-react';
import { useEffect } from 'react';

import type { LocaleOption, SupportedLocale } from '@/shared/types/admin';

interface LanguageSwitcherProps {
    locale: SupportedLocale;
    options: LocaleOption[];
    switchUrl: string;
    label: string;
}

function LocaleFlag({ locale }: { locale: SupportedLocale }) {
    if (locale === 'vi') {
        return (
            <svg aria-hidden="true" focusable="false" height="14" viewBox="0 0 30 20" width="21">
                <rect fill="#da251d" height="20" width="30" />
                <path
                    d="m15 4.2 1.55 4.75h5l-4.05 2.94 1.55 4.76L15 13.7l-4.05 2.95 1.55-4.76-4.05-2.94h5z"
                    fill="#ff0"
                />
            </svg>
        );
    }

    if (locale === 'zh') {
        return (
            <svg aria-hidden="true" focusable="false" height="14" viewBox="0 0 30 20" width="21">
                <rect fill="#de2910" height="20" width="30" />
                <path
                    d="m7 2.3 1.16 3.55h3.74L8.87 8.04l1.16 3.56L7 9.4l-3.03 2.2 1.16-3.56-3.03-2.2h3.74z"
                    fill="#ffde00"
                />
                <path
                    d="m13.5 2.2.4 1.2 1.27.02-1.02.75.38 1.21-1.03-.73-1.04.73.4-1.21-1.03-.75 1.27-.02zM16.8 5.1l.4 1.2 1.27.02-1.02.75.38 1.21-1.03-.73-1.04.73.4-1.21-1.03-.75 1.27-.02zM16.7 9.2l.4 1.2 1.27.02-1.02.75.38 1.21-1.03-.73-1.04.73.4-1.21-1.03-.75 1.27-.02zM13.3 12l.4 1.2 1.27.02-1.02.75.38 1.21-1.03-.73-1.04.73.4-1.21-1.03-.75 1.27-.02z"
                    fill="#ffde00"
                />
            </svg>
        );
    }

    return (
        <svg aria-hidden="true" focusable="false" height="14" viewBox="0 0 30 20" width="21">
            <rect fill="#012169" height="20" width="30" />
            <path d="m0 0 30 20M30 0 0 20" stroke="#fff" strokeWidth="4" />
            <path d="m0 0 30 20M30 0 0 20" stroke="#c8102e" strokeWidth="1.5" />
            <path d="M15 0v20M0 10h30" stroke="#fff" strokeWidth="7" />
            <path d="M15 0v20M0 10h30" stroke="#c8102e" strokeWidth="3.5" />
        </svg>
    );
}

export default function LanguageSwitcher({
    locale,
    options,
    switchUrl,
    label,
}: LanguageSwitcherProps) {
    useEffect(() => {
        document.documentElement.lang = locale;
    }, [locale]);

    return (
        <Group gap={10} wrap="nowrap">
            <IconLanguage aria-hidden="true" size={18} />
            <Text size="sm" visibleFrom="sm">
                {label}
            </Text>
            <Select
                aria-label={label}
                allowDeselect={false}
                data={options}
                leftSection={<LocaleFlag locale={locale} />}
                leftSectionPointerEvents="none"
                renderOption={({ option }) => {
                    const selected = options.find((item) => item.value === option.value);

                    if (!selected) {
                        return option.label;
                    }

                    return (
                        <Group gap={8} wrap="nowrap">
                            <LocaleFlag locale={selected.value} />
                            <span>{option.label}</span>
                        </Group>
                    );
                }}
                size="sm"
                value={locale}
                w={140}
                onChange={(value) => {
                    const selected = options.find((option) => option.value === value);

                    if (selected && selected.value !== locale) {
                        router.post(switchUrl, { locale: selected.value }, {
                            preserveScroll: true,
                        });
                    }
                }}
            />
        </Group>
    );
}
