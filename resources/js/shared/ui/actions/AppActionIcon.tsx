import {
    ActionIcon,
    type ActionIconProps,
    type ElementProps,
} from '@mantine/core';
import type { ReactNode } from 'react';

import { useButtonLoading } from "@/shared/hooks/useButtonLoading";

interface AppActionIconProps
    extends ActionIconProps,
        ElementProps<'button', keyof ActionIconProps> {
    children: ReactNode;
    type?: 'button' | 'submit' | 'reset';
}

export default function AppActionIcon({
    children,
    type = 'button',
    loading = false,
    ...props
}: AppActionIconProps) {
    const { isLoading, buttonAttributes } = useButtonLoading({
        loading,
    });

    return (
        <ActionIcon
            type={type}
            radius="md"
            size="md"
            {...props}
            {...buttonAttributes}
            loading={isLoading}
        >
            {children}
        </ActionIcon>
    );
}
