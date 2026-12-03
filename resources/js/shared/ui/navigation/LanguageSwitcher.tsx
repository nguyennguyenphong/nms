import { router } from '@inertiajs/react';
import { Group } from '@mantine/core';
import { IconLanguage } from '@tabler/icons-react';
import { useEffect } from 'react';

import type { LocaleOption, SupportedLocale } from '@/shared/types/admin';

import SelectField from '@/shared/ui/forms/SelectField';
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
            className='w-5 h-5 rounded-full object-cover'
        />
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
            <AppText size="sm" visibleFrom="sm">
                {label}
            </AppText>
            <SelectField
                aria-label={label}
                allowDeselect={false}
                data={options}
                searchable={false}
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
