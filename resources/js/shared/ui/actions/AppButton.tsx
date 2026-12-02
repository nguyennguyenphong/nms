import {
    Button,
    type ButtonProps,
} from '@mantine/core';
import type { ButtonHTMLAttributes, ReactNode } from 'react';

import { useButtonLoading } from "@/shared/hooks/useButtonLoading";

interface AppButtonProps
    extends ButtonProps,
        Omit<ButtonHTMLAttributes<HTMLButtonElement>, keyof ButtonProps> {
    children: ReactNode;
    type?: ButtonHTMLAttributes<HTMLButtonElement>['type'];
}

export default function AppButton({
    children,
    type = 'button',
    loading = false,
    ...props
}: AppButtonProps) {
    const { isLoading, buttonAttributes } = useButtonLoading({
        loading,
    });

    return (
        <Button
            type={type}
            radius="md"
            size="sm"
            {...props}
            {...buttonAttributes}
            loading={isLoading}
        >
            {children}
        </Button>
    );
}
