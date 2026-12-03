import {
    Text,
    createPolymorphicComponent,
} from '@mantine/core';

import type {
    TextProps,
} from '@mantine/core';

import type {
    ReactNode,
} from 'react';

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

export interface AppTextProps extends TextProps {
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

const _AppText = ({
    children,
    variant = 'body',
    size,
    c,
    fw,
    tt,
    ...props
}: AppTextProps) => {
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
};

export const AppText = createPolymorphicComponent<
    'p',
    AppTextProps
>(_AppText);

export default AppText;
