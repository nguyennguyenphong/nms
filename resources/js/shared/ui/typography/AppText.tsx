
import {
    Text,
    type TextProps,
} from '@mantine/core';
import type { ElementProps } from '@mantine/core';
import type { ReactNode } from 'react';

export type AppTextVariant =
    | 'body'
    | 'secondary'
    | 'muted'
    | 'label'
    | 'caption'
    | 'overline'
    | 'success'
    | 'warning'
    | 'danger'
    | 'info';

export interface AppTextProps
    extends TextProps,
        ElementProps<'p', keyof TextProps> {
    children?: ReactNode;
    variant?: AppTextVariant;
}

const variantStyles: Record<
    AppTextVariant,
    Pick<TextProps, 'size' | 'c' | 'fw' | 'tt'>
> = {
    body: {
        size: 'sm',
        c: 'default',
    },
    secondary: {
        size: 'sm',
        c: 'dimmed',
    },
    muted: {
        size: 'xs',
        c: 'dimmed',
    },
    label: {
        size: 'sm',
        fw: 500,
    },
    caption: {
        size: 'xs',
        c: 'dimmed',
    },
    overline: {
        size: 'xs',
        fw: 700,
        tt: 'uppercase',
    },
    success: {
        size: 'sm',
        c: 'green',
    },
    warning: {
        size: 'sm',
        c: 'orange',
    },
    danger: {
        size: 'sm',
        c: 'red',
    },
    info: {
        size: 'sm',
        c: 'blue',
    },
};

interface AppTextComponentProps extends AppTextProps {}

export default function AppText({
    children,
    variant = 'body',
    size,
    c,
    fw,
    tt,
    ...props
}: AppTextComponentProps) {
    const defaults = variantStyles[variant];

    return (
        <Text
            size={size ?? defaults.size}
            c={c ?? defaults.c}
            fw={fw ?? defaults.fw}
            tt={tt ?? defaults.tt}
            {...props}
        >
            {children}
        </Text>
    );
}
