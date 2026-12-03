
import {
    Title,
    type TitleProps,
} from '@mantine/core';
import type { ElementProps } from '@mantine/core';
import type { ReactNode } from 'react';

export type AppTitleVariant =
    | 'page'
    | 'section'
    | 'subsection'
    | 'card';

export interface AppTitleProps
    extends TitleProps,
        ElementProps<'h2', keyof TitleProps> {
    children: ReactNode;
    variant?: AppTitleVariant;
}

const variantOrders: Record<AppTitleVariant, 1 | 2 | 3 | 4 | 5 | 6> = {
    page: 1,
    section: 2,
    subsection: 3,
    card: 4,
};

export default function AppTitle({
    children,
    variant = 'section',
    order,
    ...props
}: AppTitleProps) {
    return (
        <Title
            order={order ?? variantOrders[variant]}
            {...props}
        >
            {children}
        </Title>
    );
}
