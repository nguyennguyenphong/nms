
import {
    Group,
    Stack,
    Text,
    ThemeIcon,
    Skeleton,
    type MantineColor,
    type ThemeIconProps,
} from '@mantine/core';
import type { ReactNode } from 'react';

import SectionCard, {
    type SectionCardProps,
} from '@/shared/ui/layout/SectionCard';

export interface AppStatCardProps {
    label: string;
    value: number | string;
    color?: MantineColor;
    icon?: ReactNode;
    locale?: string;
    numberFormatOptions?: Intl.NumberFormatOptions;
    description?: ReactNode;
    trend?: ReactNode;
    loading?: boolean;
    iconSize?: ThemeIconProps['size'];
    iconVariant?: ThemeIconProps['variant'];
    cardProps?: Omit<SectionCardProps, 'children'>;
    children?: ReactNode;
}

function formatValue(
    value: number | string,
    locale: string,
    options?: Intl.NumberFormatOptions,
): string {
    if (typeof value === 'string') {
        return value;
    }

    return new Intl.NumberFormat(locale, options).format(value);
}

export default function StatCard({
    label,
    value,
    color = 'blue',
    icon,
    locale,
    numberFormatOptions,
    description,
    trend,
    loading = false,
    iconSize = 42,
    iconVariant = 'light',
    cardProps,
    children,
}: AppStatCardProps) {
    const formattedValue = formatValue(
        value,
        locale ?? 'vi-VN',
        numberFormatOptions,
    );

    return (
        <SectionCard {...cardProps}>
            <Group justify="space-between" align="center" wrap="nowrap">
                <Stack gap={4} miw={0} flex={1}>
                    <Text size="sm" c="dimmed" lineClamp={1}>
                        {label}
                    </Text>

                    {loading ? (
                        <Skeleton height={30} width="60%" radius="sm" />
                    ) : (
                        <Text
                            size="xl"
                            fw={700}
                            className="tabular-nums"
                            lineClamp={1}
                        >
                            {formattedValue}
                        </Text>
                    )}

                    {description && !loading && (
                        <Text size="xs" c="dimmed">
                            {description}
                        </Text>
                    )}

                    {trend && !loading && trend}
                </Stack>

                {icon && (
                    <ThemeIcon
                        size={iconSize}
                        radius="md"
                        variant={iconVariant}
                        color={color}
                        flex="none"
                    >
                        {icon}
                    </ThemeIcon>
                )}
            </Group>

            {children}
        </SectionCard>
    );
}
